<link href="<?php echo base_url(); ?>assets/bower_components/dragula.js/dist/dragula.min.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets/jqueryui/jquery-ui.min.css" rel="stylesheet">
<link href="<?php echo base_url(); ?>assets/css/bootstrap-tagsinput.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/icon_fonts_assets/iconpicker/jquery.fonticonpicker.min.css" />
<!-- Data table button plugin -->
<link href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css" rel="stylesheet">
<!-- End of data table button plugin-->
<!-- Data table row group plugin-->
<link href="https://cdn.datatables.net/rowgroup/1.0.3/css/rowGroup.bootstrap4.min.css" rel="stylesheet">
<!--End of data table row group plugin-->
<style type="text/css" media="screen">
.pipeline.white{
	box-shadow: 0 2px 13px 0 rgba(16, 37, 133, 0.1);
	-ms-box-shadow: 0 2px 13px 0 rgba(16, 37, 133, 0.1);
	-webkit-box-shadow: 0 2px 13px 0 rgba(16, 37, 133, 0.1);
	-moz-box-shadow: 0 2px 13px 0 rgba(16, 37, 133, 0.1);
	padding: 20px 15px;
}
.curd-cu-module .step-contents .step-content{
	padding: 0px !important;
}
.curd-cu-module .select2-container{
	display: block !important;
}
/* .slick-list{
    overflow: visible;
} */
.curd-cu-module .form-buttons-w{
	border-top: medium none;
    margin-top: 0;
    padding-bottom: 1rem;
    padding-top: 1rem;
}

.curd-cu-module .step-triggers .step-trigger{
	padding-bottom: 0.5rem;
}
.curd-cu-module .step-triggers .step-trigger::before{
	background-color: #24b314;
	height: 3px;
}
.pipeline-body .form-control-sm{
	margin-bottom: 15px;
	padding: 0.7rem;
}
.pipeline.white.lined-primary{
	border-top: 2px solid #148484;
	border-radius: 4px;
}
.pipeline.white.lined-grey{
	border-top: 2px solid #777;
}
.pipeline.white.lined-purple{
	border-top: 2px solid #777;
}
.pipeline-header .pipeline-name{
	letter-spacing: 1px;
	text-align: center;
}

.pipeline-item .pi-body .pi-name {
    margin-bottom: 8px;
    margin-top: 5px;
}
.pipeline-item .pi-controls {
    top: 18px;
}
.pipeline-item{
	box-shadow: 0 2px 5px 0 rgba(16, 37, 133, 0.1);
	-webkit-box-shadow: 0 2px 5px 0 rgba(16, 37, 133, 0.1);
	-ms-box-shadow: 0 2px 5px 0 rgba(16, 37, 133, 0.1);
	-moz-box-shadow: 0 2px 5px 0 rgba(16, 37, 133, 0.1);
}
.bootstrap-switch .bootstrap-switch-handle-off, .bootstrap-switch .bootstrap-switch-handle-on, .bootstrap-switch .bootstrap-switch-label{
	padding: 4px;
	font-size:13px;
	line-height: 17px;
}

/* a[data-toggle="tooltip"]{
	text-decoration: none;
} */

.dataTables_wrapper .row:first-child{
	border-bottom: medium none !important;
}

.all-wrapper table.dataTable {
    border-collapse: separate !important;
}

.dataTables_wrapper .row:last-child{
	border-top:medium none !important;
}

#crud_table_paginate .pagination li {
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
#crud_table_paginate .pagination li.active a {
	color: #777;
}
table.dataTable tr.group td .lighter{
	color: #fff;
}
table.dataTable tr.group td{
	background-color: #777;
}

.available_attributes .pipeline-item .pi-controls{
	display: none;
}

.selected_attributes .pipeline-item .pi-controls{
	display: block;
}

.available_attributes .pipeline-body, .selected_attributes .pipeline-body, .view_selected_attribute .pipeline-body,.view_remaining_attributes .pipeline-body,.datatable_selected_attribute .pipeline-body,.datatable_remaining_attributes .pipeline-body{
	overflow-x: hidden;
	overflow-y: auto;
	height: 600px;
}

