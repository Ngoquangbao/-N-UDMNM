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
                    <h2>Category: <?php single_cat_title(); ?></h2>
                    <div class="breadcrumb__option">
                        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                        <span>Category: <?php single_cat_title(); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Section End -->

<!-- Category Section Begin -->
<section class="blog spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-5">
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
                                $current_class = (is_category($category->term_id)) ? 'current-cat' : '';
                                echo '<li class="' . $current_class . '"><a href="' . get_category_link($category->term_id) . '">' . $category->name . ' (' . $category->count . ')</a></li>';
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
            <div class="col-lg-8 col-md-7">
                <div class="row">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="blog__item">
                            <div class="blog__item__pic">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="<?php echo OGANI_THEME_URI; ?>/assets/img/blog/blog-1.jpg" alt="">
                                <?php endif; ?>
                            </div>
                            <div class="blog__item__text">
                                <ul>
                                    <li><i class="fa fa-calendar-o"></i> <?php echo get_the_date('M d, Y'); ?></li>
                                    <li><i class="fa fa-comment-o"></i> <?php comments_number('0', '1', '%'); ?></li>
                                </ul>
                                <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                <a href="<?php the_permalink(); ?>" class="blog__btn">READ MORE <span class="arrow_right"></span></a>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <div class="col-lg-12">
                        <div class="product__pagination blog__pagination">
                            <?php
                            echo paginate_links(array(
                                'prev_text' => '<i class="fa fa-long-arrow-left"></i>',
                                'next_text' => '<i class="fa fa-long-arrow-right"></i>',
                            ));
                            ?>
                        </div>
                    </div>
                    <?php else : ?>
                    <div class="col-lg-12">
                        <p>No posts found in this category.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Category Section End -->

<?php get_footer(); ?>
