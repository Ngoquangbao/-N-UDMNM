<?php
/**
 * The sidebar containing the single widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-single')) {
    return;
}
?>

<aside id="single-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-single'); ?>
</aside><!-- #single-secondary -->