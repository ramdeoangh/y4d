<?php $this->load->view('common/header'); ?>
    <!--BANNER AND SERACH BOX-->
   <style type="text/css">
      .list-enqu-btn ul li{
              display: block !important;
              float: none !important;
              padding: 10px
            }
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
                      <h2>Cause Details</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Cause Details</span>
                   </div>
              </div>
          </div>
      </section>

      <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
          <div class="container">
              <div class="row">
                  <div class="com-title" style="margin-bottom: 20px;padding-top: 15px;">
                      <h2><span class="style-left"></span>Cause Details<span class="style-right"></span></h2>
                  </div>

                  <?php 
                   if (!empty($cause_details)){
                     foreach ($cause_details as $value) 
                     {

                     	$CI = &get_instance();

                     	

                     	    $donation= $CI->db->select('SUM(amount) as totalamount,donation_details')->from('memdonation')->where('donation_details', $value['id'])->get()->row_array();



                     	    $goal= $CI->db->select('cause_goal')->from('causes')->where('id', $value['id'])->get()->row_array();

                     	    $totalraise = $donation['totalamount']+$value['cause_raised'];
                       ?>
           <div class="home-list-pop list-spac">
            
             <div class="col-md-6">
               <div class="blog-img">
                 <?php
                          if(($value["image"]!="") && file_exists("./uploads/causes/".$value['image']))
                          {
                              ?>
                             <img style="height: 300px" alt="<?php echo $value['image'];?>" src="<?php echo base_url();?>uploads/causes/mediumsize/<?php echo $value['image'];?>">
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
                 <h3 style="font-size: 18px !important;"><?php echo $value['cause_name']?></h3>
                 <p style="margin-top:20px;"><?php echo $value['cause_description']?></p>
                 <div class="list-enqu-btn">
                     <ul>
                         <li>
                             <h5>Raised : <?php if( ($totalraise != "") || ($value['cause_raised'] != "")){ echo $totalraise;}else{echo "0";}?></h5>
                         </li>
                         <li>
                             <h5 style="color: #ef6022">Goal: <?php echo $value['cause_goal']?></h5>
                         </li>
                         <li style="margin-top:12px;margin-left: -5px"><a href="<?php echo base_url();?>home/donate/<?php echo $value['id']?>"><i aria-hidden="true" class="fa fa-heart"></i> Donate </a> </li>
                     </ul>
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
       if(!empty($causeImages))
       { ?>
         <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
           <div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
                   <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
               </div>
           <div class="container">
             <div class="home-list-pop list-spac">
               <div id="js-grid-lightbox-gallery-home" class="cbp" style="padding:20px;height:auto">
                 <?php
                 foreach ($causeImages as $value) 
                 { ?>
                  <div class="cbp-item">
                      <a href="<?php echo base_url();?>uploads/causes/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" class="cbp-lightbox">
                          <div class="cbp-caption-defaultWrap">
                              <img src="<?php echo base_url();?>uploads/causes/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>" style="height:250px;">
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