<?php
// index.php - Main Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rayyan_Couture | Luxury Wedding Suits</title>
    <meta name="description" content="Rayyan_Couture - Premium luxury wedding suits crafted with precision. Custom-fit designs starting from ₨20,000.">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,700&family=Poppins:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700&family=Poppins:wght@200;300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=Great+Vibes&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Preloader -->
<div id="preloader">
    <div class="preloader-logo">
        <img src="images/logo2.png" alt="Rayyan Couture">
    </div>
    <div class="preloader-line"></div>
</div>

<!-- Custom Cursor -->
<div class="cursor" id="cursor"></div>
<div class="cursor-follower" id="cursorFollower"></div>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="menuOverlay" onclick="closeMobileMenu()"></div>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <button class="mobile-menu-close" onclick="closeMobileMenu()">
        <i class="fas fa-times"></i>
    </button>
    <a href="#hero" onclick="closeMobileMenu()">Home</a>
    <a href="#about" onclick="closeMobileMenu()">About</a>
    <a href="#collections" onclick="closeMobileMenu()">Collections</a>
    <a href="#gallery" onclick="closeMobileMenu()">Gallery</a>
    <a href="#testimonials" onclick="closeMobileMenu()">Reviews</a>
    <a href="#booking" onclick="closeMobileMenu()">Book Consultation</a>
    <a href="#footer" onclick="closeMobileMenu()">Contact</a>
</div>

<!-- Navigation -->
<nav id="navbar">
    <div class="nav-container">
        <a href="#hero" class="nav-logo">
            <!-- Option 1: Image only -->
            <img src="images/logo2.png" alt="Rayyan Couture" class="logo-img">
            
            <!-- Option 2: Image + text beside it -->
            <!-- <img src="your-logo.png" alt="Rayyan Couture" class="logo-img">
            <div class="logo-text">
                <span class="logo-main">Rayyan_Couture</span>
                <span class="logo-sub">Est. 2020 · Luxury Atelier</span>
            </div> -->
        </a>
        <ul class="nav-menu">
            <li><a href="#about">About</a></li>
            <li><a href="#collections">Collections</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#testimonials">Reviews</a></li>
            <li><a href="#booking" class="nav-cta">Book Consultation</a></li>
        </ul>
        <div class="hamburger" id="hamburger" onclick="openMobileMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<!-- ==================== HERO SECTION ==================== -->
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-pattern"></div>
    <div class="hero-float-1"></div>
    <div class="hero-float-2"></div>
    <div class="hero-float-3"></div>
    <div class="hero-side-lines">
        <div class="hero-side-line"></div>
        <div class="hero-side-line"></div>
        <div class="hero-side-line"></div>
    </div>
    <div class="hero-year">Since 2020</div>

    <!-- ✅ CAROUSEL BACKGROUND SLIDER -->
    <div class="hero-carousel">
        <div class="hero-carousel-track">
            <div class="hero-slide active" style="background-image: url('images/slide1.jpg')"></div>
            <div class="hero-slide" style="background-image: url('images/slide2.jpg')"></div>
            <div class="hero-slide" style="background-image: url('images/slide3.jpg')"></div>
            <div class="hero-slide" style="background-image: url('images/slide4.jpg')"></div>
        </div>

        <!-- Overlay -->
        <div class="hero-carousel-overlay"></div>

        <!-- Prev / Next Arrows -->
        <button class="carousel-btn carousel-prev" aria-label="Previous">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="carousel-btn carousel-next" aria-label="Next">
            <i class="fas fa-chevron-right"></i>
        </button>

        <!-- Dots -->
        <div class="carousel-dots">
            <button class="carousel-dot active" data-index="0" aria-label="Slide 1"></button>
            <button class="carousel-dot" data-index="1" aria-label="Slide 2"></button>
            <button class="carousel-dot" data-index="2" aria-label="Slide 3"></button>
            <button class="carousel-dot" data-index="3" aria-label="Slide 4"></button>
        </div>

        <!-- Slide Counter -->
        <div class="carousel-counter">
            <span class="carousel-current">01</span>
            <span class="carousel-separator">/</span>
            <span class="carousel-total">04</span>
        </div>

        <!-- Progress Bar -->
        <div class="carousel-progress">
            <div class="carousel-progress-bar"></div>
        </div>
    </div>

    <div class="hero-content">
        <div class="hero-badge" data-aos="fade-down" data-aos-duration="800">
            <div class="hero-badge-dot"></div>
            <span>Premium Wedding Couture</span>
            <div class="hero-badge-dot"></div>
        </div>

        <h1 class="hero-title" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            Crafted for Your<br>
            <span class="hero-title-gold">Perfect Wedding</span><br>
            Moment
        </h1>

        <div class="hero-divider" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
            <div class="hero-divider-line"></div>
            <div class="hero-divider-diamond"></div>
            <div class="hero-divider-line"></div>
        </div>

        <p class="hero-subtitle" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
            Rayyan_Couture redefines elegance with premium wedding suits<br>
            tailored for the modern groom. Starting from 
            <strong style="color: var(--gold);">₨20,000</strong>
        </p>

        <div class="hero-buttons" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
            <a href="#booking" class="btn-primary">
                <i class="fas fa-calendar-check"></i>
                Book Consultation
            </a>
            <a href="#collections" class="btn-secondary">
                <i class="fas fa-gem"></i>
                Explore Collection
            </a>
        </div>
    </div>

   

</section>
<!-- MARQUEE -->
<div class="marquee-section">
    <div class="marquee-track">
        <div class="marquee-item">WEDDING SUITS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">RECEPTION SUITS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">CLASSIC TUXEDOS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">INDO-WESTERN <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">BESPOKE TAILORING <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">LUXURY COUTURE <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">WEDDING SUITS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">RECEPTION SUITS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">CLASSIC TUXEDOS <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">INDO-WESTERN <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">BESPOKE TAILORING <i class="fas fa-diamond"></i></div>
        <div class="marquee-item">LUXURY COUTURE <i class="fas fa-diamond"></i></div>
    </div>
</div>
<!-- ==================== LOOKBOOK SECTION ==================== -->
<section class="lookbook-section" id="lookbook">

    <!-- BG Effects -->
    <div class="lookbook-bg"></div>
    <div class="lookbook-pattern"></div>
    <div class="lookbook-watermark">2025</div>
    <div class="lookbook-top-line"></div>

    <div class="container">

       <!-- ===== HEADER ===== -->
