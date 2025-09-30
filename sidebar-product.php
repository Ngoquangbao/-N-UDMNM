<?php
/**
 * The sidebar containing the product widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-product')) {
    return;
}
?>

<aside id="product-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-product'); ?>
</aside><!-- #product-secondary -->