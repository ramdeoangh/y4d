<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class Payments extends REST_Controller{
    function __construct(){
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: Authorization,Content-Type,Accept,Origin,User-Agent,DNT,Cache-Control,X-Mx-ReqToken,Keep-Alive,X-Requested-With,If-Modified-Since");
        header("Access-Control-Allow-Methods: *");
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('image_lib');
    }
    function getData_get(){
    	if($this->get('pageNumber') !=''){
    	    if($this->get('pageSize') !=''){
    	        $_REQUEST['start']=((int)($this->get('pageNumber')) - 1)*((int)($this->get('pageSize')));
    	        $_REQUEST['length']=$this->get('pageSize');
    	    }else{
    	        $_REQUEST['start']=((int)($this->get('pageNumber')) - 1)*10;
    	        $_REQUEST['length']=-1;
    	    }
    	}else{
    	    $_REQUEST['start']=0;
    	    $_REQUEST['length']=-1;
    	}
        $join_array=array(array("donation","(donation.DonationId=payments.DonationId)"),);
    	$_POST['columns']='payments.PaymentsId,donation.FullName,payments.PaymentId,payments.Amount,payments.PaymentStatus,payments.RazorpayMethod,payments.BankCode,payments.GatewayResponse,payments.status,payments.created';
    	$requestData=$_REQUEST;
    	$columns=explode(',', $this->input->post('columns', true));    	
    	$tableNameArr=array();
    	$columnNameArr=array();
    	if(!empty($columns)){
    	    foreach($columns as $key => $value){
    	        $tableColumn=explode('.', $value);
    	        $tableNameArr[]=$tableColumn[0];
    	        $columnNameArr[]=$tableColumn[1];
    	    }
    	}
    	if($this->get('selectColumns') !=''){
    	    $selectColumns='';
    	    $selectColumnsVal=explode(',', $this->get('selectColumns'));
    	    foreach($selectColumnsVal as $key => $singleVal){
    	        if(in_array($singleVal, $columnNameArr, TRUE)){
    	            $arrIndex=array_search($singleVal,$columnNameArr);
    	            $selectColumns.=$tableNameArr[$arrIndex].'.'.$singleVal.', ';                    
    	        }
    	    }
    	}else{
    	    $selectColumns=$_POST['columns'];
    	}
    	$condition=array();
    	if(!empty($this->get())){
    	    foreach($this->get() as $keyVal => $columnVal){
    	        if($keyVal == 'pageNumber' || $keyVal == 'pageSize' || $keyVal == 'selectColumns'){
    	        }else{
    	            if(in_array($keyVal, $columnNameArr, TRUE)){
    	                $arrIndex=array_search($keyVal,$columnNameArr);
    	                $condition[$tableNameArr[$arrIndex].'.'.$keyVal]=$columnVal;
    	            }else{
    	                $message = array('statusMessage'=>'error','errorFields'=>array(array("$keyVal"=>"Column does not exists.")),'statusCode'=>0);
    	                $this->response($message, REST_Controller::HTTP_OK);
    	            } 
    	        }                              
    	    }
    	}
    	$result=$this->modelbasic->run_query('payments', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('PaymentsId') !=''){
			$id=$this->post('PaymentsId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('DonationId', 'Donation Id', 'required');
                			                			$this->form_validation->set_rules('PaymentId', 'Payment Id', 'required');
                			                			$this->form_validation->set_rules('Amount', 'Amount', 'required');
                			                			$this->form_validation->set_rules('PaymentStatus', 'Payment Status', 'required');
                			                			$this->form_validation->set_rules('GatewayResponse', 'Gateway Response', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('DonationId',TRUE) !=''){
            				$data['DonationId']=$this->input->post('DonationId',TRUE);
            			}
            			    					if($this->input->post('PaymentId',TRUE) !=''){
            				$data['PaymentId']=$this->input->post('PaymentId',TRUE);
            			}
            			    					if($this->input->post('Amount',TRUE) !=''){
            				$data['Amount']=$this->input->post('Amount',TRUE);
            			}
            			    					if($this->input->post('PaymentStatus',TRUE) !=''){
            				$data['PaymentStatus']=$this->input->post('PaymentStatus',TRUE);
            			}
            			    					if($this->input->post('RazorpayMethod',TRUE) !=''){
            				$data['RazorpayMethod']=$this->input->post('RazorpayMethod',TRUE);
            			}
            			    					if($this->input->post('BankCode',TRUE) !=''){
            				$data['BankCode']=$this->input->post('BankCode',TRUE);
            			}
            			    					if($this->input->post('GatewayResponse',TRUE) !=''){
            				$data['GatewayResponse']=$this->input->post('GatewayResponse',TRUE);
            			}
            			            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('payments','PaymentsId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('payments',$data);
            }
            if($id > 0){
            		                $fileErrors = array();
	                	            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Payments updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Payments inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }
	        }else{
	            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again','errorFields'=>$fileErrors, 'statusCode'=>0);
	            $this->response($message, REST_Controller::HTTP_OK);
	        }
        	    }else{
	    	$errorFields=$this->form_validation->get_json();
	    	$errorFields=json_decode($errorFields);
	    	$message=array('statusMessage'=>'error','errorFields'=>$errorFields->errorfields,'statusCode'=>0);
	    	$this->response($message, REST_Controller::HTTP_OK);
        }
        
    }
    function delete_post(){
		if($this->post('PaymentsId') !=''){
			$id=$this->post('PaymentsId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("PaymentsId"=>"PaymentsId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('PaymentsId',$id);
        $res=$this->db->delete("payments");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}