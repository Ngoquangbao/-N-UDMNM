<?php
/**
 * The sidebar containing the author widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-author')) {
    return;
}
?>

<aside id="author-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-author'); ?>
</aside><!-- #author-secondary -->