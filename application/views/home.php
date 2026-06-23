<link rel="stylesheet" href="<?= ASSETS ?>assets/style/home.css">

<div class="hero-banner">
    <div class="container wrapper">
        <div class="card first-card">
            <div class="img-box">
                <img src="<?= ASSETS ?>assets/images/banner-img1.webp" alt="banner-img1" width="400" height="289">
            </div>
            <div class="content">
                <span class="badge">new arrival</span>
                <h4>Super discount for your first purchase</h4>
                <p>Use discount code in checkout page.</p>
                <a href="#" class="btn__primary" aria-label="shop-now">Shop now</a>
            </div>
        </div>
        <div class="card second-card">
            <div class="content">
                <span class="simple-badge">new arrivals</span>
                <h4>Weekly Deal</h4>
                <p>
                    Up to 
                    <span class="price">%252.00</span>
                    <span class="off">off</span>
                </p>
                <a href="#" class="btn__secondary" aria-label="shop-now">Shop now</a>
            </div>
            <div class="img-box">
                <img src="<?= ASSETS ?>assets/images/banner-img2.webp" alt="banner-img2" width="239" height="92">
            </div>
        </div>
        <div class="card third-card">
            <div class="content">
                <span class="simple-badge">new arrivals</span>
                <h4>Certified Deals On Surface Pro 2022</h4>
                <a href="#" class="btn__primary" aria-label="shop-now">Shop now</a>
            </div>
            <div class="img-box">
                <img src="<?= ASSETS ?>assets/images/banner-img3.webp" alt="banner-img2" width="239" height="92">
            </div>
        </div>
    </div>
</div>

<div class="featured container">
    <div class="content">
        <h2>Featured Categories</h2>
        <p>Choose your necessary products from this feature categories.</p>
    </div>
    <ul class="wrapper">
        <?php
        foreach($home_categories as $hcat){
        ?>
        <li>
            <a href="<?= base_url($hcat->link) ?>" class="img-box" aria-label="air-purifier-image">
                <img src="<?= ASSETS ?>assets/images/feature-img1.webp" alt="ecom" width="72" height="72">
            </a>
            <a href="<?= base_url($hcat->link) ?>" aria-label="air-purifier"><?= $hcat->Category ?></a>
            <p><?= $hcat->total_products ?> items</p>
        </li>
        <?php } ?>
       
    </ul>
</div>

<?php
$top_deals_cards = array_splice($home_deals, 0,2);
?>
<div class="flash-deal container">
    <div class="content">
        <h3>Flash Deals</h3>
        <p>Special products in this month.</p>
    </div>
    <div class="wrapper">
        <?php
        foreach($top_deals_cards as $td_card){
        ?>
        <div class="box">
            <span class="label">
                <span>Top Deals</span>
            </span>
            <div class="left-col">
                <img src="<?= IMAGES.$td_card->product_id.'/'.$td_card->image ?>" alt="flash-deal" width="225" height="153">
                <a href="<?= base_url($td_card->model.'.html')?>" class="btn__primary">Why Not ?</a>
            </div>
            <div class="right-col">
                <span class="brand-name"><?= $td_card->Category ?></span>
                <a href="<?= base_url($td_card->model.'.html')?>" aria-label="<?= $td_card->model ?>" class="title">
                    <h5><?= $td_card->name ?></h5>
                </a>
                <div class="rating">
                    <?php for($i=0; $i<5; $i++){  ?>
                        <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star-icon" width="12" height="12">
                    <?php } ?>
                    <span class="rating-num">(<?= rand(50, 100) ?>)</span>
                </div>
                <div class="price-info">
                    <h3 class="discount-price"><?= CURRENCY.$td_card->price?></h3>
                    <span class="regular-price"><?= CURRENCY.$td_card->OriginalPrice?></span>
                </div>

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
                <div class="list-features">
                    <?= $td_card->short_description??'' ?>
                </div>
                
                <a href="<?= base_url($td_card->model.'.html')?>" class="btn__primary">Why Not ?</a>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<div class="home-products container">
    <div class="wrapper">
        <?php foreach($home_deals as $h_deal) { 
            $this->load->view('sections/product_card', ['product_card'=>$h_deal]);
        } ?>
    </div>
</div>

<div class="trending-products">
    <div class="container">
        <div class="content">
            <h3>Trending Products</h3>
        </div>
        <div class="wrapper">
            <?php foreach($trending_products as $tprd) { 
                $this->load->view('sections/product_card', ['product_card'=>$tprd]);
            } ?>
        </div>
        <button type="button" id="load_more_trending" class="btn__primary">Load More</button>
    </div>
</div>
<script>
document.getElementById('load_more_trending').addEventListener('click', async function (e) {

    const btn = this;
    const prdWrapper = document.querySelector('.trending-products .wrapper');
    const existProducts = prdWrapper ? prdWrapper.children.length : 0;

    // Store original button text
    const originalText = btn.innerHTML;

    // Show loader
    btn.disabled = true;
    btn.innerHTML = `
        <span class="spinner"></span>
        Loading...
    `;

    const formData = new FormData();
    formData.append('offset', existProducts);

    try {
        const response = await fetch('<?= base_url("ajax/load_trending_products"); ?>', {
            method: 'POST',
            body: formData
        });

        const result = await response.text();
        prdWrapper.insertAdjacentHTML('beforeend', result);
        if(!result){
            document.getElementById('load_more_trending').remove();
        }
    } catch (error) {
        console.error(error);
        alert('Something went wrong');
    } finally {
        // Restore button
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>