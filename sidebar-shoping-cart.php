<?php
/**
 * The sidebar containing the shopping cart widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-shoping-cart')) {
    return;
}
?>

<aside id="shoping-cart-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-shoping-cart'); ?>
</aside><!-- #shoping-cart-secondary -->