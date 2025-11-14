<!-- End of button plugin-->
<script type="text/javascript" src="<?php echo base_url();?>assets/js/pnotify.min.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/pnotify.custom.min.js"></script>
<!-- /core JS files -->
<?php
if($this->session->flashdata('error') != '')
{
?>
<script>
    $(document).ready(function() {
        customPnotify('error','<?php echo $this->session->flashdata("error");?>');
    });
</script>
<?php
}
if($this->session->flashdata('success') != '')
{
?>
<script>
    $(document).ready(function() {
        customPnotify('success','<?php echo $this->session->flashdata("success");?>');
    });
</script>
<?php
}
?>
<script type="text/javascript">
    function customPnotify(type,message){
        PNotify.removeAll();
        new PNotify({
            addclass: 'alert alert-styled-left',
            type: type,
            text: message,
            buttons: {
                closer_hover: false
            }
        });
    }
</script>
<script type="text/javascript">
$(document).ready(function() {
	validator = $("#loginModule").validate({
        ignore: ':hidden, .select2-search__field', // ignore hidden fields
        onfocusout: false,
        errorClass:'form-text with-errors',
        highlight: function(element, errorClass) {
        	$(element).removeClass('form-text with-errors');
        	$(element).closest('.form-group').addClass('has-error has-danger');
        },
        unhighlight: function(element, errorClass) {
        	$(element).closest('.form-group').removeClass('has-error has-danger');
        },
        rules: {
        	email: {
        		required: true,
        		email: true
        	},
        	password: {
        		required: true,
        		minlength:8
        	}
        },
        messages: {
        	email: {
        		required: "Email is required",
        		email:"Please enter valid email address"
        	},
        	password: {
        		required: "Password is required",
        		minlength: "Password must be at least 8 characters",
        	},
        },
        submitHandler: function(form) {
        	var formData = new FormData($('.form-validate')[0]);
        	$.ajax({
        		url: $('.form-validate').attr('action'),
        		type: 'POST',
        		data: formData,
        		async: false,
        		cache: false,
        		contentType: false,
        		processData: false,
                beforeSend:function(){
                    l = Ladda.create( document.querySelector('.ladda-button'));
                    l.start();
                    //ladda block or show in progress
                },
        		success: function(result) {
        			var data = jQuery.parseJSON(result);
        			if(data.status=='success'){
        				$('.form-validate')[0].reset();
        				validator.resetForm();
                customPnotify('success',data.message);
                <?php
                if($this->session->userdata('url') != ''){
                    echo "window.location='".$this->session->userdata('url')."'";
                    $this->session->set_userdata('url','');
                } else {
                    echo "window.location=base_url+'dashboard'";
                }
                ;?>

        			}else if(data.status=='error'){
        				customPnotify('error',data.message);
        			}else{
        				customPnotify('error',data.message);
        			}

        		}
        	}).fail(function(){
                    var message='Oops! 500 Internal Server Error occured try again';
                    var error='error';
                    customPnotify(error,message);
                }).always(function(){
                    l.stop();
                    l.remove();
                    //stop ladda button
            });
        }
	});
            formValidator = $(".forgotpassword").validate({
                ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
                errorClass:'form-text with-errors',
                onfocusout: false,
               highlight: function(element, errorClass) {
                $(element).removeClass('form-text with-errors');
                $(element).closest('.form-group').addClass('has-error has-danger');
               },
               unhighlight: function(element, errorClass) {
                $(element).closest('.form-group').removeClass('has-error has-danger');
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
                rules: {
                        email:{
                                required: true,
                                email: true
                        }
                },
                messages: {
                        email: {
                            required: "Email is required",
                            email:"Please enter valid email address"
                        }
                },
                submitHandler: function(form) {
                        var formData = new FormData($('.forgotpassword')[0]);
                        $.ajax({
                                url: $('.forgotpassword').attr('action'),
                                type: 'POST',
                                data: formData,
                                cache: false,
                                contentType: false,
                                processData: false,
                                beforeSend:function(){
                                    l = Ladda.create( document.querySelector('.ladda-button'));
                                    l.start();
                                    //ladda block or show in progress
                                },
                                success: function(result) {
                                        $('.blockMsg').html('<span class="label label-success"><i class="icon-spinner4 spinner"></i>&nbsp; Processing response</span>');
                                      var data = jQuery.parseJSON(result);
                                      if(data.status=='error')
                                      {
                                           $.each(data.errorfields, function()
                                           {
                                               $.each(this, function(name, value)
                                               {
                                                $('input[name="'+name+'"]').siblings('label').remove();
                                                        $('input[name="'+name+'"]').siblings('.form-control-feedback').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
                                               });
                                           });
                                      }
                                      else
                                      {
                                            if(data.status=='success')
                                            {
                                                   $('.forgotpassword')[0].reset();
                                                   PNotify.removeAll();
                                                   new PNotify({
                                                        addclass: 'alert alert-styled-left',
                                                        type: 'success',
                                                       text: data.message,
                                                       buttons: {
                                                           closer_hover: false
                                                       }
                                                   });
                                                   window.location=base_url+'auth';
                                            }
                                            else
                                            {
                                                        if(data.status == 'fail')
                                                        {
                                                                new PNotify({
                                                                        addclass: 'alert alert-warning alert-styled-left',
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
                    var message='Oops! 500 Internal Server Error occured try again';
                    var error='error';
                    customPnotify(error,message);
                }).always(function(){
                    l.stop();
                    l.remove();
                    //stop ladda button
                });
               }
        	});
    formValidator = $(".resetpassword").validate({
        ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
        errorClass:'form-text with-errors',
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
        rules: {
                password: {
                        required: true,
                        minlength:9
                },
                password: {
                        required: true,
                        minlength:9
                },
                conf_password:{
                        required: true,
                        minlength:9,
                        equalTo: "#password"
                }
        },
        messages: {
                password: {
                    required: "Current password is required",
                    minlength: "Current Password must be at least 9 characters",
                },
                password: {
                    required: "Password is required",
                    minlength: "Password must be at least 9 characters",
                },
                conf_password: {
                    required: "Confirm password is required",
                    minlength: "Confirm password must be at least 9 characters",
                },
        },
        submitHandler: function(form) {
                var formData = new FormData($('.resetpassword')[0]);
                $.ajax({
                        url: $('.resetpassword').attr('action')+'<?php echo '/'.$this->uri->segment(3);?>',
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
                                        $('input[name="'+name+'"]').siblings('label').remove();
                                                $('input[name="'+name+'"]').siblings('.form-control-feedback').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
                                       });
                                   });
                              }
                              else
                              {
                                    if(data.status=='success')
                                    {
                                           $('.resetpassword')[0].reset();
                                           PNotify.removeAll();
                                           new PNotify({
                                                addclass: 'alert alert-styled-left',
                                                type: 'success',
                                               text: data.message,
                                               buttons: {
                                                   closer_hover: false
                                               }
                                           });
                                           window.location=base_url+'auth';
                                    }
                                    else
                                    {
                                                if(data.status == 'fail')
                                                {
                                                        new PNotify({
                                                                addclass: 'alert alert-warning alert-styled-left',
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
        	return false;
        }
	});
});
</script>