<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <?= $meta_tags ?? '' ?>

    <!-- FONTS CSS LINK -->
    <link rel="stylesheet" href="<?= ASSETS ?>assets/style/fonts.css">

    <!-- STYLE CSS LINK -->
    <link rel="stylesheet" href="<?= ASSETS ?>assets/style/style.css">
</head>
<body>

    <div class="top-header">
        <div class="wrapper">
            <ul>
                <li>
                    <a href="<?= base_url(ABOUT_US_SLUG) ?>" aria-label="<?= ABOUT_US_SLUG ?>">About Us</a>
                </li>
                <li>
                    <a href="<?= base_url(CONTACT_US_SLUG) ?>" aria-label="<?= CONTACT_US_SLUG ?>">Contact Us</a>
                </li>
            </ul>
            <div class="info-topbar">
                <span>Free shipping for all orders over</span>
                <span>$75.00</span>
            </div>
            <div class="right-topbar">
                <span>Need help? Call Us:</span>
                <a href="tel:<?= PHONE ?>" aria-label="contact-number"><?= PHONE ?></a>
            </div>
        </div>
    </div>

    <header id="back-to-top">
        <div class="container">
            <div class="wrapper">
                <button class="menu-btn" aria-label="menu-btn">
                    <img src="<?= ASSETS ?>assets/images/icons/menu.svg" alt="menu-icon" width="26" height="26">
                </button>
                <a href="<?= URL ?>" aria-label="logo">
                    <img src="<?= ASSETS ?>assets/images/icons/virikson-travel-new.webp" alt="ecom" width="" height="111" height="37">
                </a>
                <form method="get" action="<?= base_url(SEARCH_SLUG) ?>">
                    <img src="<?= ASSETS ?>assets/images/icons/search.svg" alt="search-icon" width="18" height="18">
                    <input type="text" name="query" aria-label="search" placeholder="Search for items">
                </form>
                <ul class="right-col">
                    <li>
                        <?php /*
                        if(!empty($this->session->userdata('user_id'))){ ?>
                        <a href="<?= base_url(); ?>" aria-label="account">
                            <img src="<?= ASSETS ?>assets/images/icons/avatar.svg" alt="avatar-icon" width="24" height="24">
                            <span>Account</span>
                        </a>
                        <?php }else{ */ ?>
                        <a href="<?= base_url(LOGIN_SLUG); ?>" aria-label="account">
                            <img src="<?= ASSETS ?>assets/images/icons/avatar.svg" alt="avatar-icon" width="24" height="24">
                            <span>Account</span>
                        </a>
                        <?php // } ?>
                    </li>
                    <li>
                        <a href="<?= base_url(CART_SLUG); ?>" aria-label="cart">
                            <span class="cart counter">
                                <span class="num"><?= $cart['total_items']??0; ?></span>
                                <img src="<?= ASSETS ?>assets/images/icons/cart.svg" alt="avatar-icon" width="24" height="24">
                            </span>
                            <span>Cart</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="bottom-header">
        <div class="menu-bar">
            <stron>Menu</stron>
            <button class="close-btn" aria-label="close-btn">
                <img src="<?= ASSETS ?>assets/images/icons/cross.svg" alt="close-icon" width="24" height="24x">
            </button>
        </div>
        <?= $menus; // Menus html pass by model ?>
    </div>
    
    <div class="menu-bg"></div>
    
    <!-- BACK TO TOP BTN -->
    <a href="#back-to-top" class="back-top" aria-label="back-to-top">
        <img src="<?= ASSETS ?>assets/images/icons/arrow-up.svg" alt="arrow-up" width="20" height="20">
    </a>
    <main>

<?php include(VIEWPATH.'sections/breadcrumb.php');?>