<div class="lookbook-header-wrapper">

    <!-- Background Image Layer -->
    <div class="lookbook-header-bg">
        <img src="images/look.jpg" alt="Lookbook Header Background">
        <div class="lookbook-header-bg-overlay"></div>
    </div>

    <!-- Corner Decorations -->
    <div class="lookbook-corner lookbook-corner-tl"></div>
    <div class="lookbook-corner lookbook-corner-tr"></div>
    <div class="lookbook-corner lookbook-corner-bl"></div>
    <div class="lookbook-corner lookbook-corner-br"></div>

    <!-- Gold Lines -->
    <div class="lookbook-header-line-top"></div>
    <div class="lookbook-header-line-bottom"></div>

    <!-- HEADER CONTENT -->
    <div class="lookbook-header" data-aos="fade-up" data-aos-duration="900">

        <div class="lookbook-header-left">
            <div class="lookbook-season-tag">
                <div class="lookbook-season-dot"></div>
                <span>2025 Bridal Season Collection</span>
            </div>
            <h2 class="lookbook-title">
                The Rayyan<br>
                <em>Style Lookbook</em>
            </h2>
        </div>

        <div class="lookbook-header-right">
            <p class="lookbook-header-desc">
                Each look is a statement. Each suit, a masterpiece. 
                Explore our curated collection of luxury wedding styles 
                for the discerning groom.
            </p>
            <a href="#collections" class="lookbook-view-all">
                View All Styles
                <div class="lookbook-view-all-arrow">
                    <i class="fas fa-arrow-right"></i>
                </div>
            </a>
        </div>

    </div>

    <!-- FILTER BAR INSIDE WRAPPER -->
    <div class="lookbook-filter-bar" data-aos="fade-up" data-aos-delay="100">
        <button class="filter-pill active" data-filter="all">
            <i class="fas fa-th"></i>
            All Looks
        </button>
        <button class="filter-pill" data-filter="wedding">
            <i class="fas fa-ring"></i>
            Wedding
        </button>
        <button class="filter-pill" data-filter="reception">
            <i class="fas fa-glass-cheers"></i>
            Reception
        </button>
        <button class="filter-pill" data-filter="tuxedo">
            <i class="fas fa-star"></i>
            Tuxedo
        </button>
        <button class="filter-pill" data-filter="indo-western">
            <i class="fas fa-crown"></i>
            Indo-Western
        </button>
        <button class="filter-pill" data-filter="bespoke">
            <i class="fas fa-gem"></i>
            Bespoke
        </button>
    </div>

</div>


        <!-- ===== MAGAZINE GRID ===== -->
        <div class="lookbook-grid" data-aos="fade-up" data-aos-delay="150">

            <!-- CARD 1: Large feature -->
            <div class="look-card large">
                <div class="look-card-image">
                    <!-- Replace src with your image -->
                    <div class="look-card-placeholder">
                        <img src="images/grid1.jpg" alt="Royal Obsidian Groom">
                    </div>
                </div>
                <div class="look-card-overlay"></div>
                <div class="look-card-shimmer"></div>

                <div class="look-card-top">
                    <div class="look-card-tag">Featured Look</div>
                    <div class="look-card-new">New</div>
                </div>

                <div class="look-card-info">
                    <div class="look-card-category">Wedding Collection</div>
                    <span class="look-card-name">
                        The Royal<br>Obsidian Groom
                    </span>
                    <div class="look-card-detail">
                        <span class="look-card-price">₨55,000</span>
                        <a href="#booking" class="look-card-btn">
                            <i class="fas fa-eye"></i>
                            View Look
                        </a>
                    </div>
                </div>
            </div>

            <!-- CARD 2: Medium top right -->
            <div class="look-card medium">
                <div class="look-card-image">
                    <div class="look-card-placeholder">
                       <img src="images/wed suits.jpg" alt="Midnight-baron">
                    </div>
                </div>
                <div class="look-card-overlay"></div>
                <div class="look-card-shimmer"></div>

                <div class="look-card-top">
                    <div class="look-card-tag">Classic Tuxedo</div>
                </div>

                <div class="look-card-info">
                    <div class="look-card-category">Reception</div>
                    <span class="look-card-name">Midnight Baron</span>
                    <div class="look-card-detail">
                        <span class="look-card-price">₨38,000</span>
                        <a href="#booking" class="look-card-btn">
                            <i class="fas fa-eye"></i>
                            View
                        </a>
                    </div>
                </div>
            </div>

            <!-- CARD 3: Medium bottom right top -->
            <div class="look-card medium">
                <div class="look-card-image">
                    <div class="look-card-placeholder">
                        <img src="images/indo.jpg" alt="indo-western">
                    </div>
                </div>
                <div class="look-card-overlay"></div>
                <div class="look-card-shimmer"></div>

                <div class="look-card-top">
                    <div class="look-card-tag">Indo-Western</div>
                    <div class="look-card-new">Hot</div>
                </div>

                <div class="look-card-info">
                    <div class="look-card-category">Fusion</div>
                    <span class="look-card-name">The Golden Era</span>
                    <div class="look-card-detail">
                        <span class="look-card-price">₨32,000</span>
                        <a href="#booking" class="look-card-btn">
                            <i class="fas fa-eye"></i>
                            View
                        </a>
                    </div>
                </div>
            </div>

            <!-- CARD 4: Medium bottom right -->
            <div class="look-card medium">
                <div class="look-card-image">
                    <div class="look-card-placeholder">
                       <img src="images/gold1.jpg" alt="Sherwani">
                    </div>
                </div>
                <div class="look-card-overlay"></div>
                <div class="look-card-shimmer"></div>

                <div class="look-card-top">
                    <div class="look-card-tag">Sherwani</div>
                </div>

                <div class="look-card-info">
                    <div class="look-card-category">Wedding</div>
                    <span class="look-card-name">Ivory Legend</span>
                    <div class="look-card-detail">
                        <span class="look-card-price">₨45,000</span>
                        <a href="#booking" class="look-card-btn">
                            <i class="fas fa-eye"></i>
                            View
                        </a>
                    </div>
                </div>
            </div>

            <!-- CARD 5: Medium -->
            <div class="look-card medium">
                <div class="look-card-image">
                    <div class="look-card-placeholder">
                       <img src="images/bespoke.jpg" alt="bespoke">
                    </div>
                </div>
                <div class="look-card-overlay"></div>
                <div class="look-card-shimmer"></div>

                <div class="look-card-top">
                    <div class="look-card-tag">Bespoke</div>
                    <div class="look-card-new">Elite</div>
                </div>

                <div class="look-card-info">
                    <div class="look-card-category">Grand Couture</div>
                    <span class="look-card-name">Velvet Prince</span>
                    <div class="look-card-detail">
                        <span class="look-card-price">₨80,000+</span>
                        <a href="#booking" class="look-card-btn">
                            <i class="fas fa-eye"></i>
                            View
                        </a>
                    </div>
                </div>
            </div>

        </div>
    
