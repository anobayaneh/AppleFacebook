<?php
$brandName = "Coziest Brand Clothing";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $brandName; ?></title>
    <link rel="stylesheet" href="files/coziest/style.css">
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="nav">
            <div class="logo">
                <img src="files/coziest/logo-transparent.png" class="nav-logo" alt="Coziest Logo">
            </div>

            <div class="menu-toggle" onclick="toggleMenu()">☰</div>

            <nav id="mobileNav">
                <a href="#products">Shop</a>
                <a href="#collection">Latest Drop</a>
                <a href="#influencer">Apply</a>
                <a href="#about">About</a>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <video autoplay muted loop playsinline class="bg-video">
            <source src="files/coziest/hero.mp4" type="video/mp4">
        </video>

        <div class="container hero-content">
            <span class="badge">NEW SEASON • STREETWEAR • COZIEST</span>
            <h1>Stay Cozy. <span>Stay Stylish.</span></h1>
            <p>
                Modern streetwear built for comfort and confidence.
                Explore our featured pieces, newest drops, and creator collaborations.
            </p>

            <div class="hero-buttons">
                <a href="#products" class="btn primary">Shop Now</a>
                <a href="#influencer" class="btn secondary">Apply as Model</a>
            </div>

            <div class="divider"></div>

            <div class="stats">
                <div>
                    <h3>04</h3>
                    <p>Featured Pieces</p>
                </div>
                <div>
                    <h3>03</h3>
                    <p>Latest Drops</p>
                </div>
                <div>
                    <h3>24/7</h3>
                    <p>Style Energy</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section id="products" class="products">
        <div class="container">
            <span class="section-label">NEW ARRIVALS</span>
            <h2>Featured Products</h2>
            <p class="section-desc">
                Discover premium essentials made for comfort, confidence, and everyday street style.
            </p>

            <div class="product-grid">
                <div class="product-card">
                    <span class="sale">NEW</span>
                    <img src="files/coziest/hoodie1.jpg" alt="Oversized Hoodie">
                    <div class="product-info">
                        <small>COZIEST</small>
                        <h3>Oversized Hoodie</h3>
                        <div class="rating">★★★★★ <span>(89)</span></div>
                        <div class="price">
                            <span class="new">₱1,299</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <span class="sale">NEW</span>
                    <img src="files/coziest/shirt1.jpg" alt="Minimal Tee">
                    <div class="product-info">
                        <small>COZIEST</small>
                        <h3>Minimal Tee</h3>
                        <div class="rating">★★★★★ <span>(74)</span></div>
                        <div class="price">
                            <span class="new">₱699</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <span class="sale">TRENDING</span>
                    <img src="files/coziest/pants1.jpg" alt="Street Pants">
                    <div class="product-info">
                        <small>COZIEST</small>
                        <h3>Street Pants</h3>
                        <div class="rating">★★★★★ <span>(63)</span></div>
                        <div class="price">
                            <span class="new">₱999</span>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <span class="sale">BEST SELLER</span>
                    <img src="files/coziest/poloshirt.jpg" alt="Polo Shirt">
                    <div class="product-info">
                        <small>COZIEST</small>
                        <h3>Polo Shirt</h3>
                        <div class="rating">★★★★★ <span>(58)</span></div>
                        <div class="price">
                            <span class="new">₱1,499</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- LATEST DROP -->
    <section id="collection" class="models">
        <div class="container">
            <span class="section-label">LATEST DROP</span>
            <h2>Drops</h2>
            <p class="section-desc">
                Explore themed releases inspired by comfort, minimalism, and modern streetwear culture.
            </p>

            <div class="models-grid">
                <div class="model-card">
                    <img src="files/coziest/collection1.jpg" alt="Winter Drop">
                    <div class="overlay">
                        <span class="tag">DROP 01</span>
                        <h3>Winter Drop</h3>
                        <p>Layered comfort, strong silhouettes, and cold-season energy.</p>
                    </div>
                </div>

                <div class="model-card">
                    <img src="files/coziest/collection2.jpg" alt="Minimal Collection">
                    <div class="overlay">
                        <span class="tag">DROP 02</span>
                        <h3>Minimal Collection</h3>
                        <p>Clean fits, neutral tones, and everyday essentials with a premium feel.</p>
                    </div>
                </div>

                <div class="model-card">
                    <img src="files/coziest/collection3.jpg" alt="Street Collection">
                    <div class="overlay">
                        <span class="tag">DROP 03</span>
                        <h3>Street Collection</h3>
                        <p>Confident pieces built for movement, attitude, and creator-driven style.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- INFLUENCER -->
    <section id="influencer" class="models">
        <div class="container">
            <span class="section-label">COLLABORATE WITH US</span>
            <h2>Apply as a Model / Influencer</h2>
            <p class="section-desc">
                Join our campaigns, promote products, and become part of the Coziest creative community.
            </p>

            <div class="models-grid">
                <div class="model-card">
                    <img src="files/coziest/influencer1.jpg" alt="Fashion Campaigns">
                    <div class="overlay">
                        <span class="tag">CAMPAIGNS</span>
                        <h3>Fashion Campaigns</h3>
                        <p>Join photoshoots and represent the brand in our seasonal releases.</p>
                    </div>
                </div>

                <div class="model-card">
                    <img src="files/coziest/influencer2.jpg" alt="Product Promotion">
                    <div class="overlay">
                        <span class="tag">PROMOTION</span>
                        <h3>Product Promotion</h3>
                        <p>Create content and showcase Coziest pieces through your social platforms.</p>
                    </div>
                </div>

                <div class="model-card">
                    <img src="files/coziest/influencer3.jpg" alt="Brand Ambassador">
                    <div class="overlay">
                        <span class="tag">AMBASSADOR</span>
                        <h3>Brand Ambassador</h3>
                        <p>Be part of our influencer team and grow with the brand long-term.</p>
                    </div>
                </div>
            </div>

            <div class="pre-benefits-cta">
                <p class="mini-text">Ready to work with <?php echo $brandName; ?>?</p>
                <a href="apply.php" class="btn primary big">Apply Now</a>
            </div>
        </div>
    </section>

    <!-- BENEFITS -->
    <section class="benefits">
        <div class="container">
            <span class="section-label">WHY COZIEST</span>
            <h2>Built for Comfort, Style, and Presence</h2>
            <p class="section-desc">
                Our brand focuses on quality materials, clean aesthetics, and a modern streetwear identity that feels premium and wearable.
            </p>

            <div class="benefits-grid">
                <div class="benefit-card red">
                    <div class="icon red-bg">★</div>
                    <h3>Premium Comfort</h3>
                    <p>Carefully selected pieces designed for daily wear and long-lasting comfort.</p>
                    <div class="tags">
                        <span>Soft Fabric</span>
                        <span>Relaxed Fit</span>
                    </div>
                </div>

                <div class="benefit-card blue">
                    <div class="icon blue-bg">✦</div>
                    <h3>Modern Streetwear</h3>
                    <p>Minimal yet expressive looks inspired by current youth and creator-driven fashion culture.</p>
                    <div class="tags">
                        <span>Trend Driven</span>
                        <span>Timeless</span>
                    </div>
                </div>

                <div class="benefit-card green">
                    <div class="icon green-bg">✓</div>
                    <h3>Creator Friendly</h3>
                    <p>Perfect for influencers, stylists, and models who want to collaborate with a bold brand identity.</p>
                    <div class="tags">
                        <span>Campaign Ready</span>
                        <span>Brand Growth</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="join">
        <div class="container join-container">
            <div class="join-left">
                <span class="join-label">ABOUT THE BRAND</span>
                <h2>Coziest Brand Clothing</h2>
                <p class="join-desc">
                    Coziest Brand Clothing focuses on comfort, simplicity, and modern fashion.
                    Designed for everyday wear and street style, the brand aims to build a strong visual identity through fashion, creativity, and collaboration.
                </p>

                <div class="join-buttons">
                    <a href="#products" class="btn primary">Explore Products</a>
                    <a href="#influencer" class="btn-outline">Work With Us</a>
                </div>
            </div>

            <div class="join-right">
                <div class="contact-card">
                    <div class="icon email">@</div>
                    <div>
                        <h4>Email Us</h4>
                        <p>coziestbrand@email.com</p>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="icon tiktok">♪</div>
                    <div>
                        <h4>TikTok</h4>
                        <p>@coziestbrand</p>
                    </div>
                </div>

                <div class="contact-card">
                    <div class="icon telegram">✈</div>
                    <div>
                        <h4>Collaborations</h4>
                        <p>Apply for campaigns and brand partnerships</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-left">
                <div class="logo">
                    <img src="files/coziest/logo-transparent.png" class="nav-logo" alt="Coziest Logo">
                </div>
                <p>
                    Modern streetwear built for comfort, confidence, and creative expression.
                </p>
            </div>

            <div class="footer-links">
                <h4>QUICK LINKS</h4>
                <a href="#products">Shop</a>
                <a href="#collection">Drops</a>
                <a href="#influencer">Apply</a>
                <a href="#about">About</a>
            </div>

            <div class="footer-contact">
                <h4>CONTACT</h4>
                <p>Email: coziestbrand@email.com</p>
                <p>TikTok: @coziestbrand</p>
                <p>Instagram: @coziestbrand</p>
            </div>
        </div>

        <div class="footer-bottom container">
            <span>© 2026 <?php echo $brandName; ?></span>
            <span>All Rights Reserved</span>
        </div>
    </footer>

    <script>
        function toggleMenu() {
            document.getElementById("mobileNav").classList.toggle("active");
        }
    </script>

</body>
</html>