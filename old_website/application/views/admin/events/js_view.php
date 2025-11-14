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
<script type='text/javascript' src='<?php echo base_url();?>assets/admin/js/timepicki.js'></script>
<script src="<?php echo base_url();?>assets/admin/js/timepicker.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<!-- <script type="text/javascript" src="<?php echo base_url();?>assets/js/summernote/summernote.min.js"></script> -->



<script>
$(document).ready(function() 
{
    document.getElementById('pro-image').addEventListener('change', readImage, false);
    
    $( ".preview-images-zone" ).sortable();
    
    $(document).on('click', '.image-cancel', function() {
        let no = $(this).data('no');
        $(".preview-image.preview-show-"+no).remove();
    });
});

var num = 4;
function readImage(event) {
    if (window.File && window.FileList && window.FileReader) {
        var files = event.target.files; //FileList object
        var output = $(".preview-images-zone");
        for (let i = 0; i < files.length; i++) 
        {
            var file = files[i];

            if (!file.type.match('image')) continue;
            
            var picReader = new FileReader();
            
            picReader.addEventListener('load', function (event) 
            {
                var picFile = event.target;
               var html =  '<div style="padding:5px" class="preview-image preview-show-' + num + '">' +
                           '<div class="image-cancel" data-no="' + num + '">x</div>' +
                           '<div class="image-zone"><img id="pro-img-' + num + '" src="' + picFile.result + '"></div>' +
                           '<div style="position:relative"><label style="position:relative;left:20px">Cover</label><input style="position:relative;left:35px;top:2px" type="radio" class="imgData" id="coverImage' + i + '" name="coverImage"></div>' +
                           '</div>';

                output.append(html);
                num = num + 1;
            });

            picReader.readAsDataURL(file);
        }
        //$("#pro-image").val('');
    } else {
        console.log('Browser not support');
    }
}


  $(document).ready(function() 
    {
      $('#demo').timepicker();

    });

</script>


<script>
  $(document).ready(function() 
    {
      $('#demo1').timepicker();

    });

</script>

