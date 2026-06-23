<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>



<div class="not-found container">
    <img src="<?= ASSETS ?>assets/images/404.webp" alt="404-img" width="236" height="258">
    <h3><?php echo $heading; ?></h3>
    <p><?php echo $message; ?></p>
    <a href="<?= URL ?>" class="quick__btn" aria-label="back-to-homepage">
        <img src="<?= ASSETS ?>assets/images/icons/shop-right-arrow.svg" alt="arrow-right" width="14" height="14">
        Back to Homepage
    </a>
</div>
