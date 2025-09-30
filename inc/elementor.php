<?php
/**
 * Elementor Integration
 *
 * @package Ogani
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Elementor Support
 */
function ogani_elementor_support() {
    // Add theme support for Elementor
    add_theme_support('elementor');
    
    // Add theme support for Elementor Pro features
    add_theme_support('elementor-pro');
    
    // Add locations for theme builder
    add_action('elementor/theme/register_locations', 'ogani_register_elementor_locations');
}
add_action('after_setup_theme', 'ogani_elementor_support');

/**
 * Register Elementor Locations
 */
function ogani_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_location('header');
    $elementor_theme_manager->register_location('footer');
    $elementor_theme_manager->register_location('single');
    $elementor_theme_manager->register_location('archive');
    $elementor_theme_manager->register_location('404');
}

/**
 * Enqueue Elementor Frontend Styles
 */
function ogani_elementor_frontend_styles() {
    wp_enqueue_style(
        'ogani-elementor-frontend',
        OGANI_THEME_URI . '/assets/css/elementor-frontend.css',
        array(),
        OGANI_VERSION
    );
}
add_action('elementor/frontend/after_enqueue_styles', 'ogani_elementor_frontend_styles');

/**
 * Custom Elementor Widgets
 */
function ogani_register_elementor_widgets() {
    // Make sure Elementor is active
    if (!did_action('elementor/loaded')) {
        return;
    }

    // Include widget files
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/hero-section.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/featured-products.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/categories-slider.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/blog-posts.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/services-grid.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-widgets/projects-showcase.php';

    // Register widgets
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Hero_Section_Widget());
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Featured_Products_Widget());
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Categories_Slider_Widget());
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Blog_Posts_Widget());
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Services_Grid_Widget());
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Ogani_Projects_Showcase_Widget());
}
add_action('elementor/widgets/widgets_registered', 'ogani_register_elementor_widgets');

/**
 * Add Elementor Widget Categories
 */
function ogani_add_elementor_widget_categories($elements_manager) {
    $elements_manager->add_category(
        'ogani',
        [
            'title' => __('Ogani Elements', 'ogani'),
            'icon' => 'fa fa-shopping-cart',
        ]
    );
}
add_action('elementor/elements/categories_registered', 'ogani_add_elementor_widget_categories');

/**
 * Elementor Canvas Template Support
 */
function ogani_elementor_canvas_support() {
    if (is_page_template('elementor_canvas')) {
        remove_action('wp_head', '_wp_render_title_tag', 1);
        remove_action('wp_head', 'wp_enqueue_scripts', 1);
        remove_action('wp_head', 'wp_print_styles', 8);
        remove_action('wp_head', 'wp_print_head_scripts', 9);
        remove_action('wp_footer', 'wp_print_footer_scripts', 20);
    }
}
add_action('wp', 'ogani_elementor_canvas_support');

/**
 * Add Custom CSS for Elementor
 */
