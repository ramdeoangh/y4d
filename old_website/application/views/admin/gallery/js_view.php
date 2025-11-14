<script src="<?php echo base_url();?>assets/admin//bower_components/dragula.js/dist/dragula.min.js"></script>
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

<!-- <script type="text/javascript" src="<?php echo base_url();?>assets/js/summernote/summernote.min.js"></script> -->



<script>
$(document).ready(function() 
{
    document.getElementById('pro-image').addEventListener('change', readImage, false);
    
    $( ".preview-images-zone" ).sortable();
    
    $(document).on('click', '.image-cancel', function() 
    {
        let no = $(this).data('no');
        $(".preview-image.preview-show-"+no).remove();
    });
});



var num = 4;
function readImage(event) {
    if (window.File && window.FileList && window.FileReader) 
    {
        var files = event.target.files;
       //FileList object
        var output = $(".preview-images-zone");
        for (let i = 0; i < files.length; i++) 
        {
            var file = files[i];
          
            if (!file.type.match('image')) continue;
            
            var picReader = new FileReader();
            
            picReader.addEventListener('load', function (event) 
            {
                var picFile = event.target;
                var html =  '<div style="padding:10px;" class="preview-image preview-show-' + num + '">' +
                                            '<div class="image-cancel" data-no="' + num + '">x</div>' +
                                            '<div class="image-zone"><img id="pro-img-' + num + '" src="' + picFile.result + '"></div>'+
                                            '<div style="position:relative"><label></label> <textarea rows="2" style="width:280px;position:absolute;left:200px;bottom:69px;padding:5px;border: 2px solid #1F8EE7" class="form-check-input" id="description' + i + '" placeholder="Enter Description"' + i + '" name="description[]"></textarea></div>'+
                                            '<div style="position:relative;left:184px;bottom:66px"><label>Featured</label> <input style="position:relative;left:48px;top:2px" type="checkbox" class="form-check-input" id="featureImage' + i + '" name="featureImage'+i+'"></div>'+
                                            '<div style="position:relative;left:184px;top:-69px"><label style="position: absolute; top:-5px">Cover</label><input style="position: absolute; left: 90px;top:-1px" type="radio" class="imgData" id="coverImage' + i + '" name="coverImage"></div>'+
                                            '</div>';
                output.append(html);
                num = num + 1;
            });

            picReader.readAsDataURL(file);

           
        }
        //$("#pro-image").val('');
    } 
}




</script>

