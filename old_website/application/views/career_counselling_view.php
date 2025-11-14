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
					<h2>Career Counselling</h2>
					<a href="<?php echo base_url();?>home">Home </a><span> > <a href="<?php echo base_url();?>social_impact"> Social Impact</a></span><span> >> <a href="<?php echo base_url();?>youth_empowerment"> Youth Empowerment</a></span> <span> >>> Career Counselling</span>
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
		            <h2><span class="style-left"></span>Career Counselling<span class="style-right"></span></h2>
		            <h3>(Plan Your Future)</h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<!--LISTINGS-->
						
								<!--LISTINGS: CONTENT-->
								<div class="col-md-9"> 
									<p>As a part of Y4D’s Youth Empowerment Mission, its Team conducts Career Guidance for students;  Interaction sessions by industry experts for guiding them with theme <b>‘How to Build Future?’</b>; Introduction of students to the conventional and non-conventional avenues available for building their futures. Sessions for youth focused on Personality Development, Improving Communication Skills and motivation to build positive attitude while experiencing ups and downs in life. 
								</div>
								<!--LISTINGS IMAGE-->
								<div class="col-md-3 list-ser-img"> 
									<img style="width: 100%;height: 100%" src="<?php echo base_url();?>assets/images/career1.png"/> 
								</div>
						

						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	
					<?php  if(!empty($career_counselling))

					                 {   ?>

					<section style="padding: 50px 0;" class="proj mar-bot-red-m30 pb-0">
					        <div class="container">
					            <div class="row">
					                    <div class="com-title" style="margin-bottom: 30px">
					                        <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
					                    </div>
					                    <div class="home-list-pop">
					                      <div class="col-md-12">
					                <div id="js-grid-lightbox-gallery-other-gallery" class="cbp">
					                    <?php
					                    foreach ($career_counselling as $value) 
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
					                    <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 2;?>" class="cbp-l-loadMore-link" rel="nofollow">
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