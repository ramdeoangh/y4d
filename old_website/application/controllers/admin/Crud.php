<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Crud extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(is_logged_in() && $this->uri->segment('2') != 'updatepassword' && $this->uri->segment('2') != 'logout'){
			$this->session->set_flashdata('error', 'You do not have permission to access this url');
			redirect('dashboard');
		}
		$this->load->library('form_validation');
	}

	public function index(){
		$data['subview'] = 'crud/crud_view';
		$this->load->view('_main_layout', $data);
	}

	public function ajaxSubmit(){
		$this->form_validation->set_rules('moduleName', 'Module name', 'required');
		if ($this->form_validation->run()){
			echo json_encode(array('status'=>'success'));
        }else{
        	if($this->input->is_ajax_request()){
        		echo $this->form_validation->get_json();
        	}
        }
	}

	public function saveAttribute($attributeId=''){
		if(!empty($_POST) && isset($_POST['dataType']) && isset($_POST['displayName']) != ''){
			$this->form_validation->set_rules('dataType', 'Data type', 'trim|required');
			$this->form_validation->set_rules('displayName', 'Display name', 'trim|required');

			if ($_POST['dataType'] == 12) {
				$this->form_validation->set_rules('currency', 'Currency', 'trim|required');
				$this->form_validation->set_rules('totalLength', 'Currency', 'trim|required');
				$this->form_validation->set_rules('noOfDecimals', 'No of decimals', 'trim|required');
			}elseif ($_POST['dataType'] == 3 || $_POST['dataType'] == 10) {
				$this->form_validation->set_rules('totalLength', 'Currency', 'trim|required');
				$this->form_validation->set_rules('noOfDecimals', 'No of decimals', 'trim|required');
			}

			if ($_POST['isLookup'] == 'true') {
				$this->form_validation->set_rules('lookupModule', 'Lookup module', 'trim|required');
				$this->form_validation->set_rules('lookupAttribute', 'Lookup attribute', 'trim|required');
			}

			if ($_POST['isCascade'] == 'true') {
				$this->form_validation->set_rules('cascadeAttribute', 'Cascade attribute', 'trim|required');
				$this->form_validation->set_rules('cascadeMappedTo', 'Cascade mapped to', 'trim|required');
			}

			if ($this->form_validation->run()) {
				$saveData=array(
					'attributeName'=>sanitizeInputName($this->input->post('displayName')),
					'displayName'=>$this->input->post('displayName'),
					'dataType'=>$this->input->post('dataType'),
					'autoType'=>$this->input->post('autoType'),
					'autoFormat'=>$this->input->post('autoFormat'),
					'currency'=>$this->input->post('currency'),
					'totalLength'=>$this->input->post('totalLength'),
					'noOfDecimals'=>$this->input->post('noOfDecimals'),
					'attrGroup'=>$this->input->post('attrGroup'),
					'helpMessage'=>$this->input->post('helpMessage'),
					'source'=>$this->input->post('source'),
					'defaultValue'=>$this->input->post('defaultValue'),
					'isGlobal'=>$this->input->post('isGlobal'),
					'isDefault'=>$this->input->post('isDefault'),
					'isEditable'=>$this->input->post('isEditable'),
					'isMandatory'=>$this->input->post('isMandatory'),
					'isUnique'=>$this->input->post('isUnique'),
					'definedByRule'=>$this->input->post('definedByRule'),
					'isSearchable'=>$this->input->post('isSearchable'),
					'isConditional'=>$this->input->post('isConditional'),
					'isLookup'=>$this->input->post('isLookup'),
					'isCascade'=>$this->input->post('isCascade'),
					'dependsOnAttr_id'=>$this->input->post('dependsOnAttr_id'),
					'dependOnValue'=>$this->input->post('dependOnValue'),
					'lookupModule_id'=>$this->input->post('lookupModule'),
					'lookupAttribute_id'=>$this->input->post('lookupAttribute'),
					'cascadeAttribute_id'=>$this->input->post('cascadeAttribute'),
					'cascadeMappedToAttr_id'=>$this->input->post('cascadeMappedTo'),
				);
				if($attributeId==''){
					$attributeId=$this->modelbasic->_insert('attribute_master',$saveData);
					$responseArray=array('status'=>'success','message'=>'Attribute inserted successfully','attributeElement'=>'<div class="pipeline-item" data-id="'.$attributeId.'"> <div class="pi-controls"> <div class="pi-settings os-dropdown-trigger"><i class="os-icon os-icon-ui-46"></i> <div class="os-dropdown"> <div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div> <ul> <li><a href="#"><i class="os-icon os-icon-ui-49"></i><span>Edit Record</span></a></li> <li><a href="#"><i class="os-icon os-icon-grid-10"></i><span>Duplicate Item</span></a></li> <li><a href="#"><i class="os-icon os-icon-ui-15"></i><span>Remove Item</span></a></li> </ul> </div> </div> </div> <div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'.$this->input->post('displayName').'</div> </div> </div></div>');
				}else{
					$this->modelbasic->_update('attribute_master',array('attribute_id'=>$attributeId),$saveData);
					$responseArray=array('status'=>'success','message'=>'Attribute updated successfully','attributeElement'=>'');
				}

				$data['ajax']=json_encode($responseArray);
				$this->load->view('ajax_view',$data);
			}else {
				if($this->input->is_ajax_request()) {
					$data['ajax']=$this->form_validation->get_json();
					$this->load->view('ajax_view',$data);
				}else {
					$data['subview'] = 'crud/crud_view';
					$this->load->view('_main_layout', $data);
				}
			}
		}else {
			$responseArray=array('status'=>'fail','message'=>'Invalid request');
			$data['ajax']=json_encode($responseArray);
			$this->load->view('ajax_view',$data);
		}
	}
}
