defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Helper\Html as HtmlHelper;
class <?php echo ucfirst($moduleCode) ?> extends CI_Controller {
    public function __construct(){
        parent::__construct();
        if(!is_logged_in())
        {
            redirect('auth');
        }
        if(!is_having_permission($permissionname='',<?php echo $module_id; ?>)) {
            $this->session->set_flashdata('error', 'You do not have permission to access this url');
            redirect('dashboard');
        }
        $this->load->library('form_validation');
        $this->load->library('image_lib');
    }
    public function index(){
        $data['moduleId']=<?php echo $module_id . ';'; ?>
        $data['role']=$this->session->userdata('role');
        $data['subview']='<?php echo strtolower($moduleCode); ?>/<?php echo strtolower($moduleCode) . '_' . 'view' ?>';
        $this->load->view('_main_layout', $data);
    }
    public function addedit($id=''){
        $this->form_validation->set_error_delimiters(<?php echo '\'<div class="error">', '</div>\'' ?>);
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
                    <?php }?>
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
        $data['<?php echo $value['attributeName'] ?>']=date('Y-m-d h:i:s',strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
        <?php
} elseif ($value['dataType'] == 9) {
			?>
            if($id == 0){
                $data['<?php echo $value['attributeName'] ?>']=md5($this->input->post('<?php echo $value['attributeName'] ?>',TRUE));
            }

        <?php
} elseif ($value['dataType'] == 5) {
			?>
        $data['<?php echo $value['attributeName'] ?>']=$this->input->post('<?php echo $value['attributeName'] ?>',FALSE);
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

                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('error', '<?php echo $value['displayName'] ?> is required.');
                    redirect('<?php echo $moduleCode; ?>');
                }
                $responseArray=array("options"=>array(),"status"=>"error","errorfields"=>array(array("<?php echo $value['attributeName'] ?>"=>"<?php echo $value['displayName'] ?> is required.")));
                echo json_encode($responseArray);die;
            <?php }?>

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
                                <?php if ($value['createThumb'] == 1) {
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
                $fileErrors['error'] = $this->upload->display_errors('', '');
            }
        }
    <?php
} elseif ($value['dataType'] == 2) {
			?>
        $data['<?php echo $value['attributeName'] ?>']= date("Y-m-d", strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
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
    <?php } elseif ($value['dataType'] == 18) {
			?>
        $data['<?php echo $value['attributeName'] ?>']= date("H:i", strtotime($this->input->post('<?php echo $value['attributeName'] ?>',TRUE)));
        <?php
} else {
			?>
        $data['<?php echo $value['attributeName'] ?>']=$this->input->post('<?php echo $value['attributeName'] ?>',TRUE);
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
                $userId=$this->session->userdata('id');
                if(!isset($userId)){
                    $userId=$this->session->userdata('UserId');
                }
                if(!isset($userId)){
                    $userId=0;
                }
                $data['createdBy']=$userId;
                $data['modifiedBy']=$userId;
                $id=$this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>',$data);
            }
            if($id > 0){
            <?php if ($fileExists) {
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


            <?php if ($multiselectExists) {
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
            <?php if ($multiCheckBoxExists) {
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
                    if(!$this->input->is_ajax_request()){
                        $this->session->set_flashdata('success', '<?php echo $moduleName ?> updated successfully');
                        redirect('<?php echo $moduleCode; ?>');
                    }
                    $data=array('status'=>'success','message'=>'<?php echo $moduleName ?> updated Successfully.','fileErrors'=>$fileErrors);
                }else{
                    if(!$this->input->is_ajax_request()){
                        $this->session->set_flashdata('success', '<?php echo $moduleName ?> inserted successfully');
                        redirect('<?php echo $moduleCode; ?>');
                    }
                    $data=array('status'=>'success','message'=>'<?php echo $moduleName ?> inserted Successfully.','fileErrors'=>$fileErrors);
                }
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
            }else{
                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('success', 'Sorry something went wrong, please try again');
                    redirect('<?php echo $moduleCode; ?>');
                }
                $data=array('status'=>'fail','message'=>'Sorry Something went wrong, Please try again','fileErrors'=>$fileErrors);
                $data['ajax']=json_encode($data);
                $this->load->view('ajax_view',$data);
            }
        <?php
if ($rule) {
	?>
            }else{
                if($this->input->is_ajax_request()){
                    $data['ajax']=$this->form_validation->get_json();
                    $this->load->view('ajax_view',$data);
                }else{
                   $data['subview']='<?php echo strtolower($moduleCode); ?>/<?php echo strtolower($moduleCode) . '_' . 'view' ?>';
                    $this->load->view('_main_layout', $data);
                }
            }
            <?php
}
?>
    }
    public function getAjaxdataObjects(){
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
			$select .= ',' . $value['tableReference'] . '.' . $value['displayReference'] . ' as ' . $value['attributeName'];
			$column .= ',' . $value['tableReference'] . '.' . $value['displayReference'];
		} else {
			if ($value['dataType'] != 15 && $value['dataType'] != 10 && $value['dataType'] != 14 && $value['sourceType'] != 2) {
				$select .= ',' . strtolower($moduleCode) . '.' . $value['attributeName'] . ' as ' . $value['attributeName'];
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
        $selectColumns='<?php echo $select ?>,<?php echo strtolower($moduleCode); ?>.status,<?php echo strtolower($moduleCode); ?>.created';
        $totalData=$this->modelbasic->count_all_only('<?php echo strtolower($moduleCode); ?>');
        $totalFiltered=$totalData;
        $result=$this->modelbasic->run_query('<?php echo strtolower($moduleCode); ?>', $requestData, $columns, $selectColumns, '', '', '',$join_array);
        if(!empty($requestData['search']['value'])){
            $totalFilteredData=$this->modelbasic->run_query('<?php echo strtolower($moduleCode); ?>', $requestData, $columns, $selectColumns, '', '', '',$join_array,'','','','',1);
            $totalFiltered=count($totalFilteredData);
        }
        $data=array();
        if(!empty($result)){
            foreach($result as $row){
                $nestedData=array();
                $nestedData['chk']=intval($row['<?php echo $moduleCode . 'Id'; ?>']);
                $nestedData['<?php echo $moduleCode . 'Id'; ?>']=intval($row['<?php echo $moduleCode . 'Id'; ?>']);
                $nestedData['status']=intval($row['status']);
                <?php
if (!empty($attributes)) {
	$column = $moduleCode . 'Id';
	foreach ($attributes as $value) {
		if ($value['dataType'] == 14 && $value['fileSelectionType'] == 2) {?>
                            $condition=array('<?php echo $moduleCode . 'Id'; ?>'=>intval($row['<?php echo $moduleCode . 'Id'; ?>']));
                            $files=$this->modelbasic->getValues('<?php echo strtolower($moduleCode . $value['attributeName']); ?>','<?php echo $value['attributeName']; ?>', $condition)->result_array();
                            if(!empty($files)){
                                foreach($files as $file){
                                    $nestedData['<?php echo $value['attributeName'] ?>'][]=$file['<?php echo $value['attributeName'] ?>'];
                                }
                            }else{
                                $nestedData['<?php echo $value['attributeName'] ?>'][]='';
                            }
                            <?php
} elseif ($value['dataType'] == 17) {?>
                            if($row['<?php echo $value['attributeName'] ?>'] == "0"){
                                $nestedData['<?php echo $value['attributeName'] ?>']='No';
                            }else{
                                $nestedData['<?php echo $value['attributeName'] ?>']='Yes';
                            }
                            <?php
} elseif (($value['dataType'] == 2)) {
			?>
                            $nestedData['<?php echo $value['attributeName'] ?>']=date('m/d/Y',strtotime($row['<?php echo $value['attributeName'] ?>']));
                            <?php
} elseif (($value['dataType'] == 6)) {
			?>
                            $nestedData['<?php echo $value['attributeName'] ?>']=date('m-d-Y h:i A',strtotime($row['<?php echo $value['attributeName'] ?>']));
                            <?php
} elseif ($value['dataType'] == 15 || $value['dataType'] == 10) {
			if ($value['sourceType'] == 2) {?>

                            $join_array=array(array('<?php echo $value['tableReference']; ?>','<?php echo $value['tableReference']; ?>.<?php echo $value['valueReference']; ?>=<?php echo strtolower($moduleCode . $value['tableReference']); ?>.<?php echo $value['valueReference']; ?>'));
                            $requestDataString='<?php echo $value['tableReference']; ?>.<?php echo $value['valueReference']; ?>,<?php echo $value['tableReference']; ?>.<?php echo $value['displayReference']; ?>';
                            $condition=array('<?php echo strtolower($moduleCode . $value['tableReference']); ?>.<?php echo $moduleCode . 'Id'; ?>'=>$row['<?php echo $moduleCode . 'Id'; ?>']);
                            $mutiselectAttributesData=$this->modelbasic->run_query('<?php echo strtolower($moduleCode . $value['tableReference']); ?>', '', $requestDataString, $requestDataString, '', '', $condition,$join_array);
                            if(!empty($mutiselectAttributesData)){
                                foreach($mutiselectAttributesData as $mutiselectAttribute){
                                    $nestedData['<?php echo $value['attributeName'] ?>'][]=$mutiselectAttribute['<?php echo $value['displayReference']; ?>'];
                                }
                            }else{
                                $nestedData['<?php echo $value['attributeName'] ?>'][]='';
                            }
                        <?php } else {?>
                            $condition=array('<?php echo $moduleCode . 'Id'; ?>'=>$row['<?php echo $moduleCode . 'Id'; ?>']);
                            $mutiselectAttributesData=$this->modelbasic->getValues('<?php echo strtolower($moduleCode . $value['attributeName']); ?>','<?php echo $value['attributeName']; ?>', $condition)->result_array();
                            if(!empty($mutiselectAttributesData)){
                                foreach($mutiselectAttributesData as $mutiselectAttribute){
                                    $nestedData['<?php echo $value['attributeName'] ?>'][]=$mutiselectAttribute['<?php echo $value['attributeName'] ?>'];
                                }
                            }else{
                                $nestedData['<?php echo $value['attributeName'] ?>'][]='';
                            }
                        <?php }} elseif ($value['dataType'] == 18) {
			?>
                            $nestedData['<?php echo $value['attributeName'] ?>']=date('h:i A', strtotime($row['<?php echo $value['attributeName'] ?>']));
                            <?php
} else {
			?>

                            $nestedData['<?php echo $value['attributeName'] ?>']=$row['<?php echo $value['attributeName'] ?>'];
                            <?php
}
	}
}
?>
                $nestedData['action']=intval($row['<?php echo $moduleCode . 'Id'; ?>']);
                $nestedData['created']=strtotime($row["created"]);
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
        $responseArray=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>','*',array('<?php echo $moduleCode . 'Id'; ?>'=>$id),'row_array');
        if(!empty($responseArray)){
            <?php
$newArray = 'array(';
$newArraySourceType = 'array(';
if (!empty($attributes)) {
	foreach ($attributes as $attribute) {
		if (($attribute['dataType'] == 14 && $attribute['fileSelectionType'] == 2) || $attribute['dataType'] == 15 || $attribute['dataType'] == 10) {
			$newArray .= '"' . $attribute['attributeName'] . '"=>' . $attribute['dataType'] . ',';
			$newArraySourceType .= '"' . $attribute['attributeName'] . '"=>' . $attribute['sourceType'] . ',';
			?>
                        $responseArray['<?php echo $attribute['attributeName']; ?>']='';
                        <?php
} elseif ($attribute['dataType'] == 14 && $attribute['fileSelectionType'] == 1) {
			$newArray .= '"' . $attribute['attributeName'] . '"=>' . $attribute['dataType'] . ',';
			$newArraySourceType .= '"' . $attribute['attributeName'] . '"=>' . $attribute['sourceType'] . ',';
		} elseif ($attribute['dataType'] == 6 || $attribute['dataType'] == 2) {
			$newArray .= '"' . $attribute['attributeName'] . '"=>' . $attribute['dataType'] . ',';
		}

		if ($attribute['dataType'] == 18) {
			?>
                        $responseArray['<?php echo $attribute['attributeName']; ?>']=date('h:i A', strtotime($responseArray['<?php echo $attribute['attributeName'] ?>']));
                        <?php
}
	}
}
$newArray .= ')';
$newArraySourceType .= ')';
echo '$newArray=' . $newArray . ';';
echo '$newArraySourceType=' . $newArraySourceType . ';';
?>
        }
        $newResponseArray=array();
        <?php
if (!empty($newArray)) {
	?>
            if(!empty($responseArray)){
                foreach($responseArray as $key=>$response){
                    if(!empty($newArray) && isset($newArray[$key])){
                        if($newArray[$key] == 6){
                            $newResponseArray[$key] = date('m-d-Y h:i A', strtotime($response));
                        }elseif($newArray[$key] == 2){
                            $newResponseArray[$key] = date('m/d/Y', strtotime($response));
                        }elseif($newArray[$key] == 14){
                            $fileSelectionType=$this->modelbasic->getValue('local_attributes','fileSelectionType',array('module_id'=>'<?php echo $module_id; ?>','attributeName'=>$key));

                            if($fileSelectionType == 1){
                                $newResponseArray[$key]['initialPreviewData'][] = <?php echo 'base_url()'; ?>.'uploads/<?php echo strtolower($moduleCode); ?>/'.$response;
                                $filesize=0;
                                if($response!='' && file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$response)){
                                    $filesize=filesize('./uploads/<?php echo strtolower($moduleCode); ?>/'.$response);
                                }
                                $newResponseArray[$key]['initialPreviewConfigData'][] = array('caption'=>$response,'size'=>$filesize,'extra'=>array('attribute'=>$key,'fileSelectionType'=>$fileSelectionType,'foldername'=>'<?php echo strtolower($moduleCode); ?>','filename'=>$response),'key'=>$responseArray['<?php echo $moduleCode . 'Id'; ?>'],'url'=> base_url().'<?php echo $moduleCode; ?>/fileDelete');

                            }else{
                                $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
                                if(!empty($newAttributes)){
                                  $files=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('<?php echo $moduleCode . 'Id'; ?>'=>$id))->result_array();
                                  if(!empty($files)){
                                    foreach($files as $file){
                                      $newResponseArray[$key]['initialPreviewData'][] = <?php echo 'base_url()'; ?>.'uploads/<?php echo strtolower($moduleCode); ?>/'.$file[$newAttributes['attributeName']];
                                      $filesize=0;
                                      if($file[$newAttributes['attributeName']] != '' && file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file[$newAttributes['attributeName']])){
                                          $filesize=filesize('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file[$newAttributes['attributeName']]);
                                      }
                                      $newResponseArray[$key]['initialPreviewConfigData'][] = array('caption'=>$file[$newAttributes['attributeName']],'size'=>$filesize,'extra'=>array('attribute'=>$key,'fileSelectionType'=>$fileSelectionType,'foldername'=>'<?php echo strtolower($moduleCode); ?>','filename'=>$file[$newAttributes['attributeName']]),'key'=>$responseArray['<?php echo $moduleCode . 'Id'; ?>'],'url'=> base_url().'<?php echo $moduleCode; ?>/fileDelete');
                                    }
                                  }else{
                                    $newResponseArray[$key]['initialPreviewConfigData']=array();
                                    $newResponseArray[$key]['initialPreviewData']=array();
                                  }
                                }
                            }
                        }elseif($newArray[$key] == 15){
                            $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
                            if($newArraySourceType[$key]==2){
                                if(!empty($newAttributes)){
                                    $multiselect_relation=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),$newAttributes['valueReference'],array('<?php echo $moduleCode . 'Id'; ?>'=>$id))->result_array();
                                    $newResponseArray[$key]=$multiselect_relation;
                                }
                            }
                            else{
                                if(!empty($newAttributes)){
                                    $multiselect_relation=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('<?php echo $moduleCode . 'Id'; ?>'=>$id))->result_array();
                                    $newResponseArray[$key]=$multiselect_relation;
                                }
                            }
                        }elseif($newArray[$key] == 10){
                            $newAttributes = $this->modelbasic->getValues('local_attributes', 'valueReference,tableReference,attributeName', array('status' => 1,'module_id' => <?php echo $module_id; ?>,'attributeName'=>$key),'row_array');
                            if($newArraySourceType[$key]==2){
                               if(!empty($newAttributes)){
                                   $multiselect_relation=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['tableReference']),$newAttributes['valueReference'],array('<?php echo $moduleCode . 'Id'; ?>'=>$id))->result_array();
                                   $newResponseArray[$key]=$multiselect_relation;
                               }
                            }
                            else{
                                $multiselect_relation=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($newAttributes['attributeName']),$newAttributes['attributeName'],array('<?php echo $moduleCode . 'Id'; ?>'=>$id))->result_array();
                                $newResponseArray[$key]=$multiselect_relation;
                            }
                        }
                    }else{
                        $newResponseArray[$key]=$response;
                    }
                }
            }
            <?php
}?>

        $data['ajax']=json_encode($newResponseArray);
        $this->load->view('ajax_view',$data);
    }

    public function delete(){
        $id=$this->input->post('id',True);
        $this->db->where('<?php echo $moduleCode . 'Id'; ?>',$id);
        $res=$this->db->delete("<?php echo strtolower($moduleCode); ?>");
        if($res==1){
            if(!$this->input->is_ajax_request()){
                $this->session->set_flashdata('success', 'Deleted successfully');
                redirect('<?php echo $moduleCode; ?>');
            }
                $data=array('status'=>'success','message'=>'Deleted Successfully.');
        }else{
            if(!$this->input->is_ajax_request()) {
                $this->session->set_flashdata('error', 'Sorry Something went wrong');
                redirect('<?php echo $moduleCode; ?>');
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
            $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($attribute),array('<?php echo $moduleCode; ?>Id'=>$id,$attribute=>$filename));
            if($res && $filename!='' && file_exists('./uploads/'.$foldername.'/'.$filename)){
                unlink('./uploads/'.$foldername.'/'.$filename);
            }
            $resp=TRUE;
        }else{
            $res=$this->modelbasic->_update($foldername,array('<?php echo $moduleCode . 'Id'; ?>'=>$id),array($attribute=>''));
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
            if(file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$filename)){
                unlink('./uploads/<?php echo strtolower($moduleCode); ?>/'.$filename);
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
        $res=$this->modelbasic->_update_custom('<?php echo strtolower($moduleCode); ?>','<?php echo $moduleCode . 'Id'; ?>',$id,$updateData);
        if($res > 0){
            $responseArray=array('status'=>'success','message'=>'<?php echo $moduleName ?> updated successfully');
        }else{
            $responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
        }
        $data['ajax']=json_encode($responseArray);
        $this->load->view('ajax_view',$data);
    }

    function multiselect_action(){
        if(!empty($_POST)){
            $check = $this->input->post('checkall',true);
            foreach($check as $key => $value){
                if($this->input->post('listaction', TRUE) == '1'){
                    $updateData = array('status'=>'1');
                    $res=$this->modelbasic->_update_custom('<?php echo strtolower($moduleCode); ?>','<?php echo $moduleCode . 'Id'; ?>',$key,$updateData);
                }elseif($this->input->post('listaction', TRUE) == '2'){
                    $updateData = array('status'=>'0');
                    $res=$this->modelbasic->_update_custom('<?php echo strtolower($moduleCode); ?>','<?php echo $moduleCode . 'Id'; ?>',$key,$updateData);
                }elseif($this->input->post('listaction', TRUE) == '3'){
                    $res=$this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>',array('<?php echo $moduleCode . 'Id'; ?>'=>$key));
                }
            }

            if($res > 0){
                if($this->input->post('listaction', TRUE) == '3'){
                     $msg='<?php echo $moduleName . 's deleted successfully'; ?>';
                }else{
                     $msg='<?php echo $moduleName . 's status updated successfully'; ?>';
                }

                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('success', $msg);
                    redirect('crud');
                }
                $responseArray=array('status'=>'success','message'=>$msg);
            }else{
                if(!$this->input->is_ajax_request()){
                    $this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
                    redirect('crud');
                }
                $responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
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
        $moduleContent=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>', '*', '','','','','',5)->result_array();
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
                              $condition=array('<?php echo $moduleCode . 'Id'; ?>'=>$content['<?php echo $moduleCode . 'Id'; ?>']);
                              $files=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($attributes[$alphaKey]["attributeName"]),"GROUP_CONCAT($attributes[$alphaKey]['attributeName']) as filename",$condition)->result_array();
                              if(!empty($files)){
                                  $attributeValue='"'.$files[0]['filename'].'"';
                              }else{
                                  $attributeValue='';
                              }
                            }elseif ($attributes[$alphaKey]['dataType'] == 15 || $attributes[$alphaKey]['dataType'] == 10) {
                              if($attributes[$alphaKey]['sourceType'] == 2){
                                $join_array=array(array($attributes[$alphaKey]['tableReference'],'`'.$attributes[$alphaKey]['tableReference'].'`.`'.$attributes[$alphaKey]['valueReference'].'`= `<?php echo strtolower($moduleCode); ?>'.strtolower($attributes[$alphaKey]["tableReference"]).'`.`'.$attributes[$alphaKey]["valueReference"].'`'));

                                $condition=array('<?php echo strtolower($moduleCode); ?>'.strtolower($attributes[$alphaKey]["tableReference"]).'.<?php echo $moduleCode . 'Id'; ?>'=>$content['<?php echo $moduleCode . 'Id'; ?>']);

                                $mutiselectAttributesData=$this->modelbasic->run_query('<?php echo strtolower($moduleCode); ?>'.strtolower($attributes[$alphaKey]["tableReference"]), '', '', 'GROUP_CONCAT('.$attributes[$alphaKey]['tableReference'].'.'.$attributes[$alphaKey]['displayReference'].') as displayReference', '', '', $condition,$join_array);
                                if(!empty($mutiselectAttributesData)){
                                    $attributeValue='"'.$mutiselectAttributesData[0]['displayReference'].'"';
                                }else{
                                    $attributeValue='';
                                }
                              }else{
                                $condition=array('<?php echo $moduleCode . 'Id'; ?>'=>$content['<?php echo $moduleCode . 'Id'; ?>']);
                                $mutiselectAttributesData=$this->modelbasic->getValues('<?php echo strtolower($moduleCode); ?>'.strtolower($attributes[$alphaKey]["attributeName"]),$attributes[$alphaKey]['attributeName'], $condition)->result_array();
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
        $oldfiles = glob('assets/samples/<?php echo $moduleCode; ?>_*');
        foreach($oldfiles as $singlefile){
            if(file_exists($singlefile)){
                unlink($singlefile);
            }
        }
        $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
        $xlsFileName='<?php echo $moduleCode; ?>_sample.xlsx';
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
                        $attributes = $this->modelbasic->getValues('local_attributes', '*', array('status' => 1,'module_id' => <?php echo $module_id; ?>),'','','',array('orederNo', 'asc'))->result_array();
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
                                        <?php
if (!empty($attributes)) {
	$rule = 0;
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
                                                if(isset($id) && $id > 0){
                                                <?php
$editValidationRuleString = str_replace($editUnique, '', $validationRuleString);
					?>
                                                $this->form_validation->set_rules('<?php echo $value['attributeName'] ?>', '<?php echo $value['displayName'] ?>', '<?php echo trim($editValidationRuleString, '|'); ?>');
                                                }else{
                                                    $this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
                                                }
                                                <?php
} else {
					?>
                                                    $this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
                                                    <?php
}
			}
		}
	}
}
if ($rule) {
	?>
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
                                        <?php
}
?>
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
                                              $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,displayReference,valueReference',array('module_id'=>'<?php echo $module_id; ?>','attributeName'=>$value['attributeName']),'row_array');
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
                                    <?php
