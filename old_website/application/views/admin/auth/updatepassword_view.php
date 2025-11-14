<!-- Main content -->
<div class="content-wrapper">

	<!-- Content area -->
	<div class="content pb-20">

		<!-- Form with validation -->
		<form action="<?php echo base_url();?>auth/updatepassword" class="updatepassword" method="post">
			<div class="panel panel-body login-form">
				<div class="text-center">
					<div class="icon-object border-slate-300 text-slate-300"><img src="<?php echo base_url();?>assets/images/favicon.png" width="50"></div>
					<h5 class="content-group">Update <small class="display-block">Your password</small></h5>
				</div>

				<div class="form-group has-feedback has-feedback-left">
					<input type="password" class="form-control" placeholder="Current password" name="cur_password">
					<div class="form-control-feedback">
						<i class="icon-lock2 text-muted"></i>
					</div>
				</div>

				<div class="form-group has-feedback has-feedback-left">
					<input type="password" class="form-control" id="password" placeholder="New password" name="password">
					<div class="form-control-feedback">
						<i class="icon-lock2 text-muted"></i>
					</div>
				</div>

				<div class="form-group has-feedback has-feedback-left">
					<input type="password" class="form-control" placeholder="Confirm password" name="conf_password">
					<div class="form-control-feedback">
						<i class="icon-lock2 text-muted"></i>
					</div>
				</div>



				<div class="form-group">
					<button type="submit" class="btn bg-pink-400 btn-block">Save <i class="icon-arrow-right14 position-right"></i></button>
				</div>
			</div>
		</form>
		<!-- /form with validation -->

	</div>
	<!-- /content area -->

</div>
<!-- /main content -->
