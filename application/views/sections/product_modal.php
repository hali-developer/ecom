<?php
$original = (float) $product->OriginalPrice;
$price = (float) $product->price;
$discount = $original > 0 ? round((($original - $price) / $original) * 100) : 0;
?>
<div class="product-modal product_forms_wrapper">
    <button class="modal-close">
        <img src="<?= ASSETS ?>assets/images/icons/cross.svg" alt="close-btn" width="21" height="21">
    </button>
    <div class="modal-box">
        <div class="left-box">
            <img src="<?= IMAGES.$product->product_id.'/'.$product->image ?>" alt="modal-img" width="420" height="420">
        </div>
        <form class="right-col addToCartForm" method="post" >
            <h5 class="title"><?= $product->name ?></h5>
            <div class="info-by">
                <div class="rating">
                    <?php for($j=0; $j<5; $j++){  ?>
                        <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12">
                    <?php } ?>
                    <span class="rating-num">(<?= rand(50, 500)?>) reviews</span>
                </div>
            </div>
            <div class="price-info">
                <h3 class="discount-price"><?= CURRENCY.$product->price?></h3>
                <span class="regular-price"><?= CURRENCY.$product->OriginalPrice?></span>
            </div>
            <div class="list-features">
            <?= $product->short_description??'' ?>
            </div>
              <?php
                if($product->is_color == 'Y'){ 
                $colors = array_filter(explode(',', $product->colors));    
                ?>
                <div>
                    <label for="product_color">Color</label>
                    <select name="product_color" id="product_color" class="form-group">
                        <?php foreach($colors as $color){ ?>
                        <option value="<?= $color ?>"><?= $color ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php
                if($product->is_size == 'Y'){ 
                $sizes = array_filter(explode(',', $product->sizes));    
                ?>
                <div>
                    <label for="product_size">Size</label>
                    <select name="product_size" id="product_size" class="form-group">
                        <?php foreach($sizes as $size){ ?>
                        <option value="<?= $size ?>"><?= $size ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <?php
                if(!empty($product->custom_attr)){ 
                $options = array_filter(explode(',', $product->custom_attr_val));    
                ?>
                <div>
                    <label for="product_option"><?= ucfirst($product->custom_attr); ?></label>
                    <select name="product_option" id="product_option" class="form-group">
                        <?php foreach($options as $option){ ?>
                        <option value="<?= $option ?>"><?= $option ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
            <span class="quantity">Quantity</span>
            <div class="wrapper">
                <div class="counter-wrapper">
                    <div class="counter quantity">
                        <button type="button" class="minus-btn">
                            <img src="<?= ASSETS ?>assets/images/icons/minus.svg" alt="minus-icon" width="22" height="22">
                        </button>
                        <input type="number" value="1" min="1" name="quantity" aria-label="counter">
                        <button type="button" class="plus-btn">
                            <img src="<?= ASSETS ?>assets/images/icons/plus.svg" alt="plus-icon" width="22" height="22">
                        </button>
                    </div>
                </div>
                <button type="submir" aria-label="add-to-cart" class="quick__btn">Add to cart</button>
                <input type="hidden" name="product" value="<?= $product->product_id?>">
                <button type="button" aria-label="buy-now" class="btn__secondary">Buy now</button>
            </div>
        </form>
    </div>
    <div class="right-col" style="display:none;">
        <form class="contact-form ajax_checkout_form" action="<?= base_url('ajax/ajax_checkout'); ?>" method="post">
            <!-- NAME -->
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" value="<?= $auth_user->BillingName??'' ?>" required>
            </div>
            <!-- EMAIL -->
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Enter your email" value="<?= $auth_user->UserEmail??'' ?>" required>
            </div>
            <!-- EMAIL -->
            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="phone" placeholder="Enter your phone" value="<?= $auth_user->BillingMobile??'' ?>" required>
            </div>
            <!-- Address -->
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" placeholder="Enter your address" value="<?= $auth_user->BillingAddress??'' ?>" required>
            </div>
            <!-- BUTTON -->
            <button type="submit" class="btn__primary">Place an Order</button>
        </form>
    </div>
</div>
