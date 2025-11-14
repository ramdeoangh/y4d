<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Modelbasic extends CI_Model{
	function __construct(){
		parent::__construct();
		$this->load->database();
	}

	function unlinkImage($image_name_with_path,$imageName,$upload_path)
			{	
				if(file_exists($image_name_with_path))
				{
					if($imageName != '')
						{
							@unlink($upload_path.$imageName);						
						}
						else
						{
							echo 'image do not deleted ';
						}
				}

			}
	//Get Value of select element from table
	function getValue($table,$selectColumns,$whereArray){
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

	function count_all_only($table,$whereArray=''){
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		$num_rows = $this->db->count_all_results($table);
		return $num_rows;
	}
	function _delete_with_conditions($table,$conditionArray)
	{
		if($conditionArray != '')
		{
			if(is_array($conditionArray))
			{
				$this->db->where($conditionArray);
			}
			else
			{
				$this->db->where($conditionArray, NULL, FALSE);
			}
		}
		return $this->db->delete($table);
	}

	//Get Values of select elements from table
	function getValues($table,$selectColumns,$whereArray='',$resultMethod='',$join='',$group_by='',$order_by='',$limit='',$like_columns='',$like_value='',$concatColumns = '',$havingArray=''){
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
			if(count($limit) >1){
				$this->db->limit($limit[0] , $limit[1]);
			}else{
				$this->db->limit($limit);
			}
		}

		if($resultMethod != ''){
			if($resultMethod == 'row'){
				return $this->db->get()->row();
			}elseif ($resultMethod == 'row_array'){
				return $this->db->get()->row_array();
			}
		}else{
			return $this->db->get();
		}
	}

	public function sendMail($data){
		$this->load->library('email');
		

		if(in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1','::1'))){
			$config = Array(
				'protocol' => 'smtp',
				'smtp_host' => 'mail.bharatkojaniye.in',
				'smtp_port' => '587',
				'smtp_user' => 'contact@bharatkojaniye.in', // change it to yours
				'smtp_pass' => 'Bkj@123', // change it to yours
				'mailtype' => 'html',
				'charset'  => 'utf-8',
				'validate'  => TRUE ,
				'newline'   => "\r\n",
				'wordwrap' => TRUE
			);
		}else{
			
			$config = Array(
				'protocol' => 'smtp',
				'smtp_host' => 'mail.bharatkojaniye.in',
				'smtp_port' => '587',
				'smtp_user' => 'contact@bharatkojaniye.in', // change it to yours
				'smtp_pass' => 'Bkj@123', // change it to yours
				'mailtype' => 'html',
				'charset'  => 'utf-8',
				'validate'  => TRUE ,
				'newline'   => "\r\n",
				'wordwrap' => TRUE
			);
		}

		if(isset($data['attachment']) && $data['attachment'] != ''){
			$config['send_multipart'] = TRUE;
		}else{
			$config['send_multipart'] = FALSE;
		}

		$this->email->initialize($config);
		if(isset($data['fromName']) && $data['fromName']!=''){
			$fromName 	=	$data['fromName'];
		}else{
			$fromName 	=	$this->getValue('settings','description',array('type'=>'system_name'));
		}

		$this->email->clear(TRUE);
		$this->email->to($data['to']);
		if(isset($data['cc']) && $data['cc']!=''){
			$this->email->cc($data['cc']);
		}

		if(isset($data['from']) && $data['from']!=''){
			$fromEmail 	=	$data['from'];
			$this->email->from($fromEmail,$fromName);
		}else{
			$this->email->from($this->getValue('settings','description',array('type'=>'from_email')),$fromName);
		}

		$this->email->subject($data['subject']);
		if(isset($data['attachment']) && $data['attachment'] != ''){

			$this->email->attach($attachment);
		}
		$this->email->message($data['template']);
		//$this->email->send();
		//echo $this->email->print_debugger();die;
		if($this->email->send()){
			return true;
		}
		else{
			return false;
		}
	}

/*	function unlinkImage($image_name_with_path,$imageName,$upload_path){
		if(file_exists($image_name_with_path)){
			if($imageName != ''){
				@unlink($upload_path.$imageName);
			}
		}
	}*/

	function _insert($table,$data){
		$this->db->insert($table, $data);
		return $this->db->insert_id();
	}

	function _update($table,$whereArray, $data){
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		return $this->db->update($table, $data);
	}

	function _delete($table,$id)
	{
		
		$this->db->where('id', $id);
		return $this->db->delete($table);
	}

/*	function _delete($table,$whereArray){
		if($whereArray != ''){
			if(is_array($whereArray)){
				$this->db->where($whereArray);
			}else{
				$this->db->where($whereArray, NULL, FALSE);
			}
		}
		return $this->db->delete($table);
	}*/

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
			// if no errors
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
			// if no errors
			}else{
			   return true;
			}
		}
	}

	function run_query($table,$requestData,$columns,$selectColumns,$concatColumns = '',$fieldName='',$condition = '',$join_array='',$group_by='',$orderByField='',$orderByDirection='')
	{
		$this->db->select($selectColumns,FALSE)->from($table);
			if($join_array != '')
			{
				if(is_array($join_array) && !empty($join_array))
				{
					foreach ($join_array as $value)
					{
						$this->db->join($value[0],$value[1],'left');
					}
				}
			}
			$i=0;
			if( !empty($requestData['search']['value']) )
			{
				foreach ($columns as $value)
				{
					if($i==0)
					{
						$this->db->like($value,$requestData['search']['value'],'both');
					}
					else
					{
						if($concatColumns <> '' && $value == $fieldName)
						{
							$concat=explode(',', $concatColumns);
							$this->db->or_like("CONCAT($concat[0],' ', $concat[1])", $requestData['search']['value'], 'both',FALSE);
						}
						else
						{
							$this->db->or_like($value,$requestData['search']['value'],'both');
						}
					}
					$i++;
				}
				if($condition != '')
				{
					if(is_array($condition))
					{
						$this->db->having($condition);
					}
					else
					{
						$this->db->having($condition, NULL, FALSE);
					}
				}
			}
			else
			{
				if($condition != '')
				{
					if(is_array($condition))
					{
						$this->db->where($condition);
					}
					else
					{
						$this->db->where($condition, NULL, FALSE);
					}
				}
			}

			if(!empty($requestData["order"]))
			{
				if($requestData["order"][0]["column"] > 2)
				{
					$orderby=$requestData["order"][0]["column"]-2;
				}
				else
				{
					$orderby=3;
				}
				if($columns[$orderby] != '')
				{
					$orderByField=$columns[$orderby];
					$orderByDirection=$requestData["order"][0]["dir"];
				}

			}

			if($orderByField != '')
			{
				$this->db->order_by($orderByField,$orderByDirection);
			}
			if($requestData["length"] != -1)
			{
				$this->db->limit($requestData["length"],$requestData["start"]);
			}
			if($group_by != '')
			{
				$this->db->group_by($group_by);
			}
			return $this->db->get()->result_array();
	}

	
	function _update_custom($table,$field,$value, $data)
	{
		$this->db->where($field, $value);
		return $this->db->update($table, $data);
	}

	function accessDatabase($tablename,$selectString, $mode, $data_array, $where_array, $join_array="",$limit="",$where_in='',$where_in_array='')
	{
		if($mode == 'select')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '')
			{
				if(is_array($where_array))
				{
					$this->db->where($where_array);
				}
				else
				{
					$this->db->where($where_array, NULL, FALSE);
				}
			}

			if($limit != "")
			{
				if(count($limit)>1)
				{
					$this->db->limit($limit[0] , $limit[1]);
				}
				else
				{
					$this->db->limit($limit);
				}
			}
		}
		elseif($mode=='insert')
		{
			$this->db->insert($tablename,$data_array);
			return $this->db->insert_id();
		}
		elseif($mode=='update')
		{
			if($where_array != '')
			{
				if(is_array($where_array))
				{
					$this->db->where($where_array);
				}
				else
				{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			return $this->db->update($tablename,$data_array);
		}
		elseif($mode=='delete')
		{

			return $this->db->delete($tablename,$where_array);
			
		}
		elseif($mode == 'like')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			$this->db->like($where_array);
			if($join_array != '')
			{
				if(is_array($join_array) && !empty($join_array))
				{
					foreach ($join_array as $key => $value)
					{
						$this->db->or_like($key,$value);
					}
				}
			}
			if($data_array != '')
			{
				$this->db->having($data_array);
			}
		}
		elseif($mode=='orderby')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '')
			{
				if(is_array($where_array))
				{
					$this->db->where($where_array);
				}
				else
				{
					$this->db->where($where_array, NULL, FALSE);
				}
			}

			$this->db->order_by($data_array[0], $data_array[1]);
		}
		elseif($mode=='groupby')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			if($where_array != '')
			{
				if(is_array($where_array))
				{
					$this->db->where($where_array);
				}
				else
				{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			$this->db->group_by($data_array);
		}
		elseif($mode=='join_order' || $mode=='join_group' || $mode=='join_group_order' || $mode=='join')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			if(is_array($join_array) && !empty($join_array))
			{
				foreach ($join_array as $value)
				{
					$this->db->join($value[0],$value[1],'left');
				}
			}
			if($where_array != '')
			{
				if(is_array($where_array))
				{
					$this->db->where($where_array);
				}
				else
				{
					$this->db->where($where_array, NULL, FALSE);
				}
			}
			if(is_array($where_in_array) && !empty($where_in_array))
			{
				$this->db->where_in($where_in,$where_in_array);
			}

			if($mode=='join_order' && $data_array != '')
			{
				$this->db->order_by($data_array[0], $data_array[1]);
			}
			if($mode=='join_group' && $data_array != '')
			{
				$this->db->group_by($data_array);
			}
			if($mode=='join_group_order' && $data_array != '')
			{
				$this->db->order_by($data_array[0], $data_array[1]);
				$this->db->group_by($data_array[2]);
			}
			if($limit != "")
			{
				if(count($limit)>1)
				{
					$this->db->limit($limit[0] , $limit[1]);
				}
				else
				{
					$this->db->limit($limit);
				}
			}
		}
		elseif($mode == 'select_like')
		{
			$this->db->select($selectString);
			$this->db->from($tablename);
			if(is_array($where_array) && !empty($where_array))
			{
				foreach ($where_array as $key => $value)
				{
					$this->db->where($key,$value);
				}
			}
			 $this->db->like($data_array);
		}
		return $this->db->get();
	}



		public function uploadImage($foldername,$fileName)
		{

			if(!is_dir('uploads/'.$foldername))
			{
				@mkdir('./uploads/'.$foldername, 0777, TRUE);
			}

			if(!is_dir('uploads/'.$foldername.'/mediumsize'))
			{
				@mkdir('./uploads/'.$foldername.'/mediumsize', 0777, TRUE);
			}
			if(!is_dir('uploads/'.$foldername.'/smallsize'))
			{
				@mkdir('./uploads/'.$foldername.'/smallsize', 0777, TRUE);
			}
		
			
				$this->load->library('upload');
				$this->load->library('image_lib');
				$config['upload_path'] = './uploads/'.$foldername.'/';
				$config['allowed_types'] ='gif|jpg|png|jpeg';
				$this->upload->initialize($config);
				if($this->upload->do_upload($fileName))
				{		 
		
	           $img =  $this->upload->data();
				$this->load->library('image_lib');
			    $config['image_library'] = 'gd2';
			    $config['source_image'] = './uploads/'.$foldername.'/'.$img['file_name'];
				$config['new_image']='./uploads/'.$foldername.'/mediumsize/'.$img['file_name'];
				$config['create_thumb'] = FALSE;
				$config['maintain_ratio'] = TRUE;
				$config['width'] = 356;
				$config['height'] = 267;
				$config['master_dim']='width';
			    $this->image_lib->initialize($config);
				if ( ! $this->image_lib->resize())
				{
				    echo $this->image_lib->display_errors();
				}


				    $config['source_image'] = './uploads/'.$foldername.'/'.$img['file_name'];
					$config['new_image']='./uploads/'.$foldername.'/smallsize/'.$img['file_name'];
					$config['create_thumb'] = FALSE;
					$config['maintain_ratio'] = TRUE;
					$config['width'] =78;
					$config['height'] = 78;
					$config['master_dim'] ='width';
					$this->load->library('upload', $config);
				    $this->image_lib->initialize($config);
					if ( ! $this->image_lib->resize())
					{
					    echo $this->image_lib->display_errors();
					}

				return $img['file_name'];
				}			

		}

		function uniResize($source_image_path, $destination_image_path, $tn_w, $tn_h, $quality = 100, $wmsource = false)
		{
		$image_size_info = getimagesize($source_image_path);
		$imgtype = image_type_to_mime_type($image_size_info[2]);
		//get mime type of image
		#assuming the mime type is correct
		switch ($imgtype) {
		case 'image/jpeg':
		$source = imagecreatefromjpeg($source_image_path);
		break;
		case 'image/gif':
		$source = imagecreatefromgif($source_image_path);
		break;
		case 'image/png':
		$source = imagecreatefrompng($source_image_path);
		break;
		default:
		die('Invalid image type.');
		}
		#Figure out the dimensions of the image and the dimensions of the desired thumbnail
		$src_w = imagesx($source);
		$src_h = imagesy($source);
		#Do some math to figure out which way we'll need to crop the image
		#to get it proportional to the new size, then crop or adjust as needed
		$x_ratio = $tn_w / $src_w;
		$y_ratio = $tn_h / $src_h;
		if (($src_w <= $tn_w) && ($src_h <= $tn_h)) {
		$new_w = $src_w;
		$new_h = $src_h;
		} elseif (($x_ratio * $src_h) < $tn_h) {
		$new_h = ceil($x_ratio * $src_h);
		$new_w = $tn_w;
		} else {
		$new_w = ceil($y_ratio * $src_w);
		$new_h = $tn_h;
		}
		$newpic = imagecreatetruecolor(round($new_w), round($new_h));
		imagealphablending( $newpic, false );
		imagesavealpha( $newpic, true );
		imagecopyresampled($newpic, $source, 0, 0, 0, 0, $new_w, $new_h, $src_w, $src_h);
		$final = imagecreatetruecolor($tn_w, $tn_h);
		$black = imagecolorallocate($final, 0, 0, 0);
		$backgroundColor = imagecolortransparent($final, $black);
		//imagefill($final, 0, 0, $backgroundColor);
		//imagecopyresampled($final, $newpic, 0, 0, ($x_mid - ($tn_w / 2)), ($y_mid - ($tn_h / 2)), $tn_w, $tn_h, $tn_w, $tn_h);
		imagecopy($final, $newpic, (($tn_w - $new_w)/ 2), (($tn_h - $new_h) / 2), 0, 0, $new_w, $new_h);
		#if we need to add a watermark
		if ($wmsource) {
		#find out what type of image the watermark is
		$image_size_info    = getimagesize($wmsource);
		$imgtype = image_type_to_mime_type($image_size_info[2]);
		#assuming the mime type is correct
		/*	        switch ($imgtype) {
		case 'image/jpeg':
		$watermark = imagecreatefromjpeg($wmsource);
		break;
		case 'image/gif':
		$watermark = imagecreatefromgif($wmsource);
		break;
		case 'image/png':
		$watermark = imagecreatefrompng($wmsource);
		break;
		default:
		die('Invalid watermark type.');
		}*/
		$watermark = imagecreatefrompng($wmsource);
		#if we're adding a watermark, figure out the size of the watermark
		#and then place the watermark image on the bottom right of the image
		$wm_w = imagesx($watermark);
		$wm_h = imagesy($watermark);
		imagecopy($final, $watermark, $tn_w - $wm_w, $tn_h - $wm_h, 0, 0, $tn_w, $tn_h);
		}
		if (imagepng($final, $destination_image_path, 9)) {
		return true;
		}
		return false;
		}

	


}
