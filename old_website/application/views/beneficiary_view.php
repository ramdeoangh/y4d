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
    <link href="<?php echo base_url();?>assets/css/materialize.clockpicker.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet"/><!-- 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-alpha.4/css/materialize.min.css" rel="stylesheet"/> -->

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

            .picker__select--year.browser-default {
                background-color: #ffffff;
                display: inline;
                width: 37%;
            }
            .picker__select--month{
              padding: 15px 2px !important;
            }
            .dropdown-content li {
                background-color: #fff;
                
                }
             /*.dropdown-content li.selected {
                 background-color: #b1b1b1;
             }*/

             .dropdown-content li:hover, .dropdown-content li.active, .dropdown-content li.selected {
                 background-color: #d7d7d7 !important;
             }
             .dropdown-content{
              background-color: #fff !important;
             }
             .select2 .selection .select2-selection--single, .select2-container--default .select2-search--dropdown .select2-search__field {
                 border-width: 0 0 1px 0 !important;
                 border-radius: 0 !important;
                 height: 4.05rem;
             }
             .select2-container--default .select2-selection--single .select2-selection__arrow {
                 top: 5px !important;
             }
             .select2-container--default .select2-selection--single{
              padding-left: 15px;
              padding-top: 5px;
             }
           
    </style>

</head>

<body>
    <!--PRE LOADING-->
    <div id="preloader">
        <div id="status">&nbsp;</div>
    </div>
  
  <section class="dir-pa-sp-top-bg" style="margin-top: -70px">
    <div class="container">
      <div class="row com-padd">
            <div class="com-title" id="ld-abour">
                    <h2><span class="style-left"></span>Beneficiary<span class="style-right"></span></h2>
                </div>
        <div class="col-md-12">
          <div class="hom-cre-acc-left hom-cre-acc-right">
            <div class="">
              <form id="beneficiary" method="post" action="<?php echo base_url();?>addbeneficiary/beneficiarySubmit">
                <div class="row">
                  <div class="input-field col s6">
                    <input id="beneficiary_name" name="beneficiary_name" type="text" class="validate">
                    <label for="beneficiary_name">Name of Beneficiaries</label>
                  </div>
                  <div class="input-field col s6">
                    <input id="beneficiary_parent_name" name="beneficiary_parent_name" type="text" class="validate">
                    <label for="beneficiary_parent_name">Name of Parents of Beneficiaries</label>
                  </div>
                </div>

                <div class="row">
                  <div class="input-field col s6">
                    <select name="age_group" id="age_group">
                      <option value="" disabled selected>Age Group</option>
                      <option value="10-20">10-20</option>
                      <option value="20-30">20-30</option>
                      <option value="30-40">30-40</option>
                      <option value="40-50">40-50</option>
                      <option value="50-60">50-60</option>
                      <option value="60-70">60-70</option>
                    </select>
                  </div>


                  <div class="input-field col s6">
                  <?php
                  if(!empty($state))
                  {

                  ?>
                   <select name="state" id="state">
                   <option value="" disabled selected>Select State</option>
                   <?php
                     foreach ($state as $key => $value)
                     {
                   ?>
                       <option value="<?php echo $value['id']?>"><?php echo $value['name']?></option>
                       <?php
                        }
                       
                       ?>
                   </select>
                    <?php
                   }
                    ?>
                  </div>
                  
                </div>
                <div class="row">

                  <div class="input-field col s6">
                     <select name="dist" id="dist">
                     </select>
                  </div>

                  <div class="input-field col s6">
                    <input id="village" name="village" type="text" class="validate">
                    <label for="village">Village</label>
                  </div>
               
                </div>

                <div class="row">
                  <div class="input-field col s6">
                    <input id="email" type="email" name="email" class="validate">
                    <label for="email">Email</label>
                  </div>
                  <div class="input-field col s6">
                    <input id="programme_name" name="programme_name" type="text" class="validate">
                    <label for="programme_name">Name of the Program</label>
                  </div>
                </div>

                <div class="row">
                
                  <div class="input-field col s6">
                    <input id="association" name="association" type="text" class="validate">
                    <label for="association">In Association with</label>
                  </div>

                 <div class="input-field col s6">
                   <input type="text"  name="start_date" id="start_date" class="datepicker" value="">
                   <label for="start_date">Select Date of activity</label>
                 </div>
              
              </div>
        
                <div class="row">
                  <div class="input-field s4">
                      <input style="background: none" type="submit" value="submit" name="Submit" class="waves-effect waves-light log-in-btn"> </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
  <script src="<?php echo base_url();?>assets/js/bootstrap.js" type="text/javascript"></script>
  <script src="<?php echo base_url();?>assets/js/materialize.min.js" type="text/javascript"></script>
  <script src="<?php echo base_url();?>assets/js/jquery.cubeportfolio.min.js" type="text/javascript"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
  <script src="<?php echo base_url();?>assets/js/custom.js"></script>
  <script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url();?>assets/admin/js/pnotify.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url();?>assets/js/materialize.clockpicker.js"></script>
 
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<!--   <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0-alpha.4/js/materialize.min.js"></script> -->

</body>
</html>
<script type="text/javascript">
  $('select').select2({width: "100%"});
</script>

<script type="text/javascript">

$("#state").change(function () {
        var end = this.value;
        var stateId = $('#state').val();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>addbeneficiary/getDistinct",
            data: {
              stateId: stateId
            },
            success: function(result)
             {
             $('#dist').html(result);
             $('#dist').material_select();
            },
            error: function(result) {
              alert('error');
            }
          });

    });

  $(".datepicker").pickadate({
    selectMonths: true, // Creates a dropdown to control month
    selectYears: true, // Creates a dropdown to control month
      close: 'Ok',
      closeOnSelect: true // Close upon selecting a date,
  });



 $(document).ready(function() {
         validator = $("#beneficiary").validate({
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
                     beneficiary_name:{
                         required: true
                     },
                     beneficiary_parent_name: {
                         required: true
                     },
                     email: {
                         required: true,
                         email: true
                     }

             },
             messages: {
                 beneficiary_name: {
                     required: "Beneficiary name is required"
                 },
                 beneficiary_parent_name: {
                     required: "Name of Parents Beneficiaries is required"
                 }, email: {
                     required: "Email is required",
                     email:"Please enter valid email address"
                 }
             },
             submitHandler: function(form) {
                 var formData = new FormData($('#beneficiary')[0]);
                 $.ajax({
                 url: $('#beneficiary').attr('action'),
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
                                        $('#beneficiary')[0].reset();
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
                                       window.location='<?php echo base_url();?>home';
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
