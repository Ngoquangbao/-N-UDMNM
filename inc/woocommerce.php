<?php
/**
 * WooCommerce Integration
 *
 * @package Ogani
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * WooCommerce Theme Support
 */
function ogani_woocommerce_setup() {
    add_theme_support('woocommerce', array(
        'thumbnail_image_width' => 270,
        'single_image_width' => 600,
        'product_grid' => array(
            'default_rows' => 4,
            'min_rows' => 2,
            'default_columns' => 3,
            'min_columns' => 2,
            'max_columns' => 4,
        ),
    ));

    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'ogani_woocommerce_setup');

/**
 * Remove default WooCommerce wrappers
 */
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

/**
 * Add custom WooCommerce wrappers
 */
function ogani_woocommerce_wrapper_start() {
    echo '<div class="container"><div class="row"><div class="col-lg-12">';
}
add_action('woocommerce_before_main_content', 'ogani_woocommerce_wrapper_start', 10);

function ogani_woocommerce_wrapper_end() {
    echo '</div></div></div>';
}
add_action('woocommerce_after_main_content', 'ogani_woocommerce_wrapper_end', 10);

/**
 * Remove default WooCommerce sidebar
 */
remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);

/**
 * Change number of products per row
 */
function ogani_woocommerce_loop_columns() {
    return ogani_get_option('ogani_shop_columns', 3);
}
add_filter('loop_shop_columns', 'ogani_woocommerce_loop_columns');

/**
 * Change number of products per page
 */
function ogani_woocommerce_products_per_page() {
    return ogani_get_option('ogani_products_per_page', 12);
}
add_filter('loop_shop_per_page', 'ogani_woocommerce_products_per_page', 20);

/**
 * Custom cart fragments for AJAX
 */
function ogani_woocommerce_cart_fragments($fragments) {
    ob_start();
    ?>
    <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
    <?php
    $fragments['.header__cart span'] = ob_get_clean();

    ob_start();
    ?>
    <span class="cart-total"><?php echo WC()->cart->get_cart_total(); ?></span>
    <?php
    $fragments['.header__cart__price span'] = ob_get_clean();

    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments', 'ogani_woocommerce_cart_fragments');

/**
 * Remove WooCommerce breadcrumbs (we use our own)
 */
remove_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);

/**
 * Customize WooCommerce pagination
 */
function ogani_woocommerce_pagination() {
    echo '<div class="product__pagination">';
    
    $big = 999999999;
    echo paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => wc_get_loop_prop('total_pages'),
        'prev_text' => '<i class="fa fa-long-arrow-left"></i>',
        'next_text' => '<i class="fa fa-long-arrow-right"></i>',
        'type' => 'list',
        'end_size' => 3,
        'mid_size' => 3,
    ));
    
    echo '</div>';
}

/**
 * Remove default WooCommerce pagination and add custom one
 */
remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
add_action('woocommerce_after_shop_loop', 'ogani_woocommerce_pagination', 10);

/**
 * Customize single product tabs
 */
function ogani_woocommerce_product_tabs($tabs) {
    // Rename tabs
    if (isset($tabs['description'])) {
        $tabs['description']['title'] = __('Description', 'ogani');
        $tabs['description']['priority'] = 10;
    }
    
    if (isset($tabs['additional_information'])) {
        $tabs['additional_information']['title'] = __('Information', 'ogani');
        $tabs['additional_information']['priority'] = 20;
    }
    
    if (isset($tabs['reviews'])) {
        $tabs['reviews']['title'] = __('Reviews', 'ogani');
        $tabs['reviews']['priority'] = 30;
    }
    
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'ogani_woocommerce_product_tabs');

/**
 * Modify WooCommerce shop title
 */
function ogani_woocommerce_shop_page_title($title) {
    if (is_shop()) {
        return __('Shop', 'ogani');
    }
    return $title;
}
add_filter('woocommerce_page_title', 'ogani_woocommerce_shop_page_title');

/**
 * Custom WooCommerce checkout fields
 */
function ogani_woocommerce_checkout_fields($fields) {
    // Modify billing fields
    $fields['billing']['billing_first_name']['placeholder'] = __('First name', 'ogani');
    $fields['billing']['billing_last_name']['placeholder'] = __('Last name', 'ogani');
    $fields['billing']['billing_company']['placeholder'] = __('Company name (optional)', 'ogani');
    $fields['billing']['billing_address_1']['placeholder'] = __('Street address', 'ogani');
    $fields['billing']['billing_address_2']['placeholder'] = __('Apartment, suite, etc. (optional)', 'ogani');
    $fields['billing']['billing_city']['placeholder'] = __('Town / City', 'ogani');
    $fields['billing']['billing_postcode']['placeholder'] = __('ZIP Code', 'ogani');
    $fields['billing']['billing_phone']['placeholder'] = __('Phone', 'ogani');
    $fields['billing']['billing_email']['placeholder'] = __('Email address', 'ogani');
    
    return $fields;
}
add_filter('woocommerce_checkout_fields', 'ogani_woocommerce_checkout_fields');

/**
 * Custom WooCommerce single product image size
 */
function ogani_woocommerce_single_product_image_size() {
    return 'large';
}
add_filter('woocommerce_gallery_image_size', 'ogani_woocommerce_single_product_image_size');

