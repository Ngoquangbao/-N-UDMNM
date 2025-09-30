<?php
/**
 * AI-Powered Custom Widgets
 *
 * @package Ogani
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * AI Product Recommendation Widget
 */
class Ogani_AI_Product_Recommendation_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'ogani_ai_product_recommendation',
            __('AI Product Recommendations', 'ogani'),
            array('description' => __('AI-powered product recommendations based on user behavior', 'ogani'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $recommendations = $this->get_ai_recommendations();
        
        if (!empty($recommendations)) {
            echo '<div class="ai-recommendations">';
            foreach ($recommendations as $product_id) {
                $product = wc_get_product($product_id);
                if ($product) {
                    echo '<div class="ai-recommendation-item">';
                    echo '<a href="' . get_permalink($product_id) . '">';
                    echo $product->get_image('thumbnail');
                    echo '<h6>' . $product->get_name() . '</h6>';
                    echo '<span class="price">' . $product->get_price_html() . '</span>';
                    echo '</a>';
                    echo '</div>';
                }
            }
            echo '</div>';
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recommended for You', 'ogani');
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:', 'ogani'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }

    private function get_ai_recommendations() {
        // AI recommendation logic based on user behavior
        $user_id = get_current_user_id();
        $recommendations = array();

        if ($user_id) {
            // Get user's purchase history
            $orders = wc_get_orders(array(
                'customer_id' => $user_id,
                'status' => 'completed',
                'limit' => 10,
            ));

            $purchased_categories = array();
            foreach ($orders as $order) {
                foreach ($order->get_items() as $item) {
                    $product = $item->get_product();
                    if ($product) {
                        $categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));
                        $purchased_categories = array_merge($purchased_categories, $categories);
                    }
                }
            }

            if (!empty($purchased_categories)) {
                // Get products from similar categories
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => 4,
                    'orderby' => 'rand',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field' => 'term_id',
                            'terms' => array_unique($purchased_categories),
                        ),
                    ),
                );

                $products = get_posts($args);
                foreach ($products as $product) {
                    $recommendations[] = $product->ID;
                }
            }
        }

        // Fallback: Get popular products
        if (empty($recommendations)) {
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => 4,
                'meta_key' => 'total_sales',
                'orderby' => 'meta_value_num',
                'order' => 'DESC',
            );

            $products = get_posts($args);
            foreach ($products as $product) {
                $recommendations[] = $product->ID;
            }
        }

        return $recommendations;
    }
}

/**
 * Smart Search Widget with AI
 */
class Ogani_AI_Smart_Search_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'ogani_ai_smart_search',
            __('AI Smart Search', 'ogani'),
            array('description' => __('Smart search with AI-powered suggestions', 'ogani'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        ?>
        <div class="ai-smart-search">
            <form class="search-form" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <div class="search-input-wrapper">
                    <input type="text" name="s" id="ai-search-input" placeholder="<?php _e('Search products...', 'ogani'); ?>" autocomplete="off">
                    <button type="submit"><i class="fa fa-search"></i></button>
                    <input type="hidden" name="post_type" value="product">
                </div>
                <div id="ai-search-suggestions" class="search-suggestions" style="display:none;"></div>
            </form>
        </div>

        <script>
        jQuery(document).ready(function($) {
            let searchTimeout;
            
            $('#ai-search-input').on('keyup', function() {
                const query = $(this).val();
                
                if (query.length < 2) {
                    $('#ai-search-suggestions').hide();
                    return;
                }
                
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: ogani_ajax.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'ai_search_suggestions',
                            query: query,
                            nonce: ogani_ajax.nonce
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#ai-search-suggestions').html(response.data).show();
                            }
                        }
                    });
                }, 300);
            });
            
            $(document).on('click', '.search-suggestion-item', function() {
                const title = $(this).find('.suggestion-title').text();
                $('#ai-search-input').val(title);
                $('#ai-search-suggestions').hide();
                $('.search-form').submit();
            });
        });
        </script>
        <?php

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Smart Search', 'ogani');
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:', 'ogani'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        return $instance;
    }
}

