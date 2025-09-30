<?php
/**
 * The sidebar containing the footer widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-footer')) {
    return;
}
?>

<aside id="footer-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-footer'); ?>
</aside><!-- #footer-secondary -->
