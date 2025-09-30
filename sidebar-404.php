<?php
/**
 * The sidebar containing the 404 widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-404')) {
    return;
}
?>

<aside id="404-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-404'); ?>
</aside><!-- #404-secondary -->