/**
 * Dynamic Content Widget
 */
class Ogani_Dynamic_Content_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'ogani_dynamic_content',
            __('Dynamic Content', 'ogani'),
            array('description' => __('Dynamic content based on user preferences', 'ogani'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $content_type = !empty($instance['content_type']) ? $instance['content_type'] : 'recent_posts';
        
        switch ($content_type) {
            case 'trending_products':
                $this->display_trending_products();
                break;
            case 'seasonal_offers':
                $this->display_seasonal_offers();
                break;
            case 'user_favorites':
                $this->display_user_favorites();
                break;
            default:
                $this->display_recent_posts();
        }

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Dynamic Content', 'ogani');
        $content_type = !empty($instance['content_type']) ? $instance['content_type'] : 'recent_posts';
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:', 'ogani'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('content_type'); ?>"><?php _e('Content Type:', 'ogani'); ?></label>
            <select class="widefat" id="<?php echo $this->get_field_id('content_type'); ?>" name="<?php echo $this->get_field_name('content_type'); ?>">
                <option value="recent_posts" <?php selected($content_type, 'recent_posts'); ?>><?php _e('Recent Posts', 'ogani'); ?></option>
                <option value="trending_products" <?php selected($content_type, 'trending_products'); ?>><?php _e('Trending Products', 'ogani'); ?></option>
                <option value="seasonal_offers" <?php selected($content_type, 'seasonal_offers'); ?>><?php _e('Seasonal Offers', 'ogani'); ?></option>
                <option value="user_favorites" <?php selected($content_type, 'user_favorites'); ?>><?php _e('User Favorites', 'ogani'); ?></option>
            </select>
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['content_type'] = (!empty($new_instance['content_type'])) ? $new_instance['content_type'] : 'recent_posts';
        return $instance;
    }

    private function display_trending_products() {
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 5,
            'meta_key' => '_sales_count',
            'orderby' => 'meta_value_num',
            'order' => 'DESC',
        );

        $products = new WP_Query($args);

        if ($products->have_posts()) {
            echo '<div class="trending-products">';
            while ($products->have_posts()) {
                $products->the_post();
                $product = wc_get_product(get_the_ID());
                echo '<div class="trending-item">';
                echo '<a href="' . get_permalink() . '">';
                echo get_the_post_thumbnail(get_the_ID(), 'thumbnail');
                echo '<div class="trending-info">';
                echo '<h6>' . get_the_title() . '</h6>';
                echo '<span class="price">' . $product->get_price_html() . '</span>';
                echo '</div>';
                echo '</a>';
                echo '</div>';
            }
            echo '</div>';
            wp_reset_postdata();
        }
    }

    private function display_seasonal_offers() {
        // Get current season based on date
        $current_month = date('n');
        $seasonal_category = '';
        
        if (in_array($current_month, [12, 1, 2])) {
            $seasonal_category = 'winter-specials';
        } elseif (in_array($current_month, [3, 4, 5])) {
            $seasonal_category = 'spring-fresh';
        } elseif (in_array($current_month, [6, 7, 8])) {
            $seasonal_category = 'summer-deals';
        } else {
            $seasonal_category = 'autumn-harvest';
        }

        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 5,
            'meta_query' => array(
                array(
                    'key' => '_sale_price',
                    'compare' => 'EXISTS',
                ),
            ),
        );

        $products = new WP_Query($args);

        if ($products->have_posts()) {
            echo '<div class="seasonal-offers">';
            while ($products->have_posts()) {
                $products->the_post();
                $product = wc_get_product(get_the_ID());
                echo '<div class="offer-item">';
                echo '<a href="' . get_permalink() . '">';
                echo get_the_post_thumbnail(get_the_ID(), 'thumbnail');
                echo '<div class="offer-info">';
                echo '<h6>' . get_the_title() . '</h6>';
                echo '<span class="price">' . $product->get_price_html() . '</span>';
                if ($product->is_on_sale()) {
                    echo '<span class="sale-badge">' . __('Sale!', 'ogani') . '</span>';
                }
                echo '</div>';
                echo '</a>';
                echo '</div>';
            }
            echo '</div>';
            wp_reset_postdata();
        }
    }

    private function display_user_favorites() {
        $user_id = get_current_user_id();
        
        if ($user_id) {
            $favorites = get_user_meta($user_id, 'favorite_products', true);
            
            if (!empty($favorites) && is_array($favorites)) {
                echo '<div class="user-favorites">';
                foreach (array_slice($favorites, 0, 5) as $product_id) {
                    $product = wc_get_product($product_id);
                    if ($product) {
                        echo '<div class="favorite-item">';
                        echo '<a href="' . get_permalink($product_id) . '">';
                        echo $product->get_image('thumbnail');
                        echo '<div class="favorite-info">';
                        echo '<h6>' . $product->get_name() . '</h6>';
                        echo '<span class="price">' . $product->get_price_html() . '</span>';
                        echo '</div>';
                        echo '</a>';
                        echo '</div>';
                    }
                }
                echo '</div>';
            }
        } else {
            echo '<p>' . __('Please login to see your favorites.', 'ogani') . '</p>';
        }
    }

    private function display_recent_posts() {
        $args = array(
            'post_type' => 'post',
            'posts_per_page' => 5,
            'orderby' => 'date',
            'order' => 'DESC',
        );

        $posts = new WP_Query($args);

        if ($posts->have_posts()) {
            echo '<div class="recent-posts">';
            while ($posts->have_posts()) {
                $posts->the_post();
                echo '<div class="recent-post-item">';
                echo '<a href="' . get_permalink() . '">';
                if (has_post_thumbnail()) {
                    echo get_the_post_thumbnail(get_the_ID(), 'thumbnail');
                }
                echo '<div class="post-info">';
                echo '<h6>' . get_the_title() . '</h6>';
                echo '<span class="date">' . get_the_date() . '</span>';
                echo '</div>';
                echo '</a>';
                echo '</div>';
            }
            echo '</div>';
            wp_reset_postdata();
        }
    }
}

