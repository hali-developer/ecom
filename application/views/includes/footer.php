
  <!-- PRODUCT MODAL -->
  <div class="modal-wrapper"></div>
  <div class="modal-bg"></div>
  <!-- MODAL JS LINK -->
<script>
// ======================
// PRODUCT MODAL SYSTEM
// ======================

const modalWrapper = document.querySelector(".modal-wrapper");
const modalBg = document.querySelector(".modal-bg");
const menuBox = document.querySelector(".bottom-header");
const headerMenuBg = document.querySelector(".menu-bg");

let activeController = null;


// ======================
// OPEN MODAL
// Sirf .preview-btn click par
// ======================

document.addEventListener("click", async (e) => {

    const previewBtn = e.target.closest(".preview-btn");

    // Sirf preview button par chale
    if (!previewBtn) return;

    e.preventDefault();

    // Parent product card
    const card = previewBtn.closest(".product_card");

    if (!card) return;

    const productId = previewBtn.dataset.sku;

    // Old request cancel
    if (activeController) {
        activeController.abort();
    }

    activeController = new AbortController();

    try {

        // Loading State
        modalWrapper.innerHTML = `
            <div class="modal-loading">
                Loading...
            </div>
        `;

        modalWrapper.classList.add("modal-active");
        modalBg.classList.add("bg-active");

        // Mobile menu close
        menuBox?.classList.remove("menu-active");
        headerMenuBg?.classList.remove("bg-active");

        // AJAX Request
        const response = await fetch(`<?= base_url(); ?>ajax/product_modal/${productId}`, {
            signal: activeController.signal,
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        if (!response.ok) {
            throw new Error("Failed to load modal");
        }

        const html = await response.text();

        // Modal inject
        modalWrapper.innerHTML = html;

    } catch (error) {

        // Ignore abort error
        if (error.name !== "AbortError") {

            console.error(error);

            modalWrapper.innerHTML = `
                <div class="product-modal">
                    <button class="modal-close">&times;</button>

                    <div class="modal-error">
                        Failed to load product
                    </div>
                </div>
            `;
        }
    }
});


// ======================
// CLOSE MODAL
// ======================

function closeModal() {
    // Cancel active request
    if (activeController) {
        activeController.abort();
        activeController = null;
    }
    modalWrapper.classList.remove("modal-active");
    modalBg.classList.remove("bg-active");
    // Remove modal DOM
    modalWrapper.innerHTML = "";
}


// ======================
// CLOSE BUTTON
// ======================

document.addEventListener("click", (e) => {

    if (e.target.closest(".modal-close")) {
        closeModal();
    }
});


// ======================
// OUTSIDE CLICK CLOSE
// ======================
modalWrapper.addEventListener("click", (e) => {
    if (!e.target.closest(".product-modal")) {
        closeModal();
    }
});

// ======================
// ESC KEY CLOSE
// ======================
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        closeModal();
    }
});
</script>
<script>
// ======================
// QUANTITY COUNTER
// Optimized + Event Delegation
// ======================
document.addEventListener("click", (e) => {
    // PLUS BUTTON
    const plusBtn = e.target.closest(".plus-btn");
    if (plusBtn) {
        const counter = plusBtn.closest(".counter.quantity");
        if (!counter) return;
        const input = counter.querySelector("input");
        input.value = (+input.value || 1) + 1;
        return;
    }

    // MINUS BUTTON
    const minusBtn = e.target.closest(".minus-btn");
    if (minusBtn) {
      const counter = minusBtn.closest(".counter.quantity");
      if (!counter) return;
      const input = counter.querySelector("input");
      input.value = Math.max(1, (+input.value || 1) - 1);
    }
});

</script>
<script>

// ======================
// AJAX CHECKOUT FORM
// Optimized + Memory Leak Safe
// ======================

let checkoutController = null;


// ======================
// FORM SUBMIT
// ======================

