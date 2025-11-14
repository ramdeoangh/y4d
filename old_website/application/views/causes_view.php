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
                    <h2>Causes</h2>
                    <a href="<?php echo base_url();?>home">Home</a><span> > Causes</span>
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
                        <h2><span class="style-left"></span>Causes<span class="style-right"></span></h2>
                    </div>
                       <?php if(!empty($causes))
                       {
                        //print_r($causes);die;
                        foreach ($causes as $value)
                        { 

                            $CI = &get_instance();

                            

                                $donation= $CI->db->select('SUM(amount) as totalamount,donation_details')->from('memdonation')->where('donation_details', $value['id'])->get()->row_array();



                                $goal= $CI->db->select('cause_goal')->from('causes')->where('id', $value['id'])->get()->row_array();

                                $totalraise = $donation['totalamount']+$value['cause_raised'];
                                ?>
                            <div class="home-list-pop list-spac events">
                                <div class="col-md-12">
                                 <!--LISTINGS IMAGE-->
                                 <div class="col-md-3 list-ser-img">

                                    <?php
                                             if(($value["image"]!="") && file_exists("./uploads/causes/".$value['image']))
                                             {
                                                 ?>
                                                <img alt="<?php echo $value['image'];?>" src="<?php echo base_url();?>uploads/causes/mediumsize/<?php echo $value['image'];?>">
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
                                 <div class="col-md-9 home-list-pop-desc inn-list-pop-desc"> <a href="<?php echo base_url();?>home/cause_details/<?php echo $value['id']?>"><h3><?php echo $value['cause_name']?></h3></a>
                                     <div class="list-enqu-btn">
                                         <ul>
                                             <li>
                                                 <h5>Raised : <?php if( ($totalraise != "") || ($value['cause_raised'] != "")){ echo $totalraise;}else{echo "0";}?></h5>
                                             </li>
                                             <li>
                                                 <h5 style="color: #ef6022">Goal: <?php echo $value['cause_goal']?></h5>
                                             </li>

                                         </ul>
                                     </div>
                                     <p style="margin-top:15px;"><?php
                                     $string = $value['cause_description'];
                                      if (strlen($string) > 200)
                                      {
                                         $stringCut = substr($string, 0, 200);
                                         $cause_description = substr($stringCut, 0, strrpos($stringCut, ' '));
                                      }else{
                                        $cause_description=$value['cause_description'];
                                      }
                                     echo $cause_description?></p>
                                     <div class="list-enqu-btn">
                                         <ul>
                                             <li><a href="<?php echo base_url();?>home/cause_details/<?php echo $value['id']?>"><i aria-hidden="true" class="fa fa-info-circle"></i> Read More...</a> </li>
                                             <li><a href="<?php echo base_url();?>home/donate/<?php echo $value['id']?>"><i aria-hidden="true" class="fa fa-heart"></i> Donate </a> </li>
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
            </div>
        </section>

        <?php $this->load->view('common/footer'); ?>