<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Beneficiary_credentials extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		$this->load->library('form_validation');
	}

	public function index(){
		$data['subview'] = 'admin/beneficiary_credentials/beneficiary_credentials_view';
		$this->load->view('admin/_main_layout', $data);
	}



	public function isUniqueEmail($email,$beneficiary_credentialsId)
	{
		$beneficiary_credentialsId=$this->modelbasic->getValue('beneficiary_credentials','id',array('email'=>$email,'id !='=>$beneficiary_credentialsId));

		if($beneficiary_credentialsId == '')
		{
			return TRUE;
		}
		else
		{
			$this->form_validation->set_message('isUniqueEmail', '{field} must contain a unique value');
			return FALSE;
		}
	}

	public function addedit()
	{
		
		$beneficiary_credentialsId = $_POST['hiddenid'];

		//$SESSIONbeneficiary_credentialsId=$this->session->userdata('user_id');
		//$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('username', 'Username', 'required');            
		
		if($beneficiary_credentialsId != '' && $beneficiary_credentialsId > 0)
		{
			
			 $this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_isUniqueEmail['.$beneficiary_credentialsId.']');  		
		}
		else
		{
			
			 $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[beneficiary_credentials.email]');  	
			
		}

  
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
	
		if ($this->form_validation->run())
		{

			$username=$this->input->post('username',TRUE);
			$email=$this->input->post('email',TRUE);
			$password=$this->input->post('password',TRUE);

			if($beneficiary_credentialsId != '' && $beneficiary_credentialsId > 0)
			{
				$password= $this->input->post('password');	
			}
			else
			{
				$password= md5($this->input->post('password'));	
			}

			$userData = array('username'=>$username,'password'=>$password,'email'=>$email);
			//print_r($userData);die;


	
			if($beneficiary_credentialsId != '' && $beneficiary_credentialsId > 0)
			{
				//print_r($beneficiary_credentialsId);die;
				//echo "hii";die;
				unset($userData['status']);
				$updated=$this->modelbasic->_update_custom('beneficiary_credentials','id',$beneficiary_credentialsId,$userData);


				if($updated > 0)
				{
					
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'Beneficiary user updated successfully');
							redirect('beneficiary_credentials');
						}  
						$data=array('status'=>'success','message'=>'Beneficiary user updated successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/beneficiary_credentials');
					}  

					$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
					$data['ajax']=json_encode($data);
					$this->load->view('admin/ajax_view',$data);
				}
				
			}
			else
			{
				$userData['status']='1';
				$result = $this->modelbasic->_insert('beneficiary_credentials',$userData);

				if($result > 0)
				{   
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'Beneficiary user added successfully');
							redirect('admin/beneficiary_credentials');
						}  
						$data=array('status'=>'success','message'=>'Beneficiary user added successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/beneficiary_credentials');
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
				$data['subview'] = 'admin/beneficiary_credentials/beneficiary_credentials_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,username,email,status';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,username,email,status";
		$totalData=$this->modelbasic->count_all_only('beneficiary_credentials');
		$totalFiltered=$totalData;
		//$concatColumns='firstName,lastName';
		//$result=$this->modelbasic->run_query('beneficiary_credentials',$requestData,$columns,$selectColumns,'','name');//->result_array();

		$result=$this->modelbasic->run_query('beneficiary_credentials',$requestData,$columns,$selectColumns,'','','','','','id','desc');
	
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

				$nestedData['id'] =$row["id"];

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i title="Edit" class="os-icon os-icon-edit-32"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';


				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-cause_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Deactive" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-cause_id="'.$row["id"].'"></div>';

				
				
				$nestedData['username'] =$row["username"];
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
		$beneficiary_credentials_id=$this->input->post('beneficiary_credentialsId',true);
		//print_r ($beneficiary_credentials_id);die;
	
		$where_array=array('id'=>$beneficiary_credentials_id);
		$responseArray=$this->modelbasic->accessDatabase('beneficiary_credentials','id as beneficiary_credentials_id,email,password,username', 'select', '', $where_array)->row_array();
		$data['ajax']=json_encode($responseArray);
		$this->load->view('ajax_view',$data);
	}

	public function change_status($id,$status)
	{
		
		$updateData=array('status'=>$status);
		$res=$this->modelbasic->_update_custom('beneficiary_credentials','id',$id,$updateData);

		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'Beneficiary user activated successfully.');
	       				redirect('admin/beneficiary_credentials');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'Beneficiary user activated successfully.');
	       		}
	       		else
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'Beneficiary user deactivated successfully.');
	       				redirect('admin/beneficiary_credentials');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'Beneficiary user deactivated successfully.');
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

					$res=$this->modelbasic->_update_custom('beneficiary_credentials','id',$key,$updateData);
				
					if($res > 0)
				      {
				       	if(!$this->input->is_ajax_request())
				       	{
				       		$this->session->set_flashdata('success', 'Beneficiary user activated successfully.');
				       		redirect('admin/beneficiary_credentials');
				       	}  


				       	$responseArray=array('status'=>'success','message'=>'Beneficiary user activated successfully.');
				      }
				      else
				      {
				      		if(!$this->input->is_ajax_request())
				      		{
				      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
				      			redirect('admin/beneficiary_credentials');
				      		}  
				      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
				      }

				}

				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('beneficiary_credentials','id',$key,$updateData);
						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Beneficiary user deactivated successfully.');
					       		redirect('admin/beneficiary_credentials');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Beneficiary user deactivated successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/beneficiary_credentials');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      	}
					
				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					
					$res=$this->modelbasic->_delete('beneficiary_credentials',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Beneficiary user deleted successfully.');
					       		redirect('admin/beneficiary_credentials');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Beneficiary user deleted successfully.');
					      }
				      	else
				      	{
				      		if(!$this->input->is_ajax_request())
				      		{
				      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
				      			redirect('admin/beneficiary_credentials');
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
		$beneficiary_credentialsId=$_POST['beneficiary_credentials_id'];
		$res=$this->modelbasic->_delete('beneficiary_credentials',$beneficiary_credentialsId);
		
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
