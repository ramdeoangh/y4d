<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class Newsletter extends REST_Controller{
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
    	$_POST['columns']='newsletter.NewsletterId,newsletter.Name,newsletter.PdfFile,newsletter.PreviewImage,newsletter.status,newsletter.created';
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
    	$result=$this->modelbasic->run_query('newsletter', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('NewsletterId') !=''){
			$id=$this->post('NewsletterId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('Name', 'Name', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('Name',TRUE) !=''){
            				$data['Name']=$this->input->post('Name',TRUE);
            			}
            					            	if(!empty($_FILES['PdfFile'])){
		                	if(!is_dir('./uploads/newsletter/')){
		                    	mkdir('./uploads/newsletter/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['PdfFile']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['PdfFile']['name'][0] =='')){
		                				    						$message=array('statusMessage'=>'error','errorFields'=>array(array("PdfFile"=>"PDF File is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                					                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['PdfFile']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['PdfFile']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['PdfFile']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['PdfFile']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['PdfFile']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['PdfFile']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/newsletter/';
			                        $config['allowed_types'] = '*';
			                        			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('pdf'));
			                                $config['allowed_types'] = $allowed_types;
			                            	                        			$config['file_name'] = $_FILES['PdfFile']['name'][$i];
                        			$config['file_ext_tolower'] = true;
                        			//Load upload library
                        			$this->load->library('upload',$config);
                        			// File upload
                        			if($this->upload->do_upload('file')){
                            			// Get data about the file
                            			$uploadData = $this->upload->data();
                            			$filename = $uploadData['file_name'];
                            			$findFileType=explode("/",$uploadData['file_type']);
                            			if(!empty($findFileType)){
                                			if($findFileType[0]=='image'){
                                    			if(!is_dir('./uploads/newsletter/small_thumbs/')){
                                        			mkdir('./uploads/newsletter/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                    $config['source_image'] = './uploads/newsletter/'.$filename ;
			                                    $config['new_image'] = './uploads/newsletter/small_thumbs/'.$filename ;
			                                    $config['create_thumb'] = FALSE;
			                                    $config['maintain_ratio'] = TRUE;
			                                    $config['width'] = 100;
			                                    $this->image_lib->initialize($config);
			                                    $this->image_lib->resize();
			                                    $this->image_lib->clear();
			                                }
                            			}
                            			// Initialize array
                            			$fileSelectionType=1;
                            			if($fileSelectionType == 1){
                                			$data['PdfFile']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('newsletter','PdfFile',array('NewsletterId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/newsletter/'.$fileName)){
                                       					unlink('./uploads/newsletter/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['PdfFile'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['PdfFile']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['PdfFile'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        						            	if(!empty($_FILES['PreviewImage'])){
		                	if(!is_dir('./uploads/newsletter/')){
		                    	mkdir('./uploads/newsletter/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['PreviewImage']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['PreviewImage']['name'][0] =='')){
		                				    						$message=array('statusMessage'=>'error','errorFields'=>array(array("PreviewImage"=>"Preview Image is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                					                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['PreviewImage']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['PreviewImage']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['PreviewImage']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['PreviewImage']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['PreviewImage']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['PreviewImage']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/newsletter/';
			                        $config['allowed_types'] = '*';
			                                                			$config['file_name'] = $_FILES['PreviewImage']['name'][$i];
                        			$config['file_ext_tolower'] = true;
                        			//Load upload library
                        			$this->load->library('upload',$config);
                        			// File upload
                        			if($this->upload->do_upload('file')){
                            			// Get data about the file
                            			$uploadData = $this->upload->data();
                            			$filename = $uploadData['file_name'];
                            			$findFileType=explode("/",$uploadData['file_type']);
                            			if(!empty($findFileType)){
                                			if($findFileType[0]=='image'){
                                    			if(!is_dir('./uploads/newsletter/small_thumbs/')){
                                        			mkdir('./uploads/newsletter/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/newsletter/thumbs/')){
			                                            mkdir('./uploads/newsletter/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(400, 300,'./uploads/newsletter/'.$filename, './uploads/newsletter/thumbs/'.$filename,80,300,400);
                                        						                                    $config['source_image'] = './uploads/newsletter/'.$filename ;
			                                    $config['new_image'] = './uploads/newsletter/small_thumbs/'.$filename ;
			                                    $config['create_thumb'] = FALSE;
			                                    $config['maintain_ratio'] = TRUE;
			                                    $config['width'] = 100;
			                                    $this->image_lib->initialize($config);
			                                    $this->image_lib->resize();
			                                    $this->image_lib->clear();
			                                }
                            			}
                            			// Initialize array
                            			$fileSelectionType=1;
                            			if($fileSelectionType == 1){
                                			$data['PreviewImage']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('newsletter','PreviewImage',array('NewsletterId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/newsletter/'.$fileName)){
                                       					unlink('./uploads/newsletter/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['PreviewImage'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['PreviewImage']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['PreviewImage'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('newsletter','NewsletterId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('newsletter',$data);
            }
            if($id > 0){
            	            		if(!empty($files)){
              			foreach($files as $key=>$attributeFiles){
                			$newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 12,'attributeName'=>$key),'row_array');
                			$i=0;
                			if(!empty($attributeFiles)){
                  				$res=$this->modelbasic->_delete('newsletter'.strtolower($newAttributes['attributeName']),array('NewsletterId'=>$id));
                  				foreach($attributeFiles as $file){
                      				$fileData=array('NewsletterId'=>$id,$newAttributes['attributeName']=>$file,'Size'=>filesize('./uploads/newsletter/'.$file));
                      				$this->modelbasic->_insert('newsletter'.strtolower($newAttributes['attributeName']),$fileData);
                      				$i++;
                  				}
                			}
              			}
            		}
            			            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Newsletter updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Newsletter inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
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
		if($this->post('NewsletterId') !=''){
			$id=$this->post('NewsletterId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("NewsletterId"=>"NewsletterId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('NewsletterId',$id);
        $res=$this->db->delete("newsletter");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}