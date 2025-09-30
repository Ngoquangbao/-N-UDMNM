<?php
/**
 * Ogani Theme Functions
 * 
 * @package Ogani
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('OGANI_VERSION', '1.0.0');
define('OGANI_THEME_DIR', get_template_directory());
define('OGANI_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function ogani_theme_setup() {
    // Add theme support
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('custom-header');
    add_theme_support('custom-background');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ogani'),
        'mobile' => __('Mobile Menu', 'ogani'),
        'footer' => __('Footer Menu', 'ogani'),
    ));

    // Add image sizes
    add_image_size('ogani-featured', 270, 270, true);
    add_image_size('ogani-product', 270, 270, true);
    add_image_size('ogani-blog', 370, 240, true);
    add_image_size('ogani-hero', 1200, 400, true);
}
add_action('after_setup_theme', 'ogani_theme_setup');

/**
 * Enqueue Scripts and Styles
 */
function ogani_enqueue_scripts() {
    // CSS Files
    wp_enqueue_style('ogani-bootstrap', OGANI_THEME_URI . '/assets/css/bootstrap.min.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-font-awesome', OGANI_THEME_URI . '/assets/css/font-awesome.min.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-elegant-icons', OGANI_THEME_URI . '/assets/css/elegant-icons.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-nice-select', OGANI_THEME_URI . '/assets/css/nice-select.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-jquery-ui', OGANI_THEME_URI . '/assets/css/jquery-ui.min.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-owl-carousel', OGANI_THEME_URI . '/assets/css/owl.carousel.min.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-slicknav', OGANI_THEME_URI . '/assets/css/slicknav.min.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-main-style', OGANI_THEME_URI . '/assets/css/style.css', array(), OGANI_VERSION);
    wp_enqueue_style('ogani-custom-style', OGANI_THEME_URI . '/assets/css/custom.css', array('ogani-main-style'), OGANI_VERSION);
    
    // Google Fonts
    wp_enqueue_style('ogani-google-fonts', 'https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;600;900&display=swap', array(), OGANI_VERSION);
    
    // JavaScript Files
    wp_enqueue_script('jquery');
    wp_enqueue_script('ogani-bootstrap', OGANI_THEME_URI . '/assets/js/bootstrap.min.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-nice-select', OGANI_THEME_URI . '/assets/js/jquery.nice-select.min.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-jquery-ui', OGANI_THEME_URI . '/assets/js/jquery-ui.min.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-slicknav', OGANI_THEME_URI . '/assets/js/jquery.slicknav.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-mixitup', OGANI_THEME_URI . '/assets/js/mixitup.min.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-owl-carousel', OGANI_THEME_URI . '/assets/js/owl.carousel.min.js', array('jquery'), OGANI_VERSION, true);
    wp_enqueue_script('ogani-main', OGANI_THEME_URI . '/assets/js/main.js', array('jquery'), OGANI_VERSION, true);
    
    // Localize script for AJAX
    wp_localize_script('ogani-main', 'ogani_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('ogani_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'ogani_enqueue_scripts');

/**
 * Widget Areas
 */
function ogani_widgets_init() {
    // Sidebar
    register_sidebar(array(
        'name'          => __('Primary Sidebar', 'ogani'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'ogani'),
        'before_widget' => '<div class="sidebar__item">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));

    // Footer widgets
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer Widget %d', 'ogani'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Footer widget area %d', 'ogani'), $i),
            'before_widget' => '<div class="footer__widget">',
            'after_widget'  => '</div>',
            'before_title'  => '<h6>',
            'after_title'   => '</h6>',
        ));
    }
}
add_action('widgets_init', 'ogani_widgets_init');

/**
 * Custom Post Types
 */
