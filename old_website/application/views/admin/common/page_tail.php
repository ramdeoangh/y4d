	<div class="display-type"></div>
</div>
<!-- Core JS files -->
<script src="<?php echo base_url();?>assets/admin/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/popper.js/dist/umd/popper.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/moment/moment.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/chart.js/dist/Chart.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/select2/dist/js/select2.full.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/jquery-bar-rating/dist/jquery.barrating.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/ckeditor/ckeditor.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap-validator/dist/validator.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/dropzone/dist/dropzone.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/editable-table/mindmup-editabletable.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/tether/dist/js/tether.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/slick-carousel/slick/slick.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/util.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/alert.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/button.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/carousel.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/collapse.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/dropdown.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/modal.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/tab.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/tooltip.js"></script>
<script src="<?php echo base_url();?>assets/admin/bower_components/bootstrap/js/dist/popover.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/ladda.min.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/demo_customizer.js"></script>
<script src="<?php echo base_url();?>assets/admin/js/main.js"></script>
<!-- /core JS files -->
<?php
if(isset($subview) && $subview != '')
{
  $subviewPathArray=explode('/',$subview);

  if(!empty($subviewPathArray))
  {
    if(isset($subviewPathArray[1]) && $subviewPathArray[1] != '')
    {
     	$this->load->view('admin/'.$subviewPathArray[1].'/js_view');
    }
  }
}

if($this->session->flashdata('error') != '')
{
?>
<script>
	$(document).ready(function() {
		new PNotify({
			addclass: 'alert alert-styled-left',
			type: 'error',
		    text: '<?php echo $this->session->flashdata("error");?>',
		    buttons: {
		        closer_hover: false
		    }
		});
	});
</script>
<?php
}
?>
</body>
</html>