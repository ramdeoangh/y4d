<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Crud extends CI_Controller {
	public function __construct() {
		parent::__construct();
		if (!is_logged_in()) {
			redirect('auth');
		}
		$this->load->library('form_validation');		
		$this->load->dbforge();
	}
	public function index() {
		$data['global_attribute'] = $this->modelbasic->getValues('global_attributes', 'attribute_id,displayName', array('status' => 1), 'result_array');
		$order = array('orederNo', 'asc');
		$data['local_attribute'] = $this->modelbasic->getValues('local_attributes', 'attribute_id,displayName', array('status' => 1), 'result_array', '', '', $order);
		$data['data_types'] = $this->modelbasic->getValues('data_types', 'id,type', array('status' => 1), 'result_array', '', '', array('id', 'asc'));
		$data['subview'] = 'crud/crud_view';
		$this->load->view('_main_layout', $data);
	}
	public function ajaxSubmit() {
		$this->form_validation->set_rules('moduleName', 'Module name', 'required');
		$this->form_validation->set_rules('moduleIcon', 'Icon', 'required');
		$this->form_validation->set_message('required', '{field} is required');
		if ($this->form_validation->run()) {
			$moduleName = $this->input->post('moduleName');
			$moduleCode = $this->input->post('moduleCode');
			$moduleId = $this->input->post('moduleId');
			if ($moduleId == 0) {
				if ($moduleCode == '') {
					$moduleCode = sanitizeInputName(pascalCase($moduleName));
				} else {
					$moduleCode = sanitizeInputName(pascalCase($moduleCode));
				}
				$tempModuleCode = $moduleCode;

				$crudModuleId = $this->modelbasic->getValue('crud_module', 'module_id', array(
					'moduleCode' => $moduleCode,
				));
				if ($crudModuleId > 0) {
					for ($i = 1; $i < 1000; $i++) {
						$moduleCode = sanitizeInputName(pascalCase($tempModuleCode . ' ' . $i, array(
							$i,
						)));
						$crudModuleId = $this->modelbasic->getValue('crud_module', 'module_id', array(
							'moduleCode' => $moduleCode,
						));
						if ($crudModuleId == '') {
							break;
						}
					}
				}
			}else{
				$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array('module_id' => $moduleId, 'publish_status' => 1), 'row_array');
				if (!empty($crudData)) {
					$moduleNameLower = strtolower($crudData['moduleCode']);
					$moduleControllerPath = APPPATH . 'controllers/' . ucfirst($crudData['moduleCode'] . '.php');
					$moduleRestControllerPath = APPPATH . 'controllers/api/' . ucfirst($crudData['moduleCode'] . '.php');
					$tableNames=$this->getRefTableNames($moduleId,$crudData);
					$table_list=array($moduleNameLower,'moduleuserpermission','modulerolepermission','modulegrouppermission','local_attributes','crud_module');
					if(!empty($tableNames)){
						foreach ($tableNames as $tableName) {
							$table_list[]=$tableName;
							$this->dbforge->drop_table($tableName);
						}
					}
					$this->moduleBackup($crudData['moduleCode'],$table_list);
				}
			}

			$moduleData = array(
				'moduleName' => $this->input->post('moduleName'),
				'moduleDescription' => $this->input->post('moduleDescription'),
				'moduleIcon' => $this->input->post('moduleIcon'),
				"moduleCode" => $moduleCode,
				'created' => date('Y-m-d H:i:s'),
			); 
			if ($moduleId > 0) {
				$updated = $this->modelbasic->_update_custom('crud_module', 'module_id', $moduleId, $moduleData);

			} else {
				$moduleId = $this->modelbasic->_insert('crud_module', $moduleData);
			}
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('success', 'Module saved successfully');
				redirect('crud');
			}
			$data['ajax'] = json_encode(array(
				'status' => 'success',
				'module_id' => $moduleId,
				'message' => 'Module saved successfully',
			));
			$this->load->view('ajax_view', $data);
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			}
		}
	}
	public function saveAttribute() {
		$attribute_id = intval($this->input->post('attribute_id'));
		$global_attribute_id = intval($this->input->post('global_attribute_id'));
		$module_id = intval($this->input->post('module_id'));
		if (!empty($_POST) && isset($_POST['dataType']) && isset($_POST['displayName']) != '') {
			$this->form_validation->set_rules('dataType', 'Data type', 'trim|required');
			$this->form_validation->set_rules('displayName', 'Display name', 'trim|required');
			if ($_POST['dataType'] == 12) {
				$this->form_validation->set_rules('currency', 'Currency', 'trim|required');
				$this->form_validation->set_rules('totalLength', 'Currency', 'trim|required');
				$this->form_validation->set_rules('noOfDecimals', 'No of decimals', 'trim|required');
			} elseif ($_POST['dataType'] == 3) {
				$this->form_validation->set_rules('totalLength', 'Currency', 'trim|required');
				$this->form_validation->set_rules('noOfDecimals', 'No of decimals', 'trim|required');
			}
			if (($_POST['dataType'] == 10 || $_POST['dataType'] == 11 || $_POST['dataType'] == 15 || $_POST['dataType'] == 16) && $_POST['sourceType'] == 1) {
				$this->form_validation->set_rules('source', 'Custom Values', 'trim|required');
			} elseif (($_POST['dataType'] == 10 || $_POST['dataType'] == 11 || $_POST['dataType'] == 15 || $_POST['dataType'] == 16) && $_POST['sourceType'] == 2) {
				$this->form_validation->set_rules('tableReference', 'Table reference', 'trim|required');
			} elseif ($_POST['dataType'] == 14 && $_POST['createThumb'] == 1) {
				$this->form_validation->set_rules('thumbHeight', 'Thumb Height', 'trim|required');
				$this->form_validation->set_rules('thumbWidth', 'Thumb Width', 'trim|required');
			} else {
				$_POST['sourceType'] = 0;
			}
			$validations = json_decode($_POST['validations']);
			if (!empty($validations)) {
				foreach ($validations as $key => $validation) {
					if ($validation == 'min_length' || $validation == 'max_length' || $validation == 'exact_length' || $validation == 'less_than' || $validation == 'less_than_equal_to' || $validation == 'greater_than' || $validation == 'greater_than_equal_to' || $validation == 'regex_match' || $validation == 'matches' || $validation == 'differs' || $validation == 'in_list') {

						$this->form_validation->set_rules($validation, ucwords(str_replace('_', ' ', $validation)), 'trim|required');
					}
				}
			}

			if ($this->form_validation->run()) {
				if ($attribute_id > 0) {
					$actionType = 'Update';
				} elseif ($global_attribute_id > 0) {
					$actionType = 'Update';
				} else {
					$actionType = 'Add';
				}
				if ($this->input->post('isSortable') == 'true') {
					$isSortable = 1;
				} else {
					$isSortable = 0;
				}
				if ($this->input->post('isEditable') == 'true') {
					$isEditable = 1;
				} else {
					$isEditable = 0;
				}
				if ($this->input->post('isSearchable') == 'true') {
					$isSearchable = 1;
				} else {
					$isSearchable = 0;
				}
				$displayName = $this->input->post('displayName');
				$saveData = array(
					'module_id' => $module_id,
					'displayName' => $displayName,
					'dataType' => $this->input->post('dataType'),
					'autoType' => $this->input->post('autoType'),
					'autoFormat' => $this->input->post('autoFormat'),
					'currency' => $this->input->post('currency'),
					'totalLength' => $this->input->post('totalLength'),
					'noOfDecimals' => $this->input->post('noOfDecimals'),
					'helpMessage' => $this->input->post('helpMessage'),
					'fileSelectionType' => $this->input->post('fileSelectionType'),
					'defaultValue' => $this->input->post('defaultValue'),
					'isSortable' => $isSortable,
					'isEditable' => $isEditable,
					'isSearchable' => $isSearchable,
				);
				if (!isset($_POST['sourceType'])) {
					$saveData['valueReference'] = '';
					$saveData['displayReference'] = '';
				} else {
					$saveData['sourceType'] = $this->input->post('sourceType');
					if ($saveData['sourceType'] == 1) {
						$saveData['tableReference'] = '';
						$saveData['valueReference'] = '';
						$saveData['displayReference'] = '';
						$saveData['source'] = $this->input->post('source');
					} else {
						$saveData['tableReference'] = $this->input->post('tableReference');
						$saveData['valueReference'] = $this->input->post('valueReference');
						$saveData['displayReference'] = $this->input->post('displayReference');
						$saveData['source'] = '';
					}
				}
				if (!isset($_POST['createThumb'])) {
					$saveData['valueReference'] = '';
					$saveData['displayReference'] = '';
				} else {
					$saveData['createThumb'] = $this->input->post('createThumb');
					if ($saveData['createThumb'] == 0) {
						$saveData['thumbHeight'] = '';
						$saveData['thumbWidth'] = '';
					} else {
						$saveData['thumbHeight'] = $this->input->post('thumbHeight');
						$saveData['thumbWidth'] = $this->input->post('thumbWidth');
					}
				}
				if ($attribute_id > 0) {
					$attributeName = $this->input->post('attributeName');
					$saveData['attributeName'] = $attributeName;
					$response = $this->modelbasic->_update('local_attributes', array(
						'attribute_id' => $attribute_id,
						'global_attribute_id' => $global_attribute_id,
					), $saveData);
					if (!empty($validations)) {
						$this->modelbasic->_delete('attribute_validations', array('attributeId' => $attribute_id, 'attributeType' => 2));
						foreach ($validations as $key => $validation) {
							$value = $this->input->post($validation, true);
							if (!isset($value)) {
								$value = '';
							}
							$this->modelbasic->_insert('attribute_validations', array('attributeId' => $attribute_id, 'attributeType' => 2, 'rule' => $validation, 'value' => $value));

						}
					}else{
						$this->modelbasic->_delete('attribute_validations', array('attributeId' => $attribute_id, 'attributeType' => 2));
					
					}
					if ($response) {
						$responseArray = array(
							'status' => 'success',
							'message' => 'Attribute updated successfully',
							'actionType' => $actionType,
							'attributeName' => $displayName,
							'attribute_id' => $attribute_id,
							'global_attribute_id' => $global_attribute_id,
						);
					} else {
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('fail', 'Something went wrong please try again');
							redirect('crud');
						}
						$responseArray = array(
							'status' => 'fail',
							'message' => 'Something went wrong please try again',
						);
					}
				} else {
					$attributeName = $this->input->post('attributeName');
					if ($attributeName == '') {
						$attributeName = sanitizeInputName(pascalCase($displayName));
					}else{
						$attributeName = sanitizeInputName($attributeName);
					}
					$tempAttributeName = $attributeName;
					$attributeId = $this->modelbasic->getValue('local_attributes', 'attribute_id', array(
						'attributeName' => $attributeName,
						'module_id' => $module_id,
					));
					if ($attributeId > 0) {
						for ($i = 1; $i < 1000; $i++) {
							$attributeName = sanitizeInputName(pascalCase($tempAttributeName . ' ' . $i, array(
								$i,
							)));
							$attributeId = $this->modelbasic->getValue('local_attributes', 'attribute_id', array(
								'attributeName' => $attributeName,
								'module_id' => $module_id,
							));
							if ($attributeId == '') {
								break;
							}
						}
					}
					$saveData['attributeName'] = $attributeName;

					if ($global_attribute_id == 0) {
						$global_attribute_id = $this->modelbasic->_insert('global_attributes', $saveData);
						if (!empty($validations)) {
							$this->modelbasic->_delete('attribute_validations', array('attributeId' => $global_attribute_id, 'attributeType' => 1));
							foreach ($validations as $key => $validation) {
								$value = $this->input->post($validation, true);
								if (!isset($value)) {
									$value = '';
								}
								$this->modelbasic->_insert('attribute_validations', array('attributeId' => $global_attribute_id, 'attributeType' => 1, 'rule' => $validation, 'value' => $value));
							}
						}
					}
					$saveData['global_attribute_id'] = $global_attribute_id;
					//echo $this->db->last_query();die;
					$attribute_id = $this->modelbasic->_insert('local_attributes', $saveData);
					if ($attribute_id > 0) {
						if (!empty($validations)) {
							$this->modelbasic->_delete('attribute_validations', array('attributeId' => $attribute_id, 'attributeType' => 2));
							foreach ($validations as $key => $validation) {
								$value = $this->input->post($validation, true);
								if (!isset($value)) {
									$value = '';
								}
								$this->modelbasic->_insert('attribute_validations', array('attributeId' => $attribute_id, 'attributeType' => 2, 'rule' => $validation, 'value' => $value));
							}
						}
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('success', 'Attribute saved successfully');
							redirect('crud');
						}
						$responseArray = array(
							'status' => 'success',
							'message' => 'Attribute saved successfully',
							'actionType' => $actionType,
							'attributeName' => $displayName,
							'attribute_id' => $attribute_id,
							'global_attribute_id' => $global_attribute_id,
						);
					} else {
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('fail', 'Something went wrong please try again');
							redirect('crud');
						}
						$responseArray = array(
							'status' => 'fail',
							'message' => 'Something went wrong please try again',
						);
					}
				}
				$data['ajax'] = json_encode($responseArray);
				$this->load->view('ajax_view', $data);
			} else {
				if ($this->input->is_ajax_request()) {
					$data['ajax'] = $this->form_validation->get_json();
					$this->load->view('ajax_view', $data);
				} else {
					$data['subview'] = 'crud/crud_view';
					$this->load->view('_main_layout', $data);
				}
			}
		} else {
			$responseArray = array(
				'status' => 'fail',
				'message' => 'Invalid request',
			);
			$data['ajax'] = json_encode($responseArray);
			$this->load->view('ajax_view', $data);
		}
	}
	public function getAttributedata() {
		$attribute_id = intval($this->input->post('attribute_id'));
		$global_attribute_id = intval($this->input->post('global_attribute_id'));
		$module_id = intval($this->input->post('module_id'));
		$conditionArray = array(
			'module_id' => $module_id,
			'global_attribute_id' => $global_attribute_id,
		);
		if ($attribute_id > 0) {
			$conditionArray['attribute_id'] = $attribute_id;
			$responseArray = $this->modelbasic->getValues('local_attributes', '*', $conditionArray, 'row_array');

			if (!empty($responseArray)) {
				$validationRules = $this->modelbasic->getValues('validation_rules', 'rule,ruleName', array('dataType' => $responseArray['dataType'], 'status' => 1))->result_array();

				if (!empty($validationRules)) {
					$responseArray['validationRules'] = $validationRules;
				}
				$attributeValidationRules = $this->modelbasic->getValues('attribute_validations', 'rule,value', array('attributeId' => $responseArray['attribute_id'], 'attributeType' => 2))->result_array();
				//echo $this->db->last_query();die;
				if (!empty($attributeValidationRules)) {
					$responseArray['attributeValidationRules'] = $attributeValidationRules;
				}
			}
		} else {
			$responseArray = $this->modelbasic->getValues('global_attributes', '*', array(
				'attribute_id' => $global_attribute_id,
			), 'row_array');
			if (!empty($responseArray)) {
				$validationRules = $this->modelbasic->getValues('validation_rules', 'rule,ruleName', array('dataType' => $responseArray['dataType'], 'status' => 1))->result_array();
				if (!empty($validationRules)) {
					$responseArray['validationRules'] = $validationRules;
				}
				$attributeValidationRules = $this->modelbasic->getValues('attribute_validations', 'rule,value', array('attributeId' => $responseArray['attribute_id'], 'attributeType' => 1))->result_array();
				if (!empty($attributeValidationRules)) {
					$responseArray['attributeValidationRules'] = $attributeValidationRules;
				}
			}
		}
		$data['ajax'] = json_encode($responseArray);
		$this->load->view('ajax_view', $data);
	}
	public function saveModuleAttribute() {
		$module_id = intval($this->input->post('module_id'));
		$localIds = json_decode($_POST['localIds']);
		$globalIds = json_decode($_POST['globalIds']);
		$count = count($localIds);
		if (!empty($localIds)) {
			for ($i = 0; $i < $count; $i++) {
				if ($localIds[$i] == '') {
					$globalAttributedetails = $this->modelbasic->getValues('global_attributes', '*', array(
						'attribute_id' => $globalIds[$i],
					), 'row_array');
					$saveData = array(
						'attributeName' => $globalAttributedetails['attributeName'],
						'module_id' => $module_id,
						'global_attribute_id' => $globalAttributedetails['attribute_id'],
						'displayName' => $globalAttributedetails['displayName'],
						'dataType' => $globalAttributedetails['dataType'],
						'autoType' => $globalAttributedetails['autoType'],
						'autoFormat' => $globalAttributedetails['autoFormat'],
						'currency' => $globalAttributedetails['currency'],
						'totalLength' => $globalAttributedetails['totalLength'],
						'noOfDecimals' => $globalAttributedetails['noOfDecimals'],
						'helpMessage' => $globalAttributedetails['helpMessage'],
						'tableReference' => $globalAttributedetails['tableReference'],
						'valueReference' => $globalAttributedetails['valueReference'],
						'displayReference' => $globalAttributedetails['displayReference'],
						'defaultValue' => $globalAttributedetails['defaultValue'],
						'isSortable' => $globalAttributedetails['isSortable'],
						'isEditable' => $globalAttributedetails['isEditable'],
						'isSearchable' => $globalAttributedetails['isSearchable'],
						'orederNo' => $i,
						'source' => $globalAttributedetails['source'],
						'sourceType' => $globalAttributedetails['sourceType'],
						'createThumb' => $globalAttributedetails['createThumb'],
						'thumbHeight' => $globalAttributedetails['thumbHeight'],
						'thumbWidth' => $globalAttributedetails['thumbWidth'],
					);
					$local_attribute_id = $this->modelbasic->_insert('local_attributes', $saveData);
					$localIds[$i] = $local_attribute_id;
				} else {
					$order = array(
						'orederNo' => $i,
					);
					$orderUpdated = $this->modelbasic->_update_custom('local_attributes', 'attribute_id', $localIds[$i], $order);
				}
			}
			$moduleAtrributes = $this->db->select('attribute_id')->from('local_attributes')->where('module_id', $module_id)->where_not_in('attribute_id', $localIds)->get()->result_array();
			if (!empty($moduleAtrributes)) {
				foreach ($moduleAtrributes as $local_attribute) {
					$this->db->where('attribute_id', $local_attribute['attribute_id'])->where('module_id', $module_id);
					$res = $this->db->delete("local_attributes");
				}
			}
			if ((isset($local_attribute_id) && $local_attribute_id > 0) || (isset($orderUpdated) && $orderUpdated > 0)) {
				$datatable_selected_attribute = $this->modelbasic->getValues('local_attributes', 'attribute_id,attributeName,displayName,global_attribute_id', array('module_id' => $module_id, 'presentIndatatable' => 1), 'result_array', '', '', array('datatableOrder', 'asc'));
				$datatable_remaining_attribute = $this->modelbasic->getValues('local_attributes', 'attribute_id,attributeName,displayName,global_attribute_id', array('module_id' => $module_id, 'presentIndatatable' => 0), 'result_array', '', '', array('datatableOrder', 'asc'));
				$formDisplayAttributes = $this->modelbasic->getValues('local_attributes', 'attribute_id,attributeName,displayName,global_attribute_id,attributeClass', array('module_id' => $module_id), 'result_array', '', '', array('orederNo', 'asc'));
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Attributes saved successfully');
					redirect('crud');
				}

				$data = array(
					'status' => 'success',
					'message' => 'Attributes saved successfully',
					'datatableAttributes' => $datatable_selected_attribute,
					'formDisplayAttributes' => $formDisplayAttributes,
					'datatable_remain_Attributes' => $datatable_remaining_attribute,
				);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('fail', 'Error while saving attributes');
					redirect('crud');
				}
				$data = array(
					'status' => 'fail',
					'message' => 'Error while saving attributes',
				);
			}
		} else {
			$data = array(
				'status' => 'success',
				'message' => '',
				'datatableAttributes' => '',
				'formDisplayAttributes' => '',
				'datatable_remain_Attributes' => '',
				'View_remain_Attributes' => '',
			);
		}
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	public function getAjaxdataObjects() {
		$_POST['columns'] = 'module_id, moduleName, moduleCode, moduleDescription, status, publish_status, created, moduleIcon';
		$requestData = $_REQUEST;
		$columns = explode(',', $this->input->post('columns', true));
		$selectColumns = "module_id, moduleName, moduleCode, moduleDescription, status, publish_status, created, moduleIcon";
		$totalData = $this->modelbasic->count_all_only('crud_module');
		$totalFiltered = $totalData;
		$result = $this->modelbasic->run_query('crud_module', $requestData, $columns, $selectColumns, '', '', '');
		//echo $this->db->last_query();die;
		if (!empty($requestData['search']['value'])) {
			$totalFiltered = count($result);
		}
		$data = array();
		if (!empty($result)) {
			foreach ($result as $row) {
				$nestedData = array();
				$nestedData['chk'] = intval($row['module_id']);
				$nestedData['module_id'] = intval($row['module_id']);
				$nestedData['moduleName'] = $row["moduleName"];
				$nestedData['moduleCode'] = $row["moduleCode"];
				$nestedData['moduleDescription'] = $row["moduleDescription"];
				$nestedData['created'] = strtotime($row["created"]);
				$nestedData['publish_status'] = $row["publish_status"];
				$nestedData['action'] = intval($row['module_id']);
				$nestedData['moduleIcon'] = $row['moduleIcon'];
				$data[] = $nestedData;
			}
		}
		$json_data = array(
			"draw" => intval($requestData['draw']), // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
			"recordsTotal" => intval($totalData), // total number of records
			"recordsFiltered" => intval($totalFiltered), // total number of records after searching, ifthere is no searching then totalFiltered=totalData
			"data" => $data, // total data array
		);
		$data['ajax'] = json_encode($json_data);
		$this->load->view('ajax_view', $data);
	}
	public function save_datatable_Attribute() {
		$module_id = intval($this->input->post('module_id'));
		$mydatatableArray = json_decode($_POST['AllDatatableattribute']);
		$formDisplayOrder = json_decode($_POST['AllformDisplayAttribute']);
		$formDisplayAttributeClass = json_decode($_POST['formDisplayAttributeClass']);
		$count_datatable = count($mydatatableArray);
		$count_formDisplayAttributeClass = count($formDisplayAttributeClass);
		$count_formDisplayOrder = count($formDisplayOrder);
		if (($count_formDisplayAttributeClass > 0 && $count_formDisplayOrder > 0) || $count_datatable > 0) {
			if (!empty($mydatatableArray)) {
				$localDataAttribute = $this->db->select('attribute_id')->from('local_attributes')->where('module_id', $module_id)->where('presentIndatatable', 1)->where_not_in('attribute_id', $mydatatableArray)->get()->result_array();
				if (!empty($localDataAttribute)) {
					foreach ($localDataAttribute as $dataattribute) {
						$datatableorder = array(
							'presentIndatatable' => 0,
							'datatableOrder' => 0,
						);
						$datatableAttributeupdated = $this->modelbasic->_update_custom('local_attributes', 'attribute_id', $dataattribute['attribute_id'], $datatableorder);
					}
				}

				for ($i = 0; $i < $count_datatable; $i++) {
					$localAttributeId = $this->modelbasic->getValues('local_attributes', 'attribute_id', array('module_id' => $module_id, 'attribute_id' => $mydatatableArray[$i]), 'row_array');

					$datatableorder = array(
						'presentIndatatable' => 1,
						'datatableOrder' => $i + 1,
					);
					$datatableAttributeupdated = $this->modelbasic->_update_custom('local_attributes', 'attribute_id', $localAttributeId['attribute_id'], $datatableorder);
				}
			}

			if (!empty($formDisplayOrder) && !empty($formDisplayAttributeClass) && $count_formDisplayAttributeClass == $count_formDisplayOrder) {
				for ($i = 0; $i < $count_formDisplayOrder; $i++) {
					$datatableorder = array(
						'attributeClass' => $formDisplayAttributeClass[$i],
						'orederNo' => $i + 1,
					);
					$formDisplayAttributeClassUpdated = $this->modelbasic->_update_custom('local_attributes', 'attribute_id', $formDisplayOrder[$i], $datatableorder);
				}
			}
			if ((isset($datatableAttributeupdated) && $datatableAttributeupdated == 1) || (isset($formDisplayAttributeClassUpdated) && $formDisplayAttributeClassUpdated == 1)) {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Display preferences saved successfully');
					redirect('crud');
				}
				$data = array(
					'status' => 'success',
					'message' => 'Display preferences saved successfully',
				);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('fail', 'Error while saving display preferences');
					redirect('crud');
				}
				$data = array(
					'status' => 'fail',
					'message' => 'Error while saving display preferences',
				);
			}
		} else {
			if ($count_datatable == 0) {
				$this->modelbasic->_update('local_attributes', array('module_id' => $module_id), array('presentIndatatable' => 0, 'datatableOrder' => 0));
			}
			$data = array(
				'status' => 'success',
				'message' => '',
			);
		}
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	public function getEditFormData() {
		$module_id = intval($this->input->post('module_id', true));
		$responseArray = $this->modelbasic->getValues('crud_module', '*', array('module_id' => $module_id), 'row_array');
		$order = array('orederNo', 'asc');
		$moduleData = $this->modelbasic->getValues('local_attributes', 'attribute_id,global_attribute_id,displayName', array('module_id' => $module_id), 'result_array', '', '', $order);
		$PermissionUsersData = $this->modelbasic->getValues('moduleuserpermission', 'moduleuserpermissionId', array('moduleId' => $module_id), 'row_array');
		$PermissionRolesData = $this->modelbasic->getValues('modulerolepermission', 'modulerolepermissionId', array('moduleId' => $module_id), 'row_array');
		$PermissionGroupsData = $this->modelbasic->getValues('modulegrouppermission', 'modulegrouppermissionId', array('moduleId' => $module_id), 'row_array');
		if (!empty($PermissionUsersData['moduleuserpermissionId'] != '')) {
			$filterBy = 1;
		} elseif (!empty($PermissionRolesData['modulerolepermissionId'] != '')) {
			$filterBy = 2;
		} else {
			$filterBy = 1;
		}
		$responseArray['attributeElements'] = $moduleData;
		$responseArray['filterBy'] = $filterBy;
		$data['ajax'] = json_encode($responseArray);
		$this->load->view('ajax_view', $data);
	}
	public function fetchUsers() {
		$module_id = $this->input->post('module_id', true);
		$pageNo = $this->input->post('pageNo', true);
		$searchString = $this->input->post('searchString', true);

		$filterBy = $this->input->post('filterBy', true);
		$data_array = array('id', 'desc');
		$offset = $pageNo * 8;
		$requestData = array();
		if (isset($searchString) && $searchString != '') {
			$requestData['search']['value'] = $searchString;
		}
		$requestData['length'] = 8;
		$requestData['start'] = $offset;

		$ajax_data = array();
		if ($filterBy == 1) {
			$columns = array('admin.name', 'admin.email');
			$selectColumns = 'admin.id,admin.name,admin.email,admin.profileimage,GROUP_CONCAT(moduleuserpermission.selectAll) as selectAll, GROUP_CONCAT(moduleuserpermission.moduleuserpermissionId) as moduleuserpermissionId,GROUP_CONCAT(moduleuserpermission.add) as "add", GROUP_CONCAT(moduleuserpermission.edit) as "edit" , GROUP_CONCAT(moduleuserpermission.delete) as "delete",  GROUP_CONCAT(moduleuserpermission.active) as "active", GROUP_CONCAT(moduleuserpermission.deactive) as "deactive",moduleuserpermission.moduleId';
			$join_array = array(array("moduleuserpermission", "(moduleuserpermission.adminId=admin.id AND moduleuserpermission.moduleId=$module_id)"));
			$allusers = $this->modelbasic->run_query('admin', $requestData, $columns, $selectColumns, '', '', '', $join_array, 'admin.id', 'admin.id', 'asc');
			if (!empty($allusers)) {
				foreach ($allusers as $user) {
					$isSelected = 0;
					$AllCheck = 0;
					$addCheck = 0;
					$editCheck = 0;
					$deleteCheck = 0;
					$activeCheck = 0;
					$deactiveCheck = 0;
					if ($user['moduleId'] != '') {
						$isSelected = 1;
						$AllCheck = 0;
						if ($user['selectAll'] == 1) {
							$AllCheck = 1;
						}
						if ($user['add'] == 1) {
							$addCheck = 1;
						}
						if ($user['edit'] == 1) {
							$editCheck = 1;
						}
						if ($user['delete'] == 1) {
							$deleteCheck = 1;
						}
						if ($user['active'] == 1) {
							$activeCheck = 1;
						}
						if ($user['deactive'] == 1) {
							$deactiveCheck = 1;
						}
					}

					if ($user['profileimage'] != '') {
						$avatar = $user['profileimage'];
					} else {
						$avatar = "avatar1.jpg";
					}

					$ajax_data[] = array(
						'name' => $user['name'],
						'avatar' => $avatar,
						'email' => $user['email'],
						'permissionid' => $user['id'],
						'isSelected' => $isSelected,
						'AllCheck' => $AllCheck,
						'addCheck' => $addCheck,
						'editCheck' => $editCheck,
						'deleteCheck' => $deleteCheck,
						'activeCheck' => $activeCheck,
						'deactiveCheck' => $deactiveCheck,
					);
				}
			}
		} elseif ($filterBy == 2) {
			$columns = array('role.rolename');
			$selectColumns = 'role.roleId,role.rolename,GROUP_CONCAT(modulerolepermission.selectAll) as selectAll, GROUP_CONCAT(modulerolepermission.modulerolepermissionId) as moduleuserpermissionId,GROUP_CONCAT(modulerolepermission.add) as "add", GROUP_CONCAT(modulerolepermission.edit) as "edit" , GROUP_CONCAT(modulerolepermission.delete) as "delete",  GROUP_CONCAT(modulerolepermission.active) as "active", GROUP_CONCAT(modulerolepermission.deactive) as "deactive",modulerolepermission.moduleid';
			$join_array = array(array("modulerolepermission", "(modulerolepermission.roleId=role.roleId AND modulerolepermission.moduleid=$module_id)"));
			$allroles = $this->modelbasic->run_query('role', $requestData, $columns, $selectColumns, '', '', '', $join_array, 'role.roleId', 'role.roleId', 'asc');

			//$allroles=$this->modelbasic->accessDatabase("role","id,rolename",'select',$data_array,'','',array(9,$offset))->result_array();
			if (!empty($allroles)) {
				foreach ($allroles as $role) {
					$isSelected = 0;
					$AllCheck = 0;
					$addCheck = 0;
					$editCheck = 0;
					$deleteCheck = 0;
					$activeCheck = 0;
					$deactiveCheck = 0;
					if ($role['moduleid'] != '') {
						$isSelected = 1;
						if ($role['selectAll'] == 1) {
							$AllCheck = 1;
						}
						if ($role['selectAll'] == 0 && $role['add'] == 1) {
							$addCheck = 1;
						}
						if ($role['selectAll'] == 0 && $role['edit'] == 1) {
							$editCheck = 1;
						}
						if ($role['selectAll'] == 0 && $role['delete'] == 1) {
							$deleteCheck = 1;
						}
						if ($role['active'] == 1) {
							$activeCheck = 1;
						}
						if ($role['deactive'] == 1) {
							$deactiveCheck = 1;
						}
					}
					$ajax_data[] = array(
						'name' => $role['rolename'],
						'avatar' => "role.png",
						'email' => '',
						'permissionid' => $role['roleId'],
						'isSelected' => $isSelected,
						'AllCheck' => $AllCheck,
						'addCheck' => $addCheck,
						'editCheck' => $editCheck,
						'deleteCheck' => $deleteCheck,
						'activeCheck' => $activeCheck,
						'deactiveCheck' => $deactiveCheck,
					);
				}
			}
		} /*elseif($filterBy==3){
				$allgroups=$this->modelbasic->accessDatabase("group","id,groupName",'select',$data_array,'','',array(9,$offset))->result_array();
	            if(!empty($allgroups))
	            {
	            	foreach ($allgroups as $value) {
	            		$group=$this->modelbasic->getValues('modulegrouppermission','modulegrouppermissionId,selectAll,add,edit,delete', array('moduleId'=>$module_id,'groupId'=>$value['id']),'row_array');
	            		if($group['id']!=''){
	            			$isSelected=1;
	            			if($group['selectAll']==1){
	            				$AllCheck=1;
	            			}else{
	            				$AllCheck=0;
	            			}
	            			if($group['selectAll']==0 && $group['add']==1 ){
	            				$addCheck=1;
	            			}else{
	            				$addCheck=0;
	            			}
	            			if($group['selectAll']==0 && $group['edit']==1){
	            				$editCheck=1;
	            			}else{
	            				$editCheck=0;
	            			}
	            			if($group['selectAll']==0 && $group['delete']==1){
	            				$deleteCheck=1;
	            			}else{
	            				$deleteCheck=0;
	            			}
	            		}
	            		else{
	            			$isSelected=0;
							$AllCheck=0;
							$addCheck=0;
							$editCheck=0;
							$deleteCheck=0;
	            		}
	            		$ajax_data[]=array(
	            			'name'=>$value['groupName'],
	            			'avatar'=>"role.png",
	            			'email'=>'',
	            			'permissionid'=>$value['id'],
	            			'isSelected'=>$isSelected,
	            			'AllCheck'=>$AllCheck,
	            			'addCheck'=>$addCheck,
	            			'editCheck'=>$editCheck,
	            			'deleteCheck'=>$deleteCheck
	            		);
	            	}
	            }
		*/
		$data['ajax'] = json_encode($ajax_data);
		$this->load->view('ajax_view', $data);
	}
	public function deleteAttribute() {
		$attribute_id = intval($this->input->post('attribute_id'));
		$global_attribute_id = intval($this->input->post('global_attribute_id'));
		$response = $this->modelbasic->_delete('local_attributes', array(
			'attribute_id' => $attribute_id,
			'global_attribute_id' => $global_attribute_id,
		));
		if ($response) {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('success', 'Attribute deleted successfully');
				redirect('crud');
			}
			$ajax_data = array(
				'status' => 'success',
				'message' => 'Attribute deleted successfully',
			);
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('fail', 'Something went wrong please try again');
				redirect('crud');
			}
			$ajax_data = array(
				'status' => 'fail',
				'message' => 'Something went wrong please try again',
			);
		}
		$data['ajax'] = json_encode($ajax_data);
		$this->load->view('ajax_view', $data);
	}
	public function viewDetails() {
		$module_id = $this->input->post('module_id', TRUE);
		$attributeList = array();
		$attributes = $this->modelbasic->getValues('local_attributes', 'attribute_id,attributeName,displayName,dataType,helpMessage', array(
			'module_id' => $module_id,
		), '', '', '', array(
			'orederNo',
			'asc',
		))->result_array();
		$datatableAttributes = $this->modelbasic->getValues('local_attributes', 'attribute_id,displayName', array('module_id' => $module_id, 'presentIndatatable' => 1), '', '', '', array('datatableOrder', 'asc'))->result_array();

		$formDisplayAttributes = $this->modelbasic->getValues('local_attributes', 'attribute_id,displayName', array('module_id' => $module_id), '', '', '', array('orederNo', 'asc'))->result_array();
		$attributeList = array(
			'attributes' => $attributes,
			'datatableAttributes' => $datatableAttributes,
			'formDisplayAttributes' => $formDisplayAttributes,
		);
		$data['ajax'] = json_encode($attributeList);
		$this->load->view('ajax_view', $data);
	}
	public function createModuleView($moduleId) {
		$reservedTables = array('admin', 'attribute_validations', 'backup', 'ci_exceptions', 'crud_module', 'data_types', 'global_attributes', 'local_attributes', 'modulegrouppermission', 'modulerolepermission', 'moduleuserpermission', 'settings', 'role', 'timezone', 'validation_rules');

		$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName,module_id', array(
			'publish_status' => 1,
			'module_id' => $moduleId,
		), 'row_array');

		if (in_array(strtolower($crudData['moduleCode']), $reservedTables)) {
			$ajax_data = array(
				'status' => 'fail',
				'message' => 'Module name ' . strtolower($crudData['moduleCode']) . ' you are trying to create is reserved, please try another name.',
			);
			return $ajax_data;
		}

		$data = array();
		$ajax_data = array();
		if (!empty($crudData)) {
			$attributes = $this->modelbasic->getValues('local_attributes', '*', array(
				'status' => 1,
				'module_id' => $moduleId,
			), '', '', '', array('orederNo', 'asc'))->result_array();

			$data['moduleName'] = $crudData['moduleName'];
			$data['moduleCode'] = $crudData['moduleCode'];
			$data['module_id'] = $crudData['module_id'];
			if (!empty($attributes)) {
				$data['attributes'] = $attributes;
			} else {
				$data['attributes'] = array();
			}
			$this->load->dbforge();
			$fields = array(
				$crudData['moduleCode'] . 'Id' => array(
					'type' => 'BIGINT',
					'constraint' => 11,
					'unsigned' => true,
					'auto_increment' => true,
					'null' => FALSE,
				),
			);

			
			$this->dbforge->add_field($fields);
			$this->dbforge->add_key($crudData['moduleCode'] . 'Id', TRUE);
			$this->dbforge->create_table(strtolower($crudData['moduleCode']), TRUE);
			$type = '';
			$constraint = '';
			$i = 0;
			if (!empty($attributes)) {
				foreach ($attributes as $key => $value) {

					$validationRules = $this->modelbasic->getValues('attribute_validations', 'rule,value', array('attributeId' => $value['attribute_id'], 'attributeType' => 2))->result_array();
					$newAttributeValidationRules = array();
					if (!empty($validationRules)) {
						foreach ($validationRules as $key => $validationRule) {
							$newAttributeValidationRules[$validationRule['rule']] = $validationRule['value'];
						}
					}
					$data['attributes'][$i]['validationRules'] = $newAttributeValidationRules;
					//$data['attributes'][$i]['attributeValidationRules']=$validationRules;

					// if multiselect exists then create relation table
					if ($value['dataType'] == 15 || $value['dataType'] == 10) {
						if ($value['sourceType'] == 2) {
							if (in_array(strtolower($crudData['moduleCode'] . $value['tableReference']), $reservedTables)) {
								$ajax_data = array(
									'status' => 'fail',
									'message' => 'Table name' . strtolower($crudData['moduleCode'] . $value['tableReference']) . ' you are trying to create is reserved, please try another name.',
								);
								return $ajax_data;
							}
							$fields = array(
								$crudData['moduleCode'] . $value['valueReference'] => array(
									'type' => 'BIGINT',
									'constraint' => 10,
									'unsigned' => true,
									'auto_increment' => true,
									'null' => FALSE,
								),
								$crudData['moduleCode'] . 'Id' => array(
									'type' => 'BIGINT',
									'constraint' => 10,
									'unsigned' => true,
									'null' => FALSE,
								),
								$value['valueReference'] => array(
									'type' => 'BIGINT',
									'constraint' => 10,
									'unsigned' => true,
									'null' => FALSE,
								),
							);

							$this->dbforge->add_field($fields);
							$this->dbforge->add_key($crudData['moduleCode'] . $value['valueReference'], TRUE);
							$this->dbforge->create_table(strtolower($crudData['moduleCode'] . $value['tableReference']), TRUE);

						} else {
							if (in_array(strtolower($crudData['moduleCode'] . $value['attributeName']), $reservedTables)) {
								$ajax_data = array(
									'status' => 'fail',
									'message' => 'Table name' . strtolower($crudData['moduleCode'] . $value['attributeName']) . ' you are trying to create is reserved, please try another name.',
								);
								return $ajax_data;
							}
							$fields = array(
								$crudData['moduleCode'] . $value['attributeName'] . 'Id' => array(
									'type' => 'BIGINT',
									'constraint' => 10,
									'unsigned' => true,
									'auto_increment' => true,
									'null' => FALSE,
								),
								$crudData['moduleCode'] . 'Id' => array(
									'type' => 'BIGINT',
									'constraint' => 10,
									'unsigned' => true,
									'null' => FALSE,
								),
								$value['attributeName'] => array(
									'type' => 'VARCHAR',
									'constraint' => 255,
									'null' => FALSE,
								),
							);
							$this->dbforge->add_field($fields);
							$this->dbforge->add_key($crudData['moduleCode'] . $value['attributeName'] . 'Id', TRUE);
							$this->dbforge->create_table(strtolower($crudData['moduleCode'] . $value['attributeName']), TRUE);
						}
					}

					if ($value['dataType'] == 14 && $value['fileSelectionType'] == 2) {
						if (in_array(strtolower($crudData['moduleCode'] . $value['attributeName']), $reservedTables)) {
							$ajax_data = array(
								'status' => 'fail',
								'message' => 'Table name' . strtolower($crudData['moduleCode'] . $value['attributeName']) . ' you are trying to create is reserved, please try another name.',
							);
							return $ajax_data;
						}
						$fields = array(
							$crudData['moduleCode'] . $value['attributeName'] . 'Id' => array(
								'type' => 'BIGINT',
								'constraint' => 10,
								'unsigned' => true,
								'auto_increment' => true,
								'null' => FALSE,
							),
							$crudData['moduleCode'] . 'Id' => array(
								'type' => 'BIGINT',
								'constraint' => 10,
								'unsigned' => true,
								'null' => FALSE,
							),
							$value['attributeName'] => array(
								'type' => 'VARCHAR',
								'constraint' => 255,
								'null' => FALSE,
							),
							'Size' => array(
								'type' => 'VARCHAR',
								'constraint' => 100,
								'null' => FALSE,
							),
						);
						$this->dbforge->add_field($fields);
						$this->dbforge->add_key($crudData['moduleCode'] . $value['attributeName'] . 'Id', TRUE);
						$this->dbforge->create_table(strtolower($crudData['moduleCode'] . $value['attributeName']), TRUE);
					}

					$columnname = $value['attributeName'];
					if ($value['dataType'] == 1 || $value['dataType'] == 7 || $value['dataType'] == 8 || $value['dataType'] == 12 || $value['dataType'] == 13 || $value['dataType'] == 14 || $value['dataType'] == 16 || $value['dataType'] == 9) {
						$type = 'VARCHAR';
						$constraint = 200;
					} elseif ($value['dataType'] == 2) {
						$type = 'DATE';
						$constraint = '';
					} elseif ($value['dataType'] == 3 || $value['dataType'] == 19) {
						$type = 'BIGINT';
						if ($value['dataType'] == 3) {
							$type = 'DECIMAL';
							$constraint = $value['totalLength'] . ',' . $value['noOfDecimals'];
						} else {
							$constraint = 11;
						}
					} elseif ($value['dataType'] == 4 || $value['dataType'] == 5) {
						$type = 'TEXT';
					} elseif ($value['dataType'] == 6) {
						$type = 'DATETIME';
						$constraint = '';
					} elseif ($value['dataType'] == 17) {
						$type = 'TINYINT';
						$constraint = 1;
						$defaultValue = $value['defaultValue'];
					} elseif ($value['dataType'] == 11) {
						$type = 'VARCHAR';
						$constraint = 255;
						if($value['sourceType']==2){
							$fieldsData=$this->db->field_data($value['tableReference']);
							if(!empty($fieldsData)){
								foreach($fieldsData as $fieldData){
									if($fieldData->name == $value['valueReference']){

										$type=$fieldData->type;
										$constraint=$fieldData->max_length;
									}
								}
							}

						}
						
					} elseif ($value['dataType'] == 18) {
						$type = 'Time';
						$constraint = '';
					}
					$field = array(
						$columnname => array(
							'type' => $type,
							'constraint' => $constraint,
							'null' => FALSE,
						),
					);
					if ($value['dataType'] != 15 && $value['dataType'] != 10 && ($value['dataType'] != 14 && $value['fileSelectionType'] != 2)) {
						$this->dbforge->add_column(strtolower($crudData['moduleCode']), $field);
					}else if($value['dataType'] == 14 && $value['fileSelectionType'] == 1){
						$this->dbforge->add_column(strtolower($crudData['moduleCode']), $field);
					}
					$i++;
				}
			}
			/*$created = array(
					'created' => array(
						'type' => 'DATETIME',
						'null' => FALSE,
					),
				);

			*/
			//$this->dbforge->add_field("created DATETIME DEFAULT CURRENT_TIMESTAMP");
			$this->dbforge->add_field("`created` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP");
			/*$modified = array(
					'modified' => array(
						'type' => 'DATETIME',
						'null' => FALSE,
					),
				);
			*/
			$this->dbforge->add_field("modified DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

			$status = array(
				'status' => array(
					'type' => 'TINYINT',
					'constraint' => 1,
					'default' => 1,
					'null' => FALSE,
				),
			);
			$this->dbforge->add_column(strtolower($crudData['moduleCode']), $status);
			$createdBy = array(
				'createdBy' => array(
					'type' => 'BIGINT',
					'constraint' => 11,
					'null' => FALSE,
				),
			);
			$this->dbforge->add_column(strtolower($crudData['moduleCode']), $createdBy);
			$modifiedBy = array(
				'modifiedBy' => array(
					'type' => 'BIGINT',
					'constraint' => 11,
					'null' => FALSE,
				),
			);
			$this->dbforge->add_column(strtolower($crudData['moduleCode']), $modifiedBy);

			$this->load->helper('file');

			$html = $this->load->view('custom/custom_controller_view', $data, TRUE);
			if (!write_file(APPPATH . 'controllers/' . ucfirst($crudData['moduleCode']) . '.php', '<?php' . ' ' . $html, 'w+')) {

				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('fail', 'Unable to write view file');
					//redirect('crud');
				}
				$ajax_data = array(
					'status' => 'fail',
					'message' => 'Unable to write view file',
				);
			} else {
				if (!is_dir(APPPATH . 'views/' . strtolower($crudData['moduleCode']) . '/')) {
					mkdir(APPPATH . 'views/' . strtolower($crudData['moduleCode']) . '/', 0777, TRUE);
				}
				$html = $this->load->view('custom/custom_view', $data, TRUE);
				if (!write_file(APPPATH . 'views/' . strtolower($crudData['moduleCode']) . '/' . strtolower($crudData['moduleCode']) . '_view.php', $html, 'w+')) {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('fail', 'Unable to write view file');
						//redirect('crud');
					}
					$ajax_data = array(
						'status' => 'fail',
						'message' => 'Unable to write view file',
					);
				} else {

					$css = $this->load->view('custom/css_view', $data, TRUE);
					if (!write_file(APPPATH . 'views/' . strtolower($crudData['moduleCode']) . '/css_view.php', $css, 'w+')) {
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('fail', 'Unable to write js file');
							//redirect('crud');
						}
						$ajax_data = array(
							'status' => 'fail',
							'message' => 'Unable to write js file',
						);
					} else {

						$js = $this->load->view('custom/js_view', $data, TRUE);
						if (!write_file(APPPATH . 'views/' . strtolower($crudData['moduleCode']) . '/js_view.php', $js, 'w+')) {
							if (!$this->input->is_ajax_request()) {
								$this->session->set_flashdata('fail', 'Unable to write css file');
								redirect('crud');
							}
							$ajax_data = array(
								'status' => 'fail',
								'message' => 'Unable to write css file',
							);
						} else {

							if(!is_dir(APPPATH.'controllers/api')){
								mkdir(APPPATH.'controllers/api');
							}    			
							$html=$this->load->view('custom/rest_controller_view', $data, TRUE);
							if(!write_file(APPPATH.'controllers/api/'.ucfirst($crudData['moduleCode']).'.php','<?php'.' '.$html,'w+')){
								if(!$this->input->is_ajax_request()){
									$this->session->set_flashdata('fail', 'Unable to write api controller file');
									//redirect('crud');
								}
								$ajax_data=array(
									'status'=>'fail',
									'message'=>'Unable to write api controller file'
								);
							}else{
								$ajax_data = array(
									'status' => 'success',
									'message' => 'Module is published successfully.',
								);
							}
							
						}
					}
				}
			} 
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('fail', 'Module you are trying to create is not publised.');
				redirect('crud');
			}
			$ajax_data = array(
				'status' => 'fail',
				'message' => 'Module you are trying to create is not publised.',
			);
		}
		return $ajax_data;
	}
	public function createController($moduleId) {
		$this->load->helper('file');
		$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array(
			'publish_status' => 1,
			'module_id' => $moduleId,
		), 'row_array');

		if (!empty($crudData)) {
			$data['moduleName'] = $crudData['moduleName'];
			$data['moduleCode'] = $crudData['moduleCode'];
			$attributes = $this->modelbasic->getValues('local_attributes', '*', array(
				'status' => 1,
				'module_id' => $moduleId,
			))->result_array();
			if (!empty($attributes)) {
				$data['attributes'] = $attributes;
			} else {
				$data['attributes'] = array();
			}

			$html = $this->load->view('custom/custom_controller_view', $data, TRUE);
			if (!write_file(APPPATH . 'controllers/' . ucfirst($crudData['moduleCode']) . '.php', '<?php' . ' ' . $html)) {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('fail', 'Unable to write view file');
					redirect('crud');
				}
				$ajax_data = array(
					'status' => 'fail',
					'message' => 'Unable to write view file',
				);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Controller is published successfully.');
					redirect('crud');
				}
				$ajax_data = array(
					'status' => 'success',
					'message' => 'Controller is published successfully.',
				);
			}
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('fail', 'Module you are trying to create is not publised.');
				redirect('crud');
			}
			$ajax_data = array(
				'status' => 'fail',
				'message' => 'Module you are trying to create is not publised.',
			);
		}
		$data['ajax'] = json_encode($ajax_data);
		$this->load->view('ajax_view', $data);
	}
	public function multiselect_action() {
		if (!empty($_POST)) {
			$check = $this->input->post('checkall', true);
			foreach ($check as $key => $value) {
				if ($this->input->post('listaction', TRUE) == '1') {
					$updateData = array('status' => '1');
					$res = $this->modelbasic->_update_custom('crud_module', 'module_id', $key, $updateData);
				} elseif ($this->input->post('listaction', TRUE) == '2') {
					$updateData = array('status' => '0');
					$res = $this->modelbasic->_update_custom('crud_module', 'module_id', $key, $updateData);
				} elseif ($this->input->post('listaction', TRUE) == '3') {
					if ($key == 1) {
						$res = 0;
					} else {
						$this->load->dbforge();
						$this->load->helper('file');
						$module_id = $key;
						$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array('module_id' => $module_id, 'publish_status' => 1), 'row_array');
						if (!empty($crudData)) {
							$moduleNameLower = strtolower($crudData['moduleCode']);
							$moduleControllerPath = APPPATH . 'controllers/' . ucfirst($crudData['moduleCode'] . '.php');
							$moduleRestControllerPath = APPPATH . 'controllers/api/' . ucfirst($crudData['moduleCode'] . '.php');
							$tableNames=$this->getRefTableNames($module_id,$crudData);
							$table_list=array($moduleNameLower,'moduleuserpermission','modulerolepermission','modulegrouppermission','local_attributes','crud_module');
							if(!empty($tableNames)){
								foreach ($tableNames as $tableName) {
									$table_list[]=$tableName;
									$this->dbforge->drop_table($tableName);
								}
							}
							$this->moduleBackup($crudData['moduleCode'],$table_list);
							$this->dbforge->drop_table($moduleNameLower);
							if (file_exists($moduleControllerPath)) {
								unlink($moduleControllerPath);
							}

							if (file_exists($moduleRestControllerPath)) {
								unlink($moduleRestControllerPath);
							}
							if (is_dir(APPPATH . 'views/' . $moduleNameLower . '/')) {
								delete_files(APPPATH . 'views/' . $moduleNameLower, true);
								rmdir(APPPATH . 'views/' . $moduleNameLower);
							}
						}
						$userPermissionDeleted = $this->modelbasic->_delete("moduleuserpermission", array('module_id' => $module_id));
						$rolePermissionDeleted = $this->modelbasic->_delete("modulerolepermission", array('module_id' => $module_id));
						$groupPermissionDeleted = $this->modelbasic->_delete("modulegrouppermission", array('module_id' => $module_id));
						$localAttributeDeleted = $this->modelbasic->_delete("local_attributes", array('module_id' => $module_id));
						$res = $this->modelbasic->_delete("crud_module", array('module_id' => $module_id));
					}
				}
			}
			if ($res > 0) {
				if ($this->input->post('listaction', TRUE) == '3') {
					$msg = 'Crud modules deleted successfully';
				} else {
					$msg = 'Crud modules status updated successfully';
				}
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', $msg);
					redirect('crud');
				}
				$responseArray = array('status' => 'success', 'message' => $msg);
			} else {
				if ($res == 0) {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('error', 'Settings module can not be deleted.');
						redirect('crud');
					}
					$responseArray = array('status' => 'fail', 'message' => 'Settings module can not be deleted.');
				} else {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('crud');
					}
					$responseArray = array('status' => 'fail', 'message' => 'Sorry something went wrong, please try again');
				}
			}
			$data['ajax'] = json_encode($responseArray);
			$this->load->view('ajax_view', $data);
		}
	}
	public function addPermissionData() {
		$permissionIdData = json_decode($_POST['permissionId']);
		$actiondata = json_decode($_POST['actiondata']);
		$filterBy = $this->input->post('filterBy', true);
		$draft = $this->input->post('draft', true);
		$module_id = $this->input->post('module_id', true);
		if ($draft == 0) {
			$updated = $this->modelbasic->_update_custom('crud_module', 'module_id', $module_id, array('publish_status' => 1));
			$createModuleView = $this->createModuleView($module_id);
			if ($createModuleView['status'] == 'success') {
				$data = array('moduleId' => $module_id, 'created' => date('Y-m-d H:i:s'));
				if (!empty($permissionIdData)) {
					foreach ($permissionIdData as $id) {
						if ($filterBy == 1) {
							$res = $this->modelbasic->_delete('moduleuserpermission', array('moduleId' => $module_id, 'adminId' => $id));
							$data['adminId'] = $id;
							$insertid = $this->modelbasic->_insert('moduleuserpermission', $data);
							foreach ($actiondata as $key => $action) {
								$number = preg_replace("/[^0-9]/", '', $action);
								$saveactionData = array();
								if ($number == $id) {
									if ('select_all' . $id == $action) {
										$saveactionData = array('selectAll' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1, 'active' => 1, 'deactive' => 1);
									} else if ('add' . $id == $action) {
										$saveactionData = array('add' => 1);
									} else if ('edit' . $id == $action) {
										$saveactionData = array('edit' => 1);
									} else if ('delete' . $id == $action) {
										$saveactionData = array('delete' => 1);
									} else if ('active' . $id == $action) {
										$saveactionData = array('active' => 1);
									} else if ('deactive' . $id == $action) {
										$saveactionData = array('deactive' => 1);
									}
									$updatePermission = $this->modelbasic->_update('moduleuserpermission', array('moduleId' => $module_id, 'adminId' => $id), $saveactionData);
								}
							}
						} elseif ($filterBy == 2) {
							$res = $this->modelbasic->_delete('modulerolepermission', array('moduleId' => $module_id, 'roleId' => $id));
							$data['roleId'] = $id;
							$insertid = $this->modelbasic->_insert('modulerolepermission', $data);
							foreach ($actiondata as $key => $action) {
								$number = preg_replace("/[^0-9]/", '', $action);
								$saveactionData = array();
								if ($number == $id) {
									if ('select_all' . $id == $action) {
										$saveactionData = array('selectAll' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1, 'active' => 1, 'deactive' => 1);
									} else if ('add' . $id == $action) {
										$saveactionData = array('add' => 1);
									} else if ('edit' . $id == $action) {
										$saveactionData = array('edit' => 1);
									} else if ('delete' . $id == $action) {
										$saveactionData = array('delete' => 1);
									} else if ('active' . $id == $action) {
										$saveactionData = array('active' => 1);
									} else if ('deactive' . $id == $action) {
										$saveactionData = array('deactive' => 1);
									}
									$updatePermission = $this->modelbasic->_update('modulerolepermission', array('moduleId' => $module_id, 'roleId' => $id), $saveactionData);
								}
							}
						}
						/*$insertaction=$this->modelbasic->_insert('modulegrouppermission', $saveactionData);*/
					}
					if ($insertid > 0) {
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('success', 'Module published successfully');
							redirect('crud');
						}
						$ajax_data = array(
							'status' => 'success',
							'message' => 'Module published successfully',
						);
					} else {
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('fail', 'Error while publishing module');
							redirect('crud');
						}
						$ajax_data = array(
							'status' => 'fail',
							'message' => 'Error while publishing module',
						);
					}
				} else {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('success', 'Module published successfully');
						redirect('crud');
					}
					$ajax_data = array(
						'status' => 'success',
						'message' => 'Module published successfully',
					);
				}
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('fail', 'Error while publishing module');
					redirect('crud');
				}
				$ajax_data = array(
					'status' => 'fail',
					'message' => 'Error while publishing module',
				);
			}
		} else {
			$data = array('moduleId' => $module_id, 'created' => date('Y-m-d H:i:s'));
			if (!empty($permissionIdData)) {
				foreach ($permissionIdData as $id) {
					if ($filterBy == 1) {
						$res = $this->modelbasic->_delete('moduleuserpermission', array('moduleId' => $module_id, 'adminId' => $id));
						$data['adminId'] = $id;
						$insertid = $this->modelbasic->_insert('moduleuserpermission', $data);
						foreach ($actiondata as $key => $action) {
							$number = preg_replace("/[^0-9]/", '', $action);
							if ($number == $id) {
								if ('select_all' . $id == $action) {
									$saveactionData = array('selectAll' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1, 'active' => 1, 'deactive' => 1);
								} else if ('add' . $id == $action) {
									$saveactionData = array('add' => 1);
								} else if ('edit' . $id == $action) {
									$saveactionData = array('edit' => 1);
								} else if ('delete' . $id == $action) {
									$saveactionData = array('delete' => 1);
								} else if ('active' . $id == $action) {
									$saveactionData = array('active' => 1);
								} else if ('deactive' . $id == $action) {
									$saveactionData = array('deactive' => 1);
								}
								$updatePermission = $this->modelbasic->_update('moduleuserpermission', array('moduleId' => $module_id, 'adminId' => $id), $saveactionData);
							}
						}
					} elseif ($filterBy == 2) {
						$res = $this->modelbasic->_delete('modulerolepermission', array('moduleId' => $module_id, 'roleId' => $id));
						$data['roleId'] = $id;
						$insertid = $this->modelbasic->_insert('modulerolepermission', $data);
						foreach ($actiondata as $key => $action) {
							$number = preg_replace("/[^0-9]/", '', $action);
							if ($number == $id) {
								if ('select_all' . $id == $action) {
									$saveactionData = array('selectAll' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1, 'active' => 1, 'deactive' => 1);
								} else if ('add' . $id == $action) {
									$saveactionData = array('add' => 1);
								} else if ('edit' . $id == $action) {
									$saveactionData = array('edit' => 1);
								} else if ('delete' . $id == $action) {
									$saveactionData = array('delete' => 1);
								} else if ('active' . $id == $action) {
									$saveactionData = array('active' => 1);
								} else if ('deactive' . $id == $action) {
									$saveactionData = array('deactive' => 1);
								}
								$updatePermission = $this->modelbasic->_update('modulerolepermission', array('moduleId' => $module_id, 'roleId' => $id), $saveactionData);
							}
						}
					}
				}
				if ($insertid > 0) {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('success', 'Module successfully saved in draft');
						redirect('crud');
					}
					$ajax_data = array(
						'status' => 'success',
						'message' => 'Module successfully saved in draft',
					);
				} else {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('fail', 'Error while saving module draft');
						redirect('crud');
					}
					$ajax_data = array(
						'status' => 'fail',
						'message' => 'Error while saving permission data',
					);
				}
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Module successfully saved in draft');
					redirect('crud');
				}
				$ajax_data = array(
					'status' => 'success',
					'message' => 'Module successfully saved in draft',
				);
			}
		}
		$data['ajax'] = json_encode($ajax_data);
		$this->load->view('ajax_view', $data);
	}
	public function moduleDelete() {
		$this->load->dbforge();
		$this->load->helper('file');
		$module_id = $this->input->post('module_id', True);
		$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array('module_id' => $module_id, 'publish_status' => 1), 'row_array');
		if (!empty($crudData)) {
			$moduleNameLower = strtolower($crudData['moduleCode']);
			$moduleControllerPath = APPPATH . 'controllers/' . ucfirst($crudData['moduleCode'] . '.php');
			$moduleRestControllerPath = APPPATH . 'controllers/api/' . ucfirst($crudData['moduleCode'] . '.php');
			$tableNames=$this->getRefTableNames($module_id,$crudData);
			$table_list=array($moduleNameLower,'moduleuserpermission','modulerolepermission','modulegrouppermission','local_attributes','crud_module');
			if(!empty($tableNames)){
				foreach ($tableNames as $tableName) {
					$table_list[]=$tableName;
					$this->dbforge->drop_table($tableName);
				}
			}
			$this->moduleBackup($crudData['moduleCode'],$table_list);
			

			$this->dbforge->drop_table($moduleNameLower);
			if (file_exists($moduleRestControllerPath)) {
				unlink($moduleRestControllerPath);
			}

			if (file_exists($moduleControllerPath)) {
				unlink($moduleControllerPath);
			}
			if (is_dir(APPPATH . 'views/' . $moduleNameLower . '/')) {
				delete_files(APPPATH . 'views/' . $moduleNameLower, true);
				rmdir(APPPATH . 'views/' . $moduleNameLower);
			}
		}

		$userPermissionDeleted = $this->modelbasic->_delete("moduleuserpermission", array('module_id' => $module_id));
		$rolePermissionDeleted = $this->modelbasic->_delete("modulerolepermission", array('module_id' => $module_id));
		$groupPermissionDeleted = $this->modelbasic->_delete("modulegrouppermission", array('module_id' => $module_id));
		$localAttributeDeleted = $this->modelbasic->_delete("local_attributes", array('module_id' => $module_id));
		$ModuleDeleted = $this->modelbasic->_delete("crud_module", array('module_id' => $module_id));


		if ($ModuleDeleted == 1) {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('success', 'Module deleted successfully');
				redirect('crud');
			}
			$data = array('status' => 'success', 'message' => 'Module deleted Successfully.');
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('error', 'Sorry Something went wrong, please try again');
				redirect('crud');
			}
			$data = array('status' => 'fail', 'message' => 'Sorry Something went wrong, please try again');
		}
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	function moduleBackup($moduleName,$table_list){
		$moduleNameLower = strtolower($moduleName);
		$timestamp = Date('Y-m-d H i s');
		//module db tables backup
		$this->load->dbutil();
		
		$prefs = array(
			'tables' => $table_list,
			'format' => 'txt',
			'add_insert' => TRUE,
			'newline' => "\n",
		);
		$res = $this->dbutil->backup($prefs);
		if ($res != '') {
			if (!is_dir('./uploads/backup/')) {
				mkdir('./uploads/backup/', 0777, TRUE);
			}
			$timestamp = Date('Y-m-d H i s');
			$data['databasename'] = 'DB_Backup_' . $timestamp . '.sql';
			$this->load->helper('file');
			write_file('./uploads/backup/'.ucfirst($moduleName).'_DB_Backup_' . $timestamp . '.sql', $res);
		}
		//module code backup
		$this->load->library('zip');
		$this->zip->compression_level = 9;
		if (!is_dir('./uploads/backup/code/')) {
			mkdir('./uploads/backup/code/', 0777, TRUE);
		}
		$data['codename'] = 'Backup_' . $timestamp . '.zip';
		$this->zip->clear_data();
		$moduleControllerPath =APPPATH. 'controllers/' . ucfirst($moduleName . '.php');
		$moduleRestControllerPath =APPPATH. 'controllers/api/' . ucfirst($moduleName . '.php');
		$moduleViewsPath=APPPATH . 'views/' . $moduleNameLower;
		//$this->zip->read_dir($moduleViewsPath, FALSE);
		$this->zip->read_file($moduleViewsPath.'/js_view.php', 'views/js_view.php');
		$this->zip->read_file($moduleViewsPath.'/css_view.php', 'views/css_view.php');
		$this->zip->read_file($moduleViewsPath.'/'.$moduleNameLower.'_view.php', 'views/'.$moduleNameLower.'_view.php');
		$this->zip->read_file($moduleControllerPath, 'controllers/'.ucfirst($moduleName . '.php'));
		$this->zip->read_file($moduleRestControllerPath, 'controllers/api/'.ucfirst($moduleName . '.php'));
		$this->zip->archive('./uploads/backup/code/'.ucfirst($moduleName).'_Backup_' . $timestamp . '.zip');
	}
	function getRefTableNames($module_id,$crudData){

		$attributes = $this->modelbasic->getValues('local_attributes', '*', array(
			'status' => 1,
			'module_id' => $module_id,
		), '', '', '', array('orederNo', 'asc'))->result_array();
		$tableNames=array();
		if (!empty($attributes)) {
			foreach ($attributes as $key => $value) {
				if ($value['dataType'] == 15 || $value['dataType'] == 10) {
					if ($value['sourceType'] == 2) {
						$tableNames[]=strtolower($crudData['moduleCode'] . $value['tableReference']);
					}else{
						$tableNames[]=strtolower($crudData['moduleCode'] . $value['attributeName']);
					}
				}

				if ($value['dataType'] == 14 && $value['fileSelectionType'] == 2) {
					$tableNames[]=strtolower($crudData['moduleCode'] . $value['attributeName']);
				}
			}
		}
		return $tableNames;
	}
	public function getSourceData() {
		$tables = $this->modelbasic->getValues('crud_module', "LOWER(moduleCode) as table_name", array('publish_status' => 1))->result_array();
		if (!$this->input->is_ajax_request()) {
			$this->session->set_flashdata('success', 'Source data retrived successfully.');
			redirect('crud');
		}
		$data = array('status' => 'success', 'message' => 'Source data retrived successfully.', 'source' => $tables);
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	public function getFieldList() {
		$table_name = $this->input->post('table_name', true);
		$fields = $this->db->list_fields($table_name);
		if (!$this->input->is_ajax_request()) {
			$this->session->set_flashdata('success', 'Source data retrived successfully.');
			redirect('crud');
		}
		$data = array('status' => 'success', 'message' => 'Field list retrived successfully.', 'fields' => $fields);
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	public function getAttributesList() {
		$moduleId = intval($this->input->post('moduleId', true));
		if ($moduleId > 0) {
			$attributesList = $this->modelbasic->getValues('local_attributes', 'attribute_id,displayName,attributeName', array('module_id' => $moduleId, 'status' => 1))->result_array();
			if (!$this->input->is_ajax_request()) {
				redirect('crud');
			}
			$data['ajax'] = json_encode($attributesList);
			$this->load->view('ajax_view', $data);
		}
	}
	public function getValidationRules() {
		$dataType = intval($this->input->post('dataType', true));
		if ($dataType > 0) {
			$validationRules = $this->modelbasic->getValues('validation_rules', 'rule,ruleName', array('dataType' => $dataType, 'status' => 1))->result_array();
			if (!$this->input->is_ajax_request()) {
				redirect('crud');
			}
			$data['ajax'] = json_encode($validationRules);
			$this->load->view('ajax_view', $data);
		}
	}
	public function publishDraft() {
		$module_id = $this->input->post('module_id');
		$updated = $this->modelbasic->_update_custom('crud_module', 'module_id', $module_id, array('publish_status' => 1));
		$createModuleView = $this->createModuleView($module_id);
		if ($createModuleView['status'] == 'success') {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('success', 'Module Published successfully');
				redirect('crud');
			}
			$data = array('status' => 'success', 'message' => 'Module Published Successfully.');
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('error', 'Sorry Something went wrong');
				redirect('crud');
			}

			$data = array('status' => 'fail', 'message' => 'Sorry Something went wrong, Please try again');
		}
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}
	public function siteSetting() {
		$setting = $this->modelbasic->getValues('settings', 'Variable,Value', array(), 'result_array');
		if (!empty($setting)) {
			$newsetting = array();
			foreach ($setting as $key => $value) {
				$newsetting[$value['Variable']] = $value['Value'];
			}
		}
		$data['siteSeting'] = $newsetting;
		$data['subview'] = 'siteSetting/siteSetting_view';
		$this->load->view('_main_layout', $data);
	}
	public function addSiteSetting() {
		$this->form_validation->set_error_delimiters('<div class="error"></div>');
		$this->form_validation->set_rules('app_name', 'App Name', 'required');
		/*$this->form_validation->set_rules('app_logo', 'App Logo', 'required');*/
		$this->form_validation->set_rules('company_name', 'Company Name', 'required');
		$this->form_validation->set_rules('company_email', 'Company Email', 'required');
		if ($this->form_validation->run()) {
			if (!empty($_FILES['app_logo'])) {
				if (!is_dir('./uploads/Site_logo/')) {
					mkdir('./uploads/Site_logo/', 0777, TRUE);
				}
				if (!empty($_FILES['app_logo']['name'])) {
					$_FILES['file']['name'] = $_FILES['app_logo']['name'];
					$_FILES['file']['type'] = $_FILES['app_logo']['type'];
					$_FILES['file']['tmp_name'] = $_FILES['app_logo']['tmp_name'];
					$_FILES['file']['error'] = $_FILES['app_logo']['error'];
					$_FILES['file']['size'] = $_FILES['app_logo']['size'];

					// Set preference
					$config['upload_path'] = './uploads/Site_logo/';
					$config['allowed_types'] = 'jpg|jpeg|png|gif';
					$config['max_size'] = '5000'; // max_size in kb
					$config['file_name'] = $_FILES['app_logo']['name'];
					//Load upload library
					$this->load->library('upload', $config);
					// File upload
					if ($this->upload->do_upload('file')) {
						// Get data about the file
						$uploadData = $this->upload->data();
						$filename = $uploadData['file_name'];
						$variable = $this->modelbasic->getValues('settings', 'SettingsId,Value', array(
							'Variable' => 'app_logo'), 'row_array');
						{
							if ($variable['SettingsId'] == '') {
								$this->modelbasic->_insert('settings', array('Variable' => 'app_logo', 'Value' => $filename));
							} else {
								unlink('./uploads/Site_logo/' . $variable['Value'] . '');
								$data = array('Variable' => 'app_logo', 'Value' => $filename);
								$updated = $this->modelbasic->_update_custom('settings', 'SettingsId', $variable['SettingsId'], $data);
							}
						}
					}
				}
			}

			foreach ($_POST as $key => $value) {
				//print_r($key);die;
				$variable = $this->modelbasic->getValues('settings', 'SettingsId', array(
					'Variable' => $key), 'row_array');
				if ($variable['SettingsId'] == '') {
					$id = $this->modelbasic->_insert('settings', array('Variable' => $key, 'Value' => $value));
				} else {
					$data = array('Variable' => $key, 'Value' => $value);
					$updated = $this->modelbasic->_update_custom('settings', 'SettingsId', $variable['SettingsId'], $data);
				}
			}

			if (isset($updated) && $updated) {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Site Setting updated successfully');
					redirect('crud/siteSetting');
				}
				$data = array('status' => 'success', 'message' => 'Site Setting updated Successfully.');
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Site Setting inserted successfully');
					redirect('crud/siteSetting');
				}
				$data = array('status' => 'success', 'message' => 'Site Setting inserted Successfully.');
			}
			$data['ajax'] = json_encode($data);
			$this->load->view('ajax_view', $data);
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			}
		}
	}
}