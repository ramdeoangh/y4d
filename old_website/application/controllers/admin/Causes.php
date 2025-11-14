<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Causes extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		$this->load->library('form_validation');
		$this->load->library('image_lib');
		$this->load->library('upload');
	}

	public function index(){
		$data['subview'] = 'admin/causes/causes_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function addedit($cause_id='')
	{
		/*print_r($_POST);
		print_r($_FILES);die;*/
		$cause_id = $_POST['cause_id'];
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('cause_name', 'Causes Name', 'required');
		$this->form_validation->set_rules('cause_raised', 'Causes Raised', 'required');
		$this->form_validation->set_rules('cause_goal', 'Causes Goal', 'required');  
		$this->form_validation->set_rules('cause_description', 'Cause Description', 'required'); 


		if($cause_id==0)   
		{
			 if (!(in_array("true", $_POST['coverImage'])))
			  {

		  		$this->form_validation->set_rules('coverImage', 'cover image', 'required');
			  }
		} 


		/*if($cause_id == 0)
		{
			
			if(isset($_FILES['userFiles']) && $_FILES['userFiles']['name']=='')
			{
				$this->form_validation->set_rules('userFiles', 'Image', 'required');  
			}	
		}*/
		
	
		if($this->form_validation->run())
		{
			$cause_name=$this->input->post('cause_name',TRUE);
			$cause_raised=$this->input->post('cause_raised',TRUE);
			$cause_goal=$this->input->post('cause_goal',TRUE);
			$cause_description=$this->input->post('cause_description',TRUE);
			$category=$this->input->post('category',TRUE);

			$causeData = array('cause_name'=>$cause_name,'cause_raised'=>$cause_raised,'cause_goal'=>$cause_goal,'cause_description'=>$cause_description,'category'=>$category);

			

			if($cause_id != '' && $cause_id > 0)
			{
				 $updated=$this->modelbasic->_update_custom('causes','id',$cause_id,$causeData);


							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					        	   if(!is_dir('uploads/causes'))
					        		{
					        			@mkdir('./uploads/causes', 0777, TRUE);
					        		}

					        		if(!is_dir('uploads/causes/mediumsize'))
					        		{
					        			@mkdir('./uploads/causes/mediumsize', 0777, TRUE);
					        		}
					        		if(!is_dir('uploads/causes/smallsize'))
					        		{
					        			@mkdir('./uploads/causes/smallsize', 0777, TRUE);
					        		}

					            $filesCount = count($_FILES['userFiles']['name']);
					            for($i = 0; $i < $filesCount; $i++)
					            {
				            	   
					            	
					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];
					                $uploadPath = 'uploads/causes/';
					                $config['upload_path'] = $uploadPath;
					                $config['allowed_types'] = 'gif|jpg|png|jpeg';
					                $this->load->library('upload', $config);
					                $this->upload->initialize($config);
					                if($this->upload->do_upload('userFile'))
					                {
					                	
					                    $fileData = $this->upload->data();

        	                        $config['source_image'] = './uploads/causes/'.$fileData['file_name'];
        	                    	$config['new_image']='./uploads/causes/mediumsize/'.$fileData['file_name'];
        	                    	$config['create_thumb'] = FALSE;
        	                    	$config['maintain_ratio'] = TRUE;
        	                    	$config['width'] = 356;
        	                    	$config['height'] = 200;
        	                    	$this->load->library('upload', $config);
        	                        $this->image_lib->initialize($config);
        	                    	if ( ! $this->image_lib->resize())
        	                    	{
        	                    	    echo $this->image_lib->display_errors();
        	                    	}
                            		
                            	    $config['source_image'] = './uploads/causes/'.$fileData['file_name'];
                            		$config['new_image']='./uploads/causes/smallsize/'.$fileData['file_name'];
                            		$config['create_thumb'] = FALSE;
                            		$config['maintain_ratio'] = TRUE;
                            		$config['width'] =50;
                            		$config['height'] = 50;
                            		$this->load->library('upload', $config);
                            	    $this->image_lib->initialize($config);
                            		if ( ! $this->image_lib->resize())
                            		{
                            		    echo $this->image_lib->display_errors();
                            		}

				                    $uploadData[$i]['image'] = $fileData['file_name'];
				                    $uploadData[$i]['cause_id'] = $cause_id;
				                    if(!empty($_POST['coverImage']))
				                    {
				                    	if($_POST['coverImage'][$i] == 'true')
				                    	{
				                    		$uploadData[$i]['coverImage'] = 1;

				                    	}
				                    	else
				                    	{
				                    		$uploadData[$i]['coverImage'] = 0;
				                    	}
				                    }
					                    
					                }
					                else
					                {
					                	echo $this->upload->display_errors();die;
					                }
					            }

					            $insert = $this->db->insert_batch('cause_images',$uploadData);
							}

						
			}
			else
			{

				$cause_id=$this->modelbasic->_insert('causes',$causeData);

				if($cause_id > 0)
				{

							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					        	   if(!is_dir('uploads/causes'))
					        		{
					        			@mkdir('./uploads/causes', 0777, TRUE);
					        		}

					        		if(!is_dir('uploads/causes/mediumsize'))
					        		{
					        			@mkdir('./uploads/causes/mediumsize', 0777, TRUE);
					        		}
					        		if(!is_dir('uploads/causes/smallsize'))
					        		{
					        			@mkdir('./uploads/causes/smallsize', 0777, TRUE);
					        		}

					            $filesCount = count($_FILES['userFiles']['name']);
					            for($i = 0; $i < $filesCount; $i++)
					            {
					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];
					                $uploadPath = 'uploads/causes/';
					                $config['upload_path'] = $uploadPath;
					                $config['allowed_types'] = 'gif|jpg|png|jpeg';
					                $this->load->library('upload', $config);
					                $this->upload->initialize($config);
					                if($this->upload->do_upload('userFile'))
					                {
					                    $fileData = $this->upload->data();


            	                        $config['source_image'] = './uploads/causes/'.$fileData['file_name'];
            	                    	$config['new_image']='./uploads/causes/mediumsize/'.$fileData['file_name'];
            	                    	$config['create_thumb'] = FALSE;
            	                    	$config['maintain_ratio'] = TRUE;
            	                    	$config['width'] = 356;
            	                    	$config['height'] = 200;
            	                    	$this->load->library('upload', $config);
            	                        $this->image_lib->initialize($config);
            	                    	if ( ! $this->image_lib->resize())
            	                    	{
            	                    	    echo $this->image_lib->display_errors();
            	                    	}
                                		
                                	    $config['source_image'] = './uploads/causes/'.$fileData['file_name'];
                                		$config['new_image']='./uploads/causes/smallsize/'.$fileData['file_name'];
                                		$config['create_thumb'] = FALSE;
                                		$config['maintain_ratio'] = TRUE;
                                		$config['width'] =50;
                                		$config['height'] = 50;
                                		$this->load->library('upload', $config);
                                	    $this->image_lib->initialize($config);
                                		if ( ! $this->image_lib->resize())
                                		{
                                		    echo $this->image_lib->display_errors();
                                		}
					                    $uploadData[$i]['image'] = $fileData['file_name'];
					                    $uploadData[$i]['cause_id'] = $cause_id;
					                    
					                    if(!empty($_POST['coverImage']))
					                    {
					                    	if($_POST['coverImage'][$i] == 'true')
					                    	{
					                    		$uploadData[$i]['coverImage'] = 1;

					                    	}
					                    	else
					                    	{
					                    		$uploadData[$i]['coverImage'] = 0;
					                    	}
					                    }

					                   

					                }
					                else
					                {
					                	echo $this->upload->display_errors();die;
					                }
					            }
							}

							//print_r($uploadData);die;
							$insert = $this->db->insert_batch('cause_images',$uploadData);

				}

				
			}


			if($category != '')
			{
				$cat_array = explode(',',$_POST['category']);

				//print_r($cat_array);die;
				if(!empty($cat_array))
				{
					$this->modelbasic->_delete_with_conditions('category',array('cause_id'=>$cause_id));

					foreach ($cat_array as $single_cat) 
					{
						$insertCategory = $this->modelbasic->_insert('category',array('category_name'=>$single_cat,'cause_id'=>$cause_id));
						
					}
				}
			}


				

			if($cause_id > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Cause edited successfully.');
						redirect('admin/causes');
					}  
					$data=array('status'=>'success','message'=>'Cause edited successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Cause added successfully.');
						redirect('admin/causes');
					}  
					$data=array('status'=>'success','message'=>'Cause added successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/causes');
				}  

				$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			} 
	 
		}           
		else
		{
			
			if($this->input->is_ajax_request())
			{
				$data['ajax']=$this->form_validation->get_json();
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{
				$data['subview'] = 'admin/causes/causes_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,image,cause_name,cause_raised,cause_goal,cause_description,status,category';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,image,cause_name,cause_raised,cause_goal,cause_description,status,category";
		$totalData=$this->modelbasic->count_all_only('causes');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('causes',$requestData,$columns,$selectColumns,'','','','','','id','desc');

		

		if( !empty($requestData['search']['value']) )
		{
			$totalFiltered=count($result);
		}
		$data = array();
	
		if(!empty($result))
		{
			
			foreach ($result as $row)
			{

				$nestedData=array();
				$nestedData['chk'] = '<div class="checkbox"><label for="check-'.$row["id"].'"><input type="checkbox" name="checkall['.$row["id"].']" class="control-primary case check-box"  id="check-'.$row["id"].'" data-index="'.$row["id"].'"></label></div>';

				$nestedData['user_id'] =$row["id"];

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i title="Edit" class="os-icon os-icon-edit-32"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-cause_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-cause_id="'.$row["id"].'"></div>';
				

				$images = '';				

				$getImages = $this->db->select('*')->from('cause_images')->where('cause_id',$row['id'])->get()->result_array();
			
				
				if(!empty($getImages))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					foreach ($getImages as $keys => $value)
					 {
					 	$images .='<div style="background-image: url('.base_url().'uploads/causes/smallsize/'.$value['image'].')" class="cell-img"></div>';

					}
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;

				$nestedData['cause_name'] ='<b>'.$row["cause_name"].'</b>';

				$donation= $this->db->select('SUM(amount) as totalamount,donation_details')->from('memdonation')->where('donation_details', $row["id"])->get()->row_array();
				$totalraise = $donation['totalamount']+$row['cause_raised'];

				$nestedData['cause_raised_total'] ='<img style="height:15px;width:15px" src="'.base_url().'assets/img/rupee-indian_318-41989.jpg"/>'.''.$totalraise;

				$nestedData['cause_raised'] ='<img style="height:15px;width:15px" src="'.base_url().'assets/img/rupee-indian_318-41989.jpg"/>'.''.$row['cause_raised'];

				$nestedData['cause_goal'] = '<img style="height:15px;width:15px" src="'.base_url().'assets/img/rupee-indian_318-41989.jpg"/>'.''.$row['cause_goal'];

				
				

				//$nestedData['cause_goal'] =$row["cause_goal"];
				$nestedData['category'] = $row['category'];

				

				if($row["status"]=='1')
				{
					$nestedData['status'] ='<td class="text-center"><label>'.$active.'</label></td>';
				}
				else
				{
					$nestedData['status'] ='<td class="text-center"><label>'.$deactive.'</label></td>';
				}

				$nestedData['action'] = $action;
				$data[] = $nestedData;
			}
		}
		//print_r($data);die;
		$json_data = array(
				"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
				"recordsTotal"    => intval( $totalData ),  // total number of records
				"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
				"data"            => $data   // total data array
				);
		$data['ajax']=json_encode($json_data);
		$this->load->view('ajax_view',$data);
	}


	function getEditFormData()
	{
		$cause_id=$this->input->post('cause_id',true);
		$where_array=array('cause_id'=>$cause_id);

		$responseArray = $this->db->select("*")->from('causes')->where('id',$cause_id)->get()->row_array();

	    $images=$this->modelbasic->accessDatabase('cause_images','image,id,coverImage', 'select', '', array('cause_id'=>$cause_id))->result_array();

	    $img='';
	    $coverImage ='';
	    $styleImage = '';

	    if(!empty($images))
	    {
	    	$i=1;
	    	foreach ($images as $image) 
	    	{

	    		if($image['coverImage'] == 1)
	    		{
	    			$selected = 'checked';
	    			$delete='data-no="'.$i.'"></div>';
	    		}
	    		else
	    		{
	    			$selected = '';
	    			$delete = 'onclick="deleteImage('.$image['id'].')" data-no="'.$i.'">x</div>';
	    		}

	    		$coverImage ='<div><label style="position:relative;left:17px">Cover</label><input style="position:relative;left:45px;top:2px" data-id="'.$cause_id.'" value="'.$image['id'].'" id="coverImage" name="coverImage" type="radio" class="form-check-input" '.$selected.'></div>';
	    	
	    		$img.='<div style="padding:10px;" class="preview-image preview-show-'.$i.'"><div class="image-cancel" '.$delete.'
	    		<div class="image-zone"><img id="pro-img-'.$i.'" src="'.base_url().'uploads/causes/'.$image['image'].'"></div>'.$coverImage.'</div>';   
	    		$i++; 					
	    	}
	    }

	    $variables = $this->db->select("category_name")->from('category')->where('cause_id',$cause_id)->get()->result_array();

	    
	    $responseArray['category1'] = $variables;
	   
	   $responseArray['images'] = $img;
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('causes','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Cause activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Cause deactivated successfully.');
	       		}

	      	}
	      	else
	      	{
	      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
	      	}

	      	$data['ajax']=json_encode($responseArray);
	      	$this->load->view('admin/ajax_view',$data);
	}
	function multiselect_action()
	{
		if(!empty($_POST))
		{
			$check = $this->input->post('checkall',true);
			foreach($check as $key => $value)
			{
				if($this->input->post('listaction', TRUE) == '1')
				{
					$updateData = array('status'=>'1');
					$res=$this->modelbasic->_update_custom('causes','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Cause activated successfully.');
					       		redirect('admin/causes');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Cause activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/causes');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('causes','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Cause deactivated successfully.');
					       		redirect('admin/causes');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Cause deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/causes');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_cause_image = $this->db->select('image')->from('cause_images')->where('cause_id',$key)->get()->result_array();

						foreach ($old_cause_image as  $old_image) 
						{
							if($old_image['image'] != '')
							{
								$image_name_with_path = "./uploads/causes/".$old_image['image'];
								$upload_path = "./uploads/causes/";

								$image_name_with_path1 = "./uploads/causes/mediumsize/".$old_image['image'];
								$upload_path1 = "./uploads/causes/mediumsize/";

								$image_name_with_path2 = "./uploads/causes/smallsize/".$old_image['image'];
								$upload_path2 = "./uploads/causes/smallsize/";

								$imageName = $old_image['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
								$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
								
							}

							$this->db->where('cause_id', $key);
							$res1 = $this->db->delete('cause_images');
						}
						

						
					}

					
					$res=$this->modelbasic->_delete('causes',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Cause deleted successfully.');
					       		redirect('admin/causes');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Cause deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/causes');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again.');
					      	}

				}

			}

		      	$data['ajax']=json_encode($responseArray);
		      	$this->load->view('admin/ajax_view',$data);
		}
	}
	function delete()
	{	
		$cause_id=$_POST['cause_id'];
		$old_cause = $this->db->select('image')->from('cause_images')->where('cause_id',$cause_id)->get()->result_array();

		foreach ($old_cause as  $old_cause_img) 
		{
			if($old_cause_img['image'] != '')
			{
				$image_name_with_path = "./uploads/causes/".$old_cause_img['image'];
				$upload_path = "./uploads/causes/";

				$image_name_with_path1 = "./uploads/causes/mediumsize/".$old_cause_img['image'];
				$upload_path1 = "./uploads/causes/mediumsize/";

				$image_name_with_path2 = "./uploads/causes/smallsize/".$old_cause_img['image'];
				$upload_path2 = "./uploads/causes/smallsize/";

				$imageName = $old_cause_img['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
				
			}

			$this->db->where('cause_id', $cause_id);
			$res1 = $this->db->delete('cause_images');
		}
		


		$res=$this->modelbasic->_delete('causes',$cause_id);
		
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
		
	}
	function deleteImageOnEdit()
	{

		$imageId=$_POST['imageId'];

		$eventIamge = $this->db->select('image')->from('cause_images')->where('id',$imageId)->get()->row_array();
				
		if($eventIamge['image'] != '')
		{
			$image_name_with_path = "./uploads/causes/".$eventIamge['image'];
			$upload_path = "./uploads/causes/";

			$imageName = $eventIamge['image'];

			$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
			
		}

		$res=$this->modelbasic->_delete('cause_images',$imageId);
		
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
				
	}

	function coverImageOnEdit()
	{
			$checkValue=$_POST['checkValue'];
			$previousData=array('coverImage'=>1);


			$getEventId = $this->db->select('cause_id')->from('cause_images')->where('id',$checkValue)->get()->row_array();
			if($getEventId > 0)
			{
				$result = $this->modelbasic->_update_custom('cause_images','cause_id',$getEventId['cause_id'],array('coverImage'=>0));

				if($result > 0)
				{

					$outPut = $this->modelbasic->_update_custom('cause_images','id',$checkValue,$previousData);

					if($outPut > 0)
					{
			         	$responseArray=array('status'=>'success','message'=>'Image Cover successfully.');
				      }
				      else
				      {
				      	$responseArray=array('status'=>'success','message'=>'Something went wrong.');
				      }

				}
			}

			
		      $data['ajax']=json_encode($responseArray);
		      $this->load->view('admin/ajax_view',$data);

	}

}