<script type="text/javascript">

	function addNewModule()
	{
		$('#modal_add_form_horizontal').modal('show');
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
  	        ajax: base_url+"admin/gallery/getAjaxdataObjects",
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
        	    { "data": "category" },
        	    { "data": "feature" },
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


	    

	    validator = $("#galleryModule").validate({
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

				//category: { requiredSelect : true }

				        	category: {
				        	    required: true
							},
	        },
	        messages: {
	           
	        category: {
	             required: "Category is required",
	         },
	           
	        }
	    });

	  
	    

		$('#submitForm').on('click', function(event) 
		{

			if($('#album_id').val() == '')
			{
				$('input[name^="userFiles"]').rules('add', {
				       required: true
				   })
			}
				


            event.preventDefault();
            if($("#galleryModule").validate().form()) 
            {
            	
            	var formdata = new FormData();
            	var album_id = $('#album_id').val();
            	formdata.append( 'category', $('#category').val());
            	formdata.append( 'featured', $("#featured").prop("checked"));
            	var i = 0;
            	

            	if(album_id > 0)
            	{

            		formdata.append( 'album_id', $('#album_id').val());
            		
            			$('textarea[name^="description"]').each(function(i, descr)
            			 {
            			 	if($(this).data('id') !== null && $(this).data('id') > 0){
            			    	formdata.append('description[0]['+$(this).data('id')+']', $(this).val());
            				}else{
            					formdata.append('description[1][]', $(this).val());
            				}
            			});

                          


            			$.each($("input[type='file']")[0].files, function(i, file) 
            			{
            			    formdata.append('userFiles[]', file);
            			    formdata.append( 'coverImage[]', $("#coverImage"+i).prop("checked"));
            			    formdata.append( 'featureImage[]', $("#featureImage"+i).prop("checked"));
            			    i++;
            			});
            			
            	}
            	else
            	{
            		formdata.append( 'album_id', 0);

            		$.each($("input[type='file']")[0].files, function(i, file) 
            		{
            		    formdata.append('userFiles[]', file);
            		    formdata.append( 'coverImage[]', $("#coverImage"+i).prop("checked"));
            		    formdata.append( 'featureImage[]', $("#featureImage"+i).prop("checked"));
            		    formdata.append( 'description[]', $("#description"+i).val());
            		    i++;
            		});
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/gallery/addedit',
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
                      // $('.form-validate')[0].reset();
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
		                     window.location=base_url+'admin/gallery';
					}
					
					else if(data.status=='fail')
					{
                      // $('.form-validate')[0].reset();
                       validator.resetForm();
                       PNotify.removeAll();

                       new PNotify({
                       	addclass: 'alert alert-styled-left',
                       	type: 'info',
                           text: data.message,
                           buttons: {
                               closer_hover: false
                           }
                       });



                       window.location=base_url+'admin/gallery';
		                    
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


function getFormInfo()
{

	            event.preventDefault();
	            if($("#galleryImageDescription").validate().form()) 
	            {
	            	var formdata = new FormData();
	            	var album_id = $('#album_id').val();
	            	formdata.append( 'category', $('#category').val());
	            	var i = 0;
	            	
	            	$.each($("input[type='file']")[0].files, function(i, file) {
	            	    formdata.append('userFiles[]', file);
	            	    formdata.append( 'coverImage[]', $("#coverImage"+i).prop("checked"));
	            	    formdata.append( 'featureImage[]', $("#featureImage"+i).prop("checked"));
	            	    i++;
	            	});

	            	if(album_id > 0)
	            	{
	            		formdata.append( 'album_id', $('#album_id').val());
	            	}
	            	else
	            	{
	            		formdata.append( 'album_id', 0);
	            	}
	                $.ajax({
	                	url: '<?php echo base_url();?>admin/gallery/addedit',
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
	                      // $('.form-validate')[0].reset();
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
			                     window.location=base_url+'admin/gallery';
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
	        
}

	function openEditForm(album_id)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Gallery');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/gallery/getEditFormData',
				type: 'POST',
				data:
				{
					album_id:album_id
				},
			})
			.done(function(responce)
			{
				
				var data=jQuery.parseJSON(responce);
	  			$('[name*="category"]').val(data.category);
	            $('[name*="album_id"]').val(data.id);
	            //$('[name*="featured"]').val(data.featured);

	            if(data.featured == 1)
	            {
	            	//$("#featured").prop("checked");
	            	$('#featured').prop('checked', true);
	            	//$('#featured').val('on');
	            }
	           

	            $(".preview-show-1").css('display', 'none');
	            $('#showImage').append(data.images);
	         
				$('.form-validate-jquery').attr('action',base_url+'gallery/addedit/'+album_id);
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

	function openAlbumEditForm(album_id)
	{
		$('#modal_form_horizontal_gallery').modal('show');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/gallery/opentoaddDescription',
				type: 'POST',
				data:
				{
					album_id:album_id
				},
			})
			.done(function(responce)
			{
				$('#modal_form_horizontal_gallery .modal-body').html('');
				 $('#modal_form_horizontal_gallery .modal-body').append(responce);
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


	function deleteForm(albumId)
	{
			var r = confirm("Are you sure you want to delete?");
		      if(r == true)
		      {
	    $.ajax(
	    {
	      url: base_url+'admin/gallery/delete',
	      type: 'POST',
	      data:
	      {
	        albumId:albumId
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
	            text: 'Gallery deleted successfully.',
	            buttons: {
	                closer_hover: false
	            }
	        });
	        window.location=base_url+'admin/gallery';
	        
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
	              	var album_id=$(this).data('album_id');

	              	if(r == true)
	              	{
	    	          $.ajax({
	    	          	url: base_url+'admin/gallery/change_status/'+album_id+'/'+status,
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
	 	
	 	$('#galleryModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val('');  
	    $(".preview-image").remove() 
	  
	});

	$('#add').on('click', function()
	 {

	 	$('#modal_form_horizontal .modal-title').text('Add Gallery');
	 	
	 	$('#galleryModule')[0].reset();
	    validator.resetForm();
	    $('#showImage').val(''); 
	    $(".preview-image").remove() 
	   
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

	function featureGallery(albumId,featuredId)
	{

		$.ajax(
		{
		  url: base_url+'admin/gallery/featureAlbum',
		  type: 'POST',
		  data:
		  {
		    albumId:albumId,
		    featuredId:featuredId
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
			          		location.reload();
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

						  location.reload();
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



	function deleteImage(albumId)
	{
	    $.ajax(
	    {
	      url: base_url+'admin/gallery/deleteImageOnEdit',
	      type: 'POST',
	      data:
	      {
	        albumId:albumId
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
	            text: 'Gallery deleted successfully.',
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



	function featureImage(imageId,featured)
	{
	
	    $.ajax(
	    {
	      url: base_url+'admin/gallery/featureImageOnEdit',
	      type: 'POST',
	      data:
	      {
	        imageId:imageId,
	        featured:featured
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
	}
	
	$(document).on('change', '#coverImage', function()
	 {
	 	var checkValue = $("input[name='coverImage']:checked").val();
	 	//var checkValue =  $("#coverImage").prop("checked");

	 		    $.ajax(
	 		    {
	 		      url: base_url+'admin/gallery/coverImageOnEdit',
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