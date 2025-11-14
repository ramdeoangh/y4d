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

    .dir1-home-head::before {
        background: linear-gradient(to top, rgba(0, 0, 0, 0) 100%, rgba(0, 0, 0, 0) 100%);
    }

    .cbp-l-slider-testimonials-wrap{
        background: #fff none repeat scroll 0 0;
        padding: 50px 0 80px;

    }



    .home-list-pop.center {
        margin-top: 18px;
    }

    .customer-logos .home-list-pop{
        margin-bottom:20px;
    }
    .customer-logos{
        height: auto;
        padding: 0 15px;
    }
    .customer-logos .slick-slide{
        margin: 0px;
    }

    .customer-logos .home-list-pop img{
        height:auto !important;
    }
    .cbp-l-caption-body{
        background-color: #EF6022;
    }

    #js-grid-lightbox-gallery .cbp-item{
        padding: 0px 15px;
    }
    .list-enqu-btn{
        top: 115px;position: absolute
    }
    /*.hom-pro{
    	background: url("<?php echo base_url();?>assets/images/y4d/social_impact.jpg") !important;
    	height: 200px
    }*/

</style>
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>What We Do</h2>
					<span class="link" style="">
						<a href="<?php echo base_url();?>home">Home</a> <span> > What we do</span>
						<div class="sec-title colored" style="padding-top: 15px">
						  <span class="decor"><span class="inner"></span></span>
						</div>
					</span>

			</div>
		</div>
	</section>

	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px" id="ld-abour">
		            <h2><span class="style-left"></span>What We Do?<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p>Y4D Foundation is a Youth Platform and working on it's mission of "Empowering the Underprivileged". Y4D Foundation core belief is that only empowered citizen can drive a positive change in the society. Y4D Through it's various initiatives and partnerships working on to improve situation of underprivileged sections and building a society better place for living of future generation.</p>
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
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/img/protect.png" alt="" style="height: 130px;" />
	                        <h4>Social Impact</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Youth being the backbone of society, Y4D facilitates harnessing and nurturing of their infinite potential and energy for their development and prosperity thereby making them harbingers of positive social change.</p> <a href="<?php echo base_url();?>social_impact">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/img/citizen.svg" alt="" style="height: 130px;" />
	                        <h4>Citizen Empowerment</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p> Citizen empowerment defines opportunities and accessibility provided to citizens by their leaders and representatives, in whichever social field, to develop capabilities....</p></br><a href="<?php echo base_url();?>citizen_empowerment">Explore Now</a>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <!--HOME PROJECTS: 1-->
	                <div class="col-md-4 col-sm-6">
	                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/img/volunteer.png" alt="" style="height: 130px;" />
	                        <h4>Volunteer Engagement</h4>
	                        <div class="overlay-box">
	                            <div class="overlay-inner">
	                                <p>Y4D has to its credit a wide network of volunteers spread over across 22 States in our country. The volunteers belong to a plethora of professional backgrounds...</p></br><a href="<?php echo base_url();?>volunteer_engagement">Explore Now</a>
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