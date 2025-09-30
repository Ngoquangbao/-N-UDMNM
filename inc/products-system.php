<?php
/**
 * Built-in Products System - No Plugin Required
 * Tích hợp sẵn hệ thống sản phẩm giống WooCommerce
 *
 * @package Ogani
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Create Products Database Tables
 */
function ogani_create_product_tables() {
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();

    // Products table
    $table_products = $wpdb->prefix . 'ogani_products';
    $sql_products = "CREATE TABLE $table_products (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        description longtext,
        short_description text,
        price decimal(10,2) NOT NULL DEFAULT '0.00',
        sale_price decimal(10,2),
        sku varchar(100),
        stock_quantity int DEFAULT 0,
        stock_status varchar(20) DEFAULT 'instock',
        image_url varchar(500),
        gallery text,
        category_ids text,
        featured tinyint(1) DEFAULT 0,
        status varchar(20) DEFAULT 'publish',
        date_created datetime DEFAULT CURRENT_TIMESTAMP,
        date_modified datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY status (status),
        KEY featured (featured)
    ) $charset_collate;";

    // Product Categories table
    $table_categories = $wpdb->prefix . 'ogani_product_categories';
    $sql_categories = "CREATE TABLE $table_categories (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        slug varchar(255) NOT NULL,
        description text,
        parent_id mediumint(9) DEFAULT 0,
        image_url varchar(500),
        sort_order int DEFAULT 0,
        status varchar(20) DEFAULT 'active',
        PRIMARY KEY (id),
        UNIQUE KEY slug (slug)
    ) $charset_collate;";

    // Cart table
    $table_cart = $wpdb->prefix . 'ogani_cart';
    $sql_cart = "CREATE TABLE $table_cart (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        session_id varchar(255) NOT NULL,
        user_id mediumint(9) DEFAULT 0,
        product_id mediumint(9) NOT NULL,
        quantity int NOT NULL DEFAULT 1,
        price decimal(10,2) NOT NULL,
        date_added datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY session_id (session_id),
        KEY user_id (user_id),
        KEY product_id (product_id)
    ) $charset_collate;";

    // Orders table
    $table_orders = $wpdb->prefix . 'ogani_orders';
    $sql_orders = "CREATE TABLE $table_orders (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        order_number varchar(50) NOT NULL,
        user_id mediumint(9) DEFAULT 0,
        customer_name varchar(255) NOT NULL,
        customer_email varchar(255) NOT NULL,
        customer_phone varchar(50),
        billing_address text,
        shipping_address text,
        total_amount decimal(10,2) NOT NULL,
        status varchar(50) DEFAULT 'pending',
        payment_method varchar(100),
        payment_status varchar(50) DEFAULT 'pending',
        order_date datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY order_number (order_number),
        KEY user_id (user_id),
        KEY status (status)
    ) $charset_collate;";

    // Order Items table
    $table_order_items = $wpdb->prefix . 'ogani_order_items';
    $sql_order_items = "CREATE TABLE $table_order_items (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        order_id mediumint(9) NOT NULL,
        product_id mediumint(9) NOT NULL,
        product_name varchar(255) NOT NULL,
        quantity int NOT NULL DEFAULT 1,
        price decimal(10,2) NOT NULL,
        total decimal(10,2) NOT NULL,
        PRIMARY KEY (id),
        KEY order_id (order_id),
        KEY product_id (product_id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql_products);
    dbDelta($sql_categories);
    dbDelta($sql_cart);
    dbDelta($sql_orders);
    dbDelta($sql_order_items);

    // Insert default categories
    ogani_insert_default_categories();
    
    // Insert sample products
    ogani_insert_sample_products();
}

/**
 * Insert Default Categories
 */
function ogani_insert_default_categories() {
    global $wpdb;
    $table = $wpdb->prefix . 'ogani_product_categories';
    
    $categories = array(
        array(
            'name' => 'Trái cây tươi',
            'slug' => 'fresh-fruit',
            'description' => 'Trái cây tươi ngon, chất lượng cao',
            'image_url' => OGANI_THEME_URI . '/assets/img/categories/cat-1.jpg'
        ),
        array(
            'name' => 'Trái cây khô',
            'slug' => 'dried-fruit',
            'description' => 'Trái cây khô dinh dưỡng',
            'image_url' => OGANI_THEME_URI . '/assets/img/categories/cat-2.jpg'
        ),
        array(
            'name' => 'Rau củ',
            'slug' => 'vegetables',
            'description' => 'Rau củ tươi sạch',
            'image_url' => OGANI_THEME_URI . '/assets/img/categories/cat-3.jpg'
        ),
        array(
            'name' => 'Nước trái cây',
            'slug' => 'drink-fruits',
            'description' => 'Nước ép trái cây tự nhiên',
            'image_url' => OGANI_THEME_URI . '/assets/img/categories/cat-4.jpg'
        ),
        array(
            'name' => 'Thịt tươi',
            'slug' => 'fresh-meat',
            'description' => 'Thịt tươi sạch, chất lượng',
            'image_url' => OGANI_THEME_URI . '/assets/img/categories/cat-5.jpg'
        )
    );

    foreach ($categories as $category) {
        $wpdb->insert($table, $category);
    }
}

