<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends CI_Controller {
	public function __construct() {
    parent::__construct();
		if (!is_logged_in()) {
			redirect('auth');
		}
		$this->load->library('form_validation');
	}
	public function index() {
		$data['totalDonation']=$this->modelbasic->getValue('payments','SUM(Amount)',array('status'=>1));
		if($data['totalDonation']==''){
			$data['totalDonation']=0;
		}
		$data['monthlyDonation']=$this->modelbasic->getValue('donation','SUM(Amount)',array('status'=>1,'PaymentType'=>'Monthly'));
		if($data['monthlyDonation']==''){
			$data['monthlyDonation']=0;
		}
		$data['onetimeDonation']=$this->modelbasic->getValue('donation','SUM(Amount)',array('status'=>1,'PaymentType'=>'One Time'));
		if($data['onetimeDonation']==''){
			$data['onetimeDonation']=0;
		}
		$data['monthlySubscriber']=$this->modelbasic->count_all_only('donation',array('status'=>1,'PaymentType'=>'Monthly'));
		$data['totalProjects']=$this->modelbasic->count_all_only('projects',array('status'=>1));
		$data['totalSuccessstories']=$this->modelbasic->count_all_only('successstory',array('status'=>1));
		$data['subview'] = 'dashboard/dashboard_view';
		$this->load->view('_main_layout', $data);
	}
	public function saveSettings() {
		if (!empty($_POST)) {
			foreach ($_POST as $key => $value) {
				if ($key == 'app_logo') {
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
							$config['file_name'] = $_FILES['app_logo']['name'][$i];
							//Load upload library
							$this->load->library('upload', $config);
							// File upload
							if ($this->upload->do_upload('file')) {
								// Get data about the file
								$uploadData = $this->upload->data();
								$filename = $uploadData['file_name'];
								$value = $filename;
							}
						}
					}
				}
				//print_r($key);die;
				$variable = $this->modelbasic->getValues('settings', 'SettingsId', array(
					'Variable' => $key), 'row_array');
				if ($variable['SettingsId'] == '') {
					$this->modelbasic->_insert('settings', array('Variable' => $key, 'Value' => $value));
				} else {
					$data = array('Variable' => $key, 'Value' => $value);
					$updated = $this->modelbasic->_update_custom('settings', 'SettingsId', $variable['SettingsId'], $data);
				}
			}
		}
	}
}
