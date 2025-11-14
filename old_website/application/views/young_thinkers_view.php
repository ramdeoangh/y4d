<?php $this->load->view('common/header'); ?>
	
	<style type="text/css">
	.p-about{
		margin-top: -4%;
	}
		@media only screen and (max-width: 600px) {
		  .inn-pag-ban h2{
		  	font-size: 34px;
		  }
		  .proj{
		  	padding-top: 100px !important;
		  }
		  .list-ser-img img{
		  	width: 350px !important;
		  	height: 220px !important;
		  }
		  
		  .com-title h2{
		  	margin-left: 50px !important;
		  }
		 }
	</style>

	
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Young Thinkers' Series</h2>
					<a href="<?php echo base_url();?>home">Home</a><span> > <a href="<?php echo base_url();?>citizen_empowerment"> Citizen Empowerment</a></span> <span> >> Young Thinkers' Series</span>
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
		            <h2><span class="style-left"></span>Young Thinkers' Series<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-9 home-list-pop-desc inn-list-pop-desc">
								<p>Young Thinkers' Series is a discussion forum for young achivers where they can showcase their achievements to youth groups, civil societyy members, like minded individuals, as well as ideate on replicating and up scaling such unique and innovative models.</p><br>
								
							</div>
							<div class="col-md-3 list-ser-img">
							  <img src="<?php echo base_url();?>assets/images/about/young_thinkers.jpg" alt="" style="width:200px;">
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

				<?php  if(!empty($young_thinkers))

				                 {   ?>

				<section style="padding: 50px 0;" class="proj mar-bot-red-m30 pb-0">
				        <div class="container">
				            <div class="row">
				                    <div class="com-title" style="margin-bottom: 30px">
				                        <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
				                    </div>
				                    <div class="home-list-pop list-spac">
				                      <div class="col-md-12">
				               <div id="js-grid-lightbox-gallery-other-gallery" class="cbp">
				                   <?php
				                   foreach ($young_thinkers as $value) 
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
				                   <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 15;?>" class="cbp-l-loadMore-link" rel="nofollow">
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