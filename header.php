<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="keywords" content="Ogani, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="<?php echo OGANI_THEME_URI; ?>/assets/css/style.css" type="text/css">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Humberger Begin -->
    <div class="humberger__menu__overlay"></div>
    <div class="humberger__menu__wrapper">
        <div class="humberger__menu__logo">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo OGANI_THEME_URI; ?>/assets/img/logo.png" alt="<?php bloginfo('name'); ?>">
                </a>
            <?php endif; ?>
        </div>
        <div class="humberger__menu__cart">
            <ul>
                <li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><i class="fa fa-heart"></i> <span><?php echo wp_kses_data(ogani_wishlist_count()); ?></span></a></li>
                <li><a href="<?php echo esc_url(wc_get_cart_url()); ?>"><i class="fa fa-shopping-bag"></i> <span><?php echo wp_kses_data(ogani_cart_count()); ?></span></a></li>
            </ul>
            <div class="header__cart__price">item: <span><?php echo wp_kses_data(ogani_cart_total()); ?></span></div>
        </div>
        <div class="humberger__menu__widget">
            <div class="header__top__right__language">
                <img src="<?php echo OGANI_THEME_URI; ?>/assets/img/language.png" alt="">
                <div>English</div>
                <span class="arrow_carrot-down"></span>
                <ul>
                    <li><a href="#">Spanis</a></li>
                    <li><a href="#">English</a></li>
                </ul>
            </div>
            <div class="header__top__right__auth">
                <?php if (is_user_logged_in()) : ?>
                    <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>"><i class="fa fa-user"></i> <?php _e('Logout', 'ogani'); ?></a>
                <?php else : ?>
                    <a href="<?php echo esc_url(wp_login_url()); ?>"><i class="fa fa-user"></i> <?php _e('Login', 'ogani'); ?></a>
                <?php endif; ?>
            </div>
        </div>
        <nav class="humberger__menu__nav mobile-menu">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'mobile',
                'menu_class'     => '',
                'container'      => false,
                'fallback_cb'    => 'ogani_default_menu',
            ));
            ?>
        </nav>
        <div id="mobile-menu-wrap"></div>
        <div class="header__top__right__social">
            <a href="<?php echo get_theme_mod('ogani_social_facebook', '#'); ?>"><i class="fa fa-facebook"></i></a>
            <a href="<?php echo get_theme_mod('ogani_social_twitter', '#'); ?>"><i class="fa fa-twitter"></i></a>
            <a href="<?php echo get_theme_mod('ogani_social_linkedin', '#'); ?>"><i class="fa fa-linkedin"></i></a>
            <a href="<?php echo get_theme_mod('ogani_social_pinterest', '#'); ?>"><i class="fa fa-pinterest-p"></i></a>
        </div>
        <div class="humberger__menu__contact">
            <ul>
                <li><i class="fa fa-envelope"></i> <?php echo esc_html(ogani_get_option('ogani_email', 'hello@colorlib.com')); ?></li>
                <li><?php _e('Free Shipping for all Order of $99', 'ogani'); ?></li>
            </ul>
        </div>
    </div>
    <!-- Humberger End -->

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__left">
                            <ul>
                                <li><i class="fa fa-envelope"></i> <?php echo esc_html(ogani_get_option('ogani_email', 'hello@colorlib.com')); ?></li>
                                <li><?php _e('Free Shipping for all Order of $99', 'ogani'); ?></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <div class="header__top__right">
                            <div class="header__top__right__social">
                                <a href="<?php echo get_theme_mod('ogani_social_facebook', '#'); ?>"><i class="fa fa-facebook"></i></a>
                                <a href="<?php echo get_theme_mod('ogani_social_twitter', '#'); ?>"><i class="fa fa-twitter"></i></a>
                                <a href="<?php echo get_theme_mod('ogani_social_linkedin', '#'); ?>"><i class="fa fa-linkedin"></i></a>
                                <a href="<?php echo get_theme_mod('ogani_social_pinterest', '#'); ?>"><i class="fa fa-pinterest-p"></i></a>
                            </div>
                            <div class="header__top__right__language">
                                <img src="<?php echo OGANI_THEME_URI; ?>/assets/img/language.png" alt="">
                                <div>English</div>
                                <span class="arrow_carrot-down"></span>
                                <ul>
                                    <li><a href="#">Spanis</a></li>
                                    <li><a href="#">English</a></li>
                                </ul>
                            </div>
                            <div class="header__top__right__auth">
                                <?php if (is_user_logged_in()) : ?>
                                    <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>"><i class="fa fa-user"></i> <?php _e('Logout', 'ogani'); ?></a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url(wp_login_url()); ?>"><i class="fa fa-user"></i> <?php _e('Login', 'ogani'); ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="header__logo">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <img src="<?php echo OGANI_THEME_URI; ?>/assets/img/logo.png" alt="<?php bloginfo('name'); ?>">
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6">
                    <nav class="header__menu">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'menu_class'     => '',
                            'container'      => false,
                            'fallback_cb'    => 'ogani_default_menu',
                        ));
                        ?>
                    </nav>
                </div>
                <div class="col-lg-3">
                    <div class="header__cart">
                        <ul>
                            <li><a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><i class="fa fa-heart"></i> <span><?php echo wp_kses_data(ogani_wishlist_count()); ?></span></a></li>
                            <li><a href="<?php echo esc_url(wc_get_cart_url()); ?>"><i class="fa fa-shopping-bag"></i> <span><?php echo wp_kses_data(ogani_cart_count()); ?></span></a></li>
                        </ul>
                        <div class="header__cart__price">item: <span><?php echo wp_kses_data(ogani_cart_total()); ?></span></div>
                    </div>
                </div>
            </div>
            <div class="humberger__open">
                <i class="fa fa-bars"></i>
            </div>
        </div>
    </header>
    <!-- Header Section End -->