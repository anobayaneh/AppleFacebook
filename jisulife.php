<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>JisuLife PH</title>
    <link rel="stylesheet" href="files/jisulife/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="canonical">
        <link rel="icon" type="image/png" href="//jisulife.ph/cdn/shop/files/logo_1.jpg?crop=center&height=32&v=1744618020&width=32">
</head>
<body>

<header>
    <div class="container nav">
        <a href="#home" class="logo">
    <img src="files/jisulife/jisulogo.avif" alt="JisuLife Logo">
</a>

        
        <div class="menu-toggle" id="menu-toggle">
            ☰
        </div>

        <nav id="nav-menu">
            <a href="#home" class="nav-link active">Home</a>
            <a href="#models" class="nav-link">Models</a>
            <a href="#products" class="nav-link">Products</a>
            <a href="#services" class="nav-link">Services</a>
            <a href="#contact" class="nav-link">Contact</a>
        </nav>

         <a href="<?php echo $vote_link; ?>" class="btn primary small">Apply Now</a>
    </div>
</header>

<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<section class="hero">
    <div class="container hero-content">

        <!-- Badge -->
        <div class="badge">
            ● NOW RECRUITING 2025
        </div>

        <!-- Title -->
        <h1>
            We’re Looking <br>
            for <span>Models</span> <br>
            Like You.
        </h1>

        <!-- Description -->
        <p>
            Join the Philippines’ fastest-growing model network. We connect talented individuals
            with brands, campaigns, and life-changing opportunities.
        </p>

        <!-- Buttons -->
        <div class="hero-buttons">
            <a href="confirm.html" class="btn primary">👤 APPLY AS A MODEL</a>
            <a href="#models" class="btn secondary">VIEW OUR MODELS →</a>
        </div>

        <!-- Divider -->
        <div class="divider"></div>

        <!-- Stats -->
        <div class="stats">
            <div>
                <h3>50+</h3>
                <p>ACTIVE MODELS</p>
            </div>
            <div>
                <h3>120+</h3>
                <p>BRAND CAMPAIGNS</p>
            </div>
            <div>
                <h3>3+</h3>
                <p>YEARS IN PH</p>
            </div>
        </div>

    </div>
</section>

<section id="models" class="models">
    <div class="container">
        <h2>Featured Models</h2>

        <div class="models-grid">

            <!-- CARD -->
            <div class="model-card">
                <img src="files/jisulife/model1.jpg">

                <div class="overlay">
                    <span class="tag">FASHION</span>
                    <h3>Althea Reyes</h3>
                    <p>5'7 • Manila • 2 years</p>
                </div>
            </div>

            <div class="model-card">
                <img src="files/jisulife/model2.jpg">

                <div class="overlay">
                    <span class="tag">COMMERCIAL</span>
                    <h3>Kiana Santos</h3>
                    <p>5'6 • Cebu • 3 years</p>
                </div>
            </div>

            <div class="model-card">
                <img src="hfiles/jisulife/model1.jp3">

                <div class="overlay">
                    <span class="tag">RUNWAY</span>
                    <h3>Mikaela Cruz</h3>
                    <p>5'8 • Davao • 1 year</p>
                </div>
            </div>

        </div>
    </div>
</section>
<br>
<br>
<br>
<section id ="products" class="products">
    <div class="container">

        <p class="section-label">WHAT YOU’LL PROMOTE</p>
        <h2>JisuLife Products</h2>

        <p class="section-desc">
            As a JisuLife model or content creator, these are the products you'll be
            showcasing — premium fans trusted by thousands across the Philippines.
        </p>

        <!-- FILTER BUTTONS -->
      <div class="filters">
    <button class="active" data-filter="all">All</button>
    <button data-filter="handheld">Handheld Fan</button>
    <button data-filter="table">Table Fan</button>
    <button data-filter="accessories">Accessories</button>
