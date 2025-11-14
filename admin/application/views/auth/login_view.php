<div class="auth-box-w" style="margin-right:0px">
    <div class="logo-w"><a href="<?php echo base_url();?>"><img alt="" src="<?php echo base_url();?>assets/img/logo.png" style="width:250px"></a></div>
    <h5 class="auth-header">Login to your account</h5>
    <form id="loginModule" action="<?php echo base_url();?>auth" class="form-validate" method="post">
        <div class="form-group">
            <label for="">Email</label>
            <input class="form-control" placeholder="Email" name="email" type="text">
            <div class="pre-icon os-icon os-icon-user-male-circle"></div>
        </div>
        <!-- <div class="form-group">
            <label for="">Login ID</label>
            <input class="form-control" placeholder="Login ID" name="LoginId" type="text">
            <div class="pre-icon os-icon os-icon-user-male-circle"></div>
        </div> -->
        <div class="form-group">
            <label for="">Password</label>
            <input class="form-control" placeholder="Password" name="password" type="password">
            <div class="pre-icon os-icon os-icon-fingerprint"></div>
        </div>
        <!-- <div class="form-group login-options">
            <div class="row">
                <div class="col-sm-6 text-right">
                    <a href="<?php echo base_url();?>auth/forgotpassword">Forgot password?</a>
                </div>
            </div>
        </div> -->
        <div class="buttons-w">
            <button class="btn btn-primary ladda-button">Login</button>
            <div class="form-check-inline">
                <!--   <label class="form-check-label">
                    <input class="form-check-input" type="checkbox">Remember Me</label> -->
            </div>
        </div>
    </form>
</div>