<!-- ==================== WHY CHOOSE US ==================== -->
<section id="why">

    <div class="why-bg"></div>
    <div class="why-bg-text">LUXURY</div>
    <div class="why-pattern-overlay"></div>

    <!-- ===== HERO BANNER ===== -->
    <div class="why-hero-banner">

        <!-- Corner accents -->
        <div class="why-banner-corner tl"></div>
        <div class="why-banner-corner tr"></div>
        <div class="why-banner-corner bl"></div>
        <div class="why-banner-corner br"></div>

       

        <!-- Background image -->
        <div class="why-hero-banner-img">
           <img src="images/sty.jpg" alt="bg">
        </div>

        <div class="why-hero-overlay-grad"></div>
        <div class="why-hero-overlay-side"></div>

        <!-- Content -->
        <div class="why-hero-banner-content" data-aos="fade-up">
            <div class="why-banner-eyebrow">
                <div class="why-banner-eyebrow-line"></div>
                <span>Our Promise of Excellence</span>
                <div class="why-banner-eyebrow-line"></div>
            </div>
            <h2 class="why-banner-title">
                Why Choose<br>
                <em>Rayyan_Couture</em>
            </h2>
            <p class="why-banner-subtitle">
                "We don't tailor suits — we craft legacies"
            </p>
        </div>
    </div>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="why-main-content">

        <!-- BENTO PICTURE GRID -->
        <div class="why-bento-grid">

            <?php
            $bentoCards = [
                [
                    'src'   => "images/pct.jpg",
                    'tag'   => 'Craftsmanship',
                    'title' => 'Precision Custom Tailoring',
                    'desc'  => 'Over 40 precise body measurements ensure a silhouette that is uniquely and perfectly yours — moving with grace and confidence.',
                    'icon'  => 'fas fa-cut',
                    'num'   => '01',
                ],
                [
                    'src'   => "images/pif.jpg",
                    'tag'   => 'Materials',
                    'title' => 'Premium Imported Fabrics',
                    'desc'  => 'Italian wool, French silk, and exclusive luxury blends sourced from the world\'s finest mills.',
                    'icon'  => 'fas fa-gem',
                    'num'   => '02',
                ],
                [
                    'src'   => "images/hhand.jpg",
                    'tag'   => 'Artistry',
                    'title' => 'Handcrafted Finishing',
                    'desc'  => 'Every stitch, lapel, and button finished by master craftsmen with decades of dedicated experience.',
                    'icon'  => 'fas fa-hands',
                    'num'   => '03',
                ],
                [
                    'src'   => "images/pts1.jpg",
                    'tag'   => 'Service',
                    'title' => 'Personal Styling Session',
                    'desc'  => 'Dedicated one-on-one consultation with our expert stylist to perfect every detail.',
                    'icon'  => 'fas fa-user-tie',
                    'num'   => '04',
                ],
                [
                    'src'   => "images/te1.jpg",
                    'tag'   => 'Legacy',
                    'title' => 'Timeless Elegance',
                    'desc'  => 'Designs that transcend trends — classic silhouettes elevated with modern refinement.',
                    'icon'  => 'fas fa-crown',
                    'num'   => '05',
                ],
            ];

            foreach($bentoCards as $i => $card):
            ?>
            <div class="why-bento-item"
                 data-aos="fade-up"
                 data-aos-delay="<?= $i * 80 ?>">

                <!-- Image -->
                <div class="why-bento-img">
                    <img
                        src="<?= $card['src'] ?>"
                        alt="<?= $card['title'] ?>"
                        loading="lazy"
                    >
                </div>

                <!-- Fallback placeholder -->
                <div class="why-bento-placeholder" style="display:none;">
                    <i class="<?= $card['icon'] ?> bento-placeholder-icon"></i>
                    <span class="bento-placeholder-text"><?= $card['tag'] ?></span>
                </div>

                <!-- Overlays -->
                <div class="why-bento-overlay"></div>
                <div class="why-bento-shimmer"></div>
                <div class="why-bento-top-accent"></div>

                <!-- Number badge -->
                <div class="why-bento-num"><?= $card['num'] ?></div>

                <!-- Info -->
                <div class="why-bento-info">
                    <div class="why-bento-tag">
                        <?= $card['tag'] ?>
                    </div>
                    <span class="why-bento-title">
                        <?= $card['title'] ?>
                    </span>
                    <p class="why-bento-desc">
                        <?= $card['desc'] ?>
                    </p>
                    <div class="why-bento-detail">
                        <div class="why-bento-icon-small">
                            <i class="<?= $card['icon'] ?>"></i>
                        </div>
                        <a href="#booking" class="why-bento-learn">
                            Learn More
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>

        </div>
        <!-- end bento grid -->

        <!-- SPLIT FEATURE ROW -->
        <div class="why-split-row">

            <?php
            $splitCards = [
                [
                    'src'   => "images/deli.jpg",
                    'num'   => '06',
                    'icon'  => 'fas fa-clock',
                    'label' => 'Reliability',
                    'title' => 'On-Time Delivery. Every Time.',
                    'desc'  => 'We understand your big day cannot be delayed. Our team ensures your suit is ready well before your event — perfectly finished, every time.',
                ],
                [
                    'src'   => "images/last.jpg",
                    'num'   => '07',
                    'icon'  => 'fas fa-shield-alt',
                    'label' => 'Guarantee',
                    'title' => 'Satisfaction Guaranteed, Always.',
                    'desc'  => 'We stand behind every stitch. Free alterations until the fit is absolutely perfect — because your satisfaction is our only measure of success.',
                ],
            ];
            foreach($splitCards as $i => $sc):
            ?>
            <div class="why-split-card"
                 data-aos="fade-up"
                 data-aos-delay="<?= $i * 100 ?>">

                <div class="why-split-img">
                    <img
                        src="<?= $sc['src'] ?>"
                        alt="<?= $sc['title'] ?>"
                        loading="lazy"
                    >
                </div>

                <!-- Placeholder -->
                <div class="why-split-placeholder" style="display:none;">
                    <i class="<?= $sc['icon'] ?>"
                       style="font-size:3rem;color:var(--gold);opacity:0.1;"></i>
                </div>

                <div class="why-split-overlay"></div>
                <div class="why-split-top-accent"></div>

                <div class="why-split-content">
                    <div class="why-split-number"><?= $sc['num'] ?></div>
                    <div class="why-split-icon">
                        <i class="<?= $sc['icon'] ?>"></i>
                    </div>
                    <div class="why-split-label">
                        <?= $sc['label'] ?>
                    </div>
                    <span class="why-split-title">
                        <?= $sc['title'] ?>
                    </span>
                    <p class="why-split-desc">
                        <?= $sc['desc'] ?>
                    </p>
                    <div class="why-split-cta">
                        <span>Book Consultation</span>
                        <div class="why-split-cta-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>

        </div>

    













