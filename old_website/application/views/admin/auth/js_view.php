<!-- End of button plugin-->
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/js/pnotify.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/jquery.validate.min.js"></script>

<script type="text/javascript">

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
	        				success: function(result) {
	        			              var data = jQuery.parseJSON(result);
	        			              if(data.status=='success')
        			                  {
        			                           $('.form-validate')[0].reset();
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
                   			                     window.location=base_url+'admin/users';
        			                 }
 	        			             else if(data.status=='error')
         			                  {
	         			                  new PNotify({
                  									addclass: 'alert alert-warning alert-styled-left',
                  									type: 'error',
                  									text: data.message,
                  									buttons: {
                  									    closer_hover: false
                  									}
                  								});
                    			                     window.location=base_url+'admin/auth';
         			                 }
        			              else 
        							{
        								new PNotify({
        									addclass: 'alert alert-warning alert-styled-left',
        									type: 'fail',
        									text: data.message,
        									buttons: {
        									    closer_hover: false
        									}
        								});
        								
        		                     window.location=base_url+'admin/auth';
        							}    
	        			              
	        		              }
	        		       });
	        		       return false;
	        	       }

	    });

</script>