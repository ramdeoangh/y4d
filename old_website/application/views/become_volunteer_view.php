<?php $this->load->view('common/header'); ?>

<style type="text/css">
@media only screen and (max-width: 600px) {
  .inn-pag-ban h2{
  	font-size: 34px;
  }
}
	.quic-book-ser-full {
	    background: none;
	    display: inline-block;
	    width: 100%;
	}

	.validation-error-label{
	    color: red !important;
	    margin-left: 10px;
	}
	.validation-valid-label {
	    color: green !important;
	    margin-left: 10px;
	}
	#email-error{
	  color: red !important;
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

	  .cpn-pag-form form input, textarea {
	      height: 45px;
	      position: relative;
	      padding: 12px 44px;
	      box-sizing: border-box;
	  }



	  #filled-in-box-1 {
	      width: 100%;
	      display: block;
	      border: 0;
	      border: 1px solid #d4d4d4;
	      line-height: 24px;
	      font-size: 14px;
	      outline: none;
	      height: 40px;
	      background: #ffffff;
	      padding-left: 45px;
	      box-sizing: border-box;
	      border-radius: 3px;
	      color: #1a2a38;
	  }

	  .caret {
	      display: none;
	  }

	 .select-dropdown {
	     margin-left: -80px;
	     margin-top: 28px;
	     width: 122% !important;
	 }

	 .com-padd-redu-bot1 {
	     padding-bottom: 0px;
	 }

	 .required
	 {
	 	color:#F00;
	 }

