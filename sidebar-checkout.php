<?php
/**
 * The sidebar containing the checkout widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-checkout')) {
    return;
}
?>

<aside id="checkout-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-checkout'); ?>
</aside><!-- #checkout-secondary -->