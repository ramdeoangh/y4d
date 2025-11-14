<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Events extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
		$this->load->library('image_lib');
		$this->load->library('upload');
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
	}

	public function index(){
		$data['subview'] = 'admin/events/events_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function addedit($eventId='')
	{
		$event_id = $_POST['event_id'];
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('event_name', 'Event Name', 'required');            
		$this->form_validation->set_rules('event_city', 'Event City', 'required');            
		$this->form_validation->set_rules('start_date', 'Start Date', 'required'); 
		$this->form_validation->set_rules('end_date', 'End Date', 'required');  
		$this->form_validation->set_rules('start_time', 'Start Time', 'required');            
		$this->form_validation->set_rules('end_time', 'End Name', 'required');            
		$this->form_validation->set_rules('event_description', 'Event_Description', 'required');



		if($event_id==0)   
		{
			 if (!(in_array("true", $_POST['coverImage'])))
			  {

		  		$this->form_validation->set_rules('coverImage', 'cover image', 'required');
			  }
		} 
		
		if($event_id == 0)
		{
			
			if(isset($_FILES['userFiles']) && $_FILES['userFiles']['name']=='')
			{
				$this->form_validation->set_rules('userFiles', 'Image', 'required');  
			}	
		}
		
	
		if($this->form_validation->run())
		{
			$parts = explode('/',$this->input->post('end_date',TRUE));
			$end_date = $parts[2] . '-' . $parts[0] . '-' . $parts[1];

			$event_name=$this->input->post('event_name',TRUE);
			$event_city=$this->input->post('event_city',TRUE);
			$event_date=date('Y-m-d',strtotime($this->input->post('start_date',TRUE)));
			//$event_end_date=date('Y-m-d',strtotime($this->input->post('end_date',TRUE)));
			$start_time=$this->input->post('start_time',TRUE);
			$end_time=$this->input->post('end_time',TRUE);
			//$end_time=$this->input->post('end_time',TRUE)));
			$event_description=$this->input->post('event_description',TRUE);

			$eventData = array('event_name'=>$event_name,'event_city'=>$event_city,'start_date'=>$event_date,'end_date'=>$end_date,'start_time'=>$start_time,'end_time'=>$end_time,'event_description'=>$event_description);

			if($event_id != '' && $event_id > 0)
			{
				
				$updated=$this->modelbasic->_update_custom('event','id',$event_id,$eventData);

				//$old_event = $this->db->select('image')->from('event_images')->where('event_id',$event_id)->get()->result_array();

					/*if(!empty($old_event))
					{
						foreach ($old_event as  $old_event_img) 
						{
							if($old_event_img['image'] != '')
							{
								$image_name_with_path = "./uploads/events/".$old_event_img['image'];
								$upload_path = "./uploads/events/";
								$imageName = $old_event_img['image'];
								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
							}

							$this->db->where('event_id', $event_id);
							$res1 = $this->db->delete('event_images');
						}
					}
					*/
							 

							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					            $filesCount = count($_FILES['userFiles']['name']);
					            for($i = 0; $i < $filesCount; $i++)
					            {
					            	  if(!is_dir('uploads/events'))
					            		{
					            			@mkdir('./uploads/events', 0777, TRUE);
					            		}

					            		if(!is_dir('uploads/events/mediumsize'))
					            		{
					            			@mkdir('./uploads/events/mediumsize', 0777, TRUE);
					            		}
					            		if(!is_dir('uploads/events/smallsize'))
					            		{
					            			@mkdir('./uploads/events/smallsize', 0777, TRUE);
					            		}

					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];
					                $uploadPath = 'uploads/events/';
					                $config['upload_path'] = $uploadPath;
					                $config['allowed_types'] = 'gif|jpg|png|jpeg';
					                $this->load->library('upload', $config);
					                $this->upload->initialize($config);
					                if($this->upload->do_upload('userFile'))
					                {
					                	
					                    $fileData = $this->upload->data();

            	                        $config['source_image'] = './uploads/events/'.$fileData['file_name'];
            	                    	$config['new_image']='./uploads/events/mediumsize/'.$fileData['file_name'];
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
                                		
                                	    $config['source_image'] = './uploads/events/'.$fileData['file_name'];
                                		$config['new_image']='./uploads/events/smallsize/'.$fileData['file_name'];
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
					                    $uploadData[$i]['event_id'] = $event_id;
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
					            $insert = $this->db->insert_batch('event_images',$uploadData);
							}
							

				

						
			}
			else
			{
				$event_id=$this->modelbasic->_insert('event',$eventData);
				if($event_id > 0)
				{
							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					            $filesCount = count($_FILES['userFiles']['name']);
					            for($i = 0; $i < $filesCount; $i++)
					            {
					            	  if(!is_dir('uploads/events'))
					            		{
					            			@mkdir('./uploads/events', 0777, TRUE);
					            		}

					            		if(!is_dir('uploads/events/mediumsize'))
					            		{
					            			@mkdir('./uploads/events/mediumsize', 0777, TRUE);
					            		}
					            		if(!is_dir('uploads/events/smallsize'))
					            		{
					            			@mkdir('./uploads/events/smallsize', 0777, TRUE);
					            		}
					            	

					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];

		              	                $uploadPath = 'uploads/events/';
            			                $config['upload_path'] = $uploadPath;
            			                $config['allowed_types'] = 'gif|jpg|png|jpeg';
            			                $this->load->library('upload', $config);
            			                $this->upload->initialize($config);
            			                if($this->upload->do_upload('userFile'))
            			                {
            			                	
            			                    $fileData = $this->upload->data();
            		                        $config['source_image'] = './uploads/events/'.$fileData['file_name'];
            		                    	$config['new_image']='./uploads/events/mediumsize/'.$fileData['file_name'];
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
            	                    		
            	                    	    $config['source_image'] = './uploads/events/'.$fileData['file_name'];
            	                    		$config['new_image']='./uploads/events/smallsize/'.$fileData['file_name'];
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
            			                    $uploadData[$i]['event_id'] = $event_id;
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
							$insert = $this->db->insert_batch('event_images',$uploadData);

				}

				
			}


				

			if($event_id > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Event edited successfully.');
						redirect('admin/events');
					}  
					$data=array('status'=>'success','message'=>'Event edited successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Event added successfully.');
						redirect('admin/events');
					}  
					$data=array('status'=>'success','message'=>'Event added successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/events');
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
				$data['subview'] = 'admin/events/events_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,event_name,event_city,start_date,end_date,start_time,end_time,event_description,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,event_name,event_city,start_date,end_date,start_time,end_time,event_description,status";
		$totalData=$this->modelbasic->count_all_only('event');
		$totalFiltered=$totalData;

		$result=$this->modelbasic->run_query('event',$requestData,$columns,$selectColumns,'','','','','','id','desc');
		
		//$result=$this->modelbasic->run_query('event',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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
				

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i class="os-icon os-icon-edit-32" title="Edit"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-event_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-event_id="'.$row["id"].'"></div>';

			
				$images = '';				

				$getImages = $this->db->select('*')->from('event_images')->where('event_id',$row['id'])->get()->result_array();
			
				
				if(!empty($getImages))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					foreach ($getImages as $keys => $value)
					 {
					 	$images .='<div style="background-image: url('.base_url().'uploads/events/smallsize/'.$value['image'].')" class="cell-img"></div>';

					}
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;

		

				$nestedData['event_name'] ='<b>'.$row["event_name"].'</b>';
				$nestedData['event_city'] =$row["event_city"];
				//$nestedData['start_date'] =$row["start_date"];
				//$nestedData['end_date'] =$row["end_date"];

				if($row["start_date"]!='')
				{
					$nestedData['start_date'] = date('d F, Y',strtotime($row['start_date']));
				}
				else
				{
					$nestedData['start_date'] ="-";
				}

				if($row["end_date"]!='')
				{
					$nestedData['end_date'] = date('d F, Y',strtotime($row['end_date']));
				}
				else
				{
					$nestedData['end_date'] ="-";
				}

				$nestedData['date'] = $nestedData['start_date']. " - " .$nestedData['end_date'];
				
				$nestedData['time'] = $row["start_time"]."-".$row["end_time"];

				/*$nestedData['start_time'] =$row["start_time"];
				$nestedData['end_time'] =$row["end_time"];
*/

				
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
		$this->load->view('admin/ajax_view',$data);
	}

	

	function getEditFormData()
	{

				$event_id=$this->input->post('event_id',true);
				$where_array=array('id'=>$event_id);

				$responseArray = $this->db->select("id,event_name,event_city,start_time,end_time,event_description,end_date,status,DATE_FORMAT(start_date,'%m/%d/%Y') as start_date")->from('event')->where('id',$event_id)->get()->row_array();

				$responseArray['end_date'] = date('m/d/Y', strtotime(str_replace('/', '-', $responseArray['end_date'])));
				$images=$this->modelbasic->accessDatabase('event_images','image,id,coverImage', 'select', '', array('event_id'=>$event_id))->result_array();

			    $img='';
			    $featureImage='';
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
		    			$delete='ata-no="'.$i.'"></div>';
		    		}
		    		else
		    		{
		    			$selected = '';
		    			$delete = 'onclick="deleteImage('.$image['id'].')" data-no="'.$i.'">x</div>';
		    		}

		    		$coverImage ='<div><label style="position:relative;left:17px">Cover</label><input style="position:relative;left:45px;top:2px" data-id="'.$event_id.'" value="'.$image['id'].'" id="coverImage" name="coverImage" type="radio" class="form-check-input" '.$selected.'></div>';
		    		


		    		$img.=$styleImage.'<div style="padding:10px;" class="preview-image preview-show-'.$i.'"><div class="image-cancel" '.$delete.'
		    		<div class="image-zone"><img id="pro-img-'.$i.'" src="'.base_url().'uploads/events/'.$image['image'].'"></div>'.$coverImage.'</div>';   
		    		$i++; 					
		    	}
			    	
			    }
			   
			    $responseArray['images'] = $img;
				$data['ajax']=json_encode($responseArray);
				$this->load->view('admin/ajax_view',$data);
			
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('event','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Event activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Event deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('event','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Event activated successfully.');
					       		redirect('admin/events');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Event activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/events');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('event','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Event deactivated successfully.');
					       		redirect('admin/events');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Event deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/events');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_event = $this->db->select('image')->from('event_images')->where('event_id',$key)->get()->result_array();

						foreach ($old_event as  $old_event_img) 
						{
							if($old_event_img['image'] != '')
							{
								$image_name_with_path = "./uploads/events/".$old_event_img['image'];
								$upload_path = "./uploads/events/";

								$image_name_with_path1 = "./uploads/events/mediumsize/".$old_event_img['image'];
								$upload_path1 = "./uploads/events/mediumsize/";

								$image_name_with_path2 = "./uploads/events/smallsize/".$old_event_img['image'];
								$upload_path2 = "./uploads/events/smallsize/";

								$imageName = $old_event_img['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
								$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
								
							}

							$this->db->where('event_id', $key);
							$res1 = $this->db->delete('event_images');
						}
						

						
					}

					
					$res=$this->modelbasic->_delete('event',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Event deleted successfully.');
					       		redirect('admin/events');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Event deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/events');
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
		$event_id=$_POST['event_id'];


		$old_event = $this->db->select('image')->from('event_images')->where('event_id',$event_id)->get()->result_array();

		foreach ($old_event as  $old_event_img) 
		{
			if($old_event_img['image'] != '')
			{
				$image_name_with_path = "./uploads/events/".$old_event_img['image'];
				$upload_path = "./uploads/events/";

				$image_name_with_path1 = "./uploads/events/mediumsize/".$old_event_img['image'];
				$upload_path1 = "./uploads/events/mediumsize/";

				$image_name_with_path2 = "./uploads/events/smallsize/".$old_event_img['image'];
				$upload_path2 = "./uploads/events/smallsize/";

				$imageName = $old_event_img['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
				
			}

			$this->db->where('event_id', $event_id);
			$res1 = $this->db->delete('event_images');
		}
		


		$res=$this->modelbasic->_delete('event',$event_id);
		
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

		$eventIamge = $this->db->select('image')->from('event_images')->where('id',$imageId)->get()->row_array();
				
		if($eventIamge['image'] != '')
		{
			$image_name_with_path = "./uploads/events/".$eventIamge['image'];
			$upload_path = "./uploads/events/";

			$imageName = $eventIamge['image'];

			$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
			
		}

		$res=$this->modelbasic->_delete('event_images',$imageId);
		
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


			$getEventId = $this->db->select('event_id')->from('event_images')->where('id',$checkValue)->get()->row_array();
			if($getEventId > 0)
			{
				$result = $this->modelbasic->_update_custom('event_images','event_id',$getEventId['event_id'],array('coverImage'=>0));

				if($result > 0)
				{

					$outPut = $this->modelbasic->_update_custom('event_images','id',$checkValue,$previousData);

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