/**
 * Insert Sample Products
 */
function ogani_insert_sample_products() {
    global $wpdb;
    $table = $wpdb->prefix . 'ogani_products';
    
    $products = array(
        array(
            'name' => 'Cua Pool Security',
            'description' => 'Sản phẩm cua tươi sống, đảm bảo an toàn thực phẩm',
            'short_description' => 'Cua tươi sống chất lượng cao',
            'price' => 30.00,
            'sku' => 'CRAB-001',
            'stock_quantity' => 50,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-1.jpg',
            'category_ids' => '1,5',
            'featured' => 1
        ),
        array(
            'name' => 'Cam tươi Úc',
            'description' => 'Cam tươi nhập khẩu từ Úc, vị ngọt tự nhiên',
            'short_description' => 'Cam tươi nhập khẩu Úc',
            'price' => 25.00,
            'sale_price' => 20.00,
            'sku' => 'ORANGE-001',
            'stock_quantity' => 100,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-2.jpg',
            'category_ids' => '1',
            'featured' => 1
        ),
        array(
            'name' => 'Rau cải xanh hữu cơ',
            'description' => 'Rau cải xanh trồng theo phương pháp hữu cơ',
            'short_description' => 'Rau cải hữu cơ sạch',
            'price' => 15.00,
            'sku' => 'VEG-001',
            'stock_quantity' => 200,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-3.jpg',
            'category_ids' => '3',
            'featured' => 1
        ),
        array(
            'name' => 'Nước ép táo tự nhiên',
            'description' => 'Nước ép táo 100% tự nhiên, không chất bảo quản',
            'short_description' => 'Nước ép táo tự nhiên',
            'price' => 35.00,
            'sku' => 'JUICE-001',
            'stock_quantity' => 75,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-4.jpg',
            'category_ids' => '4',
            'featured' => 1
        ),
        array(
            'name' => 'Thịt bò Wagyu',
            'description' => 'Thịt bò Wagyu cao cấp, thịt mềm, vị ngọt đậm đà',
            'short_description' => 'Thịt bò Wagyu cao cấp',
            'price' => 80.00,
            'sale_price' => 70.00,
            'sku' => 'BEEF-001',
            'stock_quantity' => 20,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-5.jpg',
            'category_ids' => '5',
            'featured' => 1
        ),
        array(
            'name' => 'Dâu tây Đà Lạt',
            'description' => 'Dâu tây Đà Lạt tươi ngon, ngọt mát',
            'short_description' => 'Dâu tây Đà Lạt tươi',
            'price' => 45.00,
            'sku' => 'STRAWBERRY-001',
            'stock_quantity' => 60,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-6.jpg',
            'category_ids' => '1',
            'featured' => 1
        ),
        array(
            'name' => 'Hạt điều rang muối',
            'description' => 'Hạt điều rang muối thơm ngon, bổ dưỡng',
            'short_description' => 'Hạt điều rang muối',
            'price' => 28.00,
            'sku' => 'CASHEW-001',
            'stock_quantity' => 120,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-7.jpg',
            'category_ids' => '2',
            'featured' => 1
        ),
        array(
            'name' => 'Tôm sú tươi sống',
            'description' => 'Tôm sú tươi sống, đảm bảo chất lượng và vệ sinh',
            'short_description' => 'Tôm sú tươi sống',
            'price' => 55.00,
            'sku' => 'SHRIMP-001',
            'stock_quantity' => 40,
            'image_url' => OGANI_THEME_URI . '/assets/img/featured/feature-8.jpg',
            'category_ids' => '5',
            'featured' => 1
        )
    );

    foreach ($products as $product) {
        $wpdb->insert($table, $product);
    }
}

/**
 * Product Class
 */
class Ogani_Product {
    private $data = array();

    public function __construct($product_id = 0) {
        if ($product_id > 0) {
            $this->load_product($product_id);
        }
    }

