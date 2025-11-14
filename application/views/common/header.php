<!DOCTYPE html>
<html lang="en">
<head>
    <title>Y4D Foundation - Empowering the Underprivilege</title>
    <!-- META TAGS -->
    <meta name="description" content="Y4D works for Youth Empowerment, Women Empowerment, Children's Upliftment, Book 4 Purpose, Environmental Conservation, Livelihood">
    <meta name="og:title" content="Y4D Foundation - youth platform which works for the betterment of the society">
    <meta name="og:description" content="Y4D works for Youth Empowerment, Women Empowerment, Children's Upliftment, Book 4 Purpose, Environmental Conservation, Livelihood">
    <meta property="og:url" content="http://www.y4d.ngo/">
    <meta name="_globalsign-domain-verification" content="tq1DwcBsND5coA0s83wMScyo3KYghAtPyy2mlwudh6" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- FAV ICON(BROWSER TAB ICON) -->
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/y4d/fevicon.png" type="image/x-icon">
    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Poppins%7CQuicksand:500,700" rel="stylesheet">
    <!-- FONTAWESOME ICONS -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url();?>assets/css/cubeportfolio.min.css">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/font-awesome.min.css">
    <!-- ALL CSS FILES -->
    <link href="<?php echo base_url();?>assets/css/materialize.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets/css/style.css" rel="stylesheet">
    <link href="<?php echo base_url();?>assets/css/bootstrap.css" rel="stylesheet" type="text/css" />
    <!-- RESPONSIVE.CSS ONLY FOR MOBILE AND TABLET VIEWS -->
    <link href="<?php echo base_url();?>assets/css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.theme.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,400italic,600,700%7CRoboto:400,500,700%7CRoboto+Condensed%7CLato:400,700" rel="stylesheet" type="text/css">
    <!-- load css for cubeportfolio -->
    <link rel="stylesheet" href="<?php echo base_url();?>assets/css/pnotify.custom.min.css">     
    <style type="text/css">
        .dir-ho-t-tit a{
            color: #ef6022;
            font-weight: bold;
        }
        .dir-ho-t-tit span{
            color: #fff;
            font-weight: bold;
        }
        .inn-page-bg {
            background: rgba(0, 0, 0, 0) url("assets/images/p6.jpg") no-repeat scroll 0 0 / cover ;
            position: relative;
        }
        .inn-pag-ban a{
            color: #ef6022;
            font-weight: bold;
        }
        .inn-pag-ban span{
            color: #fff;
            font-weight: bold;
        }
        h2{
        text-align:center;
        padding: 20px;
        }
        .ed-sub-drop-menu::after {
            content: "";
            float: none !important;
            font-family: FontAwesome;
            font-size: 14px;
            font-weight: 900;
            top:0px !important;
            padding: 5px;
            position: relative;
        }
        /*breadcrumb*/
        .sec-title span.decor {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid #E6E6E6;
            background: #fff;
            display: inline-block;
            position: relative;
            z-index: 1;
        }
        .sec-title span.inner {
            width: 6px;
            height: 6px;
            background: #EAEAEA;
            border-radius: 50%;
            display: block;
            margin: auto;
            margin-top: 3px;
        }
        .sec-title span.decor:before,
        .sec-title span.decor:after {
            content: '';
            position: absolute;
            top: 5px;
            width: 50px;
            height: 2px;
            background: #E6E6E6;
            z-index: -1;
        }
        .sec-title span.decor:before {
            left: 14px;
        }
        .sec-title span.decor:after {
            right: 14px;
        }
        .sec-title.text-left span.decor {
            margin-left: 50px;
        }
        .sec-title.style-two span.decor {
            border-color: #f14b05;
        }
        .sec-title.style-two span.decor .inner {
            background: #f14b05;
        }
        .sec-title.style-two span.decor:after {
            right: -94px;
        }
        .sec-title.style-two span.decor:before,
        .sec-title.style-two span.decor:after {
            background: #DCDCDC;
        }
        .sec-title.colored span.decor {
            border-color: #eb5310;
        }
        .sec-title.colored span.decor span.inner {
            background: #eb5310;
        }
        .sec-title.colored span.decor:before,
        .sec-title.colored span.decor:after {
            background: #eb5310;
        }
        .sec-color {
            color: #202a30;
            font-weight: 700;
        }
        .inn-pag-ban .sec-title span.decor::before, .inn-pag-ban .sec-title span.decor::after {
            background: #dadada none repeat scroll 0 0;
        }
        .inn-pag-ban h2 {
            padding-bottom: 0px;
        }
    </style>
