<?php
/**
 * The sidebar containing the tag widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-tag')) {
    return;
}
?>

<aside id="tag-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-tag'); ?>
</aside><!-- #tag-secondary -->