document.addEventListener("submit", async (e) => {

    const form = e.target.closest(".ajax_checkout_form");
    
    if (!form) return;
    
    e.preventDefault();
    const forms_wrapper = e.target.closest(".product_forms_wrapper");
    const productForm = forms_wrapper?.querySelector("form.addToCartForm");
    
    // Prevent multiple submit requests
    if (checkoutController) {
        checkoutController.abort();
    }

    checkoutController = new AbortController();

    const submitBtn = form.querySelector('button[type="submit"]');

    try {

        // ======================
        // UI LOADING
        // ======================

        submitBtn.disabled = true;

        const oldBtnText = submitBtn.innerHTML;

        submitBtn.dataset.oldText = oldBtnText;

        submitBtn.innerHTML = "Processing...";


        // ======================
        // REMOVE OLD ERRORS
        // ======================

        form.querySelectorAll(".input-error").forEach(el => el.remove());


        // ======================
        // FORM DATA
        // ======================

        const formData = new FormData(form);
        for (const [key, value] of new FormData(productForm).entries()) {

            // Replace existing value if same field exists
            if (formData.has(key)) {
                formData.set(key, value);
            } else {
                formData.append(key, value);
            }
        }

        
        // ======================
        // AJAX REQUEST
        // ======================

        const response = await fetch(form.action, {
            method: "POST",
            body: formData,
            signal: checkoutController.signal,
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        const res = await response.json();


        // ======================
        // VALIDATION ERROR
        // ======================

        if (!res.status) {

            showFormMessage(form, res.message, "error");

            return;
        }


        // ======================
        // SUCCESS
        // ======================

        showFormMessage(form, res.message, "success");


        // Redirect
        if (res.link) {

            setTimeout(() => {
                window.location.href = res.link;
            }, 1000);
        }

    } catch (error) {

        // Ignore abort error
        if (error.name !== "AbortError") {

            console.error(error);

            showFormMessage(
                form,
                "Something went wrong. Please try again.",
                "error"
            );
        }

    } finally {

        // ======================
        // RESET BUTTON
        // ======================

        submitBtn.disabled = false;

        submitBtn.innerHTML = submitBtn.dataset.oldText || "Submit";
    }

});


// ======================
// FORM MESSAGE
// ======================

function showFormMessage(form, message, type = "error") {

    // Remove old message
    form.querySelector(".ajax-message")?.remove();

    const div = document.createElement("div");

    div.className = `ajax-message ${type}`;

    div.innerHTML = message;

    form.prepend(div);
}

</script>
<script>

document.addEventListener('submit', async function(e){
  if(!e.target.classList.contains('addToCartForm')){return '';}
  e.preventDefault();
  const cartBarCounter = document.querySelector('.cart.counter > span.num');
  const form = e.target;
  const formData = new FormData(form);
  try {
    const response = await fetch('<?= base_url("ajax/add_to_cart"); ?>', {
      method: 'POST',
      body: formData,
      headers: {
          'X-Requested-With': 'XMLHttpRequest'
      }
    });
    const result = await response.json();
    alert(result.message);
    if(cartBarCounter){
      cartBarCounter.textContent = result.total_cart_products || 0;
    }

  } catch(error){
    console.error(error);
    alert('Something went wrong');
  }
});

</script>
  </main>

  <section class="more-info container">
    <ul>
      <li>
        <img src="<?= ASSETS ?>assets/images/icons/delivery.svg" alt="Ecom" width="40" height="40">
        <div class="info-right">
          <h5>Free Delivery</h5>
          <p>From all orders over $10</p>
        </div>
      </li>
      <li>
        <img src="<?= ASSETS ?>assets/images/icons/support.svg" alt="Ecom" width="40" height="40">
        <div class="info-right">
          <h5>Support 24/7</h5>
          <p>Shop with an expert</p>
        </div>
      </li>
      <li>
        <img src="<?= ASSETS ?>assets/images/icons/voucher.svg" alt="Ecom" width="40" height="40">
        <div class="info-right">
          <h5>Gift voucher</h5>
          <p>Refer a friend</p>
        </div>
      </li>
      <li>
        <img src="<?= ASSETS ?>assets/images/icons/return.svg" alt="Ecom" width="40" height="40">
        <div class="info-right">
          <h5>Return & Refund</h5>
          <p>Free return over $200</p>
        </div>
      </li>
      <li>
        <img src="<?= ASSETS ?>assets/images/icons/secure.svg" alt="Ecom" width="40" height="40">
        <div class="info-right">
          <h5>Secure payment</h5>
          <p>100% Protected</p>
        </div>
      </li>
    </ul>
  </section>

  <footer>
    <div class="container">
      <div class="wrapper">

        <div class="list">
          <h4>Contact</h4>
          <ul class="address">
            <li>
              <strong>Address:</strong> <?= ADDRESS??' '?>
            </li>
            <li>
              <strong>Phone:</strong> <?= PHONE??' '?>
            </li>
            <li>
              <strong>E-mail:</strong> <?= EMAIL??' '?>
            </li>
            <li>
              <strong>Hours:</strong> 8:00 - 17:00, Mon - Sat
            </li>
          </ul>
          <ul class="social-icon">
            <li>
              <a href="<?= facebook??'#'?>" aria-label="facebook">
                <img src="<?= ASSETS ?>assets/images/icons/footer-fb.svg" alt="facebook" width="32" height="32">
              </a>
            </li>
            <li>
              <a href="<?= instagram??'#'?>" aria-label="instagram">
                <img src="<?= ASSETS ?>assets/images/icons/footer-insta.svg" alt="instagram" width="32" height="32">
              </a>
            </li>
            <li>
              <a href="<?= twitter??'#'?>" aria-label="twitter">
                <img src="<?= ASSETS ?>assets/images/icons/footer-twitter.svg" alt="twitter" width="32" height="32">
              </a>
            </li>
            <li>
              <a href="<?= linkedin??'#'?>" aria-label="linkedin">
                <img src="<?= ASSETS ?>assets/images/icons/footer-linkedin.svg" alt="linkedin" width="32" height="32">
              </a>
            </li>
          </ul>
        </div>

        <div class="list">
          <h4>Make Money with Us</h4>
          <ul class="menu-footer">
            <li>
              <a href="#" aria-label="Mission Vision">Mission &amp; Vision</a>
            </li>
            <li>
              <a href="#" aria-label="Our Team">Our Team</a>
            </li>
            <li>
              <a href="#" aria-label="Careers">Careers</a>
            </li>
            <li>
              <a href="#" aria-label="Press Media">Press &amp; Media</a>
            </li>
            <li>
              <a href="#" aria-label="Advertising">Advertising</a>
            </li>
            <li>
              <a href="#" aria-label="Testimonials">Testimonials</a>
            </li>
          </ul>
        </div>

        <div class="list">
          <h4>Company</h4>
          <ul class="menu-footer">
            <li><a href="<?= base_url(ABOUT_US_SLUG); ?>" aria-label="About Us">About Us</a></li>
            <li><a href="<?= base_url(CONTACT_US_SLUG); ?>" aria-label="Contact Us">Contact Us</a></li>
            <li><a href="<?= base_url(PRIVACY_POLICY_SLUG); ?>" aria-label="Privacy Policy">Privacy Policy</a></li>
            <li><a href="<?= base_url(SHIPPING_POLICY_SLUG); ?>" aria-label="Shipping Policy">Shipping Policy</a></li>
            <li><a href="<?= base_url(REFUND_POLICY_SLUG); ?>" aria-label="Refund Policy">Refund Policy</a></li>
          </ul>
        </div>

        <div class="list">
          <h4>My account</h4>
          <ul class="menu-footer">
            <li>
              <a href="#" aria-label="FAQs">FAQs</a>
            </li>
            <li>
              <a href="#" aria-label="Editor Help">Editor Help</a>
            </li>
            <li>
              <a href="#" aria-label="Community">Community</a>
            </li>
            <li>
              <a href="#" aria-label="Live Chatting">Live Chatting</a>
            </li>
            <li>
              <a href="#" aria-label="Contact Us">Contact Us</a>
            </li>
            <li>
              <a href="#" aria-label="Support Center">Support Center</a>
            </li>
          </ul>
        </div>

        <div class="list right-col">
          <h4>App &amp; Payment</h4>
            <p>Download our Apps and get extra 15% Discount on your first Order…!</p>
            <div class="download">
              <a href="#" aria-label="app-store">
                <img src="<?= ASSETS ?>assets/images/icons/app-store.webp" alt="app-store" width="128" height="39">
              </a>
              <a href="#" aria-label="google-play">
                <img src="<?= ASSETS ?>assets/images/icons/google-play.webp" alt="google-play" width="128" height="39">
              </a>
            </div>
            <p>Secured Payment Gateways</p>
            <div class="payment-img">
              <img src="<?= ASSETS ?>assets/images/icons/payment-method.webp" alt="payment" width="224" height="33">
            </div>
        </div>

      </div>
    </div>  
  </footer>

  <!-- BOTTOM BAR ON MOBILE FIXED -->
  <div class="mobile-fixed-bar">
    <a href="<?= whatsapp??'#'?>" class="fixed-link whatsapp" aria-label="whatsapp">
      <img src="<?= ASSETS ?>assets/images/icons/bar-whatsapp.svg" alt="whatsapp" width="20" height="20">
      <span>WhatsApp</span>
    </a>
    <a href="tel:<?= PHONE??'#'?>" class="fixed-link contact" aria-label="contact">
      <img src="<?= ASSETS ?>assets/images/icons/bar-call.svg" alt="phone" width="20" height="20">
      <span>Contact</span>
    </a>
  </div>


  <!-- HEADER JS -->
  <script src="<?= ASSETS ?>assets/js/header.js" defer></script>

</body>
</html>