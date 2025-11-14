<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Testimonials extends CI_Controller 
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
		$data['subview'] = 'admin/testimonials/testimonials_view';
		$this->load->view('admin/_main_layout', $data);
	}

	


	public function addedit($testimonialId='')
	{

		$testimonialId = $_POST['testimonialId'];
		
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required');            
		$this->form_validation->set_rules('testimonial', 'Your Testimonial', 'required');  

		if($testimonialId=='')   
		{
			if(isset($_FILES['image']) && $_FILES['image']['name']=='')
			{
				$this->form_validation->set_rules('image', 'Image', 'required');  
			}
		}               
		
		if ($this->form_validation->run())
		{
			$fullname=$this->input->post('fullname',TRUE);
			$testimonial=$this->input->post('testimonial',TRUE);
			
			$testimonialData = array('fullname'=>$fullname,'testimonial'=>$testimonial);

			if(isset($_FILES['image']) && $_FILES['image']['name']!='')
			{
				if($testimonialId !='')
				{
					$old_testimonial_img = $this->db->select('image')->from('testimonial')->where('id',$testimonialId)->get()->row_array();

					if($old_testimonial_img['image'] != '')
					{
						$image_name_with_path = "./uploads/testimonial/".$old_testimonial_img['image'];
						$upload_path = "./uploads/testimonial/";

						$image_name_with_path_thumbs1 = "./uploads/testimonial/mediumsize/".$old_testimonial_img['image'];
						$upload_path_thumbs1 = "./uploads/testimonial/mediumsize/";

						$image_name_with_path_thumbs2 = "./uploads/testimonial/smallsize/".$old_testimonial_img['image'];
						$upload_path_thumbs2 = "./uploads/testimonial/smallsize/";
						
						$imageName = $old_testimonial_img['image'];

						$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
						$this->modelbasic->unlinkImage($image_name_with_path_thumbs1,$imageName,$upload_path_thumbs1);
					}
				}

				$foldername = 'testimonial';
				$fileName = 'image';
				$imgNAME = $this->modelbasic->uploadImage($foldername,$fileName);	
				$testimonialData['image'] = $imgNAME;
			}

		

			if($testimonialId != '' && $testimonialId > 0)
			{
				unset($testimonialData['status']);
				$updated=$this->modelbasic->_update_custom('testimonial','id',$testimonialId,$testimonialData);
				
			}
			else
			{
				$testimonialId=$this->modelbasic->_insert('testimonial',$testimonialData);
				
			}

			if($testimonialId > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Testimonial Edited Successfully.');
						redirect('admin/testimonial');
					}  
					$data=array('status'=>'success','message'=>'Testimonial Edited Successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Testimonial Added Successfully.');
						redirect('admin/testimonial');
					}  
					$data=array('status'=>'success','message'=>'Testimonial Added Successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/testimonial');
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
		$_POST['columns']='id,fullname,testimonial,image,status';
		$requestData = $_REQUEST;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,fullname,testimonial,image,status";
		$totalData=$this->modelbasic->count_all_only('testimonial');
		$totalFiltered=$totalData;
		
		$result=$this->modelbasic->run_query('testimonial',$requestData,$columns,$selectColumns,'','','','','','id','desc');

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
			
				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-testimonial_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Deactive" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-testimonial_id="'.$row["id"].'"></div>';

				$images = '';				

				
				
				if(!empty($row['image']))
				{
					$images .= '<td class="text-center"><div class="cell-image-list">';
					
					 	$images .='<div style="background-image: url('.base_url().'uploads/testimonial/smallsize/'.$row['image'].')" class="cell-img"></div>';

					
					$images .='</div></td>';		
				}
				
				$nestedData['image'] = $images;

		
				$nestedData['fullname'] ='<b>'.$row["fullname"].'</b>';
				$nestedData['testimonial'] =$row["testimonial"];
				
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
		$testimonial_id=$this->input->post('testimonial_id',true);
		$where_array=array('id'=>$testimonial_id);
	    $responseArray = $this->db->select('*')->from('testimonial')->where('id',$testimonial_id)->get()->row_array();

		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{

		$updateData=array('status'=>$status);

		$res=$this->modelbasic->_update_custom('testimonial','id',$id,$updateData);
		
		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Testimonial activated successfully.');
	       		}
	       		else
	       		{
	       			$responseArray=array('status'=>'success','message'=>'Testimonial deactivated successfully.');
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
					$res=$this->modelbasic->_update_custom('testimonial','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Testimonial activated successfully.');
					       		redirect('admin/testimonials');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Testimonial activated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/testimonials');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('testimonial','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Testimonial deactivated successfully.');
					       		redirect('admin/testimonials');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Testimonial deactivated successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/testimonials');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					if($key !='')
					{
						$old_testimonial = $this->db->select('image')->from('testimonial')->where('id',$key)->get()->row_array();
						
							if($old_testimonial['image'] != '')
							{
								$image_name_with_path = "./uploads/testimonials/".$old_testimonial['image'];
								$upload_path = "./uploads/testimonials/";

								$image_name_with_path1 = "./uploads/testimonials/mediumsize/".$old_testimonial['image'];
								$upload_path1 = "./uploads/partner/mediumsize/";

								$image_name_with_path2 = "./uploads/testimonials/smallsize/".$old_testimonial['image'];
								$upload_path2 = "./uploads/partner/smallsize/";

								$imageName = $old_testimonial['image'];

								$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
								$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
								$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
								
							}
					}

					
					$res=$this->modelbasic->_delete('testimonial',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Testimonial deleted successfully.');
					       		redirect('admin/testimonials');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Testimonial deleted successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/testimonials');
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

		$testimonial_id=$_POST['testimonial_id'];
		if($testimonial_id !='')
		{
			$old_testimonial = $this->db->select('image')->from('testimonial')->where('id',$testimonial_id)->get()->row_array();

			if($old_testimonial['image'] != '')
			{
				$image_name_with_path = "./uploads/testimonials/".$old_testimonial['image'];
				$upload_path = "./uploads/testimonials/";

				$image_name_with_path1 = "./uploads/testimonials/mediumsize/".$old_testimonial['image'];
				$upload_path1 = "./uploads/partner/mediumsize/";

				$image_name_with_path2 = "./uploads/testimonials/smallsize/".$old_testimonial['image'];
				$upload_path2 = "./uploads/partner/smallsize/";

				$imageName = $old_testimonial['image'];

				$this->modelbasic->unlinkImage($image_name_with_path,$imageName,$upload_path);
				$this->modelbasic->unlinkImage($image_name_with_path1,$imageName,$upload_path1);
				$this->modelbasic->unlinkImage($image_name_with_path2,$imageName,$upload_path2);
				
			}
		}
		
		$res=$this->modelbasic->_delete('testimonial',$testimonial_id);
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
