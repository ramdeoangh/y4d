<script src="https://cdn.datatables.net/buttons/1.5.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<!-- End of button plugin-->
<script src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<!-- load the JS files in the right order -->
<script src="<?php echo base_url();?>assets/js/fileinput.min.js"></script>
<script src="<?php echo base_url();?>assets/js/theme.min.js"></script>
<script src="<?php echo base_url();?>assets/js/theme-fa.min.js"></script>
<script src="<?php echo base_url();?>assets/js/croppie.min.js"></script>
<script src="<?php echo base_url();?>assets/js/timepicki.js"></script>
<script type="text/javascript">
	//var CKEDITOR_BASEPATH = 'http://localhost/y4d/new/admin/'+'assets/ckeditor/';
	jQuery.extend(jQuery.validator.messages, {     required: "This field is required.",     remote: "Please fix this field.",     email: "Please enter a valid email address.",     url: "Please enter a valid URL.",     date: "Please enter a valid date.",     dateISO: "Please enter a valid date (ISO).",     number: "Please enter a valid number.",     digits: "Please enter only digits.",     creditcard: "Please enter a valid credit card number.",     equalTo: "Please enter the same value again.",     accept: "Please enter a value with a valid extension.",     maxlength: jQuery.validator.format("Please enter no more than {0} characters."),     minlength: jQuery.validator.format("Please enter at least {0} characters."),     rangelength: jQuery.validator.format("Please enter a value between {0} and {1} characters long."),     range: jQuery.validator.format("Please enter a value between {0} and {1}."),     max: jQuery.validator.format("Please enter a value less than or equal to {0}."),     min: jQuery.validator.format("Please enter a value greater than or equal to {0}.") });
		$.validator.addMethod("regx", function(value, element, regexpr) {
			if(value !== ''){
				return regexpr.test(value);
			}else{
				return true;
			}
		}, "Please enter a valid value.");
