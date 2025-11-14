<?php defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Helper\Html as HtmlHelper;
class Donation extends CI_Controller {
    public function __construct(){
        parent::__construct();
        if(!is_logged_in())
        {
            redirect('auth');
        }
        if(!is_having_permission($permissionname='',16)) {
            $this->session->set_flashdata('error', 'You do not have permission to access this url');
            redirect('dashboard');
        }
        $this->load->library('form_validation');
        $this->load->library('image_lib');
    }
    public function index(){
        $data['moduleId']=16;        $data['role']=$this->session->userdata('role');
        $data['subview']='donation/donation_view';
        $this->load->view('_main_layout', $data);
    }
    public function addedit($id=''){
        $this->form_validation->set_error_delimiters('<div class="error"></div>');
            $this->form_validation->set_rules('FullName', 'Full Name', 'required');
                        $this->form_validation->set_rules('Email', 'Email', 'valid_email');
                        $this->form_validation->set_rules('MobileNumber', 'Mobile Number', 'required');
                        $this->form_validation->set_rules('Amount', 'Amount', 'required');
            
        if($this->form_validation->run()){

        $data=array();
        $fileErrors=array();
        $data['FullName']=$this->input->post('FullName',TRUE);
                $data['Address']=$this->input->post('Address',TRUE);
                $data['PanCard']=$this->input->post('PanCard',TRUE);
                $data['Email']=$this->input->post('Email',TRUE);
                $data['MobileNumber']=$this->input->post('MobileNumber',TRUE);
                $data['Amount']=$this->input->post('Amount',TRUE);
                $data['PaymentType']=$this->input->post('PaymentType',TRUE);
                $data['ChargeBetween']='Offline';
        
            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('donation','DonationId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=$this->session->userdata('id');
                if(!isset($userId)){
                    $userId=$this->session->userdata('UserId');
                }
                if(!isset($userId)){
                    $userId=0;
                }
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('donation',$data);
            }
            if($id > 0){
                            $fileErrors = array();
                

                        

                if(isset($updated) && $updated){
                    if(!$this->input->is_ajax_request()){
                        $this->session->set_flashdata('success', 'Donation updated successfully');
                        redirect('Donation');
                    }
                    $data=array('status'=>'success','message'=>'Donation updated Successfully.','fileErrors'=>$fileErrors);
                }else{
                    if(!$this->input->is_ajax_request()){
                        $this->session->set_flashdata('success', 'Donation inserted successfully');
                        redirect('Donation');
                    }
                    $data=array('status'=>'success','message'=>'Donation inserted Successfully.','fileErrors'=>$fileErrors);
                }
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
            }else{
                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('success', 'Sorry something went wrong, please try again');
                    redirect('Donation');
                }
                $data=array('status'=>'fail','message'=>'Sorry Something went wrong, Please try again','fileErrors'=>$fileErrors);
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
            }
                    }else{
                if($this->input->is_ajax_request()){
                    $data['ajax']=$this->form_validation->get_json();
                    $this->load->view('ajax_view',$data);
                }else{
                   $data['subview']='donation/donation_view';
                    $this->load->view('_main_layout', $data);
                }
            }
                }
    public function getAjaxdataObjects(){
        $join_array=array();
        $_POST['columns']='donation.DonationId,donation.FullName,donation.Address,donation.PanCard,donation.Email,donation.MobileNumber,donation.Amount,donation.PaymentType,donation.status,donation.created,donation.ChargeBetween,donation.customer_id';
        $requestData=$_REQUEST;
        $columns=explode(',', $this->input->post('columns', true));
        $selectColumns='donation.DonationId,donation.FullName as FullName,donation.Address as Address,donation.PanCard as PanCard,donation.Email as Email,donation.MobileNumber as MobileNumber,donation.Amount as Amount,donation.PaymentType as PaymentType,donation.status,donation.created,donation.ChargeBetween,donation.customer_id';
        $totalData=$this->modelbasic->count_all_only('donation');
        $totalFiltered=$totalData;
        $result=$this->modelbasic->run_query('donation', $requestData, $columns, $selectColumns, '', '', '',$join_array);
        if(!empty($requestData['search']['value'])){
            $totalFilteredData=$this->modelbasic->run_query('donation', $requestData, $columns, $selectColumns, '', '', '',$join_array,'','','','',1);
            $totalFiltered=count($totalFilteredData);
        }
        $data=array();
        if(!empty($result)){
            foreach($result as $row){
                $nestedData=array();
                $nestedData['chk']=intval($row['DonationId']);
                $nestedData['DonationId']=intval($row['DonationId']);
                $nestedData['status']=intval($row['status']);                
                $nestedData['FullName']=$row['FullName'];                            
                $nestedData['customer_id']=$row['customer_id'];                            
                $nestedData['Address']=$row['Address'];                            
                $nestedData['PanCard']=$row['PanCard'];                            
                $nestedData['Email']=$row['Email'];                            
                $nestedData['MobileNumber']=$row['MobileNumber'];                            
                $nestedData['Amount']=$row['Amount'];                            
                $nestedData['PaymentType']=$row['PaymentType'];
                $nestedData['action']=intval($row['DonationId']);
                $nestedData['created']=strtotime($row["created"]);
                $nestedData['ChargeBetween']=$row["ChargeBetween"];
                $nestedData['payments']=$this->modelbasic->getValues('payments','PaymentId,Amount,PaymentStatus,RazorpayMethod,BankCode,GatewayResponse,created',array('status'=>1,'DonationId'=>intval($row['DonationId'])),'result_array','','',array('PaymentsId','DESC'));
                $data[]=$nestedData;
            }
        }
        $json_data=array(
            "draw"=> intval($requestData['draw']), // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
            "recordsTotal"=> intval($totalData), // total number of records
            "recordsFiltered"=> intval($totalFiltered), // total number of records after searching, if there is no searching then totalFiltered=totalData
            "data"=> $data, // total data array
        );

        $data['ajax']=json_encode($json_data);
        $this->load->view('ajax_view', $data);
    }
    function getEditFormData(){
        $id=$this->input->post('id',true);
        $responseArray=$this->modelbasic->getValues('donation','*',array('DonationId'=>$id),'row_array');
        if(!empty($responseArray)){
            $newArray=array();$newArraySourceType=array();        }
        $newResponseArray=array();
                    if(!empty($responseArray)){
                foreach($responseArray as $key=>$response){
                    if(!empty($newArray) && isset($newArray[$key])){
                        if($newArray[$key] == 6){
                            $newResponseArray[$key] = date('m-d-Y h:i A', strtotime($response));
                        }elseif($newArray[$key] == 2){
                            $newResponseArray[$key] = date('m/d/Y', strtotime($response));
                        }elseif($newArray[$key] == 14){
                            $fileSelectionType=$this->modelbasic->getValue('local_attributes','fileSelectionType',array('module_id'=>'16','attributeName'=>$key));

                            if($fileSelectionType == 1){
                                $newResponseArray[$key]['initialPreviewData'][] = base_url().'uploads/donation/'.$response;
                                $filesize=0;
                                if($response!='' && file_exists('./uploads/donation/'.$response)){
                                    $filesize=filesize('./uploads/donation/'.$response);
                                }
                                $newResponseArray[$key]['initialPreviewConfigData'][] = array('caption'=>$response,'size'=>$filesize,'extra'=>array('attribute'=>$key,'fileSelectionType'=>$fileSelectionType,'foldername'=>'donation','filename'=>$response),'key'=>$responseArray['DonationId'],'url'=> base_url().'Donation/fileDelete');

                            }else{
                                $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 16,'attributeName'=>$key),'row_array');
                                if(!empty($newAttributes)){
                                  $files=$this->modelbasic->getValues('donation'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('DonationId'=>$id))->result_array();
                                  if(!empty($files)){
                                    foreach($files as $file){
                                      $newResponseArray[$key]['initialPreviewData'][] = base_url().'uploads/donation/'.$file[$newAttributes['attributeName']];
                                      $filesize=0;
                                      if($file[$newAttributes['attributeName']] != '' && file_exists('./uploads/donation/'.$file[$newAttributes['attributeName']])){
                                          $filesize=filesize('./uploads/donation/'.$file[$newAttributes['attributeName']]);
                                      }
                                      $newResponseArray[$key]['initialPreviewConfigData'][] = array('caption'=>$file[$newAttributes['attributeName']],'size'=>$filesize,'extra'=>array('attribute'=>$key,'fileSelectionType'=>$fileSelectionType,'foldername'=>'donation','filename'=>$file[$newAttributes['attributeName']]),'key'=>$responseArray['DonationId'],'url'=> base_url().'Donation/fileDelete');
                                    }
                                  }else{
                                    $newResponseArray[$key]['initialPreviewConfigData']=array();
                                    $newResponseArray[$key]['initialPreviewData']=array();
                                  }
                                }
                            }
                        }elseif($newArray[$key] == 15){
                            $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 16,'attributeName'=>$key),'row_array');
                            if($newArraySourceType[$key]==2){
                                if(!empty($newAttributes)){
                                    $multiselect_relation=$this->modelbasic->getValues('donation'.strtolower($newAttributes['tableReference']),$newAttributes['valueReference'],array('DonationId'=>$id))->result_array();
                                    $newResponseArray[$key]=$multiselect_relation;
                                }
                            }
                            else{
                                if(!empty($newAttributes)){
                                    $multiselect_relation=$this->modelbasic->getValues('donation'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('DonationId'=>$id))->result_array();
                                    $newResponseArray[$key]=$multiselect_relation;
                                }
                            }
                        }elseif($newArray[$key] == 10){
                            $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 16,'attributeName'=>$key),'row_array');
                            if($newArraySourceType[$key]==2){
                               if(!empty($newAttributes)){
                                   $multiselect_relation=$this->modelbasic->getValues('donation'.strtolower($newAttributes['tableReference']),$newAttributes['valueReference'],array('DonationId'=>$id))->result_array();
                                   $newResponseArray[$key]=$multiselect_relation;
                               }
                            }
                            else{
                                $multiselect_relation=$this->modelbasic->getValues('donation'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('DonationId'=>$id))->result_array();
                                $newResponseArray[$key]=$multiselect_relation;
                            }
                        }
                    }else{
                        $newResponseArray[$key]=$response;
                    }
                }
            }
            
        $data['ajax']=json_encode($newResponseArray);
        $this->load->view('ajax_view',$data);
    }

    public function delete(){
        $id=$this->input->post('id',True);
        $this->db->where('DonationId',$id);
        $res=$this->db->delete("donation");
        if($res==1){
            if(!$this->input->is_ajax_request()){
                $this->session->set_flashdata('success', 'Deleted successfully');
                redirect('Donation');
            }
                $data=array('status'=>'success','message'=>'Deleted Successfully.');
        }else{
            if(!$this->input->is_ajax_request()) {
                $this->session->set_flashdata('error', 'Sorry Something went wrong');
                redirect('Donation');
            }

                $data=array('status'=>'fail','message'=>'Sorry Something went wrong, Please try again');
            }
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
    }

    public function fileDelete(){
        $id=intval($this->input->post('key',TRUE));
        $fileSelectionType=intval($this->input->post('fileSelectionType',TRUE));
        $filename=$this->input->post('filename',TRUE);
        $foldername=$this->input->post('foldername',TRUE);
        $attribute=$this->input->post('attribute',TRUE);
        $resp=FALSE;
        if($id > 0 && $fileSelectionType == 2){
            $res=$this->modelbasic->_delete('donation'.strtolower($attribute),array('DonationId'=>$id,$attribute=>$filename));
            if($res && $filename!='' && file_exists('./uploads/'.$foldername.'/'.$filename)){
                unlink('./uploads/'.$foldername.'/'.$filename);
            }
            $resp=TRUE;
        }else{
            $res=$this->modelbasic->_update($foldername,array('DonationId'=>$id),array($attribute=>''));
            if($res && $filename!='' && file_exists('./uploads/'.$foldername.'/'.$filename)){
                unlink('./uploads/'.$foldername.'/'.$filename);
            }
            $resp=TRUE;
        }
        $data['ajax']=$resp;
        $this->load->view('ajax_view',$data);
    }

    public function deleteFileByName(){
        $filename=$this->input->post('key',TRUE);
        $resp=FALSE;
        if($filename!=''){
            if(file_exists('./uploads/donation/'.$filename)){
                unlink('./uploads/donation/'.$filename);
                $resp=TRUE;
            }
        }
        $data['ajax']=$resp;
        $this->load->view('ajax_view',$data);
    }

    public function change_status(){
        $id=$this->input->post('id');
        $status=$this->input->post('status');
        $updateData=array('status'=>$status);
        $res=$this->modelbasic->_update_custom('donation','DonationId',$id,$updateData);
        if($res > 0){
            $responseArray=array('status'=>'success','message'=>'Donation updated successfully');
        }else{
            $responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
        }
        $data['ajax']=json_encode($responseArray);
        $this->load->view('ajax_view',$data);
    }

    function multiselect_action(){
        $msgExtra='';
        if(!empty($_POST)){
            $check = $this->input->post('checkall',true);
            foreach($check as $key => $value){
                if($this->input->post('listaction', TRUE) == '1'){
                    $updateData = array('status'=>'1');
                    $res=$this->modelbasic->_update_custom('donation','DonationId',$key,$updateData);
                }elseif($this->input->post('listaction', TRUE) == '2'){
                    $updateData = array('status'=>'0');
                    $res=$this->modelbasic->_update_custom('donation','DonationId',$key,$updateData);
                }elseif($this->input->post('listaction', TRUE) == '3'){
                    $res=$this->modelbasic->_delete('donation',array('DonationId'=>$key));
                }elseif($this->input->post('listaction', TRUE) == '4'){
                    $donationData=$this->modelbasic->getValues('donation','DonationId,customer_id,FullName,Email,MobileNumber,Amount,PaymentType,ChargeBetween,status',array('DonationId'=>$key),'row_array');
                    if(!empty($donationData) && $donationData['PaymentType'] =='Monthly' && $donationData['status'] == 1){
                        $amount=(int)$donationData['Amount'] * 100;
                        $razorpayKey = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_key'));
                        $razorpaySecret = $this->modelbasic->getValue('settings','value',array('variable'=>'razorpay_secret'));
                        $currency = $this->modelbasic->getValue('settings','value',array('variable'=>'currency'));
                        $month=date('F Y', strtotime(date('Y-m-d')));                        
                        $paymentData=$this->modelbasic->getValues('payments','PaymentId,RazorpayMethod,BankCode',array('DonationId'=>$donationData['DonationId']),'row_array');
                        if(empty($paymentData)){
                            $paymentData['RazorpayMethod']='emandate';
                            $paymentData['BankCode']='';
                        }
                        $ch2 = curl_init();
                        $headers = array(
                            'Accept: application/json',
                            'Content-Type: application/json',
                            );
                        curl_setopt($ch2,CURLOPT_URL, "https://api.razorpay.com/v1/customers/".$donationData['customer_id']."/tokens");
                        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch2, CURLOPT_USERPWD, $razorpayKey.':'.$razorpaySecret);
                        curl_setopt($ch2, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                        $result2 = curl_exec($ch2);
                        curl_close($ch2);
                        $razorpayCustData=json_decode($result2);
                        $allTokens=$razorpayCustData->items;
                        $allTokenCount=count($allTokens);
                        $razorpayTokenId=$allTokens[$allTokenCount - 1]->id;
                        $ch = curl_init();
                        curl_setopt($ch,CURLOPT_URL, "https://api.razorpay.com/v1/orders");
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_USERPWD, $razorpayKey.':'.$razorpaySecret);
                        curl_setopt($ch, CURLOPT_POST, 1);
                        curl_setopt($ch, CURLOPT_POSTFIELDS, "amount=".$amount."&currency=".$currency."&payment_capture=1&receipt=Payment for Y4D for the month ".$month);
                        $result = curl_exec($ch);
                        curl_close($ch);
                        $razorpayOrderData=json_decode($result);
                        $razorpayOrderId=$razorpayOrderData->id;
                        $razorpayOrderAmount=$razorpayOrderData->amount_due;
                        $ch1 = curl_init();
                        curl_setopt($ch1,CURLOPT_URL, "https://api.razorpay.com/v1/payments/create/recurring/");
                        curl_setopt($ch1, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch1, CURLOPT_USERPWD, $razorpayKey.':'.$razorpaySecret);
                        curl_setopt($ch1, CURLOPT_POST, 1);
                        curl_setopt($ch1, CURLOPT_POSTFIELDS, "email=".$donationData['Email']."&contact=".$donationData['MobileNumber']."&amount=".$razorpayOrderAmount."&currency=".$currency."&order_id=".$razorpayOrderId."&customer_id=".$donationData['customer_id']."&token=".$razorpayTokenId."&recurring=1&description=Payment for Y4D for the month ".$month);
                        $result1 = curl_exec($ch1);
                        curl_close($ch1);
                        $razorpayPaymentData=json_decode($result1);
                        $insertData=array('PaymentId'=>$razorpayPaymentData->razorpay_payment_id,'DonationId'=>$donationData['DonationId'],'Amount'=>(int)$donationData['Amount'],'PaymentStatus'=>'captured','created'=>date('Y-m-d H:i:s'),'modified'=>date('Y-m-d H:i:s'),'BankCode'=>$paymentData['BankCode'],'RazorpayMethod'=>$paymentData['RazorpayMethod'].' - subsequent payment for '.$month,'GatewayResponse'=>'Order Id = '.$razorpayPaymentData->razorpay_order_id.', Razorpay Signature = '.$razorpayPaymentData->razorpay_signature);
                        $res=$this->modelbasic->_insert('payments',$insertData);
                        $msgExtra.='<br/>You charged subsequent payment to '.$donationData['FullName'].' successfully.';
                    }else{
                        $res=0;
                        $msgExtra.='<br/>You can not charge '.$donationData['FullName'].'.';
                    }
                }
            }
            if($res > 0){
                if($this->input->post('listaction', TRUE) == '3'){
                     $msg='Donations deleted successfully';
                }elseif($this->input->post('listaction', TRUE) == '4'){
                     $msg='Donation subsequent payment action performed successfully.'.$msgExtra;
                }else{
                     $msg='Donations status updated successfully';
                }
                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('success', $msg);
                    redirect('Donation');
                }
                $responseArray=array('status'=>'success','message'=>$msg);
            }else{
                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
                    redirect('Donation');
                }
                $responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again.'.$msgExtra);
            }
            $data['ajax']=json_encode($responseArray);
            $this->load->view('ajax_view',$data);
        }
    }
    public function createExcel() {
        $module_id=$this->input->post('module_id');
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setCreator('Santsoh Badal')->setLastModifiedBy('TheDirectory')->setTitle('Office 2007 XLSX Test Document')->setSubject('Office 2007 XLSX Test Document')->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')->setKeywords('office 2007 openxml php')->setCategory('Test result file')->setManager('Santosh Badal')->setCompany('TheDirectory');
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        $wizard = new HtmlHelper();
        $alphabets=array();
        for ($i = 'A'; $i !== 'EA'; $i++){
           $alphabets[]=$i;
        }
        $attributes = $this->modelbasic->getValues('local_attributes', '*', array('status' => 1,'module_id' => $module_id),'','','',array('orederNo', 'asc'))->result_array();
        $moduleContent=$this->modelbasic->getValues('donation', '*', '','','','','',5)->result_array();
        if(!empty($attributes)) {
            foreach($alphabets as $alphaKey=>$alphabet){
                if(isset($attributes[$alphaKey]['displayName'])){
                    $validationRules=$this->modelbasic->getValues('attribute_validations','rule,value',array('attributeId'=>$attributes[$alphaKey]['attribute_id'],'attributeType'=>2))->result_array();

                    $newAttributeValidationRules=array();
                    if(!empty($validationRules)){
                        foreach ($validationRules as $key => $validationRule) {
                            $newAttributeValidationRules[$validationRule['rule']]=$validationRule['value'];
                        }
                    }
                    $attributes[$alphaKey]['validationRules']=$newAttributeValidationRules;
                    $sheet->setCellValue($alphabet.'1', $attributes[$alphaKey]['displayName']);
                    $dataTypeValue=DataValidation::TYPE_TEXTLENGTH;
                    $errorStyle=DataValidation::STYLE_WARNING;
                    $errorTitle='Input error';
                    $errorMessage='Value can not be blank.';
                    $promptTitle='Allowed input';
                    $promptMessage='Please insert '.$attributes[$alphaKey]['displayName'].'.';
                    $dropDown=false;
                    $formula1='';
                    $sheet->getComment($alphabet.'1')->setAuthor($attributes[$alphaKey]['displayName']);
                    $commentRichText = $sheet->getComment($alphabet.'1')->getText()->createTextRun($attributes[$alphaKey]['displayName'].':');
                    $commentRichText->getFont()->setBold(true);

                    if(isset($attributes[$alphaKey]['validationRules']['required'])){
                        $errorStyle=DataValidation::STYLE_STOP;
                        $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                        $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value is required');
                    }
                    if(isset($attributes[$alphaKey]['validationRules']['decimal'])){
                        $dataTypeValue=DataValidation::TYPE_WHOLE;
                        $errorStyle=DataValidation::STYLE_STOP;
                        $errorMessage='Value is not in valid decimal format.';
                        $promptMessage='Please insert value in valid decimal format.';
                        $sheet->getStyle($alphabet.'2:'.$alphabet.'1000')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER_00);
                        $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                        $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be in decimal format');
                    }

                    if($attributes[$alphaKey]['dataType'] != '4' && $attributes[$alphaKey]['dataType'] !='5' && $attributes[$alphaKey]['dataType'] != '14' && $attributes[$alphaKey]['dataType'] !='15'){
                        $sheet->getColumnDimension($alphabet)->setAutoSize(true);
                        if($attributes[$alphaKey]['dataType']==2 || $attributes[$alphaKey]['dataType']==6){
                            $dataTypeValue=DataValidation::TYPE_DATE;
                            $dateFormat='yyyy-mm-dd hh:mm:ss';
                            $errorMessage='Value is not valid datetime.';
                            $promptMessage='Please insert valid datetime in yyyy-mm-dd hh:mm:ss format.';
                            if($attributes[$alphaKey]['dataType']==2){
                                $errorMessage='Value is not valid date.';
                                $promptMessage='Please insert valid date in yyyy-mm-dd format.';
                                $dateFormat=PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_YYYYMMDD2;
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be valid date in yyyy-mm-dd format');
                            }else{
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be valid datetime in yyyy-mm-dd hh:mm:ss format');
                            }

                            $sheet->getStyle($alphabet.'2:'.$alphabet.'1000')->getNumberFormat()->setFormatCode($dateFormat);
                            $sheet->setDataValidation(
                                $alphabet.'2:'.$alphabet.'1000',
                                (new DataValidation())
                                    ->setType($dataTypeValue)
                                    ->setAllowBlank(false)
                                    ->setErrorStyle($errorStyle)
                                    ->setShowInputMessage(true)
                                    ->setShowErrorMessage(true)
                                    ->setErrorTitle($errorTitle)
                                    ->setError($errorMessage)
                                    ->setPromptTitle($promptTitle)
                                    ->setPrompt($promptMessage)
                            );
                        }else{
                            if($attributes[$alphaKey]['dataType']==3){
                                $dataTypeValue=DataValidation::TYPE_WHOLE;
                                $errorMessage='Value is not in valid number format.';
                                $promptMessage='Please insert value in valid number format.';
                                $sheet->getStyle($alphabet.'2:'.$alphabet.'1000')->getNumberFormat()->setFormatCode(PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_NUMBER);
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be valid number.');
                            }elseif($attributes[$alphaKey]['dataType']==11){
                                $dataTypeValue=DataValidation::TYPE_LIST;
                                $errorMessage='Value is not in list.';
                                $promptMessage='Please pick a value from the drop-down list.';
                                $promptTitle='Pick from list';
                                $dropDown=true;
                                if($attributes[$alphaKey]['sourceType'] == 2){
                                    $dropDownList=$this->modelbasic->getValues($attributes[$alphaKey]['tableReference'],'GROUP_CONCAT('.$attributes[$alphaKey]['displayReference'].') as dropDownList',array('status'=>1))->result_array();
                                    if(!empty($dropDownList)){
                                        $formula1='"'.$dropDownList[0]['dropDownList'].'"';
                                    }
                                }else{
                                    $formula1='"'.$attributes[$alphaKey]['source'].'"';
                                }
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be from pick list.');
                            }elseif($attributes[$alphaKey]['dataType']==17){
                                $dataTypeValue=DataValidation::TYPE_LIST;
                                $errorMessage='Value is not in list.';
                                $promptMessage='Please pick a value from the drop-down list.';
                                $promptTitle='Pick from list';
                                $dropDown=true;
                                $formula1='"Yes,No"';
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                                $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be from pick list.');
                            }elseif($attributes[$alphaKey]['dataType']==16){
                              $dataTypeValue=DataValidation::TYPE_LIST;
                              $errorMessage='Value is not in list.';
                              $promptMessage='Please pick a value from the drop-down list.';
                              $promptTitle='Pick from list';
                              $dropDown=true;
                            if($attributes[$alphaKey]['sourceType']==2){
                                    if($attributes[$alphaKey]['tableReference'] != '' && $attributes[$alphaKey]['displayReference'] != ''){
                                        $dropDownList=$this->modelbasic->getValues($attributes[$alphaKey]['tableReference'],'GROUP_CONCAT('.$attributes[$alphaKey]['displayReference'].') as dropDownList',array('status'=>1))->result_array();
                                        if(!empty($dropDownList)){
                                            $formula1='"'.$dropDownList[0]['dropDownList'].'"';
                                        }
                                    }
                                }elseif($attributes[$alphaKey]['sourceType']==1){
                                    $formula1='"'.$attributes[$alphaKey]['source'].'"';
                                }
                              $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                              $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be from pick list.');
                            }

                            $sheet->setDataValidation(
                                $alphabet.'2:'.$alphabet.'1000',
                                (new DataValidation())
                                    ->setType($dataTypeValue)
                                    ->setAllowBlank(false)
                                    ->setErrorStyle($errorStyle)
                                    ->setShowInputMessage(true)
                                    ->setShowErrorMessage(true)
                                    ->setErrorTitle($errorTitle)
                                    ->setError($errorMessage)
                                    ->setPromptTitle($promptTitle)
                                    ->setPrompt($promptMessage)
                                    ->setShowDropDown($dropDown)
                                    ->setFormula1($formula1)
                            );
                        }
                    }else{
                        if($attributes[$alphaKey]['dataType']==14 && $attributes[$alphaKey]['fileSelectionType']==1){
                            $errorMessage=$attributes[$alphaKey]['displayName'].' must be a valid filename.';
                            $promptMessage='Please insert valid filename.';
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be a valid filename with extension.');
                        }elseif($attributes[$alphaKey]['dataType']==14 && $attributes[$alphaKey]['fileSelectionType']==2){
                            $promptMessage='Insert comma-separated list wrapped inside double inverted comma(") eg. "file.png,file2.png"';
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value must be one or more filenames separated by comma(,) and wrapped inside double inverted comma(")');
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('e.g. "image1.png, image2.jpg, image3.png"');
                        }elseif($attributes[$alphaKey]['dataType']==15){
                            $promptMessage='Insert comma-separated list wrapped inside double inverted comma(") eg. "value1,value2"';
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('One or more values separated by comma(,) and wrapped inside double inverted comma(")');
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('e.g. "value1, value2, value3"');
                        }elseif($attributes[$alphaKey]['dataType']==5){
                            $promptMessage='You can add styling to this value.';
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun("\r\n");
                            $sheet->getComment($alphabet.'1')->getText()->createTextRun('Value can be styled text.');
                        }

                        $sheet->setDataValidation(
                            $alphabet.'2:'.$alphabet.'1000',
                            (new DataValidation())
                                ->setType($dataTypeValue)
                                ->setAllowBlank(false)
                                ->setErrorStyle($errorStyle)
                                ->setShowInputMessage(true)
                                ->setShowErrorMessage(true)
                                ->setErrorTitle($errorTitle)
                                ->setError($errorMessage)
                                ->setPromptTitle($promptTitle)
                                ->setPrompt($promptMessage)
                                ->setShowDropDown($dropDown)
                                ->setFormula1($formula1)
                        );
                        $sheet->getColumnDimension($alphabet)->setAutoSize(false);
                    }

                    if(!empty($moduleContent)){
                      foreach ($moduleContent as $key => $content) {
                      $attributeValue='';
                        if(isset($attributes[$alphaKey]['attributeName'])){
                          if(!isset($content[$attributes[$alphaKey]['attributeName']])){
                            $content[$attributes[$alphaKey]['attributeName']]='';
                          }
                          if($attributes[$alphaKey]['dataType'] != 5){
                            if($attributes[$alphaKey]['dataType'] == 14 && $attributes[$alphaKey]['fileSelectionType'] == 2){
                              $condition=array('DonationId'=>$content['DonationId']);
                              $files=$this->modelbasic->getValues('donation'.strtolower($attributes[$alphaKey]["attributeName"]),"GROUP_CONCAT($attributes[$alphaKey]['attributeName']) as filename",$condition)->result_array();
                              if(!empty($files)){
                                  $attributeValue='"'.$files[0]['filename'].'"';
                              }else{
                                  $attributeValue='';
                              }
                            }elseif ($attributes[$alphaKey]['dataType'] == 15 || $attributes[$alphaKey]['dataType'] == 10) {
                              if($attributes[$alphaKey]['sourceType'] == 2){
                                $join_array=array(array($attributes[$alphaKey]['tableReference'],'`'.$attributes[$alphaKey]['tableReference'].'`.`'.$attributes[$alphaKey]['valueReference'].'`= `donation'.strtolower($attributes[$alphaKey]["tableReference"]).'`.`'.$attributes[$alphaKey]["valueReference"].'`'));

                                $condition=array('donation'.strtolower($attributes[$alphaKey]["tableReference"]).'.DonationId'=>$content['DonationId']);

                                $mutiselectAttributesData=$this->modelbasic->run_query('donation'.strtolower($attributes[$alphaKey]["tableReference"]), '', '', 'GROUP_CONCAT('.$attributes[$alphaKey]['tableReference'].'.'.$attributes[$alphaKey]['displayReference'].') as displayReference', '', '', $condition,$join_array);
                                if(!empty($mutiselectAttributesData)){
                                    $attributeValue='"'.$mutiselectAttributesData[0]['displayReference'].'"';
                                }else{
                                    $attributeValue='';
                                }
                              }else{
                                $condition=array('DonationId'=>$content['DonationId']);
                                $mutiselectAttributesData=$this->modelbasic->getValues('donation'.strtolower($attributes[$alphaKey]["attributeName"]),$attributes[$alphaKey]['attributeName'], $condition)->result_array();
                                if(!empty($mutiselectAttributesData)){
                                    $myMutiselectAttributesData=array();
                                    foreach($mutiselectAttributesData as $singleMutiselectAttributesData){
                                        $myMutiselectAttributesData[]=$singleMutiselectAttributesData[$attributes[$alphaKey]['attributeName']];
                                    }
                                    $attributeValue=implode(",",$myMutiselectAttributesData);
                                    $attributeValue='"'.$attributeValue.'"';
                                }else{
                                    $attributeValue='';
                                }
                              }
                            }elseif($attributes[$alphaKey]['dataType'] == 11 && $attributes[$alphaKey]['sourceType'] == 2){
                              $attributeValue=$this->modelbasic->getValue($attributes[$alphaKey]['tableReference'],$attributes[$alphaKey]['displayReference'],array('status'=>1,$attributes[$alphaKey]['valueReference']=>$content[$attributes[$alphaKey]['attributeName']]));
                            }elseif($attributes[$alphaKey]['dataType'] == 17){
                              if($content[$attributes[$alphaKey]['attributeName']]== 0){
                                $attributeValue="No";
                              }else{
                                $attributeValue="Yes";
                              }
                            }elseif($attributes[$alphaKey]['dataType'] == 18){
                              $attributeValue=date('h:i A', strtotime($content[$attributes[$alphaKey]['attributeName']]));
                            }elseif($attributes[$alphaKey]['dataType'] == 9){
                              $attributeValue='';
                            }else{
                              $attributeValue=$content[$attributes[$alphaKey]['attributeName']];
                            }
                            $sheet->setCellValue($alphabet.($key+2), $attributeValue);
                          }else{
                            $richText = $wizard->toRichTextObject($content[$attributes[$alphaKey]['attributeName']]);
                            $sheet->setCellValue($alphabet.($key+2), $richText);
                          }
                        }
                      }
                    }
                }else{
                  break;
                }
            }
        }
        $oldfiles = glob('assets/samples/Donation_*');
        foreach($oldfiles as $singlefile){
            if(file_exists($singlefile)){
                unlink($singlefile);
            }
        }
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $xlsFileName='Donation_sample.xlsx';
        $writer->save('assets/samples/'.$xlsFileName);
        $responseArray=array('status'=>'success','filename'=>$xlsFileName);
        $data['ajax']=json_encode($responseArray);
        $this->load->view('ajax_view',$data);
    }
    public function upload_excel() {
        $this->form_validation->set_error_delimiters('<div class="error">', '</div>');
        $this->form_validation->set_rules('excelFile', 'Excel file', 'callback_file_check');
        if ($this->form_validation->run()) {
            $field = 'excelFile';
            $uploadFileData = array();
            $file='';
            $isUploaded=$this->modelbasic->fileUpload($uploadFileData,$field,time(), './uploads/import/','xls|xlsx');
            if(!$isUploaded || $uploadFileData[$field.'_err'] <> "") {
                if(!$this->input->is_ajax_request()) {
                    $this->session->set_flashdata('error', strip_tags($uploadFileData[$field.'_err']));
                    redirect('crud');
                }
                $data=array('status'=>'fail','message'=>strip_tags($uploadFileData[$field.'_err']));
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
                die;
            }
            else
            {
                $file = $uploadFileData[$field];
            }
            if(isset($uploadFileData['excelFile_meta']['file_ext'])){
                $readerType='Xls';
                if($uploadFileData['excelFile_meta']['file_ext'] == '.xlsx'){
                    $readerType='Xlsx';
                }

                try {
                    $phpReader = IOFactory::createReader($readerType);
                    $phpReader->setReadDataOnly(false);
                    $spreadsheet = $phpReader->load('./uploads/import/'.$file);
                    $sheet = $spreadsheet->getActiveSheet();
                    $highestRow = $sheet->getHighestDataRow();
                    $highestColumn = $sheet->getHighestDataColumn();
                    $fileData=array();
                    for($row = 1; $row <= $highestRow; $row++){
                        $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,NULL,TRUE,TRUE);
                        if($this->isEmptyRow(reset($rowData))) { continue; }
                        $fileData[]=$rowData[0];
                    }
                    $newFileData=array();
                    $i=0;
                    if(!empty($fileData)) {
                        $attributes = $this->modelbasic->getValues('local_attributes', '*', array('status' => 1,'module_id' => 16),'','','',array('orederNo', 'asc'))->result_array();
                        if(!empty($attributes)){
                            foreach ($fileData as $fkey=>$fdata) {
                                $length=count($fdata);
                                if($i > 0) {
                                    $newfdata=array();
                                    for($k=0;$k<=$length;$k++) {
                                        if($k==0){
                                            $newfdata=array('chk'=>$k+1);
                                        }

                                        if(isset($attributes[$k]['attributeName'])){
                                            if($attributes[$k]['dataType'] != 14 && $attributes[$k]['dataType'] != 15){
                                                $newfdata[$attributes[$k]['attributeName']]=$fdata[$k];
                                            }else{
                                                if($attributes[$k]['dataType'] == 14 && $attributes[$k]['fileSelectionType'] == 1){
                                                    $newfdata[$attributes[$k]['attributeName']]=$fdata[$k];
                                                }else{
                                                    $newfdata[$attributes[$k]['attributeName']]=explode(',',trim($fdata[$k],'"'));
                                                }
                                            }
                                            $newFileData[$i-1]=$newfdata;
                                        }
                                    }
                                    if(!empty($newFileData[$i-1])){
                                        $this->form_validation->set_error_delimiters('<div class="error"></div>');
                                        $this->form_validation->reset_validation();
                                        $this->form_validation->set_data($newFileData[$i-1]);
                                                                                            $this->form_validation->set_rules('FullName', 'Full Name', 'required');
                                                                                                        $this->form_validation->set_rules('Email', 'Email', 'valid_email');
                                                                                                        $this->form_validation->set_rules('MobileNumber', 'Mobile Number', 'required');
                                                                                                        $this->form_validation->set_rules('Amount', 'Amount', 'required');
                                                                                                if($this->form_validation->run()){
                                                $newFileData[$i-1]=$newfdata;
                                                $newFileData[$i-1]['errors']=array();
                                            }else{
                                                $newFileData[$i-1]=$newfdata;
                                                $errors=$this->form_validation->error_array();
                                                if(!empty($errors)){
                                                    foreach($errors as $field=>$error){
                                                        $newFileData[$i-1]['errors'][$field]=$error;
                                                    }
                                                }
                                            }
                                                                            }
                                }
                                $i++;
                            }
                        }
                    }

                    $data=array('status'=>'success','message'=>'File uploaded successfully','filename'=>$file,'filedata'=>$newFileData);
                    $ajaxData['ajax']=json_encode($data);
                    $this->load->view('ajax_view',$ajaxData);

                }catch (Exception $e) {
                    $data=array('status'=>'fail','message'=>'Something went wrong please try again');
                    $ajaxData['ajax']=json_encode($data);
                    $this->load->view('ajax_view',$ajaxData);
                }
            }
        }
        else
        {
            if($this->input->is_ajax_request()) {
                $data['ajax']=$this->form_validation->get_json();
                $this->load->view('ajax_view',$data);
            }
            else
            {
                $data['subview'] = 'user/add_user_view';
                $this->load->view('_main_layout', $data);
            }
        }
    }
    public function isEmptyRow($row) {
        $isNull=0;
        foreach($row as $cell){
            if (null === $cell){
                $isNull++;
            }
        }

        if(count($row) == $isNull){
            return true;
        }else{
            return false;
        }
    }
    public function file_check() {
        $this->load->helper('file');
           $allowed_mime_type_arr = array('application/vnd.ms-excel','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
           $mime = get_mime_by_extension($_FILES['excelFile']['name']);
           if(isset($_FILES['excelFile']['name']) && $_FILES['excelFile']['name']!="") {
            if(in_array($mime, $allowed_mime_type_arr)) {
                return true;
            }
            else
            {
                $this->form_validation->set_message('file_check', 'Please select only xls/xlsx file.');
                return false;
            }
           }
           else
           {
            $this->form_validation->set_message('file_check', 'Please choose a xls/xlsx  file to upload.');
            return false;
           }
    }
    function all_multiselect_action($module_id) {
        $crudData = $this->modelbasic->getValues('crud_module', 'moduleCode,moduleName', array(
            'publish_status' => 1,
            'module_id' => $module_id
        ), 'row_array');
        if(!empty($_POST)) {
            $check=array();
            if(isset($_POST['checkall'])) {
                $check = $this->input->post('checkall',true);
            }

            if(!isset($_POST['filename'])) {
                foreach($check as $key => $value) {
                    if($this->input->post('listaction', TRUE) == '1') {
                        $updateData = array('status'=>'1');
                        $res=$this->modelbasic->_update_custom('user','user_id',$key,$updateData);
                    }
                    elseif($this->input->post('listaction', TRUE) == '2') {
                        $updateData = array('status'=>'0');
                        $res=$this->modelbasic->_update_custom('user','user_id',$key,$updateData);
                    }
                }
                if(isset($res) && $res > 0) {
                    if(!$this->input->is_ajax_request()) {
                        $this->session->set_flashdata('success', 'User\'s status updated successfully');
                        redirect('user');
                    }
                    $responseArray=array('status'=>'success','message'=>'User\'s status updated successfully');
                    }
                    else
                    {
                        if(!$this->input->is_ajax_request()) {
                            $this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
                            redirect('user');
                        }
                        $responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
                    }
                }
                else
                {
                    $file=$_POST['filename'];
                    $ext = pathinfo($file, PATHINFO_EXTENSION);
                    $readerType='Xls';
                    if($ext == 'xlsx'){
                        $readerType='Xlsx';
                    }

                    $excelIds=array();
                    if(!empty($check)) {
                        $excelIds=array_keys($check);
                    }

                    try{
                        $phpReader = IOFactory::createReader($readerType);
                        $phpReader->setReadDataOnly(false);
                        $spreadsheet = $phpReader->load('./uploads/import/'.$file);
                        $sheet = $spreadsheet->getActiveSheet();
                        $highestRow = $sheet->getHighestDataRow();
                        $highestColumn = $sheet->getHighestDataColumn();
                        $fileData=array();
                        for($row = 1; $row <= $highestRow; $row++){
                            $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,NULL,TRUE,TRUE);
                            if($this->isEmptyRow(reset($rowData))) { continue; }
                            $fileData[]=$rowData[0];
                        }
                        $validationErrors=array();
                        if(!empty($fileData)) {
                            $attributes = $this->modelbasic->getValues('local_attributes', 'displayName,attributeName', array('status' => 1,'module_id' => $module_id),'','','',array('orederNo', 'asc'))->result_array();
                            $i=0;
                            $logUserData=array();
                            foreach ($fileData as $fkey => $fdata) {
                                if($i == 0) {
                                    $i++;
                                    continue;
                                }
                                if($this->input->post('listaction', TRUE) == 2 && !in_array($i, $excelIds)) {
                                    $i++;
                                    continue;
                                }
                                if($this->input->post('listaction', TRUE) == 3 && in_array($i, $excelIds)) {
                                    $i++;
                                    continue;
                                }
                                $length=count($fdata);
                                for($k=0;$k<$length;$k++) {
                                    if($fdata[$k] == null){ $fdata[$k]='';}
                                }
                                $attributes = $this->modelbasic->getValues('local_attributes', '*', array('status' => 1,'module_id' => $module_id),'','','',array('orederNo', 'asc'))->result_array();

                                $isInsert=1;
                                $multiselect=array();
								                $sourceTypeArray=array();
                                $multicheckbox=array();
                                $files=array();
                                $validationDataArray=array();
                                if(!empty($attributes)) {
                                  $data=array();
                                  foreach ($attributes as $key=>$value) {
                                      if(($value['dataType'] == 14 && $value['fileSelectionType']==2) || $value['dataType']==15){
                                          if($value['dataType']==15){
                                              $multiselect[$value['attributeName']]=explode(',',trim($fdata[$key],'"'));
                                              $sourceTypeArray[$value['attributeName']]=$value['sourceType'];
                                          }else{
                                              $files[$value['attributeName']]=explode(',',trim($fdata[$key],'"'));
                                          }
                                      }elseif($value['dataType']==10){
                                              $multicheckbox[$value['attributeName']]=explode(',',trim($fdata[$key],'"'));
                                              $multiCheckBoxType[$value['attributeName']]=$value['sourceType'];
                                      }elseif($value['dataType']==18){
                                              $data[$value['attributeName']]=date('h:i A', strtotime($fdata[$key]));

                                    }elseif($value['dataType']==9){
                                        $data[$value['attributeName']]=md5($fdata[$key]);
                                    }elseif($value['dataType']==17){
                                        if($fdata[$key] == 'No'){
                                          $data[$value['attributeName']]=0;
                                        }else{
                                          $data[$value['attributeName']]=1;
                                        }
                                    }else{
                                          if(($value['dataType']==11 && $value['sourceType']==2) || ($value['dataType']==16 && $value['sourceType']==2)){
                                              $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,displayReference,valueReference',array('module_id'=>'16','attributeName'=>$value['attributeName']),'row_array');
                                              if(!empty($attributeDetails)){
                                                  $relation_id=$this->modelbasic->getValue($attributeDetails['tableReference'],$attributeDetails['valueReference'],array($attributeDetails['displayReference']=>$fdata[$key]));
                                              }

                                              if(isset($relation_id) && $relation_id!=''){
                                                  $data[$value['attributeName']]=$relation_id;
                                              }

                                          }else{
                                              if(($value['dataType'] == 14 && $value['fileSelectionType']==1)){
                                                $data[$value['attributeName']]=str_replace(' ', '_', $fdata[$key]);
                                              }else{
                                                $data[$value['attributeName']]=$fdata[$key];
                                              }
                                          }
                                      }
                                      $validationDataArray[$value['attributeName']]=$fdata[$key];
                                  }
                                  $data['created']=date('y-m-d H:i:s');
                                  $userId=$this->session->userdata('id');
                                  if(!isset($userId)){
                                      $userId=$this->session->userdata('UserId');
                                  }
                                  if(!isset($userId)){
                                      $userId=0;
                                  }
                                  $data['createdBy']=$userId;
                                  $data['modifiedBy']=$userId;
                                  $data['status']=1;
                                }

                                if(!empty($validationDataArray)){
                                    $this->form_validation->set_error_delimiters('<div class="error"></div>');
                                    $this->form_validation->reset_validation();
                                    $this->form_validation->set_data($validationDataArray);
                                                                                    $this->form_validation->set_rules('FullName', 'Full Name', 'required');
                                                                                                $this->form_validation->set_rules('Email', 'Email', 'valid_email');
                                                                                                $this->form_validation->set_rules('MobileNumber', 'Mobile Number', 'required');
                                                                                                $this->form_validation->set_rules('Amount', 'Amount', 'required');
                                                                                        if($this->form_validation->run()){
                                                                                $id = $this->modelbasic->_insert(strtolower($crudData['moduleCode']),$data);
                                            if(!empty($files)){
                                                $this->modelbasic->_delete('donation'.strtolower($key),array('DonationId'=>$id));
                                                foreach($files as $key=>$attributeFiles){
                                                    $i=0;
                                                    foreach($attributeFiles as $file){
                                                      $file=str_replace(' ', '_', $file);
                                                      if($file !== '' && file_exists('./uploads/donation/'.$file)){
                                                        $fileData=array('DonationId'=>$id,$key=>$file,'Size'=>filesize('./uploads/donation/'.$file));
                                                        $this->modelbasic->_insert('donation'.strtolower($key),$fileData);
                                                        $i++;
                                                      }
                                                    }
                                                }
                                            }

                                            if(!empty($multiselect)){
                                                foreach($multiselect as $key=>$selects){
                                                    if($sourceTypeArray[$key]== 2){
                                                        $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,valueReference,displayReference',array('module_id'=>'16','attributeName'=>$key),'row_array');
                                                        $this->modelbasic->_delete('donation'.strtolower($attributeDetails['tableReference']),array('DonationId'=>$id));
                                                        if(!empty($selects)){
                                                            foreach($selects as $select){

                                                                if(!empty($attributeDetails)){
                                                                    $relation_id=$this->modelbasic->getValue($attributeDetails['tableReference'],$attributeDetails['valueReference'],array($attributeDetails['displayReference']=>$select));
                                                                }
                                                                if(isset($relation_id) && $relation_id !=""){
                                                                    $selectData=array('DonationId'=>$id,$attributeDetails['valueReference']=>$relation_id);
                                                                    $this->modelbasic->_insert('donation'.strtolower($attributeDetails['tableReference']),$selectData);
                                                                }
                                                            }
                                                        }
                                                    }else{
                                                        $this->modelbasic->_delete('donation'.strtolower($key),array('DonationId'=>$id));
                                                        if(!empty($selects)){
                                                            foreach($selects as $select){
                                                                $selectData=array('DonationId'=>$id,$key=>$select);
                                                                $this->modelbasic->_insert('donation'.strtolower($key),$selectData);
                                                            }
                                                        }
                                                    }
                                                }
                                            }
											                      if(!empty($multicheckbox)){
                                                foreach($multicheckbox as $key=>$checkboxes){
                                                if($sourceTypeArray[$key]== 2){
                                                    $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,displayReference,valueReference',array('module_id'=>'16','attributeName'=>$key),'row_array');
                                                    $this->modelbasic->_delete('donation'.strtolower($attributeDetails['tableReference']),array('DonationId'=>$id));
                                                    if(!empty($checkboxes)){
                                                        foreach($checkboxes as $checkbox){

                                                            if(!empty($attributeDetails) && $attributeDetails['tableReference']!=''){
                                                                $relation_id=$this->modelbasic->getValue($attributeDetails['tableReference'],$attributeDetails['valueReference'],array($attributeDetails['displayReference']=>$checkbox));
                                                                if(isset($relation_id) && $relation_id!=''){
                                                                    $checkBoxData=array('DonationId'=>$id,$attributeDetails['valueReference']=>$relation_id);
                                                                    $this->modelbasic->_insert('donation'.strtolower($attributeDetails['tableReference']),$checkBoxData);
                                                                }
                                                            }
                                                        }
                                                        }
                                                    }else{
                                                        $this->modelbasic->_delete('donation'.strtolower($key),array('DonationId'=>$id));
                                                        if(!empty($checkboxes)){
                                                            foreach($checkboxes as $checkbox){
                                                                $relation_id=$checkbox;
                                                                if(isset($relation_id) && $relation_id!=''){
                                                                    $checkBoxData=array('DonationId'=>$id,$key=>$relation_id);
                                                                    $this->modelbasic->_insert('donation'.strtolower($key),$checkBoxData);
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            $validationErrors[$fkey]=array();
                                                                                    }else{
                                            $errors=$this->form_validation->error_array();
                                            $validationErrors[$fkey]=$errors;
                                        }
                                                                    }
                                $i++;
                            }

                            if(empty($validationErrors)) {
                                 if(!$this->input->is_ajax_request()) {
                                     $this->session->set_flashdata('success', 'All excel data imported successfully');
                                     redirect('Donation');
                                 }
                                 $responseArray=array('status'=>'success','message'=>'All excel data imported successfully');
                            }elseif(isset($id) && $id > 0) {
                                 if(!$this->input->is_ajax_request()) {
                                     $this->session->set_flashdata('success', 'Some excel data imported successfully');
                                     redirect('Donation');
                                 }
                                 $responseArray=array('status'=>'success','message'=>'Some excel data imported successfully','validationErrors'=>$validationErrors);
                            }else{
                                if(!$this->input->is_ajax_request()) {
                                    $this->session->set_flashdata('error', 'Couldn\'t import any record');
                                    redirect('Donation');
                                }
                                $responseArray=array('status'=>'fail','message'=>'Couldn\'t import any record','validationErrors'=>$validationErrors);
                            }
                        }
                        else
                        {
                            if(!$this->input->is_ajax_request()) {
                                $this->session->set_flashdata('error', 'No data to process');
                                redirect('Donation');
                            }
                            $responseArray=array('status'=>'fail','message'=>'No data to process');
                        }
                    }catch (Exception $e) {
                        $data=array('status'=>'fail','message'=>'Something went wrong please try again');
                        $ajaxData['ajax']=json_encode($data);
                        $this->load->view('ajax_view',$ajaxData);
                    }
                }

                $data['ajax']=json_encode($responseArray);
                $this->load->view('ajax_view',$data);
        }
    }

    public function bulkImageImporter(){
        $files = array();
        if(!empty($_FILES['bulkImageImporter'])){
            if(!is_dir('./uploads/donation/')){
                mkdir('./uploads/donation/', 0777, TRUE);
            }
            $countfiles = count($_FILES['bulkImageImporter']);
            for($i=0;$i<$countfiles;$i++){
                if(!empty($_FILES['bulkImageImporter']['name'][$i])){
                    $_FILES['file']['name'] = $_FILES['bulkImageImporter']['name'][$i];
                    $_FILES['file']['type'] = $_FILES['bulkImageImporter']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['bulkImageImporter']['tmp_name'][$i];
                    $_FILES['file']['error'] = $_FILES['bulkImageImporter']['error'][$i];
                    $_FILES['file']['size'] = $_FILES['bulkImageImporter']['size'][$i];
                    // Set preference
                    $config['upload_path'] = './uploads/donation/';
                    $config['file_name'] = $_FILES['bulkImageImporter']['name'][$i];
                    $config['allowed_types'] = '*';
                    $this->load->library('upload',$config);
                    if($this->upload->do_upload('file')){
                        $uploadData = $this->upload->data();
                        $filename = $uploadData['file_name'];
                        $findFileType=explode("/",$uploadData['file_type']);
                        if(!empty($findFileType)){
                            if($findFileType[0]=='image'){
                                if(!is_dir('./uploads/donation/small_thumbs/')){
                                    mkdir('./uploads/donation/small_thumbs/', 0777, TRUE);
                                }

                                
                                $config['source_image'] = './uploads/donation/'.$filename ;
                                $config['new_image'] = './uploads/donation/small_thumbs/'.$filename ;
                                $config['create_thumb'] = FALSE;
                                $config['maintain_ratio'] = TRUE;
                                $config['width'] = 100;
                                $this->image_lib->initialize($config);
                                $this->image_lib->resize();
                                $this->image_lib->clear();
                            }
                        }
                        $files[]=array('filename'=>$filename);
                    }
                }
            }

            if(!empty($_FILES['bulkImageImporter']['name'][0])){
                $fileErrors= $this->upload->display_errors('', '');
                print_r($fileErrors);
            }

            $newResponseArray=array();
            if(!empty($files)){
                foreach($files as $file){
                    $newResponseArray['initialPreview'][] = base_url().'uploads/donation/'.$file['filename'];
                    $filesize=0;
                    if($file['filename'] != '' && file_exists('./uploads/donation/'.$file['filename'])){
                        $filesize=filesize('./uploads/donation/'.$file['filename']);
                    }
                    $newResponseArray['initialPreviewConfig'][] = array('caption'=>$file['filename'],'size'=>$filesize,'key'=>$file['filename'],'url'=> base_url().'Donation/deleteFileByName');
                }
            }else{
                $newResponseArray['initialPreviewConfig']=array();
                $newResponseArray['initialPreview']=array();
            }

            if(!$this->input->is_ajax_request()){
                $this->session->set_flashdata('success', 'files updated successfully');
                redirect('Donation');
            }

            $data['ajax']=json_encode($newResponseArray);
            $this->load->view('ajax_view',$data);
        }
    }

    public function regex_check($str,$attributeName){
        $rule=$_POST[$attributeName.'_regex'];
        if($str == ''){
            return TRUE;
        }else{
            if (!preg_match('/'.$rule.'/', $str))
            {
                $this->form_validation->set_message('regex_check', 'The %s field is not valid!');
                return FALSE;
            }
            else
            {
                return TRUE;
            }
        }
    }
}
