<?php
	$this->load->view('admin/common/page_head');
	if(isset($subview) && $subview != 'admin/auth/login_view' && $subview != 'admin/auth/register_view' && $subview != 'admin/auth/resetpassword_view' && $subview != 'admin/auth/forgotpassword_view' && $subview != 'admin/auth/updatepassword_view')
	{
		$this->load->view('admin/common/header');
	}
?>

	<?php
	 	if(isset($subview) && $subview != 'admin/auth/login_view' && $subview != 'admin/auth/register_view' && $subview != 'admin/auth/resetpassword_view' && $subview != 'admin/auth/forgotpassword_view' && $subview != 'admin/auth/updatepassword_view')
	 	{
	?>
	<div class="layout-w">
		<?php
			$this->load->view('admin/common/navigation');
		?>
		<div class="content-w">
			<?php
				$this->load->view($subview);
				$this->load->view('admin/common/floating_elements');
			?>
		</div>
	</div>
	<?php
		}
		else
		{
			$this->load->view($subview);
		}
	?>
<?php $this->load->view('admin/common/page_tail');?>