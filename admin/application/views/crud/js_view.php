<script src="<?php echo base_url(); ?>assets/bower_components/dragula.js/dist/dragula.min.js"></script>
<script src="<?php echo base_url(); ?>assets/jqueryui/jquery-ui.min.js"></script>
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
<script src="<?php echo base_url(); ?>assets/js/jquery.validate.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery.fonticonpicker.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/typeahead.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/bootstrap-tagsinput.js"></script>

<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/pnotify.custom.min.js"></script>
<!-- /core JS files -->
<?php
if ($this->session->flashdata('error') != '') {
	?>
	<script>
		$(document).ready(function() {
			customPnotify('error','<?php echo $this->session->flashdata("error"); ?>');
		});
	</script>
	<?php
}
if ($this->session->flashdata('success') != '') {
	?>
	<script>
		$(document).ready(function() {
			customPnotify('success','<?php echo $this->session->flashdata("success"); ?>');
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


<?php $this->load->view('crud/icondata_view');?>
<script type="text/javascript">
	$(document).ready(function(){

	/*$('[name*="moduleName"]').change(function(){
		if($('#moduleCode').val()==''){
			$('#moduleCode').val($('[name*="moduleName"]').val());
		}
	});*/

	jQuery.expr[':'].icontains = function(a, i, m) {
		return jQuery(a).text().toUpperCase()
		.indexOf(m[3].toUpperCase()) >= 0;
	};
	/*var countries = new Bloodhound({
	  datumTokenizer: Bloodhound.tokenizers.obj.whitespace('name'),
	  queryTokenizer: Bloodhound.tokenizers.whitespace,
	  prefetch: {
		url: '<?php echo base_url(); ?>assets/countries.json',
		filter: function(list) {
		  return $.map(list, function(name) {
			return { name: name }; });
		}
	  }
	});
	countries.initialize();
	*/
	$('#tags-input').tagsinput({
	});
	$('#tags-input-upload').tagsinput({
		  /*typeaheadjs: {
			name: 'countries',
			displayKey: 'name',
			valueKey: 'name',
			source: countries.ttAdapter()
		  }
		*/});
	var COL_WIDTH = 62 // should be calculated dynamically, and recalculated at window resize
	var GUTTER_WIDTH = 30

	var COL_WIDTHS = {
		750: 62,
		970: 81,
		1170: 97
	}
	$("#sourceType input[name='sourceType']").change(function(){
		var sourceType=$('input[name="sourceType"]:checked').val();
		if(sourceType == 1){
			$('#source').show();
			$('.selectReference').hide();
		}
		else{
			$('#source').hide();
			$('.selectReference').show();
			$('#tableReference').show();
		}
	});
	$("#createThumb input[name='createThumb']").change(function(){
		var createThumb=$('input[name="createThumb"]:checked').val();
		if(createThumb == 1){
			$('#ThumbConfig').show();
		}
		else{
			$('#ThumbConfig').hide();
		}
	});
	getSourceData();
	fontIconPickerElement=$('#bootstrap-theme').fontIconPicker({
		source: icons_categorized,
		searchSource: icons_categorized,
		useAttribute: false,
		theme: 'fip-bootstrap',
		attributeName: 'data-fip',
		emptyIconValue: 'none'
	});
	$('.crud-cu-module').on('show.bs.modal', function (){
		$('.crud-cu-module .modal-body').css('background-color','#fff !important');
	});
	$('.crud-cu-module').on('shown.bs.modal', function (){
		//$('select[name="dataType"]').val(1).change();
		$('#validation_rules').show();
		getSourceData();
	});
	$('.crud-cu-module').on('hidden.bs.modal', function (){
		$('#crudModule')[0].reset();
		$('.has-error').removeClass('has-danger');
		fontIconPickerElement.refreshPicker();
		$('.permissions .onboarding-slider-w').html('');
		$("#crudModule").data('moduleid',0);
		$( "#crudModule").validate().resetForm();
		$('#validations').val([]).change();
		$('#validation_definations').hide();
		var definations_divs=$('#validation_definations div.form-group.form-inline');
		$.each(definations_divs, function(index, definations_div) {
			$(definations_div).children('input').val('');
			$(definations_div).children('select').val('');
			$(definations_div).hide();
		});
	});
	if($('#stepContent2 .pipeline').length){
	    // INIT DRAG AND DROP FOR PIPELINE ITEMS
	    var dragulaObj = dragula([document.querySelector("#stepContent2 .available_attributes .pipeline-body"),document.querySelector("#stepContent2 .selected_attributes .pipeline-body")],
	    {
	    	copy:function (el, source){
	    		return source === document.querySelector("#stepContent2 .available_attributes .pipeline-body");
	    	},
	    	accepts: function (el, target){
	    		return target !== document.querySelector("#stepContent2 .available_attributes .pipeline-body");
	    	},
	    	copySortSource:true
	    })
	    .on('drag', function(){
	    })
	    .on('drop', function(el){
	    	$('.os-dropdown-trigger').on('mouseenter', function (){
	    		$(this).addClass('over');
	    	});
	    	$('.os-dropdown-trigger').on('mouseleave', function (){
	    		$(this).removeClass('over');
	    	});
	    })
	    .on('over', function(el, container){
	    	$(container).closest('.pipeline-body').addClass('over');
	    })
	    .on('out', function(el, container, source){
	    	var new_pipeline_body = $(container).closest('.pipeline-body');
	    	new_pipeline_body.removeClass('over');
	    	var old_pipeline_body = $(source).closest('.pipeline-body');
	    });
	}
	if($('#stepContent3 .table-display-preferences .pipeline').length){
	    // INIT DRAG AND DROP FOR PIPELINE ITEMS
	    var dragulaObj = dragula([document.querySelector("#stepContent3 .table-display-preferences .datatable_remaining_attributes .pipeline-body"),document.querySelector("#stepContent3 .table-display-preferences .datatable_selected_attribute .pipeline-body")],
	    	{ })
	    .on('drag', function(){
	    })
	    .on('drop', function(el){
	    })
	    .on('over', function(el, container){
	    	$(container).closest('.pipeline-body').addClass('over');
	    })
	    .on('out', function(el, container, source){
	    	var new_pipeline_body = $(container).closest('.pipeline-body');
	    	new_pipeline_body.removeClass('over');
	    	var old_pipeline_body = $(source).closest('.pipeline-body');
	    });
	}
	$("[name='isSortable']").bootstrapSwitch();
	$("[name='isEditable']").bootstrapSwitch();
	$("[name='isSearchable']").bootstrapSwitch();
	$(document).on('keyup','#selected_search',function(event){
		var searchTerm=$(this).val();
		searchAttributes(searchTerm, 'selected_attributes');
	});
	$(document).on('keyup','#available_search',function(event){
		var searchTerm=$(this).val();
		searchAttributes(searchTerm, 'available_attributes');
	});
	$(document).on('keyup','#datatable_selected_search',function(event){
		var searchTerm=$(this).val();
		searchAttributes(searchTerm, 'datatable_selected_attribute');
	});
	$(document).on('keyup','#datatable_remaining_search',function(event){
		var searchTerm=$(this).val();
		searchAttributes(searchTerm, 'datatable_remaining_attributes');
	});

	$('select[name="dataType"]').change(function(){
		$('select#validations').select2({
			minimumResultsForSearch: 1,
			width: '100%',
			closeOnSelect:true,
			allowClear:true
		});
		var dataType=$(this).val();
		showHideOptions(dataType);
		if(dataType > 0){
			$.ajax({
				url: base_url+'crud/getValidationRules',
				type: 'POST',
				data: {dataType: dataType},
			})
			.done(function(response){
				var data=$.parseJSON(response);
				$('#validations').empty();
				if(data.length > 0){
					var validationRules='';
					$.each(data, function(index, val) {
						var newOption = new Option(val.ruleName, val.rule, false, false);
						$('#validations').append(newOption).trigger('change');
					});
				}
			});
			$('#validation_definations').hide();
			var definations_divs=$('#validation_definations div.form-group.form-inline');
			$.each(definations_divs, function(index, definations_div) {
				$(definations_div).children('input').val('');
				$(definations_div).children('select').val('');
				$(definations_div).hide();
			});
		}
	});
	var buttonCommon = {
		exportOptions:{
			columns: "thead th:not(.noExport)",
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
				ajax:{
					url: base_url+"crud/getAjaxdataObjects",
					type: "POST"
				},
				order: [[2, 'desc']],
				columns: [
				{
					class:"details-control text-center noExport" , orderable: false, data: null, title: "", width: "5%"
				},
				{
					data: "chk", orderable: false, class: "text-center noExport", width: "5%",
					title: '<div class="pretty p-icon p-curve checkbox"><input type="checkbox" class="case check-box" id="check"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div>',
					render : function(data, type, row){
						return '<div class="pretty p-icon p-curve checkbox"><input type="checkbox" name="checkall['+data+']" class="case check-box"  id="check-'+data+'" data-index="'+data+'"><div class="state p-success"><i class="icon fa fa-check"></i><label for="check-'+data+'"></label></div></div>';
					}
				},
				{
					data: "module_id", title: "ID", width: "5%", class: "text-center"
				},
				{
					data: "moduleName", title: "Module Name", width: "18%", render : function(data, type, row){
						if(row.publish_status == 1){
							return '<a target="_blank" href="'+base_url+changeCaseFirstLetter(row.moduleCode)+'"><i class="'+row.moduleIcon+'"></i> '+data+'</a>';
						}else{
							return '<i class="'+row.moduleIcon+'"></i> '+data;
						}
					}
				},
				{
					data: "moduleDescription", title: "Module Description", width: "32%",
					render: function (data, type, row){
						if(data.length > 80){
							return '<div class="smaller lighter">'+data.trim().substring(0, 80).split(" ").slice(0, -1).join(" ")+'...</div>';
						}else{
							return '<div class="smaller lighter">'+data+'</div>';
						}
					}
				},
				{
					data: "created", title: "Created", width: "15%",
                	//render: $.fn.dataTable.render.moment('X','MMM Do YYYY h:mm a')
                	render: function( d, type, row ){
                		return formatDate(d, type, row);
                	}
                },
                {
                	data: "publish_status", title: "Publish Status", class: "text-center", width: "10%",
                	render:function(data, type, row){
                		return data == 0 ?  '<a data-toggle="tooltip" title="Draft" href="javascript:void(0);" class="badge badge-danger" onclick="publishDraft('+row.module_id+')">Draft</a>' : '<a data-toggle="tooltip" title="Published" href="javascript:void(0);" class="badge badge-success" onclick="publishDraft('+row.module_id+')">Published</a>';
                	}
                },
                {
                	data: "action", title: "Action", class: "text-center noExport row-actions", orderable: false, width: "10%",
                	render: function(data, type, row){
                		if(data > 2){
                			return '<a data-toggle="tooltip" title="Edit" href="javascript:void(0);" onclick="openEditForm('+data+')"><i class="os-icon os-icon-ui-49"></i></a><a data-toggle="tooltip" title="Delete" class="danger" href="javascript:void(0);" onclick="deleteModule('+data+')"><i class="os-icon os-icon-ui-15"></i></a>';
                		}else{
                			return '';
                		}
                	}
                }
                ],
                dom: "<'row'<'col-sm-12 col-md-3'l><'col-sm-12 col-md-5'B><'col-sm-12 col-md-4'f>>"+"<'row'<'col-sm-12'tr>>"+"<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                buttons:{
                	buttons: [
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
                	} )
                	]
                },
                responsive:{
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
		    }
		    else{
		    	$(this).closest('.details-control').html('<img src="<?php echo base_url(); ?>assets/img/details_close.png">');
		    	tr.addClass( 'details' );
		    	row.child(format( row.data(),row)).show();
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
	 validator = $("#crudModule").validate({
        ignore: ':hidden, .select2-search__field', // ignore hidden fields
        onfocusout: false,
        errorClass:'form-text with-errors',
        errorPlacement: function (error, element){
        	if (element.attr("name") == "moduleIcon"){
        		error.insertAfter($('.fip-bootstrap .selector'));
        	}else{
        		element.after(error);
        	}
        },
        highlight: function(element, errorClass){
        	$(element).removeClass('form-text with-errors');
        	$(element).closest('.form-group').addClass('has-error has-danger');
        },
        unhighlight: function(element, errorClass){
        	$(element).closest('.form-group').removeClass('has-error has-danger');
        },
        rules:{
        	moduleName:{
        		required: true
        	},
        	moduleIcon:{
        		required: true
        	}
        },
        messages:{
        	moduleName:{
        		required: "Module name is required",
        	},
        	moduleIcon:{
        		required: "Icon is required",
        	}
        }
    });
	 $('.step-trigger-btn').on('click', function (){
	 	var btn_href = $(this).attr('href');
	 	$('.step-trigger[href="'+btn_href+'"]').click();
	 	return false;
	 });
	// FORM STEP CLICK
	$('.step-trigger').on('click', async function (){
		var requestType ='POST';
		resetAddFormValidations();
		element=$(this);
		if($('.step-content.active').attr('id') == 'stepContent1'){
			addAttribute();
			$('.crud-cu-module .modal-body').css('background-color','#f2f4f8 !important');
			form = $("#crudModule");
			form.validate();
			if (form.valid()){
				l = Ladda.create( document.querySelector('.ladda-button'));
				l.start();
				var progress = 0;
				var interval = setInterval( function(){
					progress = Math.min( progress+Math.random() * 0.1, 1 );
					l.setProgress( progress );
					if( progress === 1 ){
						l.stop();
						clearInterval( interval );
					}
				}, 200);
				var formdata = new FormData();
				var moduleId = $("#crudModule").data('moduleid');
				if(moduleId > 0){
					formdata.append('moduleId', moduleId);
				}else{
					formdata.append('moduleId', 0);
				}
				formdata.append( 'moduleName', $('input[name="moduleName"]').val());
				formdata.append( 'moduleCode', $('input[name="moduleCode"]').val());
				formdata.append( 'moduleDescription', $('textarea[name="moduleDescription"]').val());
				formdata.append( 'moduleIcon', $('input[name="moduleIcon"]').val()!='none'? $('input[name="moduleIcon"]').val() : '');
				var ajaxPath='<?php echo base_url(); ?>crud/ajaxSubmit';
				ajaxSubmit(1, ajaxPath,requestType,formdata,function(response){
		  			//return false;
		  			l.stop();
		  			l.remove();
		  			var data = jQuery.parseJSON(response);
		  			if(data.status=='error') {
		  				$.each(data.errorfields, function() {
		  					$.each(this, function(name, value) {
		  						if(name == "moduleIcon"){
		  							$('.fip-bootstrap .selector').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
		  							$('.fip-bootstrap.icons-selector .selected-icon').closest('.form-group').addClass('has-danger has-error');
		  						}else{
		  							$('[name*="'+name+'"]').siblings('label.with-errors').remove();
		  							$('[name*="'+name+'"]').closest('.form-group').removeClass('has-error has-danger');
		  							$('[name*="'+name+'"]').closest('.form-group').addClass('has-error has-danger');
		  							$('[name*="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
		  						}
		  					});
		  				});
		  				var result = false;
		  			}else if(data.status=='success'){
		  				if(data.message != ''){
		  					customPnotify('success',data.message);
		  				}
		  				$("#crudModule").data('moduleid',data.module_id);
		  				dt.ajax.reload( null, false );
		  				var result = true;
		  			}
		  			if(result == true){
		  				triggerNext(element);
		  			}
		  		});
			}
			return false;
		}else if($('.step-content.active').attr('id') == 'stepContent2'){

			$('.crud-cu-module .modal-body').css('background-color','#f2f4f8 !important');
			localIds=[];
			$(".selected_attributes .pipeline-item").each(function(){
				localIds.push($(this).data('id'));
			});
			globalIds=[];
			$(".selected_attributes .pipeline-item").each(function(){
				globalIds.push($(this).data('globalid'));
			});
			var localIds = JSON.stringify(localIds);
			var globalIds = JSON.stringify(globalIds);
			var formdata = new FormData();
			formdata.append( 'module_id', $("#crudModule").data('moduleid'));
			formdata.append( 'localIds', localIds);
			formdata.append( 'globalIds', globalIds);
			var ajaxPath=base_url+'crud/saveModuleAttribute';
			ajaxSubmit(2,ajaxPath,requestType,formdata,function(response){
				var data = jQuery.parseJSON(response);
				if(data.status == 'success'){
					if(data.message != ''){
						customPnotify('success',data.message);
					}
					var $moduleData=data.datatableAttributes;
					if($moduleData.length > 0){
						var $datatableAttributes = '';
						$.each($moduleData,function($i,$value){
							$datatableAttributes += '<div class="pipeline-item" data-globalid="'+$value.global_attribute_id+'" data-id="'+$value.attribute_id+'"><div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+$value.displayName+'</div> </div> </div></div>';
						});
						$('#DatatableAttribute').html($datatableAttributes);

						var $moduleData=data.datatable_remain_Attributes;
						if($moduleData.length > 0){
							var $datatable_remain_Attributes = '';
							$.each($moduleData,function($i,$value){
								$datatable_remain_Attributes += '<div class="pipeline-item" data-globalid="'+$value.global_attribute_id+'" data-id="'+$value.attribute_id+'"><div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+$value.displayName+'</div> </div> </div></div>';
							});
							$('#datatable_remain_Attributes').html($datatable_remain_Attributes);
						}
					}else{
						var $moduleData=data.datatable_remain_Attributes;
						if($moduleData.length > 0){
							var $datatable_remain_Attributes = '';
							$.each($moduleData,function($i,$value){
								$datatable_remain_Attributes += '<div class="pipeline-item" data-globalid="'+$value.global_attribute_id+'" data-id="'+$value.attribute_id+'"><div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+$value.displayName+'</div> </div> </div></div>';
							});
							$('#DatatableAttribute').html($datatable_remain_Attributes);
							$('#datatable_remain_Attributes').html('');
						}
					}



					var $moduleData=data.formDisplayAttributes;
					if($moduleData.length > 0){
						var $formDisplayAttributes = '';
						$.each($moduleData,function($i,$value){
							$formDisplayAttributes += '<div class="'+$value.attributeClass+' block"><div class="pipeline-item" data-globalid="'+$value.global_attribute_id+'" data-id="'+$value.attribute_id+'"><div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+$value.displayName+'</div> </div> </div></div></div>';
						});
						$('#formDisplayAttribute').html($formDisplayAttributes);
						var d = dragula({
							invalid: function(el, target) {
								return $(el).hasClass('ui-resizable-handle')
							}
						});
						$('#main .row').each(function() {
							d.containers.push(this)
						});
						$('#main .block').resizable({
							grid: COL_WIDTH - GUTTER_WIDTH,
							handles: 'se',
							resize: function(e, ui) {
								if($(this).hasClass('col-md-6')){
									$(this).css('width', '').removeClass(function(index, css) {
										return (css.match (/(^|\s)col-md-\S+/g) || []).join(' ')
									}).addClass('col-md-12');
								}else if($(this).hasClass('col-md-12')){
									$(this).css('width', '').removeClass(function(index, css) {
										return (css.match (/(^|\s)col-md-\S+/g) || []).join(' ')
									}).addClass('col-md-6');
								}
							}
						});
					}


					triggerNext(element);
				}
			});
			return false;
		}else if($('.step-content.active').attr('id') == 'stepContent3'){
			$('.crud-cu-module .modal-body').css('background-color','#fff !important');
			await addInitialSlides();
			$('.permissions .onboarding-slider-w').on('beforeChange', function(event, slick, currentSlide, nextSlide){
	  	  	        //var current_slide = $('.permissions .onboarding-slide.slick-active').index();
	  	  	        var slider_items = $('.permissions .onboarding-slide').length;
	  	  	        var pageNo=nextSlide+1;
	  	  	        if(nextSlide+1 == slider_items){
	  	  	        	addSlides(pageNo, nextSlide);
	  	  	        }
	  	  	    });
			$('#filterBy').change(async function(event){ await addInitialSlides();});
			$('#searchString').keyup(async function(event){ await addInitialSlides();});
			Datatableattribute=[];
			$("#DatatableAttribute .pipeline-item").each(function(){
				Datatableattribute.push($(this).data('id'));
			});
			var allData = JSON.stringify(allData);
			formDisplayAttribute=[];
			$("#formDisplayAttribute .pipeline-item").each(function(){
				formDisplayAttribute.push($(this).data('id'));
			});

			formDisplayAttributeClass=[];
			$("#formDisplayAttribute .pipeline-item").each(function(){
				if($(this).parent('.block').hasClass('col-md-6')){
					formDisplayAttributeClass.push('col-md-6');
				}else if($(this).parent('.block').hasClass('col-md-12')){
					formDisplayAttributeClass.push('col-md-12');
				}
			});

			var formdata = new FormData();
			formdata.append( 'AllDatatableattribute', JSON.stringify(Datatableattribute));
			formdata.append( 'AllformDisplayAttribute', JSON.stringify(formDisplayAttribute));
			formdata.append( 'formDisplayAttributeClass', JSON.stringify(formDisplayAttributeClass));
			formdata.append( 'module_id', $("#crudModule").data('moduleid'));
			var ajaxPath=base_url+'crud/save_datatable_Attribute';
			ajaxSubmit(3,ajaxPath,requestType,formdata,function(response){
				var data = jQuery.parseJSON(response);
				if(data.status=='success'){
					if(data.message != ''){
						customPnotify('success',data.message);
					}
					triggerNext(element);
				}else{
					if(data.status == 'fail'){
						customPnotify('error',data.message);
					}
				}
			});
		}else if($('.step-content.active').attr('id') == 'stepContent4'){
			$('.crud-cu-module .modal-body').css('background-color','#fff !important');
		}

		$('#available_search').val('');
		$('#selected_search').val('');
		$('#datatable_selected_search').val('');
		$('#datatable_remaining_search').val('');
		$('.available_attributes .pipeline-body .pipeline-item').show();
		$('.selected_attributes .pipeline-body .pipeline-item').show();
		$('.datatable_selected_attribute .pipeline-body .pipeline-item').show();
		$('.datatable_remaining_attributes .pipeline-body .pipeline-item').show();

	});
$('#submitForm').on('click', function(event){
	var attribute_id=$(event.target).data('id');
	if(attribute_id === undefined ||  attribute_id === null){
		attribute_id='';
	}
	var global_attribute_id=$(event.target).data('globalid');
	var index=$(event.target).data('index');
	$('input[name="displayName"]').rules("add", {
		required: true,
		messages:{
			required:'Display name is required'
		}
	});
	$('select[name="dataType"]').rules("add", {
		required: true,
		messages:{
			required:'Data type is required'
		}
	});
	$('select[name="dataType"]').change(function(){
		var validator = $("#crudModule").validate();
		if(validator.element('select[name="dataType"]')){
			resetDataTypeValidations();
			if($('select[name="dataType"]').val() == '12'){
				$('input[name="currency"]').rules("add", {
					required: true,
					messages:{
						required:'Currency is required'
					}
				});
				$('input[name="totalLength"]').rules("add", {
					required: true,
					messages:{
						required:'Total length is required'
					}
				});
				$('input[name="noOfDecimals"]').rules("add", {
					required: true,
					messages:{
						required:'Number of decimals is required'
					}
				});
			}else if($('select[name="dataType"]').val() == '3'){
				$('input[name="totalLength"]').rules("add", {
					required: true,
					messages:{
						required:'Total length is required'
					}
				});
				$('input[name="noOfDecimals"]').rules("add", {
					required: true,
					messages:{
						required:'Number of decimals is required'
					}
				});
			}else if($('select[name="dataType"]').val() == '10'){
				$('input[name="source"]').rules("add", {
					required: true,
					messages:{
						required:'Enter Custom Values'
					}
				});
			}
		}
	});
	event.preventDefault();
	if($("#crudModule").validate().form()){
		var formdata = new FormData();
		formdata.append( 'attribute_id', attribute_id);
		formdata.append( 'global_attribute_id', global_attribute_id);
		formdata.append( 'module_id', $("#crudModule").data('moduleid'));
		formdata.append( 'attributeName', $('input[name="attributeName"]').val());
		formdata.append( 'displayName', $('input[name="displayName"]').val());
		formdata.append( 'dataType', $('select[name="dataType"]').val());
		formdata.append( 'autoType', $('select[name="autoType"]').val());
		formdata.append( 'autoFormat', $('input[name="autoFormat"]').val());
		formdata.append( 'currency', $('input[name="currency"]').val());
		formdata.append( 'totalLength', $('input[name="totalLength"]').val());
		formdata.append( 'noOfDecimals', $('input[name="noOfDecimals"]').val());
		formdata.append( 'helpMessage', $('input[name="helpMessage"]').val());
		formdata.append( 'validations', JSON.stringify($('select[id="validations"]').val()));
		formdata.append( 'max_length', $('input[name="max_length"]').val());
		formdata.append( 'min_length', $('input[name="min_length"]').val());
		formdata.append( 'exact_length', $('input[name="exact_length"]').val());
		formdata.append( 'less_than', $('input[name="less_than"]').val());
		formdata.append( 'less_than_equal_to', $('input[name="less_than_equal_to"]').val());
		formdata.append( 'greater_than', $('input[name="greater_than"]').val());
		formdata.append( 'greater_than_equal_to', $('input[name="greater_than_equal_to"]').val());
		formdata.append( 'regex_match', $('input[name="regex_match"]').val());
		formdata.append( 'matches', $('select[name="matches"]').val());
		formdata.append( 'differs', $('select[name="differs"]').val());
		formdata.append( 'is_unique', $('select[name="is_unique"]').val());
		formdata.append( 'in_list', $('input[name="in_list"]').val());
		formdata.append( 'allowed_extensions', $('input[name="allowed_extensions"]').val());
		formdata.append( 'max_width', $('input[name="max_width"]').val());
		formdata.append( 'max_height', $('input[name="max_height"]').val());
		formdata.append( 'max_size', $('input[name="max_size"]').val());
		formdata.append( 'tableReference', $('select[name="tableReference"]').val());
		formdata.append( 'valueReference', $('select[name="valueReference"]').val());
		formdata.append( 'displayReference', $('select[name="displayReference"]').val());
		formdata.append( 'fileSelectionType', $("input[name='fileSelectionType']:checked").val());
		formdata.append( 'sourceType', $("input[name='sourceType']:checked").val());
		formdata.append( 'source', $('input[name="source"]').val());
		formdata.append( 'defaultValue', $('input[name="defaultValue"]').val());
		formdata.append( 'isSortable', $('input[name="isSortable"]').bootstrapSwitch('state'));
		formdata.append( 'isEditable', $('input[name="isEditable"]').bootstrapSwitch('state'));
		formdata.append( 'isSearchable', $('input[name="isSearchable"]').bootstrapSwitch('state'));
		formdata.append( 'thumbHeight', $('input[name="thumbHeight"]').val());
		formdata.append( 'thumbWidth', $('input[name="thumbWidth"]').val());
		formdata.append( 'createThumb', $("input[name='createThumb']:checked").val());
		$.ajax({
			url: '<?php echo base_url(); ?>crud/saveAttribute',
			type: 'POST',
			data: formdata,
			processData: false,
			contentType: false,
		})
		.done(function(response){
			var data=jQuery.parseJSON(response);
			if(data.status=='error'){
				$.each(data.errorfields, function(){
					$.each(this, function(name, value){
						$('[name="'+name+'"]').siblings('label.with-errors').remove();
						$('[name="'+name+'"]').closest('.form-group').removeClass('has-error has-danger');
						$('[name="'+name+'"]').closest('.form-group').addClass('has-error has-danger');
						if(name == 'min_length' || name == 'max_length' || name == 'exact_length' || name == 'less_than' || name == 'less_than_equal_to' || name == 'greater_than' || name == 'greater_than_equal_to' || name == 'regex_match' || name == 'matches' || name == 'differs' || name == 'is_unique' || name == 'in_list' || name == 'max_size' || name == 'max_height' || name == 'max_width' || name == 'allowed_extensions'){
							$('[name="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors col-sm-8 offset-sm-4" style="justify-content:left;padding-left:0px" for="'+name+'">'+value+'</label>');
						}else{
							$('[name="'+name+'"]').after('<label id="'+name+'-error" class="form-text with-errors" for="'+name+'">'+value+'</label>');
						}
					});
				});
				return false;
			}
			else if(data.status=='success'){
				customPnotify('success',data.message);
				$('#crudModule').trigger("reset");
				$('#totalLength').hide();
				$('#noOfDecimals').hide();
				$('#autoType').hide();
				$('#autoFormat').hide();
				$('#selectChoice').hide();
				$('#currency').hide();
				$('#validations').val([]).change();
				$('#validation_definations').hide();
				var definations_divs=$('#validation_definations div.form-group.form-inline');
				$.each(definations_divs, function(index, definations_div) {
					$(definations_div).children('input').val('');
					$(definations_div).children('select').val('');
					$(definations_div).hide();
				});
				$('select[name="valueReference"]').val('');
				$('select[name="displayReference"]').val('');
				$('.selectReference').hide();
				$('#tableReference').hide();
				$('#sourceType').hide();
				$('#source').hide();
				$('#createThumb').hide();
				$('#ThumbConfig').hide();
				$('#FileSelection').hide();
				/*$('#tags-input').typeahead('destroy');*/
				$("#tags-input").tagsinput('removeAll');
				$("#tags-input-upload").tagsinput('removeAll');
				if(data.attributeName != ''){
					if(data.actionType == 'Add'){
						$('.selected_attributes .pipeline-body').append('<div class="pipeline-item" data-globalid="'+data.global_attribute_id+'" data-id="'+data.attribute_id+'"><div class="pi-controls"> <div class="pi-settings os-dropdown-trigger"><i class="os-icon os-icon-ui-46"></i> <div class="os-dropdown"> <div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div> <ul> <li><a href="javascript:void(0);" onclick="editAttribute(event)"><i class="os-icon os-icon-ui-49"></i><span>Edit Record</span></a></li> <li><a href="javascript:void(0);" onclick="deleteItem(event)"><i class="os-icon os-icon-ui-15"></i><span>Remove Item</span></a></li> </ul> </div> </div> </div> <div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+data.attributeName+'</div> </div> </div></div>');
						$('.available_attributes .pipeline-body').append('<div class="pipeline-item" data-globalid="'+data.global_attribute_id+'" data-id=""><div class="pi-controls"> <div class="pi-settings os-dropdown-trigger"><i class="os-icon os-icon-ui-46"></i> <div class="os-dropdown"> <div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div> <ul> <li><a href="javascript:void(0);" onclick="editAttribute(event)"><i class="os-icon os-icon-ui-49"></i><span>Edit Record</span></a></li> <li><a href="javascript:void(0);" onclick="deleteItem(event)"><i class="os-icon os-icon-ui-15"></i><span>Remove Item</span></a></li> </ul> </div> </div> </div> <div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+data.attributeName+'</div> </div> </div></div>');
						$('.os-dropdown-trigger').on('mouseenter', function (){
							$(this).addClass('over');
						});
						$('.os-dropdown-trigger').on('mouseleave', function (){
							$(this).removeClass('over');
						});
					}else if(data.actionType == 'Update'){
						$('.selected_attributes .pipeline-item[data-id="'+attribute_id+'"][data-globalid="'+global_attribute_id+'"] .pi-name').eq(index).text(data.attributeName);
						$('.selected_attributes .pipeline-item[data-id="'+attribute_id+'"][data-globalid="'+global_attribute_id+'"]').eq(index).attr('data-id',data.attribute_id).attr('data-globalid',data.global_attribute_id).data('id',data.attribute_id).data('globalid',data.global_attribute_id);
						$('#add-attribute-btn').click();
					}
				}
			}else if(data.status=='fail'){
				customPnotify('error',data.message);
			}
		});
}
});
$('select[id="validations"]').on('select2:unselect', function (e) {
	var validation = e.params.data.id;
	if(validation != ''){
		$('#'+validation).hide();
		$('[name="'+validation+'"]').val('');
	}
	var validations=$('select[id="validations"]').val();
	if(validations.length > 0){
		var isExists=0;
		$.each(validations, function(index, validation) {
			if(validation == 'min_length' || validation == 'max_length' || validation == 'exact_length' || validation == 'less_than' || validation == 'less_than_equal_to' || validation == 'greater_than' || validation == 'greater_than_equal_to' || validation == 'regex_match' || validation == 'matches' || validation == 'differs' || validation == 'is_unique' || validation == 'in_list' || validation == 'max_size' || validation == 'max_height' || validation == 'max_width' || validation == 'allowed_extensions'){
				isExists=1;
			}
		});
		if(isExists == 0){
			$('#validation_definations').hide();
		}
	}else{
		$('#validation_definations').hide();
	}
});
$('select[id="validations"]').on('select2:select', function (e) {
	var validation = e.params.data.id;
	if(validation != ''){
		if(validation == 'min_length' || validation == 'max_length' || validation == 'exact_length' || validation == 'less_than' || validation == 'less_than_equal_to' || validation == 'greater_than' || validation == 'greater_than_equal_to' || validation == 'regex_match' || validation == 'matches' || validation == 'differs' || validation == 'is_unique' || validation == 'in_list' || validation == 'max_size' || validation == 'max_height' || validation == 'max_width' || validation == 'allowed_extensions'){
			if(validation=='matches' || validation == 'differs' || validation == 'is_unique'){
				var moduleId=$("#crudModule").data('moduleid');
				$.ajax({
					url: base_url+'crud/getAttributesList',
					type: 'POST',
					data: {moduleId: moduleId},
				})
				.done(function(response) {
					var data=$.parseJSON(response);
					var attributesList='<option value="">Select field</option>';
					if(data.length > 0){
						$.each(data, function(index, val) {
							attributesList+='<option value="'+val.attributeName+'">'+val.displayName+'</option>';
						});
					}
					$('select[name="'+validation+'"]').html(attributesList);
				});
			}
			$('#'+validation).show();
			$('#validation_definations').show();
		}
	}else{
		$('#validation_definations').hide();
	}
});
$('select[name="tableReference"]').on('change', function(event){
	changeSelectReference();
});
$('#publish').on('click', function(event){
	event.preventDefault();
	var permissionId=[];
	$(".ui-selected").each(function(){
		permissionId.push($(this).data('permissionid'));
	});
	var selected = [];
	$('#checkboxes input:checked').each(function() {
		selected.push($(this).attr('name'));
	});
	var permissionId = JSON.stringify(permissionId);
	var actiondata = JSON.stringify(selected);
	var filterBy=$('#filterBy').val();
	var formData = new FormData();
	formData.append( 'draft', 0);
	formData.append( 'filterBy', filterBy);
	formData.append( 'permissionId', permissionId);
	formData.append( 'actiondata', actiondata);
	formData.append( 'module_id', $("#crudModule").data('moduleid'));
	$.ajax({
		url: base_url+'crud/addPermissionData',
		type: 'POST',
		data: formData,
		cache: false,
		contentType: false,
		processData: false,
		success: function(result){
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
					var success='success';
					customPnotify(success,data.message);
					$('.crud-cu-module').modal('hide');
					dt.ajax.reload();
				}else{
					if(data.status == 'fail'){
						var error='error';
						customPnotify(error,data.message);
					}
				}
			}
		}
	});
});
$(document).on('click','.selectAll',function(){
	var inputs=$(this).closest('li').siblings().find('input:checkbox');
	var isChecked=false;
	if($(this).is(':checked')){
		isChecked=true;
	}
	$.each(inputs, function(index, input) {
		$(input).prop('checked',isChecked);
	});
});
});
function addAttribute(){
	$('#add-attribute').html('Add Attribute');
	clear_form_elements('#stepContent2');
	$('#add-attribute-btn').hide();
	$('#submitForm').data('id','');
	$('#submitForm').data('globalid','');
	$('#validations').val([]).change();
	$('#validation_definations').hide();
	var definations_divs=$('#validation_definations div.form-group.form-inline');
	$.each(definations_divs, function(index, definations_div) {
		$(definations_div).children('input').val('');
		$(definations_div).children('select').val('');
		$(definations_div).hide();
	});
	$('#FileSelection').hide();
	$('#FileSelection input[name=fileSelectionType][value="1"]').prop('checked', true);
	$('#sourceType').hide();
	$('[name="source"]').val('');
	$('#source').hide();
	$('#createThumb').hide();
	$('#ThumbConfig').hide();
	$('#attributeNameField').removeAttr('readonly');
}
function clear_form_elements(selector){
	$(selector).find(':input').each(function(){
		switch(this.type){
			case 'password':
			case 'text':
			case 'textarea':
			case 'file':
			case 'select-one':
			case 'select-multiple':
			case 'date':
			case 'number':
			case 'tel':
			case 'email':
			$(this).val('');
			break;
			case 'checkbox':
			case 'radio':
			this.checked = false;
			break;
		}
	});
}
function triggerNext(element){
	var prev_trigger = $(element).prev('.step-trigger');
	if (prev_trigger.length && !prev_trigger.hasClass('active') && !prev_trigger.hasClass('complete')) return false;
	var content_id = $(element).attr('href');
	$(element).closest('.step-triggers').find('.step-trigger').removeClass('active');
	$(element).prev('.step-trigger').addClass('complete');
	$(element).addClass('active');
	$('.step-content').removeClass('active');
	$('.step-content'+content_id).addClass('active');
	return false;
}
function removeRule(title){
	$('#validation_rules li[title="'+title+'"] span').click();
	$('#validations').select2('close');
}
function validateForm(){
	

	total=$('input.check-box:checked').length;
	if(total==0) {
		mscAlert("Please select checkbox.");
		return false;
	}
	var listBoxSelection=document.getElementById("listaction").value;
	if(listBoxSelection==0) {
		mscAlert("Please select Action");
		return false;
	}
	if(listBoxSelection==3){
		var text = "You are about to delete CRUD module and its tables, Make sure you take backup before performing this action, Are you sure you want to delete?";
	}else{
		var text = "Are you sure you want to perfom action?";
	}
	

	mscConfirm({
	  title: 'Confirm',
	  subtitle: text,  // default: ''
	  okText: 'Yes',    // default: OK
	  cancelText: 'No', // default: Cancel,
	  onOk: function() {
    	var formData = new FormData($('#myform')[0]);
    	formData.append( 'module_id', $("#crudModule").data('moduleid'));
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
    				dt.ajax.reload();
    				customPnotify('success',data.message);
    				return false;
    			}
    			else
    			{
    				if(data.status == 'fail') {
    					customPnotify('error',data.message);
    				}
    				return false;
    			}
    		}
    	}).fail(function(){
    		customPnotify('error','Oops! 500 Internal Server Error occured try again');
    	});
    	return false;
	   
	  }
	});
	return false;
	
}
function format(d,row){
	var output='<div class="property-single"><div class="property-info-w"><div class="property-info-main">';
	if(d.publish_status == 1){
		output+='<div class="badge badge-success">Published</div>';
	}else{
		output+='<div class="badge badge-red">Draft</div>';
	}
	output+='<h1 style="font-size: 2rem;padding-top: 20px;padding-bottom:20px;"><i class="'+d.moduleIcon+'"></i> '+d.moduleName+'</h1>';
	if(d.moduleDescription !=''){
		output+='<div class="property-features-highlight" style="font-size: .72rem;text-transform: uppercase;font-weight: 500;letter-spacing: 1px;color: #111;font-size: .99rem;margin-top: 20px;">Description</div><div class="property-description">'+d.moduleDescription+'</div>';
	}
	output+='<div class="property-section"> <div class="property-section-header">Attributes</div><div class="property-section-body"> <div class="row attribute_list">';
	$.ajax({
		url: base_url+'crud/viewDetails',
		type: 'POST',
		data:{module_id : d.module_id},
	})
	.done(function(response){
		var data=jQuery.parseJSON(response);
		if(!jQuery.isEmptyObject(data)){
			if(data.attributes.length > 0){
				var attributeHtml='<ul>';
				$.each(data.attributes, function(index, attribute) {
					attributeHtml+='<li><span>'+attribute.displayName+'</span></li>';
				});
				attributeHtml+='</ul>';
				$(row.selector.rows).next('tr:not([class])').find('.attribute_list').html(attributeHtml);
			}
			if(data.datatableAttributes.length > 0){
				var datatableAttributes='';
				datatableAttributes+='<ul>';
				$.each(data.datatable_remain_Attributes, function(index, attribute) {
					datatableAttributes+='<li><span>'+attribute.displayName+'</span></li>';
				});
				datatableAttributes+='</ul>';
				$(row.selector.rows).next('tr:not([class])').find('.datatableAttributes').html(datatableAttributes);
			}
			if(data.formDisplayAttributes.length > 0){
				var formDisplayAttributes='';
				formDisplayAttributes+='<ul>';
				$.each(data.formDisplayAttributes, function(index, attribute) {
					formDisplayAttributes+='<li><span>'+attribute.displayName+'</span></li>';
				});
				formDisplayAttributes+='</ul>';
				$(row.selector.rows).next('tr:not([class])').find('.formDisplayAttributes').html(formDisplayAttributes);
			}
		}
	});
	output+='</div></div><div class="property-section"> <div class="property-section-header">Display Preferences</div><div class="property-section-body"> <div class="row"> <div class="col-md-6"> <h5 style="font-weight: 400;color: #4B72FA;font-size: 19px;padding: 20px;padding-top: 0px;">Table preferences</h5><div class="datatableAttributes"></div> </div><div class="col-md-6"><h5 style="font-weight: 400;color: #4B72FA;font-size: 19px;padding: 20px;padding-top: 0px;">Form Display</h5><div class="formDisplayAttributes"></div></div></div></div></div></div></div></div></div>';
	return output;
}
function showDetails(element){
	$(element).closest('td').siblings('td.details-control').click();
}
function resetAddFormValidations(){
	$('input[name="displayName"]').rules("remove");
	$('select[name="dataType"]').rules("remove");
	$('input[name="currency"]').rules("remove");
	$('input[name="totalLength"]').rules("remove");
	$('input[name="noOfDecimals"]').rules("remove");
}
function resetDataTypeValidations(){
	$('input[name="currency"]').rules("remove");
	$('input[name="totalLength"]').rules("remove");
	$('input[name="noOfDecimals"]').rules("remove");
}
function ajaxSubmit(stepNo,ajaxPath,requestType,datobj,callback){
	$.ajax({
		url: ajaxPath,
		type: requestType,
		data: datobj,
		processData: false,
		contentType: false,
		beforeSend:function(){
			if(stepNo == 1){
				//fake_load();
			}
		},
		success: function(response){
			callback(response);
		}
	}).fail(function(){
		customPnotify('error','Oops! 500 Internal Server Error occured try again');
	});
}
function showHideOptions(dataType){
	$('#autoType').hide();
	$('#autoFormat').hide();
	$('#currency').hide();
	$('#totalLength').hide();
	$('#noOfDecimals').hide();
	$('#selectChoice').hide();
	$('#selectChoice').hide();
	$('#defaultValue').show();
	$('#crudModule input[type="checkbox"]').bootstrapSwitch('disabled',false);
	$('#FileSelection').hide();
	$('#FileSelection input[name=fileSelectionType][value="1"]').prop('checked', true);
	$('.selectReference').hide();
	$('select[name="tableReference"]').val('').change();
	$('#validations').val([]).change();
	$('#validation_definations').hide();
	$('#sourceType').hide();
	$('#source').hide();
	$('#createThumb').hide();
	$('#ThumbConfig').hide();
	var definations_divs=$('#validation_definations div.form-group.form-inline');
	$.each(definations_divs, function(index, definations_div) {
		$(definations_div).children('input').val('');
		$(definations_div).children('select').val('');
		$(definations_div).hide();
	});
	if(dataType==1){
		$("[name='isEditable']").bootstrapSwitch('state',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==2){

		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==3){

		$('#totalLength').show();
		$('#noOfDecimals').show();
	}else if(dataType==4){

	}else if(dataType==5){

	}else if(dataType==6){

		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==7){

		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==8){

	}else if(dataType==9){
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==10){
		$('#sourceType input[name=sourceType][value="1"]').prop('checked', true);
		$('#sourceType').show();
		$('#source').show();
		$('#defaultValue').hide();
		$('#sourceType').show();
	}else if(dataType==11){
		$('.selectReference').show();
		$('#sourceType').show();
		$('#sourceType input[name=sourceType][value="2"]').prop('checked', true);
		$('#tableReference').show();

		$('#selectChoice').show();
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==12){

		$('#totalLength').show();
		$('#noOfDecimals').show();
		$('#currency').show();
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==13){

	}else if(dataType==14){
		$('#FileSelection').show();
		$('#createThumb').show();
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('disabled', true);
		$("[name='isSearchable']").bootstrapSwitch('disabled', true);
	}else if(dataType==15){
		$('.selectReference').show();
		$('#sourceType').show();
		$('#sourceType input[name=sourceType][value="2"]').prop('checked', true);
		$('#tableReference').show();

		$('#selectChoice').show();
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
	}else if(dataType==16){
		$('#sourceType input[name=sourceType][value="1"]').prop('checked', true);
		$('#sourceType').show();
		$('#source').show();
		$('#sourceType').show();
		$("[name='isEditable']").bootstrapSwitch('disabled',true);
		$("[name='isSearchable']").bootstrapSwitch('disabled', true);
		$("[name='isSortable']").bootstrapSwitch('state', true);
	}else if(dataType==17){

		$("[name='isSortable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
		$("[name='isSearchable']").bootstrapSwitch('state', true);
		$("[name='isEditable']").bootstrapSwitch('state', false);
	}
}
function searchAttributes(searchTerm,wrapperDiv){
	$('.'+wrapperDiv+' .pipeline-body .pipeline-item').find('.pi-name:not(:contains("'+$.trim(searchTerm)+'"))').closest('.pipeline-item').hide();
	$('.'+wrapperDiv+' .pipeline-body .pipeline-item').find('.pi-name:contains("'+$.trim(searchTerm)+'")').closest('.pipeline-item').show();
}
function editAttribute(event){
	var attribute_id=$(event.target).closest(".pipeline-item").data('id');
	var global_attribute_id=$(event.target).closest(".pipeline-item").data('globalid');
	if(attribute_id === undefined ||  attribute_id === null){
		attribute_id='';
		var index=$('.selected_attributes .pipeline-item[data-globalid="'+global_attribute_id+'"]').index($(event.target).closest(".pipeline-item"));
	}else{
		var index=$('.selected_attributes .pipeline-item[data-id="'+attribute_id+'"][data-globalid="'+global_attribute_id+'"]').index($(event.target).closest(".pipeline-item"));
	}
	$('#add-attribute').html('Edit Attribute');
	$('#attributeNameField').attr('readonly', 'true');
	$('#add-attribute-btn').show();
	$('#submitForm').data('id',attribute_id);
	$('#submitForm').data('globalid',global_attribute_id);
	$('#submitForm').data('index',index);
	$('#validations').val([]).change();
	$('#validation_definations').hide();
	$('#FileSelection').hide();
	$('#FileSelection input[name=fileSelectionType][value="1"]').prop('checked', true);
	var definations_divs=$('#validation_definations div.form-group.form-inline');
	$.each(definations_divs, function(index, definations_div) {
		$(definations_div).children('input').val('');
		$(definations_div).children('select').val('');
		$(definations_div).hide();
	});
	var module_id = $("#crudModule").data('moduleid');
	$.ajax({
		url: base_url+'crud/getAttributedata',
		type: 'POST',
		data:{
			attribute_id:attribute_id,module_id:module_id,global_attribute_id:global_attribute_id
		},
	})
	.done(function(responce){
		var data=jQuery.parseJSON(responce);
		$('[name*="attributeName"]').val(data.attributeName);
		$('[name*="displayName"]').val(data.displayName);
		$('[name*="dataType"]').val(data.dataType);
		//$('[name*="attributeId"]').val(data.attribute_id);
		if(data.global_attribute_id === undefined || data.global_attribute_id === null){
			$('#submitForm').data('globalid',data.attribute_id);
			$('#submitForm').data('id','');
		}else{
			$('#submitForm').data('globalid',data.global_attribute_id);
			$('#submitForm').data('id',data.attribute_id);
		}
		if(data.isSortable==1){
			$("[name='isSortable']").bootstrapSwitch('state', true);
		}
		else{
			$("[name='isSortable']").bootstrapSwitch('state', false);
		}
		if(data.isEditable==1){
			$("[name='isEditable']").bootstrapSwitch('state', true);
		}
		else{
			$("[name='isEditable']").bootstrapSwitch('state', false);
		}
		if(data.isSearchable==1){
			$("[name='isSearchable']").bootstrapSwitch('state', true);
		}
		else{
			$("[name='isSearchable']").bootstrapSwitch('state', false);
		}
		if(data.dataType==1){
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==2){
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==3 ){
			$('#totalLength').show();
			$('#noOfDecimals').show();
			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('[name*="totalLength"]').val(data.totalLength);
			$('[name*="noOfDecimals"]').val(data.noOfDecimals);
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==4){

			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==5){

			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==6){

			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==7){

			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('[name="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==8){

			$('[name="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==9){

			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==10){

			$('#sourceType').show();
			if(data.sourceType==1){
				$('#sourceType input[name=sourceType][value="1"]').prop('checked', true);
				$('#source').show();
				$('#tags-input').tagsinput('add',data.source);
				$('select[name="valueReference"]').val('');
				$('select[name="displayReference"]').val('');
				$('select[name="tableReference"]').val('');
				$('#defaultValue').hide();
				$('.selectReference').hide();
				$('#tableReference').hide();
			}else{
				$('[name="source"]').val('');
				$('#source').hide();
				$('#sourceType input[name=sourceType][value="2"]').prop('checked', true);
				$('.selectReference').show();
				$('#tableReference').show();
				$('[name*="tableReference"]').val(data.tableReference).change();
				$('[name*="valueReference"]').attr('data-val', data.valueReference);
				$('[name*="displayReference"]').attr('data-val', data.displayReference);
			}
			$('#defaultValue').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
		}else if(data.dataType==11){
			$('.selectReference').show();
			$('#fieldReference').show();
			$('#defaultValue').hide();
			$('#selectChoice').show();
			$('#sourceType').show();
			$('#sourceType input[name=sourceType][value="'+data.sourceType+'"]').prop('checked', true);
			if(data.sourceType==1){
				$('#source').show();
				$('#tags-input').tagsinput('add',data.source);
				$('select[name="valueReference"]').val('');
				$('select[name="displayReference"]').val('');
				$('#tableReference').hide();
				$('.selectReference').hide();
			}
			else{
				$('[name="source"]').val('');
				$('#source').hide();
				$('.selectReference').show();
				$('#tableReference').show();
				$('[name*="tableReference"]').val(data.tableReference);
				$('[name*="valueReference"]').attr('data-val', data.valueReference);
				$('[name*="displayReference"]').attr('data-val', data.displayReference);
			}
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="tableReference"]').val(data.tableReference).change();
			$('[name*="valueReference"]').attr('data-val', data.valueReference);
			$('[name*="displayReference"]').attr('data-val', data.displayReference);
			/*$('[name*="valueReference"]').val(data.valueReference);
			$('[name*="displayReference"]').val(data.displayReference);*/
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('[name*="selectChoice"]').val(data.selectChoice);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			//$('#selectChoice').hide();
			$('#currency').hide();
		}else if(data.dataType==12){

			$('#totalLength').show();
			$('#noOfDecimals').show();
			$('#currency').show();
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('[name*="totalLength"]').val(data.totalLength);
			$('[name*="noOfDecimals"]').val(data.noOfDecimals);
			$('[name*="currency"]').val(data.currency);
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==13){

			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==14){

			$('#FileSelection').show();

			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('#FileSelection input[name=fileSelectionType][value="'+data.fileSelectionType+'"]').prop('checked', true);
			$('#defaultValue').hide();
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#createThumb').show();
			if(data.createThumb==1){
				$('#ThumbConfig').show();
				$('#createThumb input[name=createThumb][value="1"]').prop('checked', true);
				$('[name="thumbHeight"]').val(data.thumbHeight);
				$('[name="thumbWidth"]').val(data.thumbWidth);
			}else{
				$('#createThumb input[name=createThumb][value="0"]').prop('checked', true);
				$('#ThumbConfig').hide();
			}
			$('#sourceType').hide();
			$('#source').hide();

		}else if(data.dataType==15){

			$('#selectChoice').show();
			$('#sourceType').show();
			$('#sourceType input[name=sourceType][value="'+data.sourceType+'"]').prop('checked', true);
			if(data.sourceType==1){
				$('#source').show();
				$('#tags-input').tagsinput('add',data.source);
				$('select[name="valueReference"]').val('');
				$('select[name="displayReference"]').val('');
				$('#tableReference').hide();
				$('.selectReference').hide();
			}
			else{
				$('[name="source"]').val('');
				$('#source').hide();
				$('.selectReference').show();
				$('#tableReference').show();
				$('[name*="tableReference"]').val(data.tableReference);
				$('[name*="valueReference"]').attr('data-val', data.valueReference);
				$('[name*="displayReference"]').attr('data-val', data.displayReference);
			}
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
		}else if(data.dataType==16){
			$('#sourceType').show();
			if(data.sourceType==1){
				$('#sourceType input[name=sourceType][value="1"]').prop('checked', true);
				$('#source').show();
				$('#tags-input').tagsinput('add',data.source);
				$('select[name="valueReference"]').val('');
				$('select[name="displayReference"]').val('');
				$('select[name="tableReference"]').val('');
				$('.selectReference').hide();
				$('#tableReference').hide();
			}else{
				$('[name="source"]').val('');
				$('#source').hide();
				$('#sourceType input[name=sourceType][value="2"]').prop('checked', true);
				$('.selectReference').show();
				$('#tableReference').show();
				$('[name*="tableReference"]').val(data.tableReference).change();
				$('[name*="valueReference"]').attr('data-val', data.valueReference);
				$('[name*="displayReference"]').attr('data-val', data.displayReference);
			}
			$('[name="defaultValue"]').val(data.defaultValue);
			$("[name='isEditable']").bootstrapSwitch('disabled',true);
			$("[name='isSearchable']").bootstrapSwitch('disabled', true);
			$("[name='isSortable']").bootstrapSwitch('state', true);
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
		}else if(data.dataType==17){

			$("[name='isSortable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$("[name='isSearchable']").bootstrapSwitch('state', true);
			$("[name='isEditable']").bootstrapSwitch('state', false);
			$('[name*="helpMessage"]').val(data.helpMessage);
			//$('[name*="source"]').val(data.source).change();
			//$('[name*="field"]').val(data.field);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#totalLength').hide();
			$('#noOfDecimals').hide();
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==18){
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}else if(data.dataType==19){
			$('[name*="helpMessage"]').val(data.helpMessage);
			$('[name*="defaultValue"]').val(data.defaultValue);
			$('#autoType').hide();
			$('#autoFormat').hide();
			$('#selectChoice').hide();
			$('#currency').hide();
			$('#sourceType').hide();
			$('#source').hide();
		}
		$('#validations').empty();
		if(data.validationRules !== undefined && data.validationRules !== null){
			if(data.validationRules.length > 0){
				$('#validation_definations').hide();
				var definations_divs=$('#validation_definations div.form-group.form-inline');
				$.each(definations_divs, function(index, definations_div) {
					$(definations_div).children('input').val('');
					$(definations_div).children('select').val('');
					$(definations_div).hide();
				});
				var validationRules='';
				$.each(data.validationRules, function(index, val) {
					var isSelected=false;
					if(data.attributeValidationRules !== undefined && data.attributeValidationRules !== null){
						$.each(data.attributeValidationRules, function(index, attributeValidationRule) {
							if(attributeValidationRule.rule == val.rule){
								isSelected=true;
								if(val.rule=='allowed_extensions'){
									$('[name="'+val.rule+'"]').tagsinput('add',attributeValidationRule.value);
								}else{
									$('[name="'+val.rule+'"]').val(attributeValidationRule.value);
								}

								$('#validation_definations').show();
								$('#'+val.rule).show();
							}
						});
					}
					var newOption = new Option(val.ruleName, val.rule, false, isSelected);
					$('#validations').append(newOption).trigger('change');
				});
			}
		}
	})
.fail(function() {
	customPnotify('info','Something went wrong, please try again');
})
}
function addNewModule(){
	$('#modalLabel').text('Add Module');
	$('#moduleCode').removeAttr('readonly');
	//$('#attributeNameField').removeAttr('readonly');
	$("#stepContent2 .selected_attributes .pipeline-body").html('');
	$("#stepContent3 .datatable_selected_attribute .pipeline-body").html('');
	$("#stepContent3 .datatable_remain_Attributes .pipeline-body").html('');
	$("#stepContent3 .form_display_attribute #formDisplayAttribute").html('');
	$('.step-content.active').removeClass('active');
	$('.step-trigger.active').removeClass('active');
	$('.step-content[id="stepContent1"]').addClass('active');
	$('.step-trigger[href="#stepContent1"]').addClass('active');
	$('.permissions .onboarding-slider-w').html('');

	$('.crud-cu-module.show-on-load').modal({backdrop: 'static', keyboard: false,show:true});

	//$('.search-cu-module').modal('show');
	$('select[name="dataType"]').val(1).change();
	$('#validations').val([]).change();
	$('#validation_definations').hide();
	var definations_divs=$('#validation_definations div.form-group.form-inline');
	$.each(definations_divs, function(index, definations_div) {
		$(definations_div).children('input').val('');
		$(definations_div).children('select').val('');
		$(definations_div).hide();
	});
}
function openEditForm(module_id){
	$('#modalLabel').text('Edit Module');
	$("#stepContent2 .selected_attributes .pipeline-body").html('');
	$("#stepContent3 .datatable_selected_attribute .pipeline-body").html('');
	$("#stepContent3 .datatable_remain_Attributes .pipeline-body").html('');
	$("#stepContent3 .form_display_attribute #formDisplayAttribute").html('');
	$('select[name="dataType"]').val(1).change();
	$.ajax({
		url: '<?php echo base_url(); ?>crud/getEditFormData',
		type: 'POST',
		data:{
			module_id:module_id
		},
	})
	.done(function(responce){
		var data=jQuery.parseJSON(responce);
		$('#filterBy').val(data.filterBy).change();
		$('[name*="moduleName"]').val(data.moduleName);
		$('[name*="moduleDescription"]').val(data.moduleDescription);
		$('[name*="moduleIcon"]').val(data.moduleIcon);
		$('[name*="moduleCode"]').val(data.moduleCode);
		$('.selected-icon i').removeClass('fip-icon-block').addClass(data.moduleIcon);
		$("#crudModule").data('moduleid',data.module_id);
		$('#moduleCode').attr('readonly', 'true');
		
		var $moduleData=data.attributeElements;
		if($moduleData.length > 0){
			var $attributeElement = '';
			$.each($moduleData,function($i,$value){
				$attributeElement += '<div class="pipeline-item" data-globalid="'+$value.global_attribute_id+'" data-id="'+$value.attribute_id+'"><div class="pi-controls"> <div class="pi-settings os-dropdown-trigger"><i class="os-icon os-icon-ui-46"></i> <div class="os-dropdown"> <div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div> <ul> <li><a href="javascript:void(0);" onclick="editAttribute(event)"><i class="os-icon os-icon-ui-49"></i><span>Edit Record</span></a></li> <li><a href="javascript:void(0);" onclick="deleteItem(event)"><i class="os-icon os-icon-ui-15"></i><span>Remove Item</span></a></li> </ul> </div> </div> </div> <div class="pi-body"> <div class="pi-info"> <div class="h6 pi-name">'+$value.displayName+'</div> </div> </div></div>';
			});
			$('.selected_attributes .pipeline-body').html($attributeElement);
			$('.os-dropdown-trigger').on('mouseenter', function (){
				$(this).addClass('over');
			});
			$('.os-dropdown-trigger').on('mouseleave', function (){
				$(this).removeClass('over');
			});
		}
		$('#crudModule').attr('action','<?php echo base_url(); ?>crud/addEdit/'+module_id);
		$('#crudModule').data( "moduleid", module_id );
		$('.step-content.active').removeClass('active');
		$('.step-trigger.active').removeClass('active');
		$('.step-content[id="stepContent1"]').addClass('active');
		$('.step-trigger[href="#stepContent1"]').addClass('active');
		$('.crud-cu-module.show-on-load').modal({backdrop: 'static', keyboard: false,show:true});
	})
	.fail(function(){
		customPnotify('info','Something went wrong, please try again');
	})
}
function deleteModule(module_id){
	mscConfirm({
	  title: 'Confirm',
	  subtitle: "You are about to delete CRUD module and its tables, Make sure you take backup before performing this action, Are you sure you want to delete?",  // default: ''
	  okText: 'Yes',    // default: OK
	  cancelText: 'No', // default: Cancel,
	  onOk: function() {
    	var formData = new FormData($('#myform')[0]);
    	formData.append( 'module_id', module_id);
    	$.ajax({
    		url: base_url+'crud/moduleDelete',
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
    				dt.ajax.reload();
    				customPnotify('success',data.message);
    				return false;
    			}
    			else
    			{
    				if(data.status == 'fail') {
    					customPnotify('error',data.message);
    				}
    				return false;
    			}
    		}
    	}).fail(function(){
    		customPnotify('error','Oops! 500 Internal Server Error occured try again');
    	});
    	return false;
	   
	  }
	});
	return false;
}
function deleteItem(event){
	var attribute_id=$(event.target).closest(".pipeline-item").data('id');
	if(attribute_id === undefined ||  attribute_id === null){
		attribute_id='';
	}
	var global_attribute_id=$(event.target).closest(".pipeline-item").data('globalid');
	if(attribute_id != ''){
		$.ajax({
			url: base_url+'crud/deleteAttribute',
			type: 'POST',
			data:{
				attribute_id:attribute_id,global_attribute_id:global_attribute_id
			},
			success: function(result) {
				var data = jQuery.parseJSON(result);
				if(data.status=='success'){
					$(event.target).closest(".pipeline-item").remove();
					customPnotify('success',data.message);
				}else{
					customPnotify('error',data.message);
				}
			}
		});
	}else{
		$(event.target).closest(".pipeline-item").remove();
	}

	var form_attribute_id=$('#submitForm').data('id');
	if(form_attribute_id === undefined ||  form_attribute_id === null){
		form_attribute_id='';
	}
	var form_global_attribute_id=$('#submitForm').data('globalid');

	if(attribute_id==form_attribute_id && form_global_attribute_id==global_attribute_id){
		//reset form
		addAttribute();
	}

}
function getSourceData(){
	$.ajax({
		url: base_url+'crud/getSourceData',
		type: 'POST',
	})
	.done(function(response) {
		var data=$.parseJSON(response);
		if(data.source.length > 0){
			var options='<option value="">Select Source</option>';
			$.each(data.source, function(index, val) {
				options+='<option value="'+val.table_name+'">'+val.table_name+'</option>';
			});
			$('select[name="tableReference"]').html(options);
		}
	}).fail(function() {
		customPnotify('fail','Something went wrong please try again.');
	});
}
function getSliderSettings(){
	return {
		dots: false,
		infinite: false,
		adaptiveHeight: true,
		slidesToShow: 1,
		slidesToScroll: 1,
		responsive:true,
		nextArrow: '<button class="slick-next slick-arrow" aria-label="Next" type="button" style="" aria-disabled="false"></button>',
		prevArrow: '<button class="slick-prev slick-arrow" aria-label="Previous" type="button" aria-disabled="false" style=""></button>'
	}
}
async function addInitialSlides(){
	if ($('.permissions .onboarding-slider-w').hasClass('slick-initialized')){
		$('.permissions .onboarding-slider-w').slick('unslick');
	}
	$('.permissions .onboarding-slider-w').html('');
	addSlides(0,0);
	setTimeout(function(){
		addSlides(1,0);
	}, 2000);
	if($('.permissions .onboarding-slider-w').length){
		$('.permissions .onboarding-slider-w').slick(getSliderSettings());
		$('.permissions').on('shown.bs.modal', function (e){
			$('.permissions .onboarding-slider-w').slick('setPosition');
		});
	}
}
function addSlides(pageNo,goTo){
	var module_id=$("#crudModule").data('moduleid');
	var searchString=$('#searchString').val();
	var filterBy=$('#filterBy').val();
	$.ajax({
		url: base_url+'crud/fetchUsers/'+pageNo,
		type: 'POST',
		data:{'pageNo':pageNo,'searchString': searchString,'filterBy':filterBy,'module_id':module_id}
	})
	.done(function(response){
		var response=$.parseJSON(response);
		if(response.length > 0){
			var html='<div class="onboarding-slide"><div class="onboarding-content" style="background-color: #F2F4F8"><div class="element-box-tp"><div class="inline-profile-tiles"><div class="row">'
			$.each(response, function(index, res){
				html+='<div class="col-md-3"> <div class="activity-boxes-w"> <div class="activity-box-w">';
				if(res.isSelected==1){
					html+='<div class="activity-box ui-selected"  data-permissionid="'+res.permissionid+'">';
				}else{
					html+='<div class="activity-box" data-permissionid="'+res.permissionid+'">';
				}
				html+='<div class="activity-avatar">';
				html+='<div class="top-icon top-settings os-dropdown-trigger os-dropdown-position-right" style="position: absolute;right: 15px;top: 12px;" class="pull-right"><i class="os-icon os-icon-ui-46"></i><div class="os-dropdown" id="checkboxes"><div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div><ul>';
				if(res.AllCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="selectAll" name="select_all'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Select All</span></li>';
				}
				else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="selectAll" name="select_all'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Select All</span></li>';
				}
				if(res.addCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="add" name="add'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Add</span></li>';
				}else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="add" name="add'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Add</span></li>';
				}
				if(res.editCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="edit" name="edit'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Edit</span></li>';
				}else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="edit" name="edit'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Edit</span></li>';
				}
				if(res.deleteCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="delete" name="delete'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Delete</span></li>';
				}else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="delete" name="delete'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Delete</span></li>';
				}
				if(res.activeCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="active" name="active'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Active</span></li>';
				}else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="active" name="active'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Active</span></li>';
				}
				if(res.deactiveCheck==1){
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" checked class="deactive" name="deactive'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Deactive</span></li>';
				}else{
					html+='<li><div class="pretty p-icon p-curve"><input type="checkbox" class="deactive" name="deactive'+res.permissionid+'"><div class="state p-success"><i class="icon fa fa-check"></i><label></label></div></div> <span> Deactive</span></li>';
				}
				html+='</ul></div></div>';
				html+='<img alt="" src="'+base_url+'assets/img/'+res.avatar+'"></div><div class="activity-info text-left" > <strong class="activity-title">'+res.name+'</strong>';
				if(res.email !== undefined &&  res.role !== null){
					html+='<div class="activity-role">'+res.email+'</div>';
				}
				html+='</div></div></div></div></div>';
			});
html+='</div></div></div></div></div>';
if ($('.permissions .onboarding-slider-w').hasClass('slick-initialized')){
	$('.permissions .onboarding-slider-w').slick('unslick');
}
$('.permissions .onboarding-slider-w').append(html);
$('.os-dropdown-trigger').on('mouseenter', function (){
	$(this).addClass('over');
});
$('.os-dropdown-trigger').on('mouseleave', function (){
	$(this).removeClass('over');
});
$(".activity-box-w").bind("mousedown", function(e){
	e.metaKey = true;
}).selectable({
	cancel: ".os-dropdown",
	selected: function( event, ui ) {
		$('.os-dropdown-trigger.over').removeClass('over');
		$(event.target).find('.os-dropdown-trigger').addClass('over');
	}
});
$('.permissions .onboarding-slider-w').slick(getSliderSettings());
if(goTo != 0){
	$('.permissions .onboarding-slider-w').slick('slickGoTo', goTo , true);
}
}else{
	if(goTo == 0){
		var slider_items = $('.permissions .onboarding-slide').length;
		if(slider_items == 0){
			$('.permissions .onboarding-slider-w').html('<div style="text-align: center;padding: 50px;background-color: #F2F4F8" class="load-more-tickets"><span>No Data</span></div>');
		}
	}
}
});
}
function saveDraft(element){
	var draft=element;
	var permissionId=[];
	$(".ui-selected").each(function(){
		permissionId.push($(this).data('permissionid'));
	});
	var selected = [];
	$('#checkboxes input:checked').each(function() {
		selected.push($(this).attr('name'));
	});
	var permissionId = JSON.stringify(permissionId);
	var actiondata = JSON.stringify(selected);
	var filterBy=$('#filterBy').val();
	var formData = new FormData();
	formData.append( 'draft', draft);
	formData.append( 'filterBy', filterBy);
	formData.append( 'permissionId', permissionId);
	formData.append( 'actiondata', actiondata);
	formData.append( 'module_id', $("#crudModule").data('moduleid'));
	$.ajax({
		url: base_url+'crud/addPermissionData',
		type: 'POST',
		data: formData,
		cache: false,
		contentType: false,
		processData: false,
		success: function(result){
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
					var success='success';
					customPnotify(success,data.message);
					$('.crud-cu-module').modal('hide');
					dt.ajax.reload();
				}else{
					if(data.status == 'fail'){
						var error='error';
						customPnotify(error,data.message);
					}
				}
			}
		}
	});
}
function fake_load(){
	var cur_value = 1,
	progress;
		// Make a loader.
		var loader = new PNotify({
			title: "Creating series of tubes",
			text: '<div class="progress progress-striped active" style="margin:0">\
			<div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0">\
			<span class="sr-only">0%</span>\
			</div>\
			</div>',
        //icon: 'fa fa-moon-o fa-spin',
        icon: 'fa fa-cog fa-spin',
        hide: false,
        buttons:{
        	closer: false,
        	sticker: false
        },
        history:{
        	history: false
        },
        before_open: function(notice){
        	progress = notice.get().find("div.progress-bar");
        	progress.width(cur_value+"%").attr("aria-valuenow", cur_value).find("span").html(cur_value+"%");
            // Pretend to do something.
            var timer = setInterval(function(){
            	if (cur_value == 1){
            		loader.update({
            			title: "Connected to server",
            			icon: "fa fa-circle-o-notch fa-spin",
            			type:"info"
            		});
            	}
            	if (cur_value == 20){
            		loader.update({
            			title: "Saving form data",
            			icon: "fa fa-refresh fa-spin",
            			type:"info"
            		});
            	}
            	if (cur_value == 40){
            		loader.update({
            			title: "Creating tables",
            			icon: "fa fa-refresh fa-spin",
            			type:"info"
            		});
            	}
            	if (cur_value == 60){
            		loader.update({
            			title: "Generating code",
            			icon: "fa fa-refresh fa-spin",
            			type:"info"
            		});
            	}
            	if (cur_value == 90){
            		loader.update({
            			title: "Preparing new module",
            			icon: "fa fa-spinner fa-spin",
            			type: 'success',
            		});
            	}
            	if (cur_value >= 100){
                    // Remove the interval.
                    window.clearInterval(timer);
                    loader.remove();
                    return;
                }
                cur_value += 1;
                progress.width(cur_value+"%").attr("aria-valuenow", cur_value).find("span").html(cur_value+"%");
            }, 200);
        }
    });
	}
	function publishDraft(module_id)
	{
		mscConfirm({
		  title: 'Confirm',
		  subtitle: "Are you sure you want to publish module?",  // default: ''
		  okText: 'Yes',    // default: OK
		  cancelText: 'No', // default: Cancel,
		  onOk: function() {
		  	$.ajax({
		  		url: '<?php echo base_url(); ?>crud/publishDraft',
		  		type: 'POST',
		  		data: {module_id:module_id},
		  	})
		  	.done(function(result) {
		  		var data=jQuery.parseJSON(result);
		  		if(data.status=='success'){
		  			var success='success';
		  			customPnotify(success,data.message);
		  			$('.crud-cu-module').modal('hide');
		  			dt.ajax.reload();
		  		}else{
		  			if(data.status == 'fail'){
		  				var error='error';
		  				customPnotify(error,data.message);
		  			}
		  		}
		  	})
		  	.fail(function() {
		  		customPnotify('error','Oops! 500 Internal Server Error occured try again');
		  		return false;
		  	});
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
	function changeSelectReference(){
		var table_name=$('select[name="tableReference"]').val();
		if(table_name != ''){
			$.ajax({
				url: base_url+'crud/getFieldList',
				type: 'POST',
				data:{table_name:table_name}
			})
			.done(function(response) {
				var data=$.parseJSON(response);
				if(data.fields.length > 0){
					var value_options='<option value="">Select field</option>';
					var display_options='<option value="">Select field</option>';
					$.each(data.fields, function(index, val) {
						if(val != 'status' && val != 'created' && val != 'id'){
							display_options+='<option value="'+val+'">'+val+'</option>';
						}
						if(val != 'status' && val != 'created'){
							value_options+='<option value="'+val+'">'+val+'</option>';
						}
					});
					$('select[name="valueReference"]').html(value_options);
					var valueReference=$('select[name="valueReference"]').attr('data-val');
					if(valueReference != ''){
						$('select[name="valueReference"]').val(valueReference);
						$('select[name="valueReference"]').removeAttr('data-val');
					}
					$('select[name="displayReference"]').html(display_options);
					var displayReference=$('select[name="displayReference"]').attr('data-val');
					if(displayReference != ''){
						$('select[name="displayReference"]').val(displayReference);
						$('select[name="displayReference"]').removeAttr('data-val');
					}
					$('#fieldReference').show();
				}
			});
		}else{
			$('select[name="valueReference"]').val('');
			$('select[name="displayReference"]').val('');
			$('#fieldReference').hide();
		}
	}
	function changeCaseFirstLetter(params) {
		if(typeof params === 'string') {
			return params.charAt(0).toLowerCase() + params.slice(1);
		}
		return null;
	}
</script>