function ogani_elementor_custom_css() {
    if (!\Elementor\Plugin::$instance->preview->is_preview_mode()) {
        return;
    }
    ?>
    <style>
    /* Elementor Custom Styles */
    .elementor-widget-ogani-hero .hero__text {
        position: relative;
        z-index: 1;
    }
    
    .elementor-widget-ogani-featured-products .product__item:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
    }
    
    .elementor-widget-ogani-categories .categories__item {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .elementor-widget-ogani-services .service__item {
        text-align: center;
        padding: 30px 20px;
        background: #fff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .elementor-widget-ogani-services .service__item:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    
    .elementor-widget-ogani-projects .project__item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
    }
    
    .elementor-widget-ogani-projects .project__item:hover .project__overlay {
        opacity: 1;
        visibility: visible;
    }
    
    .elementor-widget-ogani-projects .project__overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(127, 173, 57, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    </style>
    <?php
}
add_action('wp_head', 'ogani_elementor_custom_css');

/**
 * Elementor Pro Forms Integration
 */
function ogani_elementor_pro_forms_integration() {
    // Add custom form actions
    if (class_exists('\ElementorPro\Modules\Forms\Module')) {
        // Newsletter subscription action
        add_action('elementor_pro/forms/new_record', function($record, $handler) {
            $form_name = $record->get_form_settings('form_name');
            
            if ('newsletter' === $form_name) {
                $email = $record->get_field(['id' => 'email']);
                
                // Save to database or integrate with email service
                ogani_save_newsletter_subscription($email['value']);
            }
        }, 10, 2);
    }
}
add_action('init', 'ogani_elementor_pro_forms_integration');

/**
 * Save Newsletter Subscription
 */
function ogani_save_newsletter_subscription($email) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'ogani_newsletter';
    
    // Create table if not exists
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            email varchar(100) NOT NULL,
            date_subscribed datetime DEFAULT CURRENT_TIMESTAMP,
            status varchar(20) DEFAULT 'active',
            PRIMARY KEY (id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    // Insert email
    $wpdb->insert(
        $table_name,
        array(
            'email' => sanitize_email($email),
            'date_subscribed' => current_time('mysql'),
        )
    );
}

/**
 * Elementor Page Settings
 */
function ogani_elementor_page_settings() {
    // Add custom page settings for Elementor
    if (class_exists('\Elementor\Core\Settings\Manager')) {
        // Custom header/footer options
        add_action('elementor/documents/register_controls', function($document) {
            if (!$document instanceof \Elementor\Core\DocumentTypes\PageBase && !$document instanceof \Elementor\Modules\Library\Documents\Page) {
                return;
            }
            
            $document->start_controls_section(
                'ogani_page_settings',
                [
                    'label' => __('Ogani Page Settings', 'ogani'),
                    'tab' => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );
            
            $document->add_control(
                'ogani_hide_header',
                [
                    'label' => __('Hide Header', 'ogani'),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'default' => '',
                ]
            );
            
            $document->add_control(
                'ogani_hide_footer',
                [
                    'label' => __('Hide Footer', 'ogani'),
                    'type' => \Elementor\Controls_Manager::SWITCHER,
                    'default' => '',
                ]
            );
            
            $document->end_controls_section();
        });
    }
}
add_action('init', 'ogani_elementor_page_settings');

/**
 * Dynamic Content Integration
 */
function ogani_elementor_dynamic_tags() {
    if (!class_exists('\Elementor\Core\DynamicTags\Manager')) {
        return;
    }
    
    // Register custom dynamic tags
    require_once OGANI_THEME_DIR . '/inc/elementor-dynamic-tags/product-price.php';
    require_once OGANI_THEME_DIR . '/inc/elementor-dynamic-tags/service-icon.php';
    
    \Elementor\Plugin::$instance->dynamic_tags->register_tag('Ogani_Product_Price_Tag');
    \Elementor\Plugin::$instance->dynamic_tags->register_tag('Ogani_Service_Icon_Tag');
}
add_action('elementor/dynamic_tags/register_tags', 'ogani_elementor_dynamic_tags');

/**
 * Theme Builder Conditions
 */
function ogani_elementor_theme_builder_conditions() {
    if (!class_exists('\ElementorPro\Modules\ThemeBuilder\Module')) {
        return;
    }
    
    // Add custom conditions for WooCommerce
    add_filter('elementor_pro/theme_builder/conditions_config', function($config) {
        $config['woocommerce'] = [
            'label' => __('WooCommerce', 'ogani'),
            'conditions' => [
                'product_category' => __('Product Category', 'ogani'),
                'product_tag' => __('Product Tag', 'ogani'),
                'on_sale' => __('On Sale Products', 'ogani'),
            ]
        ];
        
        $config['ogani'] = [
            'label' => __('Ogani Custom', 'ogani'),
            'conditions' => [
                'service_category' => __('Service Category', 'ogani'),
                'project_category' => __('Project Category', 'ogani'),
            ]
        ];
        
        return $config;
    });
}
add_action('init', 'ogani_elementor_theme_builder_conditions');