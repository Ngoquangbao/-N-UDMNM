<?php
/**
 * Elementor Projects Showcase Widget
 *
 * @package Ogani
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Ogani_Projects_Showcase_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ogani-projects-showcase';
    }

    public function get_title() {
        return __('Projects Showcase', 'ogani');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['ogani'];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __('Content', 'ogani'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => __('Section Title', 'ogani'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __('Our Projects', 'ogani'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Number of Projects', 'ogani'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 8,
            ]
        );

        $this->add_control(
            'columns',
            [
                'label' => __('Columns', 'ogani'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => [
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
            ]
        );

        $this->add_control(
            'show_filter',
            [
                'label' => __('Show Filter', 'ogani'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'style_section',
            [
                'label' => __('Style', 'ogani'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'ogani'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .section-title h2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'overlay_color',
            [
                'label' => __('Overlay Color', 'ogani'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .project__overlay' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $query = new WP_Query([
            'post_type' => 'project',
            'posts_per_page' => $settings['posts_per_page'],
            'post_status' => 'publish',
        ]);

        if ($query->have_posts()) : ?>
            <section class="ogani-projects-widget">
                <div class="container">
                    <?php if ($settings['title']) : ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section-title">
                                    <h2><?php echo esc_html($settings['title']); ?></h2>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($settings['show_filter'] === 'yes') : ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="featured__controls">
                                    <ul>
                                        <li class="active mixitup-control-active" data-filter="*"><?php _e('All', 'ogani'); ?></li>
                                        <?php
                                        $categories = get_terms([
                                            'taxonomy' => 'project_category',
                                            'hide_empty' => true,
                                        ]);
                                        foreach ($categories as $category) {
                                            echo '<li data-filter=".category-' . $category->slug . '">' . $category->name . '</li>';
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row featured__filter">
                        <?php 
                        $column_class = 'col-lg-' . (12 / $settings['columns']) . ' col-md-6 col-sm-12';
                        while ($query->have_posts()) : $query->the_post(); 
                            $categories = get_the_terms(get_the_ID(), 'project_category');
                            $category_classes = '';
                            if ($categories && !is_wp_error($categories)) {
                                foreach ($categories as $category) {
                                    $category_classes .= ' category-' . $category->slug;
                                }
                            }
                        ?>
                            <div class="<?php echo esc_attr($column_class); ?> mix<?php echo esc_attr($category_classes); ?>">
                                <div class="project__item">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="project__item__pic set-bg" data-setbg="<?php echo get_the_post_thumbnail_url(); ?>">
                                            <div class="project__overlay">
                                                <div class="project__content">
                                                    <h5><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h5>
                                                    <?php if ($categories && !is_wp_error($categories)) : ?>
                                                        <p><?php echo $categories[0]->name; ?></p>
                                                    <?php endif; ?>
                                                    <a href="<?php the_permalink(); ?>" class="project__link"><i class="fa fa-plus"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </section>
        <?php 
        wp_reset_postdata();
        endif;
    }

    protected function _content_template() {
        ?>
        <# if ( settings.title ) { #>
            <div class="section-title">
                <h2>{{{ settings.title }}}</h2>
            </div>
        <# } #>
        <div class="projects-placeholder">
            <p><?php _e('Projects will be displayed here', 'ogani'); ?></p>
        </div>
        <?php
    }
}