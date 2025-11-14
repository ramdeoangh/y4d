<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends CI_Controller{
	function __construct(){
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('modelbasic');
		$this->load->library('email');	   
	}
	public function index()	{
		$this->form_validation->set_rules('name', 'name', 'required');
		$this->form_validation->set_rules('email', 'email','required');
		$this->form_validation->set_rules('phone', 'phone', 'required|integer');
		$this->form_validation->set_rules('subject', 'subject', 'required');
		$this->form_validation->set_rules('message', 'message', 'required');
		if($this->form_validation->run())		{
			$name=$this->input->post('name',TRUE);
			$email=$this->input->post('email',TRUE);
			$phone=$this->input->post('phone',TRUE);
			$subject=$this->input->post('subject',TRUE);
			$message=$this->input->post('message',TRUE);
			$localhost = array('127.0.0.1','::1');
			$config = Array(
		 		'mailtype' => 'html',
	 			'priority' => '3',
		 		'charset'  => 'iso-8859-1',
		 		'validate'  => TRUE ,
		 		'newline'   => "\r\n",
		 		'wordwrap' => TRUE
			);
			if(in_array($_SERVER['REMOTE_ADDR'], $localhost)){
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
			$insertData=array('Name'=>$name,'Email'=>$email,'ContactNumber'=>$phone,'Subject'=>$subject,'Message'=>$message);
			$res=$this->modelbasic->_insert('contactus', $insertData);
			if($res>0){
				/*$data=array('status'=>'success','message'=>'Thank you for contacting us.');
				$data['ajax']=json_encode($data);*/
				$this->session->set_flashdata('success','Thank you for contacting us.');
				redirect('contact_us');
                /*$this->load->view('ajax_view',$data);*/
			}else{
				/*$data=array('status'=>'error','message'=>'Something went wrong.');*/
				/*$data['ajax']=json_encode($data);*/
				$this->session->set_flashdata('error','Something went wrong.. Try again.');
               /* $this->load->view('ajax_view',$data);*/
               redirect('contact_us');
			}
		}else{
			if($this->input->is_ajax_request()){
				$data['ajax']=$this->form_validation->get_json();
				$this->load->view('ajax_view',$data);
			}else{
				$data['contactussubjects']=$this->modelbasic->getValues('contactussubjects','ContactUsSubjectsId,Subject',array('status'=>1),'result_array','','',array('ContactUsSubjectsId','DESC'));
				$this->load->view('contact_us_view',$data);
			}
		}
	}
public function book_for_all(){
	$this->form_validation->set_rules('amount', 'Amount', 'required');
	$this->form_validation->set_rules('full_name', 'Full Name','required');
	$this->form_validation->set_rules('email', 'Email','required');
	$this->form_validation->set_rules('mobile', 'Mobile', 'required|integer');
	$this->form_validation->set_rules('pan_card', 'PAN Card', 'required');
	$this->form_validation->set_rules('local_address', 'Local Address', 'required');
	if($this->form_validation->run()){
		$amount=$this->input->post('amount',TRUE);
		$payment_type=$this->input->post('payment_type',TRUE);
		$full_name=$this->input->post('full_name',TRUE);
		$email=$this->input->post('email',TRUE);
		$mobile=$this->input->post('mobile',TRUE);
		$pan_card=$this->input->post('pan_card',TRUE);
		$local_address=$this->input->post('local_address',TRUE);
		$config = Array(
    		'protocol' => 'smtp',
    		'smtp_host' => 'unichronic.com',
    		'smtp_port' => '465',
    		'smtp_user' => 'contact@unichronic.com', // change it to yours
    		'smtp_pass' => 'M1cr0s0ft', // change it to yours        		
    		'smtp_crypto' => 'ssl',
    		'mailtype' => 'html',
    		'charset'  => 'utf-8',
    		'validate'  => TRUE,
    		'newline'   => "\r\n",
    		'wordwrap' => TRUE
    	);
		$this->email->initialize($config);
		$subject="Book for all - ".$payment_type.' from '.$full_name;
		$template = '<html><head><div class="title-buttons"></div><div class="dashboard"><div class="welcome-msg"><p>User submitted form from Y4D Website to get certificate for his donation.</p><p>Following are the user details :-</p><p>Name : '.$full_name.'</p><p>Mobile Number : '.$mobile.'</p><p> Email : '.$email.'</p><p>PAN Card : '.$pan_card.'</p><p>Amount : ₹ '.$amount.'</p><p>Address : '.$local_address.'</p><p>Payment Via : '.$payment_type.'</p></div></div></div></head></html>';
		$this->email->to('giving@mettasocial.com');
		$this->email->from('contact@unichronic.com','Y4D Website');
		$this->email->reply_to($email,$full_name);
		$this->email->subject($subject);
		$this->email->message($template);
		$this->email->send();
		$insertData=array('FullName'=>$full_name,'Address'=>$local_address,'PanCard'=>$pan_card,'Email'=>$email,'MobileNumber'=>$mobile,'Amount'=>$amount,'PaymentType'=>$subject);
		$res=$this->modelbasic->_insert('donation', $insertData);
		if($res>0){
			$this->session->set_flashdata('success','Thank you for contacting us, we will verify the payment you have made & after verification will share certifcate with you.');
			redirect('project_details/1');
		}else{
			$this->session->set_flashdata('error','Something went wrong. Try again.');
           redirect('project_details/1');
		}
	}else{
		if($this->input->is_ajax_request()){
			$data['ajax']=$this->form_validation->get_json();
			$this->load->view('ajax_view',$data);
		}else{
			$this->load->view('book_for_all_view');
		}
	}
}
}