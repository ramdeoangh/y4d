<?php $this->load->view('common/header'); ?>
    <!--BANNER AND SERACH BOX-->
   <style type="text/css">
      .list-enqu-btn ul li a:hover {
          color: #fff;
          background-color: #ef6022;
          border: 1px solid #ef6022;
     }
       .myprojectli,.list-enqu-btn ul li{
         width: 50% !important;
       }
     @media only screen and (max-width: 600px) {
       .myprojectli,.list-enqu-btn ul li{
         width: 100% !important;
         padding-bottom: 10px !important;
       }

     }

   </style>

      <section id="background" class="inn-page-bg">
          <div class="container">
              <div class="row">
                  <div class="inn-pag-ban">
                      <h2>Projects</h2>
                      <a href="<?php echo base_url();?>home">Home</a><span> > Projects</span>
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
                      <h2><span class="style-left"></span>Projects<span class="style-right"></span></h2>
                  </div>                  
                  <?php
                  if (!empty($projects)){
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
                      }
                  } ?>
              </div>
          </div>
      </section>

          <?php $this->load->view('common/footer'); ?>