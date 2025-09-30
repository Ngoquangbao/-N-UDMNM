<?php
/**
 * The sidebar containing the blog widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-blog')) {
    return;
}
?>

<aside id="blog-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-blog'); ?>
</aside><!-- #blog-secondary -->