<?php include "header.php"; ?>

<link rel="stylesheet" href="assets/style/blog.css">

<?php include "./sections/breadcrumb.php"; ?>

<div class="blog container">
    <div class="content">
        <h5>NEWS & BLOGS</h5>
    </div>
    <div class="wrapper">
        <div class="left-col">
            <div class="main-box">
                <div class="img-box">
                    <img src="assets/images/blog-main-img.webp" alt="blog-img" width="425" height="340">
                </div>
                <div class="info-content">
                    <a href="#" aria-label="badge" class="badge">Technology</a>
                    <a href="#" aria-label="product-title" class="product-title">
                        <h4>Augmented and Virtual Reality Challenges and Future Trends Virtual Reality Shopping</h4>
                    </a>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                    <div class="date-time">
                        <span class="date">August 30, 2022</span>
                        <span class="time">4<span>Mins read</span></span>
                        <a href="#" class="read-more" aria-label="read-more">
                            Read more
                            <img src="assets/images/icons/arrow-orange.svg" alt="arrow-right" width="14" height="14">
                        </a>
                    </div>
                </div>
            </div>

            <div class="blog-wrapper">
                <?php for($i=0; $i<12; $i++) { ?>
                    <div class="blog-box">
                        <div class="img-box">
                            <img src="assets/images/blog-img4.webp" alt="blog-img" width="316" height="237">
                        </div>
                        <a href="#" aria-label="badge" class="badge">Technology</a>
                        <a href="#" aria-label="product-title" class="product-title">
                            <h4>The latest technologies to be used for VR in 2022</h4>
                        </a>
                        <p class="para">
                            Donec rhoncus quis diam sit amet faucibus. Vivamus pellentesque, sem sed convallis ultricies, ante eros laoreet libero, vitae suscipit lorem turpis sit amet lectus.
                        </p>
                        <div class="date-time">
                            <span class="date">August 30, 2022</span>
                            <span class="time">4<span>Mins read</span></span>
                            <a href="#" class="read-more" aria-label="read-more">Read more</a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="pagnination">
                <ul>
                    <li>
                        <a href="#" aria-label="previous">
                            <img src="assets/images/icons/prev.svg" alt="previous-arrow" width="7" height="12">
                        </a>
                    </li>
                    <li class="active">
                        <a href="#" aria-label="page-number">1</a>
                    </li>
                    <li>
                        <a href="#" aria-label="page-number">2</a>
                    </li>
                    <li>
                        <a href="#" aria-label="page-number">3</a>
                    </li>
                    <li>
                        <a href="#" aria-label="page-number">4</a>
                    </li>
                    <li>
                        <a href="#" aria-label="page-number">5</a>
                    </li>
                    <li>
                        <a href="#" aria-label="page-number">6</a>
                    </li>
                    <li>
                        <a href="#" aria-label="next">
                            <img src="assets/images/icons/next.svg" alt="next-arrow" width="7" height="12">
                        </a>
                    </li>
                </ul>
            </div>

        </div>
        <div class="right-col">
            <div class="trending-news">
                <h5>Trending News</h5>
                <div>
                    <?php for($i=0; $i<4; $i++) { ?>
                        <div class="trending-box">
                            <a href="#" aria-label="trending-blog-img" class="trending-blog-img">
                                <img src="assets/images/trending-blog.webp" alt="trending-img" width="84" height="63">
                            </a>
                            <div class="info-right">
                                <a class="trending-title" href="#">The fate of Elon Musks deal to buy Twitter</a>
                                <div class="date-time">
                                    <span class="date">August 30, 2022</span>
                                    <span class="time">3Mins read</span>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="popular-tags">
                <h5>Popular Tags</h5>
                <ul>
                    <li>
                        <a href="#" aria-label="popular-tags">Games</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Electronics</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Videos</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Cellphone</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Indoor</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">VGA Card</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">USB</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Lightning</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Camera</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Window</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Air Vent</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Bedroom</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Laptop</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Dashboard</a>
                    </li>
                    <li>
                        <a href="#" aria-label="popular-tags">Keyboard</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>


<?php include "footer.php"; ?>