<?php $this->load->view('common/header'); ?>
<style type="text/css">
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
					<h2>Samridh Kisan</h2>
					<a href="<?php echo base_url();?>home">Home </a><span>><a href="<?php echo base_url();?>social_impact"> Social Impact </a></span> <span>>> <a href="<?php echo base_url();?>livelihood"> Livelihood </a></span><span>>>> Samridh Kisan</span>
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
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h2><span class="style-left"></span>Samridh Kisan<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<!--LISTINGS-->
							
								<div class="col-md-8"> 
									<p>Entails development of a marginalized farmer having training, Government linkages, agricultural practices transformed from subsistence farming to multiple, cash and mixed cropping. The Program aims to increase income of marginalized farmers by the multiple folds. Program guide marginalized farmer to cultivate organic product by using scientific methods like soil testing, poly house, sprinklers etc to improve farm productivity and  by market linkages farmer income is increased manifold through market linkages. Farmer efforts are multiplied by plugging government subsidies and NGO knowledge.</p>
								</div>
								<div class="col-md-4 list-ser-img">
								  <img style="width: 100%" src="<?php echo base_url();?>assets/images/kisan.png">
								</div>
								
						

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>


				<?php  if(!empty($smridh_kisan))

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
				                  foreach ($smridh_kisan as $value) 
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
				                  <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 11;?>" class="cbp-l-loadMore-link" rel="nofollow">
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