<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Mediatalk extends CI_Controller 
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

	public function index()
	{
		$data['subview'] = 'admin/mediatalk/mediatalk_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function addedit($media_id='')
	{
		/*print_r($_POST);
		print_r($_FILES);die;
		*/
		$media_id = $_POST['media_id'];


		
		  if($_POST['video']!="" || $_POST['link']!="" || $_FILES['video_link']['name']!='' || $_FILES['image']['name']!='' || ( isset($_POST['video_link']) && $_POST['video_link']!="") || ( isset($_POST['image']) && $_POST['image']!=""))
		  {

			$mediaData =[];
			$video=$this->input->post('video',TRUE);
			$link = "";
			
			if($_POST['link'] != '')
			{
				
				$link=$this->input->post('link',TRUE);
			}
		

				if($video=='1')
				{
					
					$mediaData = array('video'=>$video,'link'=>$link);
					//print_r($mediaData);				
				}
				else if($video=='2')
				{
					$mediaData= array('video'=>$video);
					if(isset($_FILES['video_link']) && $_FILES['video_link']['name']!='')
					{
						
							if(!is_dir('uploads/MediatalkImage'))
							{
								@mkdir('./uploads/MediatalkImage', 0777, TRUE);
							}
							$this->load->library('upload');
							$this->load->library('image_lib');
							$config['upload_path'] = './uploads/MediatalkImage/';
							$config['allowed_types'] ="mp4";
							$this->upload->initialize($config);
							if($this->upload->do_upload('video_link'))
							{	
				          		$img =  $this->upload->data();
				          		$mediaData['link'] =$img['file_name'];
							}
							
					}
					
				}
				else
				{
					
					$mediaData['video'] = "";
				}



				if(isset($_FILES['image']) && $_FILES['image']['name']!='')
				{
					if($media_id > 0)
					{
						$old_media_img = $this->db->select('image')->from('mediatalk')->where('id',$media_id)->get()->row_array();	

						if($old_media_img['image'] != '')
						{
							$image_name_with_path = "./uploads/MediatalkImage/".$old_media_img['image'];
							$upload_path = "./uploads/MediatalkImage/";

							$image_name_with_path_thumbs = "./uploads/MediatalkImage/thumbs/".$old_media_img['image'];
							$upload_path_thumbs = "./uploads/MediatalkImage/thumbs/";

							$imageName = $old_media_img['image'];
							$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
							$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
						}
					}			

					$foldername = 'MediatalkImage';
					$fileName = 'image';
					$imgNAME = $this->modelbasic->uploadImage($foldername,$fileName);
					$mediaData['image'] = $imgNAME;
					
				}

				 
				if($media_id != '' && $media_id > 0)
				{

					$updated=$this->modelbasic->_update_custom('mediatalk','id',$media_id,$mediaData);
					
				}
				else
				{
					$media_id=$this->modelbasic->_insert('mediatalk',$mediaData);
					
				}

			if($media_id > 0)
			{
				//echo "hii";
				if(isset($updated) && $updated)
				{
					
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Media Talk updated successfully.');
						redirect('admin/mediatalk');
					}  
					$data=array('status'=>'success','message'=>'Media Talk updated successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Media Talk added successfully.');
						redirect('admin/mediatalk');
					} 
					$data=array('status'=>'success','message'=>'Media Talk added successfully.');
					
				}
				
			}
		  }
		  else
		  {
		  	$data=array('status'=>'fail','message'=>'Please provide any deatil to add media.');
		  }
		  $data['ajax']=json_encode($data);
		  $this->load->view('admin/ajax_view',$data);

	}

	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,video,image,link,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,video,image,link,status";
		$totalData=$this->modelbasic->count_all_only('mediatalk');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('mediatalk',$requestData,$columns,$selectColumns,'','','','','','id','desc');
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
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-media_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Deactive" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-media_id="'.$row["id"].'"></div>';

				$nestedData['video'] =$row["video"];
				$nestedData['link'] =$row["link"];

				$images = '';				

				
				
				if(!empty($row['image']))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					
					 	$images .='<div style="background-image: url('.base_url().'uploads/MediatalkImage/'.$row['image'].')" class="cell-img"></div>';

					
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;
				
				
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
		$media_id=$this->input->post('media_id',true);
		$where_array=array('id'=>$media_id);
	    $responseArray = $this->db->select('*')->from('mediatalk')->where('id',$media_id)->get()->row_array();
	   
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('mediatalk','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Media Talk status activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Media Talk status deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('mediatalk','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Media Talkstatus activate successfully.');
					       		redirect('admin/mediatalk');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Media Talk status activate successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/mediatalk');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('mediatalk','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Media Talk status deactivated successfully.');
					       		redirect('admin/mediatalk');
					       	}  

					       $responseArray=array('status'=>'success','message'=>'Media Talk status deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/mediatalk');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_mediatalk = $this->db->select('image')->from('mediatalk')->where('id',$key)->get()->row_array();
						
							if($old_mediatalk['image'] != '')
							{
								$image_name_with_path = "./uploads/MediatalkImage/".$old_mediatalk['image'];
								$upload_path = "./uploads/MediatalkImage/";

								$image_name_with_path_thumbs = "./uploads/MediatalkImage/thumbs/".$old_mediatalk['image'];
								$upload_path_thumbs = "./uploads/MediatalkImage/thumbs/";

								$imageName = $old_mediatalk['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
								
							}
					}

					
					$res=$this->modelbasic->_delete('mediatalk',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Media Talk deleted successfully.');
					       		redirect('admin/mediatalk');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Media Talk deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/mediatalk');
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

		$media_id=$_POST['media_id'];
		if($media_id !='')
		{
			$old_mediatalk = $this->db->select('image')->from('mediatalk')->where('id',$media_id)->get()->row_array();

			if($old_mediatalk['image'] != '')
			{
				$image_name_with_path = "./uploads/MediatalkImage/".$old_mediatalk['image'];
				$upload_path = "./uploads/MediatalkImage/";

				$image_name_with_path_thumbs = "./uploads/MediatalkImage/thumbs/".$old_mediatalk['image'];
				$upload_path_thumbs = "./uploads/MediatalkImage/thumbs/";
				$imageName = $old_mediatalk['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
				
			}
		}
		
		$res=$this->modelbasic->_delete('mediatalk',$media_id);
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
		
	}

}