function ogani_register_post_types() {
    // Featured Products
    register_post_type('featured_product', array(
        'labels' => array(
            'name' => __('Featured Products', 'ogani'),
            'singular_name' => __('Featured Product', 'ogani'),
            'add_new' => __('Add New', 'ogani'),
            'add_new_item' => __('Add New Featured Product', 'ogani'),
            'edit_item' => __('Edit Featured Product', 'ogani'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-star-filled',
    ));

    // Testimonials
    register_post_type('testimonial', array(
        'labels' => array(
            'name' => __('Testimonials', 'ogani'),
            'singular_name' => __('Testimonial', 'ogani'),
            'add_new' => __('Add New', 'ogani'),
            'add_new_item' => __('Add New Testimonial', 'ogani'),
            'edit_item' => __('Edit Testimonial', 'ogani'),
        ),
        'public' => true,
        'has_archive' => false,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-format-quote',
    ));

    // Services
    register_post_type('service', array(
        'labels' => array(
            'name' => __('Services', 'ogani'),
            'singular_name' => __('Service', 'ogani'),
            'add_new' => __('Add New', 'ogani'),
            'add_new_item' => __('Add New Service', 'ogani'),
            'edit_item' => __('Edit Service', 'ogani'),
            'view_item' => __('View Service', 'ogani'),
            'search_items' => __('Search Services', 'ogani'),
            'not_found' => __('No services found', 'ogani'),
            'not_found_in_trash' => __('No services found in Trash', 'ogani'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-admin-tools',
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'services'),
    ));

    // Projects
    register_post_type('project', array(
        'labels' => array(
            'name' => __('Projects', 'ogani'),
            'singular_name' => __('Project', 'ogani'),
            'add_new' => __('Add New', 'ogani'),
            'add_new_item' => __('Add New Project', 'ogani'),
            'edit_item' => __('Edit Project', 'ogani'),
            'view_item' => __('View Project', 'ogani'),
            'search_items' => __('Search Projects', 'ogani'),
            'not_found' => __('No projects found', 'ogani'),
            'not_found_in_trash' => __('No projects found in Trash', 'ogani'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-portfolio',
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'projects'),
    ));
}
add_action('init', 'ogani_register_post_types');

/**
 * Custom Taxonomies
 */
function ogani_register_taxonomies() {
    // Product Categories
    register_taxonomy('product_category', 'featured_product', array(
        'labels' => array(
            'name' => __('Product Categories', 'ogani'),
            'singular_name' => __('Product Category', 'ogani'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
    ));

    // Service Categories
    register_taxonomy('service_category', 'service', array(
        'labels' => array(
            'name' => __('Service Categories', 'ogani'),
            'singular_name' => __('Service Category', 'ogani'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'service-category'),
    ));

    // Project Categories
    register_taxonomy('project_category', 'project', array(
        'labels' => array(
            'name' => __('Project Categories', 'ogani'),
            'singular_name' => __('Project Category', 'ogani'),
        ),
        'hierarchical' => true,
        'public' => true,
        'show_admin_column' => true,
        'rewrite' => array('slug' => 'project-category'),
    ));
}
add_action('init', 'ogani_register_taxonomies');

/**
 * Customizer Settings
 */
function ogani_customize_register($wp_customize) {
    // Hero Section
    $wp_customize->add_section('ogani_hero_section', array(
        'title' => __('Hero Section', 'ogani'),
        'priority' => 30,
    ));

    // Hero Background Image
    $wp_customize->add_setting('ogani_hero_bg', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'ogani_hero_bg', array(
        'label' => __('Hero Background Image', 'ogani'),
        'section' => 'ogani_hero_section',
        'settings' => 'ogani_hero_bg',
    )));

    // Hero Title
    $wp_customize->add_setting('ogani_hero_title', array(
        'default' => 'Vegetable 100% Organic',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ogani_hero_title', array(
        'label' => __('Hero Title', 'ogani'),
        'section' => 'ogani_hero_section',
        'type' => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('ogani_hero_subtitle', array(
        'default' => 'FRUIT FRESH',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ogani_hero_subtitle', array(
        'label' => __('Hero Subtitle', 'ogani'),
        'section' => 'ogani_hero_section',
        'type' => 'text',
    ));

    // Hero Description
    $wp_customize->add_setting('ogani_hero_desc', array(
        'default' => 'Free Pickup and Delivery Available',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ogani_hero_desc', array(
        'label' => __('Hero Description', 'ogani'),
        'section' => 'ogani_hero_section',
        'type' => 'textarea',
    ));

    // Contact Information
    $wp_customize->add_section('ogani_contact_info', array(
        'title' => __('Contact Information', 'ogani'),
        'priority' => 35,
    ));

    // Phone Number
    $wp_customize->add_setting('ogani_phone', array(
        'default' => '+65 11.188.888',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ogani_phone', array(
        'label' => __('Phone Number', 'ogani'),
        'section' => 'ogani_contact_info',
        'type' => 'text',
    ));

    // Email Address
    $wp_customize->add_setting('ogani_email', array(
        'default' => 'hello@colorlib.com',
        'sanitize_callback' => 'sanitize_email',
    ));

    $wp_customize->add_control('ogani_email', array(
        'label' => __('Email Address', 'ogani'),
        'section' => 'ogani_contact_info',
        'type' => 'email',
    ));

    // Address
    $wp_customize->add_setting('ogani_address', array(
        'default' => '60-49 Road 11378 New York',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('ogani_address', array(
        'label' => __('Address', 'ogani'),
        'section' => 'ogani_contact_info',
        'type' => 'textarea',
    ));

    // Social Media
    $wp_customize->add_section('ogani_social_media', array(
        'title' => __('Social Media', 'ogani'),
        'priority' => 40,
    ));

    // Facebook URL
    $wp_customize->add_setting('ogani_facebook', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ogani_facebook', array(
        'label' => __('Facebook URL', 'ogani'),
        'section' => 'ogani_social_media',
        'type' => 'url',
    ));

    // Twitter URL
    $wp_customize->add_setting('ogani_twitter', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ogani_twitter', array(
        'label' => __('Twitter URL', 'ogani'),
        'section' => 'ogani_social_media',
        'type' => 'url',
    ));

    // Instagram URL
    $wp_customize->add_setting('ogani_instagram', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ogani_instagram', array(
        'label' => __('Instagram URL', 'ogani'),
        'section' => 'ogani_social_media',
        'type' => 'url',
    ));

    // Pinterest URL
    $wp_customize->add_setting('ogani_pinterest', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control('ogani_pinterest', array(
        'label' => __('Pinterest URL', 'ogani'),
        'section' => 'ogani_social_media',
        'type' => 'url',
    ));
}
add_action('customize_register', 'ogani_customize_register');

/**
 * Helper Functions
 */

// Get customizer option
function ogani_get_option($option, $default = '') {
    return get_theme_mod($option, $default);
}

// Display social media links
function ogani_social_media() {
    $facebook = ogani_get_option('ogani_facebook');
    $twitter = ogani_get_option('ogani_twitter');
    $instagram = ogani_get_option('ogani_instagram');
    $pinterest = ogani_get_option('ogani_pinterest');

    if ($facebook || $twitter || $instagram || $pinterest) {
        echo '<div class="header__top__right__social">';
        if ($facebook) echo '<a href="' . esc_url($facebook) . '"><i class="fa fa-facebook"></i></a>';
        if ($twitter) echo '<a href="' . esc_url($twitter) . '"><i class="fa fa-twitter"></i></a>';
        if ($instagram) echo '<a href="' . esc_url($instagram) . '"><i class="fa fa-instagram"></i></a>';
        if ($pinterest) echo '<a href="' . esc_url($pinterest) . '"><i class="fa fa-pinterest-p"></i></a>';
        echo '</div>';
    }
}

// WooCommerce cart count
function ogani_cart_count() {
    if (class_exists('WooCommerce')) {
        $count = WC()->cart->get_cart_contents_count();
        return $count;
    }
    return 0;
}

// WooCommerce cart total
function ogani_cart_total() {
    if (class_exists('WooCommerce')) {
        return WC()->cart->get_cart_total();
    }
    return '$0.00';
}

/**
 * AJAX Functions
 */

// Add to cart AJAX
function ogani_add_to_cart() {
    check_ajax_referer('ogani_nonce', 'nonce');
    
    if (class_exists('WooCommerce')) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);
        
        $result = WC()->cart->add_to_cart($product_id, $quantity);
        
        if ($result) {
            wp_send_json_success(array(
                'message' => __('Product added to cart successfully!', 'ogani'),
                'cart_count' => ogani_cart_count(),
                'cart_total' => ogani_cart_total(),
            ));
        } else {
            wp_send_json_error(__('Failed to add product to cart.', 'ogani'));
        }
    }
    
    wp_die();
}
add_action('wp_ajax_ogani_add_to_cart', 'ogani_add_to_cart');
add_action('wp_ajax_nopriv_ogani_add_to_cart', 'ogani_add_to_cart');

/**
 * Include additional theme files
 */
require_once OGANI_THEME_DIR . '/inc/template-functions.php';
require_once OGANI_THEME_DIR . '/inc/customizer.php';

if (class_exists('WooCommerce')) {
    require_once OGANI_THEME_DIR . '/inc/woocommerce.php';
}

// Elementor Support
require_once OGANI_THEME_DIR . '/inc/elementor.php';

// AI Widgets
require_once OGANI_THEME_DIR . '/inc/ai-widgets.php';

// Vietnamese Language Support
require_once OGANI_THEME_DIR . '/inc/vietnamese.php';

