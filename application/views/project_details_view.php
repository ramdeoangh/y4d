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
                      <h2>Project Details</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Project Details</span>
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
                     <h2><span class="style-left"></span>Project Details<span class="style-right"></span></h2>
                 </div>

                 <?php 
                  if (!empty($project_details)){
                    foreach ($project_details as $value) {
                      ?>
                        <div class="home-list-pop list-spac">
                            <div class="col-md-6">
                              <div class="blog-img"> 
                                <?php
                                         if(($value["PreviewImage"]!="") && file_exists("./admin/uploads/projects/".$value['PreviewImage']))
                                         {
                                             ?>
                                            <img style="height: 300px" alt="<?php echo $value['PreviewImage'];?>" src="<?php echo base_url();?>admin/uploads/projects/<?php echo $value['PreviewImage'];?>">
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
                                <h3 style="font-size: 18px !important;"><?php echo $value['NameOfTheProject']?></h3>
                                <p style="padding-top: 20px"><?php echo $value['ProjectDescription']?></p>
                                <div class="list-enqu-btn">
                                    <ul>
                                       <li>
                                           <h5>Theme :- <?php echo $value['Theme']?></h5>
                                       </li>
                                       <li>
                                           <h5>Partner Agency :- <?php echo $value['PartnerAgency']?></h5>
                                       </li>
                                       <li>
                                           <h5>Direct Beneficiaries :- <?php echo $value['NoOfDirectBeneficiariesServed']?></h5>
                                       </li>
                                       <li>
                                           <h5>Indirect Beneficiaries :- <?php echo $value['NoOfIndirectBeneficiariesServed']?></h5>
                                       </li>
                                       <li>
                                           <h5>Location :- <i style="color: #EB5310" class="fa fa-map-marker"></i> <?php echo $value['Location']?></h5>
                                       </li>
                                       <a href="<?php echo base_url();?>donate" class="waves-effect waves-light btn-large" style="padding: 0px 15px;font-size: 12px;border-radius: 5px;height: 36px;line-height: 36px;margin-left: 10px;margin-top: 10px;width: auto;">Donate For The Cause</a>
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
      if(!empty($projectImages))
      { ?>
        <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
          <div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
                  <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
              </div>
          <div class="container">
            <div class="home-list-pop list-spac">
              <div id="js-grid-lightbox-gallery-home" class="cbp" style="padding:20px;height:auto">
                <?php
                foreach ($projectImages as $value) 
                { ?>
                 <div class="cbp-item">
                     <a href="<?php echo base_url();?>admin/uploads/projects/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" class="cbp-lightbox">
                         <div class="cbp-caption-defaultWrap">
                             <img src="<?php echo base_url();?>admin/uploads/projects/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" alt="<?php echo $value['Images'];?>" style="height:250px;">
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

          <?php $this->load->view('common/footer'); ?>