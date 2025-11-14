<?php $this->load->view('common/header'); ?>

<style type="text/css">
	.validation-error-label{
	    color: red !important;
	    margin-top: 30px;
	}
	.validation-valid-label {
	    color: green !important;
	    margin-top: 30px;
	}
	#email-error{
	  color: red !important;
	  margin-top: 30px;
	}
	.quic-book-ser-full{
		background: none;
	}
	.com-title h3 {
	    font-size: 30px;
	    font-weight: 600;
	    margin-bottom: 0;
	    margin-top: 0;
	    padding-bottom: 15px;
	    text-transform: capitalize;
	}

	.com-title h3 span.style-left::before {
	    background-color: #ef6022;
	    content: "";
	    height: 2px;
	    position: absolute;
	    right: 30px;
	    top: 29px;
	    width: 15px;
	}

	.com-title h3 span.style-right::before {
	    background-color: #ef6022;
	    content: "";
	    height: 2px;
	    left: 30px;
	    position: absolute;
	    top: 29px;
	    width: 15px;
	}
	.com-title h3 span.style-left::after {
	    background-color: #ef6022;
	    content: "";
	    height: 2px;
	    position: absolute;
	    right: 30px;
	    top: 35px;
	    width: 30px;
	}
	
	  .com-title h3 span.style-right::after {
	      background-color: #ef6022;
	      content: "";
	      height: 2px;
	      left: 30px;
	      position: absolute;
	      top: 35px;
	      width: 30px;
	  }
	  .com-title h3 span {
	      position: relative;
	  }
	  .com-title h3 span {
	      color: #2a2b33;
	      font-size: 42px;
	      font-weight: 600;
	  }
	  .con-com{
	  	border: none !important;
	  }
	  @media only screen and (max-width: 600px) {
		  .com-padd {
		      padding: 100px 0;
		  }
	  }	
	.land-com-form form ul .select-dropdown li:nth-child(1):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(2):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(3):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(4):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(5):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(6):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(7):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(8):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(9):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(10):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(11):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li:nth-child(12):before{
		display:none;
	}
	.land-com-form form ul .select-dropdown li{
		margin-bottom:0px;
	}
