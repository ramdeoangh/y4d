<style type="text/css">
  .tz-lma 
  {
    background: #d7d7d7 none repeat scroll 0 0;
   
  }
</style>

<div class="menu-mobile menu-activated-on-click color-scheme-light">
  <div class="mm-logo-buttons-w">
    <a class="logo" href="<?php echo base_url();?>">
        <img style="width: 70%" src="<?php echo base_url();?>assets/admin/img/logo.png">
    </a>
      <div class="mm-buttons">
          <div class="mobile-menu-trigger">
              <div class="os-icon os-icon-hamburger-menu-1"></div>
          </div>
      </div>
  </div>
  <div class="menu-and-user">
      <div class="logged-user-w">
          <div class="avatar-w"><img alt="" src="<?php echo base_url();?>assets/admin/img/favicon.png"></div>
          <div class="logged-user-info-w">
              <div class="logged-user-name">Y4d Foundation</div>
              <div class="logged-user-role">Administrator</div>
          </div>
      </div>

      <ul class="main-menu">
          <li <?php if($this->uri->segment('2') == 'users'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/users">
                  <div class="icon-w">
                      <div class="os-icon os-icon-users"></div>
                  </div><span>Admin User</span></a>
          </li>
          <li <?php if($this->uri->segment('2') == 'events'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/events">
                  <div class="icon-w">
                      <div class="os-icon os-icon-layout"></div>
                  </div><span>Events</span></a>
          </li>
          
          <li <?php if($this->uri->segment('2') == 'causes'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/causes">
                  <div class="icon-w">
                      <div class="os-icon os-icon-package"></div>
                  </div><span>Causes</span></a>
          </li>

          <li <?php if($this->uri->segment('2') == 'donation'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/donation">
                  <div class="icon-w">
                      <div class="os-icon os-icon-file-text"></div>
                  </div><span>Donation</span></a>
          </li>

          <li <?php if($this->uri->segment('2') == 'partner'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/partner">
                  <div class="icon-w">
                      <div class="os-icon os-icon-life-buoy"></div>
                  </div><span>Partner</span></a>
          </li>

          <li <?php if($this->uri->segment('2') == 'mediatalk'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/mediatalk">
                  <div class="icon-w">
                      <div class="os-icon os-icon-mail"></div>
                  </div><span>Mediatalk</span></a>
          </li>

          <li <?php if($this->uri->segment('2') == 'testimonials'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/testimonials">
                  <div class="icon-w">
                      <div class="os-icon os-icon-zap"></div>
                  </div><span>Testimonials</span></a>
          </li>

          <li <?php if($this->uri->segment('2') == 'advisors'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/advisors">
                  <div class="icon-w">
                      <div class="os-icon os-icon-layers"></div>
                  </div><span>Advisors</span></a>
          </li>

         <!--  <li <?php if($this->uri->segment('2') == 'contact'){ echo 'class="tz-lma"';}?>>
             <a href="<?php echo base_url();?>admin/contact">
                  <div class="icon-w">
                      <div class="os-icon os-icon-phone"></div>
                  </div><span>Contact</span></a>
          </li> -->

          <li class="has-sub-menu">
              <a href="#">
                  <div class="icon-w">
                      <div class="os-icon os-icon-phone"></div>
                  </div><span>Contact</span></a>
              <ul class="sub-menu">
                  <li><a href="<?php echo base_url();?>admin/volunteer">Volunteer</a></li>
                  <li><a href="<?php echo base_url();?>admin/contact">Enquiry</a></li>
              </ul>
          </li>

          <li class="has-sub-menu">
              <a href="#">
                  <div class="icon-w">
                      <div class="os-icon os-icon-edit-32"></div>
                  </div><span>Beneficiary</span></a>
              <ul class="sub-menu">
                  <li><a href="<?php echo base_url();?>admin/beneficiary_credentials">Beneficiary user</a></li>
                  <li><a href="<?php echo base_url();?>admin/beneficiarydetails">Beneficiary Details</a></li>
              </ul>
          </li>

      </ul>
  </div>
</div>

<div class="menu-w selected-menu-color-light menu-activated-on-hover color-scheme-light color-style-default sub-menu-color-dark menu-position-top menu-layout-compact sub-menu-style-inside">
  <h1 class="menu-page-header">Page Header</h1>
  <ul class="main-menu">
      <li class="sub-header"><span>Layouts</span></li>
     
      <li <?php if($this->uri->segment('2') == 'users'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/users">
              <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
              </div>
              <span>Admin User</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'events'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/events">
              <div class="icon-w">
                  <div class="os-icon os-icon-layout"></div>
              </div><span>Events</span></a>
      </li>
   
      <li <?php if($this->uri->segment('2') == 'causes'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/causes">
              <div class="icon-w">
                  <div class="os-icon os-icon-package"></div>
              </div><span>Causes</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'gallery'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/gallery">
              <div class="icon-w">
                  <div class="os-icon os-icon-file-text"></div>
              </div><span>Gallery</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'partner'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/partner">
              <div class="icon-w">
                  <div class="os-icon os-icon-life-buoy"></div>
              </div><span>Partner</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'donation'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/donation">
              <div class="icon-w">
                  <div class="os-icon os-icon-layers"></div>
              </div><span>Donation</span></a>
      </li>
      <li <?php if($this->uri->segment('2') == 'mediatalk'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/mediatalk">
              <div class="icon-w">
                  <div class="os-icon os-icon-zap"></div>
              </div><span>Mediatalk</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'testimonials'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/testimonials">
              <div class="icon-w">
                  <div class="os-icon os-icon-layers"></div>
              </div><span>Testimonial</span></a>
      </li>

      <li <?php if($this->uri->segment('2') == 'advisors'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/advisors">
              <div class="icon-w">
                  <div class="os-icon os-icon-grid"></div>
              </div><span>Advisors</span></a>
      </li>

     <!--  <li <?php if($this->uri->segment('2') == 'contact'){ echo 'class="tz-lma"';}?>>
          <a href="<?php echo base_url();?>admin/contact">
              <div class="icon-w">
                  <div class="os-icon os-icon-phone"></div>
              </div><span>Contact</span></a>
      </li> -->
      <li <?php if($this->uri->segment('2') == 'contact' || $this->uri->segment('2') == 'volunteer'){ echo 'class="tz-lma"';}?>>
          <div class="logged-user-w" style="position: relative; top: 5px;height: 52px">
              <div class="logged-user-i">
                  
                    <a href="<?php echo base_url();?>admin/contact">
                       <span style="color: #3e4b5b;padding-left: 3px;"><i style="color: #0073ff" class="os-icon os-icon-users"></i> &nbsp;&nbsp;Enquiry</span></a>
                  
                  <div class="logged-user-menu color-style-bright">
                      <ul>
                          <li><a href="<?php echo base_url();?>admin/volunteer"><i class="os-icon os-icon-users"></i><span>Become Volunteer</span></a></li>
                          <li><a href="<?php echo base_url();?>admin/contact"><i class="os-icon os-icon-users"></i><span>Enquiry</span></a></li>
                      </ul>
                  </div>
              </div>
          </div>
      </li>
      <li <?php if($this->uri->segment('2') == 'beneficiary_credentials' || $this->uri->segment('2') == 'beneficiarydetails'){ echo 'class="tz-lma"';}?>>
          <div class="logged-user-w" style="position: relative; top: 5px;height: 52px">
              <div class="logged-user-i">
                  
                    <a href="<?php echo base_url();?>admin/beneficiary_credentials">
                       <span style="color: #3e4b5b;padding-left: 3px;"><i style="color: #0073ff" class="os-icon os-icon-users"></i> &nbsp;&nbsp;Beneficiary</span></a>
                  
                  <div class="logged-user-menu color-style-bright">
                      <ul>
                          <li><a href="<?php echo base_url();?>admin/beneficiary_credentials"><i class="os-icon os-icon-users"></i><span>Beneficiary User</span></a></li>
                          <li><a href="<?php echo base_url();?>admin/beneficiarydetails"><i class="os-icon os-icon-users"></i><span>Beneficiary Details</span></a></li>
                      </ul>
                  </div>
              </div>
          </div>
      </li>
  </ul>
</div>