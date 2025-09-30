<?php
/**
 * Customizer Settings for Ogani Theme
 *
 * @package Ogani
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add customizer settings
 */
// Bắt đầu sửa lỗi ở đây (Dòng 17)
if (!function_exists('ogani_customize_register')) {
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
} // Kết thúc sửa lỗi ở đây

add_action('customize_register', 'ogani_customize_register');