<?php $this->load->view('common/header'); ?>
<style type="text/css">
	@media only screen and (max-width: 600px) {
	  .inn-pag-ban h2{
	  	font-size: 34px;
	  }
	  .proj{
	  	padding-top: 100px !important;
	  }
	  .com-title h2{
	  	margin-left: -50px !important;
	  }
	  }
</style>
	<section class="inn-page-bg" id="background">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Women Empowerment</h2>
					<a href="<?php echo base_url();?>home">Home </a><span>> <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span> <span>>> Women Empowerment</span>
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
		            <h2><span class="style-left"></span>Women Empowerment<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc web-app-con">
								<p>Appreciating that women constitute fifty percentage of the demographic dividend and deserve all respect, dignity and protection of their rights, Y4D strives to create opportunities for their gainful employment whereby women as well the society progresses.</p>
								<h2 style="text-align:left;">Empowering women through:</h2>
								<ul>
									<li><i class="fa fa-check" aria-hidden="true"></i> Creating Alternative Careers</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Entrepreneurship </li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Part-time Employment</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

				<?php  if(!empty($women_empower))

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
				                    foreach ($women_empower as $value) 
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
				                    <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 4;?>" class="cbp-l-loadMore-link" rel="nofollow">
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