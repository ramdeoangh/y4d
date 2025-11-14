<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Volunteer extends CI_Controller 
{
	public function __construct(){
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		$this->load->library('form_validation');
	}

	public function index(){

		$data['totalAmountSmallsize'] = $this->db->select_sum("amount")->where('tshirtsize=','small')->from("volunteer")->get()->row_array();

		$data['totalAmountMediunsize'] = $this->db->select_sum("amount")->where('tshirtsize=','medium')->from("volunteer")->get()->row_array();

		$data['totalAmountLargesize'] = $this->db->select_sum("amount")->where('tshirtsize=','large')->from("volunteer")->get()->row_array();

		

		$data['totalAmountExtraLargesize'] = $this->db->select_sum("amount")->where('tshirtsize=','small')->from("volunteer")->get()->row_array();

		$data['subview'] = 'admin/volunteer/volunteer_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,name,email,phone,message,address,tshirtsize,amount';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,name,email,phone,message,address,tshirtsize,amount";
		$totalData=$this->modelbasic->count_all_only('volunteer');
		$totalFiltered=$totalData;
		$concatColumns='';

		$result=$this->modelbasic->run_query('volunteer',$requestData,$columns,$selectColumns,'','','','','','id','desc');

	
	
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

				//$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';


				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openForm('.$row['id'].')"><i title="View" class="os-icon os-icon-grid-10"></i></a>&nbsp;&nbsp;</a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			


				$active = '<div data-toggle="tooltip" data-title="Complete" class="status-pill green" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-donation_id="'.$row["id"].'"></div>';

				$deactive = '<div data-toggle="tooltip" data-title="Complete" class="status-pill red" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-donation_id="'.$row["id"].'"></div>';

				
				$nestedData['email'] = $row['email'];
				$nestedData['phone'] =$row["phone"];
				$nestedData['message'] =$row["message"];
				$nestedData['tshirtsize'] = ucfirst($row["tshirtsize"]);
				//$nestedData['amount'] =$row["amount"];

				$nestedData['amount'] ='<img style="height:15px;width:15px" src="'.base_url().'assets/img/rupee-indian_318-41989.jpg"/>'.''.$row["amount"];

				if($row["amount"]!=0)
				{
					$nestedData['requestType'] = 'Yes';
				}
				else
				{
					$nestedData['requestType'] = 'No';
				}

				$nestedData['address'] =$row["address"];
				$nestedData['name'] ='<b>'.$row["name"].'</b>';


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

	
	function multiselect_action()
	{

		if(!empty($_POST))
		{
			$check = $this->input->post('checkall',true);
			foreach($check as $key => $value)
			{
				
				if($this->input->post('listaction', TRUE) == '3')
				{
					
					
					$res=$this->modelbasic->_delete('volunteer',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Volunteer information Deleted Successfully.');
					       		redirect('admin/volunteer');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Volunteer information Deleted Successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/volunteer');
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

		$res=$this->modelbasic->_delete('volunteer',$_POST['volunteer_id']);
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
			$volunteer_id=$this->input->post('volunteer_id',true);
			$responseArray= $this->db->select('*')->from('volunteer')->where('id',$volunteer_id)->get()->result_array();
			$html = '';
			$coverImage='';
			$html .= '<fieldset>';
			if(!empty($responseArray))
			{
				foreach ($responseArray as $key => $value) 
				{

						$html .=  '<div class="steps-w">
						    <div class="step-contents">
						        <div class="step-content active" id="stepContent1">';
						        $html .=  '<div class="row">
						        <div class="col-sm-6"><p><b>Full Name : </b>'.$value['name'].'</p></div>
						        <div class="col-sm-6"><p><b>Address : </b>'.$value['address'].'</p></div>
						        </div><div class="row"><div class="col-sm-6"><p><b>Mobile number : </b>'.$value['phone'].'</p></div>
						        <div class="col-sm-6"><p><b>Message : </b>'.$value['message'].'</p></div></div>';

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
