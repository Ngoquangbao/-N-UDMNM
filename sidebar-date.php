<?php
/**
 * The sidebar containing the date widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-date')) {
    return;
}
?>

<aside id="date-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-date'); ?>
</aside><!-- #date-secondary -->