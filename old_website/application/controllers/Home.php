<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller
 {
 	public function __construct()
 		{
 			parent::__construct();
 			$this->load->model('modelbasic');
 		}
 		public function index($event_id='')
 		{
 			$data['partners'] = $this->db->select('*')->from('partner')->where('status',1)->get()->result_array();
 			$data['testimonials'] = $this->db->select('*')->from('testimonial')->where('status',1)->get()->result_array();

 			$data['events'] = $this->db->select('E.*,EI.image')->from('event as E')->join('event_images as EI','E.id=EI.event_id','left')->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->limit(3)->get()->result_array();
 			$data['event_details'] = $this->db->select('E.*,EI.image')->from('event as E')->join('event_images as EI','E.id=EI.event_id','left')->where('E.id',$event_id)->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->get()->result_array();

 			/*$data['album']=$this->db->select('*')->from('album')->where('status','1')->get()->result_array();*/
 
 			$data['featured_album']=$this->db->select('id,category')->from('album')->where('featured',1)->where('status',1)->get()->result_array();

 			$data['featured_album_images']=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',1)->limit('6')->get()->result_array();

 			$data['other_featured_images']=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',0)->where('G.featured',1)->limit('3')->get()->result_array();

 			$this->load->view('home_view',$data);
 		}
	public function who_are_we()
	{
		$data['advisors'] =$this->db->select('*')->from('advisors')->where('status',1)->get()->result_array();
		$data['partners'] = $this->db->select('*')->from('partner')->where('status',1)->get()->result_array();
		//$advisors = $this->modelbasic->getValues('coreteam','*',array('status'=>1),'');

		//print_r($data['advisors']);die;
		$this->load->view('who_are_we_view',$data);
	}
	public function what_we_do(){
		$this->load->view('what_we_do_view');
	}
	public function social_impact_block()
	{
		$this->load->view('ajax-lightbox-gallery/social_impact');
	}
	public function social_impact()
	{
		$this->load->view('social_impact_view');
	}
	public function citizen_empowerment()
	{
		$this->load->view('citizen_empowerment_view');
	}
	public function citizen_empowerment_block()
	{
		$this->load->view('ajax-lightbox-gallery/citizen_empowerment');
	}

	public function volunteer_block()
	{
		$this->load->view('ajax-lightbox-gallery/volunteer_engagement');
	}
	
	public function youth_empowerment()
	{
		$this->load->view('youth_empowerment_view');
	}
	
	public function children_upliftment()
	{
		$this->load->view('children_upliftment_view');
	}
	
	public function livelihood()
	{
		$this->load->view('livelihood_view');
	}

	public function volunteer_engagement()
	{
		$this->load->view('volunteer_engagement_view');
	}
	
	public function forCorporate()
	{
		$this->load->view('forCorporate_view');
	}

	public function contact_us()
	{
		$this->load->view('contact_us_view');
	}
	
	public function partnership()
	{
		$this->load->view('partnership_view');
	}
	

	public function events()
	{
		//$events = $this->modelbasic->getValues('event','*',array('status'=>1),'');

		$data['events'] = $this->db->select('E.*,EI.image')->from('event as E')->join('event_images as EI','E.id=EI.event_id','left')->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->get()->result_array();

		$this->load->view('events_view',$data);
	}
	public function event_details($event_id='')
	{
		//$event_details = $this->db->select('*')->from('event')->get()->result_array();
		$data['event_details'] = $this->db->select('E.*,EI.image')->from('event as E')->join('event_images as EI','E.id=EI.event_id','left')->where('E.id',$event_id)->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->get()->result_array();
		$data['eventImages']=$this->db->select('image')->from('event_images')->where('event_id',$event_id)->get()->result_array();
		$this->load->view('event_details_view',$data);
	}
	public function causes()
	{
		//$data['causes'] = $this->db->select('*')->from('causes')->get()->result_array();

		$data['causes'] = $this->db->select('E.*,EI.image')->from('causes as E')->join('cause_images as EI','E.id=EI.cause_id','left')->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->get()->result_array();

		$this->load->view('causes_view',$data);
	}

	public function cause_details($cause_id='')
	{
		//$data['causes'] = $this->db->select('*')->from('causes')->get()->result_array();
		$data['cause_details'] = $this->db->select('E.*,EI.image')->from('causes as E')->join('cause_images as EI','E.id=EI.cause_id','left')->where('E.id',$cause_id)->where('E.status',1)->where('EI.coverImage',1)->group_by('E.id')->get()->result_array();
		$data['causeImages']=$this->db->select('image')->from('cause_images')->where('cause_id',$cause_id)->get()->result_array();
		$this->load->view('cause_details_view',$data);
	}

	public function promoting_employability()
	{

		$data['promoting_employability'] = $this->db->select('A.*,G.*')->from('album as A')->join('gallery as G','G.album_id=A.id')->where('A.category','Skilling')->where('A.status',1)->limit(6)->get()->result_array();
		$this->load->view('promoting_employability_view',$data);
	}
	public function career_counselling()
	{
		$data['career_counselling'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Plan Your Future')->where('A.status',1)->limit(6)->get()->result_array();

		
		$this->load->view('career_counselling_view',$data);
	}
	public function purpose()
	{
		

		$data['book_for_purpose'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Book 4 Purpose')->where('A.status',1)->limit(6)->get()->result_array();
		$this->load->view('purpose_view',$data);
	}

	public function women_empowerment()
	{

		$data['women_empower'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Women Empowerment')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('women_empower_view',$data);
	}
	public function digitization()
	{
	

		$data['digitization'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Digitization of schools')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('digitization_view',$data);
	}

	public function promoting()
	{
	

		$data['promoting'] = $this->db->select('A.*,G.*')->from('album as A')->join('gallery as G','G.album_id=A.id')->where('A.category','Promoting Sports')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('promoting_view',$data);
	}
	public function combating()
	{

		$data['combating_malnutrition'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Combating Malnutrition')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('combating_view',$data);
	}

	public function environmental()
	{

		$data['environmental'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Environmental Conservation')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('environmental_view',$data);
	}

	public function krishi_udoyg()
	{
		$data['krishi_udyog'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Krishi Udyog Vikas Kendra')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('krishi_udyog_view',$data);
	}

	public function krishi_gurukul()
	{
		$data['krishi_gurukul'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Krishi Gurukul')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('krishi_gurukul_view',$data);
	}

	public function smridh_kisan()
	{
		$data['smridh_kisan'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Samridh Kisan')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('smridh_kisan_view',$data);
	}

	public function new_india_conclave()
	{

		$data['new_india_conclave'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','New India Conclave')->where('A.status',1)->limit(6)->get()->result_array(); 

		$this->load->view('new_india_conclave_view',$data);
	}

	public function indis_first()
	{

		$data['indis_1st'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Indis 1st')->where('A.status',1)->limit(6)->get()->result_array(); 

		$this->load->view('indis_first_view',$data);
	}


	public function pillars_of_new_india()
	{

		$data['pillars_of_new_india'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Pillars of New India')->where('A.status',1)->limit(6)->get()->result_array(); 

		$this->load->view('pillars_of_new_india_view',$data);
	}


	public function young_thinkers()
	{
		$data['young_thinkers'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Young Thinkers Series')->where('A.status',1)->limit(6)->get()->result_array(); 

		$this->load->view('young_thinkers_view',$data);
	}

	public function become_volunteer()
	{

		$data['become_volunteer'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Become Volunteer')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('become_volunteer_view',$data);
	}
	public function chapters()
	{

		$data['chapters'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Chapters')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('chapters_view',$data);
	}

	public function employee_engagement()
	{
		$data['employee_engagement'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Facilitate Employee Engagement')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('employee_engagement_view',$data);
	}
	public function csrProjects()
	{

		$data['csrProjects'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','CSR Projects')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('csrProjects_view',$data);
	}
	public function consultancyServices()
	{
		$data['consultancyServices'] = $this->db->select('A.*,EI.*')->from('album as A')->join('gallery as EI','EI.album_id=A.id')->where('A.category','Consultancy Services for implementation of CSR')->where('A.status',1)->limit(6)->get()->result_array();

		$this->load->view('consultancyServices_view',$data);
	}
	public function loadGallery()
	{
		$data['album_coverimage']=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','1')->where('A.status','1')->limit(6)->get()->result_array();

		$data['media']=$this->db->select('*')->from('mediatalk')->where('status','1')->limit(3)->get()->result_array();


		$this->load->view('gallery_mediatalk_view',$data);
	}
	public function loadMediatalk()
	{
		$data['media']=$this->db->select('*')->from('mediatalk')->where('status','1')->get()->result_array();

		$this->load->view('mediatalk_view',$data);
	}
	

	/*public function donate($cause_id='')
	{
		if($cause_id!='')
		{
			$res = $this->db->select('category')->from('causes')->where('id',$cause_id)->where('status','1')->get()->row_array();
			$data['causesViewId'] = $cause_id; 

			$data['cat_array'] = explode(',',$res['category']);
		}
		else
		{
			$data['causes'] = $this->db->select('cause_name,id')->from('causes')->where('status','1')->get()->result_array();
			$data['causesViewId'] = 0; 
		}
		
		$this->load->view('donate_view',$data);
	}*/

		public function get_catory()
			{
				$res = $this->db->select('category')->from('causes')->where('id',$_POST['cause_id'])->get()->row_array();
				$cat_array = explode(',',$res['category']);
				?>
				<option value="" disabled>Select category</option>
				<?php
				if(!empty($cat_array))
				{
					foreach ($cat_array as $value) 
					{ ?>
						<option  value="<?php echo $value?>" ><?php echo $value;?></option>
					<?php
					}
				}
			}

		public function donation()
		{
			$this->load->library('form_validation');
			$donationdetails=$_POST['donation_name'];
			$this->form_validation->set_rules('fullname', 'fullname', 'required');

			$this->form_validation->set_rules('localaddress', 'local address', 'required');

			$this->form_validation->set_rules('pinCode', 'Pincode','required');
			$this->form_validation->set_rules('city', 'city','required');

			$this->form_validation->set_rules('email', 'email','required');

			$this->form_validation->set_rules('mobileno', 'mobileno', 'required|integer|max_length[10]');
			if($this->form_validation->run())
			{
				$fullname=$this->input->post('fullname',TRUE);
				$localaddress=$this->input->post('localaddress',TRUE);
				$pancard=$this->input->post('pancard',TRUE);
				$pinCode=$this->input->post('pinCode',TRUE);
				$city=$this->input->post('city',TRUE);
				$email=$this->input->post('email',TRUE);
				$mobileno=$this->input->post('mobileno',TRUE);
				$cat_details=$this->input->post('cat_details',TRUE);
				if($donationdetails!='')
				{
					$donation_details=$donationdetails;
				}
				else
				{
					$donation_details=$this->input->post('donation_details',TRUE);	
				}
				$cat_details_array='';
				if(!empty($_POST['cat_details']))
				{
					$cat_details_array = implode(",",$_POST['cat_details']);

				}

				$insertData=array('fullname'=>$fullname,'localaddress'=>$localaddress,'pancard'=>$pancard,'email'=>$email,'mobileno'=>$mobileno,'donation_details'=>$donation_details,'cat_details'=>$cat_details_array,"date"=>date('Y-m-d'));

				$this->session->set_userdata('tempdataformemdonation',$insertData);	
				$data=array('status'=>'success','message'=>'Form submitted successfully','value'=>'1');
				echo json_encode($data);
			}
			else
			{
				if($this->input->is_ajax_request())
				{	

					echo $this->form_validation->get_json();die;
				}
				else
				{
					$this->load->view('donate_view');				

				}
			}
		}
		public function gallery_image_preview()
		{
			$id=$this->input->post('id',true);
			$image=$this->db->select('image,description')->from('gallery')->where('id',$id)->get()->row_array()
			?>
				<div class="cbp-l-inline home-list-pop" style="background:none;padding:15px;">
					<div class="cbp-l-inline-left">
						<a href="<?php echo base_url();?>uploads/gallery/<?php if(!empty($image['image'])){ echo $image['image'];} ?>" class="cbp-lightbox">
							<img src="<?php echo base_url();?>uploads/gallery/<?php if(!empty($image['image'])){ echo $image['image'];} ?>" style="height:100%;width:100%;" alt="<?php echo $image['image'];?>">
						</a>
					</div>
					<div class="cbp-l-inline-right">
						<h3 class="center">Description</h3>
						<div class="cbp-l-inline-desc"><p style="padding:10px;"><?php echo $image['description'];?></p></div>
					</div>
	        	</div>
			<?php

		}
		public function fetch_album_images()
		{
			
						
						$album_id=$this->input->post('album_id',true);
						$text   = "gallery-";
						

						if( strpos( $album_id, $text ) !== false) 
						{
							$explodeId = explode("-",$album_id);
						   $albumImages=$this->db->select('id,image,description')->from('gallery')->where('album_id',$explodeId[1])->get()->result_array();
						   ?>
						   	<div class="cbp-l-inline home-list-pop" style="background:none;padding:15px;">
						           <div class="cbp-slider">
						               <ul class="cbp-slider-wrap">
						               	<?php
						               	foreach ($albumImages as $value) 
						               	{ ?>
						               		<li class="cbp-slider-item">
						               			<div class="cbp-l-inline-left" style="padding-left:20px;">
						               				<a href="<?php echo base_url();?>uploads/gallery/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" class="cbp-lightbox">
						   	            		   		<img src="<?php echo base_url();?>uploads/gallery/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" style="height:100%;width:100%;" alt="<?php echo $value['image'];?>">
						   	            		   	</a>
						   	            		</div>
						   	            		<div class="cbp-l-inline-right">
						   	            			<h3 class="center">Description</h3>
						   	            		   <div class="cbp-l-inline-desc"><p style="padding:10px;"><?php echo $value['description'];?></p></div>
						   	            		</div>
						               		</li>

						               	<?php
						               	}
						               	?>
						               </ul>
						   	    </div>
						   	</div>
						   <?php
						 
						}
						else
						{
							$explodeId = explode("-",$album_id);
							$mediaImages=$this->db->select('*')->from('mediatalk')->where('id',$explodeId[1])->where('status','1')->get()->result_array();
							?>

								<div class="cbp-l-inline home-list-pop" style="background:none;padding:15px;">
							        <div class="cbp-slider">
							            <ul class="cbp-slider-wrap">
							            	<?php
							            	foreach ($mediaImages as $value) 
							            	{ 
							            		if($value['image'] != "")
							            		{
							            			?>
							            		<li class="cbp-slider-item">
							            			<div class="cbp-l-inline-left" style="padding-left:20px;">
							            				<a href="<?php echo base_url();?>uploads/MediatalkImage/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" class="cbp-lightbox">
								            		   		<img src="<?php echo base_url();?>uploads/MediatalkImage/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" style="height:100%;width:100%;" alt="<?php echo $value['image'];?>">
								            		   	</a>
								            		</div>
							            		</li>

							            	<?php
							            	}
							            	 
							         }//foreach
							            	?>
							            	<?php
							            	foreach ($mediaImages as $value) 
							            	    {
								            	 if(isset($value['video']) && $value['video'] != "")
								            	{
					            		  			 if(!file_exists(FCPATH.'uploads/MediatalkImage/'.$value['link']))
					            		  			{
					            		  				$str = $value['link'];
					            						if (strpos($str, 'facebook') !== false) 
					            						{

								            		?>
					            		            		<li class="cbp-slider-item">
			    							  				   <iframe 
			    			   									  src="https://www.facebook.com/plugins/video.php?href=<?php echo $value['link'];?>" width="370" height="250" style="border:none;overflow:hidden" 
			    			   									  scrolling="no" frameborder="0" allowTransparency="true" allowFullScreen="true"
			    			   									></iframe>
					            		            		</li>

								            		<?php
								            	}
								            	else
								            	{
								            		$link =  str_replace("/watch?v=","/embed/",$value['link']);
								            		?>
				        		            		<li class="cbp-slider-item">
									  				  <iframe width="370" height="250" src="<?php echo $link ;?>" frameborder="0" allowfullscreen></iframe>
				        		            		</li>

								            		<?php
								            	}
								            }
								            else
								            {
								            	?>
				        		            		<li class="cbp-slider-item">
									  				  <video width="370" height="250" controls src="<?php echo base_url()?>uploads/MediatalkImage/<?php echo $medias['link'];?>" > </video>
				        		            		</li>
								            	<?php
								            }
								           }

							            	    }?>
							            </ul>
								    </div>
								</div>

								<?php
							
						}
						
						?>
				
						<?php
					
		}


		public function loadmore_homegallery()
		{
			$featured_album_images=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',1)->limit(6)->get()->result_array();
			if(!empty($featured_album_images))
			{
				foreach ($featured_album_images as $value) 
				{
					$featuredimage[]=$value['id'];
				}
			}
			else
			{
				$featuredimage=array();
			}

			
			$load_featured_album_images=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',1)->where_not_in('G.id',$featuredimage)->get()->result_array();


			$other_featured_images=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',0)->where('G.featured',1)->limit(3)->get()->result_array();

			if(!empty($other_featured_images))
			{
				foreach ($other_featured_images as $other) 
				{
					$otherfeaturedimage[]=$other['id'];
				}
			}
			else
			{
				$otherfeaturedimage=array();
			}
			$load_other_featured_images=$this->db->select('A.id as albumId,A.category,G.id,G.image,G.album_id,G.description')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.featured',0)->where('G.featured',1)->where_not_in('G.id',$otherfeaturedimage)->get()->result_array();
			$totalimage=count($load_featured_album_images)+count($load_other_featured_images);
			$blockloop=$totalimage/6;
			for($i=1;$i<=$blockloop+1;$i++)
			{ ?>
				<div class="cbp-loadMore-block<?php echo $i ?>">
				   <?php
				   $j=0;
				   foreach ($load_featured_album_images as $key=>$value) 
				   {
					   	if($j < 3){
					   		?>
					   		<div class="cbp-item web-design <?php echo $value['album_id']?>">
					   		   <a href="<?php echo $value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
					   		       <div class="cbp-caption-defaultWrap">
					   		           <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
					   		       </div>
					   		       <div class="cbp-caption-activeWrap">
					   		           <div class="cbp-l-caption-alignLeft">
					   		               <div class="cbp-l-caption-body">
					   		                  <?php
					   		                    $string = $value['description'];
					   		                     if (strlen($string) > 70) 
					   		                     {
					   		                        $stringCut = substr($string, 0, 70);
					   		                        $string = substr($stringCut, 0, strrpos($stringCut, ' ')); 
					   		                     }
					   		                     ?>
					   		                   <div class="cbp-l-caption-title"><?php echo $string;?></div>
					   		               </div>
					   		           </div>
					   		       </div>
					   		   </a>
					   		</div>
					   		<?php
					   		array_shift($load_featured_album_images);
					   		$load_featured_album_images=array_values($load_featured_album_images);
					   	}else{
					   		break;
					   	}
					   	$j++;
				   }
				   ?>

				   <?php
				   $k=0;
				   foreach ($load_other_featured_images as $other_featured) 
				   {
				   	   if($k < 3){
				       ?>
				       <div class="cbp-item web-design other">
				          <a href="<?php echo $other_featured['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
				              <div class="cbp-caption-defaultWrap">
				                  <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($other_featured['image'])){ echo $other_featured['image'];} ?>" alt="<?php echo $other_featured['image'];?>">
				              </div>
				              <div class="cbp-caption-activeWrap">
				                  <div class="cbp-l-caption-alignLeft">
				                      <div class="cbp-l-caption-body">
				                         <?php 
				                           $string = $other_featured['description'];
				                            if (strlen($string) > 70) 
				                            {
				                               $stringCut = substr($string, 0, 70);
				                               $string = substr($stringCut, 0, strrpos($stringCut, ' ')); 
				                            }
				                            ?>
				                          <div class="cbp-l-caption-title"><?php echo $string;?></div>
				                      </div>
				                  </div>
				              </div>
				          </a>
				      </div>
				   <?php
						array_shift($load_other_featured_images);
					   		$load_other_featured_images=array_values($load_other_featured_images);
					   	}else{
					   		break;
					   	}
					   	$k++;
				   }
				   ?>
				</div>
				<?php
			}

			?>
			<?php
		}

/*		public function loadmore_globalgallery()
		{
			$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','1')->where('A.status','1')->limit(6)->get()->result_array();
			if(!empty($album_coverimage))
			{
				foreach ($album_coverimage as $cover) 
				{
					$albumcover[]=$cover['albumId'];
				}
			}
			else
			{
				$albumcover=array();
			}
			
			$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','1')->where('A.status','1')->where_not_in('A.id',$albumcover)->get()->result_array();
			$total_loop=count($load_album_coverimage)/6;
			for($i=1;$i<=$total_loop+1;$i++)
			{ ?>
				<div class="cbp-loadMore-block<?php echo $i ?>">
				   <?php
				   $l=0;
				   foreach ($load_album_coverimage as $key=>$value) 
				   {
					   	if($l < 6){
					   		?>
					   			<div class="cbp-item web-design">
					   		        <a href="<?php echo $value['albumId'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
					   		            <div class="cbp-caption-defaultWrap">
					   		               <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
					   		            </div>
					   		            <div class="cbp-caption-activeWrap">
					   		                <div class="cbp-l-caption-alignLeft">
					   		                    <div class="cbp-l-caption-body">
					   		                        <div class="cbp-l-caption-title"><?php echo $value['category'];?></div>
					   		                    </div>
					   		                </div>
					   		            </div>
					   		        </a>
					   		    </div>
					   		<?php
					   		array_shift($load_album_coverimage);
					   		$load_album_coverimage=array_values($load_album_coverimage);
					   	}else{
					   		break;
					   	}
					   	$l++;
				   }
				   ?>
				</div>
				<?php
			}
			?>
			<?php
		}*/



		public function loadmore_globalgallery()
		{
			$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','1')->where('A.status','1')->limit(6)->get()->result_array();
			if(!empty($album_coverimage))
			{
				foreach ($album_coverimage as $cover) 
				{
					$albumcover[]=$cover['albumId'];
				}
			}
			else
			{
				$albumcover=array();
			}
			
			$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','1')->where('A.status','1')->where_not_in('A.id',$albumcover)->get()->result_array();
			$mediaImages=$this->db->select('id')->from('mediatalk')->where('status','1')->limit(3)->get()->result_array();

			if(!empty($mediaImages))
			{
				foreach ($mediaImages as $cover) 
				{
					$Ids[]=$cover['id'];
				}
			}
			else
			{
				$Ids=array();
			}
			
			$load_mediaImages=$this->db->select('id,image')->from('mediatalk')->where('status','1')->where_not_in('id',$Ids)->get()->result_array();

			$loadVideos=$this->db->select('id,video,link')->from('mediatalk')->where('status','1')->where_not_in('id',$Ids)->get()->result_array();

			$total_loop=count($load_mediaImages)/6;
			for($i=1;$i<=$total_loop+1;$i++)
			{ ?>
				<div class="cbp-loadMore-block<?php echo $i ?>">
				   <?php
				   $q=0;
				      foreach ($load_album_coverimage as $key=>$value) 
				      {
				   	   	if($q < 6){
				   	   		?>
				   	   			<div class="cbp-item web-design gallery">
				   	   		        <a href="<?php echo "gallery-".$value['albumId'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
				   	   		            <div class="cbp-caption-defaultWrap">
				   	   		               <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
				   	   		            </div>
				   	   		            <div class="cbp-caption-activeWrap">
				   	   		                <div class="cbp-l-caption-alignLeft">
				   	   		                    <div class="cbp-l-caption-body">
				   	   		                        <div class="cbp-l-caption-title"><?php echo $value['category'];?></div>
				   	   		                    </div>
				   	   		                </div>
				   	   		            </div>
				   	   		        </a>
				   	   		    </div>
				   	   		<?php
				   	   		array_shift($load_album_coverimage);
				   	   		$load_album_coverimage=array_values($load_album_coverimage);
				   	   	}else{
				   	   		break;
				   	   	}
				   	   	$q++;
				      }
				   $l=0;
				   foreach ($load_mediaImages as $key=>$value) 
				   {
					   	if($l < 3)
					   	{

					   		if($value['image'] != "")
					   		 {
					   		?>
					   			<div class="cbp-item web-design media">
					   		        <a href="<?php echo "media-".$value['id'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
					   		            <div class="cbp-caption-defaultWrap">
					   		              <img src="<?php echo base_url();?>uploads/MediatalkImage/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
					   		            </div>
					   		        </a>
					   		    </div>
					   		<?php
					   		array_shift($load_mediaImages);
					   		$load_mediaImages=array_values($load_mediaImages);
					   	 }
					   }
					   else
					   {
					   		break;
					   	}
					   	$l++;
				   }

				   $p=0;

				      foreach ($loadVideos as $key=>$value) 
				      {
				   	   	if($p < 3)
				   	   	{

				   	   		if(isset($value['video']) && $value['video'] != "")
				   	   		  {
				   	   		   if(!file_exists(FCPATH.'uploads/MediatalkImage/'.$value['link']))

				   	   		   {
				   	   		        $str = $value['link'];
				   	   		      if (strpos($str, 'facebook') !== false) 
				   	   		      {
				   	   		?>
				   	   			<div class="cbp-item web-design media">
				   	   		        <a href="<?php echo "media-".$value['id'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
				   	   		            <div class="cbp-caption-defaultWrap">
				   	   		              <img src="<?php echo base_url();?>uploads/MediatalkImage/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
				   	   		            </div>
				   	   		        </a>
				   	   		    </div>
				   	   		<?php
				   	   	}
				   	   	else
				   	   	{
				   	   		$link =  str_replace("/watch?v=","/embed/",$value['link']);
				   	   		?>
				   	   		 <div class="cbp-item web-design media">
				   	   		    <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
				   	   		        <div class="cbp-caption-defaultWrap">
				   	   		          <iframe width="370" height="200" src="<?php echo $link ;?>" frameborder="0" allowfullscreen></iframe>
				   	   		        </div>
				   	   		    </a>
				   	   		</div>
				   	   		<?php
				   	   	}
				   	   }
				   	   else
				   	   {
				   	   	?>
				   	   	 <div class="cbp-item web-design media">
				   	   	    <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
				   	   	        <div class="cbp-caption-defaultWrap">
				   	   	         <video width="370" height="200" controls src="<?php echo base_url()?>uploads/MediatalkImage/<?php echo $value['link'];?>" > </video>
				   	   	        </div>
				   	   	    </a>
				   	   	</div>
				   	   	<?php
				   	   }
				   	}
				   	   		array_shift($loadVideos);
				   	   		$loadVideos=array_values($loadVideos);
				   	   	 
				   	   }
				   	   else
				   	   {
				   	   		break;
				   	   	}
				   	   	$p++;
				      }
				   ?>
				</div>
				<?php
			}
			?>
			
			<?php
		}


		public function loadmore_gallery($category_name='')
		{
			//echo $category_name;die;
			if($category_name == 1)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Skilling')->where('A.status','1')->limit(6)->get()->result_array();

			}
			else if($category_name == 2)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Plan Your Future')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 3)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Book 4 Purpose')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 4)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Women Empowerment')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 5)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Digitization of schools')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 6)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Promoting Sports')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 7)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Combating Malnutrition')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 8)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Environmental Conservation')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 9)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Krishi Udyog Vikas Kendra')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 10)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Krishi Gurukul')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 11)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Samridh Kisan')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 12)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','New India Conclave')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 13)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Indis 1st')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 14)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Pillars of New India')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 15)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Young Thinkers Series')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 16)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Become Volunteer')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 17)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Chapters')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 18)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Facilitate Employee Engagement')->where('A.status','1')->limit(6)->get()->result_array();
			}else if($category_name == 19)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','CSR Projects')->where('A.status','1')->limit(6)->get()->result_array();
			}
			else if($category_name == 20)
			{
				$album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Consultancy Services for implementation of CSR')->where('A.status','1')->limit(6)->get()->result_array();
			}
			
			
			if(!empty($album_coverimage))
			{
				foreach ($album_coverimage as $cover) 
				{

					$albumcover[]=$cover['image_id'];
				}
			}
			else
			{
				$albumcover=array();
			}

			if($category_name == 1)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Skilling')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 2)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Plan Your Future')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 3)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('G.coverImage','0')->where('A.category','Book 4 Purpose')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 4)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Women Empowerment')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 5)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Digitization of schools')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 6)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Promoting Sports')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 7)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Combating Malnutrition')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 8)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Environmental Conservation')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 9)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Krishi Udyog Vikas Kendra')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 10)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Krishi Gurukul')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 11)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Samridh Kisan')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 12)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','New India Conclave')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 13)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Indis 1st')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 14)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Pillars of New India')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 15)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Young Thinkers Series')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 16)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Become Volunteer')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 17)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Chapters')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			else if($category_name == 18)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Facilitate Employee Engagement')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 19)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','CSR Projects')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}else if($category_name == 20)
			{
				$load_album_coverimage=$this->db->select('G.image,A.id as albumId,A.category,G.id as image_id')->from('gallery as G')->join('album as A','A.id=G.album_id')->where('A.category','Consultancy Services for implementation of CSR')->where('A.status','1')->where_not_in('G.id',$albumcover)->get()->result_array();
			}
			
			
		

			$total_loop=count($load_album_coverimage)/6;

			for($i=1;$i<=$total_loop+1;$i++)
			{ ?>
				<div class="cbp-loadMore-block<?php echo $i ?>">
				   <?php
				   $l=0;
				   foreach ($load_album_coverimage as $key=>$value) 
				   {
					   	if($l < 6){
					   		?>
					   			<div class="cbp-item web-design">
					   		        <a href="<?php echo $value['image_id'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
					   		            <div class="cbp-caption-defaultWrap">
					   		               <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
					   		            </div>
					   		            <div class="cbp-caption-activeWrap">
					   		                <div class="cbp-l-caption-alignLeft">
					   		                    <div class="cbp-l-caption-body">
					   		                        <div class="cbp-l-caption-title"><?php echo $value['category'];?></div>
					   		                    </div>
					   		                </div>
					   		            </div>
					   		        </a>
					   		    </div>
					   		<?php
					   		array_shift($load_album_coverimage);
					   		$load_album_coverimage=array_values($load_album_coverimage);
					   	}else{
					   		break;
					   	}
					   	$l++;
				   }
				   ?>
				</div>
				<?php
			}
			?>
			<?php
		}
}
