<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Advisors extends CI_Controller 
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
		$data['subview'] = 'admin/advisors/advisors_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function addedit($advisorsId='')
	{

		$advisorsId = $_POST['advisorsId'];
		
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required');            
		

		if($advisorsId=='')   
		{
			if(isset($_FILES['image']) && $_FILES['image']['name']=='')
			{
				$this->form_validation->set_rules('image', 'Image', 'required');  
			}
		}               
		
		if ($this->form_validation->run())
		{
			$fullname=$this->input->post('fullname',TRUE);
			$designation=$this->input->post('designation',TRUE);
			
			$advisorsData = array('fullname'=>$fullname,'designation'=>$designation,'status'=>1);

			if(isset($_FILES['image']) && $_FILES['image']['name']!='')
			{
				if($advisorsId !='')
				{
					$old_advisors_img = $this->db->select('image')->from('advisors')->where('id',$advisorsId)->get()->row_array();

					if($old_advisors_img['image'] != '')
					{
						$image_name_with_path = "./uploads/advisors/".$old_advisors_img['image'];
						$upload_path = "./uploads/advisors/";

						$image_name_with_path_thumbs = "./uploads/advisors/mediumsize/".$old_advisors_img['image'];
						$image_name_with_path_thumbs1 = "./uploads/advisors/smallsize/".$old_advisors_img['image'];
						$upload_path_thumbs = "./uploads/advisors/mediumsize/";
						$upload_path_thumbs1 = "./uploads/advisors/smallsize/";
						
						$imageName = $old_advisors_img['image'];

						$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
					}
				}

				$foldername = 'advisors';
				$fileName = 'image';
				$imgNAME = $this->uploadImage($foldername,$fileName);	
				$advisorsData['image'] = $imgNAME;
			}

		


			if($advisorsId != '' && $advisorsId > 0)
			{
				unset($advisorsData['status']);
				$updated=$this->modelbasic->_update_custom('advisors','id',$advisorsId,$advisorsData);
				
			}
			else
			{
				$advisorsId=$this->modelbasic->_insert('advisors',$advisorsData);
				
			}

			if($advisorsId > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Advisors Updated Successfully.');
						redirect('admin/advisors');
					}  
					$data=array('status'=>'success','message'=>'Advisors Updated Successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Advisors Added Successfully.');
						redirect('admin/advisors');
					}  
					$data=array('status'=>'success','message'=>'Advisors Added Successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/advisors');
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
			
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,fullname,designation,image,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,fullname,designation,image,status";
		$totalData=$this->modelbasic->count_all_only('advisors');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('advisors',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-advisors_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Deactive" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-advisors_id="'.$row["id"].'"></div>';

				/*$active = '<input type="checkbox" id="checkbox" />';
				$deactive = '<input type="checkbox" id="checkbox" />';*/
				
				$images = '';

				if(!empty($row['image']))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					
					 	$images .='<div style="background-image: url('.base_url().'uploads/advisors/smallsize/'.$row['image'].')" class="cell-img"></div>';

					
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;
				$nestedData['fullname'] ='<b>'.$row["fullname"].'</b>';
				$nestedData['designation'] =$row["designation"];
				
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
		$advisors_id=$this->input->post('advisors_id',true);
		$where_array=array('id'=>$advisors_id);
	    $responseArray = $this->db->select('*')->from('advisors')->where('id',$advisors_id)->get()->row_array();
	   
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('advisors','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Advisors activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Advisors deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('advisors','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Advisors activated successfully.');
					       		redirect('admin/advisors');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Advisors activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/advisors');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('advisors','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Advisors deactivated successfully.');
					       		redirect('admin/advisors');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Advisors deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/advisors');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_advisors = $this->db->select('image')->from('advisors')->where('id',$key)->get()->row_array();
						
							if($old_advisors['image'] != '')
							{
								$image_name_with_path = "./uploads/advisors/".$old_advisors['image'];
								$upload_path = "./uploads/advisors/";

								$image_name_with_path_thumbs = "./uploads/advisors/thumbs/".$old_advisors['image'];
								$image_name_with_path_thumbs1 = "./uploads/advisors/smallsize/".$old_advisors_img['image'];
								$upload_path_thumbs = "./uploads/advisors/mediumsize/";
								$imageName = $old_advisors['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
								$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
								
							}
					}

					
					$res=$this->modelbasic->_delete('advisors',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Advisors deleted successfully.');
					       		redirect('admin/advisors');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Advisors deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/advisors');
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

		$advisors_id=$_POST['advisors_id'];
		if($advisors_id !='')
		{
			$old_advisors = $this->db->select('image')->from('advisors')->where('id',$advisors_id)->get()->row_array();

			if($old_advisors['image'] != '')
			{
				$image_name_with_path = "./uploads/advisors/".$old_advisors['image'];
				$upload_path = "./uploads/advisors/";

				$image_name_with_path_thumbs = "./uploads/advisors/mediumsize/".$old_advisors['image'];
				$upload_path_thumbs = "./uploads/advisors/thumbs/";


				$image_name_with_path_thumbs1 = "./uploads/advisors/smallsize/".$old_advisors['image'];
				$upload_path_thumbs1 = "./uploads/advisors/thumbs/";
			

				$imageName = $old_advisors['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
				$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
				
			}
		}
		
		$res=$this->modelbasic->_delete('advisors',$advisors_id);
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
		
	}

		public function uploadImage($foldername,$fileName)
		{

			if(!is_dir('uploads/'.$foldername))
			{
				@mkdir('./uploads/'.$foldername, 0777, TRUE);
			}

			if(!is_dir('uploads/'.$foldername.'/mediumsize'))
			{
				@mkdir('./uploads/'.$foldername.'/mediumsize', 0777, TRUE);
			}
			if(!is_dir('uploads/'.$foldername.'/smallsize'))
			{
				@mkdir('./uploads/'.$foldername.'/smallsize', 0777, TRUE);
			}
		
			
				$this->load->library('upload');
				$this->load->library('image_lib');
				$config['upload_path'] = './uploads/'.$foldername.'/';
				$config['allowed_types'] ='gif|jpg|png|jpeg';
				$this->upload->initialize($config);
				if($this->upload->do_upload($fileName))
				{		 
		
	           $img =  $this->upload->data();

	              $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/advisors/'.$img['file_name'],'./uploads/advisors/mediumsize/'.$img['file_name'], $quality = 80,$image_width='250',$image_height='150');

	           $this->modelbasic->ImageCropMaster($max_width='', $max_height='', './uploads/advisors/'.$img['file_name'],'./uploads/advisors/smallsize/'.$img['file_name'], $quality = 80,$image_width='78',$image_height='78');
				   

				return $img['file_name'];
				}			

		}

}