.icons-selector .selector{
	height: 38px;
}

.fip-bootstrap.icons-selector .selected-icon, .fip-bootstrap.icons-selector .selector-button {
    border: 2px solid #dde2ec;
}
.has-danger .fip-bootstrap.icons-selector .selected-icon, .has-danger .fip-bootstrap.icons-selector .selector-button{
	border-color: #e65252 !important;
}
.fip-bootstrap.icons-selector .selected-icon{
	border-right: none !important;
}
.icons-selector .selected-icon i {
    line-height: 38px !important;
}
/* fontIconPicker Bootstrap Theme {@link https://github.com/micc83/fontIconPicker} */
.fip-bootstrap.icons-selector{font-size:16px}.fip-bootstrap.icons-selector .selector{border:0 none;background-color:#fff;width:102px}.fip-bootstrap.icons-selector .selector-button{background-color:#fff;border:2px solid #ccc;border-radius:0 4px 4px 0;background-image:-webkit-linear-gradient(to bottom,#fff 0,#e0e0e0 100%);background-image:-moz-linear-gradient(to bottom,#fff 0,#e0e0e0 100%);background-image:-o-linear-gradient(to bottom,#fff 0,#e0e0e0 100%);background-image:linear-gradient(to bottom,#fff 0,#e0e0e0 100%);-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box;width:41px;background-repeat:repeat-x}.fip-bootstrap.icons-selector .selector-button:hover{background-color:#e0e0e0;background-position:0 -15px}.fip-bootstrap.icons-selector .selector-button:active{-webkit-box-shadow:0 3px 5px rgba(0,0,0,.125)inset;-moz-box-shadow:0 3px 5px rgba(0,0,0,.125)inset;box-shadow:0 3px 5px rgba(0,0,0,.125)inset}.fip-bootstrap.icons-selector .selector-button:hover i{color:#999}.fip-bootstrap.icons-selector .selector-button i{color:#aaa;text-shadow:0 1px 0 #FFF}.fip-bootstrap.icons-selector .selected-icon{border:2px solid #ccc;border-right:0 none;background-color:#fff;border-radius:4px 0 0 4px;-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box}.fip-bootstrap.icons-selector .selected-icon i{color:#404040}.fip-bootstrap.icons-selector .selector-popup{-moz-box-shadow:0 6px 12px rgba(0,0,0,.176);-webkit-box-shadow:0 6px 12px rgba(0,0,0,.176);box-shadow:0 6px 12px rgba(0,0,0,.176);border:1px solid rgba(0,0,0,.15);border-radius:4px;background-color:#fff}.fip-bootstrap.icons-selector .selector-category select,.fip-bootstrap.icons-selector .selector-search input[type=text]{border:1px solid #ccc;color:#555;-moz-box-shadow:none;-webkit-box-shadow:none;box-shadow:none;outline:0;border-radius:4px}.fip-bootstrap.icons-selector .selector-category select:focus,.fip-bootstrap.icons-selector .selector-search input[type=text]:focus{border-color:#66AFE9;-webkit-box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6);-moz-box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6);box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6)}.fip-bootstrap.icons-selector input::-webkit-input-placeholder{color:#aaa}.fip-bootstrap.icons-selector input:-moz-placeholder{color:#aaa}.fip-bootstrap.icons-selector input::-moz-placeholder{color:#aaa}.fip-bootstrap.icons-selector input:-ms-input-placeholder{color:#aaa!important}.fip-bootstrap.icons-selector .selector-search i{color:#aaa}.fip-bootstrap.icons-selector .fip-icons-container{background-color:#fff;border:1px solid #ccc;border-radius:4px}.fip-bootstrap.icons-selector .fip-icons-container .loading{color:#ddd}.fip-bootstrap.icons-selector .fip-box{border:1px solid #ccc;border-radius:2px;background-color:#eee}.fip-bootstrap.icons-selector .fip-box:hover{background-color:#fff;border-color:#66AFE9;-webkit-box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6);-moz-box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6);box-shadow:0 1px 1px rgba(0,0,0,.075)inset,0 0 8px rgba(102,175,233,.6);font-size:1.6em;text-shadow:0 0 1px #fff}.fip-bootstrap.icons-selector .selector-footer,.fip-bootstrap.icons-selector .selector-footer i{color:#428BCA}.fip-bootstrap.icons-selector .selector-arrows i:hover{color:#2A6496}.fip-bootstrap.icons-selector span.current-icon,.fip-bootstrap.icons-selector span.current-icon:hover{background-color:#428BCA;color:#fff;border:1px solid #428BCA}.fip-bootstrap.icons-selector span.current-icon i,.fip-bootstrap.icons-selector span.current-icon:hover i{color:#fff}.fip-bootstrap.icons-selector .icons-picker-error i:before{color:#ccc}.fip-bootstrap.icons-selector .fip-box,.fip-bootstrap.icons-selector .selector-category select,.fip-bootstrap.icons-selector .selector-search input[type=text]{-webkit-transition:all 300ms ease-in-out;-moz-transition:all 300ms ease-in-out;-ms-transition:all 300ms ease-in-out;-o-transition:all 300ms ease-in-out;transition:all 300ms ease-in-out}

.permissions .onboarding-slide .onboarding-content{
	padding-bottom: 40px;
}
.step-triggers .step-trigger.complete:before {
    right: auto;
}
.step-triggers .step-trigger.active:before {
    right: 0px !important;
}
.pipeline-header{
	margin-bottom: 15px;
}
.search-control{
	margin-bottom: 15px;
	padding: 0.7rem;
}
.pipeline-body .pipeline-item:last-child{
	margin-bottom: 150px !important;
}
.property-single .property-info-w .property-section .property-section-body{
	padding: 20px 0px;
}
#validation_definations{
	margin-top: -18px;padding-top: 15px;border: 2px dashed #ddd;padding-right: 20px;margin-bottom: 15px;display:none;
}
.trash-rule{
	position:absolute;right: 32px;color: red;cursor: pointer;padding: 7px 2px;background: #f2f4f8;border: 1px solid #f2f4f8;
}
.has-danger .trash-rule{
	margin-top: -11px;
}

