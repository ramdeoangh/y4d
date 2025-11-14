<div class="auth-box-w wider">
    <div class="logo-w"><a href="<?php echo base_url();?>"><img alt="" src="<?php echo base_url();?>assets/img/logo.png"></a></div>
    <h4 class="auth-header">Reset Password</h4>
    <form action="<?php echo base_url();?>auth/resetpassword" class="resetpassword" method="post">
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for=""> Password</label>
                    <input class="form-control" placeholder="Password" type="password" id="password" name="password">
                    <div class="pre-icon os-icon os-icon-fingerprint"></div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="">Confirm Password</label>
                    <input class="form-control" placeholder="Password" type="password" name="conf_password">
                </div>
            </div>
        </div>
        <div class="buttons-w">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>