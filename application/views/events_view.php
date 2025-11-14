<?php $this->load->view('common/header'); ?>
    <!--BANNER AND SERACH BOX-->
   <style type="text/css">
      .list-enqu-btn ul li a:hover {
          color: #fff;
          background-color: #ef6022;
          border: 1px solid #ef6022;
     }
     

   </style>

      <section id="background" class="inn-page-bg">
          <div class="container">
              <div class="row">
                  <div class="inn-pag-ban">
                      <h2>Events</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Events</span>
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
                  <div class="com-title" style="margin-bottom: 20px;padding-top: 15px">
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
                                              if(($event["EventImage"]!="") && file_exists("./admin/uploads/events/".$event['EventImage']))
                                              {
                                                  ?>
                                                 <img style="height: 187px" alt="<?php echo $event['EventImage'];?>" src="<?php echo base_url();?>admin/uploads/events/<?php echo $event['EventImage'];?>">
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
                                  <!--LISTINGS: CONTENT-->
                                  <div class="col-md-9 home-list-pop-desc inn-list-pop-desc">
                                    <a href="<?php echo base_url();?>event_details/<?php echo $event['EventsId']?>"><h3><?php echo $event['Name']?></h3></a>
                                      <div class="list-enqu-btn">
                                          <ul>
                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-clock-o"></i> <?php echo strtoupper(date('g:i a', strtotime($event['StartTime'])));?>&nbsp;to&nbsp;<?php echo strtoupper(date('g:i a', strtotime($event['EndTime'])));?></h5>
                                              </li>
                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-calendar"></i> <?php echo date('d', strtotime($event['StartDate']));?> <?php echo date('F', strtotime($event['StartDate']));?> - <?php echo date('d', strtotime($event['EndDate']));?> <?php echo date('F', strtotime($event['EndDate']));?></h5>
                                              </li>

                                              <li>
                                                  <h5><i style="color: #EB5310" class="fa fa-map-marker"></i> <?php echo $event['City']?></h5>
                                              </li>

                                          </ul>
                                      </div>
                                      <p style="margin-top:15px;"><b>Description: </b><?php
                                      $string = $event['Description'];
                                       if (strlen($string) > 200)
                                       {
                                          $stringCut = substr($string, 0, 200);
                                          $event_description = substr($stringCut, 0, strrpos($stringCut, ' '));
                                       }else{
                                        $event_description =$event['Description'];
                                       }
                                      echo $event_description;?></p>
                                      <div class="list-enqu-btn">
                                          <ul>
                                              <li><a href="<?php echo base_url();?>event_details/<?php echo $event['EventsId']?>"><i aria-hidden="true" class="fa fa-info-circle"></i> Read More...</a>
                                              </li>
                                              <li><a href="<?php echo base_url();?>home/contact_us"><i aria-hidden="true" class="fa fa-phone"></i> Contact Us</a>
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