<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class Donation extends REST_Controller{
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
        $join_array=array();
    	$_POST['columns']='donation.DonationId,donation.FullName,donation.Address,donation.PanCard,donation.Email,donation.MobileNumber,donation.Amount,donation.PaymentType,donation.status,donation.created';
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
    	$result=$this->modelbasic->run_query('donation', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('DonationId') !=''){
			$id=$this->post('DonationId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('FullName', 'Full Name', 'required');
                			                			$this->form_validation->set_rules('Email', 'Email', 'valid_email');
                			                			$this->form_validation->set_rules('MobileNumber', 'Mobile Number', 'required');
                			                			$this->form_validation->set_rules('Amount', 'Amount', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('FullName',TRUE) !=''){
            				$data['FullName']=$this->input->post('FullName',TRUE);
            			}
            			    					if($this->input->post('Address',TRUE) !=''){
            				$data['Address']=$this->input->post('Address',TRUE);
            			}
            			    					if($this->input->post('PanCard',TRUE) !=''){
            				$data['PanCard']=$this->input->post('PanCard',TRUE);
            			}
            			    					if($this->input->post('Email',TRUE) !=''){
            				$data['Email']=$this->input->post('Email',TRUE);
            			}
            			    					if($this->input->post('MobileNumber',TRUE) !=''){
            				$data['MobileNumber']=$this->input->post('MobileNumber',TRUE);
            			}
            			    					if($this->input->post('Amount',TRUE) !=''){
            				$data['Amount']=$this->input->post('Amount',TRUE);
            			}
            			    					if($this->input->post('PaymentType',TRUE) !=''){
            				$data['PaymentType']=$this->input->post('PaymentType',TRUE);
            			}
            			            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('donation','DonationId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('donation',$data);
            }
            if($id > 0){
            		                $fileErrors = array();
	                	            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Donation updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Donation inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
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
		if($this->post('DonationId') !=''){
			$id=$this->post('DonationId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("DonationId"=>"DonationId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('DonationId',$id);
        $res=$this->db->delete("donation");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}