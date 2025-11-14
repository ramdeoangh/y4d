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
		  	font-size: 32px;
		  }
		  .proj{
		  	padding-top: 40px !important;
		  }
		  .com-title h2{
		  	margin-left: -50px !important;
		  }
		}

		  .proj{
		  	margin-top: 0px !important;
		  }
		  .hom-pro .overlay-box .overlay-inner {
		  	padding: 18px;
		  }
	</style>
	<section class="inn-page-bg" id="background">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Youth Empowerment</h2>
					<a href="<?php echo base_url();?>home">Home</a> <span> > Youth Empowerment</span>
					<div class="sec-title colored" style="padding-top: 15px">
					  <span class="decor"><span class="inner"></span></span>
					</div>
				 </div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75" style="padding-bottom: 0px !important">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-abour">
		            <h2><span class="style-left"></span>Youth Empowerment<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac" style="margin-bottom: 0px !important">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[0]['Text'];?></p>
								<ul>
								<li style="list-style: square;margin-left: 15px;"><h4>Entrepreneurship</h4></li>
								<li style="list-style: square;margin-left: 15px;"><h4>Career counselling</h4></li>
								<li style="list-style: square;margin-left: 15px;"><h4>Skill Development</h4></li>
								<li style="list-style: square;margin-left: 15px;"><h4>Promotion of alternate careers</h4></li>
								<li style="list-style: square;margin-left: 15px;"><h4>Leadership Development</h4></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--<section style="padding: 30px 0;" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[1]['Image'];?>" style="height: 130px"/>
	                    	    <h4>Entrepreneurship </h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
        	                	<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[2]['Image'];?>" style="height: 130px" />
        			            <h4>Career counselling </h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
		                    	<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[3]['Image'];?>" style="height: 130px" />
        			            <h4>Skill Development </h4>
		                    </div>
		                </div>
		            </div>
		        </div>
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
        	                	<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[4]['Image'];?>" style="height: 130px" />
        			            <h4>Promotion of alternate careers </h4>
		                    </div>
		                </div>
		                <div class="col-md-4 col-sm-6">
		                    <div class="hom-pro"> 
		                    	<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[5]['Image'];?>" style="height: 130px" />
        			            <h4>Leadership Development </h4>
		                    </div>
		                </div>
		            </div>		           
		        </div>
		    </div>
		</div>
	</section-->
<?php
	if (!empty($projects)){ ?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75" style="padding-bottom:40px">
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
	<section class="proj mar-bot-red-m30 pb-0 com-padd-redu-bot1 pad-bot-red-40 pb-0">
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