<!-- ==================== COLLECTIONS ==================== -->
<section id="collections">
    <div class="collections-bg-elements">
        <div class="floating-diamond diamond-1"><i class="fas fa-diamond"></i></div>
        <div class="floating-diamond diamond-2"><i class="fas fa-diamond"></i></div>
        <div class="floating-diamond diamond-3"><i class="fas fa-diamond"></i></div>
        <div class="collections-glow glow-left"></div>
        <div class="collections-glow glow-right"></div>
        <div class="grid-pattern"></div>
    </div>

    <div class="container">
        <!-- HEADER -->
        <div class="collections-header" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">
                <div class="section-label-line"></div>
                <span>Our Offerings</span>
                <div class="section-label-line"></div>
            </div>
            <h2 class="section-title">Our Signature <span>Collections</span></h2>
            <div class="gold-line" style="margin:20px auto;"></div>
            <p class="section-subtitle" style="margin:0 auto;text-align:center;">
                Designed to make every moment unforgettable
            </p>
        </div>

        <!-- ANIMATED TABS -->
        <div class="collections-tabs-wrapper" data-aos="fade-up" data-aos-delay="100">
            <div class="collections-tabs">
                <div class="tab-indicator"></div>
                <button class="tab-btn active" data-filter="all">
                    <i class="fas fa-crown"></i>
                    <span>All</span>
                </button>
                <button class="tab-btn" data-filter="wedding">
                    <i class="fas fa-ring"></i>
                    <span>Wedding</span>
                </button>
                <button class="tab-btn" data-filter="reception">
                    <i class="fas fa-champagne-glasses"></i>
                    <span>Reception</span>
                </button>
                <button class="tab-btn" data-filter="tuxedo">
                    <i class="fas fa-user-tie"></i>
                    <span>Tuxedo</span>
                </button>
                <button class="tab-btn" data-filter="indo-western">
                    <i class="fas fa-vest"></i>
                    <span>Indo-Western</span>
                </button>
            </div>
        </div>

        <!-- COLLECTION GRID -->
        <div class="collection-grid">
            <?php
            $collections = [
                ['The Royal Sherwani',  'Wedding',      '₨45,000', 'Premium',   'fas fa-crown',         '#C9A050', 'Handcrafted with pure silk & gold thread embroidery',    'images/collections/1.jpg'],
                ['The Black Obsidian',  'Tuxedo',       '₨38,000', 'Signature', 'fas fa-gem',           '#8B7355', 'Italian wool blend with satin peak lapels',              'images/collections/2.jpg'],
                ['The Golden Era',      'Indo-Western', '₨32,000', 'Exclusive', 'fas fa-star',          '#D4AF37', 'Fusion design with traditional zari work',               'images/collections/3.jpg'],
                ['The Midnight Groom',  'Reception',    '₨28,000', 'Classic',   'fas fa-moon',          '#B8860B', 'Midnight blue velvet with crystal buttons',              'images/collections/4.jpg'],
                ['The Ivory Legend',    'Wedding',      '₨55,000', 'Luxury',    'fas fa-diamond',       '#FFD700', 'Pearl white raw silk with platinum accents',              'images/collections/5.jpg'],
                ['The Navy Baron',      'Reception',    '₨35,000', 'Premium',   'fas fa-shield-halved', '#C0B283', 'Navy blue Italian cut with gold cufflinks',              'images/collections/6.jpg'],
                ['The Velvet Prince',   'Tuxedo',       '₨42,000', 'Elite',     'fas fa-chess-king',    '#DAA520', 'Royal velvet with hand-stitched monogram',               'images/collections/7.jpg'],
                ['The Regal Fusion',    'Indo-Western', '₨30,000', 'New',       'fas fa-fire',          '#CD853F', 'Modern silhouette with Mughal-inspired details',         'images/collections/8.jpg'],
            ];
            foreach($collections as $i => $c):
                $delay = ($i % 4) * 100;
            ?>
            <div class="collection-card" 
                 data-aos="fade-up" 
                 data-aos-delay="<?= $delay ?>"
                 data-category="<?= strtolower($c[1]) ?>"
                 style="--card-accent: <?= $c[5] ?>;">
                
                <!-- Card Shine Effect -->
                <div class="card-shine"></div>
                
                <!-- Card Border Glow -->
                <div class="card-border-glow"></div>
                
                <!-- Tag Badge -->
                <div class="card-badge">
                    <span class="badge-dot"></span>
                    <?= $c[3] ?>
                </div>

                <!-- ★★★ IMAGE AREA - UPDATED ★★★ -->
                <div class="card-image">

                    <?php if(!empty($c[7]) && file_exists($c[7])): ?>
                        <!-- ✅ REAL IMAGE -->
                        <img 
                            src="<?= $c[7] ?>" 
                            alt="<?= $c[0] ?>" 
                            class="card-img"
                            loading="lazy"
                        />
                    <?php else: ?>
                        <!-- ⬜ PLACEHOLDER (when no image) -->
                        <div class="card-img-placeholder">
                            <div class="placeholder-ring">
                                <div class="placeholder-ring-inner">
                                    <i class="<?= $c[4] ?> placeholder-icon"></i>
                                </div>
                            </div>
                            <div class="placeholder-text"><?= $c[1] ?> Suit</div>
                            <div class="placeholder-hint">
                                <i class="fas fa-image"></i> Place Image Here
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Hover Overlay -->
                    <div class="card-overlay">
                        <div class="overlay-content">
                            <div class="overlay-icon">
                                <i class="<?= $c[4] ?>"></i>
                            </div>
                            <div class="overlay-category"><?= $c[1] ?></div>
                            <div class="overlay-name"><?= $c[0] ?></div>
                            <p class="overlay-desc"><?= $c[6] ?></p>
                            <div class="overlay-price"><?= $c[2] ?></div>
                            <div class="overlay-actions">
                                <button class="overlay-btn overlay-btn-primary">
                                    <i class="fas fa-eye"></i> Quick View
                                </button>
                                <button class="overlay-btn overlay-btn-icon">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ★★★ END IMAGE AREA ★★★ -->

                <!-- Card Info -->
                <div class="card-info">
                    <div class="card-info-top">
                        <h3 class="card-title"><?= $c[0] ?></h3>
                        <div class="card-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                    <div class="card-info-bottom">
                        <div class="card-price-wrapper">
                            <span class="card-price"><?= $c[2] ?></span>
                            <span class="card-price-label">Starting from</span>
                        </div>
                        <div class="card-info-tag">
                            <i class="fas fa-award"></i>
                            <?= $c[3] ?>
                        </div>
                    </div>
                    <div class="card-action-bar">
                        <button class="card-book-btn">
                            <span>Book Now</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- VIEW ALL BUTTON -->
        <div class="collections-footer" data-aos="fade-up">
            <a href="#booking" class="btn-view-all">
                <span class="btn-view-all-bg"></span>
                <span class="btn-view-all-content">
                    <i class="fas fa-gem"></i>
                    <span>View All Collections</span>
                    <i class="fas fa-arrow-right btn-arrow"></i>
                </span>
            </a>
            <p class="collections-footer-text">
                <i class="fas fa-infinity"></i>
                Over 200+ designs available for customization
            </p>
        </div>
    </div>
