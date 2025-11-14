<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
	public function __construct() {
		parent::__construct();
		if (is_logged_in() && $this->uri->segment('2') != 'updatepassword' && $this->uri->segment('2') != 'logout') {
			if (!is_logged_in()) {
				$this->session->set_flashdata('error', 'You do not have permission to access this url');
			}
			redirect('dashboard');
		}
		$this->load->library('form_validation');
	}
	public function index() {
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		//$this->form_validation->set_rules('LoginId', 'Login ID', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
		if ($this->form_validation->run()) {
			$email = $this->input->post("email", TRUE);
			//$LoginId = $this->input->post("LoginId", TRUE);
			$password = $this->input->post("password", TRUE);
			$userData = $this->modelbasic->getValues('admin', 'id, email,name,Role', array('email' => $email, 'password' => md5($password), 'status' => 1), 'row_array');
			//$userData = $this->modelbasic->getValues('admin', 'id, email,name,Role', array('username' => $LoginId, 'password' => md5($password), 'status' => 1), 'row_array');
			if (!empty($userData)) {
				$this->session->set_userdata($userData);
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'You are successfully logged in');
					redirect('dashboard');
				}
				$data = array('status' => 'success', 'message' => 'You are successfully logged in');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			} else {
				/*try {
					$userData = $this->modelbasic->getValues('user', '*', array('LoginId' => $LoginId, 'Password' => md5($password), 'status' => 1), 'row_array');
					if (!empty($userData)) {
						$this->session->set_userdata($userData);
						if (!$this->input->is_ajax_request()) {
							$this->session->set_flashdata('success', 'You are successfully logged in');
							redirect('dashboard');
						}
						$data = array('status' => 'success', 'message' => 'You are successfully logged in');
						$data['ajax'] = json_encode($data);
						$this->load->view('ajax_view', $data);
						return;
					}
				} catch (Exception $e) {
				}*/
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Invalid email or password');
					redirect('auth');
				}
				$data = array('status' => 'error', 'message' => 'Invalid email or password');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			}
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			} else {
				$data['subview'] = 'auth/login_view';
				$this->load->view('_main_layout', $data);
			}
		}
	}
	public function logout() {
		$this->session->sess_destroy();
		redirect(base_url() . 'auth');
	}
	public function forgotpassword() {
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		if ($this->form_validation->run()) {
			$email = $this->input->post("email", TRUE);
			$user_id = $this->modelbasic->getValue('admin', 'id', array('email' => $email));
			if ($user_id != '' && $user_id > 0) {
				$randomString = randomPassword(29, 1, "lower_case,upper_case,numbers,special_symbols")[0];
				$this->modelbasic->_update_custom('admin', 'id', $user_id, array('verification_string' => $randomString));
				$name = $this->modelbasic->getValue('admin', "name", array('id' => $user_id));
				/*$newTemplate=$this->modelbasic->getTemplate(2,array('ACCOUNT_HOLDER_NAME'=>$this->modelbasic->getValue('admin',"name",array('user_id'=>$user_id)),'RESET_PASSWORD_URL'=>base_url().'auth/resetpassword/'.$randomString,'SITE_URL'=>base_url()));*/
				$message = '<p>Dear <b>' . $name . '</b></p>';
				$message .= '<p>A password reset request has been created for your account. To initiate the password reset process, please click on the following link:</p>';
				$message .= '<p><a href="' . base_url() . 'auth/resetpassword/' . $randomString . '">Reset Link</a></p>';
				$data = array('to' => $email, 'subject' => "Reset Password", 'template' => $message);
				$this->modelbasic->sendMail($data);
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Please check your inbox for an email we just sent you with instructions for how to reset your password and log into your account');
					redirect('auth');
				}
				$data = array('status' => 'success', 'message' => 'Please check your inbox for an email we just sent you with instructions for how to reset your password and log into your account');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Email you have entered is not associated with any account');
					redirect('auth/forgotpassword');
				}
				$data = array('status' => 'fail', 'message' => 'Email you have entered is not associated with any account');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			}
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			} else {
				$data['subview'] = 'auth/forgotpassword_view';
				$this->load->view('_main_layout', $data);
			}
		}
	}
	public function resetpassword($randomString = '') {
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('password', 'New password', 'required|min_length[9]');
		$this->form_validation->set_rules('conf_password', 'Confirm password', 'required|min_length[9]|matches[password]');
		if ($this->form_validation->run()) {
			$password = $this->input->post("password", TRUE);
			/*$encryption_key=$this->config->item('encryption_key');*/
			$user_id = $this->modelbasic->getValue('admin', 'id', array('verification_string' => $randomString));
			if ($user_id != '' && $user_id > 0) {
				$this->modelbasic->_update_custom('admin', 'id', $user_id, array('password' => md5($password), 'verification_string' => ''));
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Password updated successfully');
					redirect('dashboard');
				}
				$data = array('status' => 'success', 'message' => 'Password updated successfully');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Invalid link or link is expired');
					redirect('auth/resetpassword');
				}
				$data = array('status' => 'fail', 'message' => 'Invalid link or link is expired');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			}
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			} else {
				$data['subview'] = 'auth/resetpassword_view';
				$this->load->view('_main_layout', $data);
			}
		}
	}
	public function isUniquePassword($email, $userId) {
		$cur_password = $this->input->post('cur_password', TRUE);
		$password = $this->input->post('password', TRUE);
		if ($cur_password != $password) {
			return TRUE;
		} else {
			$this->form_validation->set_message('isUniquePassword', 'New password must be different from old one.');
			return FALSE;
		}
	}
	public function updatepassword() {
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('cur_password', 'Current password', 'required|min_length[9]');
		$this->form_validation->set_rules('password', 'New password', 'required|min_length[9]|callback_isUniquePassword');
		$this->form_validation->set_rules('conf_password', 'Confirm password', 'required|min_length[9]|matches[password]');
		if ($this->form_validation->run()) {
			$cur_password = $this->input->post("cur_password", TRUE);
			$password = $this->input->post("password", TRUE);
			$encryption_key = $this->config->item('encryption_key');
			$SESSIONUSERID = $this->session->userdata('user_id');
			$user_id = $this->modelbasic->getValue('user', 'user_id', array('password' => md5($encryption_key . $cur_password), 'user_id' => $SESSIONUSERID));
			if ($user_id != '' && $user_id > 0 && $user_id == $SESSIONUSERID) {
				$this->modelbasic->_update_custom('user', 'user_id', $SESSIONUSERID, array('password' => md5($encryption_key . $password), 'pwdexpiration' => strtotime('+15 days', time())));
				$logData = array('eventname' => 'Password updated', 'action' => 'updated', 'description' => 'The user with id ' . $user_id . ' has updated his password', 'crud' => 'u', 'userid' => $user_id, 'timecreated' => time(), 'origin' => 'web', 'ip' => $this->input->ip_address());
				$this->modelbasic->_insert('log', $logData);
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('success', 'Password updated successfully');
					redirect('dashboard');
				}
				$data = array('status' => 'success', 'message' => 'Password updated successfully');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			} else {
				if (!$this->input->is_ajax_request()) {
					$this->session->set_flashdata('error', 'Something went wrong, please try again');
					redirect('auth/updatepassword');
				}
				$data = array('status' => 'fail', 'message' => 'Something went wrong, please try again');
				$data['ajax'] = json_encode($data);
				$this->load->view('ajax_view', $data);
			}
		} else {
			if ($this->input->is_ajax_request()) {
				$data['ajax'] = $this->form_validation->get_json();
				$this->load->view('ajax_view', $data);
			} else {
				$data['subview'] = 'auth/updatepassword_view';
				$this->load->view('_main_layout', $data);
			}
		}
	}
}