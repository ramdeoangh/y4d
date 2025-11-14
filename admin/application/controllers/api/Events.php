<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class Events extends REST_Controller{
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
    	$_POST['columns']='events.EventsId,events.Name,events.EventImage,events.City,events.StartDate,events.EndDate,events.StartTime,events.EndTime,events.Description,events.Images,events.status,events.created';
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
    	$result=$this->modelbasic->run_query('events', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('EventsId') !=''){
			$id=$this->post('EventsId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('Name', 'Name', 'required');
                			                			$this->form_validation->set_rules('City', 'City', 'required');
                			                			$this->form_validation->set_rules('Description', 'Description', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('Name',TRUE) !=''){
            				$data['Name']=$this->input->post('Name',TRUE);
            			}
            					            	if(!empty($_FILES['EventImage'])){
		                	if(!is_dir('./uploads/events/')){
		                    	mkdir('./uploads/events/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['EventImage']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['EventImage']['name'][0] =='')){
		                				    						$message=array('statusMessage'=>'error','errorFields'=>array(array("EventImage"=>"Event Image is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                					                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['EventImage']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['EventImage']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['EventImage']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['EventImage']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['EventImage']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['EventImage']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/events/';
			                        $config['allowed_types'] = '*';
			                        			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('jpg,jpeg,png'));
			                                $config['allowed_types'] = $allowed_types;
			                            	                        			$config['file_name'] = $_FILES['EventImage']['name'][$i];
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
                                    			if(!is_dir('./uploads/events/small_thumbs/')){
                                        			mkdir('./uploads/events/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/events/thumbs/')){
			                                            mkdir('./uploads/events/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(350, 250,'./uploads/events/'.$filename, './uploads/events/thumbs/'.$filename,80,250,350);
                                        						                                    $config['source_image'] = './uploads/events/'.$filename ;
			                                    $config['new_image'] = './uploads/events/small_thumbs/'.$filename ;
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
                                			$data['EventImage']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('events','EventImage',array('EventsId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/events/'.$fileName)){
                                       					unlink('./uploads/events/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['EventImage'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['EventImage']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['EventImage'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				    					if($this->input->post('City',TRUE) !=''){
            				$data['City']=$this->input->post('City',TRUE);
            			}
            			    					if($this->input->post('StartDate',TRUE) !=''){
            				$data['StartDate']= date("Y-m-d", strtotime($this->input->post('StartDate',TRUE)));
            			}
            			    					if($this->input->post('EndDate',TRUE) !=''){
            				$data['EndDate']= date("Y-m-d", strtotime($this->input->post('EndDate',TRUE)));
            			}
            			    					if($this->input->post('StartTime',TRUE) !=''){
            				$data['StartTime']= date("H:i", strtotime($this->input->post('StartTime',TRUE)));
            			}
            			    					if($this->input->post('EndTime',TRUE) !=''){
            				$data['EndTime']= date("H:i", strtotime($this->input->post('EndTime',TRUE)));
            			}
            					    			if($this->input->post('Description',TRUE) !=''){
		            		$data['Description']=$this->input->post('Description',FALSE);
		            	}
		            			            	if(!empty($_FILES['Images'])){
		                	if(!is_dir('./uploads/events/')){
		                    	mkdir('./uploads/events/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['Images']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['Images']['name'][0] =='')){
		                				                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['Images']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['Images']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['Images']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['Images']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['Images']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['Images']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/events/';
			                        $config['allowed_types'] = '*';
			                        			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('png,jpg,jpeg'));
			                                $config['allowed_types'] = $allowed_types;
			                            	                        			$config['file_name'] = $_FILES['Images']['name'][$i];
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
                                    			if(!is_dir('./uploads/events/small_thumbs/')){
                                        			mkdir('./uploads/events/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/events/thumbs/')){
			                                            mkdir('./uploads/events/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(350, 250,'./uploads/events/'.$filename, './uploads/events/thumbs/'.$filename,80,250,350);
                                        						                                    $config['source_image'] = './uploads/events/'.$filename ;
			                                    $config['new_image'] = './uploads/events/small_thumbs/'.$filename ;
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
                                			$data['Images']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('events','Images',array('EventsId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/events/'.$fileName)){
                                       					unlink('./uploads/events/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['Images'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['Images']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['Images'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('events','EventsId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('events',$data);
            }
            if($id > 0){
            	            		if(!empty($files)){
              			foreach($files as $key=>$attributeFiles){
                			$newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 9,'attributeName'=>$key),'row_array');
                			$i=0;
                			if(!empty($attributeFiles)){
                  				$res=$this->modelbasic->_delete('events'.strtolower($newAttributes['attributeName']),array('EventsId'=>$id));
                  				foreach($attributeFiles as $file){
                      				$fileData=array('EventsId'=>$id,$newAttributes['attributeName']=>$file,'Size'=>filesize('./uploads/events/'.$file));
                      				$this->modelbasic->_insert('events'.strtolower($newAttributes['attributeName']),$fileData);
                      				$i++;
                  				}
                			}
              			}
            		}
            			            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Events updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Events inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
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
		if($this->post('EventsId') !=''){
			$id=$this->post('EventsId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("EventsId"=>"EventsId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('EventsId',$id);
        $res=$this->db->delete("events");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}