</style>
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Become Volunteer</h2>
					<a href="<?php echo base_url();?>home">Home </a><span> > <a href="<?php echo base_url();?>volunteer_engagement">Volunteer Engagement</a></span><span> >> Become Volunteer</span>
					<div class="sec-title colored" style="padding-top: 15px">
					  <span class="decor"><span class="inner"></span></span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75" style="padding-bottom: 0px;">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 30px;padding-top: 15px;" id="ld-abour">
		            <h2><span class="style-left"></span>Become Volunteer<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">

							<div class="col-md-6">
								<div class="hom-cre-acc-left">
									<h3>Want to become Y4D volunteer??</h3>
									<p>We need volunteers in large numbers.</p>
									<ul>
										<li> <img src="<?php echo base_url();?>assets/images/icon/7.png" alt="">
											<div>
												<h5>Motivating the youth</h5>
												<p>Y4D Foundation is a platform for motivating the youth of our country because it believes that youths reverberate with boundless energy and passion. If one has the spark for motivating the youth and contribute to society, a citizen can associate with Y4D Foundation as a resourceful and precious volunteer for making a positive difference by clicking the following link.</p>
											</div>
										</li>

									</ul>
								</div>
							</div>
							<div class="col-md-6">
								<div class="hom-cre-acc-left hom-cre-acc-right">
									<form action="<?php echo base_url();?>contact/volunteer" class="contact-form row form-validate-jquery" id="contact-page-contact-form" method="post" enctype="multipart/form-data" novalidate="novalidate">
										<ul>
											<li>
												<div class="form-group row">
													<div class="input-field col s12">
														<input type="text" name="name">
														<label>Name <span class="required">*</span></label>
													</div>
												</div>
											</li>
											<li>
												<div class="row">
													<div class="input-field col s12">
														<input type="text" name="phone">
														<label>Phone number <span class="required">*</span></label>
													</div>
												</div>
											</li>
											<li>
												<div class="row">
													<div class="input-field col s12">
														<input type="email" name="email">
														<label>Email <span class="required">*</span></label>
													</div>
												</div>
											</li>


											<li>
												<div class="row">
													<div class="input-field col s12">
													<!--  <input type="checkbox" class="filled-in" name="checkshirt" id="filled-in-box-1">
													 <label for="filled-in-box-1" style="font-size:15px;margin-left:-30px;">Request for T-shirt</label>
													    <input type="hidden" id="isSelectTshirt" name="isSelectTshirt"> -->

													    <div class="col s12 hom-cr-acc-check">
													    	<input type="checkbox" id="test5" name="checkshirt" />
													    	<label for="test5" style="font-size:15px;margin-left:-30px;">Request for T-shirt</label>
													    </div>
													</div>
												</div>
											</li>

											<li>
												<div class="row" id="tshirtselect" style="display:none;">
													<div class="input-field col s12">
														<select name="tshirtsize" class="initialized" id="tshirt">
												         	<option value="">Select t-shirt size</option>
												         	<option value="small">Small</option>
												         	<option value="mediun">Mediun</option>
												         	<option value="large">Large</option>
												         	<option value="extra-large">Extra Large</option>
														</select>
													</div>
												</div>
											</li>
											<li>
												<div class="row">
													<div class="input-field col s12">
														<textarea type="address" name="address" style="font: none;"></textarea>
														<label>Address</label>
													</div>
												</div>
											</li>



											<li>
												<div class="row">
													<div class="input-field col s12">
														<input type="text" name="message" id="select-category1" class="autocomplete auto-category">
														<label for="select-category1">Message <span class="required">*</span></label>
													<ul class="autocomplete-content dropdown-content"></ul></div>
												</div>
											</li>


											<li>
												<div class="row">
													<div class="input-field col s12">
														<input type="submit" value="Submit">
													</div>
												</div>
											</li>
										</ul>
									</form>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>




				<?php  if(!empty($become_volunteer))

				                 {   ?>

				<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
				        <div class="container">
				            <div class="row">
				                    <div class="com-title" style="margin-bottom: 30px">
				                        <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
				                    </div>
				                    <div class="home-list-pop list-spac">
				                      <div class="col-md-12">
				                <div id="js-grid-lightbox-gallery-other-gallery" class="cbp">
				                    <?php
				                    foreach ($become_volunteer as $value)
				                    {
				                        ?>
				                        <div class="cbp-item web-design">
				                           <a href="<?php echo $value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
				                               <div class="cbp-caption-defaultWrap">
				                                   <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
				                               </div>
				                               <div class="cbp-caption-activeWrap">
				                                   <div class="cbp-l-caption-alignLeft">
				                                       <div class="cbp-l-caption-body">
				                                          <?php
				                                            $string = $value['description'];
				                                             if (strlen($string) > 70)
				                                             {
				                                                $stringCut = substr($string, 0, 70);
				                                                $string = substr($stringCut, 0, strrpos($stringCut, ' '));
				                                             }
				                                             ?>
				                                           <div class="cbp-l-caption-title"><?php echo $string;?></div>
				                                       </div>
				                                   </div>
				                               </div>
				                           </a>
				                       </div>
				                    <?php
				                    }
				                    ?>
				                </div>
				                </div>
				                </div>
				                <div id="js-loadMore-lightbox-gallery-other-gallery" class="cbp-l-loadMore-button" style="margin-bottom: 22px;">
				                    <a href="<?php echo base_url();?>home/loadmore_gallery/<?php echo 16;?>" class="cbp-l-loadMore-link" rel="nofollow">
				                        <span class="cbp-l-loadMore-defaultText">LOAD MORE</span>
				                        <span class="cbp-l-loadMore-loadingText">LOADING...</span>
				                        <span class="cbp-l-loadMore-noMoreLoading">NO MORE</span>
				                    </a>
				                </div>
				            </div>
				        </div>
				    </div>
				</section>


	<?php
	}
	?>


	<!--FOOTER SECTION-->
	<?php $this->load->view('common/footer'); ?>
		<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
		<script type="text/javascript" src="<?php echo base_url();?>assets/admin/js/pnotify.min.js"></script>
	<script>


	/*$(".filled-in").click(function ()
	 {
	 	alert("hii");
	      $("input[name='sport']:checked");
	  }*/
	  $('input[type="checkbox"]').change(function(event)
	  {
	  	if ($(this).is(":checked"))
	  	 {
           $("#tshirtselect").show();
            //$('#isSelectTshirt').val(1)

        } else {
            $("#tshirtselect").hide();
            $('#tshirt').val('');
            //$('#isSelectTshirt').val(0);
        }

	  });


	//select-dropdown

	   var validator = $(".form-validate-jquery").validate({
		       ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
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
		               error.insertAfter( element.parent() );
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
	 	         message: {
	                    required: true
	                  }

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
		           }

		       },
		       submitHandler: function() {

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
		                           else if(data.status=='done')
		                           {
    	                           		window.location="https://www.payumoney.com/paybypayumoney/#/E4297CA2D5CF23D4C7F4E0801F9D805D";

    	                           		

                               			     PNotify.removeAll();
    		                                  new PNotify({
    		                                      text: data.message,
    		                                      type:'success',
    		                                      delay:2000,
    		                                      buttons: {

    		                                          closer_hover: false

    		                                      }
    		                                  });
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

		      }
		});
	</script>

