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

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>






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
  	        ajax: base_url+"admin/partner/getAjaxdataObjects",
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
        	    { "data": "image" },
        	    { "data": "fullname" },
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
		

	    validator = $("#partnerModule").validate({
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
	        	fullname: {
	        	    required: true
				},
        	/*event_city: {
        	    required: true
			},
			event_date: {
				required: true,
			},
    	    start_time: {
    	      required: true,
    	    },
			end_time: {
				required: true,
			    	
			},
              event_description: {
                required: true
              },*/
	        },
	        messages: {
	            fullname: {
	                required: "Name is required",
	            },
	          /*  event_city: {
	                required: "City is required",
	            },
	            event_date: {
	                required: "Date is required",
	               
	            },
	            start_time: {
	                required: "Start time is required",
	                
	            },
	            end_time: {
	                required: "End time is required",
	             
	            },
	            event_description: {
	                required: "Description  is required"
	            },*/
	           
	        }
	    });

		$('#submitForm').on('click', function(event) 
		{
            event.preventDefault();
            if($("#partnerModule").validate().form()) 
            {
            	var formdata = new FormData();
            	var partnerId = $('#partnerId').val();
            	formdata.append( 'fullname', $('input[name="fullname"]').val());
            	formdata.append( 'link', $('input[name="link"]').val());
            	
            	formdata.append( 'partner', $("textarea").val());
             

		          $.each($("input[type='file']")[0].files, function(i, file) {
		              formdata.append('image', file);
		              //console.log(file);
		          });


            	if(partnerId > 0)
            	{
            		formdata.append( 'partnerId', $('#partnerId').val());
            	}
            	else
            	{
            		formdata.append( 'partnerId', 0);
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/partner/addedit',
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
		                     window.location=base_url+'admin/partner';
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


	function openEditForm(partner_id)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Partner');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/partner/getEditFormData',
				type: 'POST',
				data:
				{
					partner_id:partner_id
				},
			})
			.done(function(responce)
			{
				
				var data=jQuery.parseJSON(responce);
	  			$('[name*="fullname"]').val(data.fullname);
	  			$('[name*="link"]').val(data.link);
	            $('[name*="partnerId"]').val(data.id);

	         if(data.image == '')
	          {
	           //alert("hii");
	            $("#blah").attr('src', '<?php echo base_url();?>assets/admin/img/defult.png');
	          }
	          else
	          {
	           //alert("bye");
	            $("#blah").attr('src', '<?php echo base_url();?>uploads/partner/mediumsize/'+data.image);
	          }
	          
				$('.form-validate-jquery').attr('action',base_url+'admin/partner/addedit/'+partner_id);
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

	function deleteImage(partner_id)
	{
	    $.ajax(
	    {
	      url: base_url+'admin/partner/deleteImageOnEdit',
	      type: 'POST',
	      data:
	      {
	        partner_id:partner_id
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
	            text: 'Image deleted successfully.',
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

	$('#closes').on('click', function()
	 {
	 	
	 	$('#partnerModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');
	    $('#blah').attr('src','<?php echo base_url();?>assets/admin/img/defult.png');
	  
	});

	$('#add').on('click', function()
	 {
	 	
	 	$('#partnerModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');
	    $('#blah').attr('src','<?php echo base_url();?>assets/admin/img/defult.png');
	   
	});

	function deleteForm(partner_id)
	{
			var r = confirm("Are you sure you want to delete?");
		      if(r == true)
		      {
	    $.ajax(
	    {
	      url: base_url+'admin/partner/delete',
	      type: 'POST',
	      data:
	      {
	        partner_id:partner_id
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
	            text: 'Partner deleted successfully.',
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
	              	var partner_id=$(this).data('partner_id');
	              	if(r == true)
	              	{
	    	          $.ajax({
	    	          	url: base_url+'admin/partner/change_status/'+partner_id+'/'+status,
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
	    	               location.reload();           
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

	function readURL(input)
	  {
	      if (input.files && input.files[0])
	      {
	      var reader = new FileReader();
	      reader.onload = function (e)
	      {
	       $('#blah').attr('src', e.target.result);

	      }
	      reader.readAsDataURL(input.files[0]);
	      }
	  }
	  $("#pro-image").change(function()
	  {
	      readURL(this);

	  });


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

	function readURL(input)
	  {
	      if (input.files && input.files[0])
	      {
	      var reader = new FileReader();
	      reader.onload = function (e)
	      {
	       $('#blah').attr('src', e.target.result);

	      }
	      reader.readAsDataURL(input.files[0]);
	      }
	  }
	  $("#imgInp").change(function()
	  {
	      readURL(this);

	  });



</script>