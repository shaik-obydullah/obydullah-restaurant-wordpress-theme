<!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e( 'Skip to content', 'obydullah-restaurant' ); ?>
    </a>

    <!-- Header / Navbar -->
    <header class="site-header" id="siteHeader">
        <div class="header__container">
            <!-- Logo (left column) -->
            <div class="header__logo-area">
                <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
                <?php else : ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header__logo"
                    aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
                    <span class="logo__icon">
                        <i class="fa-solid fa-pepper-hot"></i>
                    </span>
                    <span class="logo__text">
                        <span class="logo__text--accent">
                            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
                        </span>
                    </span>
                </a>
                <?php endif; ?>
            </div>

            <!-- Desktop Navigation (center column) -->
            <nav class="nav nav--desktop" id="desktopNav" aria-label="<?php esc_attr_e( 'Main navigation', 'obydullah-restaurant' ); ?>">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'obirc_primary',
                    'container'      => false,
                    'menu_class'     => 'nav__list',
                    'fallback_cb'    => false,
                    'walker'         => new Obirc_Nav_Walker(),
                ) );
                ?>
            </nav>

            <!-- Hamburger Toggle Button (right column, mobile only) -->
            <div class="header__hamburger-area">
                <button class="hamburger" id="hamburgerBtn" aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'obydullah-restaurant' ); ?>" aria-expanded="false"
                    type="button">
                    <span class="hamburger__line"></span>
                    <span class="hamburger__line"></span>
                    <span class="hamburger__line"></span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Overlay -->
        <div class="mobile-nav" id="mobileNav" aria-hidden="true">
            <div class="mobile-nav__backdrop"></div>
            <nav class="mobile-nav__panel" aria-label="<?php esc_attr_e( 'Mobile navigation', 'obydullah-restaurant' ); ?>">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'obirc_primary',
                    'container'      => false,
                    'menu_class'     => 'mobile-nav__list',
                    'fallback_cb'    => false,
                    'walker'         => new Obirc_Mobile_Nav_Walker(),
                ) );
                ?>

                <!-- Mobile Contact Info -->
                <div class="mobile-nav__info">
                    <p class="mobile-nav__phone">
                        <i class="fa-solid fa-phone"></i>
                        <?php echo esc_html( get_theme_mod('obirc_phone', '(555) 123-4567') ); ?>
                    </p>
                    <p class="mobile-nav__hours">
                        <i class="fa-regular fa-clock"></i>
                        <?php echo esc_html( get_theme_mod('obirc_hours', 'Tue–Sun 5pm–11pm') ); ?>
                    </p>
                </div>
            </nav>
        </div>
    </header>