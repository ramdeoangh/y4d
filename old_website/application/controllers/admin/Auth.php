<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		
		$this->load->library('form_validation');
	}
	public function index()
	{
		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');
		if($this->form_validation->run())
		{
			$email=$this->input->post("email", TRUE);
			$password=$this->input->post("password", TRUE);
			$userData=$this->modelbasic->getValues('users','id, CONCAT(firstname," ",lastname) as username,firstname',array('email'=>$email,'password'=>md5($password),'status'=>1),'row_array');

			if(!empty($userData))
			{
				$user_id=$userData['id'];
				$username=$userData['username'];
				$this->session->set_userdata('user_id',$user_id);
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('success', 'You are successfully logged in');
					redirect('admin/users');
				}
				$data=array('status'=>'success','message'=>'You are successfully logged in');
				$data['ajax']=json_encode($data);
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{
				if(!$this->input->is_ajax_request())
				{
					$this->session->set_flashdata('error', 'Invalid email or password');
					redirect('admin/auth');
				}
				$data=array('status'=>'error','message'=>'Invalid email or password');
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
				$data['subview'] = 'admin/auth/login_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}
	}

	
	public function logout()
	{
	      $this->session->sess_destroy();
	      redirect(base_url().'admin/auth');
	}


	
}
