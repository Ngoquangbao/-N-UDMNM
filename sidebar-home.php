<?php
/**
 * The sidebar containing the home widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-home')) {
    return;
}
?>

<aside id="home-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-home'); ?>
</aside><!-- #home-secondary -->