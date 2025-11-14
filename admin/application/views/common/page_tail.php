			<div class="display-type"></div>
		</div>
		<script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/popper.js/dist/umd/popper.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/moment/moment.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/chart.js/dist/Chart.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/jquery-bar-rating/dist/jquery.barrating.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/ckeditor/ckeditor.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-validator/dist/validator.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/editable-table/mindmup-editabletable.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
		<script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/tether/dist/js/tether.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/util.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/alert.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/button.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/carousel.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/collapse.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/dropdown.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/modal.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/tab.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/tooltip.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/popover.js"></script>
		<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-switch/js/bootstrap-switch.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/spin.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/ladda.min.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/demo_customizer.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/main.js"></script>
		<script src="<?php echo base_url(); ?>assets/js/instant-page.js"></script>
		<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/pnotify.custom.min.js"></script>
		<?php
		if (isset($subview) && $subview != '') {
			$subviewPathArray = explode('/', $subview);
			if (!empty($subviewPathArray)) {
				if (isset($subviewPathArray[0]) && $subviewPathArray[0] != '') {
					$subviewPathArray[0] = strtolower($subviewPathArray[0]);
					$this->load->view($subviewPathArray[0] . '/js_view');
				}
			}
		}
		if ($this->session->flashdata('error') != '') { ?>
			<script>
				$(document).ready(function() {
					customPnotify('error','<?php echo $this->session->flashdata("error"); ?>');
				});
			</script>
			<?php
		} 
		if ($this->session->flashdata('success') != '') { ?>
			<script>
				$(document).ready(function() {
					customPnotify('success','<?php echo $this->session->flashdata("success"); ?>');
				});
			</script>
			<?php
		} ?>
		<script type="text/javascript">
			$(document).ready(function() {
				<?php
				$setting = $this->modelbasic->getValues('settings', 'Variable,Value', array(), 'result_array');
				if (!empty($setting)) {
					$newsetting = array();
					foreach ($setting as $key => $value) {
						$newsetting[$value['Variable']] = $value['Value'];
					} ?>
					/*$('.menu-position-selector').val('<?php echo $newsetting['menu-position']; ?>').change();
					$('.menu-layout-selector').val('<?php echo $newsetting['menu-style']; ?>').change();
					$('.with-image-selector').val('<?php echo $newsetting['with-image']; ?>').change();
					$('.sub-menu-style-selector').val('<?php echo $newsetting['sub-menu-style']; ?>').change();
					$('.full-screen-selector').val('<?php echo $newsetting['full-screen']; ?>').change();
					$('.top-bar-visibility-selector').val('<?php echo $newsetting['top-bar-visibility']; ?>').change();
					$('.top-bar-above-menu-selector').val('<?php echo $newsetting['top-bar-above-menu']; ?>').change();
					$('.menu-color-selector <?php echo '.' . $newsetting['menu-color']; ?>').click();
					$('#subMenucolor <?php echo '.' . $newsetting['sub-menu-color']; ?>').click();
					$('#topBarColor <?php echo '.' . $newsetting['top-bar-color']; ?>').click();*/
					<?php if ($newsetting['toggle-class'] == 'on') { ?>
						$("#changecolor").click();
						<?php
					}
				}?>
			});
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
			function checkvalue(){
				var t = $('#changecolor').hasClass('on');
				if(t==1){
					var data={'toggle-class':'off'}
				}else{
					var data={'toggle-class':'on'}
				}
				$.ajax({
				    url: base_url+'dashboard/saveSettings',
				    type: 'POST',
				    data: data,
				})
				.done(function() {
				    console.log("success");
				});
			}
			$.fn.modal.Constructor.prototype.enforceFocus = function() {
     			modal_this = this
				$(document).on('focusin.modal', function (e) {
					if (modal_this.$element[0] !== e.target && !modal_this.$element.has(e.target).length
					&& !$(e.target.parentNode).hasClass('cke_dialog_ui_input_select')
					&& !$(e.target.parentNode).hasClass('cke_dialog_ui_input_textarea')
					&& !$(e.target.parentNode).hasClass('cke_dialog_ui_input_text')) {
						modal_this.$element.focus()
					}
				})
			};
		</script>
	</body>
</html>