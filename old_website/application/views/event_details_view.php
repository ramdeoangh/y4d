<?php $this->load->view('common/header'); ?>
    <!--BANNER AND SERACH BOX-->
   <style type="text/css">
      .list-enqu-btn ul li{
        display: block !important;
        float: none !important;
        padding: 10px;
        width: 100%
      }

   </style>
      
      <section id="background" class="inn-page-bg">
          <div class="container">
              <div class="row">
                  <div class="inn-pag-ban">
                      <h2>Event Details</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Event Details</span>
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
                     <h2><span class="style-left"></span>Event Details<span class="style-right"></span></h2>
                 </div>

                 <?php 
                  if (!empty($event_details)){
                    foreach ($event_details as $value) {
                      ?>
                        <div class="home-list-pop list-spac">
                            <div class="col-md-6">
                              <div class="blog-img"> 
                                <?php
                                         if(($value["image"]!="") && file_exists("./uploads/events/".$value['image']))
                                         {
                                             ?>
                                            <img style="height: 300px" alt="<?php echo $value['image'];?>" src="<?php echo base_url();?>uploads/events/<?php echo $value['image'];?>">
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
                            </div>
                            <div class="col-md-6">
                              <div class="page-blog">
                                <h3 style="font-size: 18px !important;"><?php echo $value['event_name']?></h3>
                                <p style="padding-top: 20px"><?php echo $value['event_description']?></p>
                                <div class="list-enqu-btn">
                                    <ul>
                                        <li>
                                            <h5><i style="color: #EB5310" class="fa fa-calendar"></i> <?php echo date('d', strtotime($value['start_date']));?> <?php echo date('F', strtotime($value['start_date']));?> - <?php echo date('d', strtotime($value['end_date']));?> <?php echo date('F', strtotime($value['end_date']));?> </h5>
                                        </li>
                                        <li>
                                            <h5><i style="color: #EB5310" class="fa fa-clock-o"></i> <?php echo strtoupper(date('g:i a', strtotime($value['start_time'])));?>&nbsp;to&nbsp;<?php echo strtoupper(date('g:i a', strtotime($value['end_time'])));?> </h5>
                                        </li>

                                        <li>
                                            <h5 style="margin-left: 2px"><i style="color: #EB5310" class="fa fa-map-marker"></i> <?php echo $value['event_city']?></h5>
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
      <?php
      if(!empty($eventImages))
      { ?>
        <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
          <div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
                  <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
              </div>
          <div class="container">
            <div class="home-list-pop list-spac">
              <div id="js-grid-lightbox-gallery-home" class="cbp" style="padding:20px;height:auto">
                <?php
                foreach ($eventImages as $value) 
                { ?>
                 <div class="cbp-item">
                     <a href="<?php echo base_url();?>uploads/events/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" class="cbp-lightbox">
                         <div class="cbp-caption-defaultWrap">
                             <img src="<?php echo base_url();?>uploads/events/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>" style="height:250px;">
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