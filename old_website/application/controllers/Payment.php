<?php

defined('BASEPATH') OR exit('No direct script access allowed');
class Payment extends CI_Controller
{
	function __construct()
	 {
	   parent::__construct();
	   $this->load->model('modelbasic');
	   $this->load->library('email');
	   $config = Array(
	    'mailtype' => 'html',
	    'priority' => '3',
	    'charset'  => 'iso-8859-1',
	    'validate'  => TRUE ,
	    'newline'   => "\r\n",
	    'wordwrap' => TRUE
	    );
	   $config['protocol']='smtp';
	    $config['smtp_host']='ssl://smtp.googlemail.com';
	    $config['smtp_port']='465';
	    $config['smtp_user']='y4dteam@gmail.com';
	    $config['smtp_pass']='nation1st';
	    $config['mailtype']='html';
	   $this->email->initialize($config);
	}

	public function success()
	{
		//print_r($_REQUEST);die;
		$paymentid='';
		$volunteerid='';
		if($this->session->userdata('tempdataformemdonation'))
		{

			$paymentid=$this->modelbasic->_insert('memdonation',$this->session->userdata('tempdataformemdonation'));

		}

	    if($this->session->userdata('volunterformdata'))
		{

			$volunteerid=$this->modelbasic->_insert('memdonation',$this->session->userdata('volunterformdata'));

		}

		if(isset($_REQUEST['email']))
		{

			$payment_id=$_REQUEST['mihpayid'];
			$fullname=$_REQUEST['firstname'];
			$email=$_REQUEST ['email'];
			$phone=$_REQUEST ['phone'];
			$amount=$_REQUEST ['amount'];
			$status=$_REQUEST ['status'];
			$transactionid=$_REQUEST ['txnid'];
			$donationdate=$_REQUEST ['addedon'];
			$bank_ref_num=$_REQUEST ['bank_ref_num'];
			$bankcode=$_REQUEST ['bankcode'];
			$payment_type="Give One Time";
			$insertData=array('payment_id'=>$payment_id,'fullname'=>$fullname,'email'=>$email,'phone'=>$phone,'amount'=>$amount,'status'=>$status,'transactionid'=>$transactionid,'donationdate'=>$donationdate,'bank_ref_num'=>$bank_ref_num,'bankcode'=>$bankcode,'payment_type'=>$payment_type);
			//$insertData=array('payment_id'=>11,'fullname'=>'Priyanka','email'=>'pgaikwad094@gmail.co ','phone'=>'7767954524','amount'=>1000,'status'=>1,'transactionid'=>11,'donationdate'=>22,'bank_ref_num'=>33,'bankcode'=>444);

			if($paymentid !='')
			{
				$insertData['memdonation_id'] = $paymentid;
			}

		    if($volunteerid!="")
			{
				$volunteerData = $this->db->select('volunteer_id')->from('memdonation')->where('id',$volunteerid)->get()->row_array();

				$insertData['volunteermember_id'] = $volunteerid;

				$insertData['volunteer_id'] = $volunteerData['volunteer_id'];
			}

			$res=$this->modelbasic->_insert('payment_details',$insertData);



			$data=array('amount'=>$amount);
			//$data=array('amount'=>'1000');

			if($paymentid!="")
			{
				//$updatedata=$this->modelbasic->_update('memdonation',$paymentid,$data);
				$this->db->where('id', $paymentid);
				$updatedata = $this->db->update('memdonation', $data);
				$memberdata=$this->db->select('fullname,email,donation_details')->from('memdonation')->where('id',$paymentid)->get()->row_array();
				$causename=$this->db->select('cause_name')->from('causes')->where('id',$memberdata['donation_details'])->get()->row_array();
				if($memberdata['donation_details'] == '0')
				{
					$localhost = array(
					 '127.0.0.1',
					 '::1'
					 );

					$finish['fromName']='Y4D Team';
					$finish['to']=$memberdata['email'];
					$finish['subject']="Donation";
					$finish['template'] = '<html><head><div class="title-buttons"><strong>Dear '.$memberdata['fullname'].', </strong></div><div class="dashboard"><div class="welcome-msg"><p>Thank you very much for  donation. I hope you will stay connected with us. You can also follow us on Facebook & Twitter on below link. <a href="https://www.facebook.com/Y4DTeam" >Facebook </a> & <a href="https://twitter.com/y4dteam" >Twitter </a>.If you have any queries please send on the given Email id<link></p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: y4dteam@gmail.com</div></div></div></head></html>';
					$this->email->to($finish['to']);
					$this->email->from('y4dteam@gmail.com',$finish['fromName']);
					$this->email->subject($finish['subject']);
					$this->email->message($finish['template']);
					$this->email->send();
				}
				else
				{

					$localhost = array(
					         '127.0.0.1',
					         '::1'
					         );

					$this->load->library('email');
					$config = Array(
					 'mailtype' => 'html',

					 'priority' => '3',

					 'charset'  => 'iso-8859-1',

					 'validate'  => TRUE ,

					 'newline'   => "\r\n",

					 'wordwrap' => TRUE

					 );

					$config['protocol']='smtp';
					 $config['smtp_host']='ssl://smtp.googlemail.com';
					 $config['smtp_port']='465';
					 $config['smtp_user']='y4dteam@gmail.com';
					 $config['smtp_pass']='nation1st';
					 $config['mailtype']='html';

					$this->email->initialize($config);
					   $finish['fromName']='Y4D Team';

					   $finish['to']=$memberdata['email'];

					   $finish['subject']="Donation";

					  	$finish['template'] = '<html><head><div class="title-buttons"><strong>Dear '.$memberdata['fullname'].', </strong></div><div class="dashboard"><div class="welcome-msg"><p>Thank you very much for your recent donation on '.$causename['cause_name'].'. I hope you will stay connected with us. You can also follow us on Facebook & Twitter on below link. <a href="https://www.facebook.com/Y4DTeam" >Facebook </a> & <a href="https://twitter.com/y4dteam" >Twitter </a>.If you have any queries please send on the given Email id<link></p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: y4dteam@gmail.com</div></div></div></head></html>';

					   $this->email->to($finish['to']);

					   $this->email->from('y4dteam@gmail.com',$finish['fromName']);

					   $this->email->subject($finish['subject']);

					   $this->email->message($finish['template']);

					   $this->email->send();
				}
			}

			if($volunteerid!="")
			{
				//echo $volunteerid;die;
				$this->db->where('id', $volunteerid);
				$updateMemdata = $this->db->update('memdonation', $data);
				$memberdata=$this->db->select('fullname,email,volunteer_id')->from('memdonation')->where('id',$volunteerid)->get()->row_array();
				$this->db->where('id', $memberdata['volunteer_id']);
				$updateVolunteerdata = $this->db->update('volunteer', $data);
				if($memberdata['volunteer_id']!=0)
				{
					$tshirtsize=$this->db->select('tshirtsize')->from('volunteer')->where('id',$memberdata['volunteer_id'])->get()->row_array();

				}
				else
				{
					$tshirtsize['tshirtsize'] = '';
				}

				$localhost = array(
				     '127.0.0.1',
				     '::1'
				     );
				$this->load->library('email');
				$config = Array(
				'mailtype' => 'html',
				'priority' => '3',
				'charset'  => 'iso-8859-1',
				'validate'  => TRUE ,
				'newline'   => "\r\n",
				'wordwrap' => TRUE
				);
				$config['protocol']='smtp';
				$config['smtp_host']='ssl://smtp.googlemail.com';
				$config['smtp_port']='465';
				$config['smtp_user']='y4dteam@gmail.com';
				$config['smtp_pass']='nation1st';
				$config['mailtype']='html';
				$this->email->initialize($config);
				$finish['fromName']='Y4D Team';
				$finish['to']=$memberdata['email'];
				$finish['subject']="Donation";
				  $finish['template'] = '<html><head><div class="title-buttons"><strong>Dear '.$memberdata['fullname'].', </strong></div><div class="dashboard"><div class="welcome-msg"><p>Thank you very much for  donation. I hope you will stay connected with us. You can also follow us on Facebook & Twitter on below link. <a href="https://www.facebook.com/Y4DTeam" >Facebook </a> & <a href="https://twitter.com/y4dteam" >Twitter </a>.If you have any queries please send on the given Email id<link></p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: y4dteam@gmail.com</div></div></div></head></html>';
				$this->email->to($finish['to']);
				$this->email->from('y4dteam@gmail.com',$finish['fromName']);
				$this->email->subject($finish['subject']);
				$this->email->message($finish['template']);
				$this->email->send();


				$this->email->initialize($config);								  
				$finish['fromName']='Y4d';
				$finish['to']='y4dteam@gmail.com';								
				$finish['subject']="Donation";
				  $finish['template'] = '<html><head><div class="title-buttons"><strong>Dear sir, </strong></div><div class="dashboard"><div class="welcome-msg"><p> '.$memberdata['fullname'].' requested for '.$tshirtsize['tshirtsize'].' T-shirt.</p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: info@y4d.ngo</div></div></div></head></html>';
				$this->email->to($finish['to']);
				$this->email->from('y4dteam@gmail.com',$finish['fromName']);
				$this->email->subject($finish['subject']);
				$this->email->message($finish['template']);
				$this->email->send();
			}

			$this->session->unset_userdata('tempdataformemdonation');
			$this->session->unset_userdata('volunterformdata');
			$this->session->unset_userdata('tempdataforuser');
			$this->session->set_flashdata('success','Your payment was successful.');
			redirect('home');
		}

	}

	public function cancel()

	{

		$this->session->set_flashdata('cancel','Sorry, your payment Cancel.');

		$this->session->unset_userdata('tempdataformemdonation');

		$this->session->unset_userdata('tempdataforuser');

		redirect('home');


	}

	public function failure()

	{

		$this->session->set_flashdata('failure','Sorry, your payment failed.Try again');

		redirect('home');

	$this->session->unset_userdata('tempdataformemdonation');

	$this->session->unset_userdata('tempdataforuser');



	}







}

