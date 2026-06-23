<link rel="stylesheet" href="<?= ASSETS ?>assets/style/detail.css">
<?php
$original_price = (float) $page->OriginalPrice;
$sale_price = (float) $page->price;
$discount = $original_price > 0 ? round((($original_price - $sale_price) / $original_price) * 100) : 0;
?>
<div class="product-detail container">
    <div class="content">
        <h3><?= $page->name ?></h3>
        <div class="detail-info">
            <div class="company">
                <?php for($i=0; $i<5; $i++) { ?>
                    <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12">
                <?php }?>
                <span> (<?= rand(50,500)?> reviews)</span>
            </div>
            <div class="sku">
                <span>SKU:</span>
                <span><?= $page->product_id ?></span>
            </div>
        </div>
    </div>

    <div class="wrapper product_forms_wrapper">
        <div class="detail-content">
            <div class="both-slider">
                <div class="slider-wrapper">
                    <span class="percentage">-<?= $discount ?>%</span>
                    <div class="slider">
                        <?php
                        foreach($product_images as $pimg){ ?>
                        <div>
                            <figure class='goOnZoom' style="background-image: url('<?= IMAGES.$pimg->product_id.'/'.$pimg->image ?>');" onmousemove="zoom(event)" ontouchmove="zoom(event)">
                                <img src="<?= IMAGES.$pimg->product_id.'/'.$pimg->image ?>" alt="detial-img1" width="426" height="426">
                            </figure>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="paginated-slider"></div>
            </div>
            <form class="more-content addToCartForm" method="post">
                <div class="pricing">
                    <h3><?= CURRENCY.$sale_price?></h3>
                    <span><?= CURRENCY.$original_price?></span>
                </div>
                <div class="progress-box">
                    <div class="progress">
                        <div class="progress-bar" style="width: 50%;"></div>
                    </div>
                    <span class="sold">Sold: <?= rand(50,100)?>/<?= rand(100,500)?></span>
                </div>
                <div class="list">
                   <?= $page->short_description??'' ?>
                </div>
                <?php
                if($page->is_color == 'Y'){ 
                $colors = array_filter(explode(',', $page->colors));    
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
                if($page->is_size == 'Y'){ 
                $sizes = array_filter(explode(',', $page->sizes));    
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
                if(!empty($page->custom_attr)){ 
                $options = array_filter(explode(',', $page->custom_attr_val));    
                ?>
                <div>
                    <label for="product_option"><?= ucfirst($page->custom_attr); ?></label>
                    <select name="product_option" id="product_option" class="form-group">
                        <?php foreach($options as $option){ ?>
                        <option value="<?= $option ?>"><?= $option ?></option>
                        <?php } ?>
                    </select>
                </div>
                <?php } ?>
                <div class="counter-wrapper">
                    <span class="quantity">Quantity</span>
                    <div class="btn-wrappers" method="POST" action="<?= base_url('ajax/add_cart') ?>">
                        <div class="both-input-btn">
                            <div class="counter quantity">
                                <button type="button" class="minus-btn">
                                    <img src="<?= ASSETS ?>assets/images/icons/minus.svg" alt="minus-icon" width="18" height="18">
                                </button>
                                <input type="number" name="quantity" value="1" min="1" aria-label="counter">
                                <button type="button" class="plus-btn">
                                    <img src="<?= ASSETS ?>assets/images/icons/plus.svg" alt="plus-icon" width="18" height="18">
                                </button>
                            </div>  
                        </div>
                        <input type="hidden" name="product" value="<?= $page->product_id?>">
                        <button type="submit" class="btn__secondary">Add to cart</button>
                        <button class="quick__btn form-modal-btn">Form Modal</button>
                    </div>
                    
                </div>
            </form>
        </div>
        <div class="right-col">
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
                <button type="submit" class="btn__primary">Place an Order</button>

            </form>
        </div>
    </div>
</div>


<div class="product-desc container">
    <ul class="tabs">
        <?php
        if(!empty(trim($page->Description))){ ?>
        <li>
            <button data-btn="description-box">Description</button>
        </li>
        <?php } ?>
        
        <li>
            <button data-btn="review-box">Reviews (<?= count($product_reviews??[]) ?>)</button>
        </li>
    </ul>
    <div class="tabs-wrapper">
        <?php
        if(!empty(trim($page->Description))){ ?>
        <div class="description-box" data-box="description-box">
            <?= $page->Description??'' ?>
        </div>
        <?php } ?>
        <div class="reviews-box" data-box="review-box">
            <?php

            ?>
            <div class="review-wrapper">
                <h4>Customer reviews</h4>
                <?php 
                $ratings = [
                    1 => 0,
                    2 => 0,
                    3 => 0,
                    4 => 0,
                    5 => 0
                ];
                $total_reviews = count($product_reviews??[]);
                $average_rating = 0;
                foreach($product_reviews as $review) { 
                    $review_rating = $review->rating <= 0 ? 5 :$review->rating;
                    $average_rating += $review_rating;
                    $ratings[$review_rating]++;
                ?>
                    <div class="box">
                        <div class="img-box">
                            <img src="<?= ASSETS ?>assets/images/blank-profile.png" alt="author-img" width="80" height="81">
                            <a href="#" aria-label="author-name" class="name"><?= $review->name ?></a>
                        </div>
                        <div class="content">
                            <div class="client-info">
                                <span class="date-time"><?= date('d M, Y h:i a', strtotime($review->Date)) ?></span>
                                <div class="rating-star">
                                    <?php 
                                   
                                    for($i=0; $i<5; $i++) { ?>
                                        <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12" class="<?= $i < $review_rating ? 'full-star':'empty-star' ?>">
                                    <?php } ?>
                                </div>
                            </div>
                            <p><?= $review->comment??'' ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="complete-review">
                <h4>Customer Rating</h4>
                <?php $rating_point = $total_reviews <= 0 ? '5' : round(($average_rating / $total_reviews)); ?>
                <div class="total-review">
                    <div class="star-wrapper">
                        <div class="star">
                            <?php for($i=0; $i<5; $i++) { 
                                if(ceil($rating_point) > $i){
                                ?>
                                <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12" class="full-star">
                            <?php }else{?>
                            <div class="half-star-wrapper">
                                <img src="<?= ASSETS ?>assets/images/icons/half-star.svg" alt="half-star" width="12" height="12" class="half-star">
                                <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star" width="12" height="12" class="complete-star">
                            </div>
                           <?php }} ?>
                            
                        </div>
                        <div class="total-num"><?= $rating_point ?> out of 5</div>
                    </div>
                    <?php
                    krsort($ratings);
                    foreach($ratings as $rating_index=>$rating_num){ 
                    $rating_percentage =  $rating_num <= 0 ? 0 :($total_reviews <= 1 ? 100 : (($total_reviews - $rating_num) / $rating_num) * 100);
                    ?>
                    <div class="progress">
                        <span><?= $rating_index ?> star</span>
                        <div class="progress-wrapper">

                            <div class="progress-bar" style="width: <?= $rating_percentage ?>%"><?= $rating_percentage ?>%</div>
                        </div>
                    </div>
                    <?php } ?>
                    
                    <a  class="calculated" aria-label="rating-calculated" href="#">How are ratings calculated?</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="more-products container">
    <div class="content">
        <h4>Related Products</h4>
    </div>
    <div class="wrapper">
        <?php foreach($releated_products as $rprd) {
            $this->load->view('sections/product_card', ['product_card'=>$rprd]);
         } ?>
    </div>
</div>

<!-- DETAIL PAGE FORM MODAL -->
<div class="form-modal-wrapper">
    <div class="product-modal">
        <button class="modal-close">
            <img src="<?= ASSETS ?>assets/images/icons/cross.svg" alt="close-btn" width="21" height="21">
        </button>
        <div class="modal-box">
            <form class="contact-form">
                  <!-- NAME -->
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" placeholder="Enter your name" name="name" value="<?= $auth_user->BillingName??'' ?>" required>
                </div>
                <!-- EMAIL -->
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" placeholder="Enter your email" name="email" value="<?= $auth_user->UserEmail??'' ?>" required>
                </div>
                <!-- EMAIL -->
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" placeholder="Enter your phone" name="phone" value="<?= $auth_user->BillingMobile??'' ?>" required>
                </div>
               
                 <div class="both-input-btn">
                     <label>Quantity</label>
                            <div class="counter quantity">
                                <button type="button" class="minus-btn">
                                    <img src="<?= ASSETS ?>assets/images/icons/minus.svg" alt="minus-icon" width="18" height="18">
                                </button>
                                <input type="number" name="quantity" value="1" min="1" aria-label="counter">
                                <button type="button" class="plus-btn">
                                    <img src="<?= ASSETS ?>assets/images/icons/plus.svg" alt="plus-icon" width="18" height="18">
                                </button>
                            </div>  
                        </div>
                <!-- BUTTON -->
                 <input type="hidden" name="product_id" value="<?= $page->product_id ?>">
                <button type="submit" class="btn__primary">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</div>
<div class="form-modal-bg"></div>


<!-- SLIDER JS -->
<script src="<?= ASSETS ?>assets/js/carousel.js" defer></script>

<!-- TABS JS -->
<script src="<?= ASSETS ?>assets/js/detail-tab.js" defer></script>
