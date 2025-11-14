<?php $this->load->view('common/header'); ?>
<style type="text/css">
        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
            z-index: 999;
            position: absolute;
            width: 320px;
            margin-top: 41px;
        }
    </style>
     <?php if($this->session->flashdata('success')){?>
    <div class="alert alert-block alert-success fade in  col-md-offset-8 col-md-4" style="float:left">
        <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
        <p style="font-size:15px"><?php echo $this->session->flashdata('success');?></p>
    </div>
     <?php } ?>

     <?php if($this->session->flashdata('error')){?>
    <div class="alert alert-block alert-success fade in  col-md-offset-8 col-md-4" style="float:left">
         <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
         <p><?php echo $this->session->flashdata('error');?></p>
     </div>
     <?php } ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Y4D Foundation - Empowering the Underprivileged</title>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Y4D works for Youth Empowerment, Women Empowerment, Children's Upliftment, Book 4 Purpose, Environmental Conservation, Livelihood">

    <!-- ========== Page Title ========== -->
    <title>SocioNXT | By Metta Social Pvt. Ltd.</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/images/y4d/fevicon.png" type="image/x-icon">

    <link href="<?php echo base_url();?>assets/book_for_all/style.css" rel="stylesheet" />
    <style>
        .book_for_all_hide{
            display: none;
        }
        .validation-error-label{
            color: red !important;
            margin-top: 0px;
        }
        .validation-valid-label {
            color: green !important;
            margin-top: 0px;
        }
        #email-error{
          color: red !important;
          margin-top: 0px;
        }
		p,li{
			font-size:16px;
			line-height:30px;
			font-weight:300;
		}
		.sticky-box p{
			font-size:14px;
			line-height:20px;
			font-weight:300;
		}
    </style>
    <link
      href="https://fonts.googleapis.com/css?family=Open+Sans:400,400italic,600,700%7CRoboto:400,500,700%7CRoboto+Condensed%7CLato:400,700"
      rel="stylesheet"
      type="text/css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Quicksand:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>
    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->

    <!-- Header 
    ============================================= -->
    <header></header>
    <!-- End Header -->
    <section>
      <div class="container-fluid px-0 position-relative">
        <image
          src="https://www.y4d.ngo/assets/images/meta_social_banner2.jpg"
          class="banner-image"
        />
        <div class="banner-overlay"></div>
        <h2 class="banner-title" style="text-align:left;padding-left:0px;"></h3>
        <h3 class="banner-subtitle"></h3>
      </div>
    </section>
    <!-- Start of Form 
    ============================================= -->
    <div class="form-wrapper sticky-box">
      <div class="form-boxx">
        <p class="fs-14">
          Your donation can make a world of difference for those are in need.
        </p>
        <div class="btn-group w-100 form-header-btn-group" role="group">
          <button
            id="pay-via-upi-btn"
            type="button"
            class="btn form-header-btn w-50 active"
          >
            Pay via UPI
          </button>
          <button
            id="bank-transfer-btn"
            type="button"
            class="btn form-header-btn w-50"
          >
            Bank Transfer
          </button>
        </div>
        <div id="qr-section">
          <p class="fs-14 qr-title fw-500">
            Donate by scanning the QR code below:
          </p>
          <div class="qr-wrapper">
            <img
              src="<?php echo base_url();?>assets/book_for_all/y4d-foundation-qr-code.png"
              class="qr-code"
            />
            <p class="fs-14">UPI ID: metta3.castler@rbl</p>
          </div>
          <p class="fs-14 qr-title fw-500">
            After donation, fill the form below for certificate:
          </p>
          <form class="contact-form p-4 mt-0 form-validate-jquery" id="donate-form" action="<?php echo base_url();?>contact/book_for_all" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="amount" name="amount" placeholder="Amount*" type="number" required/>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="full_name" name="full_name" placeholder="Full Name*" type="text" minlength="3" maxlength="200" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="local_address" name="local_address" placeholder="Address*" type="text" minlength="3" maxlength="400" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="mobile" name="mobile" placeholder="Mobile*" type="tel" minlength="10" maxlength="10" required/>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="pan_card" name="pan_card" placeholder="PAN Card*" type="text" minlength="10" maxlength="10" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="email" name="email" placeholder="Email*" type="email" required/>
                </div>
              </div>
            </div>
            <div class="row" style="display: none;">
              <div class="col-lg-12">
                <div class="form-group">
                  <input name="payment_type" value="UPI Transfer" type="hidden"/>
                </div>
              </div>
            </div>
              <!-- <div class="row">
                  <div class="col-lg-12">
                      <div class="form-group g-recaptcha" data-sitekey="6LfKX-EUAAAAAHNgRj1HbELe1zfFL3KMvH-sl0o3"></div>
                      <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
                  </div>
              </div> -->
            <div class="row">
              <div class="col-lg-12">
                <button id="bd-submit" type="submit" class="btn theme-button">
                  Submit
                </button>
              </div>
            </div>
          </form>
        </div>
        <div id="bank-details" class="hide">
          <p class="fs-14 fw-500 qr-title">Bank details:</p>
          <p class="fs-14">Beneficiary a/c name: Y4D Foundation</p>
          <p class="fs-14">Account no: 00014405670415</p>
          <p class="fs-14">IFSC code: RATN0000100</p>
          <p class="fs-14 qr-title fw-500">
            After donation, fill the form below for certificate:
          </p>
          <form class="contact-form p-4 mt-0 form-validate-jquery1" id="donate-form1" action="<?php echo base_url();?>contact/book_for_all" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="amount" name="amount" placeholder="Amount*" type="number" required/>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="full_name" name="full_name" placeholder="Full Name*" type="text" minlength="3" maxlength="200" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="local_address" name="local_address" placeholder="Address*" type="text" minlength="3" maxlength="400" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="mobile" name="mobile" placeholder="Mobile*" type="tel" minlength="10" maxlength="10" required/>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="pan_card" name="pan_card" placeholder="PAN Card*" type="text" minlength="10" maxlength="10" required/>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input class="form-control custom-input-field" id="email" name="email" placeholder="Email*" type="email" required/>
                </div>
              </div>
            </div>
            <div class="row" style="display: none;">
              <div class="col-lg-12">
                <div class="form-group">
                  <input name="payment_type" value="Bank Transfer" type="hidden"/>
                </div>
              </div>
            </div>
              <!-- <div class="row">
                  <div class="col-lg-12">
                      <div class="form-group g-recaptcha" data-sitekey="6LfKX-EUAAAAAHNgRj1HbELe1zfFL3KMvH-sl0o3"></div>
                      <input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
                  </div>
              </div> -->
            <div class="row">
              <div class="col-lg-12">
                <button id="bd-submit" type="submit" class="btn theme-button">
                  Submit
                </button>
              </div>
            </div>
          </form>
        </div>        
      </div>
    </div>
    <div class="container">
      <div class="row">
        <div class="content col-xs-12">
          <br/><h3>About</h3><br/><br/>
          <p>
            Established in 2015, Y4D Foundation is a youth led organisation
            working on empowering the underprivileged masses in rural,
            semi-urban, remote, or tribal settings through various and
            innovative interventions like Environment conservation, women
            empowerment, Food safety and security. Quality Education, Skill
            Training, Livelihood & Health Care. Y4D supports the SDG 2030 of the
            UN and places a strong emphasis on the ESG framework's "Social"
            pillar
          </p>
          <br/><h3>Goal</h3><br/><br/>
          <ul>
            <li style="list-style-type:circle;margin-left:15px;">
              Empower Youth through encouragement, education and employment to
              build a strong and prosperous society.
            </li>
            <li style="list-style-type:circle;margin-left:15px;">
              Work on various aspects impacting children to build an empowered
              future generation.
            </li>
            <li style="list-style-type:circle;margin-left:15px;">
              Empowering Citizens to live with dignity and get equal rights for
              them in society.
            </li>
            <li style="list-style-type:circle;margin-left:15px;">
              Creating a healthy, sustainable and Safe environment for citizens
              to live.
            </li>
          </ul>
          <br/><h3>Activity</h3><br/><br/>
          <p>
            Y4d, after observing that elementary-level books provided to
            students are overly focused on academic requirements, recognizes the
            need for a more comprehensive education that nurtures non-academic
            skills. In response, Y4D has developed the "Book 4 Purpose" through
            careful planning and collaboration with partner schools, seeking to
            offer students a broader exposure beyond their academic curriculum
            for which the. Key activities include
          </p>
          <ul class="numbered-list" style="padding-left:15px !important;">
            <li>Library Setup</li>
            <li>Hand holding with students to lead the school library</li>
            <li>Book Collection</li>
            <li>Training Programs</li>
            <li>Awareness Campaigns</li>
          </ul>
          <br/><h3>Outcome</h3><br/><br/>
          <ul class="numbered-list" style="padding-left:15px !important;">
            <li>Students exhibiting enhanced Cognitive Development</li>
            <li>
              Empowerment of Marginalized Students by providing access to
              resources
            </li>
            <li>
              Improved language proficiency and better Communication Skills
            </li>
            <li>
              Students exhibiting heightened empathy and Enhanced Emotional
              Intelligence.
            </li>
            <li>
              Parental Involvement in their child&apos;s Education enriching parental
              bonds
            </li>
          </ul>
          <br/><br/>
          <div class="highlight-box">
            <p class="mb-14"><b>Your support matters. Donate today to create reading spaces. Together, let&apos;s unlock the power of reading!</b></p>
            <p class="mb-0">Support 1 unit of the library : INR 25,000</p>
            <p class="mb-0">Support 2 unit of the library : INR 50,000</p>
            <p class="mb-0">Support 3 unit of the library : INR 75,000</p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>

