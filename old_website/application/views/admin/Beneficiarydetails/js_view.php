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

$("#state").change(function () 
{
        var end = this.value;
        var stateId = $('#state').val();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url();?>admin/beneficiarydetails/getDistinct",
            data: {
              stateId: stateId
            },
            success: function(result)
             {
             $('#dist').html(result);
            },
            error: function(result) {
              alert('error');
            }
          });

    });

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
  	        ajax: base_url+"admin/beneficiarydetails/getAjaxdataObjects",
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
        	   { "data": "beneficiary_name" },
        	   { "data": "beneficiary_parent_name" },
        	   { "data": "email" },
        	   { "data": "start_date" },
        	   { "data": "action" },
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
		

	    validator = $("#beneficiaryDetail").validate({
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
	        	beneficiary_name: {
	        	    required: true
				},
        	email: {
        	    required: true
			},
			beneficiary_parent_name: {
        	    required: true
			},

	        },
	        messages: {
	            username: {
	                required: "Beneficiary name is required",
	            },
	            
	             email: {
	                required: "Email is required",
	            },
	            beneficiary_parent_name: {
	                required: "Beneficiary parent name is required",
	            }
	            
	        }
	    });

		$('#submitForm').on('click', function(event) 
		{
            event.preventDefault();
            if($("#beneficiaryDetail").validate().form()) 
            {
            	var formdata = new FormData();
            	var beneficiary_detail_id = $('#beneficiary_detail_id').val();
            	
            	formdata.append( 'beneficiary_name', $('input[name="beneficiary_name"]').val());
            	formdata.append( 'beneficiary_parent_name', $('input[name="beneficiary_parent_name"]').val());
            	formdata.append( 'start_date', $('input[name="start_date"]').val());
            	

            	formdata.append( 'dist', $('#dist').val());
            	formdata.append( 'state', $('#state').val());
            	formdata.append( 'age_group', $('#age_group').val());

            	formdata.append( 'village', $('input[name="village"]').val());
            	formdata.append( 'email', $('input[name="email"]').val());
            	formdata.append( 'programme_name', $('input[name="programme_name"]').val());
            	formdata.append( 'association', $('input[name="association"]').val());

            	if(beneficiary_detail_id > 0)
            	{
            		formdata.append( 'beneficiary_detail_id', $('#beneficiary_detail_id').val());
            	}
            	else
            	{
            		formdata.append( 'beneficiary_detail_id', 0);
            	}
                $.ajax({
                	url: '<?php echo base_url();?>admin/beneficiarydetails/addedit',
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
		                     window.location=base_url+'admin/beneficiarydetails';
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


	function openEditForm(beneficiary_detail_id)
	{
		$('#modal_form_horizontal .modal-title').text('Edit Beneficiary detail');
			//$('.form-validate-jquery')[0].reset();
			$.ajax(
			{
				url: base_url+'admin/beneficiarydetails/getEditFormData',
				type: 'POST',
				data:
				{
					beneficiary_detail_id:beneficiary_detail_id
				},
			})
			.done(function(responce)
			{
				var data=jQuery.parseJSON(responce);
	  			$('[name*="beneficiary_name"]').val(data.beneficiary_name);
	  			$('[name*="beneficiary_detail_id"]').val(data.id);
	  			$('[name*="email"]').val(data.email);
	  			$('[name*="beneficiary_parent_name"]').val(data.beneficiary_parent_name);
	  			$('[name*="start_date"]').val(data.start_date);
	  			$('[name*="age_group"]').val(data.age_group);
	  			$('[name*="state"]').val(data.state);
	  			$('#dist').html(data.dist);
	  			$('[name*="village"]').val(data.village);
	  			$('[name*="programme_name"]').val(data.programme_name);
	  			$('[name*="association"]').val(data.association);
	  			
				$('.form-validate-jquery').attr('action',base_url+'beneficiarydetails/addedit/'+beneficiary_detail_id);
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

	function deleteForm(beneficiary_detail_id)
	{
	var r = confirm("Are you sure you want to delete?");
      if(r == true)
      {
	    $.ajax(
	    {
	      url: base_url+'admin/beneficiarydetails/delete',
	      type: 'POST',
	      data:
	      {
	        beneficiary_detail_id:beneficiary_detail_id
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
	            text: 'Beneficiary detail deleted successfully.',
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
	    }
	    else 
	    {
	    	
	         var status=0;
	    }
	              	

	              	var beneficiary_credentialsId=$(this).data('cause_id');
	              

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