/**
 * Register Widgets
 */
function ogani_register_ai_widgets() {
    register_widget('Ogani_AI_Product_Recommendation_Widget');
    register_widget('Ogani_AI_Smart_Search_Widget');
    register_widget('Ogani_Dynamic_Content_Widget');
}
add_action('widgets_init', 'ogani_register_ai_widgets');

/**
 * AJAX Handler for AI Search Suggestions
 */
function ogani_ai_search_suggestions() {
    check_ajax_referer('ogani_nonce', 'nonce');
    
    $query = sanitize_text_field($_POST['query']);
    
    if (strlen($query) < 2) {
        wp_send_json_error();
    }

    // Search in products
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 5,
        's' => $query,
        'post_status' => 'publish',
    );

    $products = new WP_Query($args);
    $suggestions = '';

    if ($products->have_posts()) {
        while ($products->have_posts()) {
            $products->the_post();
            $product = wc_get_product(get_the_ID());
            
            $suggestions .= '<div class="search-suggestion-item">';
            $suggestions .= get_the_post_thumbnail(get_the_ID(), 'thumbnail');
            $suggestions .= '<div class="suggestion-content">';
            $suggestions .= '<div class="suggestion-title">' . get_the_title() . '</div>';
            $suggestions .= '<div class="suggestion-price">' . $product->get_price_html() . '</div>';
            $suggestions .= '</div>';
            $suggestions .= '</div>';
        }
        wp_reset_postdata();
    }

    if (empty($suggestions)) {
        $suggestions = '<div class="no-suggestions">' . __('No products found', 'ogani') . '</div>';
    }

    wp_send_json_success($suggestions);
}
add_action('wp_ajax_ai_search_suggestions', 'ogani_ai_search_suggestions');
add_action('wp_ajax_nopriv_ai_search_suggestions', 'ogani_ai_search_suggestions');