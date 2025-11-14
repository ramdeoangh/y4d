<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if(is_logged_in() && $this->uri->segment('2') != 'updatepassword' && $this->uri->segment('2') != 'logout')
		{
			$this->session->set_flashdata('error', 'You do not have permission to access this url');
			redirect('dashboard');
		}
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['subview'] = 'dashboard/dashboard_view';
		$this->load->view('_main_layout', $data);
	}
}