/**
 * Custom WooCommerce product thumbnail size
 */
function ogani_woocommerce_product_thumbnail_size() {
    return 'ogani-product';
}
add_filter('single_product_archive_thumbnail_size', 'ogani_woocommerce_product_thumbnail_size');

/**
 * Remove WooCommerce default sorting dropdown (we have our own)
 */
remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);

/**
 * Remove WooCommerce result count (we have our own)
 */
remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);

/**
 * Custom WooCommerce notice wrapper
 */
function ogani_woocommerce_output_notices() {
    if (function_exists('wc_print_notices')) {
        echo '<div class="woocommerce-notices-wrapper">';
        wc_print_notices();
        echo '</div>';
    }
}

/**
 * Add custom styles for WooCommerce elements
 */
function ogani_woocommerce_styles() {
    ?>
    <style>
    .woocommerce-notices-wrapper {
        margin-bottom: 20px;
    }
    
    .woocommerce-message,
    .woocommerce-info,
    .woocommerce-error {
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
        position: relative;
    }
    
    .woocommerce-message {
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
    }
    
    .woocommerce-info {
        background-color: #d1ecf1;
        border: 1px solid #bee5eb;
        color: #0c5460;
    }
    
    .woocommerce-error {
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        color: #721c24;
    }
    
    .woocommerce-message a,
    .woocommerce-info a,
    .woocommerce-error a {
        color: inherit;
        text-decoration: underline;
    }
    
    .woocommerce-message::before {
        content: "✓ ";
        font-weight: bold;
        margin-right: 5px;
    }
    
    .woocommerce-info::before {
        content: "ℹ ";
        font-weight: bold;
        margin-right: 5px;
    }
    
    .woocommerce-error::before {
        content: "⚠ ";
        font-weight: bold;
        margin-right: 5px;
    }
    
    /* Product variations */
    .variations {
        margin-bottom: 20px;
    }
    
    .variations td {
        padding: 10px 0;
    }
    
    .variations select {
        width: 100%;
        padding: 10px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
    }
    
    /* Quantity input */
    .quantity input {
        width: 100px;
        text-align: center;
        padding: 10px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
    }
    
    /* Cart table */
    .woocommerce-cart-form table {
        width: 100%;
    }
    
    .woocommerce-cart-form td {
        padding: 15px;
        border-bottom: 1px solid #e1e1e1;
    }
    
    /* Checkout form */
    .woocommerce-checkout .form-row {
        margin-bottom: 20px;
    }
    
    .woocommerce-checkout input[type="text"],
    .woocommerce-checkout input[type="email"],
    .woocommerce-checkout input[type="tel"],
    .woocommerce-checkout select,
    .woocommerce-checkout textarea {
        width: 100%;
        padding: 15px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
        background: #f5f5f5;
    }
    
    .woocommerce-checkout input:focus,
    .woocommerce-checkout select:focus,
    .woocommerce-checkout textarea:focus {
        outline: none;
        border-color: #7fad39;
    }
    </style>
    <?php
}
add_action('wp_head', 'ogani_woocommerce_styles');

/**
 * Custom WooCommerce product search
 */
function ogani_woocommerce_product_search($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_search()) {
        if (isset($_GET['post_type']) && $_GET['post_type'] == 'product') {
            $query->set('post_type', 'product');
        }
    }
}
add_action('pre_get_posts', 'ogani_woocommerce_product_search');

/**
 * Add custom product badges
 */
function ogani_product_badges() {
    global $product;
    
    if ($product->is_on_sale()) {
        echo '<span class="product-badge sale-badge">' . __('Sale', 'ogani') . '</span>';
    }
    
    if ($product->is_featured()) {
        echo '<span class="product-badge featured-badge">' . __('Featured', 'ogani') . '</span>';
    }
    
    // New product badge (products created in last 30 days)
    $created = strtotime($product->get_date_created());
    if ((time() - $created) < (30 * DAY_IN_SECONDS)) {
        echo '<span class="product-badge new-badge">' . __('New', 'ogani') . '</span>';
    }
}

/**
 * Custom WooCommerce email styling
 */
function ogani_woocommerce_email_styles($css) {
    $css .= '
    .wc-email-header {
        background-color: #7fad39;
    }
    
    .wc-email-header h1 {
        color: white;
    }
    ';
    
    return $css;
}
add_filter('woocommerce_email_styles', 'ogani_woocommerce_email_styles');

/**
 * Modify WooCommerce registration form
 */
function ogani_woocommerce_registration_redirect($redirect_to) {
    return wc_get_page_permalink('myaccount');
}
add_filter('woocommerce_registration_redirect', 'ogani_woocommerce_registration_redirect');

/**
 * Custom WooCommerce login redirect
 */
function ogani_woocommerce_login_redirect($redirect, $user) {
    $redirect_page_id = url_to_postid($redirect);
    $checkout_page_id = wc_get_page_id('checkout');
    
    if ($redirect_page_id == $checkout_page_id) {
        return $redirect;
    }
    
    return wc_get_page_permalink('myaccount');
}
add_filter('woocommerce_login_redirect', 'ogani_woocommerce_login_redirect', 10, 2);