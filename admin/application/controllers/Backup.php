<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Backup extends CI_Controller {
	public function __construct() {
		parent::__construct();
		if (!is_logged_in()) {
			redirect('auth');
		}
		if (!is_having_permission($permissionname = '', 74)) {
			$this->session->set_flashdata('error', 'You do not have permission to access this url');
			redirect('dashboard');
		}
		$this->load->library('form_validation');
	}
	public function index() {
		$data['moduleId'] = 74;
		$data['role'] = $this->session->userdata('role');
		$data['subview'] = 'backup/backup_view';
		$this->load->view('_main_layout', $data);
	}
	public function addedit($id = '') {
		$this->form_validation->set_error_delimiters('<div class="error"></div>');
		$this->form_validation->set_rules('databasename', 'Database', 'required');
		if ($_POST['databasename'] == 2) {
			$this->form_validation->set_rules('tables[]', 'Tables', 'required');
		}
		if ($this->form_validation->run()) {
			$data = array();
			$database = $this->input->post('databasename', TRUE);
			if ($database == 1) {
				$table_list = $this->db->list_tables();
			} else {
				$table_list = $this->input->post('tables', TRUE);
			}
			$tablename = '';
			if (!empty($table_list)) {
				foreach ($table_list as $value) {
					$tablename .= $value . ',' . ' ';
				}
				$data['tables'] = $tablename;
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
					write_file('./uploads/backup/DB_Backup_' . $timestamp . '.sql', $res);

					$this->load->library('zip');
					$this->zip->compression_level = 9;
					if (!is_dir('./uploads/backup/code/')) {
						mkdir('./uploads/backup/code/', 0777, TRUE);
					}
					$data['codename'] = 'Backup_' . $timestamp . '.zip';
					/*$this->zip->read_dir('./application/controllers', FALSE);
					$this->zip->read_dir('./application/views', FALSE);*/
					$path = dirname(dirname(__DIR__));
					$this->zip->clear_data();
					$this->zip->read_dir($path, FALSE);
					$this->zip->archive('./uploads/backup/code/Backup_' . $timestamp . '.zip');
				}
			}
			if ($id != '') {
				$updated = $this->modelbasic->_update_custom('backup', 'id', $id, $data);
			} else {
				$data['created'] = date('Y-m-d H:i:s');
				$id = $this->modelbasic->_insert('backup', $data);
			}
			if ($id > 0) {
				if (!empty($files)) {
					foreach ($files as $key => $attributeFiles) {
						$i = 0;
						foreach ($attributeFiles as $file) {
							$fileData = array('moduleCode' => 'backup', 'filename' => $file, 'size' => filesize('./uploads/backup/' . $file), 'attributeName' => $key, 'relation_id' => $id);

							$this->modelbasic->_insert('files', $fileData);
							$i++;
						}
					}
				}
				if (isset($updated) && $updated) {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('success', 'Backup updated successfully');
						redirect('backup');
					}
					$data = array('status' => 'success', 'message' => 'Backup updated Successfully.');
				} else {
					if (!$this->input->is_ajax_request()) {
						$this->session->set_flashdata('success', 'Backup inserted successfully');
						redirect('backup');
					}
					$data = array('status' => 'success', 'message' => 'Backup inserted Successfully.');
				}
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Sorry something went wrong, please try again');
					redirect('backup');
				}
				$data = array('status' => 'fail', 'message' => 'Sorry Something went wrong, Please try again');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			}
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			} else {
				$data['subview'] = 'backup/backup_view';
				$this->load->view('_main_layout', $data);
			}
		}
	}
	public function getAjaxdataObjects() {
		$join_array = array();
		$_POST['columns'] = 'chk,id,databasename,tables,codename,status,created';
		$requestData = $_REQUEST;
		$columns = explode(',', $this->input->post('columns', true));
		$selectColumns = 'id,databasename,tables,codename,status,created';
		$totalData = $this->modelbasic->count_all_only('backup');
		$totalFiltered = $totalData;
		$result = $this->modelbasic->run_query('backup', $requestData, $columns, $selectColumns, '', '', '', $join_array);
		if (!empty($requestData['search']['value'])) {
			$totalFiltered = count($result);
		}
		$data = array();
		if (!empty($result)) {
			foreach ($result as $row) {
				$nestedData = array();
				$nestedData['chk'] = intval($row['id']);
				$nestedData['databasename'] = $row['databasename'];
				$nestedData['tables'] = $row['tables'];
				$nestedData['codename'] = $row['codename'];
				$nestedData['action'] = intval($row['id']);
				$nestedData['created'] = strtotime($row["created"]);
				$nestedData['status'] = $row["status"];
				$data[] = $nestedData;
			}
		}
		$json_data = array(
			"draw" => intval($requestData['draw']), // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
			"recordsTotal" => intval($totalData), // total number of records
			"recordsFiltered" => intval($totalFiltered), // total number of records after searching, if there is no searching then totalFiltered=totalData
			"data" => $data, // total data array
		);

		$data['ajax'] = json_encode($json_data);
		$this->load->view('ajax_view', $data);
	}
	function getEditFormData() {
		$id = $this->input->post('id', true);
		$responseArray = $this->modelbasic->getValues('backup', '*', array('id' => $id), 'row_array');
		$newArray = array();
		$newResponseArray = array();
		if (!empty($responseArray)) {
			foreach ($responseArray as $key => $response) {
				if (!empty($newArray) && isset($newArray[$key])) {
					if ($newArray[$key] == 6) {
						$newResponseArray[$key] = date('m-d-Y h:i A', strtotime($response));
					} elseif ($newArray[$key] == 2) {
						$newResponseArray[$key] = date('m-d-Y', strtotime($response));
					} elseif ($newArray[$key] == 14) {
						$fileSelectionType = $this->modelbasic->getValue('local_attributes', 'fileSelectionType', array('module_id' => '74', 'attributeName' => $key));

						if ($fileSelectionType == 1) {
							$newResponseArray[$key]['initialPreviewData'][] = base_url() . 'uploads/backup/' . $response;
							$filesize = 0;
							if ($response != '' && file_exists('./uploads/backup/' . $response)) {
								$filesize = filesize('./uploads/backup/' . $response);
							}
							$newResponseArray[$key]['initialPreviewConfigData'][] = array('caption' => $response, 'size' => $filesize, 'extra' => array('attribute' => $key, 'fileSelectionType' => $fileSelectionType, 'foldername' => 'backup', 'filename' => $response), 'key' => $responseArray['id'], 'url' => base_url() . 'backup/fileDelete');

						} else {
							$files = $this->modelbasic->getValues('files', '*', array('relation_id' => $id, 'attributeName' => $key, 'moduleCode' => 'backup'))->result_array();

							if (!empty($files)) {
								foreach ($files as $file) {
									$newResponseArray[$key]['initialPreviewData'][] = base_url() . 'uploads/backup/' . $file['filename'];
									$filesize = 0;
									if ($file['filename'] != '' && file_exists('./uploads/backup/' . $file['filename'])) {
										$filesize = filesize('./uploads/backup/' . $file['filename']);
									}
									$newResponseArray[$key]['initialPreviewConfigData'][] = array('caption' => $file['filename'], 'size' => $filesize, 'extra' => array('attribute' => $key, 'fileSelectionType' => $fileSelectionType, 'foldername' => 'backup', 'filename' => $file['filename']), 'key' => $responseArray['id'], 'url' => base_url() . 'backup/fileDelete');

								}
							} else {
								$newResponseArray[$key]['initialPreviewConfigData'] = array();
								$newResponseArray[$key]['initialPreviewData'] = array();
							}
						}
					}
				} else {
					$newResponseArray[$key] = $response;
				}
			}
		}

		$data['ajax'] = json_encode($newResponseArray);
		$this->load->view('ajax_view', $data);
	}

	public function delete() {
		$id = $this->input->post('id', True);
		$codeDatabasename = $this->modelbasic->getValues('backup', 'databasename,codename', array('id' => $id), 'row_array');
		if (!empty($codeDatabasename)) {
			if (file_exists('./uploads/backup/' . $codeDatabasename['databasename'])) {
				unlink('./uploads/backup/' . $codeDatabasename['databasename']);
			}
			if (file_exists('./uploads/backup/code/' . $codeDatabasename['codename'])) {
				unlink('./uploads/backup/code/' . $codeDatabasename['codename']);
			}
		}
		$this->db->where('id', $id);
		$res = $this->db->delete("backup");
		if ($res == 1) {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('success', 'Deleted successfully');
				redirect('backup');
			}
			$data = array('status' => 'success', 'message' => 'Deleted Successfully.');
		} else {
			if (!$this->input->is_ajax_request()) {
				$this->session->set_flashdata('error', 'Sorry Something went wrong');
				redirect('backup');
			}

			$data = array('status' => 'fail', 'message' => 'Sorry Something went wrong, Please try again');
		}
		$data['ajax'] = json_encode($data);
		$this->load->view('ajax_view', $data);
	}

	public function fileDelete() {
		$id = intval($this->input->post('key', TRUE));
		$fileSelectionType = intval($this->input->post('fileSelectionType', TRUE));
		$filename = $this->input->post('filename', TRUE);
		$foldername = $this->input->post('foldername', TRUE);
		$attribute = $this->input->post('attribute', TRUE);
		if ($id > 0 && $fileSelectionType == 2) {
			$res = $this->modelbasic->_delete('files', array('relation_id' => $id, 'filename' => $filename, 'attributeName' => $attribute, 'moduleCode' => $foldername));
			if ($res && file_exists('./uploads/' . $foldername . '/' . $filename)) {
				unlink('./uploads/' . $foldername . '/' . $filename);
			}
		} else {
			$res = $this->modelbasic->_update($foldername, array('id' => $id), array($attribute => ''));
			if ($res && file_exists('./uploads/' . $foldername . '/' . $filename)) {
				unlink('./uploads/' . $foldername . '/' . $filename);
			}
		}
		echo 1;
	}
	public function change_status() {
		$id = $this->input->post('id');
		$status = $this->input->post('status');
		$updateData = array('status' => $status);
		$res = $this->modelbasic->_update_custom('backup', 'id', $id, $updateData);
		if ($res > 0) {
			$responseArray = array('status' => 'success', 'message' => 'Backup updated successfully');
		} else {
			$responseArray = array('status' => 'fail', 'message' => 'Sorry something went wrong, please try again');
		}
		$data['ajax'] = json_encode($responseArray);
		$this->load->view('ajax_view', $data);
	}

	function multiselect_action() {
		if (!empty($_POST)) {
			$check = $this->input->post('checkall', true);
			foreach ($check as $key => $value) {
				if ($this->input->post('listaction', TRUE) == '1') {
					$updateData = array('status' => '1');
					$res = $this->modelbasic->_update_custom('backup', 'id', $key, $updateData);
				} elseif ($this->input->post('listaction', TRUE) == '2') {
					$updateData = array('status' => '0');
					$res = $this->modelbasic->_update_custom('backup', 'id', $key, $updateData);
				} elseif ($this->input->post('listaction', TRUE) == '3') {
					$res = $this->modelbasic->_delete('backup', array('id' => $key));
				}
			}

			if ($res > 0) {
				if ($this->input->post('listaction', TRUE) == '3') {
					$msg = 'Backups deleted successfully';
				} else {
					$msg = 'Backups status updated successfully';
				}

				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', $msg);
					redirect('crud');
				}
				$responseArray = array('status' => 'success', 'message' => $msg);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('crud');
				}
				$responseArray = array('status' => 'fail', 'message' => 'Sorry something went wrong, please try again');
			}
			$data['ajax'] = json_encode($responseArray);
			$this->load->view('ajax_view', $data);
		}
	}

	function all_multiselect_action($module_id) {
		$crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array(
			'publish_status' => 1,
			'module_id' => $module_id,
		), 'row_array');
		if (!empty($_POST)) {
			$check = array();
			if (isset($_POST['checkall'])) {
				$check = $this->input->post('checkall', true);
			}
			foreach ($check as $key => $value) {
				if ($this->input->post('listaction', TRUE) == '1') {
					$updateData = array('status' => '1');
					$res = $this->modelbasic->_update_custom('user', 'user_id', $key, $updateData);
				} elseif ($this->input->post('listaction', TRUE) == '2') {
					$updateData = array('status' => '0');
					$res = $this->modelbasic->_update_custom('user', 'user_id', $key, $updateData);
				}
			}
			if (isset($res) && $res > 0) {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'User\'s status updated successfully');
					redirect('user');
				}
				$responseArray = array('status' => 'success', 'message' => 'User\'s status updated successfully');
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
					redirect('user');
				}
				$responseArray = array('status' => 'fail', 'message' => 'Sorry something went wrong, please try again');
			}
			$data['ajax'] = json_encode($responseArray);
			$this->load->view('ajax_view', $data);
		}
	}

}
