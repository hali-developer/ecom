
<link rel="stylesheet" href="<?= ASSETS ?>assets/style/contact.css">

<div class="contact-us container">
    <div class="box-contact">
        <div class="contact-form">
            <h3>Contact Us</h3>
            <p>Our team would love to hear from you!</p>
            <form method="post" id="contact_us_form">
                <input type="text" required name="name" placeholder="Full Name">
                <input type="email" required name="email" placeholder="Email">
                <input type="text" required name="subject" placeholder="Subject">
                <textarea placeholder="Message" name="message" rows="5"></textarea>
                <button type="submit" class="btn__secondary">Send Message</button>
            </form>
        </div>

        <div class="map">
            <iframe
                src="https://www.google.com/maps?q=<?= ADDRESS ?? ''?>&output=embed"
                height="550" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>

    <!-- Contact Support -->
    <?php include VIEWPATH."sections/support.php"; ?>

</div>
<script>

document.querySelector('#contact_us_form').addEventListener('submit', async function(e){
    e.preventDefault();
    const formData = new FormData(this);
    try {
        const response = await fetch('<?= base_url("ajax/contact_us"); ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
        });
        const result = await response.json();
        if(result.status){
            this.reset();
        }
        alert(result.message);
    } catch(error){
        console.error(error);
        alert('Something went wrong');
    }
});

</script>
