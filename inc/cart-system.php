<?php
/**
 * Built-in Cart System - No Plugin Required
 * Hệ thống giỏ hàng tích hợp sẵn
 *
 * @package Ogani
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Cart Class
 */
class Ogani_Cart {
    private static $instance = null;
    private $cart_session_key = 'ogani_cart';

    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        if (!session_id()) {
            session_start();
        }
        
        // Initialize cart if not exists
        if (!isset($_SESSION[$this->cart_session_key])) {
            $_SESSION[$this->cart_session_key] = array();
        }

        add_action('wp_ajax_ogani_add_to_cart', array($this, 'ajax_add_to_cart'));
        add_action('wp_ajax_nopriv_ogani_add_to_cart', array($this, 'ajax_add_to_cart'));
        
        add_action('wp_ajax_ogani_remove_from_cart', array($this, 'ajax_remove_from_cart'));
        add_action('wp_ajax_nopriv_ogani_remove_from_cart', array($this, 'ajax_remove_from_cart'));
        
        add_action('wp_ajax_ogani_update_cart', array($this, 'ajax_update_cart'));
        add_action('wp_ajax_nopriv_ogani_update_cart', array($this, 'ajax_update_cart'));
    }

    /**
     * Add product to cart
     */
    public function add_to_cart($product_id, $quantity = 1) {
        $product = ogani_get_product($product_id);
        
        if (!$product || $product->get_id() == 0) {
            return false;
        }

        $cart_item_key = $product_id;
        
        if (isset($_SESSION[$this->cart_session_key][$cart_item_key])) {
            $_SESSION[$this->cart_session_key][$cart_item_key]['quantity'] += $quantity;
        } else {
            $_SESSION[$this->cart_session_key][$cart_item_key] = array(
                'product_id' => $product_id,
                'quantity' => $quantity,
                'price' => $product->get_sale_price() ? $product->get_sale_price() : $product->get_price()
            );
        }

        return true;
    }

    /**
     * Remove product from cart
     */
    public function remove_from_cart($cart_item_key) {
        if (isset($_SESSION[$this->cart_session_key][$cart_item_key])) {
            unset($_SESSION[$this->cart_session_key][$cart_item_key]);
            return true;
        }
        return false;
    }

    /**
     * Update cart item quantity
     */
    public function update_cart($cart_item_key, $quantity) {
        if (isset($_SESSION[$this->cart_session_key][$cart_item_key])) {
            if ($quantity <= 0) {
                return $this->remove_from_cart($cart_item_key);
            }
            $_SESSION[$this->cart_session_key][$cart_item_key]['quantity'] = $quantity;
            return true;
        }
        return false;
    }

    /**
     * Get cart contents
     */
    public function get_cart() {
        return isset($_SESSION[$this->cart_session_key]) ? $_SESSION[$this->cart_session_key] : array();
    }

    /**
     * Get cart item count
     */
    public function get_cart_count() {
        $count = 0;
        foreach ($this->get_cart() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    /**
     * Get cart total
     */
    public function get_cart_total() {
        $total = 0;
        foreach ($this->get_cart() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Get cart subtotal
     */
    public function get_cart_subtotal() {
        return $this->get_cart_total();
    }

    /**
     * Clear cart
     */
    public function clear_cart() {
        $_SESSION[$this->cart_session_key] = array();
    }

    /**
     * AJAX Add to cart
     */
    public function ajax_add_to_cart() {
        check_ajax_referer('ogani_nonce', 'nonce');
        
        $product_id = intval($_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if ($this->add_to_cart($product_id, $quantity)) {
            wp_send_json_success(array(
                'message' => 'Đã thêm sản phẩm vào giỏ hàng!',
                'cart_count' => $this->get_cart_count(),
                'cart_total' => '$' . number_format($this->get_cart_total(), 2),
            ));
        } else {
            wp_send_json_error('Không thể thêm sản phẩm vào giỏ hàng.');
        }
    }

    /**
     * AJAX Remove from cart
     */
    public function ajax_remove_from_cart() {
        check_ajax_referer('ogani_nonce', 'nonce');
        
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        
        if ($this->remove_from_cart($cart_item_key)) {
            wp_send_json_success(array(
                'message' => 'Đã xóa sản phẩm khỏi giỏ hàng!',
                'cart_count' => $this->get_cart_count(),
                'cart_total' => '$' . number_format($this->get_cart_total(), 2),
            ));
        } else {
            wp_send_json_error('Không thể xóa sản phẩm.');
        }
    }

    /**
     * AJAX Update cart
     */
    public function ajax_update_cart() {
        check_ajax_referer('ogani_nonce', 'nonce');
        
        $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
        $quantity = intval($_POST['quantity']);
        
        if ($this->update_cart($cart_item_key, $quantity)) {
            wp_send_json_success(array(
                'message' => 'Đã cập nhật giỏ hàng!',
                'cart_count' => $this->get_cart_count(),
                'cart_total' => '$' . number_format($this->get_cart_total(), 2),
            ));
        } else {
            wp_send_json_error('Không thể cập nhật giỏ hàng.');
        }
    }
}

// Initialize cart
function ogani_cart() {
    return Ogani_Cart::instance();
}

// Initialize on WordPress init
add_action('init', 'ogani_cart');

/**
 * Cart Helper Functions
 */
function ogani_get_cart_count() {
    return ogani_cart()->get_cart_count();
}

function ogani_get_cart_total() {
    return ogani_cart()->get_cart_total();
}

function ogani_get_cart_contents() {
    return ogani_cart()->get_cart();
}