<style type="text/css">
  .tz-lma{
    background: #d7d7d7 none repeat scroll 0 0;
  }
</style>
<?php $setting = $this->modelbasic->getValues('settings', 'Variable,Value', array(), 'result_array');
if (!empty($setting)) {
	$newsetting = array();
	foreach ($setting as $key => $value) {
		$newsetting[$value['Variable']] = $value['Value'];
	}
}
if ($newsetting['menu-position'] == 'top') {
	$menuPosition = 'menu-position-top';
} else {
	$menuPosition = 'menu-position-side menu-side-' . $newsetting['menu-position'];
}
$submenucolor = $newsetting['sub-menu-color'];
$menucolor = $newsetting['menu-color'];
if ($newsetting['menu-color'] == 'color-dark') {
	$selected = 'dark';
	$colorstyle = 'default';
} elseif ($newsetting['menu-color'] == 'color-bright') {
	$selected = 'bright';
	$colorstyle = 'bright';
} elseif ($newsetting['menu-color'] == 'color-light') {
	$selected = 'light';
	$colorstyle = 'default';
} else {
	$selected = 'dark';
	$colorstyle = 'transparent';
}
if ($newsetting['menu-style'] == 'box') {
	$selectedStyle = 'style="display:none;"';
	$selectedStyleBox = '';
} else {
	$selectedStyle = '';
	$selectedStyleBox = 'style="display:none;"';
}
$class = 'menu-w selected-menu-' . $selected . ' menu-has-selected-link menu-activated-on-hover color-scheme-' . $selected . ' color-style-' . $colorstyle . ' sub-menu-' . $submenucolor . ' ' . $menuPosition . ' menu-layout-' . $newsetting['menu-style'] . ' sub-menu-style-over';
?>
<div class="menu-mobile menu-activated-on-click color-scheme-<?php echo $menucolor; ?>">
  	<div class="mm-logo-buttons-w" style="padding: 5px 10px;">
  		<a class="mm-logo" href="<?php echo base_url(); ?>">
  			<img style="width:100px" src="<?php echo base_url(); ?>assets/img/logo.png">
  		</a>
		<div class="mm-buttons">
			<div class="content-panel-open">
				<div class="os-icon os-icon-grid-circles"></div>
			</div>
			<div class="mobile-menu-trigger">
				<div class="os-icon os-icon-hamburger-menu-1"></div>
			</div>
		</div>
  	</div>
  	<div class="menu-and-user">
      	<div class="logged-user-w">
          	<div class="avatar-w"><img alt="" src="<?php echo base_url(); ?>assets/img/avatar1.jpg"></div>
          	<div class="logged-user-info-w">
				<div class="logged-user-name"><?php echo $this->session->userdata('name'); ?></div>
				<div class="logged-user-role">Administrator</div>
          	</div>
      	</div>
      	<ul class="main-menu" style="padding:0px">
        	<li <?php if ($this->uri->segment(1) == 'dashboard') {echo 'class="active"';}?>>
          		<a href="<?php echo base_url(); ?>dashboard">
            		<div class="icon-w" style="padding-right:0px">
                		<div class="fa fa-dashboard"></div>
            		</div>
            		<span style="padding-right:0px;">Dashboard</span>
          		</a>
        	</li>
        	<?php 
        	$navMenu = $this->modelbasic->getValues('crud_module','*',array('status' => 1,'publish_status'=>1),'','','',array('MenuOrder','ASC'),'','','','','','module_id',array(3,4,5,6,7,8,9,10,11,12,13,14,15,16,18,17,19))->result_array();
			if (!empty($navMenu)) {
				foreach ($navMenu as $value) {
					if (is_having_permission($permissionname = '', $value['module_id'])) { ?>
						<li <?php if ($this->uri->segment(1) == lcfirst($value['moduleCode'])) {echo 'class="active"';}?>>
							<a href="<?php echo base_url(); ?><?php echo lcfirst($value['moduleCode']); ?>">
								<div class="icon-w" style="padding-right:0px">
									<div class="<?php echo $value['moduleIcon'] ?>"></div>
								</div>
								<span style="padding-right:0px;"><?php echo $value['moduleName']; ?></span>
							</a>
						</li>
						<?php
					}
				}
			} ?>
      	</ul>
  	</div>
</div>
<div class="<?php echo $class; ?>" <?php echo $selectedStyle; ?>>
  	<ul class="main-menu" style="padding:0px">
      	<!-- <li <?php if ($this->uri->segment(1) == 'crud') {echo 'class="active"';}?>>
	        <a href="<?php echo base_url(); ?>crud">
	          	<div class="icon-w" style="padding-right:0px">
	              	<div class="fa fa-dashboard"></div>
	          	</div>
	          	<span style="padding-right:0px;?>">Crud</span>
	        </a>
      	</li> -->
      	<li <?php if ($this->uri->segment(1) == 'dashboard') {echo 'class="active"';}?>>
	        <a href="<?php echo base_url(); ?>dashboard">
	          	<div class="icon-w" style="padding-right:0px">
	              	<div class="fa fa-dashboard"></div>
	          	</div>
	          	<span style="padding-right:0px;?>">Dashboard</span>
	        </a>
      	</li>
      	<?php
		if (!empty($navMenu)) {
			foreach ($navMenu as $value) {
				if (is_having_permission($permissionname = '', $value['module_id'])) { ?>
            		<li <?php if ($this->uri->segment(1) == lcfirst($value['moduleCode'])) {echo 'class="active"';}?>>
              			<a href="<?php echo base_url(); ?><?php echo lcfirst($value['moduleCode']); ?>">
                			<div class="icon-w" style="padding-right:0px">
                    			<div class="<?php echo $value['moduleIcon'] ?>"></div>
                			</div>
                			<span style="padding-right:0px;"><?php echo $value['moduleName'] ?></span>
              			</a>
            		</li>
            		<?php
				}
			}
		}?>
  	</ul>
</div>