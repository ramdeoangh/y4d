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
</style>
	<section class="inn-page-bg" id="background">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>For Corporates</h2>
					<span class="link" style="">
						<a href="<?php echo base_url();?>home">Home</a> <span> > For Corporates</span>
					</span>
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
		            <h2><span class="style-left"></span>For Corporates<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p>Y4D has the expertise for extending all strategic, tactical and programmatic services for Corporates in conceiving and delivering their Corporate Social Responsibility (CSR) agendas. The expertise which Y4D has in this direction are as mentioned below.</p>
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
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/team.png" alt="" style="height: 140px;" />
		                        <h4>Consultancy Services</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Y4D Foundation engages with Corporates to define their CSR strategy in the following ways...</p></br><a href="<?php echo base_url();?>consultancyServices">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/csr.png" alt="" style="height: 140px;" />
		                        <h4>CSR Projects</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Assessing the needs of stakeholders Y4D Foundation also undertakes stakeholders’ assessments to map out the needs and requirements of stakeholders. We undertake a range of activities that include...</p><a href="<?php echo base_url();?>csrProjects">Explore Now</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		                <!--HOME PROJECTS: 1-->
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/networking.png" alt="" style="height: 140px;" />
		                        <h4>Facilitate Employee Engagement</h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                                <p>Planning and implementing CSR projects A trusted partner with direct access to beneficiaries is one of the most important components of a successful CSR program...</p></br><a href="<?php echo base_url();?>employee_engagement">Explore Now</a>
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