<?php
/**
 * The sidebar containing the page widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-page')) {
    return;
}
?>

<aside id="page-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-page'); ?>
</aside><!-- #page-secondary -->