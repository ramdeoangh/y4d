            <?php
            $setting = $this->modelbasic->getValues('settings', 'Variable,Value', array(), 'result_array');
            if (!empty($setting)) {
            	$newsetting = array();
            	foreach ($setting as $key => $value) {
            		$newsetting[$value['Variable']] = $value['Value'];
            	}
            }
            $topbarcolor = str_replace('color-', '', $newsetting['top-bar-color']);
            ?>
            <div class="top-bar color-scheme-<?php echo $topbarcolor; ?> <?php if ($newsetting['top-bar-visibility'] == 'no') {echo 'd-none';}?>">
                <div class="logo-w" style="padding: 0px 20px">
                    <a class="logo" href="<?php echo base_url(); ?>">
                        <img src="<?php echo base_url(); ?>assets/img/logo.png" style="height: 50px">
                    </a>
                </div>
                <div class="top-menu-controls">
                    <div class="logged-user-w">
                        <div class="logged-user-i">
                            <div class="avatar-w"><img alt="" src="<?php echo base_url(); ?>assets/img/avatar1.jpg"></div>
                            <div class="logged-user-menu color-style-bright">
                                <div class="logged-user-avatar-info">
                                    <div class="avatar-w"><img alt="" src="<?php echo base_url(); ?>assets/img/avatar1.jpg"></div>
                                    <div class="logged-user-info-w">
                                            <div class="logged-user-name"><?php echo $this->session->userdata('name'); ?></div>
                                            <div class="logged-user-role">Administrator</div>
                                    </div>
                                </div>
                                <div class="bg-icon"><i class="os-icon os-icon-wallet-loaded"></i></div>
                                <ul>
                                    <li><a href="<?php echo base_url(); ?>auth/logout"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>