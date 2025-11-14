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
	     font-size: 34px;
	  }
	  .proj{
	  	padding-top: 100px !important;
	  }
	 }
	 
</style>
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Livelihood</h2>
						<a href="<?php echo base_url();?>home">Home </a><span> > <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span> <span> >> Livelihood</span>
						<div class="sec-title colored" style="padding-top: 15px">
						  <span class="decor"><span class="inner"></span></span>
						</div>
				 </div>
			</div>
		</div>
	</section>

		
		<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
			<div class="container">
				<div class="row">
					<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-abour">
			            <h2><span class="style-left"></span>Livelihood<span class="style-right"></span></h2>
			        </div>
					<div class="home-list-pop list-spac">
						<div class="list-pg-inn-sp">
							<div class="row">
								<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
									<p>Y4D focuses on empowering the underprivileged and their financial empowerment. Y4D Foundation works with rural youth and marginalized farmers to revive rural economy and promote business opportunities available locally.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

		

		<section style="padding: 60px 0;" class="proj mar-bot-red-m30 pb-0">
		    <div class="container">
		        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/plant.png" alt="" style="height: 140px;" />
		                        <h4>Krishi Udyog Vikas Kendra</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner"> 
		                                <p> Is aimed to ensure to create a dignified livelihood for agriculture farmers within their own community.....</p></br><a href="<?php echo base_url();?>krishi_udoyg">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/school.png" alt="" style="height: 140px;" />
		                        <h4>Krishi Gurukul</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Krishi Gurukul is a hub spread on 0.5 to 1 Acre land which will demonstrate successful practices in agricultural in the backyard of farmers for confidence building.....</p><a href="<?php echo base_url();?>krishi_gurukul">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/farmer.png" alt="" style="height: 140px;" />
		                        <h4>Samridh Kisan</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Samridh Kisan: Entails development of a  marginalized farmer having training,Government linkages, agricultural practices transformed from subsistence farming to multiple, cash and mixed cropping.....</p></br><a href="<?php echo base_url();?>smridh_kisan">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            </div>
		           
		        </div>

		    </div>
		</div>
		</section>

	<!-- <section class="com-padd com-padd-redu-top" style="margin-top: -9%;">
		<div class="container">
			<div class="row">

				<div class="row pg-list-ser">
					<ul>
						<li class="col-md-4">
							<div class="pg-list-ser-p1"><a href="<?php echo base_url();?>home/krishi_udoyg"><img style="cursor: pointer;" src="<?php echo base_url();?>assets/images/y4d/social_impact.jpg" alt="" /> </a>
							</div>
							<div class="pg-list-ser-p2">
								<h4>Krishi Udyog Vikas Kendra</h4>
							</div>
						</li>
						<li class="col-md-4">
							<div class="pg-list-ser-p1">
								<a href="<?php echo base_url();?>home/krishi_gurukul"><img style="cursor: pointer;" src="<?php echo base_url();?>assets/images/y4d/volunteer.jpg" alt="" /></a>
							</div>
							<div class="pg-list-ser-p2">
								<h4>Krishi Gurukul</h4>
							</div>
						</li>
						<li class="col-md-4">
							<div class="pg-list-ser-p1">
								<a href="<?php echo base_url();?>home/smridh_kisan">
									<img style="cursor: pointer;" src="<?php echo base_url();?>assets/images/y4d/volunteer.jpg" alt="" />
								</a>
							</div>
							<div class="pg-list-ser-p2">
								<h4>Samridh Kisan</h4>
						    </div>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</section> -->


	<!--FOOTER SECTION-->
	<?php $this->load->view('common/footer'); ?>