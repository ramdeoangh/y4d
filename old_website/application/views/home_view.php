<?php $this->load->view('common/header'); ?>
    <style type="text/css">
    @media only screen and (max-width: 600px) {


    }
        #background {
            -moz-user-select: none;
            background: rgba(0, 0, 0, 0) url("<?php echo base_url();?>assets/images/y4d/brand.jpg") no-repeat scroll 0 40px / cover ;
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
    <section id="background" class="dir1-home-head">
        <div class="container">
            <div class="row">
                <div class="dir-hr1 dir-ho-t-sp">
                    <div class="dir-ho-t-tit">
                        <h1>&nbsp;</h1>
                        <p>&nbsp;</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="proj mar-bot-red-m30 pb-0">
        <div class="container">
            <div class="row">
            <div id="js-grid-lightbox-gallery">
                <!--HOME PROJECTS: 1-->

                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>assets/img/protect.png" alt="" style="height: 130px;" />
                        <h4>Social Impact</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p>Youth being the backbone of society, Y4D facilitates harnessing and nurturing of their infinite potential and energy for their development and prosperity thereby making them harbingers of positive social change.</p> <a href="<?php echo base_url();?>home/social_impact_block" class="cbp-caption cbp-singlePageInline" data-title="Social Impact" rel="nofollow" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--HOME PROJECTS: 1-->
                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>assets/img/citizen.svg" alt="" style="height: 130px;" />
                        <h4>Citizen Empowerment</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p> citizen empowerment defines opportunities and accessibility provided to citizens by their leaders and representatives, in whichever social field, to develop capabilities....</p></br><a href="<?php echo base_url();?>home/citizen_empowerment_block" class="cbp-caption cbp-singlePageInline" data-title="Citizen Empowerment" rel="nofollow" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--HOME PROJECTS: 1-->
                <div class="cbp-item col-md-4 col-sm-6">
                    <div class="hom-pro home-list-pop"> <img src="<?php echo base_url();?>assets/img/volunteer.png" alt="" style="height: 130px;" />
                        <h4>Volunteer Engagement</h4>
                        <div class="overlay-box">
                            <div class="overlay-inner">
                                <p>Y4D has to its credit a wide network of volunteers spread over across 22 States in our country. The volunteers belong to a plethora of professional backgrounds...</p></br><a href="<?php echo base_url();?>home/volunteer_block" class="cbp-caption cbp-singlePageInline" data-title="Volunteer Engagement" rel="nofollow" style="display:inline;">Explore Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
    <?php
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
                                                     if(($value["image"]!="") && file_exists("./uploads/partner/".$value['image']))
                                                     {
                                                         ?>
                                                        <a href="<?php echo base_url();?>who_are_we#partners"> <img src="<?php echo base_url();?>uploads/partner/<?php echo $value['image'];?>">
                                                        </a>
                                                         <?php
                                                     }
                                                     else
                                                     {
                                                         ?>
                                                             <img src="<?php echo base_url();?>assets/img/default_partner.png" alt="" />
                                                         <?php
                                                     }
                                             ?>
                                              <h5 style="margin-top:20px;padding:5px;"><?php echo $value['fullname']?></h5>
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
        <?php  if(!empty($featured_album))
          {?>
          <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
              <div class="container">
                  <div class="row">
                      <div class="com-title" style="margin-bottom: 30px">
                          <h2><span class="style-left"></span>Featured Gallery<span class="style-right"></span></h2>
                      </div>
                      <div class="home-list-pop list-spac">
                        <div class="col-md-12">
                          <div class="clearfix">
                              <div id="js-filters-lightbox-gallery2" class="cbp-l-filters-button cbp-l-filters-left">
                                  <div data-filter="*" onclick="checkallfilter()"  class="cbp-filter-item-active cbp-filter-item">All</div>
                                  <input type="hidden" id="allfilter" value="All">
                                  <?php
                                 foreach ($featured_album as $albumdata)
                                 { ?>
                                     <div data-filter=".<?php echo $albumdata['id'];?>" onclick="checkfilter()"  class="cbp-filter-item"><?php echo $albumdata['category'];?></div>
                                     <input type="hidden" id="filter" value="<?php echo $albumdata['category'];?>">
                                 <?php
                                 }
                                 ?>
                                 <div data-filter=".other" onclick="checkfilter()" class="cbp-filter-item">Other</div>
                              </div>
                          </div>
                          <div id="js-grid-lightbox-gallery-home" class="cbp ">
                              <?php
                              foreach ($featured_album_images as $value)
                              {
                                  ?>
                                  <div class="cbp-item web-design <?php echo $value['album_id']?>">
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

                              <?php
                              foreach ($other_featured_images as $other_featured)
                              {
                                  ?>
                                  <div class="cbp-item web-design other">
                                     <a href="<?php echo $other_featured['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
                                         <div class="cbp-caption-defaultWrap">
                                             <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($other_featured['image'])){ echo $other_featured['image'];} ?>" alt="<?php echo $other_featured['image'];?>">
                                         </div>
                                         <div class="cbp-caption-activeWrap">
                                             <div class="cbp-l-caption-alignLeft">
                                                 <div class="cbp-l-caption-body">
                                                    <?php
                                                      $string = $other_featured['description'];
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
                          <div id="js-loadMore-lightbox-gallery-home" class="cbp-l-loadMore-button">
                              <a href="<?php echo base_url();?>home/loadmore_homegallery" class="cbp-l-loadMore-link" rel="nofollow">
                                  <span class="cbp-l-loadMore-defaultText">LOAD MORE</span>
                                  <span class="cbp-l-loadMore-loadingText">LOADING...</span>
                                  <span class="cbp-l-loadMore-noMoreLoading">NO MORE</span>
                              </a>
                          </div>
                        </div>
                      </div>
                  </div>
              </div>
          </section>
      <?php
      }
      ?>
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75" style="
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
    </section>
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
                                           <?php echo $value['testimonial']?>
                                        </div>
                                        <div class="cbp-l-grid-slider-testimonials-footer">

                                            <?php
                                                     if(($value["image"]!="") && file_exists("./uploads/testimonial/".$value['image']))
                                                     {
                                                         ?>
                                                         <img style="height: 65px;width:65px;display: block;margin-left: auto;margin-right: auto;border-radius: 50%" src="<?php echo base_url();?>uploads/testimonial/<?php echo $value['image'];?>">
                                                         <?php
                                                     }
                                                     else
                                                     {
                                                         ?>
                                                             <img style="height: 65px;width:65px;display: block;margin-left: auto;margin-right: auto;border-radius: 50%" src="<?php echo base_url();?>assets/img/default.png" alt="" />
                                                         <?php
                                                     }
                                             ?>

                                            <h5 style="margin-top:5px;"><?php echo $value['fullname']?></h5>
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
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
        <div class="container">
            <div class="row">
                <div class="com-title" style="margin-bottom: 20px">
                    <h2><span class="style-left"></span>Events<span class="style-right"></span></h2>
                </div>

                  <?php
                     if (!empty($events))
                     {
                         foreach ($events as $event)
                          {
                             ?>
                              <div class="home-list-pop list-spac events">
                                <div class="col-md-12">
                                  <div class="col-md-3 list-ser-img">

                                     <?php
                                              if(($event["image"]!="") && file_exists("./uploads/events/".$event['image']))
                                              {
                                                  ?>
                                                 <img style="height: 187px" alt="<?php echo $event['image'];?>" src="<?php echo base_url();?>uploads/events/<?php echo $event['image'];?>">
                                                  <?php
                                              }
                                              else
                                              {
                                                  ?>
                                                      <img src="<?php echo base_url();?>assets/img/defult.png" alt="" />
                                                  <?php
                                              }
                                      ?>
                                       </div>
                                  <!--LISTINGS: CONTENT-->
                                  <div class="col-md-9 home-list-pop-desc inn-list-pop-desc">
                                    <a href="<?php echo base_url();?>home/event_details/<?php echo $event['id']?>"><h3><?php echo $event['event_name']?></h3></a>
                                      <div class="list-enqu-btn">
                                          <ul>
                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-clock-o"></i> <?php echo strtoupper(date('g:i a', strtotime($event['start_time'])));?>&nbsp;to&nbsp;<?php echo strtoupper(date('g:i a', strtotime($event['end_time'])));?></h5>
                                              </li>
                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-calendar"></i> <?php echo date('d', strtotime($event['start_date']));?> <?php echo date('F', strtotime($event['start_date']));?> - <?php echo date('d', strtotime($event['end_date']));?> <?php echo date('F', strtotime($event['end_date']));?></h5>
                                              </li>

                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-map-marker"></i> <?php echo $event['event_city']?></h5>
                                              </li>

                                          </ul>
                                      </div>
                                      <p style="margin-top:15px;"><b>Description: </b><?php
                                      $string = $event['event_description'];
                                       if (strlen($string) > 200)
                                       {
                                          $stringCut = substr($string, 0, 200);
                                          $event_description = substr($stringCut, 0, strrpos($stringCut, ' '));
                                       }else{
                                        $event_description =$event['event_description'];
                                       }
                                      echo $event_description;?></p>
                                      <div class="list-enqu-btn">
                                          <ul>
                                              <li><a href="<?php echo base_url();?>home/event_details/<?php echo $event['id']?>"><i aria-hidden="true" class="fa fa-info-circle"></i> Read More...</a>
                                              </li>
                                              <li><a href="<?php echo base_url();?>contact_us"><i aria-hidden="true" class="fa fa-phone"></i> Contact Us</a>
                                              </li>
                                          </ul>
                                      </div>
                                  </div>
                                </div>
                              </div>
                          <?php
                        }
                    }
                  ?>

            </div>
        </div>
    </section>
    <?php $this->load->view('common/footer'); ?>
