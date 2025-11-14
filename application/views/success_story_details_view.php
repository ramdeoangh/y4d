<?php $this->load->view('common/header'); ?>
    <!--BANNER AND SERACH BOX-->
   <style type="text/css">
      .list-enqu-btn ul li{
        display: block !important;
        float: none !important;
        padding: 10px;
        width: 100%
      }      
      .inn-page-bg {
          background: rgba(0, 0, 0, 0) url("../assets/images/p6.jpg") no-repeat scroll 0 0 / cover ;
          position: relative;
      }

   </style>
      
      <section id="background" class="inn-page-bg">
          <div class="container">
              <div class="row">
                  <div class="inn-pag-ban">
                      <h2>Story of Empowerment Details</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Story of Empowerment Details</span>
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
                 <div class="com-title" style="margin-bottom: 20px;padding-top: 15px;">
                     <h2><span class="style-left"></span>Story of Empowerment Details<span class="style-right"></span></h2>
                 </div>

                 <?php 
                  if (!empty($successStory_details)){
                    foreach ($successStory_details as $value) {
                      ?>
                        <div class="home-list-pop list-spac">
                            <div class="col-md-6">
                              <div class="blog-img"> 
                                <?php
                                         if(($value["DisplayImage"]!="") && file_exists("./admin/uploads/successstory/".$value['DisplayImage']))
                                         {
                                             ?>
                                            <img style="height: 300px" alt="<?php echo $value['DisplayImage'];?>" src="<?php echo base_url();?>admin/uploads/successstory/<?php echo $value['DisplayImage'];?>">
                                            <div class="list-enqu-btn">
                                                <ul>
                                                  <?php if($value['BeneficiaryDetails'] !=''){ ?>
                                                  <li><h5><i style="color: #EB5310" class="fa fa-pencil"></i> Beneficiary Details : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['BeneficiaryDetails']?></h5></li>
                                                  <?php } if($value['Before'] !=''){ ?>
                                                  <li><h5><i style="color: #EB5310" class="fa fa-pencil"></i> Before : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['Before']?></h5></li>
                                                  <?php } if($value['After'] !=''){ ?>
                                                  <li><h5><i style="color: #EB5310" class="fa fa-pencil"></i> After : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['After']?></h5></li>
                                                  <?php } ?>
                                                </ul>
                                              </div>
                                             <?php
                                         }
                                         else
                                         {
                                             ?>
                                                 <img src="<?php echo base_url();?>assets/images/defult.png" alt="" />
                                             <?php
                                         }
                                 ?>
                              </div>
                            </div>
                            <div class="col-md-6">
                              <div class="page-blog">
                                <?php if($value['TitleOfTheStory'] !=''){ ?>
                                <h3 style="font-size: 18px !important;"><?php echo $value['TitleOfTheStory']?></h3>
                                <?php } if($value['YDInterventionAndMethodology'] !=''){ ?>
                                <p style="padding-top: 20px"><?php echo $value['YDInterventionAndMethodology']?></p>
                                <?php } ?>
                                <div class="list-enqu-btn">
                                    <ul>
                                        <?php if($value['NameOfTheProject'] !=''){ ?>
                                        <li><h5><i style="color: #EB5310" class="fa fa-pencil"></i> Name Of The Project : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['NameOfTheProject']?></h5></li>
                                        <?php } if($value['FocusAreaOrSdgGoal'] !=''){ ?>
                                        <li><h5><i style="color: #EB5310" class="fa fa-list"></i> Focus Area : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['FocusAreaOrSdgGoal']?></h5></li>
                                        <?php } if($value['FinancialYear'] !=''){ ?>
                                        <li><h5><i style="color: #EB5310" class="fa fa-clock-o"></i> Financial Year : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['FinancialYear']?></h5></li>
                                        <?php } if($value['Location'] !=''){ ?>
                                        <li><h5><i style="color: #EB5310" class="fa fa-map-marker"></i> Location : <br/>&nbsp;&nbsp;&nbsp;<?php echo $value['Location']?></h5></li>
                                        <?php } ?>

                                        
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
      <?php
      if(!empty($successStoryImages))
      { ?>
        <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
          <div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
                  <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
              </div>
          <div class="container">
            <div class="home-list-pop list-spac">
              <div id="js-grid-lightbox-gallery-home" class="cbp" style="padding:20px;height:auto">
                <?php
                foreach ($successStoryImages as $value) 
                { ?>
                 <div class="cbp-item">
                     <a href="<?php echo base_url();?>admin/uploads/successstory/<?php if(!empty($value['PreviewImages'])){ echo $value['PreviewImages'];} ?>" class="cbp-lightbox">
                         <div class="cbp-caption-defaultWrap">
                             <img src="<?php echo base_url();?>admin/uploads/successstory/<?php if(!empty($value['PreviewImages'])){ echo $value['PreviewImages'];} ?>" alt="<?php echo $value['PreviewImages'];?>" style="height:250px;">
                         </div>
                     </a>
                 </div>
                 <?php
                }
                ?>
                      
              </div>
            </div>
          </div>
        </section>
        <?php
      }
      ?>

      <?php
      if(!empty($videoArr)) { ?>
        <section style="padding: 60px 0;" class="proj mar-bot-red-m30 pb-0">
            <div class="container">
                  <div class="cbp-l-inline" style="background: none;">
                      <div class="row">
                        <?php
                        foreach ($videoArr as $value) 
                        { ?>
                          <div class="col-md-4 col-sm-12">
                              <div class="hom-pro" style="margin-bottom: 20px"><iframe width="280" height="157" src="<?php echo $value;?>?autoplay=0&rel=0" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
                          </div>
                          <?php
                        } ?>
                      </div>
                  </div>
          </div>
        </section>
        <?php
      } ?>
      <?php $this->load->view('common/footer'); ?>