</section>

<!-- ==================== CTA STYLE 1 - SPLIT SCREEN ==================== -->
<section id="cta-split">
    <div class="cta-split-left">
        <!-- Video Background Side -->
        <div class="split-bg-overlay"></div>
        
        <!-- REPLACE IMAGE WITH VIDEO -->
        <div class="split-video-wrapper">
            <video 
                class="split-bg-video"
                autoplay 
                muted 
                loop 
                playsinline
                poster="images/cta.jpg"
            >
                <source src="images/videos/tailor.mp4" type="video/mp4">
                <source src="images/videos/tailor.webm" type="video/webm">
            </video>
        </div>

        <div class="split-left-content">
            <div class="split-left-badge">
                <i class="fas fa-crown"></i>
                Since 2009
            </div>
            <h2 class="split-left-title">
                Master <br>
                <span>Craftsmanship</span>
            </h2>
            <div class="split-stats-row">
                <div class="split-stat">
                    <strong>5K+</strong>
                    <span>Clients</span>
                </div>
                <div class="split-stat-divider"></div>
                <div class="split-stat">
                    <strong>15+</strong>
                    <span>Years</span>
                </div>
                <div class="split-stat-divider"></div>
                <div class="split-stat">
                    <strong>200+</strong>
                    <span>Designs</span>
                </div>
            </div>
        </div>
    </div>

    <div class="cta-split-right">
        <div class="split-right-content">
            <div class="split-label">
                <span class="split-label-dot"></span>
                Exclusive Offer
            </div>

            <h3 class="split-right-title">
                Start Your <br>
                <em>Royal Journey</em> <br>
                Today
            </h3>

            <p class="split-right-desc">
                Get a free consultation with our master tailors 
                and receive 10% off your first bespoke creation.
            </p>

            <ul class="split-features">
                <li>
                    <i class="fas fa-check"></i>
                    Free In-Store / Online Consultation
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Custom Measurements & Fitting
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Premium Fabric Selection
                </li>
                <li>
                    <i class="fas fa-check"></i>
                    Delivery Before Your Event
                </li>
            </ul>

            <div class="split-btns">
                <a href="#booking" class="split-btn-primary">
                    <i class="fas fa-calendar-check"></i>
                    Book Free Consultation
                </a>
                <a href="tel:+919876543210" class="split-btn-secondary">
                    <i class="fas fa-phone"></i>
                    +91 98765 43210
                </a>
            </div>

            <div class="split-trust">
                <i class="fas fa-shield-halved"></i>
                <span>100% Satisfaction Guaranteed — No questions asked</span>
            </div>
        </div>
    </div>
