<?php
/**
 * The sidebar containing the blog details widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-blog-details')) {
    return;
}
?>

<aside id="blog-details-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-blog-details'); ?>
</aside><!-- #blog-details-secondary -->