.step-triggers{
	background: #fff;
	padding-top: 20px;
}
.crud-cu-module .modal-body .step-contents{
	padding: 0rem 2rem;
}
.crud-cu-module .modal-body{
	padding: 0 0 1rem 0;
}
.permissions .onboarding-slide .onboarding-content{
	padding-bottom: 140px;
}

#main .block { height: 56px;min-height: 56px;max-height: 56px; border: 1px #177BF6 solid;margin-bottom: 10px;padding: 0px;border-radius: 5px;}
#main .pipeline-item{
	margin-bottom: 0px;
}
.twitter-typeahead { display:initial !important; }
.bootstrap-tagsinput {line-height:40px;display:block !important;}
.bootstrap-tagsinput .tag {background:#09F;padding:5px;border-radius:4px;}
.tt-hint {top:2px !important;}
.tt-input{vertical-align:baseline !important;}
.typeahead { border: 1px solid #CCCCCC;border-radius: 4px;padding: 8px 12px;width: 300px;font-size:1.5em;}
.tt-menu { width:300px; }
span.twitter-typeahead .tt-suggestion {padding: 10px 20px;	border-bottom:#CCC 1px solid;cursor:pointer;}
span.twitter-typeahead .tt-suggestion:last-child { border-bottom:0px; }
.demo-label {font-size:1.5em;color: #686868;font-weight: 500;}
.bgcolor {max-width: 440px;height: 200px;background-color: #c3e8cb;padding: 40px 70px;border-radius:4px;margin:20px 0px;}
.tag.label.label-info {
    padding: 2px 4px 7px 9px;
}
</style>