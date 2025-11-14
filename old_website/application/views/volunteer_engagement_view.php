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
					<h2>Volunteer Engagement</h2>
					<a href="<?php echo base_url();?>home">Home </a><span> > Volunteer Engagement</span>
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
		            <h2><span class="style-left"></span>Volunteer Engagement<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p>Y4D has to its credit a wide network of volunteers spread across 22 States in our country. The volunteers belong to a plethora of professional backgrounds and contribute through their myriad ideas, expertise, direct engagements and resources. A galaxy of such luminaries makes possible ample scopes for conceptualizing, driving and taking forward multiple social impact programmes at pan India level across various geographies. Y4D urges like-minded people to join the volunteering network and derive the pleasure of contributing towards the cause by connecting at: info@y4d.ngo</p>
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
	                <div class="col-md-offset-2 col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1008/1008206.svg" alt="" style="height: 140px;" />
	                        <h4>Become Volunteer</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D Foundation is a platform for motivating the youth of our country because it believes that youths reverberate with boundless energy and passion...</p></br><a href="<?php echo base_url();?>become_volunteer">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="https://image.flaticon.com/icons/svg/1006/1006540.svg" alt="" style="height: 140px;" />
	                        <h4>Chapters</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D has to its credit a vibrant and wide network of Volunteer Chapters in the 22 States & Union Territories of the country...</p><a href="<?php echo base_url();?>chapters">Explore Now</a>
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