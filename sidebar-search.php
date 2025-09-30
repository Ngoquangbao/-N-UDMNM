<?php
/**
 * The sidebar containing the search widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-search')) {
    return;
}
?>

<aside id="search-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-search'); ?>
</aside><!-- #search-secondary -->