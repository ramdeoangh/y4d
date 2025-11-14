<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Users extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		$this->load->library('form_validation');
	}

	public function index(){
		$data['subview'] = 'admin/users/users_view';
		$this->load->view('admin/_main_layout', $data);
	}



	public function isUniqueEmail($email,$userId)
	{
		$userId=$this->modelbasic->getValue('users','id',array('email'=>$email,'id !='=>$userId));

		if($userId == '')
		{
			return TRUE;
		}
		else
		{
			$this->form_validation->set_message('isUniqueEmail', '{field} must contain a unique value');
			return FALSE;
		}
	}

	public function addedit($userId='')
	{

		$userId = $_POST['userId'];

		//$SESSIONUSERID=$this->session->userdata('user_id');
		//$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('firstname', 'First Name', 'required');            
		$this->form_validation->set_rules('lastname', 'Last Name', 'required');    
		
		if($userId != '' && $userId > 0)
		{
			
			 $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_isUniqueEmail['.$userId.']');  		
		}
		else
		{
			
			 $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');  	
			
		}

  
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
	
		if ($this->form_validation->run())
		{

			$firstname=$this->input->post('firstname',TRUE);
			$lastname=$this->input->post('lastname',TRUE);
			$email=$this->input->post('email',TRUE);
			$password=$this->input->post('password',TRUE);
			$phone=$this->input->post('phone',TRUE);

			if($userId != '' && $userId > 0)
			{
				$password= $this->input->post('password');	
			}
			else
			{
				$password= md5($this->input->post('password'));	
			}

			$userData = array('firstname'=>$firstname,'lastname'=>$lastname,'password'=>$password,'email'=>$email,'phone'=>$phone);

	
			if($userId != '' && $userId > 0)
			{
				//echo "hii";die;
				unset($userData['status']);
				$updated=$this->modelbasic->_update_custom('users','id',$userId,$userData);

				if($updated > 0)
				{
					
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'User updated successfully');
							redirect('users');
						}  
						$data=array('status'=>'success','message'=>'User updated successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/users');
					}  

					$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
					$data['ajax']=json_encode($data);
					$this->load->view('admin/ajax_view',$data);
				}
				
			}
			else
			{

				$userData['timecreated']=time();
				$userData['timemodified']=time();
				$userData['status']='1';
				$result = $this->modelbasic->_insert('users',$userData);

				if($result > 0)
				{   
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'User added successfully');
							redirect('admin/users');
						}  
						$data=array('status'=>'success','message'=>'User added successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/users');
					}  

					$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
					$data['ajax']=json_encode($data);
					$this->load->view('ajax_view',$data);
				} 

				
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
				$data['subview'] = 'admin/users/users_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,firstname,lastname,name,email,phone,status';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,firstname,lastname,CONCAT(firstName, ' ', lastName) as name,email,phone,status";
		$totalData=$this->modelbasic->count_all_only('users');
		$totalFiltered=$totalData;
		$concatColumns='firstName,lastName';

		$result=$this->modelbasic->run_query('users',$requestData,$columns,$selectColumns,$concatColumns,'','','','','id','desc');

		//$result=$this->modelbasic->run_query('users',$requestData,$columns,$selectColumns,$concatColumns,'name');//->result_array();
	
		if( !empty($requestData['search']['value']) )
		{
			$totalFiltered=count($result);
		}
		$data = array();
		$panelcolors= array('primary','info','danger','purple','success','warning','violet','indigo','blue','teal','green','orange','brown','grey','slate','pink');
		$textcolors=array('primary','info','danger','custom','success','warning');
	
		if(!empty($result))
		{
			
			foreach ($result as $row)
			{

				$nestedData=array();
				$nestedData['chk'] = '<div class="checkbox"><label for="check-'.$row["id"].'"><input type="checkbox" name="checkall['.$row["id"].']" class="control-primary case check-box"  id="check-'.$row["id"].'" data-index="'.$row["id"].'"></label></div>';

				$nestedData['user_id'] =$row["id"];

				
				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i class="os-icon os-icon-edit-32" title="Edit"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			

				$active = '<div  style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-userid="'.$row["id"].'"></div>';

				$deactive = '<div  style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-userid="'.$row["id"].'"></div>';

				/*$active = '<input type="checkbox" id="checkbox" />';
				$deactive = '<input type="checkbox" id="checkbox" />';*/
				
				$nestedData['firstname'] =$row["firstname"];
				$nestedData['lastname'] =$row["lastname"];
				$nestedData['name'] =$row["firstname"]." ".$row["lastname"];
			
				$nestedData['phone'] =$row["phone"];
				$nestedData['email'] =$row["email"];

				if($row["status"]=='1')
				{
					$nestedData['status'] ='<td style="text-align:center;" class="text-center"><label>'.$active.'</label></td>';
				}
				else
				{
					$nestedData['status'] ='<td style="text-align:center;" class="text-center"><label>'.$deactive.'</label></td>';
				}

			  // $nestedData['status'] =($row["status"]=='1')?  '<td class="text-center"><label>'.$active.'</label></td>': '<td class="text-center"><label>'.$deactive.'</label></td>';



				$nestedData['action'] = $action;
				$data[] = $nestedData;
			
		

				//echo front_base_url();die;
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
		$user_id=$this->input->post('userId',true);
	
		$where_array=array('id'=>$user_id);
		$responseArray=$this->modelbasic->accessDatabase('users','*', 'select', '', $where_array)->row_array();
	
		$data['ajax']=json_encode($responseArray);
		$this->load->view('ajax_view',$data);
	}

	public function change_status($id,$status)
	{
		$updateData=array('status'=>$status);
		$res=$this->modelbasic->_update_custom('users','id',$id,$updateData);

		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'User activated successfully.');
	       				redirect('admin/users');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'Users activated successfully.');
	       		}
	       		else
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'User deactivated successfully.');
	       				redirect('admin/users');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'User deactivated successfully.');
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
			//print_r($_POST);die;
			$check = $this->input->post('checkall',true);
		
			foreach($check as $key => $value)
			{

				if($this->input->post('listaction', TRUE) == '1')
				{
				
					$updateData = array('status'=>'1');

					$res=$this->modelbasic->_update_custom('users','id',$key,$updateData);
				
					if($res > 0)
				      {
				       	if(!$this->input->is_ajax_request())
				       	{
				       		$this->session->set_flashdata('success', 'User activated successfully.');
				       		redirect('admin/users');
				       	}  


				       	$responseArray=array('status'=>'success','message'=>'User activated successfully.');
				      }
				      else
				      {
				      		if(!$this->input->is_ajax_request())
				      		{
				      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
				      			redirect('admin/users');
				      		}  
				      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
				      }

				}

				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('users','id',$key,$updateData);
						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'User deactivated successfully.');
					       		redirect('admin/users');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'User deactivated successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/users');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      	}
					
				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					
					$res=$this->modelbasic->_delete('users',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'User deleted successfully.');
					       		redirect('admin/users');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'User deleted successfully.');
					      }
				      	else
				      	{
				      		if(!$this->input->is_ajax_request())
				      		{
				      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
				      			redirect('admin/users');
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
		$userId=$_POST['user_id'];
		$res=$this->modelbasic->_delete('users',$userId);
		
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
