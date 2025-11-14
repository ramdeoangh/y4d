<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beneficiarydetails extends CI_Controller 
{
	function __construct()
	{
	        parent::__construct();
	        $this->load->library('form_validation');
	}
	public function index()
	{

		$this->form_validation->set_error_delimiters('<div class="error">', '</div>');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'required');
		if($this->form_validation->run())
		{
			$email=$this->input->post("email", TRUE);
			$password=$this->input->post("password", TRUE);

			$userData=$this->modelbasic->getValues('beneficiary_credentials','id',array('email'=>$email,'password'=>md5($password),'status'=>1),'row_array');

			if(!empty($userData))
			{

				$data=array('status'=>'success','message'=>'You are successfully logged in');
				$data['ajax']=json_encode($data);
				$this->load->view('ajax_view',$data);

			}
			else
			{
				$data=array('status'=>'fail','message'=>'Invalid user name or password.');
				$data['ajax']=json_encode($data);
				$this->load->view('ajax_view',$data);

			}
			
		}
		else
		{
			if($this->input->is_ajax_request())
			{

						echo $this->form_validation->get_json();die;

			}
			else
			{
						$this->load->view('addbenificiery_view.php');
			}
		}
		

	}

	public function loadbeneficiary()
	{
		$data['beneficiary'] = $this->db->select('*')->from('beneficiary')->get()->result_array();

		$this->load->view('beneficiary_detail_view',$data);

	}public function getDistinct()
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

	
	public function logout()
	{
	  $this->session->sess_destroy();
	  redirect(base_url());
	}


	public function getAjaxdataObjects()
	{
		  $draw = intval($this->input->get("draw"));
	      $start = intval($this->input->get("start"));
		  $length = intval($this->input->get("length"));


		  $books =  $this->db->get("beneficiary");

		           $data = array();

		           foreach($books->result() as $r) 
		           {

		            $stateData = $this->db->select('name')->from('states')->where('id',$r->state)->get()->row_array();
		           	$distData = $this->db->select('name')->from('districts')->where('id',$r->dist)->get()->row_array();

		                $data[] = array(
		                     $r->beneficiary_name,
		                     $r->beneficiary_parent_name,
		                     $r->email,
		                     $r->start_date,
		                     $r->age_group,
		                     $stateData['name'],
		                     $distData['name'],
		                     $r->village,
		                     $r->programme_name,
		                     $r->association
		                );
		           }

		           $output = array(
		                "draw" => $draw,
		                  "recordsTotal" => $books->num_rows(),
		                  "recordsFiltered" => $books->num_rows(),
		                  "data" => $data
		             );
		           echo json_encode($output);
		          

	}
}
