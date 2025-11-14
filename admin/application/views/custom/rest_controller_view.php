defined('BASEPATH') OR exit('No direct script access allowed');

use Restserver\Libraries\REST_Controller;
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';
class <?php echo ucfirst($moduleCode)?> extends REST_Controller{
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
        <?php
    	$isJoinExists = array();
    	$column = strtolower($moduleCode) . '.' . $moduleCode . 'Id';
    	$select = strtolower($moduleCode) . '.' . $moduleCode . 'Id';
    	$join_array = 'array(';
    	if (!empty($attributes)) {
    		$i = 0;
    		foreach ($attributes as $value) {
    			if ($value['dataType'] == 11 && $value['sourceType'] == 2) {
    				if ($i == 0) {
    					//$column = strtolower($moduleCode) . '.' . $value['valueReference'];
    					//$select = strtolower($moduleCode) . '.' . $value['valueReference'];
    				}
    				if (!in_array($value['tableReference'], $isJoinExists)) {
    					$join_array .= 'array("' . $value['tableReference'] . '","(' . $value['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $value['attributeName'] . ')"),';
    					$isJoinExists[$i] = $value['tableReference'];
    				} else {
    					$searchString = '';
    					$replaceString = '';
    					$k = 0;
    					$isMulitple = 0;
    					foreach ($isJoinExists as $key => $source) {
    						if ($source == $value['tableReference']) {
    							if ($k == 0) {
    								$searchString .= 'array("' . $attributes[$key]['tableReference'] . '","(' . $attributes[$key]['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $attributes[$key]['attributeName'];
    								$replaceString .= 'array("' . $attributes[$key]['tableReference'] . '","(' . $attributes[$key]['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $attributes[$key]['attributeName'];
    								if (count($isJoinExists) == 1) {
    									$replaceString .= ' AND ' . $value['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $value['attributeName'];
    								}
    							} else {
    								$searchString .= ' AND ' . $attributes[$key]['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $attributes[$key]['attributeName'];
    								$replaceString .= ' AND ' . $attributes[$key]['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $attributes[$key]['attributeName'];
    								$isMulitple = 1;
    							}
    							$k++;
    						}

    					}
    					if ($searchString != '' && $replaceString != '' && $isMulitple) {
    						$replaceString .= ' AND ' . $value['tableReference'] . '.' . $value['valueReference'] . '=' . strtolower($moduleCode) . '.' . $value['attributeName'];
    					}
    					$searchString .= ')"),';
    					$replaceString .= ')"),';
    					$join_array = str_replace($searchString, $replaceString, $join_array);
    					$isJoinExists[$i] = $value['tableReference'];
    				}
    				$select .= ',' . $value['tableReference'] . '.' . $value['displayReference'];
    				$column .= ',' . $value['tableReference'] . '.' . $value['displayReference'];
    			} else {
    				if ($value['dataType'] != 15 && $value['dataType'] != 10) {
    					$select .= ',' . strtolower($moduleCode) . '.' . $value['attributeName'];
    					$column .= ',' . strtolower($moduleCode) . '.' . $value['attributeName'];
    				}
    			}
    			$i++;
    		}
    	}
    	$join_array .= ');';
    	echo '$join_array=' . $join_array;
    	?>

    	$_POST['columns']='<?php echo $column; ?>,<?php echo strtolower($moduleCode); ?>.status,<?php echo strtolower($moduleCode); ?>.created';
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
    	$result=$this->modelbasic->run_query('<?php echo strtolower($moduleCode); ?>', $requestData, $columns, $selectColumns, '', '', $condition, $join_array);
    	$message = array('statusMessage'=>'done','statusCode'=>200,'responseData'=>$result);
    	$this->response($message, REST_Controller::HTTP_OK);
    }
	function addedit_post(){
		if($this->post('<?php echo $moduleCode; ?>Id') !=''){
			$id=$this->post('<?php echo $moduleCode; ?>Id');
		}else{
            $id=0;
        }
		$_POST=$this->post();
	    <?php
	    $rule = 0;
	    if (!empty($attributes)) {
	    	foreach ($attributes as $value) {
	    		$validationRules = $value['validationRules'];
	    		if (!empty($validationRules) && $value['dataType'] != 14) {
	    			$validationRuleString = '';
	    			$editUnique = '';
	    			foreach ($validationRules as $validationRule => $validationRuleValue) {
	    				if ($validationRuleValue == '' && $validationRule != 'is_unique') {
	    					if ($validationRuleString == '') {
	    						$validationRuleString .= $validationRule;
	    					} else {
	    						$validationRuleString .= '|' . $validationRule;
	    					}
	    				} else {
	    					if ($validationRule == 'callback_regex_check') {
								?>
	                    		$_POST['<?php echo $value['attributeName'] . '_regex'; ?>']='<?php echo $validationRuleValue; ?>';
	                    		<?php
	    						$validationRuleValue = $value['attributeName'];
	    					}
	    					if ($validationRule == 'is_unique') {
	    						if ($validationRuleValue == '') {
	    							$validationRuleValue = strtolower($moduleCode) . '.' . $value['attributeName'];
	    						} else {
	    							$validationRuleValue = strtolower($moduleCode) . '.' . $validationRuleValue;
	    						}
	    						$editUnique = $validationRule . '[' . $validationRuleValue . ']';
	    					}
	    					if ($validationRuleString == '') {
	    						$validationRuleString .= $validationRule . '[' . $validationRuleValue . ']';
	    					} else {
	    						$validationRuleString .= '|' . $validationRule . '[' . $validationRuleValue . ']';
	    					}
	    				}
    				}
    				if ($validationRuleString != '') {
    					$rule = 1;
    					if ($editUnique != '') {
    						?>
            				if($id > 0){
            					<?php
    							$editValidationRuleString = str_replace($editUnique, '', $validationRuleString);
    							if ($value['dataType'] != 9) {
    								?>
            						$this->form_validation->set_rules('<?php echo $value['attributeName'] ?>', '<?php echo $value['displayName'] ?>', '<?php echo trim($editValidationRuleString, '|'); ?>');
                        			<?php 
                        		}
                        		?>
            				}else{
                				$this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15 || $value['dataType'] == 10) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
            				}
            			<?php
    					} else {
							?>
                			$this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15 || $value['dataType'] == 10) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
                			<?php
    					}
					}
				}
    		}
    	}
    	if ($rule) {
    		?>
            if($this->form_validation->run()){
    			<?php
    		}
    		?>
            $data=array();
            $fileErrors=array();
    		<?php
    		$fileExists = 0;
    		$multiselectExists = 0;
    		$multiCheckBoxExists = 0;
    		$files = array();
		    if (!empty($attributes)) {
		    	foreach ($attributes as $value) {
		    		if ($value['dataType'] == 6) {
		    			?>
		    			if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
		            		$data['<?php echo $value['attributeName'] ?>']=date('Y-m-d h:i:s',strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
		            	}
		            	<?php
		    		} elseif ($value['dataType'] == 9) {
		    			?>
		                if($id == 0){
		                	if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
		                    	$data['<?php echo $value['attributeName'] ?>']=md5($this->input->post('<?php echo $value['attributeName'] ?>',TRUE));
		                    }
		                }
		            	<?php
		    		} elseif ($value['dataType'] == 5) {
		    			?>
		    			if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
		            		$data['<?php echo $value['attributeName'] ?>']=$this->input->post('<?php echo $value['attributeName'] ?>',FALSE);
		            	}
		            	<?php
	    			} elseif ($value['dataType'] == 17) {
		    			?>
		            	if($this->input->post('<?php echo $value['attributeName'] ?>')=='on'){
		                	$data['<?php echo $value['attributeName'] ?>']=1;
		            	}else{
		                	$data['<?php echo $value['attributeName'] ?>']=0;
		            	}
		            	<?php
		    		} elseif ($value['dataType'] == 14) {
		    			if(!empty($_FILES['attributeName'])){ 
                            if($value['fileSelectionType']==1){ ?>
    		    				$restFileName=$_FILES['<?php echo $value['attributeName'] ?>']['name'];
    		    				unset($_FILES['<?php echo $value['attributeName'] ?>']['name']);
    		    				$_FILES['<?php echo $value['attributeName'] ?>']['name'][]=$restFileName;

    		    				$restFileType=$_FILES['<?php echo $value['attributeName'] ?>']['type'];
    		    				unset($_FILES['<?php echo $value['attributeName'] ?>']['type']);
    		    				$_FILES['<?php echo $value['attributeName'] ?>']['type'][]=$restFileType;

    		    				$restFileTempName=$_FILES['<?php echo $value['attributeName'] ?>']['tmp_name'];
    		    				unset($_FILES['<?php echo $value['attributeName'] ?>']['tmp_name']);
    		    				$_FILES['<?php echo $value['attributeName'] ?>']['tmp_name'][]=$restFileTempName;

    		    				$restFileError=$_FILES['<?php echo $value['attributeName'] ?>']['error'];
    		    				unset($_FILES['<?php echo $value['attributeName'] ?>']['error']);
    		    				$_FILES['<?php echo $value['attributeName'] ?>']['error'][]=$restFileError;

    		    				$restFileSize=$_FILES['<?php echo $value['attributeName'] ?>']['size'];
    		    				unset($_FILES['<?php echo $value['attributeName'] ?>']['size']);
    		    				$_FILES['<?php echo $value['attributeName'] ?>']['size'][]=$restFileSize;
    		    			<?php } 
                        }
		    			$fileExists = 1;
		    			?>
		            	if(!empty($_FILES['<?php echo $value['attributeName'] ?>'])){
		                	if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/')){
		                    	mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/', 0777, TRUE);
		                	}
		                	// Count total files
		                	$countfiles = count($_FILES['<?php echo $value['attributeName'] ?>']);
		                	// Looping all files
		                	if(($id =='') && ($countfiles==0 || $_FILES['<?php echo $value['attributeName'] ?>']['name'][0] =='')){
		                		<?php
		    					if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {
		    						?>
		    						$message=array('statusMessage'=>'error','errorFields'=>array(array("<?php echo $value['attributeName'] ?>"=>"<?php echo $value['displayName'] ?> is required.")),'statusCode'=>0);
		    						$this->response($message, REST_Controller::HTTP_OK);
		                			<?php 
		                		}
		                		?>
		                	}
			                for($i=0;$i<$countfiles;$i++){
			                    if(!empty($_FILES['<?php echo $value['attributeName'] ?>']['name'][$i])){
			                        // Define new $_FILES array - $_FILES['file']
			                        $_FILES['file']['name'] = $_FILES['<?php echo $value['attributeName'] ?>']['name'][$i];
			                        $_FILES['file']['type'] = $_FILES['<?php echo $value['attributeName'] ?>']['type'][$i];
			                        $_FILES['file']['tmp_name'] = $_FILES['<?php echo $value['attributeName'] ?>']['tmp_name'][$i];
			                        $_FILES['file']['error'] = $_FILES['<?php echo $value['attributeName'] ?>']['error'][$i];
			                        $_FILES['file']['size'] = $_FILES['<?php echo $value['attributeName'] ?>']['size'][$i];
			                        // Set preference
			                        $config['upload_path'] = './uploads/<?php echo strtolower($moduleCode); ?>/';
			                        $config['allowed_types'] = '*';
			                        <?php
			    					if (!empty($value['validationRules'])) {
			    						if (isset($value['validationRules']['allowed_extensions'])) {
			    							?>
			                                $allowed_types=preg_replace('/[ ,]+/', '|', trim('<?php echo $value['validationRules']['allowed_extensions']; ?>'));
			                                $config['allowed_types'] = $allowed_types;
			                            	<?php
			    						}
			    						if (isset($value['validationRules']['max_size']) && $value['validationRules']['max_size'] > 0) {
			    							?>
			                                $max_size=intval(<?php echo $value['validationRules']['max_size']; ?>)*1000;
			                                $config['max_size'] = $max_size; // max_size in kb
			                            	<?php
			    						}
			    						if (isset($value['validationRules']['max_height']) && $value['validationRules']['max_height'] > 0) {
			    							?>
			                                $config['max_height'] = <?php echo $value['validationRules']['max_height']; ?>;
			                            	<?php
			    						}
			    						if (isset($value['validationRules']['max_width']) && $value['validationRules']['max_width'] > 0) {
			    							?>
			                                $config['max_width'] = <?php echo $value['validationRules']['max_width']; ?>;
			                            	<?php
			    						}
			    					}
			    					?>
                        			$config['file_name'] = $_FILES['<?php echo $value['attributeName'] ?>']['name'][$i];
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
                                    			if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/small_thumbs/')){
                                        			mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/small_thumbs/', 0777, TRUE);
                                    			}
                                    			<?php 
                                    			if ($value['createThumb'] == 1) {
    												?>
			                                        if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/thumbs/')){
			                                            mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/thumbs/', 0777, TRUE);
			                                        }
                                        			$this->modelbasic->ImageCropMaster(<?php echo $value['thumbWidth']; ?>, <?php echo $value['thumbHeight']; ?>,'./uploads/<?php echo strtolower($moduleCode); ?>/'.$filename, './uploads/<?php echo strtolower($moduleCode); ?>/thumbs/'.$filename,80,<?php echo $value['thumbHeight']; ?>,<?php echo $value['thumbWidth']; ?>);
                                        			<?php
    											}
    											?>
			                                    $config['source_image'] = './uploads/<?php echo strtolower($moduleCode); ?>/'.$filename ;
			                                    $config['new_image'] = './uploads/<?php echo strtolower($moduleCode); ?>/small_thumbs/'.$filename ;
			                                    $config['create_thumb'] = FALSE;
			                                    $config['maintain_ratio'] = TRUE;
			                                    $config['width'] = 100;
			                                    $this->image_lib->initialize($config);
			                                    $this->image_lib->resize();
			                                    $this->image_lib->clear();
			                                }
                            			}
                            			// Initialize array
                            			$fileSelectionType=<?php echo $value['fileSelectionType']; ?>;
                            			if($fileSelectionType == 1){
                                			$data['<?php echo $value['attributeName'] ?>']=$filename;
                                			if($id > 0){
                                    			$fileName=$this->modelbasic->getValue('<?php echo strtolower($moduleCode); ?>','<?php echo $value['attributeName'] ?>',array('<?php echo $moduleCode . 'Id'; ?>'=>$id));
                                    			if($fileName != ''){
                                        			if(file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$fileName)){
                                       					unlink('./uploads/<?php echo strtolower($moduleCode); ?>/'.$fileName);
                                        			}
                                    			}
                                			}
                            			}else{
                                			$files['<?php echo $value['attributeName'] ?>'][] = $filename;
                            			}
                        			}
                    			}
                			}
                			if(!empty($_FILES['<?php echo $value['attributeName'] ?>']['name'][0])){
                    			//$fileErrors['error'] = $this->upload->display_errors('', '');
                    			if($this->upload->display_errors() !=''){
                    				$fileErrors['<?php echo $value['attributeName'] ?>'] = $this->upload->display_errors();
                    			}                    			
                			}
            			}
        				<?php
    				} elseif ($value['dataType'] == 2) {
    					?>
    					if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
            				$data['<?php echo $value['attributeName'] ?>']= date("Y-m-d", strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
            			}
            			<?php
    				} elseif ($value['dataType'] == 10) {
    					$multiCheckBoxExists = 1;
    					?>
            			$multiCheckBoxValues['<?php echo $value['attributeName']; ?>']=$this->input->post('<?php echo $value['attributeName'] ?>[]',TRUE);
            			$multiCheckBox['<?php echo $value['attributeName']; ?>']='<?php echo $value['sourceType']; ?>';
            			<?php
    				} elseif ($value['dataType'] == 15) {
    					$multiselectExists = 1;
    					?>
            			$multiselect['<?php echo $value['attributeName']; ?>']=$this->input->post('<?php echo $value['attributeName'] ?>[]',TRUE);
            			$sourceType['<?php echo $value['attributeName']; ?>']='<?php echo $value['sourceType'] ?>';
        				<?php 
        			} elseif ($value['dataType'] == 18) {
    					?>
    					if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
            				$data['<?php echo $value['attributeName'] ?>']= date("H:i", strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
            			}
            			<?php
    				} else {
    					?>
    					if($this->input->post('<?php echo $value['attributeName'] ?>',TRUE) !=''){
            				$data['<?php echo $value['attributeName'] ?>']=$this->input->post('<?php echo $value['attributeName'] ?>',TRUE);
            			}
            			<?php
    				}
    			}
    		}
    		?>
            if($id > 0){
                $data['modified']=date('Y-m-d H:i:s');
                $updated=$this->modelbasic->_update_custom('<?php echo strtolower($moduleCode); ?>','<?php echo $moduleCode . 'Id'; ?>',$id,$data);
            }else{
                $data['created']=date('Y-m-d H:i:s');
                $data['modified']=date('Y-m-d H:i:s');
                $userId=0;
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>',$data);
            }
            if($id > 0){
            	<?php 
            	if ($fileExists) {
					?>
            		if(!empty($files)){
              			foreach($files as $key=>$attributeFiles){
                			$newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
                			$i=0;
                			if(!empty($attributeFiles)){
                  				$res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),array('<?php echo $moduleCode; ?>Id'=>$id));
                  				foreach($attributeFiles as $file){
                      				$fileData=array('<?php echo $moduleCode; ?>Id'=>$id,$newAttributes['attributeName']=>$file,'Size'=>filesize('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file));
                      				$this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$fileData);
                      				$i++;
                  				}
                			}
              			}
            		}
            		<?php
				} else {
					?>
	                $fileErrors = array();
	                <?php
				}
				?>
	            <?php 
	            if ($multiselectExists) {
					?>
	                if(!empty($multiselect)){
	                    foreach($multiselect as $key=>$selects){
	                        $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
	                        if($sourceType[$key]==2){
	                            $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),array('<?php echo $moduleCode; ?>Id'=>$id));
	                            if(!empty($selects)){
	                                if(!empty($newAttributes)){
	                                    foreach($selects as $select){
	                                        $selectData=array('<?php echo $moduleCode; ?>Id'=>$id,$newAttributes['valueReference']=>$select);
	                                        $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),$selectData);
	                                    }
	                                }
	                            }
	                        }else{
	                            $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),array('<?php echo $moduleCode; ?>Id'=>$id));
	                            if(!empty($selects)){
	                                if(!empty($newAttributes)){
	                                    foreach($selects as $select){
	                                        $selectData=array('<?php echo $moduleCode; ?>Id'=>$id,$newAttributes['attributeName']=>$select);
	                                        $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$selectData);
	                                    }
	                                }
	                            }
	                        }
	                    }
	                }
	            	<?php
				}
				?>
	            <?php 
	            if ($multiCheckBoxExists) {
					?>
	             	if(!empty($multiCheckBoxValues)){
	                    foreach($multiCheckBoxValues as $key=>$checkBoxValue){
	                        $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
	                        if($multiCheckBox[$key] == 1){
	                            $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),array('<?php echo $moduleCode; ?>Id'=>$id));
	                            if(!empty($checkBoxValue)){
	                                if(!empty($newAttributes)){
	                                    foreach($checkBoxValue as $checkBox){
	                                        $checkboxData=array('<?php echo $moduleCode; ?>Id'=>$id,$newAttributes['attributeName']=>$checkBox);
	                                        $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$checkboxData);
	                                    }
	                                }
	                            }
	                        }else{
	                            $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),array('<?php echo $moduleCode; ?>Id'=>$id));
	                            if(!empty($checkBoxValue)){
	                                if(!empty($newAttributes)){
	                                    foreach($checkBoxValue as $checkBox){
	                                        $checkboxData=array('<?php echo $moduleCode; ?>Id'=>$id,$newAttributes['valueReference']=>$checkBox);
	                                        $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),$checkboxData);
	                                    }
	                                }
	                            }
	                        }
	                    }
	                }
	                <?php
				}
				?>
	            if(isset($updated) && $updated){
	                $message=array('statusMessage'=>'<?php echo $moduleName ?> updated Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }else{
	                $message=array('statusMessage'=>'<?php echo $moduleName ?> inserted Successfully.','errorFields'=>$fileErrors, 'statusCode'=>200);
	                $this->response($message, REST_Controller::HTTP_OK);
	            }
	        }else{
	            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again','errorFields'=>$fileErrors, 'statusCode'=>0);
	            $this->response($message, REST_Controller::HTTP_OK);
	        }
        <?php 
        if ($rule) {
            ?>
	    }else{
	    	$errorFields=$this->form_validation->get_json();
	    	$errorFields=json_decode($errorFields);
	    	$message=array('statusMessage'=>'error','errorFields'=>$errorFields->errorfields,'statusCode'=>0);
	    	$this->response($message, REST_Controller::HTTP_OK);
        }
        <?php } ?>

    }
    function delete_post(){
		if($this->post('<?php echo $moduleCode; ?>Id') !=''){
			$id=$this->post('<?php echo $moduleCode; ?>Id');
		}else{
            $message=array('statusMessage'=>'error','errorFields'=>array(array("<?php echo $moduleCode; ?>Id"=>"<?php echo $moduleCode; ?>Id is required.")),'statusCode'=>0);
			$this->response($message, REST_Controller::HTTP_OK);
        }
        $this->db->where('<?php echo $moduleCode . 'Id'; ?>',$id);
        $res=$this->db->delete("<?php echo strtolower($moduleCode); ?>");
        if($res==1){
            $message=array('statusMessage'=>'Deleted Successfully.','errorFields'=>array(),'statusCode'=>200);
            $this->response($message, REST_Controller::HTTP_OK);
        }else{
            $message=array('statusMessage'=>'Sorry Something went wrong, Please try again.','errorFields'=>array(),'statusCode'=>0);
            $this->response($message, REST_Controller::HTTP_OK);
        }
    }
}