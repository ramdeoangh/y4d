<?php $this->load->view('common/header'); ?>
    <style type="text/css">
      .myprojectli,.list-enqu-btn ul li{
               width: 50% !important;
             }
           @media only screen and (max-width: 600px) {
             .myprojectli,.list-enqu-btn ul li{
               width: 100% !important;
               padding-bottom: 10px !important;
             }

           }
        #background {
            -moz-user-select: none;
            /* background: rgba(0, 0, 0, 0) url("<?php echo base_url();?>assets/images/y4d/brand.jpg") no-repeat scroll 0 40px / cover ; */
            height: 100%;
            width: 100%;
            height: 85vh;
        }
        @media only screen and (max-width: 895px) {
          #background {
              background-size: contain;
              height: auto;
            }
        }
        .dir1-home-head::before {
            background: linear-gradient(to top, rgba(0, 0, 0, 0) 100%, rgba(0, 0, 0, 0) 100%);
        }

        .cbp-l-slider-testimonials-wrap{
            background: #fff none repeat scroll 0 0;
            padding: 50px 0 80px;

        }
        .cbp-l-inline {
            background-color:#ddd;
            padding: 15px 5px;
        }


        .ed-sub-drop-menu::after {
            content: "";
            float: none !important;
            font-family: FontAwesome;
            font-size: 14px;
            font-weight: 900;
            top: 0px !important;
            padding: 5px;
            position: relative;
        }

        .home-list-pop.center {
            margin-top: 18px;
        }

        .customer-logos .home-list-pop{
            margin-bottom:20px;
            border: none;
            box-shadow: none;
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
            background-color: transparent;
        }

        #js-grid-lightbox-gallery .cbp-item{
            padding: 0px 15px;
        }

         .list-enqu-btn ul li a:hover {
             color: #fff;
             background-color: #ef6022;
             border: 1px solid #ef6022;
        }

        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
            z-index: 999;
            position: absolute;
            width: 320px;
            margin-top: 41px;
        }
    </style>
     <?php if($this->session->flashdata('success')){?>
    <div class="alert alert-block alert-success fade in  col-md-offset-8 col-md-4" style="float:left">
        <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
        <p style="font-size:15px"><?php echo $this->session->flashdata('success');?></p>
    </div>
     <?php } ?>

     <?php if($this->session->flashdata('error')){?>
    <div class="alert alert-block alert-success fade in  col-md-offset-8 col-md-4" style="float:left">
         <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
         <p><?php echo $this->session->flashdata('error');?></p>
     </div>
     <?php } ?>
     <?php if($this->session->flashdata('cancel')){?>
     <div class="alert alert-block alert-success fade in  col-md-offset-8 col-md-4" style="float:left">
         <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
         <p><?php echo $this->session->flashdata('cancel');?></p>
     </div>
     <?php } ?>
     <div class="container" style="width: 100%;padding: 0;margin-top: 45px;">  
       <div id="myCarousel" class="carousel slide" data-ride="carousel">
         <!-- Indicators -->
         <?php if(!empty($banners)){ ?>
         <ol class="carousel-indicators">
          <?php foreach($banners as $key=>$value){ ?>
           <li data-target="#myCarousel" data-slide-to="<?php echo $key;?>" <?php if($key==0){ echo 'class="active"'; } ?> ></li>
          <?php } ?>
         </ol>
         <?php } ?>

         <!-- Wrapper for slides -->
         <div class="carousel-inner">
          <?php if(!empty($banners)){ 
            foreach($banners as $key=>$value){ ?>
           <div class="item <?php if($key==0){ echo 'active'; } ?>">
             <img src="<?php echo base_url();?>admin/uploads/banner/<?php echo $value['Image'];?>" alt="<?php echo $value['Image'];?>" style="width:100%;">
           </div>
         <?php }  } ?>
         </div>

         <!-- Left and right controls -->
         <a class="left carousel-control" href="#myCarousel" data-slide="prev">
           <span class="glyphicon glyphicon-chevron-left" style="color:#fff"></span>
           <span class="sr-only">Previous</span>
         </a>
         <a class="right carousel-control" href="#myCarousel" data-slide="next">
           <span class="glyphicon glyphicon-chevron-right" style="color:#fff"></span>
           <span class="sr-only">Next</span>
         </a>
       </div>
     </div>
    <section id="background" class="dir1-home-head" style="height: 100px">
        <!-- <div class="container">
            <div class="row">
                <div class="dir-hr1 dir-ho-t-sp">
                    <div class="dir-ho-t-tit">
                        <h1>&nbsp;</h1>
                        <p>&nbsp;</p>
                    </div>
                </div>
            </div>
        </div> -->
    </section>
    <section class="proj mar-bot-red-m30 pb-0">
        <div class="container">
            <div class="row">
            <div id="js-grid-lightbox-gallery">
                <!--HOME PROJECTS: 1-->

                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[0]['Image'];?>" alt="" style="height: 130px;" />
                        <h4>Child Upliftment</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p><?php echo $widgets[0]['Text'];?></p> <a href="<?php echo base_url();?>children_upliftment" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--HOME PROJECTS: 1-->
                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[1]['Image'];?>" alt="" style="height: 130px;" />
                        <h4>Youth Empowerment</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p><?php echo $widgets[1]['Text'];?></p></br><a href="<?php echo base_url();?>youth_empowerment" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--HOME PROJECTS: 1-->
                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[2]['Image'];?>" alt="" style="height: 130px;" />
                        <h4>CSR Partnerships</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p><?php echo $widgets[2]['Text'];?></p></br><a href="<?php echo base_url();?>csr_partnerships" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
             </div>
         </div>
     </div>
     </section>
     <!-- Artisan Empanelment Banner -->
     <section class="artisan-banner-section" style="padding: 10px 0; margin-top: 10px; margin-bottom: 0; overflow: hidden; position: relative;">
         <div class="container">
             <div class="row">
                 <div class="col-md-12">
                      <div class="artisan-banner" style="background: linear-gradient(135deg, #ef6022 0%, #ff7a4d 100%); text-align: center; color: #fff; font-size: 24px; font-weight: 600; padding: 12px 20px; border-radius: 5px;">
                          <a href="https://forms.gle/iJvhd78xC6wfP36s7" target="_blank" rel="noopener noreferrer" class="artisan-banner-link" style="color: #fff; text-decoration: none; display: inline-block; padding: 12px 35px; background: rgba(255,255,255,0.2); border-radius: 5px; transition: all 0.3s; position: relative; overflow: hidden; font-size: 24px;">
                             <i class="fa fa-hand-pointer-o" style="margin-right: 10px;"></i>Click here to fill Artisan Empanelment
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </section>
     <style>
         /* Moving background effect */
         .artisan-banner-link::before {
             content: '';
             position: absolute;
             top: 0;
             left: -100%;
             width: 100%;
             height: 100%;
             background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
             animation: shineMove 3s infinite;
         }
         
         @keyframes shineMove {
             0% {
                 left: -100%;
             }
             100% {
                 left: 100%;
             }
         }
         
         /* Gentle floating animation */
         .artisan-banner {
             animation: gentleFloat 3s ease-in-out infinite;
         }
         
         @keyframes gentleFloat {
             0%, 100% {
                 transform: translateY(0px);
             }
             50% {
                 transform: translateY(-5px);
             }
         }
         
         .artisan-banner-section {
             position: relative;
         }
         
         .artisan-banner-link:hover {
             background: rgba(255,255,255,0.3) !important;
             transform: scale(1.05);
             box-shadow: 0 5px 15px rgba(0,0,0,0.2);
         }
         
         @media (max-width: 768px) {
             .artisan-banner {
                 font-size: 18px !important;
             }
             .artisan-banner-link {
                 padding: 10px 25px !important;
                 font-size: 18px !important;
             }
         }
     </style>
     <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
        <div class="container">
            <div class="row">
              <div class="cbp-l-inline" style="background: none;">
                  <img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[3]['Image'];?>"/>
              </div>
          </div>
      </div>
    </section>  
    <!-- <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75" style="
    padding-top: 30px;
    ">
    <div class="container">
      <div class="row">
        <div class="col-md-12 " style="">
          <h2 class="home-list-pop" style="
          color:#EF6022;
          font-family: 'Quicksand', sans-serif;
          ">Make an Online Donation And Be a part of this movement.<a href="<?php echo base_url();?>donate" class="waves-effect waves-light btn-large" style="padding: 0px 35px;font-size: 20px;border-radius: 5px;height: 50px;line-height: 50px;margin-left: 20px;">Donate</a></h2> </div>
        </div>
      </div>
    </section> -->
    <?php
    if (!empty($projects)){ ?>
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
        <div class="container">
            <div class="row">
                <div class="com-title" style="margin-bottom: 20px" id="ld-projects">
                    <h2><span class="style-left"></span>Projects<span class="style-right"></span></h2>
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
    }
    if(!empty($partners))
    {?>
        <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75" >
          <div class="container">
            <div class="row">
              <div class="com-title" style="margin-bottom: 20px">
                  <h2><span class="style-left"></span>Our Partners<span class="style-right"></span></h2>
              </div>
              <div class="home-list-pop list-spac">
                  <div class="customer-logos slider">
                      <?php
                      if(!empty($partners))
                      {
                          foreach ($partners as $value)
                          {
                              ?>
                              <div class="col-md-3 slide">
                                      <!--POPULAR LISTINGS-->
                                      <div class="home-list-pop center">
                                      <!--POPULAR LISTINGS IMAGE-->
                                          <div class="col-sm-offset-1 col-sm-10" style="padding:5px;">

                                            <?php
                                                     if(($value["Logo"]!="") && file_exists("./admin/uploads/partner/".$value['Logo']))
                                                     {
                                                         ?>
                                                        <a href="<?php echo $value['Link'];?>" target="_blank"> <img src="<?php echo base_url();?>admin/uploads/partner/<?php echo $value['Logo'];?>">
                                                        </a>
                                                         <?php
                                                     }
                                                     else
                                                     {
                                                         ?>
                                                             <img src="<?php echo base_url();?>assets/images/default_partner.png" alt="" />
                                                         <?php
                                                     }
                                             ?>
                                              <h5 style="margin-top:20px;padding:5px;"><?php echo $value['Name']?></h5>
                                      <!--POPULAR LISTINGS: CONTENT-->
                                          </div>
                                      </div>
                                  </div>
                              <?php
                          }
                      }
                      ?>
                  </div>
              </div>
            </div>
          </div>
        </section>
       <?php
        }
    ?>
    <?php  if(!empty($galleryImages)){ ?>
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
        <div class="container">
            <div class="row">
                <div class="com-title" style="margin-bottom: 30px" id="ld-gallery">
                    <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
                </div>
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
                            $string = $value['Description'];
                          }else{
                            $string = '';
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
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
        <div class="container">
            <div class="row">
                <div class="com-title" style="margin-bottom: 30px">
                    <h2><span class="style-left"></span>Testimonials<span class="style-right"></span></h2>
                </div>

                <div class="home-list-pop list-spac">
                  <div class="col-md-12">
                    <div class="cbp-l-slider-testimonials-wrap">
                        <div id="js-grid-slider-testimonials" class="cbp cbp-slider-edge">

                             <?php
                                if(!empty($testimonials))
                                {
                                    foreach ($testimonials as $value)
                                    {
                                        ?>

                                    <div class="cbp-item web-design logos">
                                        <div class="cbp-l-grid-slider-testimonials-body">
                                           <?php echo $value['Testimonial']?>
                                        </div>
                                        <div class="cbp-l-grid-slider-testimonials-footer">

                                            <?php
                                                     if(($value["Image"]!="") && file_exists("./admin/uploads/testimonial/".$value['Image']))
                                                     {
                                                         ?>
                                                         <img style="height: 65px;width:65px;display: block;margin-left: auto;margin-right: auto;border-radius: 50%" src="<?php echo base_url();?>admin/uploads/testimonial/<?php echo $value['Image'];?>">
                                                         <?php
                                                     }
                                                     else
                                                     {
                                                         ?>
                                                             <img style="height: 65px;width:65px;display: block;margin-left: auto;margin-right: auto;border-radius: 50%" src="<?php echo base_url();?>assets/images/default.png" alt="" />
                                                         <?php
                                                     }
                                             ?>

                                            <h5 style="margin-top:5px;"><?php echo $value['Name']?> (<?php echo $value['Designation']?>)</h5>
                                        </div>
                                    </div>
                                    <?php
                                }
                             }
                            ?>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </section>
    <?php $this->load->view('common/footer'); ?>