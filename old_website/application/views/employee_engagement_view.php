<?php $this->load->view('common/header'); ?>
<style type="text/css">
	.dir-hli-2 {
	    text-align: center;
	    padding: 10px 5px;
	}
	.pg-list-ser-p2 h5 {
	    color: #fff;
	    font-size: 10px;
	    text-align: center;
	}
	.dir-pr-p3-right p, li {
	    font-weight: 500;
	}
	.web-app-con h3 {
	    font-size: 26px !important;
	    font-weight: 100;
	    padding-left: 20px;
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
					<h2>Facilitate Employee Engagement</h2>
					<a href="<?php echo base_url();?>home">Home </a><span> > <a href="<?php echo base_url();?>home/forCorporate"> For Corporates </a></span> <span> >> Facilitate Employee Engagement</span>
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
		            <h2><span class="style-left"></span>Facilitate Employee Engagement<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc web-app-con">
								<p>Planning and implementing CSR projects A trusted partner with direct access to beneficiaries is one of the most important components of a successful CSR program.</p>
								<h3 style="text-align:left;">Y4D Foundation offers the following services to help streamline the implementation of CSR projects:</h3>
								<ul>
									<li><i class="fa fa-check" aria-hidden="true"></i> Preparing an implementation roadmap and budgets.</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Selecting  and training implementation partners. </li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Defining processes and reporting framework to measure outcomes and monitor progress</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Bridging the resourcing gaps by training and sensitizing partners before project implementation</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Publishing periodic reports for company review</li>
								</ul>
							</div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


				<?php  if(!empty($employee_engagement))

				                 {   ?>

				<section style="padding: 60px 0;" class="proj mar-bot-red-m30 pb-0">
				        <div class="container">
				            <div class="row">
				                    <div class="com-title" style="margin-bottom: 30px">
				                        <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
				                    </div>
				                    <div class="home-list-pop list-spac">
				                      <div class="col-md-12">
				               <div id="js-grid-lightbox-gallery-other-gallery" class="cbp">
				                   <?php
				                   foreach ($employee_engagement as $value) 
				                   {
				                       ?>
				                       <div class="cbp-item web-design">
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
				                   }
				                   ?>
				               </div>
				               </div>
				               </div>
				               <div id="js-loadMore-lightbox-gallery-other-gallery" class="cbp-l-loadMore-button">
				                   <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 18;?>" class="cbp-l-loadMore-link" rel="nofollow">
				                       <span class="cbp-l-loadMore-defaultText">LOAD MORE</span>
				                       <span class="cbp-l-loadMore-loadingText">LOADING...</span>
				                       <span class="cbp-l-loadMore-noMoreLoading">NO MORE</span>
				                   </a>
				               </div>
				            </div>
				        </div>
				    </div>
				</section>
			

	<?php
	}
	?>



		<!--FOOTER SECTION-->
		<?php $this->load->view('common/footer'); ?>