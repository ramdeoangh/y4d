<div class="auth-box-w wider">
    <div class="logo-w"><a href="<?php echo base_url();?>"><img alt="" src="<?php echo base_url();?>assets/img/logo.png"></a></div>
    <h4 class="auth-header">Forgot Password</h4>
    <form action="<?php echo base_url();?>auth/forgotpassword" class="forgotpassword" method="post">
        <div class="form-group">
            <label for=""> Email address</label>
            <input class="form-control" placeholder="Enter email" name="email" type="text">
            <div class="pre-icon os-icon os-icon-email-2-at2"></div>
        </div>

        <div class="buttons-w">
            <button type="submit" class="btn btn-primary ladda-button">Send reset link</button>
        </div>
    </form>
</div>