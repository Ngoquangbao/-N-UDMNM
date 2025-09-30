<?php
/**
 * English translations for Ogani theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Load text domain
function ogani_load_textdomain() {
    load_theme_textdomain('ogani', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'ogani_load_textdomain');

// English translations (keeping original text)
function ogani_vietnamese_translations() {
    return array(
        // Header & Navigation
        'All departments' => 'All departments',
        'All Categories' => 'All Categories',
        'What do you need?' => 'What do you need?',
        'SEARCH' => 'SEARCH',
        'support 24/7 time' => 'support 24/7 time',
        'Login' => 'Login',
        'Register' => 'Register',
        'Wishlist' => 'Wishlist',
        'Shopping Cart' => 'Shopping Cart',
        'My Account' => 'My Account',
        'Checkout' => 'Checkout',
        
        // Home page
        'SHOP NOW' => 'SHOP NOW',
        'Featured Product' => 'Featured Product',
        'All' => 'All',
        'Latest Products' => 'Latest Products',
        'Top Rated Products' => 'Top Rated Products',
        'Review Products' => 'Review Products',
        'From The Blog' => 'From The Blog',
        
        // Products
        'Fresh Fruit' => 'Fresh Fruit',
        'Dried Fruit' => 'Dried Fruit',
        'Vegetables' => 'Vegetables',
        'Drink Fruits' => 'Drink Fruits',
        'Fresh Meat' => 'Fresh Meat',
        'Fruit & Nut Gifts' => 'Fruit & Nut Gifts',
        'Fresh Berries' => 'Fresh Berries',
        'Ocean Foods' => 'Ocean Foods',
        'Butter & Eggs' => 'Butter & Eggs',
        'Fastfood' => 'Fastfood',
        'Fresh Onion' => 'Fresh Onion',
        'Papayaya & Crisps' => 'Papayaya & Crisps',
        'Oatmeal' => 'Oatmeal',
        'Fresh Bananas' => 'Fresh Bananas',
        
        // Categories
        'Oranges' => 'Oranges',
        
        // Blog
        'Categories' => 'Categories',
        'Recent News' => 'Recent News',
        'Search By' => 'Search By',
        'READ MORE' => 'READ MORE',
        'No posts found' => 'No posts found',
        'Sorry, no posts were found matching your criteria.' => 'Sorry, no posts were found matching your criteria.',
        
        // Footer
        'About Us' => 'About Us',
        'Contact Us' => 'Contact Us',
        'Our Services' => 'Our Services',
        'Projects' => 'Projects',
        'Privacy Policy' => 'Privacy Policy',
        'Terms & Conditions' => 'Terms & Conditions',
        'Newsletter' => 'Newsletter',
        'Join Our Newsletter Now' => 'Join Our Newsletter Now',
        'Get E-mail updates about our latest shop and special offers.' => 'Get E-mail updates about our latest shop and special offers.',
        'Enter your mail' => 'Enter your mail',
        'SUBSCRIBE' => 'SUBSCRIBE',
        
        // Services & Projects
        'Services' => 'Services',
        'Service Categories' => 'Service Categories',
        'Services found' => 'Services found',
        'No services found.' => 'No services found.',
        'Service Description' => 'Service Description',
        'Related Services' => 'Related Services',
        'Learn More' => 'Learn More',
        
        'Project Categories' => 'Project Categories',
        'Projects found' => 'Projects found',
        'No projects found.' => 'No projects found.',
        'Project Details' => 'Project Details',
        'Related Projects' => 'Related Projects',
        'View Details' => 'View Details',
        'Category:' => 'Category:',
        'Date:' => 'Date:',
        
        // Common
        'Home' => 'Home',
        'Blog' => 'Blog',
        'Shop' => 'Shop',
        'Search...' => 'Search...',
        'Sort By' => 'Sort By',
        'Default' => 'Default',
        'Name' => 'Name',
        'Price' => 'Price',
        'Date' => 'Date',
        'Loading...' => 'Loading...',
        
        // Sample content
        'Cooking tips make cooking simple' => 'Cooking tips make cooking simple',
        '6 ways to prepare breakfast for 30' => '6 ways to prepare breakfast for 30',
        'Visit the clean farm in the US' => 'Visit the clean farm in the US',
        'Sed quia non numquam modi tempora indunt ut labore et dolore magnam aliquam quaerat' => 'Sed quia non numquam modi tempora indunt ut labore et dolore magnam aliquam quaerat',
        'Crab Pool Security' => 'Crab Pool Security',
        
        // E-commerce
        'Add to cart' => 'Add to cart',
        'Add to wishlist' => 'Add to wishlist',
        'Quick view' => 'Quick view',
        'Compare' => 'Compare',
        'Sale!' => 'Sale!',
        'New' => 'New',
        'Hot' => 'Hot',
        'Out of stock' => 'Out of stock',
        'In stock' => 'In stock',
        
        // 404 Page
        'Page Not Found' => 'Page Not Found',
        'The page you are looking for does not exist.' => 'The page you are looking for does not exist.',
        'Go back to homepage' => 'Go back to homepage',
    );
}

// Apply translations (keeping English)
function ogani_apply_vietnamese() {
    $translations = ogani_vietnamese_translations();
    
    foreach ($translations as $original => $english) {
        add_filter('gettext', function($translated_text, $text, $domain) use ($original, $english) {
            if ($domain === 'ogani' && $text === $original) {
                return $english;
            }
            return $translated_text;
        }, 10, 3);
    }
}
add_action('init', 'ogani_apply_vietnamese');