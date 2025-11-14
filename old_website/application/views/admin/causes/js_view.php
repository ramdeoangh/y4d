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
<script type="text/javascript" src="<?php echo base_url();?>assets/js/pnotify.min.js"></script>
<script src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<script type='text/javascript' src='<?php echo base_url();?>assets/admin/js/timepicki.js'></script>
<script src="<?php echo base_url();?>assets/admin/js/timepicker.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/bootstrap-tagsinput.js"></script>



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


    $(document).on('click', '.imgData', function() 
    {
    	//var coverImage = $("input[type='radio'][name='coverImage']:checked").val();
 
    	//alert(document.getElementById("coverImage").value = coverImage);
       
    });
});



var num = 4;
function readImage(event) {
    if (window.File && window.FileList && window.FileReader) {
        var files = event.target.files; //FileList object
        //var img = 0;

        var output = $(".preview-images-zone");
        for (let i = 0; i < files.length; i++) 
        {
            var file = files[i];
            
            /*var formdata = new formData();
            formdata.append('pro_image',file);*/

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
        
    } 
}

</script>


<script type="text/javascript">

	function addNewModule()
	{
		$('.crud-cu-module.show-on-load').modal('show');
	}

	$(document).ready(function()
	 {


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
  	        ajax: base_url+"admin/causes/getAjaxdataObjects",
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
        	     { "data": "cause_name" },
        	     { "data": "cause_raised_total" },
        	     { "data": "cause_raised" },
        	     { "data": "cause_goal" },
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
		

	    validator = $("#causeModule").validate({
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
	        	        	cause_name: {
	        	        	    	required: true
	        			          },
	        	        	cause_raised: {
	        	        	    	required: true,
	        	               number: true,
	        	        		},
	        	        		cause_goal: {
	        	        			required: true,
	        	              number: true,
	        	           
	        	        		},
	        	            cause_description: {
	        	              required: true,
	        	            },  
	        },
	        messages: {
	            cause_name: {
	                required: "Name is required",
	            },
	            cause_raised: {
	                required: "Cause raise  is required",
	                number:"Only Number is required",
	            },
	            cause_goal: {
	                required: "Cause goal is required",
	                number:"Only Number is required",
	                
	               
	            },
	            cause_description: {
	                required: "Description is required",
	                
	            },

	           
	        }

	    });

	 

	 $(document).ready(function() {
	   $('form input').keydown(function(event){
	     if(event.keyCode == 13) {
	       event.preventDefault();
	       return false;
	     }
	   });
	 });

		$('#submitForm').on('click', function(event) 
		{
			if($('#cause_id').val() == '')
			{
				$('input[name^="userFiles"]').rules('add', {
				       required: true
				   })
			}

            event.preventDefault();

            if($("#causeModule").validate().form()) 
            {
            	var formdata = new FormData();
            	var cause_id = $('#cause_id').val();
            	formdata.append( 'cause_name', $('input[name="cause_name"]').val());
            	formdata.append( 'cause_raised', $('input[name="cause_raised"]').val());
            	formdata.append( 'cause_goal', $('input[name="cause_goal"]').val());
            	formdata.append( 'cause_description',$('#cause_description').val());

            	formdata.append( 'category', $("#category").tagsinput('items'));
            	var i = 0;
            	
            	$.each($("input[type='file']")[0].files, function(i, file) {
            	    formdata.append('userFiles[]', file);
            	    formdata.append( 'coverImage[]', $("#coverImage"+i).prop("checked"));
            	    i++;
            	});
            	

            	if(cause_id > 0)
            	{
            		formdata.append( 'cause_id', $('#cause_id').val());
            	}
            	else
            	{
            		formdata.append( 'cause_id', 0);
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/causes/addedit',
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
		                     window.location=base_url+'admin/causes';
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

$(document).on('change', '#coverImage', function()
 {
 	var checkValue = $("input[name='coverImage']:checked").val();
 	//var checkValue =  $("#coverImage").prop("checked");

 		    $.ajax(
 		    {
 		      url: base_url+'admin/causes/coverImageOnEdit',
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



	function openEditForm(cause_id)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Cause');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/causes/getEditFormData',
				type: 'POST',
				data:
				{
					cause_id:cause_id
				},
			})
			.done(function(responce)
			{
				var data=jQuery.parseJSON(responce);
	  			$('[name*="cause_name"]').val(data.cause_name);
	  			$('[name*="cause_raised"]').val(data.cause_raised);
	  			$('[name*="cause_goal"]').val(data.cause_goal);
	  			$('[name*="cause_description"]').val(data.cause_description);
	            $('[name*="cause_id"]').val(data.id);

                 $.each(data.category1, function()
                 {
                     $.each(this, function(name, value)
                     {
                     	$('#category').tagsinput('add', value);

                     });
                 });

	            $(".preview-show-1").css('display', 'none');
	            $('#showImage').append(data.images);
	         
				$('.form-validate-jquery').attr('action',base_url+'causes/addedit/'+cause_id);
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

	function deleteForm(cause_id)
	{
		var r = confirm("Are you sure you want to delete?");
	      if(r == true)
	      {
	    $.ajax(
	    {
	      url: base_url+'admin/causes/delete',
	      type: 'POST',
	      data:
	      {
	        cause_id:cause_id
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
	            text: 'Cause deleted successfully.',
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
	              	var cause_id=$(this).data('cause_id');
	              	if(r == true)
	              	{

	    	          $.ajax({
	    	          	url: base_url+'admin/causes/change_status/'+cause_id+'/'+status,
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



	function deleteImage(imageId)
	{
	    $.ajax(
	    {
	      url: base_url+'admin/causes/deleteImageOnEdit',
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
		          url: base_url+'admin/causes/deleteImageOnEdit/'+image_id,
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

	$("#cause_goal").focusout(function(){

	    if(parseFloat($("#cause_raised").val()) > parseFloat($("#cause_goal").val()))
	    {
	        $(".error").css("display","block").css("color","red");
	       // $("#submitForm").prop('disabled',true);
	    }
	    else {
	        $(".error").css("display","none");
	       // $("#submitForm").prop('disabled',false);        
	    }

	});


	$("#cause_raised").focusout(function(){

	    if(parseFloat($("#cause_raised").val()) > parseFloat($("#cause_goal").val()))
	    {
	        $(".error").css("display","block").css("color","red");
	       // $("#submitForm").prop('disabled',true);
	    }
	    else {
	        $(".error").css("display","none");
	       // $("#submitForm").prop('disabled',false);        
	    }

	});
	
	$('#closes').on('click', function()
	 {
	 	$("#category").tagsinput('removeAll');
	 	$('#causeModule')[0].reset();
	    validator.resetForm();
	    $(".preview-image").remove() 
	  
	});

	$('#add').on('click', function()
	 {
	 	$('#modal_form_horizontal .modal-title').text('Add Cause');
	 	$("#category").tagsinput('removeAll');
	 	$('#causeModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');
	    $('#pro-img-1').attr('src','<?php echo base_url();?>assets/admin/img/defult.png');
	   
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


</script>