</section>

    
<!-- ==================== TESTIMONIALS ==================== -->
<section id="testimonials">
    
    <div class="testimonials-bg-pattern"></div>
    <div class="testimonials-glow testimonials-glow-left"></div>
    <div class="testimonials-glow testimonials-glow-right"></div>
    
    <div class="container">
        <div class="testimonials-header" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">
                <div class="section-label-line"></div>
                <span>Client Stories</span>
                <div class="section-label-line"></div>
            </div>
            <h2 class="section-title">What Our <span>Grooms Say</span></h2>
            <div class="gold-line" style="margin:20px auto;"></div>
            <p class="testimonials-subtitle">Real experiences from real grooms who trusted us with their most important day</p>
        </div>

      
        

        <!-- Testimonials Wrapper -->
        <div class="testimonials-wrapper">
            <div class="testimonials-track" id="testimonialsTrack">
                <?php
                $reviews = [
                    [
                        'name'    => 'Ahmed Raza',
                        'event'   => 'Wedding — 2024',
                        'initial' => 'AR',
                        'rating'  => 5,
                        'text'    => 'Rayyan_Couture exceeded every expectation. My wedding suit was absolutely perfect — the fabric quality, the fit, the attention to detail. I felt like royalty on my wedding day.',
                        'tag'     => 'Bespoke Sherwani',
                    ],
                    [
                        'name'    => 'Bilal Hassan',
                        'event'   => 'Reception — 2024',
                        'initial' => 'BH',
                        'rating'  => 5,
                        'text'    => 'I was amazed by the level of personalization. From the very first consultation to the final fitting, the team was dedicated to creating something truly special for me.',
                        'tag'     => 'Indo-Western Suit',
                    ],
                    [
                        'name'    => 'Zain Malik',
                        'event'   => 'Wedding — 2023',
                        'initial' => 'ZM',
                        'rating'  => 5,
                        'text'    => 'The craftsmanship is unparalleled. Every guest at my wedding asked where I got my suit. Rayyan_Couture is truly a premium luxury brand. Worth every rupee.',
                        'tag'     => 'Luxury Achkan',
                    ],
                    [
                        'name'    => 'Usman Tariq',
                        'event'   => 'Walima — 2024',
                        'initial' => 'UT',
                        'rating'  => 5,
                        'text'    => 'From the moment I walked in, I knew I was in the right place. The team understood my vision perfectly and delivered beyond what I could have imagined.',
                        'tag'     => 'Custom Kurta Set',
                    ],
                    [
                        'name'    => 'Faisal Khan',
                        'event'   => 'Engagement — 2023',
                        'initial' => 'FK',
                        'rating'  => 5,
                        'text'    => 'Exceptional quality and service. The embroidery work on my sherwani was breathtaking. My family and guests could not stop complimenting the craftsmanship.',
                        'tag'     => 'Embroidered Sherwani',
                    ],
                ];
                foreach($reviews as $i => $r):
                ?>
                <div class="t-slide <?= $i === 0 ? 'active' : ($i === 1 ? 'next' : ($i === count($reviews)-1 ? 'prev' : '')) ?>">
                    <div class="t-card">
                        <!-- Card Glow -->
                        <div class="t-card-glow"></div>
                        
                        <!-- Top Row -->
                        <div class="t-card-top">
                            <!-- Stars -->
                            <div class="t-stars">
                                <?php for($s = 0; $s < $r['rating']; $s++): ?>
                                <span class="t-star"><i class="fas fa-star"></i></span>
                                <?php endfor; ?>
                            </div>
                            <!-- Tag -->
                            <div class="t-tag"><?= $r['tag'] ?></div>
                        </div>

                        <!-- Quote Icon -->
                        <div class="t-quote-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>

                        <!-- Text -->
                        <p class="t-text"><?= $r['text'] ?></p>

                        <!-- Divider -->
                        <div class="t-divider">
                            <span class="t-divider-line"></span>
                            <span class="t-divider-diamond">◆</span>
                            <span class="t-divider-line"></span>
                        </div>

                        <!-- Author -->
                        <div class="t-author">
                            <div class="t-avatar-wrap">
                                <div class="t-avatar-ring"></div>
                                <div class="t-avatar"><?= $r['initial'] ?></div>
                            </div>
                            <div class="t-author-info">
                                <span class="t-name"><?= $r['name'] ?></span>
                                <span class="t-event"><?= $r['event'] ?></span>
                            </div>
                            <div class="t-verified">
                                <i class="fas fa-check-circle"></i>
                                <span>Verified</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Navigation Arrows -->
            <button class="t-nav t-nav-prev" id="tPrev" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="t-nav t-nav-next" id="tNext" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Dots -->
        <div class="t-dots" id="tDots">
            <?php foreach($reviews as $i => $r): ?>
            <button class="t-dot <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>"></button>
            <?php endforeach; ?>
        </div>

        <!-- Stats Row -->
        <div class="t-stats" data-aos="fade-up">
            <div class="t-stat">
                <span class="t-stat-number">500<span class="t-stat-plus">+</span></span>
                <span class="t-stat-label">Happy Grooms</span>
            </div>
            <div class="t-stat-divider">◆</div>
            <div class="t-stat">
                <span class="t-stat-number">4.9<span class="t-stat-plus">★</span></span>
                <span class="t-stat-label">Average Rating</span>
            </div>
            <div class="t-stat-divider">◆</div>
            <div class="t-stat">
                <span class="t-stat-number">8<span class="t-stat-plus">+</span></span>
                <span class="t-stat-label">Years of Excellence</span>
            </div>
        </div>
    </div>
    
</section>