<script type="text/javascript">

	function addNewModule()
	{
		$('.crud-cu-module.show-on-load').modal('show');
	}

	$(document).ready(function()
	 {
	 	$('#datetimepicker1').datetimepicker();

	 	/*$('textarea[name="event_description"]').summernote({
	 	      height: 150,
	 	      toolbar: [
	 	             //[groupname, [button list]]

	 	             ['style', ['bold', 'italic', 'underline', 'clear']],
	 	             ['color', ['color']],
	 	             ['para', ['ul', 'ol', 'paragraph']],
	 	             ['view', ['codeview']],
	 	         ]
	 	  });*/
		
		  dt = $('#crud_table').DataTable({
		  	/*stateSave: true,*/
		  	iDisplayLength: 10,
		  	/*paging:   false,
  	        ordering: false,
  	        info:     false,*/
  	        lengthMenu: [ 2, 10, 15, 25, 50, 75, 100, 500, 1000, 5000 ],
  	        processing: true,
  	        serverSide: true,
  	        ajax: base_url+"admin/events/getAjaxdataObjects",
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
        	    { "data": "event_name" },
        	    { "data": "event_city" },
        	    { "data": "date" },
        	    { "data": "time" },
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
		

	    validator = $("#eventModule").validate({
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
	        	event_name: {
	        	    required: true
				},
        	event_city: {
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
              },
	        },
	        messages: {
	            event_name: {
	                required: "Name is required",
	            },
	            event_city: {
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
	            },
	           
	        }
	    });

		$('#submitForm').on('click', function(event) 
		{
			if($('#event_id').val() == '')
			{
				$('input[name^="userFiles"]').rules('add', {
				       required: true
				   })
			}

            event.preventDefault();
            if($("#eventModule").validate().form()) 
            {
            	var formdata = new FormData();
            	var event_id = $('#event_id').val();
            	formdata.append( 'event_name', $('input[name="event_name"]').val());
            	formdata.append( 'event_city', $('input[name="event_city"]').val());
            	formdata.append( 'start_date', $('input[name="start_date"]').val());
            	formdata.append( 'end_date', $('input[name="end_date"]').val());
            	formdata.append( 'start_time', $('input[name="start_time"]').val());
            	formdata.append( 'end_time', $('input[name="end_time"]').val());
            	formdata.append( 'event_description',$('#event_description').val());
            	//formdata.append( 'event_description', $("textarea").val());

            	var i = 0;
            	            	
            	$.each($("input[type='file']")[0].files, function(i, file) {
            	    formdata.append('userFiles[]', file);
            	    formdata.append( 'coverImage[]', $("#coverImage"+i).prop("checked"));
            	    i++;
            	});


            	if(event_id > 0)
            	{
            		formdata.append( 'event_id', $('#event_id').val());
            	}
            	else
            	{
            		formdata.append( 'event_id', 0);
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/events/addedit',
                	type: 'POST',
                	data: formdata,
                	processData: false,
                	contentType: false,
                })
                .done(function(response) {
					var data=jQuery.parseJSON(response);
					if(data.status=='error'){
					     $.each(data.errorfields, function(){
					         $.each(this, function(name, value)
					         {
					         	if(name == 'coverImage')
					         	{
					         		$('#error').html('<b>Cover image is required.</b>');
					         	}
					         	else
					         	{
						            $('[name*="'+name+'"]').siblings('label.with-errors').remove();
						            $('[name*="'+name+'"]').closest('.form-group').removeClass('has-error has-danger');
									$('[name*="'+name+'"]').closest('.form-group').addClass('has-error has-danger');
						            $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
						        }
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
		                     window.location=base_url+'admin/events';
					}
                })
                .fail(function() {
                	console.log("error");
                })
                .always(function() {
                	console.log("complete");
                });

            } 
        });
	});


	function openEditForm(event_id)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Event');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/events/getEditFormData',
				type: 'POST',
				data:
				{
					event_id:event_id
				},
			})
			.done(function(responce)
			{
				
				var data=jQuery.parseJSON(responce);
	  			$('[name*="event_name"]').val(data.event_name);
	  			$('[name*="event_city"]').val(data.event_city);
	  			$('[name*="start_date"]').val(data.start_date);
	  			$('[name*="end_date"]').val(data.end_date);
	  			$('[name*="start_time"]').val(data.start_time);
	  			$('[name*="end_time"]').val(data.end_time);
	  			$('[name*="event_description"]').val(data.event_description);
	            $('[name*="event_id"]').val(data.id);
	            $(".preview-show-1").css('display', 'none');
	            $('#showImage').append(data.images);
	         
				$('.form-validate-jquery').attr('action',base_url+'admin/events/addedit/'+event_id);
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

	$(document).on('change', '#coverImage', function()
	 {
	 	var checkValue = $("input[name='coverImage']:checked").val();
	 	//var checkValue =  $("#coverImage").prop("checked");

	 		    $.ajax(
	 		    {
	 		      url: base_url+'admin/events/coverImageOnEdit',
	 		      type: 'POST',
	 		      data:
	 		      {
	 		        checkValue:checkValue,
	 		      },
	 		    })
	 		    .done(function(responce)
	 		    {
	 	            	var data = jQuery.parseJSON(responce);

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
	 		

	 });

	function deleteForm(event_id)
	{
	var r = confirm("Are you sure you want to delete?");
      if(r == true)
      {
	    $.ajax(
	    {
	      url: base_url+'admin/events/delete',
	      type: 'POST',
	      data:
	      {
	        event_id:event_id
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
	            text: 'Event deleted successfully.',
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
	             location.reload();           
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
	              	var event_id=$(this).data('event_id');
	              	if(r == true)
	              	{

	    	          $.ajax({
	    	          	url: base_url+'admin/events/change_status/'+event_id+'/'+status,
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


	$('#closes').on('click', function()
	 {
	 	
	 	$('#eventModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');
	   $(".preview-image").remove() 
	  
	});

	$('#add').on('click', function()
	 {
	 	$('#modal_form_horizontal .modal-title').text('Add Events');
	 	
	 	$('#eventModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');
	    $('#pro-img-1').attr('src','<?php echo base_url();?>assets/admin/img/defult.png');
	   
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



	function deleteImage(imageId)
	{
	    $.ajax(
	    {
	      url: base_url+'admin/events/deleteImageOnEdit',
	      type: 'POST',
	      data:
	      {
	        imageId:imageId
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

	function deleteImage1($imageId)
	{
		$image_id = $imageId;


		      $.ajax({
		          url: base_url+'admin/events/deleteImageOnEdit/'+image_id,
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




</script>