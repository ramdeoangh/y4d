<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Coreteam extends CI_Controller 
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
		$data['subview'] = 'admin/coreteam/coreteam_view';
		$this->load->view('admin/_main_layout', $data);
	}

	


	public function addedit($coreteamId='')
	{

		$coreteamId = $_POST['coreteamId'];
		
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required');            
		

		if($coreteamId=='')   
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
			
			$coreteamData = array('fullname'=>$fullname,'designation'=>$designation);

			if(isset($_FILES['image']) && $_FILES['image']['name']!='')
			{
				if($coreteamId !='')
				{
					$old_coreteam_img = $this->db->select('image')->from('coreteam')->where('id',$coreteamId)->get()->row_array();

					if($old_coreteam_img['image'] != '')
					{
						$image_name_with_path = "./uploads/coreteam/".$old_coreteam_img['image'];
						$upload_path = "./uploads/coreteam/";

						$image_name_with_path_thumbs = "./uploads/coreteam/mediumsize/".$old_coreteam_img['image'];
						$upload_path_thumbs = "./uploads/coreteam/mediumsize/";

						$image_name_with_path_thumbs1 = "./uploads/coreteam/smallsize/".$old_coreteam_img['image'];
						$upload_path_thumbs1 = "./uploads/coreteam/smallsize/";
						
						$imageName = $old_coreteam_img['image'];

						$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
					}
				}

				$foldername = 'coreteam';
				$fileName = 'image';
				$imgNAME = $this->modelbasic->uploadImage($foldername,$fileName);	
				$coreteamData['image'] = $imgNAME;
			}

		

			if($coreteamId != '' && $coreteamId > 0)
			{
				unset($coreteamData['status']);
				$updated=$this->modelbasic->_update_custom('coreteam','id',$coreteamId,$coreteamData);
				
			}
			else
			{
				$coreteamId=$this->modelbasic->_insert('coreteam',$coreteamData);
				
			}

			if($coreteamId > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Core team Updated Successfully.');
						redirect('admin/coreteam');
					}  
					$data=array('status'=>'success','message'=>'Core team Updated Successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Core team Added Successfully.');
						redirect('admin/coreteam');
					}  
					$data=array('status'=>'success','message'=>'Core team Added Successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/coreteam');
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
		$totalData=$this->modelbasic->count_all_only('coreteam');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('coreteam',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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
			
				$active = '<div data-toggle="tooltip" data-title="Complete" class="status-pill green" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-coreteam_id="'.$row["id"].'"></div>';

				$deactive = '<div data-toggle="tooltip" data-title="Complete" class="status-pill red" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-coreteam_id="'.$row["id"].'"></div>';

				/*$active = '<input type="checkbox" id="checkbox" />';
				$deactive = '<input type="checkbox" id="checkbox" />';*/
				
				$images = '';

				if(!empty($row['image']))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					
					 	$images .='<div style="background-image: url('.base_url().'uploads/coreteam/smallsize/'.$row['image'].')" class="cell-img"></div>';

					
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;
				$nestedData['fullname'] =$row["fullname"];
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
		$coreteam_id=$this->input->post('coreteam_id',true);
		$where_array=array('id'=>$coreteam_id);
	    $responseArray = $this->db->select('*')->from('coreteam')->where('id',$coreteam_id)->get()->row_array();
	   
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('coreteam','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Core team activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Core team deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('coreteam','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Core team activated successfully.');
					       		redirect('admin/coreteam');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Core team activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/coreteam');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('coreteam','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Core team deactivated successfully.');
					       		redirect('admin/coreteam');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Core team deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/coreteam');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_coreteam = $this->db->select('image')->from('coreteam')->where('id',$key)->get()->row_array();
						
							if($old_coreteam['image'] != '')
							{
								$image_name_with_path = "./uploads/coreteam/".$old_coreteam['image'];
								$upload_path = "./uploads/coreteam/";

								$image_name_with_path_thumbs = "./uploads/coreteam/mediumsize/".$old_coreteam['image'];
								$upload_path_thumbs = "./uploads/coreteam/mediumsize/";

								$image_name_with_path_thumbs1 = "./uploads/coreteam/smallsize/".$old_coreteam['image'];
								$upload_path_thumbs1 = "./uploads/coreteam/smallsize/";

								$imageName = $old_coreteam['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
								$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
								
							}
					}

					
					$res=$this->modelbasic->_delete('coreteam',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Core team deleted successfully.');
					       		redirect('admin/coreteam');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Core team deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/coreteam');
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

		$coreteam_id=$_POST['coreteam_id'];
		if($coreteam_id !='')
		{
			$old_coreteam = $this->db->select('image')->from('coreteam')->where('id',$coreteam_id)->get()->row_array();

			if($old_coreteam['image'] != '')
			{
				$image_name_with_path = "./uploads/coreteam/".$old_coreteam['image'];
				$upload_path = "./uploads/coreteam/";

				$image_name_with_path_thumbs = "./uploads/coreteam/mediumsize/".$old_coreteam['image'];
				$upload_path_thumbs = "./uploads/coreteam/mediumsize/";

				$image_name_with_path_thumbs1 = "./uploads/coreteam/smallsize/".$old_coreteam['image'];
				$upload_path_thumbs1 = "./uploads/coreteam/smallsize/";

				$imageName = $old_coreteam['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path_thumbs,$imageName,$upload_path_thumbs);
				$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
				
			}
		}
		
		$res=$this->modelbasic->_delete('coreteam',$coreteam_id);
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