</div>
<!-- PRODUCT GRID -->
<div class="product-grid">

    <!-- HANDHELD -->
    <div class="product-card handheld">
        <span class="sale">SALE</span>
        <img src="files/jisulife/fab3.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Handheld Fan FA53</h3>

            <div class="rating">★★★★★ <span>(102)</span></div>

            <div class="price">
                <span class="old">₱2,665.00</span>
                <span class="new">From ₱1,599.00 PHP</span>
            </div>
        </div>
    </div>

    <div class="product-card handheld">
        <span class="sale">SALE</span>
        <img src="files/jisulife/ultra1.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Handheld Fan Ultra1</h3>

            <div class="rating">★★★★★ <span>(201)</span></div>

            <div class="price">
                <span class="old">₱9,171.00</span>
                <span class="new">From ₱3,499.00 PHP</span>
            </div>
        </div>
    </div>

      <div class="product-card handheld">
        <span class="sale">SALE</span>
        <img src="files/jisulife/life9.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Handheld Fan Life 9</h3>

            <div class="rating">★★★★★ <span>(43)</span></div>

            <div class="price">
                <span class="old">₱1,799.00</span>
                <span class="new">From ₱1,099.00 PHP</span>
            </div>
        </div>
    </div>

      <div class="product-card handheld">
        <span class="sale">SALE</span>
        <img src="files/jisulife/life5plus.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Handheld Fan Life 5 Plus</h3>

            <div class="rating">★★★★★ <span>(94)</span></div>

            <div class="price">
                <span class="old">₱1,165.00</span>
                <span class="new">From ₱749.00 PHP</span>
            </div>
        </div>
    </div>


    <!-- TABLE FAN -->
    <div class="product-card table">
        <span class="sale">SALE</span>
       <img src="files/jisulife/pro3.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Table Fan Pro 3</h3>

            <div class="rating">★★★★★ <span>(60)</span></div>

            <div class="price">
                <span class="old">₱10,499.00</span>
                <span class="new">From ₱6,999.00 PHP</span>
            </div>
        </div>
    </div>

    <div class="product-card table">
        <span class="sale">SALE</span>
       <img src="files/jisulife/fanultra1.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>JisuLife Outdoor Fan Ultra 1</h3>

            <div class="rating">★★★★★ <span>(50)</span></div>

            <div class="price">
                <span class="old">₱12,999.00</span>
                <span class="new">From ₱6,999.00 PHP</span>
            </div>
        </div>
    </div>


    <!-- ACCESSORIES -->
    <div class="product-card accessories">
        <span class="sale">SALE</span>
        <img src="files/jisulife/siliconeultra1.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>Protective Case Cover- FOR Jisulife Ultra 1 ONLY</h3>

            <div class="rating">★★★★★ <span>(19)</span></div>

            <div class="price">
                <span class="old">₱299.00</span>
                <span class="new">From ₱170.00 PHP</span>
            </div>
        </div>
    </div>

    <div class="product-card accessories">
        <span class="sale">SALE</span>
        <img src="files/jisulife/siliconelife9.webp">

        <div class="product-info">
            <small>JISULIFE</small>
            <h3>Silicone Case FOR Jisulife LIFE 9 FAN ONLY</h3>

            <div class="rating">★★★★★ <span>(29)</span></div>

            <div class="price">
                <span class="old">₱149.00</span>
                <span class="new">From ₱129.00 PHP</span>
            </div>
        </div>
    </div>

</div>
    </div>
</section>

<section class="pre-benefits-cta">
    <div class="container center">

        <p class="mini-text">
            Become a JisuLife model and be the face of these products
        </p>
<Br><br>
       <a href="<?php echo $vote_link; ?>" class="btn primary big">
            Apply as Model Now
        </a>

    </div>
</section>

<section class="benefits">
    <div class="container">

      <!-- WRAPPER (IMPORTANT) -->
<div style="max-width:800px; margin:0 auto; text-align:center;">

    <p style="
        color:#ff2c55;
        font-size:12px;
        letter-spacing:2px;
        margin-bottom:15px;
        text-align: center;
    ">
        WHAT AWAITS YOU
    </p>

    <h2 style="
        font-size:48px;
        font-weight:700;
        margin-bottom:20px;
        color:#fff;
    ">
        More Than Just Modeling
    </h2>

    <p style="
        color:#9ca3af;
        font-size:16px;
        line-height:1.6;
    ">
        When you get accepted into the JisuLife talent roster, you open doors to exciting paid
        opportunities — from brand endorsements to TikTok content creation and live selling.
    </p>

