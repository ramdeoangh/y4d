<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Partner extends CI_Controller 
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
		$data['subview'] = 'admin/partner/partner_view';
		$this->load->view('admin/_main_layout', $data);
	}

	


	public function addedit($partnerId='')
	{

		$partnerId = $_POST['partnerId'];
		
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required');            
		

		if($partnerId=='')   
		{
			if(isset($_FILES['image']) && $_FILES['image']['name']=='')
			{
				$this->form_validation->set_rules('image', 'Image', 'required');  
			}
		}               
		
		if ($this->form_validation->run())
		{
			$fullname=$this->input->post('fullname',TRUE);
			$link=$this->input->post('link',TRUE);
			
			$partnerData = array('fullname'=>$fullname,'link'=>$link);

			if(isset($_FILES['image']) && $_FILES['image']['name']!='')
			{
				if($partnerId !='')
				{
					$old_partner_img = $this->db->select('image')->from('partner')->where('id',$partnerId)->get()->row_array();

					if($old_partner_img['image'] != '')
					{
						$image_name_with_path = "./uploads/partner/".$old_partner_img['image'];
						$upload_path = "./uploads/partner/";

						$image_name_with_path_thumbs1 = "./uploads/partner/mediumsize/".$old_partner_img['image'];
						$upload_path_thumbs1 = "./uploads/partner/mediumsize/";

						$image_name_with_path_thumbs2 = "./uploads/partner/smallsize/".$old_partner_img['image'];
						$upload_path_thumbs2 = "./uploads/partner/smallsize/";
						
						$imageName = $old_partner_img['image'];

						$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
					}
				}

				$foldername = 'partner';
				$fileName = 'image';
				$imgNAME = $this->modelbasic->uploadImage($foldername,$fileName);	
				$partnerData['image'] = $imgNAME;
			}

		

			if($partnerId != '' && $partnerId > 0)
			{
				unset($partnerData['status']);
				$updated=$this->modelbasic->_update_custom('partner','id',$partnerId,$partnerData);
				
			}
			else
			{
				$partnerId=$this->modelbasic->_insert('partner',$partnerData);
				
			}

			if($partnerId > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Partner Updated Successfully.');
						redirect('admin/partner');
					}  
					$data=array('status'=>'success','message'=>'Partner Updated Successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Partner Added Successfully.');
						redirect('admin/partner');
					}  
					$data=array('status'=>'success','message'=>'Partner Added Successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/partner');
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
		$_POST['columns']='id,fullname,image,link,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,fullname,image,link,status";
		$totalData=$this->modelbasic->count_all_only('partner');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('partner',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-partner_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-partner_id="'.$row["id"].'"></div>';

				/*$active = '<input type="checkbox" id="checkbox" />';
				$deactive = '<input type="checkbox" id="checkbox" />';*/
				
				$images = '';

				if(!empty($row['image']))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					
					 	$images .='<a href="'.$row["link"].'"><div style="background-image: url('.base_url().'uploads/partner/smallsize/'.$row['image'].')" class="cell-img"></div></a>';

					
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;
				$nestedData['fullname'] ='<b>'.$row["fullname"].'</b>';
				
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
		$partner_id=$this->input->post('partner_id',true);
		$where_array=array('id'=>$partner_id);
	    $responseArray = $this->db->select('*')->from('partner')->where('id',$partner_id)->get()->row_array();
	   
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('partner','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Partner activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Partner deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('partner','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Partner activated successfully.');
					       		redirect('admin/partner');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Partner activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/partner');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('partner','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Partner deactivated successfully.');
					       		redirect('admin/partner');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Partner deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/partner');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_partner = $this->db->select('image')->from('partner')->where('id',$key)->get()->row_array();
						
							if($old_partner['image'] != '')
							{
								$image_name_with_path = "./uploads/partner/".$old_partner['image'];
								$upload_path = "./uploads/partner/";

								$image_name_with_path1 = "./uploads/partner/mediumsize/".$old_partner['image'];
								$upload_path1 = "./uploads/partner/mediumsize/";

								$image_name_with_path2 = "./uploads/partner/smallsize/".$old_partner['image'];
								$upload_path2 = "./uploads/partner/smallsize/";

								$imageName = $old_partner['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
								$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
								
							}
					}

					
					$res=$this->modelbasic->_delete('partner',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Partner deleted successfully.');
					       		redirect('admin/partner');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Partner deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/partner');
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

		$partner_id=$_POST['partner_id'];
		if($partner_id !='')
		{
			$old_partner = $this->db->select('image')->from('partner')->where('id',$partner_id)->get()->row_array();

			if($old_partner['image'] != '')
			{
				$image_name_with_path = "./uploads/partner/".$old_partner['image'];
				$upload_path = "./uploads/partner/";


				$image_name_with_path1 = "./uploads/partner/mediumsize/".$old_partner['image'];
				$upload_path1 = "./uploads/partner/mediumsize/";

				$image_name_with_path2 = "./uploads/partner/smallsize/".$old_partner['image'];
				$upload_path2 = "./uploads/partner/smallsize/";


				
				$imageName = $old_partner['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
				
			}
		}
		
		$res=$this->modelbasic->_delete('partner',$partner_id);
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