<?php $this->load->view('common/footer'); ?>
<script src="<?php echo base_url();?>assets/book_for_all/main.js"></script>
<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>admin/assets/js/pnotify.min.js"></script>
<script>
    var validator = $(".form-validate-jquery").validate({
        ignore: '.select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        onfocusout: false,
        successClass: 'validation-valid-label',
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        // Different components require proper error label placement
        errorPlacement: function(error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
                if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo( element.parent().parent().parent().parent() );
                }else {
                    error.appendTo( element.parent().parent().parent().parent().parent() );
                }
            }
            // Unstyled checkboxes, radios
            else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
                error.appendTo( element.parent().parent().parent() );
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo( element.parent() );
            }
            // Inline checkboxes, radios
            else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                error.appendTo( element.parent().parent() );
            }
            // Input group, styled file input
            else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
                error.appendTo( element.parent().parent() );
            }
            else {
                error.insertAfter(element);
            }
            $('.custom-input-field').css('margin-bottom', '0px');
        },
        validClass: "validation-valid-label",
        success: function(label) {
        },
        rules: {
            amount: {
                required: true,
            },
            full_name: {
                required: true
            },
            local_address: {
                required: true
            },
            mobile: {
                required: true
            },
            pan_card: {
                required: true
            },
            email: {
                required: true,
                email:true
            },
            /*hiddenRecaptcha: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            },*/
        },
        messages: {
            amount: {
                required: "Amount is required",
            },
            full_name: {
                required: "Full name is required",
            },
            local_address: {
                required: "Local address is required",
            },
            mobile: {
                required: "Mobile is required",
            },
            pan_card: {
                required: "PAN card is required",
            },
            email: {
                required: "Email is required",
                email: "Enter valid email",
            },
        },
        submitHandler: function() {
            /*if (recaptcha.getResponse()) {
                var formData = new FormData($('.form-validate-jquery')[0]);*/
                $.ajax({
                    url: $('.form-validate-jquery').attr('action'),
                    type: 'POST',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(result) {
                        $('.blockMsg').html('<span class="label label-success"><i class="icon-spinner4 spinner"></i>&nbsp; Processing response</span>');      
                        var data = jQuery.parseJSON(result);
                        if(data.status=='error'){
                            $.each(data.errorfields, function(){
                                $.each(this, function(name, value){
                                    if(name = 'projectmanager'){
                                        $('[name*="'+name+'"]').val('');
                                    }
                                    $('[name*="'+name+'"]').siblings('label').remove();
                                    $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
                                    $('[name*="'+name+'"]').css('margin-bottom', '0px');
                                });
                            });
                            $('.tabbable a.legitRipple:first').trigger('click');
                        }else{
                            if(data.status=='success'){
                                $('.form-validate-jquery')[0].reset();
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
                                window.location.reload();
                            }else{
                                if(data.status == 'fail'){
                                    new PNotify({ 
                                        addclass: 'alert alert-styled-left',
                                        type: 'error',
                                        text: data.message,
                                        buttons: {
                                            closer_hover: false
                                        }
                                    });
                                }
                            }
                        }
                    }
                }).fail(function(){
                    $('.blockMsg').html('<span class="label label-danger"><i class="icon-spinner4 spinner"></i>&nbsp; Oops! 500 Internal Server Error occured try again</span>');
                    new PNotify({ 
                        addclass: 'alert alert-styled-left',
                        type: 'error',
                        text: 'Oops! 500 Internal Server Error occured try again',
                        buttons: {
                            closer_hover: false
                        }
                    });
                });
            /*}else {
                alert('Please confirm captcha to proceed');
            }*/
        }
    });
    var validator = $(".form-validate-jquery1").validate({
        ignore: '.select2-search__field', // ignore hidden fields
        errorClass: 'validation-error-label',
        onfocusout: false,
        successClass: 'validation-valid-label',
        highlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        unhighlight: function(element, errorClass) {
            $(element).removeClass(errorClass);
        },
        // Different components require proper error label placement
        errorPlacement: function(error, element) {
            // Styled checkboxes, radios, bootstrap switch
            if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container') ) {
                if(element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                    error.appendTo( element.parent().parent().parent().parent() );
                }else {
                    error.appendTo( element.parent().parent().parent().parent().parent() );
                }
            }
            // Unstyled checkboxes, radios
            else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
                error.appendTo( element.parent().parent().parent() );
            }
            // Input with icons and Select2
            else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
                error.appendTo( element.parent() );
            }
            // Inline checkboxes, radios
            else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                error.appendTo( element.parent().parent() );
            }
            // Input group, styled file input
            else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
                error.appendTo( element.parent().parent() );
            }
            else {
                error.insertAfter(element);
            }
            $('.custom-input-field').css('margin-bottom', '0px');
        },
        validClass: "validation-valid-label",
        success: function(label) {
        },
        rules: {
            amount: {
                required: true,
            },
            full_name: {
                required: true
            },
            local_address: {
                required: true
            },
            mobile: {
                required: true
            },
            pan_card: {
                required: true
            },
            email: {
                required: true,
                email:true
            },
            /*hiddenRecaptcha: {
                required: function () {
                    if (grecaptcha.getResponse() == '') {
                        return true;
                    } else {
                        return false;
                    }
                }
            },*/
        },
        messages: {
            amount: {
                required: "Amount is required",
            },
            full_name: {
                required: "Full name is required",
            },
            local_address: {
                required: "Local address is required",
            },
            mobile: {
                required: "Mobile is required",
            },
            pan_card: {
                required: "PAN card is required",
            },
            email: {
                required: "Email is required",
                email: "Enter valid email",
            },
        },
        submitHandler: function() {
            /*if (recaptcha.getResponse()) {
                var formData = new FormData($('.form-validate-jquery1')[0]);*/
                $.ajax({
                    url: $('.form-validate-jquery1').attr('action'),
                    type: 'POST',
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(result) {
                        $('.blockMsg').html('<span class="label label-success"><i class="icon-spinner4 spinner"></i>&nbsp; Processing response</span>');      
                        var data = jQuery.parseJSON(result);
                        if(data.status=='error'){
                            $.each(data.errorfields, function(){
                                $.each(this, function(name, value){
                                    if(name = 'projectmanager'){
                                        $('[name*="'+name+'"]').val('');
                                    }
                                    $('[name*="'+name+'"]').siblings('label').remove();
                                    $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
                                    $('[name*="'+name+'"]').css('margin-bottom', '0px');
                                });
                            });
                            $('.tabbable a.legitRipple:first').trigger('click');
                        }else{
                            if(data.status=='success'){
                                $('.form-validate-jquery1')[0].reset();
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
                                window.location.reload();
                            }else{
                                if(data.status == 'fail'){
                                    new PNotify({ 
                                        addclass: 'alert alert-styled-left',
                                        type: 'error',
                                        text: data.message,
                                        buttons: {
                                            closer_hover: false
                                        }
                                    });
                                }
                            }
                        }
                    }
                }).fail(function(){
                    $('.blockMsg').html('<span class="label label-danger"><i class="icon-spinner4 spinner"></i>&nbsp; Oops! 500 Internal Server Error occured try again</span>');
                    new PNotify({ 
                        addclass: 'alert alert-styled-left',
                        type: 'error',
                        text: 'Oops! 500 Internal Server Error occured try again',
                        buttons: {
                            closer_hover: false
                        }
                    });
                });
            /*}else {
                alert('Please confirm captcha to proceed');
            }*/
        }
    });
</script>