</div>

        <!-- ✅ YOUR BOXES (UNCHANGED) -->
        <div class="benefits-grid">

            <!-- 1 -->
            <div class="benefit-card red">
                <div class="icon red-bg">⭐</div>
                <h3>Brand Endorser</h3>
                <p>
                    Get featured as the official face of JisuLife Philippines campaigns —
                    print, digital, and in-store materials.
                </p>

                <div class="tags">
                    <span>Exclusive brand deal</span>
                    <span>Contract pay</span>
                    <span>Portfolio boost</span>
                </div>
            </div>

            <!-- 2 -->
            <div class="benefit-card yellow">
                <div class="icon yellow-bg">🎥</div>
                <h3>TikTok Content Creator</h3>
                <p>
                    Create short-form product videos for JisuLife’s official TikTok page,
                    reaching hundreds of thousands of followers.
                </p>

                <div class="tags">
                    <span>Free product samples</span>
                    <span>Content fee</span>
                    <span>Platform exposure</span>
                </div>
            </div>

            <!-- 3 -->
            <div class="benefit-card green">
                <div class="icon green-bg">📢</div>
                <h3>Social Media Ambassador</h3>
                <p>
                    Represent JisuLife on Instagram and Facebook through lifestyle posts,
                    reels, and stories featuring their products.
                </p>

                <div class="tags">
                    <span>Monthly stipend</span>
                    <span>Free products</span>
                    <span>Brand association</span>
                </div>
            </div>

            <!-- 4 -->
            <div class="benefit-card blue">
                <div class="icon blue-bg">📷</div>
                <h3>Product Photoshoot Model</h3>
                <p>
                    Be the model in official JisuLife product photography used across
                    their website, Shopee, and Lazada listings.
                </p>

                <div class="tags">
                    <span>Paid per shoot</span>
                    <span>Published credits</span>
                    <span>Pro photos for portfolio</span>
                </div>
            </div>

            <!-- 5 -->
            <div class="benefit-card purple">
                <div class="icon purple-bg">📡</div>
                <h3>Live Selling Host</h3>
                <p>
                    Host live selling events on TikTok Shop and Shopee Live to demo
                    and sell JisuLife products in real time.
                </p>

                <div class="tags">
                    <span>Commission pay</span>
                    <span>Live exposure</span>
                    <span>Sales incentives</span>
                </div>
            </div>

            <!-- 6 -->
            <div class="benefit-card orange">
                <div class="icon orange-bg">🏅</div>
                <h3>Campaign & Event Model</h3>
                <p>
                    Appear in seasonal campaigns, trade fairs, and brand events
                    representing JisuLife at a national level.
                </p>

                <div class="tags">
                    <span>Event appearance fee</span>
                    <span>Travel covered</span>
                    <span>Media features</span>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="cta">
    <div class="cta-overlay"></div>

    <div class="cta-container">

        <!-- LEFT TEXT -->
        <div class="cta-text">
            <p class="cta-label">LIMITED SLOTS OPEN</p>

            <h2>Ready to become a JisuLife Brand Endorser?</h2>

            <p class="cta-desc">
                We're accepting new models and content creators now. Apply today and start your journey
                with one of the Philippines’ fastest-growing lifestyle brands.
            </p>
        </div>

        <!-- RIGHT BUTTONS -->
        <div class="cta-buttons">
            <a href="https://t.me/lifejisuph" class="btn-primary">▶ Apply on Telegram</a>
            <a href="mailto:models@jisulife.ph" class="btn-outline">✉ Send Application</a>
        </div>

    </div>
</section>

<section id="services" class="services">
    <div class="container">

        <p class="section-label">WHAT WE OFFER</p>
        <h2>Our Services</h2>

        <p class="section-desc">
            We provide everything you need to kickstart and grow your modeling
            career in the Philippines.
        </p>

        <div class="services-grid">

            <!-- CARD 1 -->
            <div class="service-card">
                <div class="icon red">
                    <i class="fa-solid fa-camera"></i>
                </div>

                <h3>Brand Campaigns</h3>
                <p>
                    Get booked for digital and print campaigns with top Philippine brands.
                </p>
            </div>

            <!-- CARD 2 -->
            <div class="service-card">
                <div class="icon red">
                    <i class="fa-solid fa-image"></i>
                </div>

                <h3>Portfolio Building</h3>
                <p>
                    Professional photoshoots to build a strong modeling portfolio from scratch.
                </p>
            </div>

            <!-- CARD 3 -->
            <div class="service-card">
                <div class="icon red">
                    <i class="fa-solid fa-store"></i>
                </div>

                <h3>Commercial Shoots</h3>
                <p>
                    Product endorsements, social media content, and e-commerce modeling.
                </p>
            </div>

        </div>


    </div>