    private function load_product($product_id) {
        global $wpdb;
        $table = $wpdb->prefix . 'ogani_products';
        $product = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $product_id), ARRAY_A);
        
        if ($product) {
            $this->data = $product;
        }
    }

    public function get_id() {
        return isset($this->data['id']) ? $this->data['id'] : 0;
    }

    public function get_name() {
        return isset($this->data['name']) ? $this->data['name'] : '';
    }

    public function get_price() {
        return isset($this->data['price']) ? floatval($this->data['price']) : 0;
    }

    public function get_sale_price() {
        return isset($this->data['sale_price']) ? floatval($this->data['sale_price']) : null;
    }

    public function get_price_html() {
        $price = $this->get_price();
        $sale_price = $this->get_sale_price();
        
        if ($sale_price && $sale_price < $price) {
            return '<del>$' . number_format($price, 2) . '</del> <ins>$' . number_format($sale_price, 2) . '</ins>';
        } else {
            return '$' . number_format($price, 2);
        }
    }

    public function get_image() {
        return isset($this->data['image_url']) ? $this->data['image_url'] : OGANI_THEME_URI . '/assets/img/product/product-1.jpg';
    }

    public function get_permalink() {
        return home_url('/product/' . $this->get_id());
    }

    public function is_featured() {
        return isset($this->data['featured']) ? (bool)$this->data['featured'] : false;
    }

    public function is_on_sale() {
        $sale_price = $this->get_sale_price();
        return $sale_price && $sale_price < $this->get_price();
    }

    public function get_stock_status() {
        return isset($this->data['stock_status']) ? $this->data['stock_status'] : 'instock';
    }

    public function get_stock_quantity() {
        return isset($this->data['stock_quantity']) ? intval($this->data['stock_quantity']) : 0;
    }

    public function get_description() {
        return isset($this->data['description']) ? $this->data['description'] : '';
    }

    public function get_short_description() {
        return isset($this->data['short_description']) ? $this->data['short_description'] : '';
    }

    public function get_categories() {
        if (!isset($this->data['category_ids'])) return array();
        
        global $wpdb;
        $category_ids = explode(',', $this->data['category_ids']);
        $table = $wpdb->prefix . 'ogani_product_categories';
        $categories = array();
        
        foreach ($category_ids as $cat_id) {
            $cat = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", trim($cat_id)), ARRAY_A);
            if ($cat) {
                $categories[] = $cat;
            }
        }
        
        return $categories;
    }
}

/**
 * Products Helper Functions
 */
function ogani_get_products($args = array()) {
    global $wpdb;
    $table = $wpdb->prefix . 'ogani_products';
    
    $defaults = array(
        'limit' => 10,
        'offset' => 0,
        'orderby' => 'date_created',
        'order' => 'DESC',
        'featured' => null,
        'category' => null,
        'search' => null,
        'status' => 'publish'
    );
    
    $args = wp_parse_args($args, $defaults);
    
    $where = "WHERE status = %s";
    $prepare_values = array($args['status']);
    
    if ($args['featured'] !== null) {
        $where .= " AND featured = %d";
        $prepare_values[] = $args['featured'] ? 1 : 0;
    }
    
    if ($args['search']) {
        $where .= " AND (name LIKE %s OR description LIKE %s)";
        $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
        $prepare_values[] = $search_term;
        $prepare_values[] = $search_term;
    }
    
    $orderby = sanitize_sql_orderby($args['orderby'] . ' ' . $args['order']);
    $limit = "LIMIT " . intval($args['offset']) . ", " . intval($args['limit']);
    
    $sql = "SELECT * FROM $table $where ORDER BY $orderby $limit";
    
    if (!empty($prepare_values)) {
        $sql = $wpdb->prepare($sql, $prepare_values);
    }
    
    $results = $wpdb->get_results($sql);
    $products = array();
    
    foreach ($results as $result) {
        $product = new Ogani_Product();
        $product->data = (array)$result;
        $products[] = $product;
    }
    
    return $products;
}

function ogani_get_product($product_id) {
    return new Ogani_Product($product_id);
}

function ogani_get_featured_products($limit = 8) {
    return ogani_get_products(array(
        'featured' => true,
        'limit' => $limit
    ));
}

function ogani_get_latest_products($limit = 6) {
    return ogani_get_products(array(
        'orderby' => 'date_created',
        'order' => 'DESC',
        'limit' => $limit
    ));
}

function ogani_get_categories() {
    global $wpdb;
    $table = $wpdb->prefix . 'ogani_product_categories';
    return $wpdb->get_results("SELECT * FROM $table WHERE status = 'active' ORDER BY sort_order, name");
}

/**
 * Initialize on theme activation
 */
function ogani_init_products_system() {
    ogani_create_product_tables();
    
    // Add rewrite rules for products
    add_rewrite_rule(
        '^product/([0-9]+)/?',
        'index.php?ogani_product_id=$matches[1]',
        'top'
    );
    
    add_rewrite_rule(
        '^shop/?([^/]*)/?',
        'index.php?ogani_shop=1&ogani_category=$matches[1]',
        'top'
    );
    
    // Flush rewrite rules
    flush_rewrite_rules();
}

/**
 * Add query vars
 */
function ogani_add_query_vars($vars) {
    $vars[] = 'ogani_product_id';
    $vars[] = 'ogani_shop';
    $vars[] = 'ogani_category';
    return $vars;
}
add_filter('query_vars', 'ogani_add_query_vars');

/**
 * Template redirect
 */
function ogani_template_redirect() {
    $product_id = get_query_var('ogani_product_id');
    $is_shop = get_query_var('ogani_shop');
    
    if ($product_id) {
        include(get_template_directory() . '/single-product-builtin.php');
        exit;
    }
    
    if ($is_shop) {
        include(get_template_directory() . '/shop-builtin.php');
        exit;
    }
}
add_action('template_redirect', 'ogani_template_redirect');

// Initialize when theme is activated
add_action('after_switch_theme', 'ogani_init_products_system');