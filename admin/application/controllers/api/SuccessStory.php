<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class SuccessStory extends REST_Controller{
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
    	$_POST['columns']='successstory.SuccessStoryId,successstory.TitleOfTheStory,successstory.FocusAreaOrSdgGoal,successstory.NameOfTheProject,successstory.DisplayImage,successstory.FinancialYear,successstory.Location,successstory.BeneficiaryDetails,successstory.Before,successstory.After,successstory.YDInterventionAndMethodology,successstory.PreviewImages,successstory.status,successstory.created';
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
    	$result=$this->modelbasic->run_query('successstory', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('SuccessStoryId') !=''){
			$id=$this->post('SuccessStoryId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('TitleOfTheStory', 'Title of the Story', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('TitleOfTheStory',TRUE) !=''){
            				$data['TitleOfTheStory']=$this->input->post('TitleOfTheStory',TRUE);
            			}
            			    					if($this->input->post('FocusAreaOrSdgGoal',TRUE) !=''){
            				$data['FocusAreaOrSdgGoal']=$this->input->post('FocusAreaOrSdgGoal',TRUE);
            			}
            			    					if($this->input->post('NameOfTheProject',TRUE) !=''){
            				$data['NameOfTheProject']=$this->input->post('NameOfTheProject',TRUE);
            			}
            					            	if(!empty($_FILES['DisplayImage'])){
		                	if(!is_dir('./uploads/successstory/')){
		                    	mkdir('./uploads/successstory/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['DisplayImage']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['DisplayImage']['name'][0] =='')){
		                				    						$message=array('statusMessage'=>'error','errorFields'=>array(array("DisplayImage"=>"Display Image is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                					                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['DisplayImage']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['DisplayImage']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['DisplayImage']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['DisplayImage']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['DisplayImage']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['DisplayImage']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/successstory/';
			                        $config['allowed_types'] = '*';
			                        			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('jpg,jpeg,png'));
			                                $config['allowed_types'] = $allowed_types;
			                            	                        			$config['file_name'] = $_FILES['DisplayImage']['name'][$i];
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
                                    			if(!is_dir('./uploads/successstory/small_thumbs/')){
                                        			mkdir('./uploads/successstory/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/successstory/thumbs/')){
			                                            mkdir('./uploads/successstory/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(400, 300,'./uploads/successstory/'.$filename, './uploads/successstory/thumbs/'.$filename,80,300,400);
                                        						                                    $config['source_image'] = './uploads/successstory/'.$filename ;
			                                    $config['new_image'] = './uploads/successstory/small_thumbs/'.$filename ;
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
                                			$data['DisplayImage']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('successstory','DisplayImage',array('SuccessStoryId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/successstory/'.$fileName)){
                                       					unlink('./uploads/successstory/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['DisplayImage'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['DisplayImage']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['DisplayImage'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				    					if($this->input->post('FinancialYear',TRUE) !=''){
            				$data['FinancialYear']=$this->input->post('FinancialYear',TRUE);
            			}
            			    					if($this->input->post('Location',TRUE) !=''){
            				$data['Location']=$this->input->post('Location',TRUE);
            			}
            			    					if($this->input->post('BeneficiaryDetails',TRUE) !=''){
            				$data['BeneficiaryDetails']=$this->input->post('BeneficiaryDetails',TRUE);
            			}
            			    					if($this->input->post('Before',TRUE) !=''){
            				$data['Before']=$this->input->post('Before',TRUE);
            			}
            			    					if($this->input->post('After',TRUE) !=''){
            				$data['After']=$this->input->post('After',TRUE);
            			}
            			    					if($this->input->post('YDInterventionAndMethodology',TRUE) !=''){
            				$data['YDInterventionAndMethodology']=$this->input->post('YDInterventionAndMethodology',TRUE);
            			}
            					            	if(!empty($_FILES['PreviewImages'])){
		                	if(!is_dir('./uploads/successstory/')){
		                    	mkdir('./uploads/successstory/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['PreviewImages']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['PreviewImages']['name'][0] =='')){
		                				                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['PreviewImages']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['PreviewImages']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['PreviewImages']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['PreviewImages']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['PreviewImages']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['PreviewImages']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/successstory/';
			                        $config['allowed_types'] = '*';
			                        			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('jpg,png,jpeg'));
			                                $config['allowed_types'] = $allowed_types;
			                            	                        			$config['file_name'] = $_FILES['PreviewImages']['name'][$i];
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
                                    			if(!is_dir('./uploads/successstory/small_thumbs/')){
                                        			mkdir('./uploads/successstory/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/successstory/thumbs/')){
			                                            mkdir('./uploads/successstory/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(400, 300,'./uploads/successstory/'.$filename, './uploads/successstory/thumbs/'.$filename,80,300,400);
                                        						                                    $config['source_image'] = './uploads/successstory/'.$filename ;
			                                    $config['new_image'] = './uploads/successstory/small_thumbs/'.$filename ;
			                                    $config['create_thumb'] = FALSE;
			                                    $config['maintain_ratio'] = TRUE;
			                                    $config['width'] = 100;
			                                    $this->image_lib->initialize($config);
			                                    $this->image_lib->resize();
			                                    $this->image_lib->clear();
			                                }
                            			}
                            			// Initialize array
                            			$fileSelectionType=2;
                            			if($fileSelectionType == 1){
                                			$data['PreviewImages']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('successstory','PreviewImages',array('SuccessStoryId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/successstory/'.$fileName)){
                                       					unlink('./uploads/successstory/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['PreviewImages'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['PreviewImages']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['PreviewImages'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('successstory','SuccessStoryId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('successstory',$data);
            }
            if($id > 0){
            	            		if(!empty($files)){
              			foreach($files as $key=>$attributeFiles){
                			$newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 13,'attributeName'=>$key),'row_array');
                			$i=0;
                			if(!empty($attributeFiles)){
                  				$res=$this->modelbasic->_delete('successstory'.strtolower($newAttributes['attributeName']),array('SuccessStoryId'=>$id));
                  				foreach($attributeFiles as $file){
                      				$fileData=array('SuccessStoryId'=>$id,$newAttributes['attributeName']=>$file,'Size'=>filesize('./uploads/successstory/'.$file));
                      				$this->modelbasic->_insert('successstory'.strtolower($newAttributes['attributeName']),$fileData);
                      				$i++;
                  				}
                			}
              			}
            		}
            			            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Success Story updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Success Story inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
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
		if($this->post('SuccessStoryId') !=''){
			$id=$this->post('SuccessStoryId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("SuccessStoryId"=>"SuccessStoryId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('SuccessStoryId',$id);
        $res=$this->db->delete("successstory");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}