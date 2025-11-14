<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Gallery extends CI_Controller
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
		$data['subview'] = 'admin/gallery/gallery_view';
		$this->load->view('admin/_main_layout', $data);
	}


public function addedit($album_id='')
{
	
	
	   $album_id = $_POST['album_id'];

	   $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
	   $this->form_validation->set_rules('category', 'Category', 'required');

	   if($_POST['category'] == 0)
	   {
	   	   $this->form_validation->set_rules('category', 'Category', 'required');

	   }
	   if($album_id == 0)
	   {

		 if (!(in_array("true", $_POST['coverImage'])))
		  {

	  		$this->form_validation->set_rules('coverImage', 'cover image', 'required');
		  }
		   
	   }
	

		
	

		

		if($this->form_validation->run())
		{
		
			$category=$this->input->post('category',TRUE);

			if($this->input->post('featured',TRUE) == 'false')
			{
				$featured = 0;
			}
			else
			{
				$featured = 1;

			}
			$albumData = array('category'=>$category,'featured'=>$featured);

			if($album_id != '' && $album_id > 0)
			{
						 $updated=$this->modelbasic->_update_custom('album','id',$album_id,$albumData);

							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					        	  if(!is_dir('uploads/gallery'))
					        		{
					        			@mkdir('./uploads/gallery', 0777, TRUE);
					        		}

					        		if(!is_dir('uploads/gallery/mediumsize'))
					        		{
					        			@mkdir('./uploads/gallery/mediumsize', 0777, TRUE);
					        		}
					        		if(!is_dir('uploads/gallery/smallsize'))
					        		{
					        			@mkdir('./uploads/gallery/smallsize', 0777, TRUE);
					        		}

					            $filesCount = count($_FILES['userFiles']['name']);

					            for($i = 0; $i < $filesCount; $i++)
					            {
					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];
					                $uploadPath = 'uploads/gallery/';
					                $config['upload_path'] = $uploadPath;
					                $config['allowed_types'] = 'gif|jpg|png|jpeg';
					                $this->load->library('upload', $config);
					                $this->upload->initialize($config);
					                if($this->upload->do_upload('userFile'))
					                {
					                    $fileData = $this->upload->data();

	                            	       $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/gallery/'.$fileData['file_name'],'./uploads/gallery/mediumsize/'.$fileData['file_name'], $quality = 80,$image_width='400',$image_height='225');

	                            	    $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/gallery/'.$fileData['file_name'],'./uploads/gallery/smallsize/'.$fileData['file_name'], $quality = 80,$image_width='78',$image_height='78');

					                    $uploadData[$i]['image'] = $fileData['file_name'];
					                    $uploadData[$i]['album_id'] = $album_id;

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

					                    if(!empty($_POST['featureImage']))
					                    {
					                    	if($_POST['featureImage'][$i] == 'true')
					                    	{
					                    		$uploadData[$i]['featured'] = 1;

					                    	}
					                    	else
					                    	{
					                    		$uploadData[$i]['featured'] = 0;
					                    	}
					                    }
					                    
					                    if(!empty($_POST['description'][1]))
					                    {
					                    	$uploadData[$i]['description'] = $_POST['description'][1][$i];

					                    }
					                }
					                else
					                {
					                	echo $this->upload->display_errors();die;
					                }
					            }
					        
					         
					            $insert = $this->db->insert_batch('gallery',$uploadData);
							}
							else
							{
								//$getImages = $this->db->select('id')->from('gallery')->where('album_id',$album_id)->get()->result_array();

								$description = $this->input->post('description')[0];

								foreach ($description as $key => $value) 
								{
									 $data = array('description'=>$value);
									 $this->modelbasic->_update_custom('gallery','id',$key,$data);
								}

							}





			}
			else
			{
				$album_id=$this->modelbasic->_insert('album',$albumData);
				if($album_id > 0)
				{

							$data = array();$uploadData=array();
					        if(!empty($_FILES['userFiles']['name']))
					        {
					        	  if(!is_dir('uploads/gallery'))
					        		{
					        			@mkdir('./uploads/gallery', 0777, TRUE);
					        		}

					        		if(!is_dir('uploads/gallery/mediumsize'))
					        		{
					        			@mkdir('./uploads/gallery/mediumsize', 0777, TRUE);
					        		}
					        		if(!is_dir('uploads/gallery/smallsize'))
					        		{
					        			@mkdir('./uploads/gallery/smallsize', 0777, TRUE);
					        		}

					            $filesCount = count($_FILES['userFiles']['name']);
					            for($i = 0; $i < $filesCount; $i++)
					            {
					                $_FILES['userFile']['name'] = $_FILES['userFiles']['name'][$i];
					                $_FILES['userFile']['type'] = $_FILES['userFiles']['type'][$i];
					                $_FILES['userFile']['tmp_name'] = $_FILES['userFiles']['tmp_name'][$i];
					                $_FILES['userFile']['error'] = $_FILES['userFiles']['error'][$i];
					                $_FILES['userFile']['size'] = $_FILES['userFiles']['size'][$i];
					                $uploadPath = 'uploads/gallery/';
					                $config['upload_path'] = $uploadPath;
					                $config['allowed_types'] = 'gif|jpg|png|jpeg';
					                $this->load->library('upload', $config);
					                $this->upload->initialize($config);
					                if($this->upload->do_upload('userFile'))
					                {

					                    $fileData = $this->upload->data();
					                    
					                      $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/gallery/'.$fileData['file_name'],'./uploads/gallery/mediumsize/'.$fileData['file_name'], $quality = 80,$image_width='400',$image_height='225');

					                   $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/gallery/'.$fileData['file_name'],'./uploads/gallery/smallsize/'.$fileData['file_name'], $quality = 80,$image_width='100',$image_height='100');
                                	
					                    $uploadData[$i]['image'] = $fileData['file_name'];
					                    $uploadData[$i]['album_id'] = $album_id;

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

					                    if(!empty($_POST['featureImage']))
					                    {
					                    	if($_POST['featureImage'][$i] == 'true')
					                    	{
					                    		$uploadData[$i]['featured'] = 1;

					                    	}
					                    	else
					                    	{
					                    		$uploadData[$i]['featured'] = 0;
					                    	}
					                    }

					                    if(!empty($_POST['description']))
					                    {
					                    		$uploadData[$i]['description'] = $this->input->post('description')[$i];


					                    }
					                }
					                else
					                {
					                	echo $this->upload->display_errors();die;
					                }
					            }
							}
							$insert = $this->db->insert_batch('gallery',$uploadData);
				}

			}

			if($album_id > 0)
			{
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Gallery edited successfully.');
						redirect('admin/gallery');
					}
					$data=array('status'=>'success','message'=>'Gallery edited successfully.');
				}
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Gallery added successfully.');
						redirect('admin/gallery');
					}
					$data=array('status'=>'success','message'=>'Gallery added successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/gallery');
				}
				$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}



		}
		else
		{
			print_r($this->form_validation->get_json());die;
			

			if($this->input->is_ajax_request())
			{
				$data['ajax']=$this->form_validation->get_json();
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{
				$data['subview'] = 'gallery/gallery_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}
	
	
	

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,category,featured,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,category,featured,status";
		$totalData=$this->modelbasic->count_all_only('album');
		$totalFiltered=$totalData;

		$result=$this->modelbasic->run_query('album',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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

				$active = '<div  style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-album_id="'.$row["id"].'"></div>';

				$deactive = '<div  style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-album_id="'.$row["id"].'"></div>';
				$images = '';

				$getImages = $this->db->select('*')->from('gallery')->where('album_id',$row['id'])->get()->result_array();


				if(!empty($getImages))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					foreach ($getImages as $keys => $value)
					 {
					 	$images .='<div style="background-image: url('.base_url().'uploads/gallery/smallsize/'.$value['image'].')" class="cell-img"></div>';

					}
					$images .='</div></td>';
				}

				$nestedData['image'] = $images;
				$nestedData['category'] =$row["category"];

				if($row["featured"] == 1)
				{
					$nestedData['feature'] = '<div  onclick="featureGallery('.$row['id'].',0)" class="btn btn-success btn-sm">Featured</div>';
				}
				else
				{
					$nestedData['feature'] = '<div  onclick="featureGallery('.$row['id'].',1)" class="btn btn-danger btn-sm">Un-Featured</div>';
				}
				
				$nestedData['category'] =$row["category"];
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
		$album_id=$this->input->post('album_id',true);

		$responseArray = $this->db->select("*")->from('album')->where('id',$album_id)->get()->row_array();

	    $images=$this->modelbasic->accessDatabase('gallery','*', 'select', '', array('album_id'=>$album_id))->result_array();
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
	    		}
	    		else
	    		{
	    			$selected = '';
	    		}

	    		$coverImage ='<div style="position:relative;left:172px;top:-50px"><label style="position: absolute; top:-5px">Cover</label><input type="radio" data-id="'.$album_id.'" value="'.$image['id'].'" id="coverImage" name="coverImage" class="" '.$selected.' style="position: absolute; left: 86px;top:-1px"></div>';

	    		if($image['featured'] == 1)
	    		{
	    			$featureImage = '<div style="position:relative;left:172px;bottom:46px"><label>Featured</label><input style="position:relative;left:48px;top:2px" type="checkbox"  value="'.$image['featured'].'" checked  onclick="featureImage('.$image['id'].',0)"class="form-check-input"></div>';
	    		}
	    		else
	    		{
	    			$featureImage = '<div style="position:relative;left:172px;bottom:46px"><label>Featured</label><input style="position:relative;left:48px;top:2px" type="checkbox"  value="'.$image['featured'].'" onclick="featureImage('.$image['id'].',1)"class="form-check-input"></div>';
	    		}




	    		$img.='<div style="padding:10px;" class="preview-image preview-show-'.$i.'"><div class="image-cancel" onclick="deleteImage('.$image['id'].')" data-no="'.$i.'">x</div>
	    		<div class="image-zone"><img  id="pro-img-'.$i.'" src="'.base_url().'uploads/gallery/'.$image['image'].'"></div><div><textarea rows="2" style="width:280px;position:absolute;left:200px;bottom:57px;padding:5px;border: 2px solid #1F8EE7" id="description" data-id="'.$image['id'].'" name="description[]" class="form-check-input" placeholder="Enter Description">'.$image['description'].'</textarea></div>'.$featureImage.$coverImage.'</div>';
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

		$res=$this->modelbasic->_update_custom('album','id',$id,$updateData);

		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Gallery activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Gallery deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('album','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Gallery activated successfully.');
					       		redirect('admin/gallery');
					       	}

					       	$responseArray=array('status'=>'success','message'=>'Gallery activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/gallery');
					      		}
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('album','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Gallery deactivated successfully.');
					       		redirect('admin/gallery');
					       	}

					       	$responseArray=array('status'=>'success','message'=>'Gallery deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/gallery');
					      		}
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_gallery = $this->db->select('image')->from('gallery')->where('album_id',$key)->get()->result_array();

						foreach ($old_gallery as  $value)
						{
							if($value['image'] != '')
							{
								$image_name_with_path = "./uploads/gallery/".$value['image'];
								$upload_path = "./uploads/gallery/";
								$image_name_with_path1 = "./uploads/gallery/mediumsize/".$value['image'];
								$upload_path1 = "./uploads/gallery/mediumsize/";

								$image_name_with_path2 = "./uploads/gallery/smallsize/".$value['image'];
								$upload_path2 = "./uploads/gallery/smallsize/";

								$imageName = $value['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
								$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);

							}

							$this->db->where('album_id', $key);
							$res1 = $this->db->delete('gallery');
						}








					}


					$res=$this->modelbasic->_delete('album',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Gallery deleted successfully.');
					       		redirect('admin/gallery');
					       	}

					       	$responseArray=array('status'=>'success','message'=>'Gallery deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/gallery');
					      		}
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again.');
					      	}

				}
				elseif($this->input->post('listaction', TRUE) == '4')
				{
					$updateData = array('featured'=>'1');
					$res=$this->modelbasic->_update_custom('album','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Gallery Featured successfully.');
					       		redirect('admin/gallery');
					       	}

					       	$responseArray=array('status'=>'success','message'=>'Gallery Featured successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/gallery');
					      		}
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '5')
				{
					$updateData = array('featured'=>'0');
					$res=$this->modelbasic->_update_custom('album','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Gallery Un-Featured successfully.');
					       		redirect('admin/gallery');
					       	}

					       	$responseArray=array('status'=>'success','message'=>'Gallery Un-Featured successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/gallery');
					      		}
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}

			}
			$responseArray=array('status'=>'success','message'=>'Gallery Un-Featured successfully.');
		      	$data['ajax']=json_encode($responseArray);
		      	$this->load->view('admin/ajax_view',$data);
		}
	}
	function delete()
	{
		$albumId=$_POST['albumId'];

		$old_gallery = $this->db->select('image')->from('gallery')->where('album_id',$albumId)->get()->result_array();

		foreach ($old_gallery as  $value)
		{
			if($value['image'] != '')
			{
				$image_name_with_path = "./uploads/gallery/".$value['image'];
				$upload_path = "./uploads/gallery/";
				$image_name_with_path1 = "./uploads/gallery/mediumsize/".$value['image'];
				$upload_path1 = "./uploads/gallery/mediumsize/";

				$image_name_with_path2 = "./uploads/gallery/smallsize/".$value['image'];
				$upload_path2 = "./uploads/gallery/smallsize/";

				$imageName = $value['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);

			}

			$this->db->where('album_id', $albumId);
			$res1 = $this->db->delete('gallery');
		}



		$res=$this->modelbasic->_delete('album',$albumId);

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

			$imageId=$_POST['albumId'];

			$GalleryIamge = $this->db->select('image')->from('gallery')->where('id',$imageId)->get()->row_array();

			if($GalleryIamge['image'] != '')
			{

				$image_name_with_path = "./uploads/gallery/".$GalleryIamge['image'];
				$upload_path = "./uploads/gallery/";
				$image_name_with_path1 = "./uploads/gallery/mediumsize/".$GalleryIamge['image'];
				$upload_path1 = "./uploads/gallery/mediumsize/";

				$image_name_with_path2 = "./uploads/gallery/smallsize/".$GalleryIamge['image'];
				$upload_path2 = "./uploads/gallery/smallsize/";

				$imageName = $GalleryIamge['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);


			}

			$res=$this->modelbasic->_delete('gallery',$imageId);

			if($res == 1)
			{
				echo TRUE;
			}
			else
			{
				echo FALSE;
			}

		}

	function featureImageOnEdit()
	{
		$imageId=$_POST['imageId'];
		$featured=$_POST['featured'];

		$updateData=array('featured'=>$featured);

		$res=$this->modelbasic->_update_custom('gallery','id',$imageId,$updateData);

		if($res > 0)
	       {
	       		if($featured == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Image Featured successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Image Un-Featured successfully.');
	       		}

	      	}
	      	else
	      	{
	      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
	      	}

	      	$data['ajax']=json_encode($responseArray);
	      	$this->load->view('admin/ajax_view',$data);


	}
	
	function coverImageOnEdit()
	{
			$checkValue=$_POST['checkValue'];
			$previousData=array('coverImage'=>1);


			$albumId = $this->db->select('album_id')->from('gallery')->where('id',$checkValue)->get()->row_array();
			if($albumId > 0)
			{
				$result = $this->modelbasic->_update_custom('gallery','album_id',$albumId['album_id'],array('coverImage'=>0));

				if($result > 0)
				{

							$outPut = $this->modelbasic->_update_custom('gallery','id',$checkValue,$previousData);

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

	function opentoaddDescription()
		{
			$album_id=$this->input->post('album_id',true);
			$responseArray= $this->db->select('*')->from('gallery')->where('album_id',$album_id)->get()->result_array();
			$html = '';
			$html .= '<fieldset>';
			if(!empty($responseArray))
			{
				foreach ($responseArray as $key => $value) {

					$html .=  '<div class="steps-w">
					    <div class="step-contents">
					        <div class="step-content active" id="stepContent1">';
					        $html .=  '<div class="row" id="single_img-'.$value["id"].'" style="margin-bottom: 10px"><div class="col-sm-6"><img src="'.base_url().'uploads/gallery/mediumsize/'.$value['image'].'"/></div><div class="form-group col-sm-6"><textarea class="form-control" name="description['.$value["id"].']" placeholder="Description(Max 150 letters)" maxlength="150">'.$value["description"].'</textarea><span></span></div>';
					        $html .= '</div></div>';
				         }
				           $html .=' <div class="form-buttons-w text-right">
				                <button type="submit" onclick="getFormInfo()" id="submitFormAlbum" class="btn btn-primary">Submit</button>
				            </div>
				        </div>
				    </div>
				</div>';

			}
			else
			{
				$html .='<h5 class="text-center">No images found</h5>';
			}
			$html .= '<input type="hidden" name="album_id" value="'.$album_id.'"></div></fieldset>';
			echo $html;
		}

		function featureAlbum()
		{
			$albumId=$_POST['albumId'];
			$featuredId=$_POST['featuredId'];

			$updateData=array('featured'=>$featuredId);

			$res=$this->modelbasic->_update_custom('album','id',$albumId,$updateData);

			if($res > 0)
		       {
		       		if($featuredId == '1')
		       		{
		       			$responseArray=array('status'=>'success','message'=>'Album Featured successfully.');
		       		}
		       		else
		       		{
		       			$responseArray=array('status'=>'success','message'=>'Album Un-Featured successfully.');
		       		}

		      	}
		      	else
		      	{
		      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
		      	}

		      	$data['ajax']=json_encode($responseArray);
		      	$this->load->view('admin/ajax_view',$data);


		}
}
