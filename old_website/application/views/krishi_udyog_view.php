<?php $this->load->view('common/header'); ?>
<style type="text/css">
	@media only screen and (max-width: 600px) {
	  .inn-pag-ban h2{
	  	font-size: 32px;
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
					<h2>Krishi Udyog Vikas Kendra</h2>
					<a href="<?php echo base_url();?>home">Home </a><span>> <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span> <span>>> <a href="<?php echo base_url();?>livelihood"> Livelihood </a></span><span>>>> Krishi Udyog Vikas Kendra</span>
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
		            <h2><span class="style-left"></span>Krishi Udyog Vikas Kendra<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<!--LISTINGS-->
						
								<div class="col-md-9"> 
									<p> Is aimed to ensure to create a dignified livelihood for agriculture farmers within their own community. Kendra focuses on over all development of rural economy by specific interventions in agriculture through Skilling, Technology. Market linkage, Food Processing and Consulting. Kendra will provide skilling courses as well as practical knowledge and demonstration to youth and marginalized farmers. In Kendra traditional wisdom will be combined with modern techniques to enable better access to technology, finances and market, ensuring significantly higher incomes and bringing back the lost pride and dignity in these sustainable rural professions. </p>
								</div>
								<div class="col-md-3 list-ser-img">
								  <img style="width: 100%" src="<?php echo base_url();?>assets/images/krishi1.jpg">
								</div>
								
							

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

		


					<?php  if(!empty($krishi_udyog))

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
					                    foreach ($krishi_udyog as $value) 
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
					                    <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 9;?>" class="cbp-l-loadMore-link" rel="nofollow">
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