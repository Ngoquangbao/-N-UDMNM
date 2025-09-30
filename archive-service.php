<?php
/**
 * The template for displaying service archive pages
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
                    <h2><?php _e('Services', 'ogani'); ?></h2>
                    <div class="breadcrumb__option">
                        <a href="<?php echo home_url(); ?>"><?php _e('Home', 'ogani'); ?></a>
                        <span><?php _e('Services', 'ogani'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Service Section Begin -->
<section class="product spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-5">
                <div class="sidebar">
                    <div class="sidebar__item">
                        <h4><?php _e('Service Categories', 'ogani'); ?></h4>
                        <?php
                        $terms = get_terms(array(
                            'taxonomy' => 'service_category',
                            'hide_empty' => true,
                        ));
                        if (!empty($terms) && !is_wp_error($terms)) {
                            echo '<ul>';
                            foreach ($terms as $term) {
                                echo '<li><a href="' . get_term_link($term) . '">' . $term->name . '</a></li>';
                            }
                            echo '</ul>';
                        }
                        ?>
                    </div>
                    <?php get_sidebar(); ?>
                </div>
            </div>
            <div class="col-lg-9 col-md-7">
                <div class="filter__item">
                    <div class="row">
                        <div class="col-lg-4 col-md-5">
                            <div class="filter__sort">
                                <span><?php _e('Sort By', 'ogani'); ?></span>
                                <select>
                                    <option value="0"><?php _e('Default', 'ogani'); ?></option>
                                    <option value="date"><?php _e('Date', 'ogani'); ?></option>
                                    <option value="title"><?php _e('Name', 'ogani'); ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4">
                            <div class="filter__found">
                                <h6><span><?php echo $wp_query->found_posts; ?></span> <?php _e('Services found', 'ogani'); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <div class="col-lg-4 col-md-6 col-sm-6">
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
                                        <?php if (get_the_excerpt()) : ?>
                                            <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else : ?>
                        <div class="col-12">
                            <p><?php _e('No services found.', 'ogani'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <div class="product__pagination">
                    <?php
                    echo paginate_links(array(
                        'prev_text' => '<i class="fa fa-long-arrow-left"></i>',
                        'next_text' => '<i class="fa fa-long-arrow-right"></i>',
                        'type' => 'list',
                    ));
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Service Section End -->

<?php get_footer(); ?>