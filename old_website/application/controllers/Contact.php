<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends CI_Controller 

{

	function __construct()
	 {
	   parent::__construct();
	   $this->load->library('form_validation');
	   $this->load->model('modelbasic');
	   $this->load->library('email');
	}

	public function index()
	{
		$this->form_validation->set_rules('name', 'name', 'required');
		$this->form_validation->set_rules('email', 'email','required');
		$this->form_validation->set_rules('phone', 'phone', 'required|integer');
		$this->form_validation->set_rules('message', 'message', 'required');
		if($this->form_validation->run())
		{
			$name=$this->input->post('name',TRUE);
			$email=$this->input->post('email',TRUE);
			$phone=$this->input->post('phone',TRUE);
			$message=$this->input->post('message',TRUE);
			$localhost = array(
			         '127.0.0.1',
			         '::1'
			         );
			$config = Array(
			 'mailtype' => 'html',
			 'priority' => '3',
			 'charset'  => 'iso-8859-1',
			 'validate'  => TRUE ,
			 'newline'   => "\r\n",
			 'wordwrap' => TRUE
			 );
			if(in_array($_SERVER['REMOTE_ADDR'], $localhost))
			{
			 $config['protocol']='smtp';
			 $config['smtp_host']='ssl://smtp.googlemail.com';
			 $config['smtp_port']='465';
			 $config['smtp_user']='test.unichronic@gmail.com';
			 $config['smtp_pass']='Uspl@12345';
			 $config['mailtype']='html';
			}

			$this->email->initialize($config);
			   $finish['fromName']='Contact';
			   $finish['to']='info@y4d.ngo';
			   $finish['subject']="Contact";
			   $finish['template'] = '<html><head><div class="title-buttons"></div><div class="dashboard"><div class="welcome-msg"><p>Name:'.$name.'</p><p>Mobile Number:'.$phone.'</p><p> Email : '.$email.'</p><p>Message:'.$message.'</p></div></div></div></head></html>';
			   $this->email->to($finish['to']);
			   $this->email->from($email,$name);
			   $this->email->subject($finish['subject']);
			   $this->email->message($finish['template']);
			   $this->email->send();

			$insertData=array('name'=>$name,'email'=>$email,'phone'=>$phone,'message'=>$message);
			$res=$this->modelbasic->_insert('contact', $insertData);
			if($res>0)
			{
				$data=array('status'=>'success','message'=>'Thank you for contacting us.');
				echo json_encode($data);
			}
			else
			{
				$data=array('status'=>'fail','message'=>'Something went wrong.');
				echo json_encode($data);
			}
		}
		else
		{
			if($this->input->is_ajax_request())
			{

						echo $this->form_validation->get_json();die;

			}
			else
			{
						$this->load->view('contact_us_view');
			}
		}
	}
		public function volunteer()
		{
			$this->form_validation->set_rules('name', 'name', 'required');
			$this->form_validation->set_rules('email', 'email','required');
			$this->form_validation->set_rules('phone', 'phone', 'required|integer');
			$this->form_validation->set_rules('message', 'message', 'required');
			if($this->form_validation->run())
			{
				$name=$this->input->post('name',TRUE);
				$email=$this->input->post('email',TRUE);
				$phone=$this->input->post('phone',TRUE);
				$message=$this->input->post('message',TRUE);
				$address=$this->input->post('address',TRUE);
				
				$isSelectTshirt = $this->input->post('isSelectTshirt');

				$insertData=array('name'=>$name,'email'=>$email,'phone'=>$phone,'message'=>$message,'address'=>$address);

				$sessionData=array('fullname'=>$name,'email'=>$email,'mobileno'=>$phone,'localaddress'=>$address,'donation_details'=>-10,'cat_details'=>'volunteer');


				if ( isset($_POST['checkshirt']) )
				 {
				     $insertData['tshirtsize'] = $this->input->post('tshirtsize');
				 }
				 else
				 {
				 	$insertData['tshirtsize'] = '';
				 }


				$res=$this->modelbasic->_insert('volunteer', $insertData);


				if ( isset($_POST['checkshirt']) )
				 {
				     $sessionData['volunteer_id'] = $res;
				 }
				 else
				 {
				 	$insertData['volunteer_id'] = '';
				 }

				$this->session->set_userdata('volunterformdata',$sessionData);	
					
				
				if($res>0)
				{
					if ( isset($_POST['checkshirt']) )
					{
						$data=array('status'=>'done','message'=>'Volunteer submitted successfully.','tshirtsize'=>1);
					}
					else
					{
						$data=array('status'=>'success','message'=>'Volunteer submitted successfully.');
					}
					
					echo json_encode($data);
				}
				else
				{
					$data=array('status'=>'fail','message'=>'Something went wrong.');
					echo json_encode($data);
				}
			}
			else
			{
				if($this->input->is_ajax_request())
				{

							echo $this->form_validation->get_json();die;

				}
				else
				{
							$this->load->view('contact_us_view');
				}
			}
		}
}

