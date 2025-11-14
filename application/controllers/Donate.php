<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once APPPATH.'third_party/razorpay-php/Razorpay.php';
use Razorpay\Api\Api as Api;
use Razorpay\Api\Errors\SignatureVerificationError;
class Donate extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->library('form_validation');        
    }
    public function index(){
        $this->load->view('donate_view');
    }
    public function recurringPayment(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('fullname', 'fullname', 'required');
        $this->form_validation->set_rules('localaddress', 'local address', 'required');
        $this->form_validation->set_rules('email', 'Email','required');
        $this->form_validation->set_rules('mobileno', 'Mobile No', 'required|integer|max_length[10]');
        $this->form_validation->set_rules('amount', 'Amount','required');        
        if($this->form_validation->run()){
            $fullname=$this->input->post('fullname',TRUE);
            $localaddress=$this->input->post('localaddress',TRUE);
            $pancard=$this->input->post('pancard',TRUE);
            $email=$this->input->post('email',TRUE);
            $mobileno=$this->input->post('mobileno',TRUE);
            $paymentType=$this->input->post('paymentType',TRUE);
            $paymentMethod=$this->input->post('paymentMethod',TRUE);
            $amount=$this->input->post('amount',TRUE);            
            $payment_type='';
            if($paymentType == 'Donate Monthly'){
                $payment_type='Monthly';
                $ChargeBetween=$this->input->post('ChargeBetween',TRUE);
                if($paymentMethod=='emandate'){
                    $ChargeFrom=$this->input->post('ChargeFrom',TRUE);
                }else{
                    $ChargeFrom=1;
                }                
            }else if($paymentType == 'Donate One Time'){
                $payment_type='One Time';
                $paymentMethod='';
                $ChargeBetween=' - ';
                $ChargeFrom=1;
            }
            $insertData=array('fullname'=>$fullname,'localaddress'=>$localaddress,'pancard'=>$pancard,'email'=>$email,'mobileno'=>$mobileno,"date"=>date('Y-m-d'),"payment_type"=>$payment_type,'ChargeBetween'=>$ChargeBetween,'ChargeFrom'=>$ChargeFrom);
            $this->session->set_userdata('tempdataformemdonation',$insertData); 
            if($paymentType == 'Donate Monthly'){
                try{
                    $razorpayKey = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
                    $razorpaySecret = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_secret'));
                    $currency = $this->modelbasic->getValue('settings','value',array('variable'=>'currency'));
                    $api = new Api($razorpayKey, $razorpaySecret);
                    $customerData = [
                        'name'          =>  $fullname,
                        'email'         => $email,
                        'contact'       => $mobileno,
                        'fail_existing' => 0
                    ];
                    $customer = $api->customer->create($customerData);
                    $razorpayCustomerId = $customer['id'];
                    $this->session->set_userdata('razorpay_customer_id',$razorpayCustomerId);
                    $method="";
                    if($paymentMethod !='card'){
                        $method=$paymentMethod;
                    }
                    $orderData = [
                        'amount'          => $amount * 100,
                        'currency'        => $currency,
                        'payment_capture' => 1
                    ];
                    if($method !==''){
                        $orderData['method']=$method;
                    }
                    if($method=='emandate'){
                        $orderData['amount']=0 * 100;
                        if($ChargeFrom==2){
                            $orderData['token']= array(
                                "first_payment_amount"=> 0
                            );
                        }else{
                            $orderData['token']= array(
                                "first_payment_amount"=> floatval($amount) * 100
                            );
                        }                        
                        $orderData['customer_id']=$razorpayCustomerId;
                    }
                    if($method=='upi'){
                        $orderData['token']= array(
                            "max_amount"=> 200000,
                            "expire_at"=> 2709971120,
                            "frequency"=> "monthly"
                        );
                        $orderData['customer_id']=$razorpayCustomerId;
                    }
                    $razorpayOrder = $api->order->create($orderData);
                    $razorpayOrderId = $razorpayOrder['id'];
                    $this->session->set_userdata('razorpay_order_id',$razorpayOrderId);
                    $themeColor = $this->modelbasic->getValue('settings','value',array('variable'=>'theme_color'));
                    $description = $this->modelbasic->getValue('settings','value',array('variable'=>'payment_description'));
                    $title = $this->modelbasic->getValue('settings','value',array('variable'=>'payment_title'));
                    $data = [
                        "key"                           => $razorpayKey,
                        "amount"                        => $orderData['amount'],
                        "name"                          => $title,
                        "description"                   => $description,
                        "recurring"                     => 1,
                        "prefill"                       => [
                            "name"                          => $fullname,
                            "email"                         => $email,
                            "contact"                       => $mobileno            
                        ],
                        "notes"                         => [
                            "merchant_order_id"             => "Y4D".time(),
                        ],
                        "theme"                         => [
                            "color"                         => $themeColor,
                            "hide_topbar"                   => "true",
                            "image_frame"                   => "false"
                        ],
                        "order_id"                      => $razorpayOrderId,
                        "customer_id"                   => $razorpayCustomerId
                    ];
                    $data['method']=$paymentMethod;
                    $data['amount']=$amount;
                    $data['paymentType']=$paymentType;
                    $data['status']='success';                    
                }catch(Exception $e){
                    $data['status']='fail';
                    $data['message']=$e->getMessage();
                }                    
            }else if($paymentType == 'Donate One Time'){
                $razorpayKey = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
                $currency = $this->modelbasic->getValue('settings','value',array('variable'=>'currency'));
                $description = $this->modelbasic->getValue('settings','value',array('variable'=>'payment_description'));
                $title = $this->modelbasic->getValue('settings','value',array('variable'=>'payment_title'));
                $return_url = base_url().'donate/callback';
                $data = array('amount'=>$amount * 100,'description'=>$description,'currency'=>$currency,'key'=>$razorpayKey,'title'=>$title,'return_url'=>$return_url,'username'=>$fullname,'useremail'=>$email,'usercontact'=>$mobileno,'status'=>'success');
            }            
            echo json_encode($data);            
        }else{
            if($this->input->is_ajax_request()){   
                echo $this->form_validation->get_json();
            }else{
                $this->load->view('donate_view');
            }
        }
    }
    public function verify($value=''){
        $razorpayKey = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
        $razorpaySecret = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_secret'));
        $currency = $this->modelbasic->getValue('settings','value',array('variable'=>'currency'));
        $method=$this->input->post('razorpay_method', TRUE);
        $paymentType=$this->input->post('razorpay_type', TRUE);
        $amount=$this->input->post('razorpay_amount', TRUE);
        $success = true;
        $error = "Payment Failed";
        $payment=array();
        if (isset($_POST['razorpay_payment_id']) && empty($_POST['razorpay_payment_id']) === false){
            $api = new Api($razorpayKey, $razorpaySecret);
            try{
                $attributes = array(
                    'razorpay_order_id' => $this->session->userdata('razorpay_order_id'),
                    'razorpay_payment_id' => $_POST['razorpay_payment_id'],
                    'razorpay_signature' => $_POST['razorpay_signature']
                );
                $api->utility->verifyPaymentSignature($attributes);
            }catch(SignatureVerificationError $e){
                $success = false;
                $error = 'Razorpay Error : ' . $e->getMessage();
            }
        }else{
            $success = false;
        }
        $formData=$this->session->userdata('tempdataformemdonation');
        $email=$formData['email'];
        $contact=$formData['mobileno'];
        $fullname=$formData['fullname'];
        $token_id='-';
        if ($success === true){
            $paymentId=$_POST['razorpay_payment_id'];
            $payment  = $api->payment->fetch($paymentId);
            if(!empty($payment)){
                $status=$payment['status'];
                if($payment['bank'] !=''){
                    $bank=$payment['bank'];
                }else{
                   $bank='';
               }                
                $donationdate=date('Y-m-d H:i:s',$payment['created_at']);
                $razorpay_response=serialize($payment);
                $razorpay_responseData=json_decode($payment);
            }else{
                $status='';
                $bank='';
                $donationdate='';
                $razorpay_response='';
            }
            $amount=number_format((float)$amount, 2, '.', '');            
            $formData['amount']=$amount;
            if($this->session->userdata('razorpay_customer_id') !=''){
            	$customer_id=$this->session->userdata('razorpay_customer_id');
            }else{
            	$customer_id=' - ';
            }
            $memdonation_id=$this->modelbasic->_insert('donation',array('FullName'=>$formData['fullname'],'Address'=>$formData['localaddress'],'PanCard'=>$formData['pancard'],'Email'=>$formData['email'],'MobileNumber'=>$formData['mobileno'],'Amount'=>$formData['amount'],'PaymentType'=>$formData['payment_type'],'created'=>date('Y-m-d H:i:s'),'modified'=>date('Y-m-d H:i:s'),'status'=>1,'ChargeBetween'=>$formData['ChargeBetween'],'customer_id'=>$customer_id));
            $insertData=array('PaymentId'=>$paymentId,'DonationId'=>$memdonation_id,'Amount'=>$amount,'PaymentStatus'=>$status,'created'=>$donationdate,'modified'=>date('Y-m-d H:i:s'),'BankCode'=>$bank,'RazorpayMethod'=>$method,'GatewayResponse'=>$razorpay_response); 
            if(($method == 'emandate' && $formData['ChargeFrom'] == 1) || $method == 'upi' || $method == 'card'){
                $res=$this->modelbasic->_insert('payments',$insertData);
            }            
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
            $config['smtp_port']=465;
            $config['smtp_user']='y4dteam@gmail.com';
            $config['smtp_pass']='nation1st';
            $config['mailtype']='html';
            $this->email->initialize($config);            
            $finish['fromName']='Y4D Team';
            $finish['to']=$email;
            $finish['subject']="Donation";
            $finish['template'] = '<html><head><div class="title-buttons"><strong>Dear '.$fullname.', </strong></div><div class="dashboard"><div class="welcome-msg"><p>Thank you very much for your recent donation on '.$cause.'. I hope you will stay connected with us. You can also follow us on Facebook & Twitter on below link. <a href="https://www.facebook.com/Y4DTeam" >Facebook </a> & <a href="https://twitter.com/y4dteam" >Twitter </a>.If you have any queries please send on the given Email id<link></p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: y4dteam@gmail.com</div></div></div></head></html>';
            $this->email->to($finish['to']);
            $this->email->from('y4dteam@gmail.com',$finish['fromName']);
            $this->email->subject($finish['subject']);
            $this->email->message($finish['template']);
            $this->email->send();
            $this->session->set_flashdata('success','Your Donation Was Successfully Completed!.');
        }else{
            $html = "<p>Your payment failed</p>
            <p>{$error}</p>";
            $this->session->set_flashdata('error','Sorry, your payment failed. Try again.');
        }
        $this->session->unset_userdata('tempdataformemdonation');
        $this->session->unset_userdata('volunterformdata');
        $this->session->unset_userdata('tempdataforuser');
        $this->session->unset_userdata('razorpay_customer_id');
        $this->session->unset_userdata('razorpay_order_id');
        redirect('home');
    }    
    public function callback() {
        if (!empty($this->input->post('razorpay_payment_id')) && !empty($this->input->post('merchant_order_id'))) {
            $razorpay_payment_id = $this->input->post('razorpay_payment_id');
            $merchant_order_id = $this->input->post('merchant_order_id');
            $currency_code = 'INR';
            $amount = $this->input->post('merchant_total');
            $success = false;
            $error = '';
            try {
                $ch = $this->autoCapturePayment($razorpay_payment_id, $amount);
                $result = curl_exec($ch);
                $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $payStatus=0;
                if ($result === false) {
                    $success = false;
                    $error = 'Curl error: '.curl_error($ch);
                } else {
                    $response_array = json_decode($result, true);
                    if ($http_status === 200 and isset($response_array['error']) === false) {
                        $payStatus=1;
                        $success = true;
                    } else {
                        $success = false;
                        if (!empty($response_array['error']['code'])) {
                            $error = $response_array['error']['code'].':'.$response_array['error']['description'];
                        } else {
                            $error = 'RAZORPAY_ERROR:Invalid Response <br/>'.$result;
                        }
                    }
                }
                curl_close($ch);
            } catch (Exception $e) {
                $success = false;
                $error = 'OPENCART_ERROR:Request to Razorpay Failed';
            }
            $paymentGatewayKey = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
            $paymentGatewaySecret = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_secret'));
            $chDetail = curl_init('https://'.$paymentGatewayKey.':'.$paymentGatewaySecret.'@api.razorpay.com/v1/payments/'.$razorpay_payment_id);
            curl_setopt($chDetail, CURLOPT_RETURNTRANSFER,1);
            $GatewayResponse = curl_exec($chDetail);
            curl_close($chDetail);
            $TxnDate=date('Y-m-d');
            $amount=$amount / 100;            
            $formData=$this->session->userdata('tempdataformemdonation');
            $email=$formData['email'];
            $contact=$formData['mobileno'];
            $fullname=$formData['fullname'];
            if ($success === true){
                $donationdate=date('Y-m-d H:i:s');
                $amount=number_format((float)$amount, 2, '.', '');            
                $formData['amount']=$amount;
                $memdonation_id=$this->modelbasic->_insert('donation',array('FullName'=>$formData['fullname'],'Address'=>$formData['localaddress'],'PanCard'=>$formData['pancard'],'Email'=>$formData['email'],'MobileNumber'=>$formData['mobileno'],'Amount'=>$formData['amount'],'PaymentType'=>$formData['payment_type'],'created'=>date('Y-m-d H:i:s'),'modified'=>date('Y-m-d H:i:s'),'status'=>1));
                $insertData=array('PaymentId'=>$razorpay_payment_id,'DonationId'=>$memdonation_id,'Amount'=>$amount,'PaymentStatus'=>'captured','created'=>$donationdate,'modified'=>date('Y-m-d H:i:s'),'BankCode'=>'','RazorpayMethod'=>'','GatewayResponse'=>$GatewayResponse); 
                $res=$this->modelbasic->_insert('payments',$insertData);
                /*$memdonation_id=$this->modelbasic->_insert('memdonation',$formData);
                $insertData=array('payment_id'=>$razorpay_payment_id,'memdonation_id'=>$memdonation_id,'fullname'=>$fullname,'email'=>$email,'phone'=>$contact,'amount'=>$amount,'status'=>'captured','transactionid'=>'','donationdate'=>$donationdate,'bank_ref_num'=>'','bankcode'=>'','payment_type'=>'One Time','razorpay_method'=>'','razorpay_response'=>$GatewayResponse); 
                $res=$this->modelbasic->_insert('payment_details',$insertData);*/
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
                $config['smtp_port']=465;
                $config['smtp_user']='y4dteam@gmail.com';
                $config['smtp_pass']='nation1st';
                $config['mailtype']='html';
                $this->email->initialize($config);            
                $finish['fromName']='Y4D Team';
                $finish['to']=$email;
                $finish['subject']="Donation";
                $finish['template'] = '<html><head><div class="title-buttons"><strong>Dear '.$fullname.', </strong></div><div class="dashboard"><div class="welcome-msg"><p>Thank you very much for your recent donation. I hope you will stay connected with us. You can also follow us on Facebook & Twitter on below link. <a href="https://www.facebook.com/Y4DTeam" >Facebook </a> & <a href="https://twitter.com/y4dteam" >Twitter </a>.If you have any queries please send on the given Email id<link></p></div><div class="recent-orders"><div class="title-buttons">Thanking You,</div><div class="title-buttons">Regards,</div><div class="title-buttons">Y4d Foundation</div><div class="title-buttons">Phone: (020) 65200502 </div><div class="title-buttons">Email: y4dteam@gmail.com</div></div></div></head></html>';
                $this->email->to($finish['to']);
                $this->email->from('y4dteam@gmail.com',$finish['fromName']);
                $this->email->subject($finish['subject']);
                $this->email->message($finish['template']);
                $this->email->send();
                $this->session->set_flashdata('success','Your Donation Was Successfully Completed!.');               
                $data=array('status'=>'success','message'=>'Your Donation Was Successfully Completed!');
            }else{
                $this->session->set_flashdata('error','Sorry, your payment failed. Try again.');                
                $data=array('status'=>'error','message'=>'Sorry, your payment failed. Try again.');
            }
            $this->session->unset_userdata('tempdataformemdonation');
            $this->session->unset_userdata('volunterformdata');
            $this->session->unset_userdata('tempdataforuser');
            $data['ajax']=json_encode($data);
            $this->load->view('ajax_view',$data);
            //redirect('home');
        } else {
            $this->session->set_flashdata('error','An error occured, please contact Y4d Foundation.');            
            $this->session->unset_userdata('tempdataformemdonation');
            $this->session->unset_userdata('volunterformdata');
            $this->session->unset_userdata('tempdataforuser');
            //redirect('home');
            $data['ajax']=json_encode($data);
            $this->load->view('ajax_view',$data);
        }
    }
    public function autoCapturePayment($payment_id, $amount, $IsNodal=0)  {
        $url = 'https://api.razorpay.com/v1/payments/'.$payment_id.'/capture';
        $key_id = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
        $key_secret = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_secret'));     
        $fields_string = "amount=$amount";
        //cURL Request
        $ch = curl_init();
        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $key_id.':'.$key_secret);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        /*curl_setopt($ch, CURLOPT_CAINFO, dirname(__FILE__).'/ca-bundle.crt');*/
        return $ch;
    }
}