<!-- ==================== BOOKING SECTION ==================== -->
<section id="booking">
    <!-- Background Elements -->
    <div class="booking-bg-grid"></div>
    <div class="booking-orb booking-orb-1"></div>
    <div class="booking-orb booking-orb-2"></div>
    <div class="booking-orb booking-orb-3"></div>

    <div class="container">

        <!-- Section Header -->
        <div class="booking-header" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">
                <div class="section-label-line"></div>
                <span>Consultation</span>
                <div class="section-label-line"></div>
            </div>
            <h2 class="section-title">Book Your <span>Exclusive Consultation</span></h2>
            <div class="gold-line" style="margin:20px auto;"></div>
            <p class="booking-header-sub">Step into sophistication — let our master tailors craft your perfect vision</p>
        </div>

        <!-- Main Wrap -->
        <div class="booking-wrap">

            <!-- ── LEFT: Info Panel ── -->
            <div class="booking-info-panel" data-aos="fade-right" data-aos-duration="1000">

                <!-- Decorative corner -->
                <div class="bip-corner bip-corner-tl"></div>
                <div class="bip-corner bip-corner-br"></div>

                <div class="bip-inner">
                    <!-- Greeting Badge -->
                    <div class="bip-badge">
                        <i class="fas fa-crown"></i>
                        <span>Luxury Atelier Experience</span>
                    </div>

                    <h3 class="bip-heading">
                        Your Dream Look <br>
                        <em>Awaits You Here</em>
                    </h3>

                    <p class="bip-desc">
                        From the first consultation to the final fitting, every step is crafted with precision, passion, and a deep understanding of your unique style.
                    </p>

                    <!-- Contact Cards -->
                    <div class="contact-cards">

                        <div class="contact-card" data-aos="fade-up" data-aos-delay="100">
                            <div class="cc-icon-wrap">
                                <div class="cc-icon-bg"></div>
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="cc-content">
                                <span class="cc-label">Visit Our Atelier</span>
                                <span class="cc-value"> 25, Sir Thyagaraya Rd, T.Nagar</span>
                                <span class="cc-sub">chennai, india</span>
                            </div>
                            <div class="cc-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>

                        <div class="contact-card" data-aos="fade-up" data-aos-delay="200">
                            <div class="cc-icon-wrap">
                                <div class="cc-icon-bg"></div>
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="cc-content">
                                <span class="cc-label">Call Us Directly</span>
                                <span class="cc-value">+92 300 1234567</span>
                                <span class="cc-sub">+92 321 7654321</span>
                            </div>
                            <div class="cc-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>

                        <div class="contact-card" data-aos="fade-up" data-aos-delay="300">
                            <div class="cc-icon-wrap">
                                <div class="cc-icon-bg"></div>
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="cc-content">
                                <span class="cc-label">Working Hours</span>
                                <span class="cc-value">Mon – Sat: 10 AM – 9 PM</span>
                                <span class="cc-sub">Sunday: By Appointment Only</span>
                            </div>
                            <div class="cc-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>

                        <div class="contact-card" data-aos="fade-up" data-aos-delay="400">
                            <div class="cc-icon-wrap">
                                <div class="cc-icon-bg"></div>
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="cc-content">
                                <span class="cc-label">Email Us</span>
                                <span class="cc-value">info@rayyancouture.com</span>
                                <span class="cc-sub">bookings@rayyancouture.com</span>
                            </div>
                            <div class="cc-arrow"><i class="fas fa-arrow-right"></i></div>
                        </div>

                    </div>

                    <!-- Promise Strip -->
                    <div class="bip-promise">
                        <div class="promise-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Privacy Guaranteed</span>
                        </div>
                        <div class="promise-divider">◆</div>
                        <div class="promise-item">
                            <i class="fas fa-gem"></i>
                            <span>Premium Quality</span>
                        </div>
                        <div class="promise-divider">◆</div>
                        <div class="promise-item">
                            <i class="fas fa-star"></i>
                            <span>5-Star Service</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── RIGHT: Form Panel ── -->
            <div class="booking-form-panel" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">

                <!-- Shimmer top bar -->
                <div class="bfp-shimmer-bar"></div>

                <!-- Form Header -->
                <div class="bfp-header">
                    <div class="bfp-header-left">
                        <div class="bfp-step-badge">
                            <span>Schedule Appointment</span>
                        </div>
                        <h3 class="bfp-title">Book Your Visit</h3>
                        <p class="bfp-subtitle">Luxury in Every Stitch</p>
                    </div>
                    <div class="bfp-header-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>

                <!-- Alerts -->
                <div class="b-alert b-alert-success" id="formSuccess">
                    <div class="b-alert-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="b-alert-content">
                        <strong>Appointment Confirmed!</strong>
                        <span id="successMsg"></span>
                    </div>
                </div>
                <div class="b-alert b-alert-error" id="formError">
                    <div class="b-alert-icon"><i class="fas fa-exclamation-circle"></i></div>
                    <div class="b-alert-content">
                        <strong>Oops!</strong>
                        <span id="errorMsg"></span>
                    </div>
                </div>

                <!-- Form Body -->
                <form id="bookingForm" onsubmit="submitBooking(event)" class="bfp-form">
                    <input type="hidden" name="action" value="booking">

                    <!-- Row 1: Name + Phone -->
                    <div class="bf-row">
                        <div class="bf-group">
                            <label class="bf-label" for="full_name">
                                <i class="fas fa-user"></i> Full Name <span class="bf-required">*</span>
                            </label>
                            <div class="bf-input-wrap">
                                <input type="text" id="full_name" name="full_name"
                                    class="bf-control" placeholder="Your Full Name" required>
                                <div class="bf-focus-line"></div>
                            </div>
                        </div>
                        <div class="bf-group">
                            <label class="bf-label" for="phone">
                                <i class="fas fa-phone-alt"></i> Phone Number <span class="bf-required">*</span>
                            </label>
                            <div class="bf-input-wrap">
                                <input type="tel" id="phone" name="phone"
                                    class="bf-control" placeholder="+92 300 0000000" required>
                                <div class="bf-focus-line"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="bf-group">
                        <label class="bf-label" for="email">
                            <i class="fas fa-envelope"></i> Email Address <span class="bf-required">*</span>
                        </label>
                        <div class="bf-input-wrap">
                            <input type="email" id="email" name="email"
                                class="bf-control" placeholder="your@email.com" required>
                            <div class="bf-focus-line"></div>
                        </div>
                    </div>

                    <!-- Suit Type — full width -->
                    <div class="bf-group">
                        <label class="bf-label" for="suit_type">
                            <i class="fas fa-tshirt"></i> Suit Type <span class="bf-required">*</span>
                        </label>
                        <div class="bf-input-wrap bf-select-wrap">
                            <select id="suit_type" name="suit_type" class="bf-control" required>
                                <option value="" disabled selected>Select Suit Type</option>
                                <option value="Wedding Suit">Wedding Suit</option>
                                <option value="Reception Suit">Reception Suit</option>
                                <option value="Classic Tuxedo">Classic Tuxedo</option>
                                <option value="Indo-Western">Indo-Western Style</option>
                                <option value="Sherwani">Sherwani</option>
                                <option value="Custom Design">Custom Design</option>
                            </select>
                            <div class="bf-focus-line"></div>
                            <span class="bf-select-arrow"><i class="fas fa-chevron-down"></i></span>
                        </div>
                    </div>

                    <!-- Appointment Date -->
                    <div class="bf-group">
                        <label class="bf-label" for="appointment_date">
                            <i class="fas fa-calendar-check"></i> Appointment Date <span class="bf-required">*</span>
                        </label>
                        <div class="bf-input-wrap">
                            <input type="date" id="appointment_date" name="appointment_date"
                                class="bf-control" required>
                            <div class="bf-focus-line"></div>
                        </div>
                    </div>

                    <!-- Preferred Time — select dropdown -->
                    <div class="bf-group">
                        <label class="bf-label" for="appointment_time">
                            <i class="fas fa-clock"></i> Preferred Time <span class="bf-required">*</span>
                        </label>
                        <div class="bf-input-wrap bf-select-wrap">
                            <select id="appointment_time" name="appointment_time" class="bf-control" required>
                                <option value="" disabled selected>Select Time Slot</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="20:00">8:00 PM</option>
                            </select>
                            <div class="bf-focus-line"></div>
                            <span class="bf-select-arrow"><i class="fas fa-chevron-down"></i></span>
                        </div>
                    </div>

                    <!-- Special Requirements -->
                    <div class="bf-group">
                        <label class="bf-label" for="message">
                            <i class="fas fa-pen-nib"></i> Special Requirements
                        </label>
                        <div class="bf-input-wrap">
                            <textarea id="message" name="message"
                                class="bf-control" rows="3"
                                placeholder="Tell us about your vision, design inspirations, fabric preferences..."></textarea>
                            <div class="bf-focus-line"></div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="bf-submit" id="submitBtn">
                        <span class="bf-submit-bg"></span>
                        <span class="bf-submit-shine"></span>
                        <span class="bf-submit-content">
                            <i class="fas fa-calendar-check"></i>
                            Confirm My Appointment
                            <i class="fas fa-arrow-right bf-submit-arrow"></i>
                        </span>
                    </button>

                    <!-- Security Note -->
                    <div class="bf-security">
                        <i class="fas fa-lock"></i>
                        <span>Your information is 100% secure and confidential</span>
                        <span class="bf-security-dots">
                            <span></span><span></span><span></span>
                        </span>
                    </div>

                </form>
            </div>

        </div>
    </div>
