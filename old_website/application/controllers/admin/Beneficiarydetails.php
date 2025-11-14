<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Beneficiarydetails extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if($this->session->userdata('user_id') =='')
		{
			redirect('admin/auth');
		}
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['state'] = $this->db->select('*')->from('states')->get()->result_array();
		$data['subview'] = 'admin/Beneficiarydetails/Beneficiarydetails_view';
		$this->load->view('admin/_main_layout', $data);
	}
	

	public function addedit()
	{
		//print_r($_POST);die;
		$beneficiary_detail_id = $_POST['beneficiary_detail_id'];
		$this->form_validation->set_rules('email', 'Email', 'required');
		$this->form_validation->set_rules('beneficiary_name', 'Beneficiary name', 'required');
		$this->form_validation->set_rules('beneficiary_parent_name', 'Name of Parents Beneficiaries ', 'required');
	
		if ($this->form_validation->run())
		{

			$email=$this->input->post("email", TRUE);
			$beneficiary_name=$this->input->post("beneficiary_name", TRUE);
			$beneficiary_parent_name=$this->input->post("beneficiary_parent_name", TRUE);
			$village=$this->input->post("village", TRUE);
			$dist=$this->input->post("dist", TRUE);
			$state=$this->input->post("state", TRUE);
			$programme_name=$this->input->post("programme_name", TRUE);
			$association=$this->input->post("association", TRUE);
			$age_group=$this->input->post('age_group',TRUE);
			//$start_date=str_replace("/","-",$this->input->post('start_date',TRUE));

			$start_date=date('Y-m-d',strtotime($this->input->post('start_date',TRUE)));


			$beneficiaryData = array('email'=>$email,'beneficiary_name'=>$beneficiary_name,'beneficiary_parent_name'=>$beneficiary_parent_name,'age_group'=>$age_group,'village'=>$village,'dist'=>$dist,'state'=>$state,'programme_name'=>$programme_name,'association'=>$association,'start_date'=>$start_date);
	
			if($beneficiary_detail_id != '' && $beneficiary_detail_id > 0)
			{
			
				$updated=$this->modelbasic->_update_custom('beneficiary','id',$beneficiary_detail_id,$beneficiaryData);

				if($updated > 0)
				{
					
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'Beneficiary detail updated successfully');
							redirect('admin/beneficiarydetail');
						}  
						$data=array('status'=>'success','message'=>'Beneficiary detail updated successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/beneficiarydetail');
					}  

					$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
					$data['ajax']=json_encode($data);
					$this->load->view('admin/ajax_view',$data);
				}
				
			}
			else
			{
			
				$result=$this->modelbasic->_insert('beneficiary',$beneficiaryData);

				if($result > 0)
				{   
						if(!$this->input->is_ajax_request())
						{
							$this->session->set_flashdata('success', 'Beneficiary detail added successfully');
							redirect('admin/beneficiarydetail');
						}  
						$data=array('status'=>'success','message'=>'Beneficiary detail added successfully');
					    $data['ajax']=json_encode($data);
					    $this->load->view('ajax_view',$data);
				}
				else
				{                      
					if(!$this->input->is_ajax_request())
					{
						$this->session->set_flashdata('error', 'Sorry something went wrong, please try again');
						redirect('admin/beneficiarydetail');
					}  

					$data=array('status'=>'fail','message'=>'Sorry Something went wrong, please try again');
					$data['ajax']=json_encode($data);
					$this->load->view('ajax_view',$data);
				} 

				
			}
	 
		}           
		else
		{
			if($this->input->is_ajax_request())
			{
				$data['ajax']=$this->form_validation->get_json();
				$this->load->view('admin/ajax_view',$data);
			}
			else
			{
				$data['subview'] = 'admin/Beneficiarydetails/Beneficiarydetails_view';
				$this->load->view('admin/_main_layout', $data);
			}
		}

	}



	public function getAjaxdataObjects()
	{

		$_POST['columns']='id,email,beneficiary_name,beneficiary_parent_name,start_date';
		$requestData = $_REQUEST;
		//print_r($requestData);die;
		$columns=explode(',',$this->input->post('columns', TRUE));
		$selectColumns = "id,email,beneficiary_name,beneficiary_parent_name,start_date";
		$totalData=$this->modelbasic->count_all_only('beneficiary');
		$totalFiltered=$totalData;
		$concatColumns='';
		//$result=$this->modelbasic->run_query('beneficiary',$requestData,$columns,$selectColumns,$concatColumns,'id');//->result_array();

		$result=$this->modelbasic->run_query('beneficiary',$requestData,$columns,$selectColumns,'','','','','','id','desc');
		
		if( !empty($requestData['search']['value']) )
		{
			$totalFiltered=count($result);
		}
		$data = array();
		$panelcolors= array('primary','info','danger','purple','success','warning','violet','indigo','blue','teal','green','orange','brown','grey','slate','pink');
		$textcolors=array('primary','info','danger','custom','success','warning');
		
		if(!empty($result))
		{
			
			foreach ($result as $row)
			{

				$nestedData=array();
				$nestedData['chk'] = '<div class="checkbox"><label for="check-'.$row["id"].'"><input type="checkbox" name="checkall['.$row["id"].']" class="control-primary case check-box"  id="check-'.$row["id"].'" data-index="'.$row["id"].'"></label></div>';

				$nestedData['id'] =$row["id"];

				$action='<td class="row-actions" style="text-align: center;"><a href="javascript:void(0);" onclick="openEditForm('.$row['id'].')"><i class="os-icon os-icon-edit-32" title="Edit"></i></a>&nbsp;&nbsp;<a href="javascript:void(0);" class="danger" onclick="deleteForm('.$row['id'].')"><i title="Delete" class="os-icon os-icon-ui-15"></i></a></td>';


				$active = '<div data-toggle="tooltip" data-title="Complete" class="status-pill green" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" checked="checked" data-donation_id="'.$row["id"].'"></div>';

				$deactive = '<div data-toggle="tooltip" data-title="Complete" class="status-pill red" data-original-title="" title=""><input style="display:none" type="checkbox" data-on-color="success" data-off-color="danger" data-on-text="Active" data-size="mini" data-off-text="Deactive" id="checkbox" class="switch user-status" data-donation_id="'.$row["id"].'"></div>';

				
				$nestedData['email'] = $row['email'];
				$nestedData['beneficiary_name'] =$row["beneficiary_name"];
				$nestedData['beneficiary_parent_name'] =$row["beneficiary_parent_name"];
				$nestedData['start_date'] =$row["start_date"];

				$nestedData['action'] = $action;
				$data[] = $nestedData;
			
		

				//echo front_base_url();die;
			}
		}
		//print_r($data);die;
		$json_data = array(
				"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
				"recordsTotal"    => intval( $totalData ),  // total number of records
				"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
				"data"            => $data   // total data array
				);
		$data['ajax']=json_encode($json_data);
		$this->load->view('ajax_view',$data);
		
	}

	function getEditFormData()
	{
		$beneficiary_detail_id=$this->input->post('beneficiary_detail_id',true);
		$responseArray = $this->db->select("id,email,beneficiary_name,beneficiary_parent_name,age_group,village,dist,state,programme_name,association, start_date")->from('beneficiary')->where('id',$beneficiary_detail_id)->get()->row_array();

		$responseArray['start_date'] = date('m/d/Y', strtotime(str_replace('/', '-', $responseArray['start_date'])));
		$data = $this->db->select("name,id")->from('districts')->where('id',$responseArray['dist'])->get()->row_array();
		$option = '';

		if(!empty($data))
		{
			$responseArray['dist'] .= '<option value="'.$data['id'].'">'.$data['name'].'</option>';
		}
	
		$data['ajax']=json_encode($responseArray);
		$this->load->view('ajax_view',$data);
	}

	public function change_status($id,$status)
	{
		
		$updateData=array('status'=>$status);
		$res=$this->modelbasic->_update_custom('beneficiary_credentials','id',$id,$updateData);

		if($res > 0)
	       {
	       		if($status == '1')
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'Beneficiary user activated successfully.');
	       				redirect('admin/beneficiary_credentials');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'Beneficiary user activated successfully.');
	       		}
	       		else
	       		{
	       			if(!$this->input->is_ajax_request())
	       			{
	       				$this->session->set_flashdata('success', 'Beneficiary user deactivated successfully.');
	       				redirect('admin/beneficiary_credentials');
	       			}  

	       			$responseArray=array('status'=>'success','message'=>'Beneficiary user deactivated successfully.');
	       		}
	       	
	      	}
	      	else
	      	{
	      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again');
	      	}

	      	$data['ajax']=json_encode($responseArray);
	      	$this->load->view('admin/ajax_view',$data);
	}
	function multiselect_action()
	{
	
		if(!empty($_POST))
		{
			//print_r($_POST);die;
			$check = $this->input->post('checkall',true);
		
			foreach($check as $key => $value)
			{
				if($this->input->post('listaction', TRUE) == '3')
				{
					
					$res=$this->modelbasic->_delete('beneficiary',$key);

						if($res > 0)
					       {

					       	if(!$this->input->is_ajax_request())
					       	{
					       		$this->session->set_flashdata('success', 'Beneficiary detail deleted successfully.');
					       		redirect('admin/beneficiarydetails');
					       	}  

					       	$responseArray=array('status'=>'success','message'=>'Beneficiary detail deleted successfully.');
					      }
				      	else
				      	{
				      		if(!$this->input->is_ajax_request())
				      		{
				      			$this->session->set_flashdata('error', 'Sorry something went wrong, please try again.');
				      			redirect('admin/beneficiarydetails');
				      		}  
				      		$responseArray=array('status'=>'fail','message'=>'Sorry something went wrong, please try again.');
				      	}

				  }

			}

		      	$data['ajax']=json_encode($responseArray);
		      	$this->load->view('admin/ajax_view',$data);
		}
	}
	function delete()
	{	
		$beneficiary_detail_id=$_POST['beneficiary_detail_id'];
		$res=$this->modelbasic->_delete('beneficiary',$beneficiary_detail_id);
		
		if($res == 1)
		{
			echo TRUE;
		}
		else
		{
			echo FALSE;
		}
		
	}


	public function getDistinct()
		{
			$stateId = $_POST['stateId'];
			if(!empty($stateId))
			{
				$allState = $this->db->select('*')->from('districts')->where('state_id',$stateId)->get()->result_array();
				?>
				
				<option value="" disabled>Select Districts</option>
				<?php
				  foreach ($allState as $key => $value)
				  {
				?>
				    <option value="<?php echo $value['id']?>"><?php echo $value['name']?></option>
				    <?php
				     }
				    
				    ?>
				

				<?php


			}

		}


		    public function add_csv()
		      {
		          $this->load->library('upload');
		          $this->load->library('image_lib');
		          $this->load->library('csvimport');
		          if($_FILES['csvfile']['size'] != 0)
		          {
		              $ext=pathinfo($_FILES['csvfile']['name']);
		              if($ext['extension'] == 'csv')
		              {
		                  $upload_path='./uploads/csv/';

		                      if(!is_dir($upload_path))
		                      {
		                          @mkdir($upload_path, 0777, TRUE);
		                      }
		                      if(!is_dir($upload_path.'beneficiary/'))
		                      {
		                          @mkdir($upload_path.'beneficiary/', 0777, TRUE);
		                      }
		                  $config['upload_path'] = './uploads/csv/beneficiary/';
		              }
		              $config['allowed_types'] ='csv';
		              $this->upload->initialize($config);
		              if (!$this->upload->do_upload('csvfile'))
		              {
		                  $this->form_validation->set_message('image_upload', $this->upload->display_errors());
		              }
		              else
		              {
		                  $data =  $this->upload->data();
		                  if($ext['extension'] == 'csv')
		                  {
		                      $file_path =  './uploads/csv/beneficiary/'.$data['file_name'];
		                      $beneficiaryData=$this->csvimport->get_array($file_path);
		                      if(!empty($beneficiaryData))
		                      {
		                          $i=1;
		                          $log='';
		                          $err=0;
		                          foreach($beneficiaryData as $reuests)
		                        {
		                        	
		                          	$err=0;

		                                if($reuests['beneficiary_name'] == '')
		                                {
		                                    $log.='Beneficiary name is missing on line number: '.$i.'</br>';
		                                    $err++;
		                                }
		                                if($reuests['beneficiary_parent_name'] == '')
		                                {
		                                    $log.='Beneficiary parent name is missing on line number: '.$i.'</br>';
		                                    $err++;
		                                }

		                                if($reuests['email'] == '')
		                                {
		                                    $log.='email is missing on line number: '.$i.'</br>';
		                                    $err++;
		                                } 
		                                           
		                            if($err == 0)
		                            {

		                            	$parts = explode('/',$reuests['start_date']);
		                            	$start_date = $parts[2] . '-' . $parts[1] . '-' . $parts[0];

		                            	$stateData = $this->db->select('id')->from('states')->where('name',$reuests['state'])->get()->row_array();
		                            	$distData = $this->db->select('id')->from('districts')->where('name',$reuests['dist'])->get()->row_array();

		                              $data=array('beneficiary_name'=>$reuests["beneficiary_name"],'beneficiary_parent_name'=>$reuests['beneficiary_parent_name'],'age_group'=>$reuests['age_group'],'state'=>$stateData['id'],'dist'=>$distData['id'],'village'=>$reuests['village'],'email'=>$reuests['email'],'programme_name'=>$reuests['programme_name'],'association'=>$reuests['association'],'start_date'=>$start_date);

		                              $insert_data=$this->modelbasic->_insert('beneficiary',$data);
		                            }
		                            $i++;
		                          }
		                         
		                            if(empty($log))
		                            {
		                            	$this->session->set_flashdata('success', 'Beneficiary details uploaded Successfully.');
							       		redirect('admin/beneficiarydetails');
		                            }
		                             else
		                             {

		                             	$this->session->set_flashdata('csv_error', $log);
		                             	redirect('admin/beneficiarydetails');
		                            }
		                        unlink($file_path);
		                        $data['ajax']=json_encode($responseArray);
		                        $this->load->view('admin/ajax_view',$data);
		                      }
		                  }
		              }


		      }
		      else
		      {
		      	$this->session->set_flashdata('csv_error','Please select file');
		      	redirect('admin/beneficiarydetails');
		      }

		  }

}
