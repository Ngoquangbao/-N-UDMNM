<?php
/**
 * The sidebar containing the shop widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-shop')) {
    return;
}
?>

<aside id="shop-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-shop'); ?>
</aside><!-- #shop-secondary -->
