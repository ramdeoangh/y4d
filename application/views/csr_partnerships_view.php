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
					<h2>CSR Partnerships</h2>
					<a href="<?php echo base_url();?>home">Home</a> <span> > CSR Partnerships</span>
					<div class="sec-title colored" style="padding-top: 15px">
					  <span class="decor"><span class="inner"></span></span>
					</div>
				 </div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-abour">
		            <h2><span class="style-left"></span>CSR Partnerships<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[0]['Text'];?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="com-padd-redu-bot1 pad-bot-red-40 pt-0 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h3><span class="style-left"></span> Good Health and Well being (SDG3)<span class="style-right"></span></h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-3 list-ser-img">
							  <img style="width: 100%" src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[1]['Image'];?>">
							</div>
							<div class="col-md-9">
								<p><?php echo $widgets[1]['Text'];?></p>
								<ul>
									<li>1) Health and Nutrition</li>
									<li>2) Medical Health camps</li>
									<li>3) Awareness Drive</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
	<!-- <section style="padding-top:60px" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Health and Nutrition</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Medical Health camps</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
		                        <h4>Awareness Drive</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
	    	</div>
		</div>
	</section> -->
	<section class="com-padd-redu-bot1 pad-bot-red-40 pt-0 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h3><span class="style-left"></span> Quality Education (SDG4)<span class="style-right"></span></h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-3 list-ser-img">
							  <img style="width: 100%" src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[2]['Image'];?>">
							</div>
							<div class="col-md-9">
								<p><?php echo $widgets[2]['Text'];?></p>
								<ul>
									<li>1) Digital Training and Research centre</li>
									<li>2) Digital literacy</li>
									<li>3) Academic and Non-Academic Libraries</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
	<!-- <section style="padding-top:60px" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Digital Training and Research centre</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Digital literacy</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
		                        <h4>Academic and Non-Academic Libraries</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
	    	</div>
		</div>
	</section> -->
	<section class="com-padd-redu-bot1 pad-bot-red-40 pt-0 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h3><span class="style-left"></span> Livelihood (SDG 1, 2 & 8)<span class="style-right"></span></h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-3 list-ser-img">
							  <img style="width: 100%" src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[3]['Image'];?>">
							</div>
							<div class="col-md-9">
								<p><?php echo $widgets[3]['Text'];?></p>
								<ul>
									<li>1) Rural Sustainable Development</li>
									<li>2) Organic and Skilled Farming</li>
									<li>3) Market Linkages, Formation of FPO and Women’s Self Help Groups</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
	<!-- <section style="padding-top:60px" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Rural Sustainable development</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Organic and skilled farming</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
		                        <h4>Market linkages, formation of FPO and Women’s self help groups</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
	    	</div>
		</div>
	</section> -->
	<section class="com-padd-redu-bot1 pad-bot-red-40 pt-0 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h3><span class="style-left"></span> Environment Conservation(SDG 13,14 and 15)<span class="style-right"></span></h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-3 list-ser-img">
							  <img style="width: 100%" src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[4]['Image'];?>">
							</div>
							<div class="col-md-9">
								<p><?php echo $widgets[4]['Text'];?></p>
								<ul>
									<li>1) Plantation Drive- Go green Initiative</li>
									<li>2) Heritage Conservation Drive</li>
									<li>3) Clean Festival Drive</li>
									<li>4) Development of Man Made forest</li>
									<li>5) Water bodies cleanliness drive</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
	<!-- <section style="padding-top:60px" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Plantation Drive- Go green Initiative</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Heritage Conservation Drive</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
		                        <h4>Clean Festival Drive</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Development of Man Made forest</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Water bodies cleanliness drive</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
	    	</div>
		</div>
	</section> -->
	<section class="com-padd-redu-bot1 pad-bot-red-40 pt-0 pb-0">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-vie">
		            <h3><span class="style-left"></span> Disaster Response<span class="style-right"></span></h3>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp list-360">
						<div class="row">
							<div class="col-md-3 list-ser-img">
							  <img style="width: 100%" src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[5]['Image'];?>">
							</div>
							<div class="col-md-9">
								<p><?php echo $widgets[5]['Text'];?></p>
								<ul>
									<li>1) Fight Health Pandemics</li>
									<li>2) Flood relief Support</li>
									<li>3) Drought Relief Support</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>	
	<!-- <section style="padding-top:60px" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/food.png" alt="" style="height: 140px;" />
		                        <h4>Fight Health Pandemics</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/school.png" alt="" style="height: 140px;" />
		                        <h4>Flood relief support</h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>assets/images/y4d/tennis.png" alt="" style="height: 140px;" />
		                        <h4>Drought Relief support</h4>
		                    </div>
		                </div>
		            </div>
		        </div>
	    	</div>
		</div>
	</section> -->
	<?php if (!empty($projects)){ ?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
	    <div class="container">
	        <div class="row">
	            <div class="com-title" style="margin-bottom: 20px" id="ld-projects">
	                <h2><span class="style-left"></span>Related Projects<span class="style-right"></span></h2>
	            </div>
	            <?php
	            foreach ($projects as $project){ ?>
	                <div class="home-list-pop list-spac events">
	                    <div class="col-md-12">
	                        <div class="col-md-3 list-ser-img">
	                            <?php
	                            if(($project["PreviewImage"]!="") && file_exists("./admin/uploads/projects/".$project['PreviewImage'])){ ?>
	                                <img style="height: 187px" alt="<?php echo $project['PreviewImage'];?>" src="<?php echo base_url();?>admin/uploads/projects/<?php echo $project['PreviewImage'];?>">
	                                <?php
	                            }else{ ?>
	                                <img src="<?php echo base_url();?>assets/images/defult.png" alt="" />
	                                <?php
	                            } ?>
	                        </div>
	                        <div class="col-md-9 home-list-pop-desc inn-list-pop-desc">
	                            <a href="<?php echo base_url();?>project_details/<?php echo $project['ProjectsId']?>"><h3><?php echo $project['NameOfTheProject']?></h3></a>
	                            <div class="list-enqu-btn">
	                                <ul>
	                                    <li class="myprojectli" style="padding-bottom: 10px">
	                                        <h5>Theme :- <?php echo $project['Theme']?></h5>
	                                    </li>
	                                    <li class="myprojectli" style="padding-bottom: 10px">
	                                        <h5>Partner Agency :- <?php echo $project['PartnerAgency']?></h5>
	                                    </li>
	                                    <li class="myprojectli">
	                                        <h5>Beneficiaries Direct / Indirect:- <?php echo $project['NoOfDirectBeneficiariesServed']?> / <?php echo $project['NoOfIndirectBeneficiariesServed']?></h5>
	                                    </li>
	                                    <li class="myprojectli">
	                                        <h5>Location :- <i style="color: #EB5310" class="fa fa-map-marker"></i> <?php echo $project['Location']?></h5>
	                                    </li>
	                                </ul>
	                            </div>
	                            <p style="margin-top:15px;">
	                                <b>Description: </b>
	                                <?php
	                                $string = $project['ProjectDescription'];
	                                if (strlen($string) > 200){
	                                    $stringCut = substr($string, 0, 200);
	                                    $ProjectDescription = substr($stringCut, 0, strrpos($stringCut, ' '));
	                                }else{
	                                    $ProjectDescription =$project['ProjectDescription'];
	                                }
	                                echo $ProjectDescription;?>
	                            </p>
	                            <div class="list-enqu-btn">
	                                <ul>
	                                    <li>
	                                        <a href="<?php echo base_url();?>project_details/<?php echo $project['ProjectsId']?>"><i aria-hidden="true" class="fa fa-info-circle"></i> Read More...</a>
	                                    </li>
	                                    <li>
	                                        <a href="<?php echo base_url();?>contact_us"><i aria-hidden="true" class="fa fa-phone"></i> Contact Us</a>
	                                    </li>
	                                </ul>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <?php
	            } ?>
	        </div>
	    </div>
	</section>
	<?php
	} ?>
	<?php  if(!empty($galleryImages)){ ?>
	<section class="proj mar-bot-red-m30 pb-0 com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0">
	    <div class="container">
	        <div class="row">
	            <!-- <div class="com-title" style="margin-bottom: 30px" id="ld-gallery">
	                <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
	            </div> -->
	            <div class="home-list-pop list-spac">
	              <div class="col-md-12">
	                <!-- <div class="clearfix">
	                    <div id="js-filters-lightbox-gallery2" class="cbp-l-filters-button cbp-l-filters-left">
	                        <div data-filter="*" onclick="checkallfilter()"  class="cbp-filter-item-active cbp-filter-item">All</div>
	                        <input type="hidden" id="allfilter" value="All">
	                        <?php
	                       foreach ($gallerycategories as $albumdata)
	                       { ?>
	                           <div data-filter=".<?php echo $albumdata['GalleryCategoriesId'];?>" onclick="checkfilter()"  class="cbp-filter-item"><?php echo $albumdata['CategoryName'];?></div>
	                           <input type="hidden" id="filter" value="<?php echo $albumdata['CategoryName'];?>">
	                       <?php
	                       }
	                       ?>
	                    </div>
	                </div> -->
	                <div id="js-grid-lightbox-gallery-home" class="cbp ">
	                    <?php
	                    foreach ($galleryImages as $value){                                  
	                      if($value['Description'] !=''){
	                        $string = $value['GalleryName'].' - '.$value['Description'];
	                      }else{
	                        $string = $value['GalleryName'];
	                      }
	                      if (strlen($string) > 70){
	                        $stringCut = substr($string, 0, 70);
	                        $string = substr($stringCut, 0, strrpos($stringCut, ' '));
	                      } ?>
	                      <div class="cbp-item web-design <?php echo $value['GalleryId']?>">
	                         <a href="<?php echo base_url();?>admin/uploads/gallery/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" class="cbp-caption cbp-lightbox" data-title="<?php echo $string;?>" rel="nofollow">
	                             <div class="cbp-caption-defaultWrap">
	                                 <img src="<?php echo base_url();?>admin/uploads/gallery/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" alt="<?php echo $value['Images'];?>">
	                             </div>
	                             <div class="cbp-caption-activeWrap">
	                                 <div class="cbp-l-caption-alignLeft">
	                                     <div class="cbp-l-caption-body">                                                    
	                                         <div class="cbp-l-caption-title"><?php echo $string;?></div>
	                                     </div>
	                                 </div>
	                             </div>
	                         </a>
	                      </div>
	                      <?php
	                    } ?>
	                </div>
	                <div class="cbp-l-loadMore-button">
	                    <a href="<?php echo base_url();?>home/gallery" class="cbp-l-loadMore-link" rel="nofollow">
	                        <span class="cbp-l-loadMore-defaultText">View All Images</span>
	                    </a>
	                </div>
	              </div>
	            </div>
	        </div>
	    </div>
	</section>
	<?php } ?>
	
	<?php $this->load->view('common/footer'); ?>