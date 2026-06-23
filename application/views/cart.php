
<link rel="stylesheet" href="<?= ASSETS ?>assets/style/cart.css">

<?php
if($cart['total_items'] > 0){ ?>
<div class="cart container">
    <div class="wrapper">
        <form class="box-cart" id="update_cart_form" method="post" action="<?= base_url('ajax/update_cart') ?>">
            <div class="cart-header">
                <span class="header-name product-name">Product</span>
                <span class="header-name price-name">Unit Price</span>
                <span class="header-name quantity-name">Quantity</span>
                <span class="header-name subtotal-name">Subtotal</span>
                <span class="header-name revome-name">Remove</span>
            </div>

            <div class="cart-content">
                <?php foreach ($cart['items'] as $items): ?>
                    <div class="item-wishlist">
                        <div class="product-wishlist">
                            <a href="<?= base_url($items['model'].'.html'); ?>" aria-label="product-img" class="product-img">
                                <?php 
                                if(!empty($items['image'])){ 
                                ?>
                                <img src="<?= IMAGES.$items['ProductID'].'/'.$items['image']; ?>" alt="product-img" width="120" height="108">
                                <?php } ?>
                            </a>
                            <div class="product-info">
                                <a href="<?= base_url($items['model'].'.html'); ?>" aria-label="product-title" class="product-title">
                                    <h6><?php echo $items['name']; ?></h6>
                                </a>
                                <div class="rating">
                                    <?php for($i=0; $i<5; $i++) { ?>
                                        <img src="<?= ASSETS ?>assets/images/icons/star.svg" alt="star" width="12" height="12"> 
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <h4 class="wishlist-price"><?= CURRENCY ?><?php echo round($items['Price']); ?></h4>
                        <input type="hidden" class="item_price" name="items[<?= $items['ID'] ?>][price]" value="<?php echo round($items['Price']); ?>">
                        <div class="counter quantity">
                            <button type="button" class="minus-btn">
                                <img src="<?= ASSETS ?>assets/images/icons/minus.svg" alt="minus-icon" width="18" height="18">
                            </button>
                            <input type="number" name="items[<?= $items['ID'] ?>][quantity]" value="<?= $items['Qty']??1 ?>" min="1" aria-label="counter">
                            <button type="button" class="plus-btn">
                                <img src="<?= ASSETS ?>assets/images/icons/plus.svg" alt="plus-icon" width="18" height="18">
                            </button>
                        </div>

                        <h4 class="wishlist-price subtotal"><?= CURRENCY ?><?php echo ($items['Price'] * $items['Qty']) ; ?></h4>

                        <div class="remove-wishlist">
                            <button type="button" class="delete-btn" data-id="<?= $items['ID']; ?>">
                                <img src="<?= ASSETS ?>assets/images/icons/delete.svg" alt="delete-icon" width="20" height="20">
                            </button>
                        </div>
                    
                    </div>
                <?php endforeach; ?>
      
            </div>
            
            <div class="more-btn">
                <a href="<?= base_url() ?>" class="quick__btn" aria-label="continue-shopping">
                    <img src="<?= ASSETS ?>assets/images/icons/shop-right-arrow.svg" alt="right-arrow" width="14" height="12">
                    Continue shopping
                </a>
                <button type="submit" class="quick__btn" aria-label="update-cart">
                    <img src="<?= ASSETS ?>assets/images/icons/reload.svg" alt="reload-icon" width="20" height="20">
                    Update cart
                </button>
            </div>
        </form>
        
        <div class="summary-cart">
             <div class="shipping-wrapper">

                <?php
                $coupon = $this->session->userdata('coupon');
                $total_amount = $cart['total'];
                $discount = 0;
                if(empty($coupon)){
                ?>
                <form method="post" action="<?= base_url('ajax/apply_copon'); ?>" class="box-right">
                    <h5>Apply Coupon</h5>
                    <span>Using A Promo Code?</span>
                    <div class="input-btn">
                        <input placeholder="Enter Your Coupon" required name="coupon_code" aria-label="coupon-input">
                        <button type="submit" class="quick__btn">Apply</button>
                    </div>
                </form>
                <?php }else{ 
                    $discount = round(( $total_amount / 100) * $coupon->rate);
                ?>
                <div class="box-right">
                    <h5>Applied Coupon</h5>
                    <span>Your coupon code: <?= $coupon->code ?></span>
                    <p>Applied <?= $coupon->rate ?>% Discount</p>
                    <input type="hidden" name="coupon_discount" value="<?= $coupon->rate ?>">
                    <a href="<?= base_url('ajax/remove_copon'); ?>"  class="quick__btn">Remove Coupon</a>
                </div>
                <?php } ?>
            </div>
            <div class="subtotal summary-info">
                <span>Subtotal</span>
                <h4><?= CURRENCY.$cart['total']; ?></h4>
            </div>
            <div class="summary-info">
                <span>Shipping</span>
                <h4>Free</h4>
            </div>
            <div class="discount summary-info">
                <span>Discount</span>
                <h6 class="country">-<?= CURRENCY.$discount ?></h6>
            </div>
            <div class="total summary-info">
                <span>Total</span>
                <h4><?= CURRENCY.($total_amount - $discount); ?></h4>
            </div>
            <a class="quick__btn" href="<?= base_url(CHECKOUT_SLUG)?>" aria-label="proceed to checkout">Proceed To CheckOut</a>
        </div>
    </div>
</div>
<script>
    const currency = '<?= CURRENCY ?>';
    document.querySelector('#update_cart_form').addEventListener('submit', async function(e){
        e.preventDefault();
        const formData = new FormData(this);
        console.log(formData);
        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json();
            alert(result.message);
            cart_render();
        } catch(error){
            console.error(error);
            alert('Something went wrong');
        }
    });
    document.addEventListener('click', async function(e){
        const btn = e.target.closest('.delete-btn');
        if(!btn){return ;}
        
        e.preventDefault();
        const parentRow = btn.closest('div.item-wishlist');
        const iid = btn.dataset.id;
        if(!iid){
            alert('Cart Item Not Found.');
        }
        const formData = new FormData();
        formData.append("id",iid);
        try {
            const response = await fetch('<?= base_url("ajax/remove_cart_item"); ?>', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const result = await response.json();
            if(result.status){
                parentRow.remove();
            }
            alert(result.message);
            cart_render();
        } catch(error){
            console.error(error);
            alert('Something went wrong');
        }
    });

    function cart_render(){
        const cart_container = document.querySelector('.cart.container');
        const div_subtotal = document.querySelector('.subtotal.summary-info > :last-child');            
        const div_discount = document.querySelector('.discount.summary-info > :last-child');            
        const div_total = document.querySelector('.total.summary-info > :last-child');            
        const coupon_discount = document.querySelector('input[name="coupon_discount"]');            
        const div_items = document.querySelectorAll('div.item-wishlist');   
        const cartBarCounter = document.querySelector('.cart.counter > span.num'); 
        if(div_items.length <= 0){
            cart_container.innerHTML = `<h1>No items found</h1>`;
        }   
        cartBarCounter.textContent = div_items.length || 0;
        let discount = 0;
        let total_amount = 0;
        let subtotal_amount = 0;
        Array.from(div_items).forEach(itm => {
            const itm_qty = itm.querySelector(`div.quantity input[type="number"]`).value;
            const itm_price = itm.querySelector(`input[type="hidden"].item_price`).value;
            subtotal_amount += parseInt(parseInt(itm_qty) * parseInt(itm_price));
            itm.querySelector('.wishlist-price.subtotal').innerHTML = currency+parseInt(parseInt(itm_qty) * parseInt(itm_price));
        });
        if(coupon_discount){
            discount = Math.round(( subtotal_amount / 100) * coupon_discount.value);
        }
        div_subtotal.innerHTML = currency+subtotal_amount;
        div_discount.innerHTML = currency+discount;
        div_total.innerHTML = currency+(subtotal_amount - discount);
    }
    cart_render();
</script>
<?php }else{ ?>
<div class="cart container">
    <h1>No items found</h1>
</div>
<?php } ?>
