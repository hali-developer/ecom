<link rel="stylesheet" href="<?= ASSETS ?>assets/style/login.css">

<section class="section-box container">
    <div class="login-form">
        <h3>Member Login</h3>
        <p>Welcome back!</p>
        <?php echo $this->session->flashdata('errors'); ?>
        <?php $form_data = $this->session->flashdata('form_data'); ?>
        <form class="form-register" method="post" action="<?= base_url(LOGIN_SLUG); ?>">
            <div class="form-group">
                <label>Email*</label>
                <input class="form-control" type="email" value="<?= $form_data['email']??''?>" required name="email" placeholder="stevenjob@gmail.com">
            </div>

            <div class="form-group">
                <label>Password *</label>
                <input class="form-control" name="password" required type="password" placeholder="******************">
            </div>

            <div class="checkbox-forget">
                <div class="form-group">
                    <label class="checkbox" for="remember-checkbox">
                        <input class="checkagree" type="checkbox" id="remember-checkbox">Remember me
                    </label>
                </div>
                <div>
                    <div class="form-group">
                        <a class="forget-password" href="#">Forgot your password?</a>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn__secondary">Sign In</button>
            </div>

            <div class="new-account">
                <span>Have not an account?</span>
                <a href="<?= base_url(SIGNUP_SLUG); ?>">Sign Up</a>
            </div>
        </form>
    </div>
</section>