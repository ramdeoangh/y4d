<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Modelbasic extends CI_Model{
	function __construct(){
		parent::__construct();
		$this->load->database();
	}
	public function sendMail($data){
		$localhost = array('127.0.0.1','::1');
		$this->load->library('email');
		if(in_array($_SERVER['REMOTE_ADDR'], $localhost)){
			$config = Array(
				'protocol' => $this->getValue('settings','value',array('variable'=>'email_protocal')),
				'smtp_host' => 'smtp.gmail.com',
				'smtp_port' => $this->getValue('settings','value',array('variable'=>'smtp_port')),
				'smtp_user' => 'test.unichronic@gmail.com',
				'smtp_pass' => 'KaSbTd@2014',
				'mailtype' => 'html',
				'charset'  => 'iso-8859-1',
				'validate'  => TRUE ,
				'wordwrap' => TRUE,
				'smtp_crypto' => 'tls'
			);
		}else{
			if($this->getValue('settings','value',array('variable'=>'email_protocal')) =='php_mail'){
				$config = Array(
					'mailtype' => 'html',
					'charset'  => 'iso-8859-1',
					'validate'  => TRUE ,
					'wordwrap' => TRUE
				);
			}else{
				$config = Array(
					'protocol' => $this->getValue('settings','value',array('variable'=>'email_protocal')),
					'smtp_host' => $this->getValue('settings','value',array('variable'=>'smtp_host')),
					'smtp_port' => $this->getValue('settings','value',array('variable'=>'smtp_port')),
					'smtp_user' => $this->getValue('settings','value',array('variable'=>'smtp_user')),
					'smtp_pass' => $this->getValue('settings','value',array('variable'=>'smtp_password')),
					'mailtype' => 'html',
					'charset'  => 'iso-8859-1',
					'validate'  => TRUE ,
					'wordwrap' => TRUE,
					'smtp_crypto' => 'tls'
				);
			}
		}
		$this->email->initialize($config);
		$fromName =	$this->getValue('settings','value',array('variable'=>'system_name'));
		$this->email->clear(TRUE);
		$this->email->to($data['to']);
		if(isset($data['cc']) && $data['cc']!=''){
			$this->email->cc($data['cc']);
		}
		$this->email->from($this->getValue('settings','value',array('variable'=>'from_email')),$fromName);
		$this->email->subject($data['subject']);
		$htmlData=array('subject'=>$data['subject'],'template'=>$data['template']);
		$emailTemplate=$this->load->view('emailTemplates/welcomeEmail',$htmlData,true);
		$this->email->message($emailTemplate);
		$this->email->set_newline("\r\n");
		$this->email->send();
		return true;
	}
	public function getValue($table,$selectColumns,$whereArray){
		$this->db->select($selectColumns);
		$this->db->from($table);
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		$result=$this->db->get()->row();
		if(!empty($result)){
			return $result->$selectColumns;
		}else{
			return '';
		}
	}
	public function count_all_only($table,$whereArray='',$where_in1='',$where_in_array1='',$where_in2='',$where_in_array2='',$where_in3='',$where_in_array3='',$where_in4='',$where_in_array4='',$where_in5='',$where_in_array5='',$where_in6='',$where_in_array6='',$where_in7='',$where_in_array7='',$where_in8='',$where_in_array8=''){
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
			if(is_array($where_in_array1) && !empty($where_in_array1)) {
				$this->db->where_in($where_in1,$where_in_array1);
			}
			if(is_array($where_in_array2) && !empty($where_in_array2)) {
				$this->db->where_in($where_in2,$where_in_array2);
			}
			if(is_array($where_in_array3) && !empty($where_in_array3)) {
				$this->db->where_in($where_in3,$where_in_array3);
			}
			if(is_array($where_in_array4) && !empty($where_in_array4)) {
				$this->db->where_in($where_in4,$where_in_array4);
			}
			if(is_array($where_in_array5) && !empty($where_in_array5)) {
				$this->db->where_in($where_in5,$where_in_array5);
			}
			if(is_array($where_in_array6) && !empty($where_in_array6)) {
				$this->db->where_in($where_in6,$where_in_array6);
			}
			if(is_array($where_in_array7) && !empty($where_in_array7)) {
				$this->db->where_in($where_in7,$where_in_array7);
			}
			if(is_array($where_in_array8) && !empty($where_in_array8)) {
				$this->db->where_in($where_in8,$where_in_array8);
			}
		}
		$num_rows = $this->db->count_all_results($table);
		return $num_rows;
	}
	public function getValues($table,$selectColumns,$whereArray='',$resultMethod='',$join='',$group_by='',$order_by='',$limit='',$like_columns='',$like_value='',$concatColumns = '',$havingArray='',$where_in='',$where_in_array=''){
		$this->db->select($selectColumns);
		$this->db->from($table);
		if($join != ''){
			if(is_array($join) && !empty($join)){
				foreach ($join as $value){
					$this->db->join($value[0],$value[1],'left');
				}
			}
		}
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		if(is_array($where_in_array) && !empty($where_in_array)) {
			$this->db->where_in($where_in,$where_in_array);
		}
		if($like_columns != ''){
			if(is_array($like_columns) && !empty($like_columns)){
				$i=0;
				foreach ($like_columns as $like_value){
					if($i==0){
						$this->db->like($like_value,$like_value,'both');
					}else{
						if($concatColumns <> '' && $like_value == $fieldName){
							$concat=explode(',', $concatColumns);
							$this->db->or_like("CONCAT($concat[0],' ', $concat[1])", $like_value, 'both',FALSE);
						}else{
							$this->db->or_like($value,$like_value,'both');
						}
					}
					$i++;
				}
			}
			else{
				$this->db->like($like_columns,$like_value,'both');
			}
		}
		if($group_by != ''){
			if(is_array($group_by)){
				$this->db->group_by($group_by[0],$group_by[1]);
			}else{
				$this->db->group_by($group_by);
			}
		}
		if($havingArray != ''){
			if(is_array($havingArray)){
				$this->db->having($havingArray);
			}else{
				$this->db->having($havingArray, NULL, FALSE);
			}
		}
		if($order_by != ''){
			if(is_array($order_by)){
				$this->db->order_by($order_by[0], $order_by[1]);
			}else{
				$this->db->order_by($order_by);
			}
		}
		if($limit != ""){
			if(is_array($limit)){
				if(count($limit)>1){
					$this->db->limit($limit[0] , $limit[1]);
				}
			}else{
				$this->db->limit($limit);
			}
		}
		if($resultMethod != ''){
			if($resultMethod == 'row'){
				return $this->db->get()->row();
			}elseif ($resultMethod == 'row_array'){
				return $this->db->get()->row_array();
			}elseif($resultMethod == 'result_array'){
				return $this->db->get()->result_array();
			}
		}else{
			return $this->db->get();
		}
	}
	public function _insert($table,$data){
		if($this->db->field_exists('created', $table)){
		    $data['created']=date('Y-m-d H:i:s');
		}
		$this->db->insert($table, $data);
		return $this->db->insert_id();
	}
	public function _insert_batch($table,$data){
		if($this->db->field_exists('created', $table)){
		    $data['created']=date('Y-m-d H:i:s');
		}
		return $this->db->insert_batch($table, $data);
	}
	public function _update($table,$whereArray, $data){
		if($this->db->field_exists('modified', $table)){
		    $data['modified']=date('Y-m-d H:i:s');
		}
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		return $this->db->update($table, $data);
	}
	public function _update_custom($table,$field,$value, $data){
		if($this->db->field_exists('modified', $table)){
		    $data['modified']=date('Y-m-d H:i:s');
		}
		$this->db->where($field, $value);
		return $this->db->update($table, $data);
	}
	public function _delete($table,$whereArray){
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		return $this->db->delete($table);
	}
	public function ImageCropMaster($max_width, $max_height, $source_file, $dst_dir, $quality = 80,$image_width='',$image_height=''){
		include_once APPPATH . "libraries/Zebra_Image.php";
		// create a new instance of the class
		$image = new Zebra_Image();
		// indicate a source image (a GIF, PNG or JPEG file)
		$image->source_path = $source_file;
		// indicate a target image
		// note that there's no extra property to set in order to specify the target
		// image's type -simply by writing '.jpg' as extension will instruct the script
		// to create a 'jpg' file
		$image->target_path = $dst_dir;
		// since in this example we're going to have a jpeg file, let's set the output
		// image's quality
		$image->jpeg_quality = 100;
		// some additional properties that can be set
		// read about them in the documentation
		$image->preserve_aspect_ratio = true;
		$image->enlarge_smaller_images = true;
		$image->preserve_time = true;
		// resize the image to exactly 100x100 pixels by using the "crop from center" method
		// (read more in the overview section or in the documentation)
		//  and if there is an error, check what the error is about
		if($image_width == '' && $image_height==''){
			$size = @getImageSize($source_file);
			$w = $size[0];
			$h = $size[1];
		}else{
			$w = $image_width;
			$h = $image_height;
		}
		if($w > $max_width || $h > $max_height){
			if (!$image->resize($max_width, $max_height, ZEBRA_IMAGE_CROP_CENTER)){
			    // if there was an error, let's see what the error is about
			    switch ($image->error){
			        case 1:
			            //echo 'Problem with the image you are trying to upload. Please contact creosouls support @  +91 738773 0642.';die;
			            echo 'Oh, snap! Please upload .PNG version of the same image you are uploading.';die;
			            break;
			        case 2:
			            echo 'Source file is not readable!';
			            break;
			        case 3:
			            echo 'Could not write target file!';
			            break;
			        case 4:
			            echo 'Unsupported source file format!';
			            break;
			        case 5:
			            echo 'Unsupported target file format!';
			            break;
			        case 6:
			            echo 'GD library version does not support target file format!';
			            break;
			        case 7:
			            echo 'GD library is not installed!';
			            break;
			    }
			}else{
			   return true;
			}
		}else{
			if (!$image->resize($max_width, $max_height, ZEBRA_IMAGE_BOXED, '#ffffff')){
			    // if there was an error, let's see what the error is about
			    switch ($image->error){
			        case 1:
			            //echo 'Problem with the image you are trying to upload. Please contact creosouls support @  +91 738773 0642.';die;
			            echo 'Oh, snap! Please upload .PNG version of the same image you are uploading.';die;
			            break;
			        case 2:
			            echo 'Source file is not readable!';
			            break;
			        case 3:
			            echo 'Could not write target file!';
			            break;
			        case 4:
			            //echo 'Unsupported source file format!';
			        	//echo 'Problem with the image you are trying to upload. Please contact creosouls support @  +91 738773 0642.';die;
			            echo 'Oh, snap! Please upload .PNG version of the same image you are uploading.';die;
			            break;
			        case 5:
			            echo 'Unsupported target file format!';
			            break;
			        case 6:
			            echo 'GD library version does not support target file format!';
			            break;
			        case 7:
			            echo 'GD library is not installed!';
			            break;
			    }
			}else{
			   return true;
			}
		}
	}
	public function run_query($table,$requestData=array(),$columns,$selectColumns,$concatColumns = '',$fieldName='',$condition = '',$join_array='',$group_by='',$orderByField='',$orderByDirection='',$where_in_array='',$totalFilteredData=0){
		$this->db->select($selectColumns,FALSE)->from($table);
		if($join_array != ''){
			if(is_array($join_array) && !empty($join_array)){
				foreach ($join_array as $value){
					$joinType='left';
					if(isset($value[2])){
						$joinType=$value[2];
					}
					$this->db->join($value[0],$value[1],$joinType);
				}
			}
		}
		if(!empty($requestData)){
			$i=0;
			if( !empty($requestData['search']['value']) ){
				foreach ($columns as $value){
					if($i==0){
						$this->db->group_start();
						if(isset($requestData['search']['regex']) && $requestData['search']['regex']){
							$this->db->where($value.' RLIKE', "'".$requestData['search']['value']."'", FALSE);
						}else{
							$this->db->like($value,$requestData['search']['value'],'both');
						}
						if(count($columns)==1){
							$this->db->group_end();
						}
					}else{
						if($concatColumns <> '' && $value == $fieldName){
							$concat=explode(',', $concatColumns);
							if(isset($requestData['search']['regex']) && $requestData['search']['regex']){
								$this->db->or_where("CONCAT($concat[0],' ', $concat[1]) RLIKE", "'".$requestData['search']['value']."'", FALSE);
							}else{
								$this->db->or_like("CONCAT($concat[0],' ', $concat[1])", $requestData['search']['value'], 'both',FALSE);
							}
						}else{
							if(isset($requestData['search']['regex']) && $requestData['search']['regex']){
								$this->db->or_where($value.' RLIKE', "'".$requestData['search']['value']."'", FALSE);
							}else{
								$this->db->or_like($value,$requestData['search']['value'],'both');
							}
						}
						if(count($columns)==$i+1){
							$this->db->group_end();
						}
					}
					$i++;
				}				
			}
		}
		if($condition != ''){
			if(is_array($condition)){
				$this->db->where($condition);
			}else{
				$this->db->where($condition, NULL, FALSE);
			}
		}
		if($where_in_array != ''){
			if(is_array($where_in_array) && !empty($where_in_array)){
				foreach ($where_in_array as $value){
					$this->db->where_in($value[0],$value[1]);
				}
			}
		}
		if(!empty($requestData)){
			if(!empty($requestData["order"])){
				$orderby=$requestData["order"][0]["column"];
				$orderByField='';
				$dataColumns=array();
				foreach ($requestData['columns'] as $key => $value) {
					$dataColumns[]=$value['data'];
				}
				if(isset($dataColumns[$orderby]) && $dataColumns[$orderby] != '') {
					$orderByField=$dataColumns[$orderby];
					$orderByDirection=$requestData["order"][0]["dir"];
				}else{
					$orderByField=$dataColumns[1];
					$orderByDirection=$requestData["order"][0]["dir"];
				}
			}
		}
		/*if($orderByField != '') {
			$this->db->order_by($orderByField,$orderByDirection);
		}*/
		if($orderByField != ''){
			if($orderByDirection !=''){
				$this->db->order_by($orderByField,$orderByDirection);
			}else{
				$this->db->order_by($orderByField);
			}
		}
		if(!empty($requestData) && $totalFilteredData==0){
			if($requestData["length"] != -1){
				$this->db->limit($requestData["length"],$requestData["start"]);
			}
		}
		if($group_by != '') {
			$this->db->group_by($group_by);
		}
		$query = $this->db->get();
		$data = array();
		if($query !== FALSE && $query->num_rows() > 0){
		    $data = $query->result_array();
		}
		return $data;
	}
	public function fileUpload(&$uploadFileData,$field,$file_name,$path,$allowed_types='jpg|jpeg|png') {
		$this->load->library('upload');
		$config['allowed_types'] 	= $allowed_types;
		$config['upload_path'] 		= $path;
		$config['optional'] 		= true;
		$config['file_name']    	= $file_name;
		$this->upload->initialize($config);
		$r = $this->upload->do_upload($field,true);
		$uploadFileData[$field] = $this->upload->file_name;
		$uploadFileData[$field.'_err'] = $this->upload->display_errors();
		$uploadFileData[$field.'_meta'] = $this->upload->data();
		return $r;
	}
	public function unlinkImage($image_name_with_path,$imageName,$upload_path){
		if(file_exists($image_name_with_path)){
			if($imageName != ''){
				@unlink($upload_path.$imageName);
			}
		}
	}
	public function accessDatabase($tablename,$selectString, $mode, $data_array, $where_array, $join_array="",$limit="",$where_in='',$where_in_array='',$join_like="",$join_like_array='') {
		if($mode == 'select') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '') {
				if(is_array($where_array)) {
					$this->db->where($where_array);
				}else{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			if($limit != "") {
				if(count($limit) >1) {
					$this->db->limit($limit[0] , $limit[1]);
				}else{
					$this->db->limit($limit);
				}
			}
		}
		elseif($mode=='insert') {
			$this->db->insert($tablename,$data_array);
			return $this->db->insert_id();
		}
		elseif($mode=='update') {
			if($where_array != '') {
				if(is_array($where_array)) {
					$this->db->where($where_array);
				}else{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			return $this->db->update($tablename,$data_array);
		}
		elseif($mode=='delete') {
			return $this->db->delete($tablename,$where_array);
		}
		elseif($mode == 'like') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			$this->db->like($where_array);
			if($join_array != '') {
				if(is_array($join_array) && !empty($join_array)) {
					foreach ($join_array as $key => $value) {
						$this->db->or_like($key,$value);
					}
				}
			}
			if($data_array != '') {
				$this->db->having($data_array);
			}
		}
		elseif($mode=='orderby') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '') {
				if(is_array($where_array)) {
					$this->db->where($where_array);
				}else{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			$this->db->order_by($data_array[0], $data_array[1]);
		}
		elseif($mode=='groupby') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '') {
				if(is_array($where_array)) {
					$this->db->where($where_array);
				}else{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			$this->db->group_by($data_array);
		}
		elseif($mode=='join_order' || $mode=='join_group' || $mode=='join_group_order' || $mode=='join') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			if(is_array($join_array) && !empty($join_array)) {
				foreach ($join_array as $value) {
					$this->db->join($value[0],$value[1],'left');
				}
			}
			if($join_like == '') {
				if($where_array != '') {
					if(is_array($where_array)) {
						$this->db->where($where_array);
					}else{
						$this->db->where($where_array, NULL, FALSE);
					}
				}
				if(is_array($where_in_array) && !empty($where_in_array)) {
					$this->db->where_in($where_in,$where_in_array);
				}
			}else{
				if($join_like_array != '') {
					if(is_array($join_like_array)) {
						$i=0;
						foreach ($join_like_array as $value) {
							if($i==0) {
								$this->db->like($value,$join_like,'both');
							}else{
								$this->db->or_like($value,$join_like,'both');
							}
							$i++;
						}
					}else{
						$this->db->like($join_like_array, NULL, FALSE);
					}
				}
				if($where_array != '') {
					if(is_array($where_array)) {
						$this->db->having($where_array);
					}else{
						$this->db->having($where_array, NULL, FALSE);
					}
				}
			}
			if($mode=='join_order' && $data_array != '') {
				$this->db->order_by($data_array[0], $data_array[1]);
			}
			if($mode=='join_group' && $data_array != '') {
				$this->db->group_by($data_array);
			}
			if($mode=='join_group_order' && $data_array != '') {
				$this->db->order_by($data_array[0], $data_array[1]);
				$this->db->group_by($data_array[2]);
			}
			if($limit != "") {
				if(is_array($limit)) {
					$this->db->limit($limit[0] , $limit[1]);
				}else{
					$this->db->limit($limit);
				}
			}
		}elseif($mode == 'select_like') {
			$this->db->select($selectString);
			$this->db->from($tablename);
			if(is_array($where_array) && !empty($where_array)) {
				foreach ($where_array as $key => $value) {
					$this->db->where($key,$value);
				}
			}
			 $this->db->like($data_array);
		}
		return $this->db->get();
	}
	public function makeAssociateArray($tableName,$fieldName,$whrArr='',$orderBy=''){
	    $dataInMultidimentional=$this->modelbasic->getValues($tableName,$fieldName,$whrArr,'','','',$orderBy)->result_array();
	    $associateArray=array();
	    if(!empty($dataInMultidimentional)){
	        foreach($dataInMultidimentional as $singleRow){
	            $associateArray[]=$singleRow[$fieldName];
	        }
	    }
	    return $associateArray;
	}
	public function randomPassword() {
	    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
	    $pass = array(); //remember to declare $pass as an array
	    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
	    for ($i = 0; $i < 8; $i++) {
	        $n = rand(0, $alphaLength);
	        $pass[] = $alphabet[$n];
	    }
	    return implode($pass); //turn the array into a string
	}
}