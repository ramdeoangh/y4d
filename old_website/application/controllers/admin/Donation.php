<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Donation extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		
		$this->load->library('form_validation');
	}

	public function index(){

		$data['totalAmount'] = $this->db->select_sum("amount")->where('donation_details!=',-10)->from("memdonation")->get()->row_array();
		$data['volunteerAmount'] = $this->db->select_sum("amount")->where('donation_details',-10)->from("memdonation")->get()->row_array();

		$data['causes']=$this->db->select('*')->from('causes')->where('status','1')->get()->result_array();
		$data['subview'] = 'admin/donation/donation_view';
		$this->load->view('admin/_main_layout', $data);
	}
	

	public function addedit($donation_id='')
	{
		
		$donation_id = $_POST['donation_id'];

		$this->form_validation->set_rules('fullname', 'fullname', 'required');
		$this->form_validation->set_rules('localaddress', 'local address', 'required');
		$this->form_validation->set_rules('pancard', 'pan card','required');
		$this->form_validation->set_rules('email', 'email','required');
		$this->form_validation->set_rules('mobileno', 'mobile number', 'required|integer|max_length[10]');		
		$this->form_validation->set_rules('donation_details', 'Donation_details','required');
		//$this->form_validation->set_rules('amount', 'Amount','required');
  
	
	
		if ($this->form_validation->run())
		{

			$fullname=$this->input->post('fullname',TRUE);
			$localaddress=$this->input->post('localaddress',TRUE);
			$pancard=$this->input->post('pancard',TRUE);
			$email=$this->input->post('email',TRUE);
			$mobileno=$this->input->post('mobileno',TRUE);
			$donation_details=$this->input->post('donation_details',TRUE);
			$amount=$this->input->post('amount',TRUE);

				$insertData="";
					$localhost = array(
			         '127.0.0.1',
			         '::1'
			         );
			$this->load->library('email');
			$config = Array(
			 'mailtype' => 'html',
			 'priority' => '3',
			 'charset'  => 'iso-8859-1',
			 'validate'  => TRUE ,
			 'newline'   => "\r\n",
			 'wordwrap' => TRUE
			 );
			if(in_array($_SERVER['REMOTE_ADDR'], $localhost))
			{
			 $config['protocol']='smtp';
			 $config['smtp_host']='ssl://smtp.googlemail.com';
			 $config['smtp_port']='465';
			 $config['smtp_user']='test.unichronic@gmail.com';
			 $config['smtp_pass']='Uspl@12345';
			 $config['mailtype']='html';
			}
			$this->email->initialize($config);
			   
			   $finish['fromName']='Donation';
			   $finish['to']=$this->input->post('email');
			   $finish['subject']="Donation";
			   $finish['template'] = "You are successfully sumbitted Donation";
			   $this->email->to($finish['to']);
			   $this->email->from('pgaikwad094@gmail.com',$finish['fromName']);
			   $this->email->subject($finish['subject']);
			   $this->email->message($finish['template']);
			   $this->email->send();


			$donationData=array('fullname'=>$fullname,'localaddress'=>$localaddress,'pancard'=>$pancard,'email'=>$email,'mobileno'=>$mobileno,'donation_details'=>$donation_details,'amount'=>$amount);
	
			if($donation_id != '' && $donation_id > 0)
			{
				$updated=$this->modelbasic->_update_custom('memdonation','id',$donation_id,$donationData);
				
				
				
			}
			else
			{
				$donationData['date']=date('Y-m-d');
				$donation_id=$this->modelbasic->_insert('memdonation',$donationData);
			}


			if($donation_id > 0)
			{   
				if(isset($updated) && $updated)
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Donation Edited Successfully.');
						redirect('admin/donation');
					}  
					$data=array('status'=>'success','message'=>'Donation Edited Successfully.');
				}    
				else
				{
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('success', 'Donation Added Successfully.');
						redirect('admin/donation');
					}  
					$data=array('status'=>'success','message'=>'Donation Added Successfully.');
				}
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{                      
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('admin/donation');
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
				$data['subview'] = 'admin/users/users_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,fullname,localaddress,pancard,email,mobileno,donation_details,amount,payment_type,status,date,cat_details';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,fullname,localaddress,pancard,email,mobileno,donation_details,amount,payment_type,status,date,cat_details";
		$totalData=$this->modelbasic->count_all_only('memdonation');
		$totalFiltered=$totalData;
		$concatColumns='';

		$result=$this->modelbasic->run_query('memdonation',$requestData,$columns,$selectColumns,'','','','','','id','desc');

		//$result=$this->modelbasic->run_query('memdonation',$requestData,$columns,$selectColumns,$concatColumns,'name');//->result_array();
	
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

				$donation = $this->db->select('*')->from('payment_details')->where('memdonation_id', $row['id'])->get()->row_array();

					if($row['donation_details'] == '0')
					{
						

						$causeName = '<td class="text-center"><a class="badge badge-success-inverted" href="#">General Donation</a></td>';
						//echo $causeName;die;
					}
					else
					{
						$causename = $this->modelbasic->getValues('causes','cause_name',array('id'=>$row['donation_details']),'row_array');

						//$causeName = $causename['cause_name'];

						$causeName = '<td class="text-center"><a class="badge badge-primary-inverted" href="#">'.$causename['cause_name'].'</a></td>';
						//echo $causeName;die;				
					}

				$nestedData=array();
				$nestedData['chk'] = '<div class="checkbox"><label for="check-'.$row["id"].'"><input type="checkbox" name="checkall['.$row["id"].']" class="control-primary case check-box"  id="check-'.$row["id"].'" data-index="'.$row["id"].'"></label></div>';

				$nestedData['user_id'] =$row["id"];

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openForm('.$row['id'].')"><i title="View" class="os-icon os-icon-grid-10"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i title="Edit" class="os-icon os-icon-edit-32"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			

				/*<td class="text-center">
				  <div title="" data-original-title="" class="status-pill green" data-title="Complete" data-toggle="tooltip"></div>
				                                                        </td>*/


				$active = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Active" class="status-pill green" data-original-title="Active" title="Active"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Active" id="checkbox" class="switch user-status" checked="checked" data-donation_id="'.$row["id"].'"></div>';

				$deactive = '<div style="cursor: pointer;" data-toggle="tooltip" data-title="Deactive" class="status-pill red" data-original-title="Deactive" title="Deactive"><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-donation_id="'.$row["id"].'"></div>';

				if($row['donation_details']!=-10)
				{
					$nestedData['cause_name'] =$causeName;
				}
				else
				{
					$nestedData['cause_name'] = '<td class="text-center"><a class="badge badge-danger-inverted" href="javascript:void(0)">Volunteer</a></td>';
				}

				$nestedData['payment_type'] = '<td class="text-center"><a class="badge badge-info-inverted" href="javascript:void(0)">'.$row['payment_type'].'</a></td>';

				//$nestedData['cat_details'] =$catname;
				$nestedData['cat_details'] = $row['cat_details'];
				$nestedData['fullname'] ='<b>'.$row["fullname"].'</b>';
				$nestedData['localaddress'] =$row["localaddress"];
				$nestedData['pancard'] =$row["pancard"];
				$nestedData['email'] =$row["email"];
				$nestedData['mobileno'] =$row["mobileno"];
				
				/*$nestedData['donation_details'] =$row["donation_details"];*/

				$nestedData['donation_details'] =$causeName;

				if($donation['donationdate'] == '')
				{
					$nestedData['donation_date'] =$row["date"];
				}
				else
				{
					$nestedData['donation_date'] =$donation['donationdate'];
				}				
				$nestedData['amount'] ='<img style="height:15px;width:15px" src="'.base_url().'assets/img/rupee-indian_318-41989.jpg"/>'.''.$row["amount"];
				if($row["status"]=='1')
				{
					$nestedData['status'] ='<td style="text-align:center;" class="text-center"><label>'.$active.'</label></td>';
				}
				else
				{
					$nestedData['status'] ='<td style="text-align:center;" class="text-center"><label>'.$deactive.'</label></td>';
				}

			


				

				if($row['donation_details']!=-10)
				{
					$nestedData['action'] = $action;
				}
				else
				{
					$nestedData['action'] = '-';
				}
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
		$donation_id=$this->input->post('donation_id',true);
	
		$where_array=array('id'=>$donation_id);
		$responseArray = $this->db->select('*')->from('memdonation')->where('id',$donation_id)->get()->row_array();

	
		$data['ajax']=json_encode($responseArray);
		$this->load->view('admin/ajax_view',$data);
	}

	public function change_status($id,$status)
	{
			$updateData=array('status'=>$status);

			$res=$this->modelbasic->_update_custom('memdonation','id',$id,$updateData);

			//print_r($res);die;
			
			if($res > 0)
		       {
		       		if($status == '1')
		       		{
		       			$responseArray=array('status'=>'success','message'=>'Donation Activated Successfully.');
		       		}
		       		else
		       		{
		       			$responseArray=array('status'=>'success','message'=>'Donation Deactivated Successfully.');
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
					$res=$this->modelbasic->_update_custom('memdonation','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Donation Activated Successfully.');
					       		redirect('admin/donation');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Donation Activated Successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/donation');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }
				}
				elseif($this->input->post('listaction', TRUE) == '2')
				{
					$updateData = array('status'=>'0');
					$res=$this->modelbasic->_update_custom('memdonation','id',$key,$updateData);

						if($res > 0)
					      {
					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Donation Deactivated Successfully.');
					       		redirect('admin/donation');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Donation Deactivated Successfully.');
					      }
					      	else
					      {
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					      			redirect('admin/donation');
					      		}  
					      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
					      }

				}
				elseif($this->input->post('listaction', TRUE) == '3')
				{
					
					
					$res=$this->modelbasic->_delete('memdonation',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Donation Deleted Successfully.');
					       		redirect('admin/donation');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Donation Deleted Successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/donation');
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

		$res=$this->modelbasic->_delete('memdonation',$_POST['donation_id']);
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
		
		
	}

	function getDetails()
		{
			$donation_id=$this->input->post('donation_id',true);
			$responseArray= $this->db->select('*')->from('memdonation')->where('id',$donation_id)->get()->result_array();
			$html = '';
			$coverImage='';
			$html .= '<fieldset>';
			if(!empty($responseArray))
			{
				foreach ($responseArray as $key => $value) 
				{
					if($value['cat_details']==''){
						$value['cat_details']='General Donation';
					}
					
					if($value['donation_details']!='')
					{
						$getCauseName= $this->db->select('cause_name')->from('causes')->where('id',$value['donation_details'])->get()->row_array();
						$cause = $getCauseName['cause_name'];
					}
					else
					{
						$cause = '-';
					}

					$html .=  '<div class="steps-w">
					    <div class="step-contents">
					        <div class="step-content active" id="stepContent1">';
					        $html .=  '<div class="row"><div class="col-sm-6"><p><b>Full Name : </b>'.$value['fullname'].'</p></div><div class="col-sm-6"><p><b>Address : </b>'.$value['localaddress'].'</p></div></div><div class="row"><div class="col-sm-6"><p><b>Pancard Number : </b>'.$value['pancard'].'</p></div><div class="col-sm-6"><p><b>Email : </b>'.$value['email'].'</p></div></div><div class="row"><div class="col-sm-6"><p><b>Payment Type : </b>'.$value['payment_type'].'</p></div><div class="col-sm-6"><p><b>Mobile number : </b>'.$value['mobileno'].'</p></div></div><div class="row"><div class="col-sm-6"><p><b>Amount : </b>'.$value['amount'].'</p></div><div class="col-sm-6"><p><b>Category : </b>'.$value['cat_details'].'</p></div></div><div class="row"><div class="col-sm-6"><p><b>Date : </b>'.$value['date'].'</p></div><div class="col-sm-6"><p><b>Cause name : </b>'.$cause.'</p></div></div>';

					        $html .= '</div>';
				         }
				       
				           $html .=' 
				        </div>
				    </div>
				</div>';

			}
			else
			{
				$html .='<h5 class="text-center">No Details found</h5>';
			}	
			$html .= '</div></fieldset>';	
			echo $html;
		}

}
