<script src="<?php echo base_url();?>assets/admin/bower_components/dragula.js/dist/dragula.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/js/bootstrap-switch.js"></script>

<!-- Button plugin-->
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<!-- End of button plugin-->
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/js/pnotify.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/jquery.validate.min.js"></script>

<script type="text/javascript">

	function addNewModule()
	{
		$('.crud-cu-module.show-on-load').modal('show');
	}

	$(document).ready(function()
	 {
		
		  dt = $('#crud_table').DataTable({
		  	/*stateSave: true,*/
		  	iDisplayLength: 10,
		  	/*paging:   false,
  	        ordering: false,
  	        info:     false,*/
  	        lengthMenu: [ 2, 10, 15, 25, 50, 75, 100, 500, 1000, 5000 ],
  	        processing: true,
  	        serverSide: true,
  	        ajax: base_url+"admin/beneficiary_credentials/getAjaxdataObjects",
  	        /*rowGroup: {
                    dataSrc: 2
                },*/
  	        /*
  	        serverSide: true,
  	        ajax: base_url+"serverurl",*/
  	        "aoColumnDefs": [
  	                  { 'bSortable': false, 'aTargets': [ 1 ] }
  	               ],
  	        dom: "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4'B><'col-sm-12 col-md-4'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            buttons: {
                buttons: [
	                { "extend": 'copy', "text":'Copy',"className": 'btn btn-sm btn-success' },
	                { "extend": 'csv', "text":'CSV',"className": 'btn btn-sm btn-danger' },
	                { "extend": 'excel', "text":'Excel',"className": 'btn btn-sm btn-primary' },
	                { "extend": 'pdf', "text":'PDF',"className": 'btn btn-sm btn-warning' },
	                { "extend": 'print', "text":'Print',"className": 'btn btn-sm btn-info' },
	                { "extend": 'colvis', "text":'Visibility',"className": 'btn btn-sm btn-default' },
            	]
        	},
        	columns: [
        	    {
        	        "class":   "details-control",
        	        "orderable":      false,
        	        "data":           null,
        	        "defaultContent": ""
        	    },
        	    { "data": "chk" },
        	    { "data": "id" },
        	    { "data": "username" },
        	    { "data": "email" },
        	    { "data": "status" },
        	    { "data": "action" }
        	],
  	        order: [],

  	      
  	        responsive: {
  	                    details: {
  	                        renderer: function ( api, rowIdx, columns ) {}
  	                    }
  	                },
                preDrawCallback:function(settings) {

                },
                drawCallback:function(settings) {
					$('button.dt-button').removeClass('dt-button');
                }
		  });
		

	    validator = $("#beneficiaryModule").validate({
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
	        	username: {
	        	    required: true
				},
        	email: {
        	    required: true
			},
			password: {
        	    required: true
			},

	        },
	        messages: {
	            username: {
	                required: "Username is required",
	            },
	            
	             email: {
	                required: "Email is required",
	            },
	            password: {
	                required: "Password is required",
	            }
	            
	        }
	    });

		$('#submitForm').on('click', function(event) 
		{
            event.preventDefault();
            if($("#beneficiaryModule").validate().form()) 
            {
            	var formdata = new FormData();
            	var hiddenid = $('#hiddenid').val();
            	
            	formdata.append( 'email', $('input[name="email"]').val());
            	formdata.append( 'username', $('input[name="username"]').val());
            	formdata.append( 'password', $('input[name="password"]').val());
            	if(hiddenid > 0)
            	{
            		formdata.append( 'hiddenid', $('#hiddenid').val());
            	}
            	else
            	{
            		formdata.append( 'hiddenid', 0);
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/beneficiary_credentials/addedit',
                	type: 'POST',
                	data: formdata,
                	processData: false,
                	contentType: false,
                })
                .done(function(response) {
					var data=jQuery.parseJSON(response);
					if(data.status=='error'){
					     $.each(data.errorfields, function(){
					         $.each(this, function(name, value){
					            $('[name*="'+name+'"]').siblings('label.with-errors').remove();
					            $('[name*="'+name+'"]').closest('.form-group').removeClass('has-error has-danger');
								$('[name*="'+name+'"]').closest('.form-group').addClass('has-error has-danger');
					            $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
					         });
					     });
					     return false;
					}
					else if(data.status=='success')
					{
                      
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
		                     window.location=base_url+'admin/beneficiary_credentials';
					}
                })
                .fail(function() {
                	console.log("error");
                })
                .always(function() {
                	console.log("complete");
                });

            } else {
            	
                console.log("does not validate");
            }
        });
	});


	function openEditForm(beneficiary_credentialsId)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Beneficiary user');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/beneficiary_credentials/getEditFormData',
				type: 'POST',
				data:
				{
					beneficiary_credentialsId:beneficiary_credentialsId
				},
			})
			.done(function(responce)
			{
				var data=jQuery.parseJSON(responce);
	  			$('[name*="username"]').val(data.username);
	  			$('[name*="hiddenid"]').val(data.beneficiary_credentials_id);
	  			$('[name*="email"]').val(data.email);
	  			
	  			if(data.password)
	  			{
	  			 $('#password').hide();
	  			  $('[name*="password"]').val(data.password);
	  			}
				$('.form-validate-jquery').attr('action',base_url+'beneficiary_credentials/addedit/'+beneficiary_credentialsId);
				$('.crud-cu-module.show-on-load').modal('show');
			})
			.fail(function()
			{
				new PNotify({
					addclass: 'alert alert-styled-left',
					type: 'info',
					text: 'Something went wrong, please try again',
					buttons: {
					    closer_hover: false
					}
				});
			})
	}

	function deleteForm(beneficiary_credentials_id)
	{
	var r = confirm("Are you sure you want to delete?");
      if(r == true)
      {
	    $.ajax(
	    {
	      url: base_url+'admin/beneficiary_credentials/delete',
	      type: 'POST',
	      data:
	      {
	        beneficiary_credentials_id:beneficiary_credentials_id
	      },
	    })
	    .done(function(responce)
	    {
	      if(responce==1)
	      {
	         dt.ajax.reload();
	        new PNotify({
	          addclass: 'alert alert-styled-left',
	          type: 'success',
	            text: 'Beneficiary Credentials deleted successfully.',
	            buttons: {
	                closer_hover: false
	            }
	        });
	        
	      }
	      else
	      {
	        new PNotify({
	          addclass: 'alert alert-styled-left',
	          type: 'info',
	          text: 'Something went wrong to delete causes, please try again',
	          buttons: {
	              closer_hover: false
	          }
	        });

	      }

	       

	    })
	    .fail(function()
	    {
	      new PNotify({
	        addclass: 'alert alert-styled-left',
	        type: 'info',
	        text: 'Something went wrong, please try again',
	        buttons: {
	            closer_hover: false
	        }
	      });
	    })

	    	}

	        else
	        {
	             return false;           
	        }
	}


	$(document).on('change', '#checkbox', function()
	 {
	  if($(this).is(':checked')) 
	  {
	    
	      var status=1;
	      var r = confirm("Are you sure you want to active status");
	  }
	  else 
	  {
	    var r = confirm("Are you sure you want to deactive status");
	    
	       var status=0;
	  }
	              	

	              	var beneficiary_credentialsId=$(this).data('cause_id');
	              
	              	if(r == true)
	              	{
	    	          $.ajax({
	    	          	url: base_url+'admin/beneficiary_credentials/change_status/'+beneficiary_credentialsId+'/'+status,
	    	          	type: 'POST'
	    	          })
	    	          .done(function(result)
	    	           {
	    	          	var data = jQuery.parseJSON(result);

	    	          	if(data.status=='success')
	    	          	{
	    	          		dt.ajax.reload();
	    	          		new PNotify({
	    	          			addclass: 'alert alert-styled-left',
	    	          			type: 'success',
	    	          		    text: data.message,
	    	          		    buttons: {
	    	          		        closer_hover: false
	    	          		    }
	    	          		});
	    	          	}
	    	          	else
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

	    	          })
	    	          }
	    	          else
	    	          {
	    	          	return false;       
	    	          }
	});

	$(".case").click(function()
	{
		
	   
	 var checked_status = this.checked;
	 $("#myform .checkbox input[type=checkbox]").each(function()
	 {
	   this.checked = checked_status;
	   if(checked_status)
	   {
	        $(this).parent('span').addClass('checked');
	   }
	   else
	   {
	        $(this).parent('span').removeClass('checked');
	   }
	 });
	})

	function validateForm()
	{
		total=$('input.check-box:checked').length;
	        if(total==0)
	        {
	            alert("Please select checkbox.");
	            return false;
	        }
	        var listBoxSelection=document.getElementById("listaction").value;
	        if(listBoxSelection==0)
	        {
	            alert("Please select Action");
	            return false;
	        }

	        if(listBoxSelection==1)
	        {
	           var r = confirm("Are you sure you want to active status");
	   		     
	        }

	        if(listBoxSelection==2)
	        {
	           var r = confirm("Are you sure you want to deactive status");
	      		      
	        }


	        if(listBoxSelection==3)
	        {
	           var r = confirm("Are you sure you want to delete?");
	        }

	        if(r == true)
	        {

	      var formData = new FormData($('#myform')[0]);

	      $.ajax({
	          url: $('#myform').attr('action'),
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
	                     $('#myform')[0].reset();
	                     PNotify.removeAll();
	                     dt.ajax.reload();
	                     new PNotify({
	                     	addclass: 'alert alert-styled-left',
	                     	type: 'success',
	                         text: data.message,
	                         buttons: {
	                             closer_hover: false
	                         }
	                     });
	                     return false;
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
				return false;
	               }

	              
	          }
	      });
	  }
	  else
	  {
	  	return false;           
	      
	  }
	  return false;
	}

	$('#add').on('click', function()
	 {
	  
		$('.form-validate-jquery').reset();
		validator.resetForm();
	    
	});




	$('#closes').on('click', function() 
	{
	     $('.form-validate-jquery').reset();
	     validator.resetForm();
	   });


</script>