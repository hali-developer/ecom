<?php
$original = (float) $product_card->OriginalPrice;
$price = (float) $product_card->price;
$discount = $original > 0 ? round((($original - $price) / $original) * 100) : 0;
?>
<div class="product_card box">
    <div class="img-box">
        <span class="percentage">-<?= $discount ?>%</span>
        <a href="<?= base_url($product_card->model.'.html');?>" aria-label="product-img">
            <img src="<?= IMAGES.$product_card->product_id.'/'.$product_card->image ?>" alt="product-img" width="157" height="165">
        </a>
    </div>
    <div class="bottom-box">
        <span class="brand-name"><?= $product_card->Category ?></span>
        <a href="<?= base_url($product_card->model.'.html'); ?>" aria-label="product-name" class="title">
            <?= $product_card->name?>
        </a>
        <div class="rating">
            <?php for($j=0; $j<5; $j++){  ?>
                <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12">
            <?php } ?>
            <span class="rating-num">(<?= rand(50, 500) ?>)</span>
        </div>
        <div class="price-info">
            <h3 class="discount-price"><?= CURRENCY.$product_card->price?></h3>
            <span class="regular-price"><?= CURRENCY.$product_card->OriginalPrice?></span>
        </div>

        <div class="btn-show">
            <div class="progress">
                <div class="progress-bar">
                    <div class="progress-bar-inner" style="width: 50%"></div>
                </div>

                <div class="progress-text">
                    <div class="progress-box">
                        <span>Available:</span>
                        <span><?= rand(50, 100) ?></span>
                    </div>
                    <div class="progress-box">
                        <span>Sold: </span>
                        <span><?= rand(50, 500) ?></span>
                    </div>
                </div>
            </div>
            <button class="quick__btn preview-btn" data-sku="<?= $product_card->product_id ?>">Quick View</button>
        </div>
    </div>
</div>

