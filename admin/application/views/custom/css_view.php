<link href="<?php echo '<?php echo base_url();?>';?>assets/jqueryui/jquery-ui.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?php echo '<?php echo base_url();?>';?>assets/icon_fonts_assets/iconpicker/jquery.fonticonpicker.min.css" />
<!-- Data table button plugin -->
<link href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css" rel="stylesheet">
<!-- End of data table button plugin-->
<!-- Data table row group plugin-->
<link href="https://cdn.datatables.net/rowgroup/1.0.3/css/rowGroup.bootstrap4.min.css" rel="stylesheet">
<link href="<?php echo '<?php echo base_url();?>';?>assets/css/fileinput.min.css" rel="stylesheet">
<link href="<?php echo '<?php echo base_url();?>';?>assets/css/theme.min.css" rel="stylesheet">
<link href="<?php echo '<?php echo base_url();?>';?>assets/css/croppie.css" rel="stylesheet">
<link href="<?php echo '<?php echo base_url();?>';?>assets/css/timepicki.css" rel="stylesheet">
<style type="text/css" media="screen">
	.bootstrap-switch .bootstrap-switch-handle-off, .bootstrap-switch .bootstrap-switch-handle-on, .bootstrap-switch .bootstrap-switch-label{
		padding: 4px;
		font-size:13px;
		line-height: 17px;
	}
	body .daterangepicker{
		min-width: auto !important;
	}
	.dataTables_wrapper .row:first-child{
		border-bottom: medium none !important;
	}

	.all-wrapper table.dataTable {
	    border-collapse: separate !important;
	}

	.dataTables_wrapper .row:last-child{
		border-top:medium none !important;
	}

	.dataTables_paginate .pagination li {
	    font-size: 13px;
	    margin-left: 20px;
	    margin-right: 10px;
	}

	div.dataTables_wrapper div.dataTables_info {
	    color: rgba(0, 0, 0, 0.5);
	    font-size: 13px;
	    font-weight: 400 !important;
	    padding-top: 0;
	    white-space: nowrap;
	}
	.dataTables_paginate .pagination li.active a {
		color: #777;
	}
	table.dataTable tr.group td .lighter{
		color: #fff;
	}
	table.dataTable tr.group td{
		background-color: #777;
	}
	.theme-explorer-fa .explorer-caption{
		word-wrap:break-word
	}
	.file-drop-zone{
		margin: 0;
	}
	.file-drop-zone .table-bordered{
		table-layout:fixed;
	    width:100%;
	}
	.croppie-container .cr-image{
		position: relative !important;
	}
	.modal {
	  overflow-y:auto;
	}
	#upload_users .validation-error-label{
		color: red;
		font-size: 14px;
	}
	table#excel-data-tables tbody td {
	    word-break: break-word;
	    vertical-align: top;
	    font-size: 14px !important;
	    padding: 0.5rem;
	}
	table#excel-data-tables td:first-child{
		border-left: 5px solid #24b314;
	}
	table#excel-data-tables tr.row-danger td{
	    border-top: 1px solid red;
	    border-bottom: 1px solid red;
	}

	table#excel-data-tables tr.row-danger td:last-child {
	    border-right: 1px solid palevioletred;
	}
	.table.table-padded tr.row-danger td:first-child, .table.table-padded tr.row-danger td:last-child{
		border-radius: 0px;
	}
	table#excel-data-tables tr.row-danger td:first-child{
		border-left: 5px solid #e65252;
	}
	.property-single .property-info-w .property-info-main .property-features-highlight {
	  border-top: 0px !important;
	  padding: 5px 0 !important;
	}
	.property-single .property-info-w .property-section .property-section-header {
	  border-top: 0px !important;
	  padding: 5px 0 !important;
	}
	.tooltip-inner ul{
		padding-top: 10px;
	    padding-left: 15px;
	    margin-bottom: 7px;
	}
	<?php echo '.'.strtolower($moduleName);?>-title-label{
		min-width: 270px;
	}
	/*.dataTable .pretty .state label:after, .pretty .state label:before{
		width: calc(0.9em + 2px) !important;
	}*/
</style>