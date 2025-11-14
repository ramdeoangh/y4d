<link href="<?php echo base_url();?>assets/admin/bower_components/dragula.js/dist/dragula.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-switch/3.3.4/css/bootstrap3/bootstrap-switch.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/admin/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/admin/bower_components/select2/dist/css/select2.min.css" rel="stylesheet">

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
}
.curd-cu-module .step-contents .step-content{
	padding: 0px !important;
}
.curd-cu-module .select2-container{
	display: block !important;
}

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
	border-top: 2px solid #047bf8;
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

.bootstrap-switch .bootstrap-switch-handle-off, .bootstrap-switch .bootstrap-switch-handle-on, .bootstrap-switch .bootstrap-switch-label{
	padding: 4px;
	font-size:13px;
	line-height: 17px;
}
a[data-toggle="tooltip"]{
	text-decoration: none;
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

.available_attributes .pipeline-body, .selected_attributes .pipeline-body{
	height: 1000px;
	overflow-x: hidden;
	overflow-y: auto;
}
.preview-images-zone {
    width: 100%;
    border: 1px solid #ddd;
    min-height: 180px;
    /* display: flex; */
    padding: 5px 5px 0px 5px;
    position: relative;
    overflow:auto;
}
.preview-images-zone > .preview-image:first-child {
    height: 185px;
    width: 185px;
    position: relative;
    margin-right: 5px;
}
.preview-images-zone > .preview-image {
    height: 90px;
    width: 90px;
    position: relative;
    margin-right: 5px;
    float: left;
    margin-bottom: 5px;
}
.preview-images-zone > .preview-image > .image-zone {
    width: 100%;
    height: 100%;
}
.preview-images-zone > .preview-image > .image-zone > img {
    width: 100%;
    height: 100%;
}
.preview-images-zone > .preview-image > .tools-edit-image {
    position: absolute;
    z-index: 100;
    color: #fff;
    bottom: 0;
    width: 100%;
    text-align: center;
    margin-bottom: 10px;
    display: none;
}
.preview-images-zone > .preview-image > .image-cancel {
    font-size: 18px;
    position: absolute;
    top: 0;
    right: 0;
    font-weight: bold;
    margin-right: 10px;
    cursor: pointer;
    display: none;
    z-index: 100;
}
.preview-image:hover > .image-zone {
    cursor: move;
    opacity: .5;
}
.preview-image:hover > .tools-edit-image,
.preview-image:hover > .image-cancel {
    display: block;
}
.ui-sortable-helper {
    width: 90px !important;
    height: 90px !important;
}

.container {
    padding-top: 50px;
}


</style>