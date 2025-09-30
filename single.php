<?php get_header(); ?>

<!-- Hero Section Begin -->
<section class="hero hero-normal">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="hero__categories">
                    <div class="hero__categories__all">
                        <i class="fa fa-bars"></i>
                        <span>All departments</span>
                    </div>
                    <ul>
                        <li><a href="#">Fresh Meat</a></li>
                        <li><a href="#">Vegetables</a></li>
                        <li><a href="#">Fruit & Nut Gifts</a></li>
                        <li><a href="#">Fresh Berries</a></li>
                        <li><a href="#">Ocean Foods</a></li>
                        <li><a href="#">Butter & Eggs</a></li>
                        <li><a href="#">Fastfood</a></li>
                        <li><a href="#">Fresh Onion</a></li>
                        <li><a href="#">Papayaya & Crisps</a></li>
                        <li><a href="#">Oatmeal</a></li>
                        <li><a href="#">Fresh Bananas</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="hero__search">
                    <div class="hero__search__form">
                        <form action="<?php echo esc_url(home_url('/')); ?>">
                            <div class="hero__search__categories">
                                All Categories
                                <span class="arrow_carrot-down"></span>
                            </div>
                            <input type="text" placeholder="What do yo u need?">
                            <button type="submit" class="site-btn">SEARCH</button>
                        </form>
                    </div>
                    <div class="hero__search__phone">
                        <div class="hero__search__phone__icon">
                            <i class="fa fa-phone"></i>
                        </div>
                        <div class="hero__search__phone__text">
                            <h5>+65 11.188.888</h5>
                            <span>support 24/7 time</span>
                        </div>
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
                    <h2>Blog</h2>
                    <div class="breadcrumb__option">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>">Blog</a>
                        <span><?php the_title(); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Blog Details Section Begin -->
<section class="blog-details spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-5 order-md-1 order-1">
                <div class="blog__sidebar">
                    <div class="blog__sidebar__search">
                        <form action="<?php echo esc_url(home_url('/')); ?>">
                            <input type="text" name="s" placeholder="Search..." value="<?php echo get_search_query(); ?>">
                            <button type="submit"><span class="icon_search"></span></button>
                        </form>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Categories</h4>
                        <ul>
                            <?php
                            $categories = get_categories();
                            foreach ($categories as $category) {
                                echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name . ' (' . $category->count . ')</a></li>';
                            }
                            ?>
                        </ul>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Recent News</h4>
                        <div class="blog__sidebar__recent">
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 3,
                                'post_status' => 'publish'
                            ));
                            foreach ($recent_posts as $post) {
                                echo '<a href="' . get_permalink($post['ID']) . '" class="blog__sidebar__recent__item">';
                                echo '<div class="blog__sidebar__recent__item__pic">';
                                if (has_post_thumbnail($post['ID'])) {
                                    echo get_the_post_thumbnail($post['ID'], 'thumbnail');
                                } else {
                                    echo '<img src="' . OGANI_THEME_URI . '/assets/img/blog/sidebar/sr-1.jpg" alt="">';
                                }
                                echo '</div>';
                                echo '<div class="blog__sidebar__recent__item__text">';
                                echo '<h6>' . $post['post_title'] . '</h6>';
                                echo '<span>' . get_the_date('M d, Y', $post['ID']) . '</span>';
                                echo '</div>';
                                echo '</a>';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="blog__sidebar__item">
                        <h4>Search By</h4>
                        <div class="blog__sidebar__item__tags">
                            <?php
                            $tags = get_tags();
                            foreach ($tags as $tag) {
                                echo '<a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-7 order-md-1 order-2">
                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="blog__details__text">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
                    <?php endif; ?>
                    <div class="blog__details__title">
                        <h4><?php the_title(); ?></h4>
                        <ul>
                            <li>by <span><?php the_author(); ?></span></li>
                            <li><?php echo get_the_date('M d, Y'); ?></li>
                            <li><?php comments_number('0 Comment', '1 Comment', '% Comments'); ?></li>
                        </ul>
                    </div>
                    <?php the_content(); ?>
                </div>
                <div class="blog__details__content">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="blog__details__author">
                                <div class="blog__details__author__pic">
                                    <?php echo get_avatar(get_the_author_meta('ID'), 50); ?>
                                </div>
                                <div class="blog__details__author__text">
                                    <h6><?php the_author(); ?></h6>
                                    <span>Author</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="blog__details__widget">
                                <h6>Categories:</h6>
                                <ul>
                                    <?php
                                    $categories = get_the_category();
                                    foreach ($categories as $category) {
                                        echo '<li><a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a></li>';
                                    }
                                    ?>
                                </ul>
                                <h6>Tags:</h6>
                                <ul>
                                    <?php
                                    $tags = get_the_tags();
                                    if ($tags) {
                                        foreach ($tags as $tag) {
                                            echo '<li><a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a></li>';
                                        }
                                    }
                                    ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="blog__details__btns">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <?php
                            $prev_post = get_previous_post();
                            if ($prev_post) :
                            ?>
                            <a href="<?php echo get_permalink($prev_post->ID); ?>" class="blog__details__btns__item">
                                <p><span class="arrow_left"></span> Previous Post</p>
                                <h5><?php echo $prev_post->post_title; ?></h5>
                            </a>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <?php
                            $next_post = get_next_post();
                            if ($next_post) :
                            ?>
                            <a href="<?php echo get_permalink($next_post->ID); ?>" class="blog__details__btns__item blog__details__btns__item--next">
                                <p>Next Post <span class="arrow_right"></span></p>
                                <h5><?php echo $next_post->post_title; ?></h5>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
                if (comments_open() || get_comments_number()) {
                    comments_template();
                }
                ?>
                <?php endwhile; endif; ?>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Section End -->

<?php get_footer(); ?>