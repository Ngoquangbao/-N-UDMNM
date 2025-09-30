<?php
/**
 * The sidebar containing the shop grid widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-shop-grid')) {
    return;
}
?>

<aside id="shop-grid-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-shop-grid'); ?>
</aside><!-- #shop-grid-secondary -->