<?php
/**
 * The sidebar containing the archive widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-archive')) {
    return;
}
?>

<aside id="archive-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-archive'); ?>
</aside><!-- #archive-secondary -->