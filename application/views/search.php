
<link rel="stylesheet" href="<?= ASSETS ?>assets/style/category.css">

<?php
if($total_products > 0){ ?>
<div class="category-products container">
    <h2>You Search Query: <?= strip_tags($_GET['query']??''); ?></h2>
    <div class="filters">
        
        <?php
            $product_from = $current_page <= 1? '1' :($current_page - 1) * $products_limit;
            $product_offset = $current_page * $products_limit;
            $product_to = $total_products >= $product_offset ? $product_offset : $total_products;

        ?>
        <span class="result">Showing <?= $product_from ?>-<?= $product_to ?> of <?= $total_products??0 ?> results</span>

    </div>
    <div class="wrapper">
        <?php foreach($products as $prd) { 

            $this->load->view('sections/product_card', ['product_card'=>$prd]);
         } ?>
    </div>
    
    <?= $pagination_links ?>
</div>
<?php }else{ ?>
<div class="category-products container">
    <div class="filters">
        <h2>No Product Found.</h2>
    </div>
</div>
<?php } ?>