</style>
	<!--HOME PROJECTS-->
	<section class="com-padd quic-book-ser-full">
		<div class="quic-book-ser">
			<div class="quic-book-ser-inn">
				<div class="quic-book-ser-left">
					<div class="land-com-form">
						<h2>Enquiry</h2>
						<form  action="<?php echo base_url();?>contact" class="contact-form row form-validate-jquery" id="contact-page-contact-form" method="post" enctype="multipart/form-data">
							<ul>
								<li>
									<div class="form-group row">
										<div class="input-field col s12">
											<input type="text"  name="name">
											<label>Name*</label>
										</div>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="input-field col s12">
											<input type="number"  name="phone">
											<label>Phone number*</label>
										</div>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="input-field col s12">
											<input type="email"  name="email">
											<label>Email*</label>
										</div>
									</div>
								</li>

								<li>
									<div class="row">
										<div class="input-field col s12">
											<select name="subject">
												<option value="">Select Subject*</option>
												<?php 
												if(!empty($contactussubjects)){ 
													foreach($contactussubjects as $contactussubject) { ?>
														<option value="<?php echo $contactussubject['ContactUsSubjectsId'];?>" <?php if($subjectId==$contactussubject['ContactUsSubjectsId']){ echo 'selected';}?>><?php echo $contactussubject['Subject'];?></option>
														<?php 
													} 
												} ?>
											</select>
										</div>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="input-field col s12">
											<!-- <input type="text"  name="message" id="select-category1" class="autocomplete auto-category">
											<label for="select-category1">Message</label> -->
											<textarea name="message" id="select-category1" class="autocomplete auto-category" style="border: 1px solid #d4d4d4;border-radius: 3px;height: 80px;"></textarea>
											<label for="select-category1">Message*</label>
										</div>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="input-field col s12">
										  	<div class="g-recaptcha" data-sitekey="6LfKX-EUAAAAAHNgRj1HbELe1zfFL3KMvH-sl0o3"></div>
										  	<input type="hidden" class="hiddenRecaptcha required" name="hiddenRecaptcha" id="hiddenRecaptcha">
										</div>
									</div>
								</li>
								<li>
									<div class="row">
										<div class="input-field col s12">
											<input type="submit" value="Send Request">
										</div>
									</div>
								</li>
								
							</ul>
						</form>
					</div>
				</div>


				<div class="quic-book-ser-right">
					<div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
			            <h3><span class="style-left"></span>Address & Contact Info<span class="style-right"></span></h3>
			        </div>

					<div class="con-com home-list-pop list-spac">
						<p><?php echo $widgets[0]['Text'];?></p> 
						<span>
							<img style="height: 20px" src="<?php echo base_url();?>assets/images/icon/phone.png" alt="" /> Phone: +91 <a href="tel:<?php echo $widgets[1]['Text'];?>"><?php echo $widgets[1]['Text'];?></a>
						</span>
						<span>
							<img style="height: 20px" src="<?php echo base_url();?>assets/images/icon/mail.png" alt="" /> Email: <a href="mailto:<?php echo $widgets[2]['Text'];?>"><?php echo $widgets[2]['Text'];?></a>
						</span>
					</div>
					<div class="con-com con-pag-map con-com-mar-bot-o home-list-pop list-spac">
						<iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyD7RIRRHikchxyKLDrH2DT2yu_R46k3drY&q=y4d" allowfullscreen=""></iframe>
					</div>
							<!-- <div class="com-title" style="margin-bottom: 20px;padding-top: 40px" id="ld-abour">
					            <h3><span class="style-left"></span>Touch with us<span class="style-right"></span></h3>
					        </div> -->

					<!-- <div class="con-com con-pag-map con-com-mar-bot-o home-list-pop list-spac">

						<h4 class="con-tit-top-o"></h4>
						<p><?php echo $widgets[0]['Text'];?></p>
						<iframe src="https://www.google.com/maps/embed/v1/place?key=AIzaSyD7RIRRHikchxyKLDrH2DT2yu_R46k3drY&q=y4d" allowfullscreen=""></iframe>
					</div> -->
				</div>

			</div>
		</div>
	</section>
	<?php $this->load->view('common/footer'); ?>	
	<script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
	<script type="text/javascript" src="<?php echo base_url();?>admin/assets/js/pnotify.min.js"></script>
	

	
<script>
	$(window).on('load', function() {
		<?php if($subjectId==3){ ?>
			alert('To unsubscribe monthly donation, please fill enquiry form with subscribed email, contact number and having subject "Unsubscribe Monthly Donation".');
		<?php } ?>
	});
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
	               }
	                else {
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
	       },
	       validClass: "validation-valid-label",
	       success: function(label) {
	       },
	     
	       rules: {
	         name: {
	               required: true,
	             },
	         phone: {
                   required: true
                 },
 	         email: {
 	               required: true,
 	               email:true
 	             },
 	         subject: {
                    required: true
                  },
 	         message: {
                    required: true
                  },
	            hiddenRecaptcha: {
	                required: function () {
	                    if (grecaptcha.getResponse() == '') {
	                        return true;
	                    } else {
	                        return false;
	                    }
	                }
	            },
	       },
	       messages: {
	           name: {
	               required: "Name is required",
	           },
	           phone: {
	               required: "Phone is required",
	           },
	           email: {
	               required: "Email is required",
	               email: "Enter valid email",
	           },
	           message: {
	               required: "Message is required",
	           },
	           subject: {
	               required: "Subject is required",
	           }

	       },
	       	submitHandler: function() {
	       		if (recaptcha.getResponse()) {
	       			var formData = new FormData($('.form-validate-jquery')[0]);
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
				                     if(data.status=='error')
				                     {
				                          $.each(data.errorfields, function()
				                          {
				                              $.each(this, function(name, value)
				                              {
				                                   if(name = 'projectmanager')
				                                   {
				                                     $('[name*="'+name+'"]').val('');
				                                   }
				                                   $('[name*="'+name+'"]').siblings('label').remove();
				                                   $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
				                              });
				                          });
				                           $('.tabbable a.legitRipple:first').trigger('click');
				                     }
				                     else
				                     {
				                           if(data.status=='success')
				                           {
				                         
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

	      }else {
	        alert('Please confirm captcha to proceed');
	    }
	  }
	});
</script>
			
	