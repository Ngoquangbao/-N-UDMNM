<?php
/**
 * Elementor Services Grid Widget
 *
 * @package Ogani
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

class Ogani_Services_Grid_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ogani-services-grid';
    }

    public function get_title() {
        return __('Services Grid', 'ogani');
    }

    public function get_icon() {
        return 'eicon-grid';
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
                'default' => __('Our Services', 'ogani'),
            ]
        );

        $this->add_control(
            'posts_per_page',
            [
                'label' => __('Number of Services', 'ogani'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
            ]
        );

        $this->add_control(
            'columns',
            [
                'label' => __('Columns', 'ogani'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ],
            ]
        );

        $this->add_control(
            'show_excerpt',
            [
                'label' => __('Show Excerpt', 'ogani'),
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
            'service_bg_color',
            [
                'label' => __('Service Background', 'ogani'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .service__item' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $query = new WP_Query([
            'post_type' => 'service',
            'posts_per_page' => $settings['posts_per_page'],
            'post_status' => 'publish',
        ]);

        if ($query->have_posts()) : ?>
            <section class="ogani-services-widget">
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
                    <div class="row">
                        <?php 
                        $column_class = 'col-lg-' . (12 / $settings['columns']) . ' col-md-6 col-sm-12';
                        while ($query->have_posts()) : $query->the_post(); ?>
                            <div class="<?php echo esc_attr($column_class); ?>">
                                <div class="service__item">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="service__icon">
                                            <?php the_post_thumbnail('thumbnail'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <?php if ($settings['show_excerpt'] === 'yes' && get_the_excerpt()) : ?>
                                        <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                    <?php endif; ?>
                                    <a href="<?php the_permalink(); ?>" class="service__link"><?php _e('Learn More', 'ogani'); ?> <i class="fa fa-arrow-right"></i></a>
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
}