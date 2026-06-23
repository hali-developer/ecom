<link rel="stylesheet" href="<?= ASSETS ?>assets/style/login.css">

<section class="section-box container">
    <div class="login-form">
        <h3>Create an account</h3>
        <p>Access to all features. No credit card required.</p>
         <?php echo $this->session->flashdata('errors'); ?>
        <?php $form_data = $this->session->flashdata('form_data'); ?>
        <div class="register-wrapper">
            <form class="form-register" method="post" action="<?= base_url(SIGNUP_SLUG); ?>">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input class="form-control" name="name"  value="<?= $form_data['name']??''?>" required type="text" placeholder="Steven job">
                </div>
    
                <div class="form-group">
                    <label>Email *</label>
                    <input class="form-control" name="email" value="<?= $form_data['email']??''?>" required type="email" placeholder="stevenjob@gmail.com">
                </div>
    
                <div class="form-group">
                    <label>Password *</label>
                    <input class="form-control" name="password" required type="password" placeholder="******************">
                </div>
    
                <div class="form-group">
                    <label>Re-Password *</label>
                    <input class="form-control" name="confirm_password" required type="password" placeholder="******************">
                </div>
    
                <div class="checkbox-forget">
                    <div class="form-group">
                        <label class="checkbox">
                            <input class="checkagree" type="checkbox">
                            By clicking Register button, you agree our terms and policy.
                        </label>
                    </div>
                </div>
    
                <div class="form-group">
                    <button type="submit" class="btn__secondary">Sign Up</button>
                </div>
    
                <div class="new-account">
                    <span>Already have an account?</span>
                    <a href="<?= base_url(LOGIN_SLUG); ?>">Sign In</a>
                </div>
            </form>
            <div class="img-box">
                <img src="<?= ASSETS ?>assets/images/about-img.webp" alt="Ecom" width="543" height="349">
            </div>
        </div>
    </div>
</section>