</section>

<!-- ==================== NEWSLETTER ==================== -->
<section id="newsletter">

    <!-- Background Image Layer -->
    <div class="newsletter-bg">
        <img src="images/fam.jpg" alt="Newsletter Background">
        <div class="newsletter-bg-overlay"></div>
    </div>

    <!-- Floating Decorations -->
    <div class="newsletter-decor newsletter-decor-1"><i class="fas fa-gem"></i></div>
    <div class="newsletter-decor newsletter-decor-2"><i class="fas fa-crown"></i></div>
    <div class="newsletter-decor newsletter-decor-3"><i class="fas fa-diamond"></i></div>

    <!-- Corner Brackets -->
    <div class="newsletter-corner newsletter-corner-tl"></div>
    <div class="newsletter-corner newsletter-corner-tr"></div>
    <div class="newsletter-corner newsletter-corner-bl"></div>
    <div class="newsletter-corner newsletter-corner-br"></div>

    <!-- Gold Lines -->
    <div class="newsletter-line-top"></div>
    <div class="newsletter-line-bottom"></div>

    <div class="container">
        <div class="newsletter-wrap" data-aos="fade-up">
            <div class="section-label" style="justify-content:center;">
                <div class="section-label-line"></div>
                <span>Stay Updated</span>
                <div class="section-label-line"></div>
            </div>
            <h2 class="section-title">Join Our <span>Exclusive Circle</span></h2>
            <div class="gold-line" style="margin:15px auto 20px;"></div>
            <p>Be the first to know about new collections, exclusive offers, and bridal season announcements.</p>
            <form class="newsletter-form" onsubmit="submitNewsletter(event)">
                <input type="email" class="newsletter-input" id="newsletterEmail" 
                       placeholder="Enter your email address" required>
                <button type="submit" class="newsletter-btn">
                    <span>Subscribe</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
            <div id="newsletterMsg" 
                 style="margin-top:15px;font-family:var(--font-elegant);
                        font-size:0.9rem;display:none;">
            </div>
        </div>
    </div>

</section>

<!-- ==================== FOOTER ==================== -->
<footer id="footer">
    <div class="footer-top">
        <div class="container">
            <div class="footer-grid">

                <!-- Brand Column -->
                <div class="footer-brand" data-aos="fade-up">

                    <!-- Logo Image Instead of Text -->
                    <a href="#hero" class="footer-logo-link">
                        <img src="images/logo2.png" alt="Rayyan Couture" class="footer-logo-img">
                    </a>

                    <div class="footer-tagline">Elegance Tailored to Perfection</div>
                    <p class="footer-desc">
                        Premium luxury wedding suits crafted for the modern groom. 
                        Where sophistication meets tradition in every thread.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#collections">Collection</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="#booking">Consultation</a></li>
                        <li><a href="#testimonials">Reviews</a></li>
                    </ul>
                </div>

                <!-- Collections -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h4 class="footer-heading">Collections</h4>
                    <ul class="footer-links">
                        <li><a href="#collections">Wedding Suits</a></li>
                        <li><a href="#collections">Reception Suits</a></li>
                        <li><a href="#collections">Classic Tuxedos</a></li>
                        <li><a href="#collections">Indo-Western</a></li>
                        <li><a href="#collections">Sherwani</a></li>
                        <li><a href="#collections">Bespoke Design</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div data-aos="fade-up" data-aos-delay="300">
                    <h4 class="footer-heading">Contact Us</h4>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>25, Sir Thyagaraya Rd, Drivers Colony, T. Nagar, Chennai, India</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <span>+92 300 1234567<br>+92 321 7654321</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>info@rayyancouture.com</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-clock"></i>
                        <span>Mon–Sat: 10 AM – 9 PM<br>Sunday: By Appointment</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-divider"></div>

    <div class="footer-bottom">
        <div class="footer-copyright">
            © <?= date('Y') ?> <span>Rayyan_Couture</span>. All Rights Reserved. Crafted By<i class="fas fa-heart" style="color:var(--gold);"></i> Chandru.
        </div>
        <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Sitemap</a>
        </div>
        <div class="footer-bottom-links">
            <a href="#">Privacy Policy</a>
            <a href="#">Terms of Service</a>
            <a href="#">Sitemap</a>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button id="backTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- WhatsApp Float -->
<a href="https://wa.me/7397694091" class="whatsapp-float" target="_blank" title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Sticky Mobile CTA -->
<div class="sticky-cta">
    <div class="sticky-cta-text">
        <strong>Ready for your perfect suit?</strong>
        Starting from ₨20,000
    </div>
    <a href="#booking" class="sticky-cta-btn">Book Now</a>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box">
        <div class="modal-icon" id="modalIcon"></div>
        <div class="modal-title" id="modalTitle"></div>
        <p class="modal-text" id="modalText"></p>
        <button class="modal-close" onclick="closeModal()">Close</button>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="js/script.js" defer></script>

</body>
</html>