<?php
/**
 * The sidebar containing the category widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-category')) {
    return;
}
?>

<aside id="category-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-category'); ?>
</aside><!-- #category-secondary -->