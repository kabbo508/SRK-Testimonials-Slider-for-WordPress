<?php

if ( ! defined('ABSPATH') ) exit;

final class SRK_Testimonials_Slider {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('init', [__CLASS__, 'register_cpt']);
        add_action('wp_enqueue_scripts', [$this, 'register_assets']);
        add_shortcode('srk_testimonials_layout', [$this, 'shortcode']);
    }

    public static function register_cpt() {
        $labels = [
            'name'               => __('Testimonials', 'srk'),
            'singular_name'      => __('Testimonial', 'srk'),
            'add_new'            => __('Add New', 'srk'),
            'add_new_item'       => __('Add New Testimonial', 'srk'),
            'edit_item'          => __('Edit Testimonial', 'srk'),
            'new_item'           => __('New Testimonial', 'srk'),
            'view_item'          => __('View Testimonial', 'srk'),
            'search_items'       => __('Search Testimonials', 'srk'),
            'not_found'          => __('No testimonials found', 'srk'),
            'not_found_in_trash' => __('No testimonials found in Trash', 'srk'),
            'menu_name'          => __('Testimonials', 'srk'),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-format-quote',
            'supports'           => ['title', 'editor', 'excerpt', 'thumbnail'],
            'has_archive'        => false,
            'rewrite'            => ['slug' => 'testimonials'],
        ];

        register_post_type('srk_testimonial', $args);

        // Custom field meta for date
        register_post_meta('srk_testimonial', 'srk_date', [
            'type'              => 'string',
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback'     => function() { return current_user_can('edit_posts'); },
        ]);
    }

    public function register_assets() {
        wp_register_style(
            'srk-tst-slider',
            SRK_TST_SLIDER_URL . 'assets/css/srk-testimonials-slider.css',
            [],
            SRK_TST_SLIDER_VER
        );

        wp_register_script(
            'srk-tst-slider',
            SRK_TST_SLIDER_URL . 'assets/js/srk-testimonials-slider.js',
            [],
            SRK_TST_SLIDER_VER,
            true
        );
    }

    private function enqueue_assets() {
        wp_enqueue_style('srk-tst-slider');
        wp_enqueue_script('srk-tst-slider');
    }

    public function shortcode( $atts ) {
        $atts = shortcode_atts([
            'count' => 6,
            // Animation + autoplay options
            // autoplay: 1|0
            // interval: milliseconds between slides
            // speed: fade speed in milliseconds
            // pause_on_hover: 1|0
            'autoplay' => 0,
            'interval' => 5000,
            'speed' => 600,
            'pause_on_hover' => 1,
        ], $atts, 'srk_testimonials_layout');

        $q = new WP_Query([
            'post_type'      => 'srk_testimonial',
            'posts_per_page' => absint($atts['count']),
            'post_status'    => 'publish',
        ]);

        if ( ! $q->have_posts() ) {
            return '';
        }

        $this->enqueue_assets();

        $autoplay = ! empty($atts['autoplay']) ? 1 : 0;
        $interval = max( 1000, absint($atts['interval']) );
        $speed    = max( 150, absint($atts['speed']) );
        $pause_on_hover = ! empty($atts['pause_on_hover']) ? 1 : 0;

        ob_start();
        $uid = 'srk-tst-' . wp_generate_uuid4();
        ?>
        <div class="srk-tst-wrap" id="<?php echo esc_attr($uid); ?>" data-srk-tst
             data-autoplay="<?php echo esc_attr($autoplay); ?>"
             data-interval="<?php echo esc_attr($interval); ?>"
             data-speed="<?php echo esc_attr($speed); ?>"
             data-pause-on-hover="<?php echo esc_attr($pause_on_hover); ?>"
             style="--srk-tst-speed: <?php echo esc_attr($speed); ?>ms;">
            <div class="srk-tst-track">
                <?php
                $i = 0;
                while ( $q->have_posts() ) : $q->the_post();
                    $i++;
                    $date  = get_post_meta(get_the_ID(), 'srk_date', true);
                    $title = get_the_title();
                    $quote = get_the_excerpt();
                    if ( ! $quote ) {
                        $quote = wp_strip_all_tags( get_the_content() );
                    }
                    $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
                    ?>
                    <article class="srk-tst-slide" data-srk-slide="<?php echo esc_attr($i); ?>">
                        <div class="srk-tst-left">
                            <?php if ( $img ) : ?>
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($title); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="srk-tst-right">
                            <?php if ( $date ) : ?>
                                <div class="srk-tst-date"><?php echo esc_html($date); ?></div>
                            <?php endif; ?>

                            <div class="srk-tst-quote"><?php echo wp_kses_post( wpautop($quote) ); ?></div>

                            <?php if ( $title ) : ?>
                                <div class="srk-tst-name"><?php echo esc_html($title); ?></div>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

            <div class="srk-tst-nav">
                <button type="button" class="srk-tst-prev" aria-label="<?php echo esc_attr__('Previous', 'srk'); ?>">&#8592;</button>
                <div class="srk-tst-count"><span class="srk-tst-cur">01</span> / <span class="srk-tst-total">01</span></div>
                <button type="button" class="srk-tst-next" aria-label="<?php echo esc_attr__('Next', 'srk'); ?>">&#8594;</button>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
