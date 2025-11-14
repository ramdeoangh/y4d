<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends CI_Controller 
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
		$data['subview'] = 'admin/contact/contact_view';
		$this->load->view('admin/_main_layout', $data);
	}


	public function getAjaxdataObjects()
	{
		$_POST['columns']='id,name,email,phone,message';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,name,email,phone,message";
		$totalData=$this->modelbasic->count_all_only('contact');
		$totalFiltered=$totalData;
		$concatColumns='';

		$result=$this->modelbasic->run_query('contact',$requestData,$columns,$selectColumns,'','','','','','id','desc');

		//$result=$this->modelbasic->run_query('contact',$requestData,$columns,$selectColumns,$concatColumns,'id');//->result_array();
	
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

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openForm('.$row['id'].')"><i title="View" class="os-icon os-icon-grid-10"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';
			


				$active = '<div data-toggle="tooltip" data-title="Complete" class="status-pill green" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-donation_id="'.$row["id"].'"></div>';

				$deactive = '<div data-toggle="tooltip" data-title="Complete" class="status-pill red" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-donation_id="'.$row["id"].'"></div>';

				
				$nestedData['email'] = $row['email'];
				$nestedData['phone'] =$row["phone"];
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
					
					
					$res=$this->modelbasic->_delete('contact',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Contact Deleted Successfully.');
					       		redirect('admin/contact');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Contact Deleted Successfully.');
					      }
					      	else
					      	{
					      		if(!$this->input->is_ajax_request())
					      		{
					      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
					      			redirect('admin/contact');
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

		$res=$this->modelbasic->_delete('contact',$_POST['contact_id']);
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
			$contact_id=$this->input->post('contact_id',true);
			$responseArray= $this->db->select('*')->from('contact')->where('id',$contact_id)->get()->result_array();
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
					        <div class="col-sm-6"><p><b>Email : </b>'.$value['email'].'</p></div>
					        </div><div class="row"><div class="col-sm-6"><p><b>Mobile number : </b>'.$value['phone'].'</p></div></div><div class="row"><div class="col-sm-6"><p><b>Message : </b>'.$value['message'].'</p></div></div>';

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
