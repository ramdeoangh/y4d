<!DOCTYPE html>
<html lang="en">
<head>
  <title>Y4D Foundation - youth platform which works for the betterment of the society</title>
  <meta charset="utf-8">
  <meta content="ie=edge" http-equiv="x-ua-compatible">
  <meta content="template language" name="keywords">
  <meta content="Tamerlan Soziev" name="author">
  <meta content="Admin dashboard html template" name="description">
  <meta content="width=device-width, initial-scale=1" name="viewport">
  <link href="<?php echo base_url();?>assets/admin/img/favicon.png" rel="icon" type="image/png" title="favicon">
  <link href="http://fast.fonts.net/cssapi/487b73f1-c2d1-43db-8526-db577e4c822b.css" rel="stylesheet" type="text/css">
  <link href="<?php echo base_url();?>assets/admin/bower_components/select2/dist/css/select2.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/bower_components/slick-carousel/slick/slick.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/css/ladda.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/css/main.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/admin/css/pnotify.custom.min.css" rel="stylesheet">



  

  <?php
  if(isset($subview) && $subview != '')
  {
    $subviewPathArray=explode('/',$subview);
    if(!empty($subviewPathArray))
    {
      if(isset($subviewPathArray[1]) && $subviewPathArray[1] != '')
      {
          $this->load->view('admin/'.$subviewPathArray[1].'/css_view');
      }
    }
  }
  ?>
  <!-- /global stylesheets -->
  <script type="text/javascript">
  var base_url='<?php echo base_url();?>';
  </script>
</head>
<body <?php if(isset($subview) && $subview == 'admin/auth/login_view' || $subview == 'admin/auth/register_view' || $subview == 'admin/auth/resetpassword_view' || $subview == 'admin/auth/forgotpassword_view' || $subview == 'admin/auth/updatepassword_view'){  echo 'class="auth-wrapper"';}else{ echo 'class="full-screen with-content-panel menu-position-top"';}?>>
  <div <?php if(isset($subview) && $subview == 'admin/auth/login_view' || $subview == 'admin/auth/register_view' || $subview == 'admin/auth/resetpassword_view' || $subview == 'admin/auth/forgotpassword_view' || $subview == 'admin/auth/updatepassword_view'){  echo 'class="all-wrapper menu-side with-pattern"';}else{ echo 'class="all-wrapper with-side-panel solid-bg-all"';}?>>
<?php if(isset($subview) && $subview != 'admin/auth/login_view' && $subview != 'admin/auth/register_view' && $subview != 'admin/auth/resetpassword_view' && $subview != 'admin/auth/forgotpassword_view' && $subview != 'admin/auth/updatepassword_view'){?>
    <!-- <div aria-hidden="true" class="onboarding-modal modal fade animated show-on-load" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document">
            <div class="modal-content text-center">
                <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Skip Intro</span><span class="os-icon os-icon-close"></span></button>
                <div class="onboarding-slider-w">
                    <div class="onboarding-slide">
                        <div class="onboarding-media"><img alt="" src="<?php echo base_url();?>assets/admin/img/bigicon2.png" width="200px"></div>
                        <div class="onboarding-content with-gradient">
                            <h4 class="onboarding-title">Example of onboarding screen!</h4>
                            <div class="onboarding-text">This is an example of a multistep onboarding screen, you can use it to introduce your customers to your app, or collect additional information from them before they start using your app.</div>
                        </div>
                    </div>
                    <div class="onboarding-slide">
                        <div class="onboarding-media"><img alt="" src="<?php echo base_url();?>assets/admin/img/bigicon5.png" width="200px"></div>
                        <div class="onboarding-content with-gradient">
                            <h4 class="onboarding-title">Example Request Information</h4>
                            <div class="onboarding-text">In this example you can see a form where you can request some additional information from the customer when they land on the app page.</div>
                            <form>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="">Your Full Name</label>
                                            <input class="form-control" placeholder="Enter your full name..." type="text" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label for="">Your Role</label>
                                            <select class="form-control">
                                                <option>Web Developer</option>
                                                <option>Business Owner</option>
                                                <option>Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="onboarding-slide">
                        <div class="onboarding-media"><img alt="" src="<?php echo base_url();?>assets/admin/img/bigicon6.png" width="200px"></div>
                        <div class="onboarding-content with-gradient">
                            <h4 class="onboarding-title">Showcase App Features</h4>
                            <div class="onboarding-text">In this example you can showcase some of the features of your application, it is very handy to make new users aware of your hidden features. You can use boostrap columns to split them up.</div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <ul class="features-list">
                                        <li>Fully Responsive design</li>
                                        <li>Pre-built app layouts</li>
                                        <li>Incredible Flexibility</li>
                                    </ul>
                                </div>
                                <div class="col-sm-6">
                                    <ul class="features-list">
                                        <li>Boxed & Full Layouts</li>
                                        <li>Based on Bootstrap 4</li>
                                        <li>Developer Friendly </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
   
<?php } ?>
