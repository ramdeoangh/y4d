<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Beneficiarydetails extends CI_Controller 
{
	public function __construct(){
		parent::__construct();
		
		$this->load->library('form_validation');
	}

	public function index(){
		$data['subview'] = 'admin/Beneficiarydetails/Beneficiarydetails_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,email,beneficiary_name,beneficiary_parent_name,start_date';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,email,beneficiary_name,beneficiary_parent_name,start_date";
		$totalData=$this->modelbasic->count_all_only('beneficiary');
		$totalFiltered=$totalData;
		$concatColumns='';
		$result=$this->modelbasic->run_query('beneficiary',$requestData,$columns,$selectColumns,$concatColumns,'id');//->result_array();
	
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

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';


				$active = '<div data-toggle="tooltip" data-title="Complete" class="status-pill green" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-donation_id="'.$row["id"].'"></div>';

				$deactive = '<div data-toggle="tooltip" data-title="Complete" class="status-pill red" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-donation_id="'.$row["id"].'"></div>';

				
				$nestedData['email'] = $row['email'];
				$nestedData['beneficiary_name'] =$row["beneficiary_name"];
				$nestedData['beneficiary_parent_name'] =$row["beneficiary_parent_name"];
				$nestedData['start_date'] =$row["start_date"];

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
					
					
					$res=$this->modelbasic->_delete('beneficiary',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Beneficiary details Deleted Successfully.');
					       		redirect('admin/beneficiarydetails');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Beneficiary details Deleted Successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/beneficiarydetails');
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

		$res=$this->modelbasic->_delete('beneficiary',$_POST['beneficiary_id']);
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
