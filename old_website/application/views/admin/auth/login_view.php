<div class="auth-box-w">
    <div class="logo-w"><a href="<?php echo base_url();?>"><img alt="" src="<?php echo base_url();?>assets/admin/img/logo-big.png"></a></div>
    <h5 class="auth-header">Login to your account</h5>
   <form id="loginModule" action="<?php echo base_url();?>admin/auth" class="form-validate" method="post">
        <div class="form-group">
            <label for="">Email</label>
            <input class="form-control" placeholder="Email"  name="email" type="text">
            <div class="pre-icon os-icon os-icon-user-male-circle"></div>
        </div>
        <div class="form-group">
            <label for="">Password</label>
            <input class="form-control" placeholder="Password" name="password" type="password">
            <div class="pre-icon os-icon os-icon-fingerprint"></div>
        </div>
        <div class="buttons-w">
            <button class="btn btn-primary">Login</button>
            <div class="form-check-inline">
              <!--   <label class="form-check-label">
                    <input class="form-check-input" type="checkbox">Remember Me</label> -->
            </div>
        </div>
    </form>
</div>