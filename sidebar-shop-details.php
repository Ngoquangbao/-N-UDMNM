<?php
/**
 * The sidebar containing the shop details widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-shop-details')) {
    return;
}
?>

<aside id="shop-details-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-shop-details'); ?>
</aside><!-- #shop-details-secondary -->