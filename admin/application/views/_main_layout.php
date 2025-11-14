<?php 
$this->load->view('common/page_head');
if (isset($subview) && $subview != 'auth/login_view' && $subview != 'auth/resetpassword_view' && $subview != 'auth/forgotpassword_view' && $subview != 'auth/updatepassword_view') {
	$this->load->view('common/header');
}
if (isset($subview) && $subview != 'auth/login_view' && $subview != 'auth/resetpassword_view' && $subview != 'auth/forgotpassword_view' && $subview != 'auth/updatepassword_view') { ?>
	<div class="layout-w">
		<?php $this->load->view('common/navigation'); ?>
		<div class="content-w">
			<?php 
			$this->load->view($subview);
			$this->load->view('common/floating_elements'); ?>
		</div>
	</div>
	<?php
} else {
	$this->load->view($subview);
}
$this->load->view('common/page_tail');?>