<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/js/bootstrap-switch.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<!-- End of button plugin-->
<script src="<?php echo base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/uniform.min.js"></script>
<!-- load the JS files in the right order -->
<script src="<?php echo base_url(); ?>assets/js/fileinput.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme.min.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.backup-module').on('hidden.bs.modal', function (){
			$('#addEditForm')[0].reset();
			$('.has-error.has-danger').removeClass();
			$( "#addEditForm").validate().resetForm();

		});
		$('.backup-module select[multiple]').select2({
	        minimumResultsForSearch: 1,
	        width: '100%',
	        closeOnSelect:true,
	        allowClear:true
	    });

		$('.backup-module select:not([multiple])').select2({
	        minimumResultsForSearch: 1,
	        width: '100%',
	        dropdownParent: $('.backup-module select:not([multiple])').parent()
	    });

		var buttonCommon = {
			exportOptions: {
				columns: "thead th:not(.noExport)",
				format: {
	                body: function ( data, row, column, node ) {
	                    // Strip $ from salary column to make it numeric
	                    return column === 5 ? data.replace( /[$,]/g, '' ) : data;
	                }
	            },
				customize: function ( doc ){
					doc.content.splice( 1, 0, {
						margin: [ 0, 0, 0, 12 ],
						alignment: 'center',
						image: base_url+'assets/img/favicon.png'
					} );
				}
			}
		};
		if ($('#crud_table').length){
			dt=$('#crud_table').DataTable({
				iDisplayLength: 10,
				lengthMenu: [ 10, 15, 25, 50, 75, 100, 500, 1000, 5000 ],
				processing: true,
				serverSide: true,
				ajax: {
					url: base_url+'backup/getAjaxdataObjects',
					type: "POST"
				},
				order: [[2,'desc']],
				columns: [
				{
					class:"details-control text-center noExport" , orderable: false, data: null, title: "", width: "5%",
				},
				{
					data: "chk", orderable: false, class: "text-center noExport", width: "5%",
					title: '<div class="pretty p-icon p-curve checkbox"><input type="checkbox" class="case check-box" id="check"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div>',
					render : function(data, type, row){
						return '<div class="pretty p-icon p-curve checkbox"><input type="checkbox" name="checkall['+data+']" class="case check-box"  id="check-'+data+'" data-index="'+data+'"><div class="state p-success"><i class="icon fa fa-check"></i><label for="check-'+data+'"></label></div></div>';
					}
				},
				{
					data: "codename", title: "Code File Name", width: "30%", class: "text-left"
					, render : function(data, type, row){
						return '<a download data-toggle="tooltip" title="Download Code" href="<?php echo base_url(); ?>uploads/codebackup/'+data+'">'+data+'</a>';
						}
				},

				{
					data: "databasename", title: "Database File Name", width: "30%", class: "text-left" , render : function(data, type, row){
								return '<a download data-toggle="tooltip" title="Download Database" href="<?php echo base_url(); ?>uploads/backup/'+data+'">'+data+'</a>';
					}
				},

				{
					data: "created", title: "Created", width: "20%", class: "text-left",
		        	//render: $.fn.dataTable.render.moment('X','MMM Do YYYY h:mm a')
		        	render: function( d, type, row ){
                		return formatDate(d, type, row);
                	}
		        },
		        {
		        	data: "action", title: "Action", class: "text-center noExport row-actions", orderable: false, width: "10%",
		        	render: function(data, type, row){
		        		var editDeletehtml='';
		        			editDeletehtml+='<a download data-toggle="tooltip" title="Download Code" href="<?php echo base_url(); ?>uploads/codebackup/'+row.codename+'"><i class="fa fa-download"></i></a>';
		        			editDeletehtml+='<a download data-toggle="tooltip" title="Download Database" href="<?php echo base_url(); ?>uploads/backup/'+row.databasename+'"><i class="fa fa-database"></i></a>';
		        			<?php if (is_having_permission('delete', $moduleId)) {?>
		        			editDeletehtml+='<a data-toggle="tooltip" title="Delete" class="danger" href="javascript:void(0);"  onclick="deleteItem('+data+')"><i class="os-icon os-icon-ui-15"></i></a>';
		        		<?php } else {?>
		        			editDeletehtml+='<a data-toggle="tooltip" title="Delete" class="danger" href="javascript:void(0);" disabled><i class="os-icon os-icon-ui-15"></i></a>';
		        		<?php }?>		        		return editDeletehtml;
		        	}
		        }
		        ],
		        dom: "<'row'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4'B><'col-sm-12 col-md-4'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
		        buttons: {
		        	buttons: [
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'copy',"text":'Copy',"className": 'btn btn-sm btn-success'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'csv', "text":'CSV',"className": 'btn btn-sm btn-danger'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'excel', "text":'Excel',"className": 'btn btn-sm btn-primary'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"text":'PDF',"className": 'btn btn-sm btn-warning','extend': 'pdfHtml5','orientation': 'landscape','pageSize': 'LEGAL'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'print', "text":'Print',"className": 'btn btn-sm btn-info'
		        	} ),
		        	{ "extend": 'colvis', "text":'Visibility',"className": 'btn btn-sm btn-default' },
		        	]
		        },
		        responsive: {
		        	details: false
		        },
		        preDrawCallback:function(settings){
		        	$('#crud_table_skeleton').hide();
		        },
		        drawCallback:function(settings){
		        	$('button.dt-button').removeClass('dt-button');
		        	nbr=0;
		        	$(".details-control").each(function()
		        	{
		        		if(nbr > 0)
		        		{
		        			$(this).html('<img src="<?php echo base_url(); ?>assets/img/details_open.png">');
		        		}
		        		nbr++;
		        	});
		        },
              	initComplete: function(settings, json) {
				    $('#myform select').select2({
		        	    minimumResultsForSearch: 1,
		        	    width: 'element',
		        	});
				}
		    });
			// Array to track the ids of the details displayed rows
			var detailRows = [];
			$('#crud_table tbody').on( 'click', 'tr td.details-control', function (){
				var tr = $(this).closest('tr');
				var row = dt.row( tr );
				var idx = $.inArray( tr.attr('id'), detailRows );
				if( row.child.isShown()){
					$(this).closest('.details-control').html('<img src="<?php echo base_url(); ?>assets/img/details_open.png">');
					tr.removeClass( 'details' );
					row.child.hide();
			        // Remove from the 'open' array
			        detailRows.splice( idx, 1 );
			    }else{
			    	$(this).closest('.details-control').html('<img src="<?php echo base_url(); ?>assets/img/details_close.png">');
			    	tr.addClass( 'details' );
			    	row.child( format( row.data() ) ).show();
			         // Add to the 'open' array
			        if ( idx === -1 ){
			         	detailRows.push( tr.attr('id') );
			        }
			        $('tr.details').next('tr').css({"transform":"none"})
			    }
			});
		 	// On each draw, loop over the `detailRows` array and show any child rows
		 	dt.on( 'draw', function (){
		 		$.each( detailRows, function ( i, id ){
		 			$('#'+id+' td.details-control').trigger( 'click' );
		 		});
		 		$('[data-toggle="tooltip"]').tooltip();
		 	});
		 	$(".case").click(function(){
		 		var checked_status = this.checked;
		 		$("#myform .checkbox input[type=checkbox]").each(function(){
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
		}
		validator = $("#addEditForm").validate({
	        ignore: ':hidden, .select2-search__field', // ignore hidden fields
	        onfocusout: false,
	        errorClass:'form-text with-errors',
	        errorPlacement: function (error, element){
	        	element.after(error);
	        },
	        highlight: function(element, errorClass){
	        	$(element).removeClass('form-text with-errors');
	        	$(element).closest('.form-group').addClass('has-error has-danger');
	        },
	        unhighlight: function(element, errorClass){
	        	$(element).closest('.form-group').removeClass('has-error has-danger');
	        },
	        rules: {
	   			databasename: {
	   				required: true,
	   			},
	        },
	        messages:{
	   			databasename: {
	   					required: 'Database is required',
	   			},
	        },
	        submitHandler: function(){
	        	var formData = new FormData($('.form-validate-jquery')[0]);
	        	$.ajax({
	        		url: $('.form-validate-jquery').attr('action'),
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
					success: function(result){
						var data = jQuery.parseJSON(result);
						if(data.status=='error'){
							$.each(data.errorfields, function(){
								$.each(this, function(name, value){
									console.log(name);
									if(name=='tables[]'){
										$('#adderror').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
										$('#adderror').addClass('has-error has-danger');

									}else{
										$('[name*="'+name+'"]').siblings('label').remove();
										$('[name*="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');

									}

								});
							});
						}else{
							if(data.status=='success'){
								$('.form-validate-jquery')[0].reset();
								validator.resetForm();

								$('.backup-module').modal('hide');
								dt.ajax.reload();
								var success='success';
								customPnotify(success,data.message);
							}else{
								if(data.status == 'fail'){
									var error='error';
									customPnotify(error,data.message);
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
	});

function getConfig(initialPreviewData,initialPreviewConfigData,fileSelectionType){
	var overwriteInitial=true;
	if(fileSelectionType == 2){
		overwriteInitial=false;
	}
	return {
		theme: "explorer-fa",
		minFileCount: 1,
		overwriteInitial: overwriteInitial,
		autoReplace: false,
		append: true,
		showClose: false,
		showUpload:false,
		showRemove:true,
		previewFileIcon: '<i class="fa fa-file"></i>',
		'allowedFileExtensions': ['jpg', 'png', 'gif', 'jpeg'],
		initialPreview: initialPreviewData,
		initialPreviewAsData: true, // defaults markup
		initialPreviewConfig: initialPreviewConfigData,
		preferIconicPreview: true, // this will force thumbnails to display icons for following file extensions
		previewFileIconSettings: { // configure your icon file extensions
		    'doc': '<i class="fa fa-file-word-o text-primary"></i>',
		    'xls': '<i class="fa fa-file-excel-o text-success"></i>',
		    'ppt': '<i class="fa fa-file-powerpoint-o text-danger"></i>',
		    'pdf': '<i class="fa fa-file-pdf-o text-danger"></i>',
		    'zip': '<i class="fa fa-file-archive-o text-muted"></i>',
		    'htm': '<i class="fa fa-file-code-o text-info"></i>',
		    'txt': '<i class="fa fa-file-text-o text-info"></i>',
		    'mov': '<i class="fa fa-file-video-o text-warning"></i>',
		    'mp3': '<i class="fa fa-file-audio-o text-warning"></i>',
		    // note for these file types below no extension determination logic
		    // has been configured (the keys itself will be used as extensions)
		},
		previewFileExtSettings: { // configure the logic for determining icon file extensions
		    'doc': function(ext) {
		        return ext.match(/(doc|docx)$/i);
		    },
		    'xls': function(ext) {
		        return ext.match(/(xls|xlsx)$/i);
		    },
		    'ppt': function(ext) {
		        return ext.match(/(ppt|pptx)$/i);
		    },
		    'zip': function(ext) {
		        return ext.match(/(zip|rar|tar|gzip|gz|7z)$/i);
		    },
		    'htm': function(ext) {
		        return ext.match(/(htm|html)$/i);
		    },
		    'txt': function(ext) {
		        return ext.match(/(txt|ini|csv|java|php|js|css)$/i);
		    },
		    'mov': function(ext) {
		        return ext.match(/(avi|mpg|mkv|mov|mp4|3gp|webm|wmv)$/i);
		    },
		    'mp3': function(ext) {
		        return ext.match(/(mp3|wav)$/i);
		    }
		}
	}
}
function addNewModule(){
	$('#exampleModalLabel').text('Add database backup');
	$('#selectTable').hide();
	$('#tables').val([]).trigger('change');
	$('.backup-module.show-on-load').modal({backdrop: 'static', keyboard: false,show:true});;
}
function validateForm(){
	total=$('#myform input.check-box:checked').length;
	if(total==0){
		mscAlert("Please select checkbox.");
		return false;
	}
	var listBoxSelection=document.getElementById("listaction").value;
	if(listBoxSelection==0){
		mscAlert("Please select Action");
		return false;
	}
	var msg = "Are you sure you want to perfom action?";
	mscConfirm({
	  title: 'Confirm',
	  subtitle: msg,
	  okText: 'Yes',
	  cancelText: 'No', 
	  onOk: function() {
	  	var formData = new FormData($('#myform')[0]);
	  	$.ajax({
	  		url: $('#myform').attr('action'),
	  		type: 'POST',
	  		data: formData,
	  		cache: false,
	  		contentType: false,
	  		processData: false,
	  		beforeSend:function(){

	  		},
	  		success: function(result){
	  			var data = jQuery.parseJSON(result);
	  			if(data.status=='success')
	  			{
	  				$('#myform')[0].reset();

	  				var success='success';
	  				customPnotify(success,data.message);
	  				dt.ajax.reload();
	  				return false;
	  			}
	  			else
	  			{
	  				if(data.status == 'fail')
	  				{
	  					var error='error';
	  					customPnotify(error,data.message);
	  				}
	  				return false;
	  			}
	  		}
	  	}).fail(function(){
	  			var message='Oops! 500 Internal Server Error occured try again';
	  			var success='error';
	  			customPnotify(error,message);
	  	});
	  	return false;
	  }
	});
	return false;
}

function format ( d ){
	var html='';
		 html+='<div class="property-single"><div class="property-info-w"><div class="property-info-main"><div class="property-section"><div class="property-section-header"><h2 style="font-size: 1.2rem;padding-top: 0px;padding-bottom:0px;">Details</h2></div></div>';

		html+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .99rem;margin-top: 0;">Code File Name'+ ' : '+d.codename+'</div>';

		html+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .99rem;margin-top: 0;">Database File Name'+' : '+d.databasename+'</div>';
		html+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .99rem;margin-top: 0;">Tables'+' : '+d.tables+'</div>';
		if(d.status==1){
			html+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .99rem;margin-top: 0;">Status'+' : Active</div>';
		}else{
			html+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .99rem;margin-top: 0;">Status'+' : Deactive</div>';
		}
		return html
 }
function showDetails(element){
	$(element).closest('td').siblings('td.details-control').click();
}
function openEditForm(id){
	$('#exampleModalLabel').text('Edit database backup');
	$.ajax({
		url: base_url+'backup/getEditFormData',
		type: 'POST',
		data:{
			id:id
		},
	})
	.done(function(responce){
		var data=jQuery.parseJSON(responce);

		$('[name="database"]').val(data.database);

		$('[name="tables"]').val(data.tables);

		$('#addEditForm').attr('action',base_url+'backup/addedit/'+id);
		$('.backup-module').modal({backdrop: 'static', keyboard: false,show:true});;
	})
	.fail(function(){
		var message='Oops! 500 Internal Server Error occured try again';
		var success='error';
		customPnotify(error,message);
	})
}
function readURL(input){
	if (input.files && input.files[0]){
		var reader = new FileReader();
		reader.onload = function (e){
			$('#img').attr('src', e.target.result);
		}
		reader.readAsDataURL(input.files[0]);
	}
}
function deleteItem(id){
	var msg = "Are you sure you want to delete?";
	mscConfirm({
	  title: 'Confirm',
	  subtitle: msg,
	  okText: 'Yes',
	  cancelText: 'No', 
	  onOk: function() {
	  	$.ajax({
	  		url: base_url+'backup/delete',
	  		type: 'POST',
	  		data:{
	  			id:id
	  		},
	  		success: function(result){
	  			var data = jQuery.parseJSON(result);
	  			if(data.status=='success')
	  			{

	  				var success='success';
	  				customPnotify(success,data.message);
	  				dt.ajax.reload();
	  			}
	  			else
	  			{
	  				if(data.status == 'fail')
	  				{
	  					var error='error';
	  					customPnotify(error,data.message);
	  				}
	  				return false;
	  			}
	  		}
	  	}).fail(function(){
	  		var message='Oops! 500 Internal Server Error occured try again';
	  		var success='error';
	  		customPnotify(error,message);
	  	});
	  	return false;
	  }
	});
	return false;
}

function changeStatus(id,status){
	if(status==1){
		var status=0;
	}else{
		var status=1;
	}
	
	var msg = "Are you sure you want to change status?";
	mscConfirm({
	  title: 'Confirm',
	  subtitle: msg,
	  okText: 'Yes',
	  cancelText: 'No', 
	  onOk: function() {
	  	$.ajax({
	  		url: base_url+'backup/change_status',
	  		type: 'POST',
	  		data:{
	  			id:id,status:status
	  		},
	  		success: function(result){
	  			var data = jQuery.parseJSON(result);
	  			if(data.status=='success')
	  			{

	  				var success='success';
	  				customPnotify(success,data.message);
	  				dt.ajax.reload();
	  			}
	  			else
	  			{
	  				if(data.status == 'fail')
	  				{
	  					var error='error';
	  					customPnotify(error,data.message);
	  				}
	  				return false;
	  			}
	  		}
	  	}).fail(function(){
	  		var message='Oops! 500 Internal Server Error occured try again';
	  		var success='error';
	  		customPnotify(error,message);
	  	});
	  	return false;
	  }
	});
	return false;
}
function getType(element){
	var databaseType=$(element).val();
	if(databaseType == 2){
		$('#selectTable').show();
	}else{
		$('#selectTable').hide();
	}
}

function formatDate( d, type, row ){
	var m = window.moment( d, 'X', 'en', true );
	var today=new Date();
	var fullYear = today.getFullYear();
	var month=today.getMonth()+1;
	var day=today.getDate();
	if(month < 10){
		month='0'+month;
	}
	if(day < 10){
		day='0'+day;
	}
	$yesterday = new Date(today);
	$yesterday.setDate(today.getDate() - 1);
	var $dd = $yesterday.getDate();
	var $mm = $yesterday.getMonth()+1;
	var $yyyy = $yesterday.getFullYear();
	if($mm < 10){
		$mm='0'+$mm;
	}
	if($dd < 10){
		$dd='0'+$dd;
	}
	if(m.format( type === 'sort' || type === 'type' ? 'x' : 'YYYY' ) == fullYear){
		if(m.format( type === 'sort' || type === 'type' ? 'x' : 'DD MM YYYY' ) == day+' '+month+' '+fullYear){
			return '<span>Today</span><span class="smaller lighter">'+m.format( type === 'sort' || type === 'type' ? 'x' : 'h:mm a' )+'</span>';
		}else if(m.format( type === 'sort' || type === 'type' ? 'x' : 'DD MM YYYY' ) == $dd+' '+$mm+' '+$yyyy){
			return '<span>Yesterday</span><span class="smaller lighter">'+m.format( type === 'sort' || type === 'type' ? 'x' : 'h:mm a' )+'</span>';
		}else{
			return '<span>'+m.format( type === 'sort' || type === 'type' ? 'x' : 'MMM Do' )+'</span><span class="smaller lighter">'+m.format( type === 'sort' || type === 'type' ? 'x' : 'h:mm a' )+'</span>';
		}
	}else{
		return '<span>'+m.format( type === 'sort' || type === 'type' ? 'x' : 'MMM Do YYYY' )+'</span><span class="smaller lighter">'+m.format( type === 'sort' || type === 'type' ? 'x' : 'h:mm a' )+'</span>';
	}
}
</script>