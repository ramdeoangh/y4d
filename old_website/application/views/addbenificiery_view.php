<!DOCTYPE html>
<html lang="en">

<head>
    <title>Y4D Foundation - youth platform which works for the betterment of the society</title>
    <!-- META TAGS -->
    <meta name="description" content="Y4D works for Youth Empowerment, Women Empowerment, Children's Upliftment, Book 4 Purpose, Environmental Conservation, Livelihood">
    <meta name="og:title" content="Y4D Foundation - youth platform which works for the betterment of the society">
    <meta name="og:description" content="Y4D works for Youth Empowerment, Women Empowerment, Children's Upliftment, Book 4 Purpose, Environmental Conservation, Livelihood">
    <meta property="og:url" content="http://www.y4d.ngo/">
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
    <link href="http://fonts.googleapis.com/css?family=Open+Sans:400,400italic,600,700%7CRoboto:400,500,700%7CRoboto+Condensed%7CLato:400,700" rel="stylesheet" type="text/css">

    <link href="<?php echo base_url();?>assets/css/pnotify.custom.min.css" rel="stylesheet">
    <!-- load css for cubeportfolio -->

     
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
        background: rgba(0, 0, 0, 0) url("images/y4d/brand3.jpg") no-repeat scroll 0 0 / cover ;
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
    .validation-error-label
    {
        color:#F00;
    }

    .tz-register {
                background: rgba(0, 0, 0, 0) url("<?php echo base_url();?>assets/images/login_cover.jpg") no-repeat scroll 0 0 / cover ;
            }
        .dropdown-content{
                       background-color: #fff !important;
                      }

    </style>
</head>

<body data-ng-app="">
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
    <!--TOP SEARCH SECTION-->

    
    <section class="tz-register" style="height: 100vh; margin-top: -20px">
            <div class="log-in-pop">
                <div class="log-in-pop-left">
                    <h1>Hello... <span></span></h1>
                    <p>Welcome to Y4D Foundation</p>
                    <h4>Login with Email Id and Password.</h4>
                </div>
                <div class="log-in-pop-right">
                    <a href="#" class="pop-close" data-dismiss="modal"><img src="images/cancel.html" alt="" />
                    </a>
                    <h4>Login</h4>
                       <form class="s12" action="<?php echo base_url();?>beneficiarydetails" id="login">
                        <div>
                            <div class="input-field s12">
                                <input type="email" class="validate" name="email" id="email">
                                <label>Email id </label>
                            </div>
                        </div>
                        <div>
                            <div class="input-field s12">
                                <input type="password" class="validate" name="password">
                                <label>Password</label>
                            </div>
                        </div>
                        <div>
                            <div class="input-field s4">
                                <input type="submit" value="Login" name="login" class="waves-effect waves-light log-in-btn"> </div>
                        </div>
                        <div>
                            <!-- <div class="input-field s12"> <a href="<?php echo base_url();?>register/forgotpassword">Forgot password</a> | <a href="<?php echo base_url();?>register">Create a new account</a> </div> -->
                        </div>
                       </form>
                </div>
            </div>
    </section>
    <section class="copy" style="position:absolute; bottom:0;width: 100%">
        <div class="container">
            <p>Designed and developed by <a target="_blank" href="http://www.unichronic.com/">Unichronic Systems Pvt Ltd</a></p>
        </div>
    </section>

    
       <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
       <script src="<?php echo base_url();?>assets/js/bootstrap.js" type="text/javascript"></script>
       <script src="<?php echo base_url();?>assets/js/materialize.min.js" type="text/javascript"></script>
       <script src="<?php echo base_url();?>assets/js/jquery.cubeportfolio.min.js" type="text/javascript"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
       <script src="<?php echo base_url();?>assets/js/custom.js"></script>
       <script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
       <script type="text/javascript" src="<?php echo base_url();?>assets/js/pnotify.min.js"></script>
       <script type="text/javascript">
        $(document).ready(function() {
                validator = $("#login").validate({
                    errorClass: 'validation-error-label',
                    onblur: true,
                    successClass: 'validation-valid-label',
                    highlight: function(element, errorClass) {
                        $(element).removeClass(errorClass);
                    },
                    unhighlight: function(element, errorClass) {
                        $(element).removeClass(errorClass);
                    },
                    // Different components require proper error label placement
                   errorElement : 'span',
                   errorPlacement: function(error, element) {
                     var placement = $(element).data('error');
                     if (placement) {
                       $(placement).append(error)
                     } else {
                       error.insertAfter(element);
                     }
                   },
                    validClass: "validation-valid-label",
                    success: function(label) {
                        label.addClass("validation-valid-label").html("")
                    },
                    rules: {
                            email:{
                                required: true,
                                    email: true
                            },
                            password: {
                                required: true,
                                minlength:5
                            }

                    },
                    messages: {
                        email: {
                            required: "Email is required",
                            email:"Please enter valid email address"
                        },
                        password: {
                            required: "Password is required",
                            minlength: "Password must be at least 5 characters",
                        },
                    },
                    submitHandler: function(form) {
                        var formData = new FormData($('#login')[0]);
                        $.ajax({
                        url: $('#login').attr('action'),
                        type: 'POST',
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(result) {
                                  var data = $.parseJSON(result);
                                  if(data.status=='error')
                                  {
                                       $.each(data.errorfields, function()
                                       {
                                           $.each(this, function(name, value)
                                           {
                                            $('[name*="'+name+'"]').siblings('span').remove();
                                                $('[name*="'+name+'"]').after('<span id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</span>');
                                           });
                                       });

                                  }
                                  else
                                  {
                                   
                                        if(data.status=='success')
                                        {
                                               $('#login')[0].reset();
                                               validator.resetForm();
                                               PNotify.removeAll();
                                              new PNotify({ 
                                               addclass: 'alert alert-styled-left',
                                               type: 'success',
                                                  text: data.message,
                                                  buttons: {
                                                      closer_hover: false
                                                  }
                                              });
                                              window.location='<?php echo base_url();?>beneficiarydetails/loadbeneficiary';
                                        }
                                        else
                                        {
                                            if(data.status == 'fail')
                                            {
                                               new PNotify({ 
                                                 addclass: 'alert alert-styled-left',
                                                 type: 'error',
                                                 text: data.message,
                                                 buttons: {
                                                     closer_hover: false
                                                 }
                                               });

                                            }
                                            window.location='<?php echo base_url();?>beneficiarydetails';
                                         }
                                  }
                              }
                       }).fail(function(){

                                      new PNotify({
                                        delay:10000,styling:'fontawesome',
                                        type: 'error',
                                        text: 'Oops! 500 Internal Server Error occured try again',
                                        buttons: {
                                            closer_hover: false
                                        }
                                      });
                                });
                       return false;
                   }
             });


       });
       </script>