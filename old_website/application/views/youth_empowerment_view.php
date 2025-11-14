	<?php $this->load->view('common/header'); ?>

		<style type="text/css">
		.overlay-inner{
			position: relative;
		}
		.hom-pro a{
			position: absolute;
			left: 135px;
			bottom: 20px
		}
			@media only screen and (max-width: 600px) {
			  .inn-pag-ban h2{
			  	font-size: 32px;
			  }
			  .proj{
			  	padding-top: 40px !important;
			  }
			  .com-title h2{
			  	margin-left: -50px !important;
			  }
			}

			  .proj{
			  	margin-top: 0px !important;
			  }
			  .hom-pro .overlay-box .overlay-inner {
			  	padding: 18px;
			  }
		</style>
		<section class="inn-page-bg" id="background">
			<div class="container">
				<div class="row">
					<div class="inn-pag-ban">
						<h2>Youth Empowerment</h2>
						<a href="<?php echo base_url();?>home">Home</a><span> > <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span> <span> >> Youth Empowerment</span>
						<div class="sec-title colored" style="padding-top: 15px">
						  <span class="decor"><span class="inner"></span></span>
						</div>
					 </div>
				</div>
			</div>
		</section>

		<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75" style="padding-bottom: 0px !important">
			<div class="container">
				<div class="row">
					<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-abour">
			            <h2><span class="style-left"></span>Youth Empowerment<span class="style-right"></span></h2>
			        </div>
					<div class="home-list-pop list-spac" style="margin-bottom: 0px !important">
						<div class="list-pg-inn-sp">
							<div class="row">
								<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
									<p>Youth being the backbone of society, Y4D facilitates harnessing and nurturing of their infinite potential and energy for their development and prosperity thereby making them harbingers of positive social change.</p>
									<p>Y4D’s commitment towards empowering youth is through the <strong style="color: #ef6022">3E Formula:</strong><strong> Encourage, Educate and Employ.</strong></p><br>
									<p>Youth empowerment done through -</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		<section style="padding: 30px 0;" class="proj mar-bot-red-m30 pb-0">
		    <div class="container">
		        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/businessman.png" style="height: 130px"/>
	                    	    <h4>Promoting Employability </h4>
	                    	    <p>(Skilling)</p>
		                        <div class="overlay-box">
		                            <div class="overlay-inner"> 
		                               <p>Y4D’s Vision is to Empower youth to build strong, united, progressive and prosperous society. For empowerment of youth Y4D works with 3E formula - Encourage, Educate and Employ.Y4D trains BPL youth in need of  high demand skills to make them stand on own feet and support their families...</p></br><a href="<?php echo base_url();?>promoting_employability">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
        	                	<img src="<?php echo base_url();?>assets/images/y4d/development.png" style="height: 130px" />
        			            <h4>Career Counselling </h4>
        			             <p>(Plan Your Future)</p>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>As a part of Y4D’s Youth Empowerment Mission, its Team conducts Career Guidance for students;  Interaction sessions by industry experts for guiding them on ‘How to Build Your Future?’; The conventional Sessions for students on Personality Development them  to build positive attitude...</p><a href="<?php echo base_url();?>career_counselling">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
		                    	<img src="<?php echo base_url();?>assets/images/y4d/books.png" style="height: 130px" />
        			            <h4>Setting up Libraries at Schools </h4>
        			            <p>(Book 4 Purpose)</p>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Program aims to provide non-academic resources to students of Rural India. In current situation, either Government or NGOs’ provide academic books to students but if student want to pursue alternate career or interest like sports, music, cooking etc then there are no resources available...</p></br><a href="<?php echo base_url();?>purpose">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </div>
		           
		        </div>

		    </div>
		</div>
		</section>

		
			
		
	<!--FOOTER SECTION-->
	<?php $this->load->view('common/footer'); ?>