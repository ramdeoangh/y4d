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
		.com-title h3 {
		    font-size: 30px;
		    font-weight: 600;
		    margin-bottom: 0;
		    margin-top: 0;
		    padding-bottom: 15px;
		    text-transform: capitalize;
		}

		.com-title h3 span.style-left::before {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    position: absolute;
		    right: 30px;
		    top: 29px;
		    width: 15px;
		}

		.com-title h3 span.style-right::before {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    left: 30px;
		    position: absolute;
		    top: 29px;
		    width: 15px;
		}
		.com-title h3 span.style-left::after {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    position: absolute;
		    right: 30px;
		    top: 35px;
		    width: 30px;
		}
		
		  .com-title h3 span.style-right::after {
		      background-color: #ef6022;
		      content: "";
		      height: 2px;
		      left: 30px;
		      position: absolute;
		      top: 35px;
		      width: 30px;
		  }
		  .com-title h3 span {
		      position: relative;
		  }
		  .com-title h3 span {
		      color: #2a2b33;
		      font-size: 42px;
		      font-weight: 600;
		  }
	</style>

	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Children's Upliftment</h2>
					<a href="<?php echo base_url();?>home">Home</a><span> > <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span> <span> >> Children's Upliftment</span>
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
		            <h2><span class="style-left"></span>Children's Upliftment<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p>A child being the future of society, Y4D engages with children from stages of infancy, childhood to adolescence through focused interventions on their health and education.</p><br>
								<p>Upliftment of children pursued through:</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

		

	<section style="padding: 60px 0" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
	        <div class="cbp-l-inline" style="background: none;">
	            <div class="row">
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
	                        <h4>Digitization of schools</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>The initiative aims to empower next generation through Digitalization of Schools, spread light into lives of under privileged children and connect donors and needy schools...</p></br><a href="<?php echo base_url();?>digitization">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
	                        <h4>Promoting Sports</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D spearheads Ab Hum Bhi Khelenge campaign for underprivileged children. The initiatives springs from the belief that every child is special and deserves to play, enjoy and needs  encouragement...</p><a href="<?php echo base_url();?>promoting">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
	                        <h4>Combating Malnutrition</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Today malnutrition is one of the biggest challenges plaguing our society which makes our next generation weak and fragile. India can only progress when it empowers its next generation. Thus, Y4D has named its malnutrition combat program as Sashakt Balak, Sashakt Bharat...</p></br><a href="<?php echo base_url();?>combating">Explore Now</a>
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