<?php
/**
 * Template Functions for Ogani Theme
 *
 * @package Ogani
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get theme option
 */
if (!function_exists('ogani_get_option')) { // Thêm điều kiện này cho an toàn
    function ogani_get_option($option, $default = '') {
        return get_theme_mod($option, $default);
    }
}

/**
 * Display social media links
 */
if (!function_exists('ogani_social_media')) { // Thêm điều kiện này cho an toàn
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
}

/**
 * WooCommerce cart count
 */
// Bắt đầu sửa lỗi ở đây (Dòng 48 trong file của bạn)
if (!function_exists('ogani_cart_count')) { 
    function ogani_cart_count() {
        if (class_exists('WooCommerce')) {
            return WC()->cart->get_cart_contents_count();
        }
        return 0;
    }
} // Kết thúc sửa lỗi ở đây

/**
 * WooCommerce cart total
 */
if (!function_exists('ogani_cart_total')) { // Thêm điều kiện này cho an toàn
    function ogani_cart_total() {
        if (class_exists('WooCommerce')) {
            return WC()->cart->get_cart_total();
        }
        return '$0.00';
    }
}

/**
 * Get breadcrumbs
 */
if (!function_exists('ogani_breadcrumbs')) { // Thêm điều kiện này cho an toàn
    function ogani_breadcrumbs() {
        if (function_exists('yoast_breadcrumb')) {
            yoast_breadcrumb('<div class="breadcrumb">', '</div>');
        } else {
            // Custom breadcrumbs
            echo '<div class="breadcrumb">';
            echo '<a href="' . esc_url(home_url('/')) . '">' . __('Home', 'ogani') . '</a>';
            
            if (is_category() || is_single()) {
                echo ' <span class="separator">/</span> ';
                the_category(' <span class="separator">/</span> ');
                if (is_single()) {
                    echo ' <span class="separator">/</span> ';
                    the_title();
                }
            } elseif (is_page()) {
                echo ' <span class="separator">/</span> ';
                the_title();
            } elseif (is_search()) {
                echo ' <span class="separator">/</span> ';
                echo __('Search Results for: ', 'ogani') . get_search_query();
            } elseif (is_404()) {
                echo ' <span class="separator">/</span> ';
                echo __('404 - Page Not Found', 'ogani');
            }
            
            echo '</div>';
        }
    }
}

/**
 * Get post excerpt
 */
if (!function_exists('ogani_excerpt')) { // Thêm điều kiện này cho an toàn
    function ogani_excerpt($length = 20) {
        $excerpt = get_the_excerpt();
        if (empty($excerpt)) {
            $excerpt = get_the_content();
        }
        
        $excerpt = strip_shortcodes($excerpt);
        $excerpt = strip_tags($excerpt);
        
        if (strlen($excerpt) > $length) {
            $excerpt = substr($excerpt, 0, $length);
            $excerpt = substr($excerpt, 0, strrpos($excerpt, ' '));
            $excerpt .= '...';
        }
        
        return $excerpt;
    }
}

/**
 * Get post reading time
 */
if (!function_exists('ogani_reading_time')) { // Thêm điều kiện này cho an toàn
    function ogani_reading_time() {
        $content = get_post_field('post_content', get_the_ID());
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // 200 words per minute
        
        return $reading_time . ' min read';
    }
}

/**
 * Get post views count
 */
if (!function_exists('ogani_post_views')) { // Thêm điều kiện này cho an toàn
    function ogani_post_views($post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        
        $views = get_post_meta($post_id, 'post_views', true);
        return $views ? $views : 0;
    }
}

/**
 * Increment post views
 */
if (!function_exists('ogani_increment_views')) { // Thêm điều kiện này cho an toàn
    function ogani_increment_views($post_id = null) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        
        $views = get_post_meta($post_id, 'post_views', true);
        $views = $views ? $views : 0;
        $views++;
        
        update_post_meta($post_id, 'post_views', $views);
    }
}

/**
 * Get related posts
 */
if (!function_exists('ogani_related_posts')) { // Thêm điều kiện này cho an toàn
    function ogani_related_posts($post_id = null, $limit = 3) {
        if (!$post_id) {
            $post_id = get_the_ID();
        }
        
        $categories = wp_get_post_categories($post_id);
        
        if (empty($categories)) {
            return array();
        }
        
        $args = array(
            'category__in' => $categories,
            'post__not_in' => array($post_id),
            'posts_per_page' => $limit,
            'orderby' => 'rand'
        );
        
        return get_posts($args);
    }
}

/**
 * Get popular posts
 */
if (!function_exists('ogani_popular_posts')) { // Thêm điều kiện này cho an toàn
    function ogani_popular_posts($limit = 5) {
        $args = array(
            'posts_per_page' => $limit,
            'meta_key' => 'post_views',
            'orderby' => 'meta_value_num',
            'order' => 'DESC'
        );
        
        return get_posts($args);
    }
}

/**
 * Get recent posts
 */
if (!function_exists('ogani_recent_posts')) { // Thêm điều kiện này cho an toàn
    function ogani_recent_posts($limit = 5) {
        $args = array(
            'posts_per_page' => $limit,
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        return get_posts($args);
    }
}

/**
 * Get featured posts
 */
if (!function_exists('ogani_featured_posts')) { // Thêm điều kiện này cho an toàn
    function ogani_featured_posts($limit = 5) {
        $args = array(
            'posts_per_page' => $limit,
            'meta_key' => 'featured_post',
            'meta_value' => '1',
            'orderby' => 'date',
            'order' => 'DESC'
        );
        
        return get_posts($args);
    }
}