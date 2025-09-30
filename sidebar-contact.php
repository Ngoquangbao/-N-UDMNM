<?php
/**
 * The sidebar containing the contact widget area
 *
 * @package Ogani
 */

if (!is_active_sidebar('sidebar-contact')) {
    return;
}
?>

<aside id="contact-secondary" class="widget-area">
    <?php dynamic_sidebar('sidebar-contact'); ?>
</aside><!-- #contact-secondary -->