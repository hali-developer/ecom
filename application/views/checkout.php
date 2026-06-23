<link rel="stylesheet" href="<?= ASSETS ?>assets/style/checkout.css">

<div class="checkout container">
    <div class="wrapper">
        <form method="post" action="<?= base_url('ajax/place_order'); ?>" class="left-col">
            <div class="checkout-form">
                <div class="title-login">
                    <h5>Contact information</h5>
                    <?php 
                    if(empty($auth_user)){ ?>
                    <div class="account-login">
                        <span>Already have an account?</span>
                        <a href="<?= base_url(LOGIN_SLUG); ?>" aria-label="login">Login</a>
                    </div>
                    <?php } ?>
                </div>
                <?php echo $this->session->flashdata('errors'); ?>
                <?php $form_data = $this->session->flashdata('form_data'); ?>
                <input type="text" required name="email" value="<?= $form_data['email']?? $auth_user->UserEmail??'' ?>" placeholder="Email*">
                <label for="checkboxOffers">
                    <input class="checkboxOffer" name="mail" id="checkboxOffers" type="checkbox">
                    Keep me up to date on news and exclusive offers
                </label>
                <h5>Shipping address</h5>
                <div class="input-wrapper">
                    <input type="text" required name="name" value="<?= $form_data['name']?? $auth_user->BillingName ?? '' ?>" placeholder="Full name*">
                    <input type="text" required name="phone" value="<?= $form_data['phone']?? $auth_user->BillingMobile ?? '' ?>" placeholder="Phone*">
                </div>
                <input type="text" required name="address" value="<?= $form_data['address']?? $auth_user->BillingAddress ??'' ?>" placeholder="Full Address*">
            </div>
            <div class="btn-wrapper">
                <a href="<?= base_url(CART_SLUG) ?>" class="return-cart" aria-label="return-cart">
                    <img src="<?= ASSETS ?>assets/images/icons/arrow-left.svg" alt="arrow-left" width="14" height="12">
                    Return to Cart
                </a>
                <button type="submit" class="quick__btn" aria-label="place-order">
                    Place an Order
                    <img src="<?= ASSETS ?>assets/images/icons/arrow-right.svg" alt="arrow-left" width="14" height="12">
                </button>
            </div>
        </form>

        <div class="right-col">
            <h5>Your Order</h5>
            <div class="listCheckout">
                <?php foreach ($cart['items'] as $item): ?>
                   

                    <div class="item-wishlist">
                            <div class="product-wishlist">
                                <a href="<?= base_url($item['model'].'.html'); ?>" aria-label="product-img" class="product-img">
                                     <?php 
                                if(!empty($item['image'])){ 
                                ?>
                                <img src="<?= IMAGES.$item['ProductID'].'/'.$item['image']; ?>" alt="product-img" width="120" height="108">
                                <?php } ?>
                                </a>
                                <div class="product-info">
                                    <a href="<?= base_url($item['model'].'.html'); ?>" aria-label="product-title" class="product-title">
                                        <h6><?php echo $item['name']; ?></h6>
                                    </a>
                                    <div class="rating">
                                        <?php for($j=0; $j<5; $j++) { ?>
                                            <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="start" width="12" height="12">
                                        <?php } ?>
                                    </div>
                                    <div class="rating">
                                        <span>Price:<?php echo $item['Price']; ?></span>
                                    </div>
                                </div>
                            </div>
                        <h5 class="product-quantity">x<?= $item['Qty']??1 ?></h5>
                        <h4 class="product-price"><?= CURRENCY ?><?php echo ($item['Price'] * $item['Qty']); ?></h4>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php
            $coupon = $this->session->userdata('coupon');
            $total_amount = $cart['total']??0;
            $discount = 0;
            if(empty($coupon)){
            ?>
            <form method="post" action="<?= base_url('ajax/apply_copon'); ?>" class="coupon-field">
                <input placeholder="Enter Your Coupon" required name="coupon_code" aria-label="coupon-input">
                <button type="submit" class="quick__btn">Apply</button>
            </form>
            <?php }else{ 
                $discount = round(( $total_amount / 100) * $coupon->rate);
            ?>
            <div class="coupon-field">
                <div>
                    <h5>Applied Coupon</h5>
                <p>Your coupon code: <?= $coupon->code ?></p>
                <p>Applied <?= $coupon->rate ?>% Discount</p>
                </div>
                <a href="<?= base_url('ajax/remove_copon'); ?>"  class="quick__btn">Remove Coupon</a>
            </div>
            <?php } ?>

            <div class="checkout-total">
                <div>
                    <span>Subtotal</span>
                    <span><?= CURRENCY.$total_amount; ?></span>
                </div>
                <div class="shipping">
                    <span>Discount</span>
                    <span>-<?= CURRENCY.$discount; ?></span>
                </div>
                <div>
                    <span>Total</span>
                    <span><?= CURRENCY.($total_amount - $discount); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>