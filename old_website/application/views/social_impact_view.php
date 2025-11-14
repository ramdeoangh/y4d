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
					<h2>Social Impact</h2>
					<a href='<?php echo base_url();?>home'>Home</a> <span>> Social Impact</span>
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
					<div class="com-title" style="margin-bottom: 20px;padding-top: 15px" id="ld-abour">
			            <h2><span class="style-left"></span>Social Impact<span class="style-right"></span></h2>
			        </div>
					<div class="home-list-pop list-spac">
						<div class="list-pg-inn-sp list-360">
							<div class="row">
								<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
									<p>Y4D Foundation has been working on a large spectrum of projects with diverse mandates to achieve it's mission of "Empowering the Underprivileged" and create a positive social impact. Our cause-agnostic approach and emphasis on social impact drives our ability to empower the underprivileged section of the society and deliver maximum social benefits on ground.<br><br>
									We believe that a nation truly develops when its communities find sustainable means of livelihood and empowered in various aspect of life. We reach out to communities and enable them to shift from a vicious cycle of poverty to a virtuous cycle of growth. Stemming from our core value of sustainability, this approach empowers millions to be self-reliant and in effect, become partners in the growth of nation. Taking one step at a time, we aim to pave the way for a brighter future.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

	<section style="padding: 25px 0;" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
	        <div class="cbp-l-inline box">
	            <div class="row">
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1008/1008206.svg" alt="" style="height: 140px;" />
	                        <h4>Youth Empowerment</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Youth being the backbone of society, Y4D facilitates harnessing and nurturing of their infinite potential and energy for their development and prosperity thereby making them harbingers....</p></br><a href="<?php echo base_url();?>youth_empowerment">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1006/1006540.svg" alt="" style="height: 140px;" />
	                        <h4>Women Empowerment</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Appreciating that women constitute fifty percentage of the demographic dividend and deserve all respect, dignity and protection of their rights, Y4D strives to create opportunities for their gainful employment....</p><a href="<?php echo base_url();?>women_empowerment">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1226/1226169.svg" alt="" style="height: 140px;" />
	                        <h4>Children's Upliftment</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>A child being the future of society, Y4D engages with children from stages of infancy, childhood to adolescence through focused interventions on their health and education.</p></br><a href="<?php echo base_url();?>children_upliftment">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>


	                <div class="col-md-offset-2 col-md-4 col-sm-6">
	                    <div class="hom-pro">
	                    	<img src="https://image.flaticon.com/icons/svg/877/877627.svg" alt="" style="height: 130px;" />
	                        <h4>Environmental Conservation</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D strongly believes that every human being living on the Earth has a responsibility to maintain the planet’s environmental sanctity otherwise would head all towards catastrophe...</p></br><a href="<?php echo base_url();?>environmental">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1290/1290424.svg" alt="" style="height: 130px;" />
	                        <h4>Livelihood</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D focuses on empowering the underprivileged and their financial empowerment. Y4D Foundation works with rural youth and marginalized farmers to revive rural economy ...</p></br><a href="<?php echo base_url();?>livelihood">Explore Now</a>
	                            </div>
	                        </div> </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	            </div>

	        </div>

	    </div>
	</div>
	</section>



	<!--FOOTER SECTION-->
	<?php $this->load->view('common/footer'); ?>