</head>
<body>
    <!-- <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_GB/sdk.js#xfbml=1&version=v10.0" nonce="WSguQgRY"></script> -->
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
    <section>
        <?php $globalwidgetsHeader=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(5,6,31));?>
        <div class="v3-top-menu">
            <div class="container">
                <div class="row">
                    <div class="v3-menu">
                        <div class="v3-m-1">
                            <a href="<?php echo base_url();?>home"><img src="<?php echo base_url();?>assets/images/y4d/logo.png" alt=""> </a>
                        </div>
                        <div class="v3-m-2">
                            <ul>
                                <li><a class='dropdown-button' href='<?php echo base_url();?>home'>Home</a>
                                </li>
                                <li><a class='dropdown-button ed-sub-menu' href='<?php echo base_url();?>who_are_we' data-activates='drop-menu-who'>About Us</a>
                                </li>
                                <li><a class='dropdown-button ed-sub-menu' href='<?php echo base_url();?>what_we_do' data-activates='drop-mega-menu'>What we do</a>
                                </li>
                                <li><a class='dropdown-button' href='<?php echo base_url();?>projects'>Projects</a></li>
                                <li><a class='dropdown-button ed-sub-menu' href='#' data-activates='drop-menu-media'>Media Corner</a></li>
                                <li><a class='dropdown-button' href='<?php echo base_url();?>gallery'>Gallery</a></li>
                                <li><a class='dropdown-button' href='<?php echo base_url();?>contact_us'>Contact Us</a></li>
                                <li><a class='dropdown-button' href='<?php echo base_url();?>donate' style="color:#EF6022">Donate</a></li>
                            </ul>
                        </div>
                        <a style="position: fixed;top:225px;right: 0px" href="#socialIcons" id="socialIconBtn"><img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $globalwidgetsHeader[0]['Image'];?>"></a>
                        <a style="position: fixed;top:290px;right: 0px" href="<?php echo base_url();?>donate" target="_blank"><img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $globalwidgetsHeader[1]['Image'];?>"></a>
                        <div class="v3-m-4">
                            <ul style="margin-left:10px;margin-top:10px;">
                                <li style="display: inline;"><i class="fa fa-phone fa-lg" aria-hidden="true"></i></li>
                                <li style="display: inline;"><img src="<?php echo base_url();?>assets/images/whatsapp.png" height="15px;"></li>
                            </ul>
                        </div>
                        <div class="v3-m-4">
                            <ul style="margin-top: 10px; position: absolute; margin-left: 10px;">
                                <li><a href="tel:<?php echo $globalwidgetsHeader[2]['Text'];?>" style="margin-top:10px;font-weight:bold;font-size: 15px;display: inline"><?php echo $globalwidgetsHeader[2]['Text'];?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="all-drop-down-menu">
                        <ul id='drop-menu-who' class='dropdown-content'>
                            <li><a class='dropdown-button2' href='<?php echo base_url();?>who_are_we' data-activates='dropdown2' data-hover="hover" data-alignm="left"> About Us</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>who_are_we#ld-start">Overview</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>who_are_we#ld-ser">Vision & Mission</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>who_are_we#ld-award">Milestones & Awards</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>who_are_we#our_team">Our Team</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>who_are_we#legal">Legal Status & Empanelments</a></li>
                        </ul>
                    </div>
                    <div class="all-drop-down-menu">
                        <ul id='drop-mega-menu' class='dropdown-content'>
                            <li><a class='dropdown-button2' href='<?php echo base_url();?>what_we_do' data-activates='dropdown2' data-hover="hover" data-alignm="left"> What we do</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>children_upliftment">Child Upliftment</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>youth_empowerment">Youth Empowerment</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>csr_partnerships">CSR Partnerships</a></li>
                            <li class="divider"></li>
                        </ul>
                    </div>
                    <div class="all-drop-down-menu">
                        <ul id='drop-menu-media' class='dropdown-content'>
                            <li><a class='dropdown-button2' href='javascript:void(0);' data-activates='dropdown2' data-hover="hover" data-alignm="left"> Media Corner</a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>newsletters"></i>Newsletters </a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>events"></i>Events </a></li>
                            <li class="divider"></li>
                            <li><a href="<?php echo base_url();?>story_of_empowerment"></i>Story of Empowerment</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="v3-mob-top-menu">
            <div class="container">
                <div class="row">
                    <div class="v3-mob-menu">
                        <div class="v3-mob-m-1">
                            <a href="<?php echo base_url();?>home"><img src="<?php echo base_url();?>assets/images/y4d/logo.png" alt=""> </a>
                        </div>
                        <div class="v3-mob-m-2">
                           <div class="v3-top-ri">
                            <ul>
                                <li></li>
                                <li></li>
                                <li><a style="background-color: #ef6022;border: none" href="#" class="ts-menu-5" id="v3-mob-menu-btn"><i class="fa fa-bars" aria-hidden="true"></i>Menu</a> </li>
                            </ul>
                           </div>
                        </div>
                    </div>
                    <a style="position: fixed;top:290px;right: 0px" href="<?php echo base_url();?>donate" target="_blank"><img src="<?php echo base_url();?>assets/images/Donate.png"></a>
                </div>
            </div>
        </div>
        <div class="mob-right-nav" data-wow-duration="0.5s">
            <div class="mob-right-nav-close"><i class="fa fa-times" aria-hidden="true"></i> </div>
            <a href="<?php echo base_url();?>home"><h5>Home</h5></a>
            <a href="<?php echo base_url();?>who_are_we"><h5>About Us</h5></a>
            <ul>
                <li><a href="<?php echo base_url();?>who_are_we#ld-start"><i class="fa fa-angle-right" aria-hidden="true"></i>Overview</a></li>
                <li><a href="<?php echo base_url();?>who_are_we#ld-ser"><i class="fa fa-angle-right" aria-hidden="true"></i>Vision & Mission</a></li>
                <li><a href="<?php echo base_url();?>who_are_we#ld-award"><i class="fa fa-angle-right" aria-hidden="true"></i>Milestones & Awards</a></li>
				<li><a href="<?php echo base_url();?>who_are_we#our_team"><i class="fa fa-angle-right" aria-hidden="true"></i>Our Team</a></li>
                <li><a href="<?php echo base_url();?>who_are_we#legal"><i class="fa fa-angle-right" aria-hidden="true"></i>Legal Status & Empanelments</a></li>
            </ul>
            <a href="<?php echo base_url();?>what_we_do"><h5>What we do</h5></a>            
            <ul>
                <li><a href="<?php echo base_url();?>children_upliftment"><i class="fa fa-angle-right" aria-hidden="true"></i>Child Upliftment</a></li>
                <li><a href="<?php echo base_url();?>youth_empowerment"><i class="fa fa-angle-right" aria-hidden="true"></i>Youth Empowerment</a></li>
                <li><a href="<?php echo base_url();?>csr_partnerships"><i class="fa fa-angle-right" aria-hidden="true"></i>CSR Partnerships</a></li>
            </ul>
            <a href='<?php echo base_url();?>projects'><h5>Projects</h5></a>
            <a href='javascript:void(0);'><h5>Media Corner</h5></a>
            <ul>
                <li><a href="<?php echo base_url();?>newsletters"><i class="fa fa-angle-right" aria-hidden="true"></i>Newsletters </a></li>
                <li><a href="<?php echo base_url();?>events"><i class="fa fa-angle-right" aria-hidden="true"></i>Events </a></li>
                <li><a href="<?php echo base_url();?>story_of_empowerment"><i class="fa fa-angle-right" aria-hidden="true"></i>Story of Empowerment</a></li>
            </ul>
            <a href='<?php echo base_url();?>gallery'><h5>Gallery</h5></a>
            <a href='<?php echo base_url();?>contact_us'><h5>Contact Us</h5></a>            
            <a href='<?php echo base_url();?>donate'><h5 style="color:#EF6022">Donate</h5></a>
        </div>
    </section>