if (!empty($attributes)) {
	$rule = 0;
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
                                            if(isset($id) && $id > 0){
                                            <?php
$editValidationRuleString = str_replace($editUnique, '', $validationRuleString);
					?>
                                            $this->form_validation->set_rules('<?php echo $value['attributeName'] ?>', '<?php echo $value['displayName'] ?>', '<?php echo trim($editValidationRuleString, '|'); ?>');
                                            }else{
                                                $this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
                                            }
                                            <?php
} else {
					?>
                                                $this->form_validation->set_rules('<?php echo $value['attributeName'] ?><?php echo ($value['dataType'] == 15) ? '[]' : ''; ?>', '<?php echo $value['displayName'] ?>', '<?php echo $validationRuleString; ?>');
                                                <?php
}
			}
		}
	}
}
if ($rule) {
	?>
                                        if($this->form_validation->run()){
                                    <?php }?>
                                            $id = $this->modelbasic->_insert(strtolower($crudData['moduleCode']),$data);
                                            if(!empty($files)){
                                                $this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($key),array('<?php echo $moduleCode; ?>Id'=>$id));
                                                foreach($files as $key=>$attributeFiles){
                                                    $i=0;
                                                    foreach($attributeFiles as $file){
                                                      $file=str_replace(' ', '_', $file);
                                                      if($file !== '' && file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file)){
                                                        $fileData=array('<?php echo $moduleCode; ?>Id'=>$id,$key=>$file,'Size'=>filesize('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file));
                                                        $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($key),$fileData);
                                                        $i++;
                                                      }
                                                    }
                                                }
                                            }

                                            if(!empty($multiselect)){
                                                foreach($multiselect as $key=>$selects){
                                                    if($sourceTypeArray[$key]== 2){
                                                        $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,valueReference,displayReference',array('module_id'=>'<?php echo $module_id; ?>','attributeName'=>$key),'row_array');
                                                        $this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($attributeDetails['tableReference']),array('<?php echo $moduleCode; ?>Id'=>$id));
                                                        if(!empty($selects)){
                                                            foreach($selects as $select){

                                                                if(!empty($attributeDetails)){
                                                                    $relation_id=$this->modelbasic->getValue($attributeDetails['tableReference'],$attributeDetails['valueReference'],array($attributeDetails['displayReference']=>$select));
                                                                }
                                                                if(isset($relation_id) && $relation_id !=""){
                                                                    $selectData=array('<?php echo $moduleCode; ?>Id'=>$id,$attributeDetails['valueReference']=>$relation_id);
                                                                    $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($attributeDetails['tableReference']),$selectData);
                                                                }
                                                            }
                                                        }
                                                    }else{
                                                        $this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($key),array('<?php echo $moduleCode; ?>Id'=>$id));
                                                        if(!empty($selects)){
                                                            foreach($selects as $select){
                                                                $selectData=array('<?php echo $moduleCode; ?>Id'=>$id,$key=>$select);
                                                                $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($key),$selectData);
                                                            }
                                                        }
                                                    }
                                                }
                                            }
											                      if(!empty($multicheckbox)){
                                                foreach($multicheckbox as $key=>$checkboxes){
                                                if($sourceTypeArray[$key]== 2){
                                                    $attributeDetails=$this->modelbasic->getValues('local_attributes','tableReference,displayReference,valueReference',array('module_id'=>'<?php echo $module_id; ?>','attributeName'=>$key),'row_array');
                                                    $this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($attributeDetails['tableReference']),array('<?php echo $moduleCode; ?>Id'=>$id));
                                                    if(!empty($checkboxes)){
                                                        foreach($checkboxes as $checkbox){

                                                            if(!empty($attributeDetails) && $attributeDetails['tableReference']!=''){
                                                                $relation_id=$this->modelbasic->getValue($attributeDetails['tableReference'],$attributeDetails['valueReference'],array($attributeDetails['displayReference']=>$checkbox));
                                                                if(isset($relation_id) && $relation_id!=''){
                                                                    $checkBoxData=array('<?php echo $moduleCode; ?>Id'=>$id,$attributeDetails['valueReference']=>$relation_id);
                                                                    $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($attributeDetails['tableReference']),$checkBoxData);
                                                                }
                                                            }
                                                        }
                                                        }
                                                    }else{
                                                        $this->modelbasic->_delete('<?php echo strtolower($moduleCode); ?>'.strtolower($key),array('<?php echo $moduleCode; ?>Id'=>$id));
                                                        if(!empty($checkboxes)){
                                                            foreach($checkboxes as $checkbox){
                                                                $relation_id=$checkbox;
                                                                if(isset($relation_id) && $relation_id!=''){
                                                                    $checkBoxData=array('<?php echo $moduleCode; ?>Id'=>$id,$key=>$relation_id);
                                                                    $this->modelbasic->_insert('<?php echo strtolower($moduleCode); ?>'.strtolower($key),$checkBoxData);
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            $validationErrors[$fkey]=array();
                                            <?php if ($rule) {
	?>
                                        }else{
                                            $errors=$this->form_validation->error_array();
                                            $validationErrors[$fkey]=$errors;
                                        }
                                    <?php
}
?>
                                }
                                $i++;
                            }

                            if(empty($validationErrors)) {
                                 if(!$this->input->is_ajax_request()) {
                                     $this->session->set_flashdata('success', 'All excel data imported successfully');
                                     redirect('<?php echo $moduleCode; ?>');
                                 }
                                 $responseArray=array('status'=>'success','message'=>'All excel data imported successfully');
                            }elseif(isset($id) && $id > 0) {
                                 if(!$this->input->is_ajax_request()) {
                                     $this->session->set_flashdata('success', 'Some excel data imported successfully');
                                     redirect('<?php echo $moduleCode; ?>');
                                 }
                                 $responseArray=array('status'=>'success','message'=>'Some excel data imported successfully','validationErrors'=>$validationErrors);
                            }else{
                                if(!$this->input->is_ajax_request()) {
                                    $this->session->set_flashdata('error', 'Couldn\'t import any record');
                                    redirect('<?php echo $moduleCode; ?>');
                                }
                                $responseArray=array('status'=>'fail','message'=>'Couldn\'t import any record','validationErrors'=>$validationErrors);
                            }
                        }
                        else
                        {
                            if(!$this->input->is_ajax_request()) {
                                $this->session->set_flashdata('error', 'No data to process');
                                redirect('<?php echo $moduleCode; ?>');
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
            if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/')){
                mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/', 0777, TRUE);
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
                    $config['upload_path'] = './uploads/<?php echo strtolower($moduleCode); ?>/';
                    $config['file_name'] = $_FILES['bulkImageImporter']['name'][$i];
                    $config['allowed_types'] = '*';
                    $this->load->library('upload',$config);
                    if($this->upload->do_upload('file')){
                        $uploadData = $this->upload->data();
                        $filename = $uploadData['file_name'];
                        $findFileType=explode("/",$uploadData['file_type']);
                        if(!empty($findFileType)){
                            if($findFileType[0]=='image'){
                                if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/small_thumbs/')){
                                    mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/small_thumbs/', 0777, TRUE);
                                }

                                <?php if (!empty($attributes)) {
	foreach ($attributes as $value) {
		if ($value['dataType'] == 14 && $value['createThumb'] == 1) {
			?>
                                       if(!is_dir('./uploads/<?php echo strtolower($moduleCode); ?>/thumbs/')){
                                           mkdir('./uploads/<?php echo strtolower($moduleCode); ?>/thumbs/', 0777, TRUE);
                                       }
                                       $this->modelbasic->ImageCropMaster(<?php echo $value['thumbWidth']; ?>, <?php echo $value['thumbHeight']; ?>,'./uploads/<?php echo strtolower($moduleCode); ?>/'.$filename, './uploads/<?php echo strtolower($moduleCode); ?>/thumbs/'.$filename,80,<?php echo $value['thumbHeight']; ?>,<?php echo $value['thumbWidth']; ?>);
                                       <?php
}

	}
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
                    $newResponseArray['initialPreview'][] = <?php echo 'base_url()'; ?>.'uploads/<?php echo strtolower($moduleCode); ?>/'.$file['filename'];
                    $filesize=0;
                    if($file['filename'] != '' && file_exists('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file['filename'])){
                        $filesize=filesize('./uploads/<?php echo strtolower($moduleCode); ?>/'.$file['filename']);
                    }
                    $newResponseArray['initialPreviewConfig'][] = array('caption'=>$file['filename'],'size'=>$filesize,'key'=>$file['filename'],'url'=> base_url().'<?php echo $moduleCode; ?>/deleteFileByName');
                }
            }else{
                $newResponseArray['initialPreviewConfig']=array();
                $newResponseArray['initialPreview']=array();
            }

            if(!$this->input->is_ajax_request()){
                $this->session->set_flashdata('success', 'files updated successfully');
                redirect('<?php echo $moduleCode; ?>');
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
