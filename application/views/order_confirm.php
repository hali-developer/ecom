<link rel="stylesheet" href="<?= ASSETS ?>assets/style/confirmation.css">


<div class="confirmation-page container">
    <div class="wrapper">
        <div class="confirmation-box">
            <div class="success-icon">
                <img src="<?= ASSETS ?>assets/images/icons/tick-cricle.svg" alt="success" width="50" height="50">
            </div>
            <h2>Order Confirmed</h2>
            <p class="confirm-text">Thank you for shopping with us. Your order has been placed successfully and is now being processed. A confirmation email containing your order details has been sent to you.</p>
            <div class="order-info">
                <div class="info-item">
                    <span>Order Number</span>
                    <h6>#<?= $order->OrderNumber ?></h6>
                </div>
                <div class="info-item">
                    <span>Payment Status</span>
                    <h6 class="<?= $order->Payment?'success':'info' ?>"><?= $order->Payment??'Un-Paid' ?></h6>
                </div>
                <div class="info-item">
                    <span>Estimated Delivery</span>
                    <h6>3 - 5 Working Days</h6>
                </div>
            </div>
            <div class="ship-box">
                <h5>Ship To</h5>
                <p><?= $order->Name ?><br>
                <?= $order->Email ?><br>
                <?= $order->Phone ?><br>
                <?= $order->Address ?></p>
            </div>
            <div class="price-summary">
                <div>
                    <span>Subtotal</span>
                    <h6><?= CURRENCY.($order->discount + $order->Total)?></h6>
                </div>
                <div>
                    <span>Discount</span>
                    <h6>-<?= CURRENCY.($order->discount??0)?></h6>
                </div>
                <div class="total-row">
                    <span>Total</span>
                    <h4><?= CURRENCY.$order->Total?></h4>
                </div>
            </div>

            <div class="btn-wrapper">
                <a href="<?= base_url(); ?>" class="btn__primary">
                    Continue Shopping
                </a>
            </div>

        </div>
        <div class="right-col">
            <h5>Your Order</h5>

            <div class="listCheckout">
                <?php foreach($order_items as $oitem) { ?>
                    <div class="item-wishlist">
                        <div class="product-wishlist">
                            <a href="#" aria-label="product-img" class="product-img">
                                <img src="<?= IMAGES.$oitem->ProductID.'/'.$oitem->product_image ?>" alt="cart-img" width="120" height="108">
                            </a>

                            <div class="product-info">
                                <a href="<?= base_url($oitem->product_model.'.html'); ?>" aria-label="product-title" class="product-title">
                                    <h6><?= $oitem->product_name ?></h6>
                                </a>

                                <div class="rating">
                                    <?php for($j=0; $j<5; $j++) { ?>
                                        <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star" width="12" height="12">
                                    <?php } ?>
                                    <span class="review-num">(<?= rand(50, 500) ?>)</span>
                                </div>
                                <p>Price: <?= CURRENCY.$oitem->Price ?></p>
                            </div>

                        </div>

                        <h5 class="product-quantity">x<?= $oitem->Qty ?></h5>
                        <h4 class="product-price"><?= CURRENCY.($oitem->Qty * $oitem->Price)?></h4>

                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
