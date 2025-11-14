<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class Testimonial extends REST_Controller{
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
    	$_POST['columns']='testimonial.TestimonialId,testimonial.Name,testimonial.Designation,testimonial.Testimonial,testimonial.Image,testimonial.status,testimonial.created';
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
    	$result=$this->modelbasic->run_query('testimonial', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('TestimonialId') !=''){
			$id=$this->post('TestimonialId');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	                    			$this->form_validation->set_rules('Name', 'Name', 'required');
                			                			$this->form_validation->set_rules('Testimonial', 'Testimonial', 'required');
                			            if($this->form_validation->run()){
    			            $data=array();
            $fileErrors=array();
    		    					if($this->input->post('Name',TRUE) !=''){
            				$data['Name']=$this->input->post('Name',TRUE);
            			}
            			    					if($this->input->post('Designation',TRUE) !=''){
            				$data['Designation']=$this->input->post('Designation',TRUE);
            			}
            			    					if($this->input->post('Testimonial',TRUE) !=''){
            				$data['Testimonial']=$this->input->post('Testimonial',TRUE);
            			}
            					            	if(!empty($_FILES['Image'])){
		                	if(!is_dir('./uploads/testimonial/')){
		                    	mkdir('./uploads/testimonial/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['Image']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['Image']['name'][0] =='')){
		                				    						$message=array('statusMessage'=>'error','errorFields'=>array(array("Image"=>"Image is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                					                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['Image']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['Image']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['Image']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['Image']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['Image']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['Image']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/testimonial/';
			                        $config['allowed_types'] = '*';
			                                                			$config['file_name'] = $_FILES['Image']['name'][$i];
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
                                    			if(!is_dir('./uploads/testimonial/small_thumbs/')){
                                        			mkdir('./uploads/testimonial/small_thumbs/', 0777, TRUE);
                                    			}
                                    						                                        if(!is_dir('./uploads/testimonial/thumbs/')){
			                                            mkdir('./uploads/testimonial/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(200, 200,'./uploads/testimonial/'.$filename, './uploads/testimonial/thumbs/'.$filename,80,200,200);
                                        						                                    $config['source_image'] = './uploads/testimonial/'.$filename ;
			                                    $config['new_image'] = './uploads/testimonial/small_thumbs/'.$filename ;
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
                                			$data['Image']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('testimonial','Image',array('TestimonialId'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/testimonial/'.$fileName)){
                                       					unlink('./uploads/testimonial/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['Image'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['Image']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['Image'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('testimonial','TestimonialId',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('testimonial',$data);
            }
            if($id > 0){
            	            		if(!empty($files)){
              			foreach($files as $key=>$attributeFiles){
                			$newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => 8,'attributeName'=>$key),'row_array');
                			$i=0;
                			if(!empty($attributeFiles)){
                  				$res=$this->modelbasic->_delete('testimonial'.strtolower($newAttributes['attributeName']),array('TestimonialId'=>$id));
                  				foreach($attributeFiles as $file){
                      				$fileData=array('TestimonialId'=>$id,$newAttributes['attributeName']=>$file,'Size'=>filesize('./uploads/testimonial/'.$file));
                      				$this->modelbasic->_insert('testimonial'.strtolower($newAttributes['attributeName']),$fileData);
                      				$i++;
                  				}
                			}
              			}
            		}
            			            	            	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'Testimonial updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'Testimonial inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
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
		if($this->post('TestimonialId') !=''){
			$id=$this->post('TestimonialId');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("TestimonialId"=>"TestimonialId is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('TestimonialId',$id);
        $res=$this->db->delete("testimonial");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}