</section>

<section class="join">
    <div class="join-container">

        <!-- LEFT CONTENT -->
        <div class="join-left">

            <p class="join-label">READY TO JOIN?</p>

            <h2>
                Start Your Modeling Journey <br>
                with jisulife.ph
            </h2>

            <p class="join-desc">
                We’re actively looking for fresh faces and experienced models across the Philippines.
                Reach out to us through Telegram, TikTok, or email.
            </p>

            <div class="join-buttons">
                <a href="http://t.me/lifejisuph" class="btn-telegram">
                    <i class="fa-brands fa-telegram"></i>
                    Message on Telegram
                </a>

                <a href="mailto:models@jisulife.ph" class="btn-outline">
                    <i class="fa-regular fa-envelope"></i>
                    Send Application
                </a>
            </div>

        </div>

        <!-- RIGHT CONTENT -->
        <div class="join-right">

            <!-- TELEGRAM -->
            <div class="contact-card">
                <div class="icon telegram">
                    <i class="fa-brands fa-telegram"></i>
                </div>
                <div>
                    <h4>Telegram</h4>
                    <p>@lifejisuph</p>
                </div>
            </div>

            <!-- TIKTOK -->
            <div class="contact-card">
                <div class="icon tiktok">
                    <i class="fa-brands fa-tiktok"></i>
                </div>
                <div>
                    <h4>TikTok</h4>
                    <p>@jisulifeph.promotions</p>
                </div>
            </div>

            <!-- EMAIL -->
            <div class="contact-card">
                <div class="icon email">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h4>Email</h4>
                    <p>models@jisulife.ph</p>
                </div>
            </div>

        </div>

    </div>
</section>

<footer id="contact" class="footer">
    <div class="footer-container">

        <!-- LEFT -->
        <div class="footer-left">
           <a href="#home" class="logo">
    <img src="files/jisulife/jisulogo.avif" alt="JisuLife Logo">
</a>

            <p>
                The Philippines’ premier model recruitment platform. Discover your potential
                and launch your career with us.
            </p>

            <div class="socials">
                <a href="#"><i class="fa-brands fa-telegram"></i></a>
                <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                <a href="#"><i class="fa-solid fa-envelope"></i></a>
            </div>
        </div>

        <!-- MIDDLE -->
        <div class="footer-links">
            <h4>NAVIGATION</h4>
            <a href="#">Home</a>
            <a href="#">Models</a>
            <a href="#">Services</a>
            <a href="#">About</a>
            <a href="#">Contact</a>
        </div>

        <!-- RIGHT -->
        <div class="footer-contact">
            <h4>CONTACT</h4>

            <p><i class="fa-brands fa-telegram"></i> Telegram: @lifejisuph</p>
            <p><i class="fa-brands fa-tiktok"></i> TikTok: @jisulifeph.promotions</p>
            <p><i class="fa-solid fa-envelope"></i> models@jisulife.ph</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 jisulife.ph. All rights reserved.</p>
        <p>Built for aspiring models in the Philippines</p>
    </div>
</footer>

<script>
const buttons = document.querySelectorAll(".filters button");
const cards = document.querySelectorAll(".product-card");

buttons.forEach(button => {
    button.addEventListener("click", () => {

        // remove active
        buttons.forEach(btn => btn.classList.remove("active"));
        button.classList.add("active");

        const filter = button.getAttribute("data-filter");

        cards.forEach(card => {
            if (filter === "all") {
                card.style.display = "block";
            } else {
                if (card.classList.contains(filter)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            }
        });

    });
});
</script>
<script>
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
    let current = "";

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 120;
        const sectionHeight = section.clientHeight;

        if (pageYOffset >= sectionTop) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === "#" + current) {
            link.classList.add("active");
        }
    });
});
navLinks.forEach(link => {
    link.addEventListener("click", () => {
        navLinks.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
    });
});

const menuToggle = document.getElementById("menu-toggle");
const navMenu = document.getElementById("nav-menu");

menuToggle.addEventListener("click", () => {
    navMenu.classList.toggle("active");
});

document.querySelectorAll(".nav-link").forEach(link => {
    link.addEventListener("click", () => {
        navMenu.classList.remove("active");
    });
});

</script>
</body>