</script>
<script src="<?php echo base_url();?>assets/bower_components/ckeditor/ckeditor.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		    //$("#bulkImageImporter").fileinput('destroy');
	var bulkUploaderRequired=false;
		initialPreviewData=[];
		initialPreviewConfigData=[];
		$('input[name="DisplayImage[]"]').fileinput(getConfig(initialPreviewData,initialPreviewConfigData,1,'{"attribute_id":"74","global_attribute_id":"74","module_id":"13","attributeName":"DisplayImage","displayName":"Display Image","dataType":"14","autoType":"0","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"1","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"4","presentIndatatable":"1","datatableOrder":"3","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-04-01 04:37:33","modified":"2021-04-01 04:38:05","validationRules":{"required":"","allowed_extensions":"jpg,jpeg,png"}}')).on('fileimageloaded', function(event, previewId) {
				$('#' + previewId).find('.file-footer-buttons .kv-file-crop').remove();
				$('#' + previewId).find('.file-footer-buttons').append('<button type="button" class="kv-file-crop btn btn-sm btn-kv btn-default btn-outline-secondary" title="crop image"><i class="fa fa-crop"></i></button>');
				croppieImg();
			}).on("filepredelete", function(jqXHR) { var abort = true; if (confirm("Are you sure you want to delete this image?")){	  abort = false;} return abort; });

				var bulkUploaderRequired=true;
					initialPreviewData=[];
		initialPreviewConfigData=[];
		$('input[name="PreviewImages[]"]').fileinput(getConfig(initialPreviewData,initialPreviewConfigData,2,'{"attribute_id":"52","global_attribute_id":"52","module_id":"13","attributeName":"PreviewImages","displayName":"Preview Images","dataType":"14","autoType":"1","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"2","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"11","presentIndatatable":"0","datatableOrder":"0","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-03-31 02:04:31","modified":"2021-04-01 04:38:05","validationRules":{"allowed_extensions":"jpg,png,jpeg"}}')).on('fileimageloaded', function(event, previewId) {
				$('#' + previewId).find('.file-footer-buttons .kv-file-crop').remove();
				$('#' + previewId).find('.file-footer-buttons').append('<button type="button" class="kv-file-crop btn btn-sm btn-kv btn-default btn-outline-secondary" title="crop image"><i class="fa fa-crop"></i></button>');
				croppieImg();
			}).on("filepredelete", function(jqXHR) { var abort = true; if (confirm("Are you sure you want to delete this image?")){	  abort = false;} return abort; });

				var bulkUploaderRequired=true;
			
	if(bulkUploaderRequired){
		$("#bulkImageImporter").fileinput('destroy');
	    $("#bulkImageImporter").fileinput({
    		uploadUrl:'<?php echo base_url();?>SuccessStory/bulkImageImporter',overwriteInitial:false,initialPreviewAsData:true,initialPreviewConfig:[],initialPreview:[],showUpload:false,showRemove:false,
	    	preferIconicPreview:true,
	    	showBrowse: false,
	    	browseOnZoneClick: true,
	    	showCaption: false,
	    	theme:'fa',
	    	previewFileIconSettings:{
			    'doc': '<i class="fa fa-file-word-o text-primary"></i>',
			    'xls': '<i class="fa fa-file-excel-o text-success"></i>',
			    'ppt': '<i class="fa fa-file-powerpoint-o text-danger"></i>',
			    'pdf': '<i class="fa fa-file-pdf-o text-danger"></i>',
			    'zip': '<i class="fa fa-file-archive-o text-muted"></i>',
			    'htm': '<i class="fa fa-file-code-o text-info"></i>',
			    'txt': '<i class="fa fa-file-text-o text-info"></i>',
			    'mov': '<i class="fa fa-file-video-o text-warning"></i>',
			    'mp3': '<i class="fa fa-file-audio-o text-warning"></i>'
			},
			previewFileExtSettings: {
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
		}).on("filebatchselected", function(event, files) {
		    $("#bulkImageImporter").fileinput("upload");
		}).on("filepredelete", function(jqXHR) {
	        var abort = true;
	        if (confirm("Are you sure you want to delete this image?")){
	            abort = false;
	        }
	        return abort;
	    });
	}

		$('.successstory-module').on('hidden.bs.modal', function (){
			$('#addEditForm')[0].reset();
			$('.has-error.has-danger').removeClass();
			$( "#addEditForm").validate().resetForm();
			$(".successstory-module select[multiple]").val([]).change();
			$(".successstory-module select:not([multiple])").val('').change();
			$('.successstory-module').data('moduleid',0);
			for ( instance in CKEDITOR.instances ){
			        CKEDITOR.instances[instance].updateElement();
			        CKEDITOR.instances[instance].setData('');
			    }
			    $('.pipeline-item').show();
				$('input[name="DisplayImage[]"]').fileinput('destroy');
			initialPreviewData=[];
			initialPreviewConfigData=[];
			$('input[name="DisplayImage[]"]').fileinput(getConfig(initialPreviewData,initialPreviewConfigData,1,'{"attribute_id":"74","global_attribute_id":"74","module_id":"13","attributeName":"DisplayImage","displayName":"Display Image","dataType":"14","autoType":"0","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"1","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"4","presentIndatatable":"1","datatableOrder":"3","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-04-01 04:37:33","modified":"2021-04-01 04:38:05","validationRules":{"required":"","allowed_extensions":"jpg,jpeg,png"}}')).on('fileimageloaded', function(event, previewId) {
					croppieImg();
				});
						$('input[name="PreviewImages[]"]').fileinput('destroy');
			initialPreviewData=[];
			initialPreviewConfigData=[];
			$('input[name="PreviewImages[]"]').fileinput(getConfig(initialPreviewData,initialPreviewConfigData,2,'{"attribute_id":"52","global_attribute_id":"52","module_id":"13","attributeName":"PreviewImages","displayName":"Preview Images","dataType":"14","autoType":"1","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"2","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"11","presentIndatatable":"0","datatableOrder":"0","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-03-31 02:04:31","modified":"2021-04-01 04:38:05","validationRules":{"allowed_extensions":"jpg,png,jpeg"}}')).on('fileimageloaded', function(event, previewId) {
					croppieImg();
				});
			
		});

		var buttonCommon = {
			exportOptions: {
				columns: "thead th:not(.noExport)",
				format: {
	                body: function ( data, row, column, node ) {
	                    // Strip $ from salary column to make it numeric
	                    //return column === 5 ? data.replace( /[$,]/g, '' ) : data;
	                   if ( typeof data !== 'string' ) {
   	                        return data;
   	                    }else{
   	                    	data = data.replace(/<.*?>/ig, "");
   	                    	data = data.replace(/<br\s*\/?>/ig, "\n");
   	                    	return data;
   	                    }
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
				language: {
				    processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> ',
sLengthMenu: "Show _MENU_"},
				serverSide: true,
				search:{
					"regex": true
				},
				ajax: {
					url: base_url+'SuccessStory/getAjaxdataObjects',
					type: "POST"
				},
				order: [[2,'asc']],
				columns: [
				{
					class:"details-control text-center noExport" , orderable: false, data: null, title: "", width: "5%",
				},
				{
					data: "chk", orderable: false, class: "text-center noExport desktop", width: "5%",
					title: '<div class="pretty p-default p-curve checkbox"><input type="checkbox" class="case check-box" id="check"><div class="state p-success-o"><label></label></div></div>',
					render : function(data, type, row){
						return '<div class="pretty p-default p-curve checkbox"><input type="checkbox" name="checkall['+data+']" class="case check-box"  id="check-'+data+'" data-index="'+data+'"><div class="state p-primary-o"><label for="check-'+data+'"></label></div></div>';
					}
				},
				{
					data: "SuccessStoryId", title: "ID", width: "5%", class: "text-center desktop",visible: false
				},
		
				{
					data: "TitleOfTheStory", orderable: 1, title: "Title of the Story", searchable: 1				},
				
				{
					data: "NameOfTheProject", orderable: 1, title: "Name of the Project", searchable: 1				},
				
				{
					data: "DisplayImage", orderable: 1, title: "Display Image",searchable: false,
					render: function(data, type, row){
													return '<div class="cell-image-list"><div class="cell-img" style="background-image: url('+base_url+'uploads/successstory/small_thumbs/'+data+')"></div></div>'
						
					}
				},
				
				{
					data: "FinancialYear", orderable: 1, title: "Financial Year", searchable: 1				},
					{
						data: "OrderNumber", orderable: 1, title: "Order Number", searchable: 1				},
							/* 	{
					data: "created", title: "Created", width: "15%",
		        	//render: $.fn.dataTable.render.moment('X','MMM Do YYYY h:mm a')
		        	render: function( d, type, row ){
                		return formatDate(d, type, row);
                	}
		        }, */
		        {
		        	data: "status", title: "Status", class: "text-center", width: "5%",
		        	render:function(data, type, row){
		        		var statushtml='';
		        		if(row.status==0){
		        			<?php if(is_having_permission('active',$moduleId)) { ?> 		        			statushtml+='<a href="javascript:void(0);" class="badge badge-danger-inverted" onclick="changeStatus('+row.chk+','+row.status+')">Deactive</a>';
		        			<?php } else { ?>		        			statushtml+='<a href="javascript:void(0);" class="badge badge-danger-inverted" disabled>Deactive</a>';
		        			<?php } ?>		        		}else{
		        			<?php if(is_having_permission('deactive',$moduleId)) { ?> 		        			statushtml+='<a href="javascript:void(0);" class="badge badge-success-inverted" onclick="changeStatus('+row.chk+','+row.status+')">Active</a>';
		        			<?php } else { ?>		        			statushtml+='<a href="javascript:void(0);" class="badge badge-success-inverted" disabled>Active</a>';
		        			<?php } ?>		        		}
		        		return statushtml;
		        	}
		        },
		        {
		        	data: "action", title: "Action", class: "text-center noExport row-actions", orderable: false, width: "15%",responsivePriority:1,
		        	render: function(data, type, row){
		        		var editDeletehtml='';
		        		<?php if(is_having_permission('edit',$moduleId)) { ?> 		        		editDeletehtml+='<a data-toggle="tooltip" title="Edit" href="javascript:void(0);"  onclick="openEditForm('+data+')"><i class="os-icon os-icon-ui-49"></i></a>';
		        		<?php }  else { ?>		        		editDeletehtml+='<a data-toggle="tooltip" title="Edit" disabled href="javascript:void(0);"><i class="os-icon os-icon-ui-49"></i></a>';
		        		 <?php } ?>		        		<?php if(is_having_permission('delete',$moduleId)) { ?> 		        		editDeletehtml+='<a data-toggle="tooltip" title="Delete" class="danger" href="javascript:void(0);"  onclick="deleteItem('+data+')"><i class="os-icon os-icon-ui-15"></i></a>';
		        		<?php } else { ?>		        		editDeletehtml+='<a data-toggle="tooltip" title="Delete" class="danger" href="javascript:void(0);" disabled><i class="os-icon os-icon-ui-15"></i></a>';
		        		<?php } ?>
		        		/*if(bulkUploaderRequired){
		        		editDeletehtml+='<a data-toggle="tooltip" title="Upload Images" href="javascript:void(0);" onclick="uploadBulkimages()"><i class="fa fa-upload"></i></a>';
		        		}*/
		        		return editDeletehtml;
		        	}
		        }
		        ],
		        dom: "<'row'<'col-4 col-md-4'l><'exportBtn col-md-4'B><'col-8 col-md-4'f>>" + "<'row'<'col-md-12'tr>>" + "<'row'<'col-5'i><'col-7'p>>",
		        columnDefs: [
		            {
		                targets: 0,
		                className: 'noVis'
		            },
		            {
		                targets: 1,
		                className: 'noVis'
		            }
		        ],
		        buttons: {
		        	buttons: [
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'excel', "text":'Excel',"className": 'btn btn-sm btn-outline-primary'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"text":'PDF',"className": 'btn btn-sm btn-outline-danger','extend': 'pdfHtml5','orientation': 'landscape','pageSize': 'LEGAL'
		        	} ),
		        	$.extend( true, {}, buttonCommon, {
		        		"extend": 'print', "text":'Print',"className": 'btn btn-sm btn-outline-info'
		        	} ),
		        	{ "extend": 'colvis', "text":'Visibility',"className": 'btn btn-sm btn-outline-secondary',columns: ':not(.noVis)' },
		        	]
		        },
		        responsive: {
		        	/*details: {
		        		renderer: function ( api, rowIdx, columns ){
		        			var data = $.map( columns, function ( col, i ){
		        				return col.hidden ?
		        				'<tr data-dt-row="'+col.rowIndex+'" data-dt-column="'+col.columnIndex+'">'+
		        				'<td>'+col.title+':'+'</td> '+
		        				'<td>'+col.data+'</td>'+
		        				'</tr>' :
		        				'';
		        			} ).join('');
		        			return data ?
		        			$('<table/>').append( data ) :
		        			false;
		        		}
		        	}*/
		        	details:false
		        },
		        preDrawCallback:function(settings){
		        	$('#crud_table_skeleton').hide();
		        },
		        drawCallback:function(settings){
		        	$('button.dt-button').removeClass('dt-button');
		        	nbr=0;
		        	$(".details-control").each(function() {
		        		if(nbr > 0) {
		        			$(this).html('<img src="<?php echo base_url();?>assets/img/details_open.png">');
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
					$(this).closest('.details-control').html('<img src="<?php echo base_url();?>assets/img/details_open.png">');
					tr.removeClass( 'details' );
					row.child.hide();
			        // Remove from the 'open' array
			        detailRows.splice( idx, 1 );
			    }else{
			    	$(this).closest('.details-control').html('<img src="<?php echo base_url();?>assets/img/details_close.png">');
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
		 	});
		 	$(".case").click(function(){
		 		var checked_status = this.checked;
		 		$("#myform .checkbox input[type=checkbox]").each(function(){
		 			this.checked = checked_status;
		 			if(checked_status) {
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
	        	TitleOfTheStory:{required:true},OrderNumber:{required:true}	        },
	        submitHandler: function(){
	        	var formData = new FormData($('.form-validate-jquery')[0]);
				if($('[type="file"]').closest('.file-caption-main').children('.is-invalid').length > 0){
				return false;
			}
			var DisplayImages=$('[name="DisplayImage[]"]').closest('.file-input').find('.kv-preview-thumb');
			var i=0;
			$.each(DisplayImages,function(index,DisplayImage){
				if($(DisplayImage).hasClass('file-preview-initial') == false){
					if($(DisplayImage).find('.file-preview-image').data('crop') == 'true'){
						var cropBlob=$(DisplayImage).find('.file-preview-image').data('img');
						var fileName=$(DisplayImage).find('.file-preview-image').attr('title');
						fname=fileName.split('.').slice(0, -1).join('.');
						formData.append('DisplayImage['+i+']', cropBlob,fname+'.png');
						i++;
					}
				}
			});
						if($('[type="file"]').closest('.file-caption-main').children('.is-invalid').length > 0){
				return false;
			}
			var PreviewImagess=$('[name="PreviewImages[]"]').closest('.file-input').find('.kv-preview-thumb');
			var i=0;
			$.each(PreviewImagess,function(index,PreviewImages){
				if($(PreviewImages).hasClass('file-preview-initial') == false){
					if($(PreviewImages).find('.file-preview-image').data('crop') == 'true'){
						var cropBlob=$(PreviewImages).find('.file-preview-image').data('img');
						var fileName=$(PreviewImages).find('.file-preview-image').attr('title');
						fname=fileName.split('.').slice(0, -1).join('.');
						formData.append('PreviewImages['+i+']', cropBlob,fname+'.png');
						i++;
					}
				}
			});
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
							$('.file-error-message').html('');
							$('.is-invalid.file-caption').removeClass('is-invalid');
							$.each(data.errorfields, function(){
								$.each(this, function(name, value){
									var fileInputs=new Array();
									
									fileInputs.push('DisplayImage');
												
									fileInputs.push('PreviewImages');
												
									if(fileInputs.indexOf(name) != -1){
										$('[name*="'+name+'[]"]').closest('.input-group-btn').siblings('.file-caption').addClass('is-invalid');
										$('[name*="'+name+'[]"]').closest('.file-caption-main').siblings('.file-preview').children('.file-drop-zone').children('.kv-fileinput-error').html('<button type="button" class="close kv-error-close" aria-label="Close"><span aria-hidden="true">×</span></button><ul><li>'+value+'</li></ul>');
									}else{
										$('[name*="'+name+'"]').siblings('label.form-text with-errors').remove();
										$('[name*="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
										$('[name*="'+name+'"]').parent('.form-group').addClass('has-danger has-error');
									}
								});
							});
						}else{
							if(data.status=='success'){
								$('.form-validate-jquery')[0].reset();
								validator.resetForm();
								if(data.fileErrors !== undefined && data.fileErrors != null && data.fileErrors.length > 0){
									dt.ajax.reload();
									customPnotify('info',data.message+' but some files could not be uploaded due to errors.');
								}else{
									dt.ajax.reload();
									var success='success';
									customPnotify(success,data.message);
								}
								$('.successstory-module').modal('hide');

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
	$('#bulk-import').on('shown.bs.popover', function(event) {
		event.preventDefault();
		var bulkvalidator = $("#upload_excel").validate({
		ignore: 'input[type=hidden], .select2-search__field', // ignore hidden fields
		onfocusout: false,
        errorClass:'form-text with-errors',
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
		excelFile: {
		      required: true
		 }
		},
		messages: {
		  excelFile: {
		      required: "Please choose a valid xls/xlsx file",
		  }
		},
		submitHandler: function() {
			var formData = new FormData($('#upload_excel')[0]);
			$.ajax({
				url: base_url+'SuccessStory/upload_excel',
				type: 'POST',
				data: formData,
				cache: false,
				contentType: false,
				processData: false,
				success: function(result) {
			        var data = jQuery.parseJSON(result);
			        if(data.status=='error'){
			            $.each(data.errorfields, function(){
			                $.each(this, function(name, value){
			                  	$('[name*="'+name+'"]').siblings('label').remove();
			                    $('[name*="'+name+'"]').after('<label id="'+name+'-error" class="validation-error-label" for="'+name+'">'+value+'</label>');
			                });
			            });
			        }else{
			            if(data.status=='success'){
			                    $('#upload_excel')[0].reset();
			                    bulkvalidator.resetForm();
			                    customPnotify('success',data.message);
			                    $('#bulk-import').click();
			                    exceldt = $('#excel-data-tables').DataTable({
									dom: '<"datatable-header"fl><"datatable-scroll-lg"t><"datatable-footer"ip>',
									processing: true,
									data: data.filedata,
									bDestroy: true,
									paging: false,
									columns: [
									{
										data: "chk", orderable: false, class: "text-center noExport", width: "5%",
										title: '<div class="checkbox"><label><input type="checkbox" class="control-primary excelcase"  id="check"></label></div>',
										render : function(data, type, row){
											return '<div class="checkbox"><label for="check-'+data+'"><input type="checkbox" name="checkall['+data+']" class="control-primary case check-box"  id="check-'+data+'" data-index="'+data+'"></label></div>';
										}
									},
																{
										data: "TitleOfTheStory", title: "Title of the Story"
									},
																		{
										data: "FocusAreaOrSdgGoal", title: "Focus Area or SDG Goal"
									},
																		{
										data: "NameOfTheProject", title: "Name of the Project"
									},
																		{
										data: "DisplayImage", title: "Display Image"
									},
																		{
										data: "FinancialYear", title: "Financial Year"
									},
																		{
										data: "Location", title: "Location"
									},
																		{
										data: "BeneficiaryDetails", title: "Beneficiary Details", searchable: 1,
										render: function (data, type, row){
											if(data !== undefined && data !== null){
												if(data.length > 80){
													return '<div class="smaller lighter">'+data.trim().substring(0, 80).split(" ").slice(0, -1).join(" ")+'...</div>';
												}else{
													return '<div class="smaller lighter">'+data+'</div>';
												}
											}else{
												return '';
											}
										}
									},
																		{
										data: "BeforeData", title: "Before", searchable: 1,
										render: function (data, type, row){
											if(data !== undefined && data !== null){
												if(data.length > 80){
													return '<div class="smaller lighter">'+data.trim().substring(0, 80).split(" ").slice(0, -1).join(" ")+'...</div>';
												}else{
													return '<div class="smaller lighter">'+data+'</div>';
												}
											}else{
												return '';
											}
										}
									},
																		{
										data: "AfterData", title: "After", searchable: 1,
										render: function (data, type, row){
											if(data !== undefined && data !== null){
												if(data.length > 80){
													return '<div class="smaller lighter">'+data.trim().substring(0, 80).split(" ").slice(0, -1).join(" ")+'...</div>';
												}else{
													return '<div class="smaller lighter">'+data+'</div>';
												}
											}else{
												return '';
											}
										}
									},
																		{
										data: "YDInterventionAndMethodology", title: "Y4D Intervention and Methodology", searchable: 1,
										render: function (data, type, row){
											if(data !== undefined && data !== null){
												if(data.length > 80){
													return '<div class="smaller lighter">'+data.trim().substring(0, 80).split(" ").slice(0, -1).join(" ")+'...</div>';
												}else{
													return '<div class="smaller lighter">'+data+'</div>';
												}
											}else{
												return '';
											}
										}
									},
																		{
										data: "PreviewImages", title: "Preview Images", searchable: 1,
										render: function (data, type, row){
											if(data !== undefined && data !== null){
												if(data.length > 0){
													var htmlString='';
													$.each(data, function(index, val) {
														if(index+1 == data.length){
															htmlString+=val;
														}else{
															htmlString+=val+', ';
														}

													});
													return htmlString;
												}else{
													return '';
												}
											}else{
												return '';
											}
										}
									},
																		{
										data: "OrderNumber", title: "Order Number"
									},
																        ],

							        responsive: {
							        	details: {
							        		renderer: function ( api, rowIdx, columns ){
							        			var data = $.map( columns, function ( col, i ){
							        				return col.hidden ?
							        				'<tr data-dt-row="'+col.rowIndex+'" data-dt-column="'+col.columnIndex+'">'+
							        				'<td>'+col.title+':'+'</td> '+
							        				'<td>'+col.data+'</td>'+
							        				'</tr>' :
							        				'';
							        			} ).join('');
							        			return data ?
							        			$('<table/>').append( data ) :
							        			false;
							        		}
							        	}
							        },
							        preDrawCallback:function(settings){
							        },
							        drawCallback:function(settings){

							        	$('button.dt-button').removeClass('dt-button');
							        	nbr=0;
							        	$(".details-control").each(function() {
							        		if(nbr > 0) {
							        			$(this).html('<img src="<?php echo base_url();?>assets/img/details_open.png">');
							        		}
							        		nbr++;
							        	});
							        	$('[data-toggle="tooltip"]').tooltip();
							        },
			                        createdRow: function( row, data, dataIndex ){

										if(data.errors !== undefined && data.errors !== null){
											if(Object.keys(data.errors).length > 0){
												$(row).addClass('row-danger');
												var errorMessage='<ul>';
												$.each(data.errors, function(index, error) {
													errorMessage+='<li><b>'+error+'</b></li>';
												});
												errorMessage+='</ul>';
												$(row).attr({
													'data-toggle': "tooltip",
													'title': errorMessage,
													'data-html':"true"
												});
											}else{
												$(row).removeClass('row-danger');
											}
										}
			                      	}
			                    });
								$('.dataTables_filter input[type=search]').attr('placeholder','Type to filter...');
								 // Enable Select2 select for the length option

								$(".excelcase").click(function(){
							        var checked_status = this.checked;
							        $("#myexcelform .checkbox input[type=checkbox]").each(function(){
							          	this.checked = checked_status;
							          	if(checked_status){
							               	$(this).parent('span').addClass('checked');
							          	}else{
							               	$(this).parent('span').removeClass('checked');
							          	}
							        });
								})
								$('#modal_full #filename').val(data.filename);
								$('#modal_full #myexcelform').show();
								$('#multiaction').show();

								$('#modal_full').modal({backdrop: 'static', keyboard: false, show: true});
						}
						else
						{
						  	if(data.status == 'fail'){
						    	customPnotify('error',data.message);
						  	}
						}
			        }
			  	}
		   	}).fail(function(){
		      customPnotify('error','Oops! 500 Internal Server Error occured try again');
			});
	    }
	});

	$('#modal_full').on('hidden.bs.modal', function (){
		$('#modal_full #myexcelform').hide();
		$('#multiaction').hide();
	});

	$('#popovercancel').click(function(){
	  $('#bulk-import').click();
	});

});
function croppieImg(){
	$('.kv-file-crop').on('click', function () {
		$('.item-img').on('change', function () {
			imageId = $(this).data('id');
			tempFilename = $(this).val();
			$('#cancelCropBtn').data('id', imageId); readFile(this);
		});
		filePreviewImage=$(this).closest('.file-actions-cell').siblings('.kv-file-content').children('.file-preview-image');
		rawImg=filePreviewImage.attr('src');
		$('#cropImageBtn').on('click', function (ev) {
	    	$uploadCrop.croppie('result').then(function (resp) {
	    		filePreviewImage.attr('src', resp).data('crop','true');
	    		$('#cropImagePop').modal('hide');
	    	});
	    	$uploadCrop.croppie('result',{type: 'blob'}).then(function (blob) {
				filePreviewImage.data('img',blob);
	    	});
		});

	    if($('#upload-demo').data('croppie')){
			$('#upload-demo').croppie('destroy');
	    }
		$uploadCrop = $('#upload-demo').croppie({
			enforceBoundary: false,
			enableExif: true,
			enableResize: true,
			viewport: {width: 300, height: 300, type: 'square'},
			showZoomer: true,
			mouseWheelZoombool:'ctrl',
			initialZoom: 0.5
		});
		$('#cropImagePop').on('shown.bs.modal', function(){
			// mscAlert('Shown pop');
			$uploadCrop.croppie('bind', {
	    		url: rawImg
	    	}).then(function(){
	    		//console.log('jQuery bind complete');
	    	});
		});
		$('#cropImagePop').modal('show');
	});
}
function getConfig(initialPreviewData,initialPreviewConfigData,fileSelectionType,attributeData){
	var attributeData=$.parseJSON(attributeData);
	var required=false;
	var allowedFileExtensions=null;
	var maxImageWidth=null;
	var maxFileSize=null;
	var maxImageHeight=null;
	var minFileCount=0;
	if(attributeData.validationRules !== undefined && attributeData.validationRules !== null){
		$.each(attributeData.validationRules, function(index, validationRule) {
			if(index=='required'){
				required=true;
				minFileCount=1;
			}

			if(index=='max_width'){
				if(validationRule != ''){
					maxImageWidth=parseInt(validationRule);
				}
			}

			if(index=='max_height'){
				if(validationRule != ''){
					maxImageHeight=parseInt(validationRule);
				}
			}

			if(index=='max_size'){
				if(validationRule != ''){
					maxFileSize=parseInt(validationRule) * 1000;
				}
			}

			if(index=='allowed_extensions'){
				allowedFileExtensions=validationRule.split(/\s*,\s*/);
			}
		});
	}
	var overwriteInitial=true;
	maxFileCount=0;
	if(fileSelectionType == 2){
		overwriteInitial=false;
	}else{
		maxFileCount=1;
	}
	return {
		theme: "explorer-fa",
		/*minFileCount: minFileCount,
		maxFileCount:maxFileCount,*/
		overwriteInitial: overwriteInitial,
		autoReplace: false,
		append: true,
		showClose: false,
		showUpload:false,
		showRemove:true,
		showDrag: true,
		showCaption: true,
		showBrowse: true,
		required:required,
		previewFileIcon: '<i class="fa fa-file"></i>',
		allowedFileExtensions: allowedFileExtensions,
		initialPreview: initialPreviewData,
		maxFileSize:maxFileSize,
		maxImageHeight:maxImageHeight,
		maxImageWidth:maxImageWidth,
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
	$('#SuccessStoryModalLabel').text('Add success story');
	$('#addEditForm').data('recordId',0);
		   			$('[name="TitleOfTheStory"]').val('');
	   				   			$('[name="FocusAreaOrSdgGoal"]').val('');
	   				   			$('[name="NameOfTheProject"]').val('');
	   				   			$('[name="DisplayImage"]').val('');
	   				   			$('[name="FinancialYear"]').val('');
	   				   			$('[name="Location"]').val('');
	   				   			$('[name="BeneficiaryDetails"]').val('');
	   				   			$('[name="YouTubeVideos"]').val('');
	   				   			$('[name="Before"]').val('');
	   				   			$('[name="After"]').val('');
	   				   			$('[name="YDInterventionAndMethodology"]').val('');
	   				   			$('[name="PreviewImages"]').val('');
	   				   			$('[name="OrderNumber"]').val('');
	   				$('.successstory-module.show-on-load').modal({backdrop: 'static', keyboard: false,show:true});;
	$('#addEditForm').attr('action',base_url+'SuccessStory/addedit/');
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

	  subtitle: msg,  // default: ''

	  okText: 'Yes',    // default: OK

	  cancelText: 'No', // default: Cancel,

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
	  			if(data.status=='success') {
	  				$('#myform')[0].reset();

	  				var success='success';
	  				customPnotify(success,data.message);
	  				dt.ajax.reload();
	  				return false;
	  			}
	  			else
	  			{
	  				if(data.status == 'fail') {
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
function validateBulkImportFile(element,action,submitval){

	if(submitval != 1 || action == 0) {
	        total=$(element).find('input.check-box:checked').length;
	          if(total==0) {
	              mscAlert("Please select checkbox.");
	              return false;
	          }
	}

	  if(action == 0){
	      var listBoxSelection=document.getElementById("listaction").value;
	        if(listBoxSelection==0){
	            mscAlert("Please select Action");
	            return false;
	        }
	  }

	var formData = new FormData($(element)[0]);

	if(submitval != ''){
	        formData.append('listaction', submitval);
	}
	$.ajax({
		url: $('#myexcelform').attr('action'),
		type: 'POST',
		data: formData,
		cache: false,
		contentType: false,
		processData: false,
		beforeSend:function(){

		},
		success: function(result){
			var data = jQuery.parseJSON(result);
			if(data.status=='success') {
				$('#myexcelform')[0].reset();

				var success='success';
				customPnotify(success,data.message);
				dt.ajax.reload();
				$('#modal_full').modal('hide');
			}
			else
			{
				if(data.status == 'fail') {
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
function format(d){
	var details='';
	details+='<div class="property-single"><div class="property-info-w"><div class="property-info-main"><div class="property-section"><div class="property-section-header"><h2 style="font-size: 1.2rem;padding-top: 0px;padding-bottom:0px;">Details</h2></div></div>';
			details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Title of the Story :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.TitleOfTheStory+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Focus Area or SDG Goal :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.FocusAreaOrSdgGoal+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Name of the Project :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.NameOfTheProject+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Display Image :</div>';
									/*details+=':<img src="./uploads/successstory/small_thumbs/'+d.DisplayImage+'" style="width:100px;"></div>';*/

						details+='<div class="cell-image-list" style="margin-left: 20px;font-size: 14px;font-weight: normal;">: <div class="cell-img" style="background-image: url('+base_url+'uploads/successstory/small_thumbs/'+d.DisplayImage+')"></div></div></div>';

								details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Financial Year :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.FinancialYear+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Location :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.Location+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Beneficiary Details :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.BeneficiaryDetails+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Before :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.BeforeData+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">After :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.AfterData+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Y4D Intervention and Methodology :</div>';
							details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.YDInterventionAndMethodology+'</div></div>';
	details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="sucess story-title-label">Order Number :</div>';
	details+='<div style="margin-left: 20px;font-size: 14px;font-weight: normal;"> '+d.OrderNumber+'</div></div>';
					details+='<div class="property-features-highlight" style="font-weight: 500;letter-spacing: 0px;color: #111;font-size: .92rem;margin-top: 0px;"><div class="success story-title-label">Preview Images :</div>';
								details+='<div class="cell-image-list" style="margin-left: 20px;font-size: 14px;font-weight: normal;">';
					$.each(d.PreviewImages, function( index, value ) {

							details+='<div class="cell-img" style="background-image: url('+base_url+'uploads/successstory/small_thumbs/'+value+')"></div>';

					});
					details+='</div></div>';
					$.each(d.videoArr, function( index, value ) {
						var srnumber= index + 1;
						details+='<div class="property-features-highlight" style="font-size: .72rem;font-weight: 500;letter-spacing: 1px;color: #111;font-size: .99rem;margin-top: 20px;">YouTube Video '+srnumber;
						details+=':<div style="margin-right:220px;">';
						if(value !=''){
							details+='<iframe style="margin-left:100px;margin-bottom:20px; width="280" height="157" src="'+value+'?autoplay=0&rel=0" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
						}	
						details+='</div></div>';
					});
				   details+='</div></div></div>';
   return  details;
}
function showDetails(element){
	$(element).closest('td').siblings('td.details-control').click();
}
function openEditForm(id){
	$('#SuccessStoryModalLabel').text('Edit success story');
	$.ajax({
		url: base_url+'SuccessStory/getEditFormData',
		type: 'POST',
		data:{
			id:id
		},
	})
	.done(function(responce){
		var data=jQuery.parseJSON(responce);

		$('[name="TitleOfTheStory"]').val(data.TitleOfTheStory);
		
		$('[name="FocusAreaOrSdgGoal"]').val(data.FocusAreaOrSdgGoal);
		
		$('[name="NameOfTheProject"]').val(data.NameOfTheProject);
				$('[name="DisplayImage[]"]').fileinput('destroy');
		$('[name="DisplayImage[]"]').fileinput(getConfig(data.DisplayImage.initialPreviewData,data.DisplayImage.initialPreviewConfigData,1,'{"attribute_id":"74","global_attribute_id":"74","module_id":"13","attributeName":"DisplayImage","displayName":"Display Image","dataType":"14","autoType":"0","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"1","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"4","presentIndatatable":"1","datatableOrder":"3","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-04-01 04:37:33","modified":"2021-04-01 04:38:05","validationRules":{"required":"","allowed_extensions":"jpg,jpeg,png"}}')).on('fileimageloaded', function(event, previewId) {
				croppieImg();
			});

   			
		$('[name="FinancialYear"]').val(data.FinancialYear);
		
		$('[name="Location"]').val(data.Location);
		
		$('[name="BeneficiaryDetails"]').val(data.BeneficiaryDetails);
		$('[name="YouTubeVideos"]').val(data.YouTubeVideos);
		
		$('[name="Before"]').val(data.Before);
		
		$('[name="After"]').val(data.After);
		
		$('[name="YDInterventionAndMethodology"]').val(data.YDInterventionAndMethodology);
				$('[name="PreviewImages[]"]').fileinput('destroy');
		$('[name="PreviewImages[]"]').fileinput(getConfig(data.PreviewImages.initialPreviewData,data.PreviewImages.initialPreviewConfigData,2,'{"attribute_id":"52","global_attribute_id":"52","module_id":"13","attributeName":"PreviewImages","displayName":"Preview Images","dataType":"14","autoType":"1","autoFormat":"","currency":"0","totalLength":"0","noOfDecimals":"0","helpMessage":"","source":"","sourceType":"0","tableReference":"","valueReference":"null","displayReference":"null","fileSelectionType":"2","defaultValue":"","isSortable":"1","isEditable":"1","isSearchable":"1","attributeClass":"col-md-12","orederNo":"11","presentIndatatable":"0","datatableOrder":"0","createThumb":"1","thumbHeight":"300","thumbWidth":"400","status":"1","created":"2021-03-31 02:04:31","modified":"2021-04-01 04:38:05","validationRules":{"allowed_extensions":"jpg,png,jpeg"}}')).on('fileimageloaded', function(event, previewId) {
				croppieImg();
			});

   			$('[name="OrderNumber"]').val(data.OrderNumber);
		$('#addEditForm').attr('action',base_url+'SuccessStory/addedit/'+id);
		$('#addEditForm').data('recordId',id);
		$('.successstory-module').modal({backdrop: 'static', keyboard: false,show:true});;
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
	  subtitle: msg,  // default: ''
	  okText: 'Yes',    // default: OK
	  cancelText: 'No', // default: Cancel,
	  onOk: function() {
	  	$.ajax({
	  		url: base_url+'SuccessStory/delete',
	  		type: 'POST',
	  		data:{
	  			id:id
	  		},
	  		success: function(result){
	  			var data = jQuery.parseJSON(result);
	  			if(data.status=='success') {

	  				var success='success';
	  				customPnotify(success,data.message);
	  				dt.ajax.reload();
	  			}
	  			else
	  			{
	  				if(data.status == 'fail') {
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
	  subtitle: msg,  // default: ''
	  okText: 'Yes',    // default: OK
	  cancelText: 'No', // default: Cancel,
	  onOk: function() {
			$.ajax({
				url: base_url+'SuccessStory/change_status',
				type: 'POST',
				data:{
					id:id,status:status
				},
				success: function(result){
					var data = jQuery.parseJSON(result);
					if(data.status=='success') {

						var success='success';
						customPnotify(success,data.message);
						dt.ajax.reload();
					}
					else
					{
						if(data.status == 'fail') {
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
function createExcel(module_id){
	var module_id=module_id;
  	$.ajax({
	    url: base_url+'SuccessStory/createExcel',
	    type: 'POST',
	    data:{
	    	module_id:module_id
	    },
    	success: function(result){
    		var data = jQuery.parseJSON(result);
    		if(data.status=='success') {
    			window.location=base_url+'assets/samples/'+data.filename;
    		}
    		else
    		{
    			return false;
    		}
    	}
    });
	return false;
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
function dataURItoBlob(dataURI) {
    // convert base64/URLEncoded data component to raw binary data held in a string
    var byteString;
    if (dataURI.split(',')[0].indexOf('base64') >= 0)
        byteString = atob(dataURI.split(',')[1]);
    else
        byteString = unescape(dataURI.split(',')[1]);

    // separate out the mime component
    var mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];

    // write the bytes of the string to a typed array
    var ia = new Uint8Array(byteString.length);
    for (var i = 0; i < byteString.length; i++) {
        ia[i] = byteString.charCodeAt(i);
    }
    return new Blob([ia], {type:mimeString});
}
function uploadBulkimages(){
	$('#modal_full').modal(open);
	$('#multiaction').hide();
}

function checkAddForm(){
	if($('#addEditForm').data('recordId') > 0){
		return false;
	}else{
		return true;
	}
}
</script>