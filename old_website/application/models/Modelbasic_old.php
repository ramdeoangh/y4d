<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Modelbasic extends CI_Model{
	function __construct(){
		parent::__construct();
		$this->load->database();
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

	function unlinkImage($image_name_with_path,$imageName,$upload_path){
		if(file_exists($image_name_with_path)){
			if($imageName != ''){
				@unlink($upload_path.$imageName);
			}
		}
	}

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

	function _delete($table,$whereArray){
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
}
