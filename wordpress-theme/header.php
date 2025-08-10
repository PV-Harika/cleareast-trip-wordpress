<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/inter-var.woff2" as="font" type="font/woff2" crossorigin>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.ico">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta name="keywords" content="travel, tourism, ClearEast Trip, Bhutan, Darjeeling, Sikkim, Northeast India">
    <meta name="author" content="ClearEast Trip">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta property="og:description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/og-image.jpg">
    <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr(get_bloginfo('description')); ?>">
    <meta name="twitter:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/twitter-card.jpg">
    
    <!-- Schema.org Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "TravelAgency",
        "name": "ClearEast Trip",
        "description": "<?php echo esc_js(get_bloginfo('description')); ?>",
        "url": "<?php echo esc_url(home_url('/')); ?>",
        "logo": "<?php echo get_template_directory_uri(); ?>/assets/images/logo.png",
        "image": "<?php echo get_template_directory_uri(); ?>/assets/images/hero-bg.jpg",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "IN"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "customer service",
            "availableLanguage": "English, Hindi"
        },
        "sameAs": [
            "https://www.facebook.com/cleareasttrip",
            "https://www.instagram.com/cleareasttrip"
        ]
    }
    </script>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Loading Screen -->
<div class="loading-screen" id="loadingScreen">
    <div class="loading-icon"></div>
</div>

<!-- Header -->
<header class="site-header" id="siteHeader">
    <div class="header-container">
        <!-- Logo -->
        <div class="site-branding">
            <?php if (has_custom_logo()) : ?>
                <div class="custom-logo">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    ClearEast Trip
                </a>
            <?php endif; ?>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="main-navigation" id="mainNavigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_id' => 'primary-menu',
                'menu_class' => 'nav-menu',
                'container' => false,
                'fallback_cb' => 'cleareast_trip_fallback_menu',
            ));
            ?>
        </nav>
        
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle mobile menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-container">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_id' => 'mobile-primary-menu',
            'menu_class' => 'mobile-nav-menu',
            'container' => false,
            'fallback_cb' => 'cleareast_trip_fallback_menu',
        ));
        ?>
        
        <!-- Mobile Contact Info -->
        <div class="mobile-contact">
            <div class="contact-item">
                <span class="contact-icon">📞</span>
                <span class="contact-text">+91 98765 43210</span>
            </div>
            <div class="contact-item">
                <span class="contact-icon">📧</span>
                <span class="contact-text">hello@cleareasttrip.com</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<main id="main" class="site-main">
