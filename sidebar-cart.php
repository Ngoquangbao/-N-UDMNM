<?php
/**
 * The sidebar containing the cart widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-cart')) {
    return;
}
?>

<aside id="cart-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-cart'); ?>
</aside><!-- #cart-secondary -->
