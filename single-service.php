<?php
/**
 * The template for displaying single service posts
 *
 * @package Ogani
 */

get_header(); ?>

<!-- Hero Section Begin -->
<section class="hero hero-normal">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="hero__categories">
                    <div class="hero__categories__all">
                        <i class="fa fa-bars"></i>
                        <span><?php _e('All departments', 'ogani'); ?></span>
                    </div>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_class' => '',
                        'container' => 'ul',
                        'fallback_cb' => false,
                    ));
                    ?>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="hero__search">
                    <div class="hero__search__form">
                        <?php get_search_form(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Hero Section End -->

<!-- Breadcrumb Section Begin -->
<section class="breadcrumb-section set-bg" data-setbg="<?php echo OGANI_THEME_URI; ?>/assets/img/breadcrumb.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2><?php the_title(); ?></h2>
                    <div class="breadcrumb__option">
                        <a href="<?php echo home_url(); ?>"><?php _e('Home', 'ogani'); ?></a>
                        <a href="<?php echo get_post_type_archive_link('service'); ?>"><?php _e('Services', 'ogani'); ?></a>
                        <span><?php the_title(); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Service Details Section Begin -->
<section class="product-details spad">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="product__details__pic">
                            <div class="product__details__pic__item">
                                <?php the_post_thumbnail('large', array('class' => 'product__details__pic__item--large')); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__text">
                        <h3><?php the_title(); ?></h3>
                        <div class="product__details__rating">
                            <?php
                            $categories = get_the_terms(get_the_ID(), 'service_category');
                            if ($categories && !is_wp_error($categories)) {
                                echo '<span>' . __('Category:', 'ogani') . ' ';
                                $category_names = array();
                                foreach ($categories as $category) {
                                    $category_names[] = $category->name;
                                }
                                echo implode(', ', $category_names);
                                echo '</span>';
                            }
                            ?>
                        </div>
                        <?php if (get_the_excerpt()) : ?>
                            <p><?php echo get_the_excerpt(); ?></p>
                        <?php endif; ?>
                        <div class="product__details__quantity">
                            <a href="#service-content" class="primary-btn"><?php _e('Learn More', 'ogani'); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12" id="service-content">
                    <div class="product__details__tab">
                        <div class="product__details__tab__desc">
                            <h6><?php _e('Service Description', 'ogani'); ?></h6>
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<!-- Service Details Section End -->

<!-- Related Services Section Begin -->
<section class="related-product">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title related__product__title">
                    <h2><?php _e('Related Services', 'ogani'); ?></h2>
                </div>
            </div>
        </div>
        <div class="row">
            <?php
            // Get related services
            $related_services = new WP_Query(array(
                'post_type' => 'service',
                'posts_per_page' => 4,
                'post__not_in' => array(get_the_ID()),
                'orderby' => 'rand',
            ));

            if ($related_services->have_posts()) :
                while ($related_services->have_posts()) : $related_services->the_post();
            ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product__item">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="product__item__pic set-bg" data-setbg="<?php echo get_the_post_thumbnail_url(); ?>">
                                    <ul class="product__item__pic__hover">
                                        <li><a href="<?php the_permalink(); ?>"><i class="fa fa-eye"></i></a></li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <div class="product__item__text">
                                <h6><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h6>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>
<!-- Related Services Section End -->

<?php get_footer(); ?>