<?php
/**
 * Plugin Name: SRK Testimonials Slider
 * Plugin URI: https://sumonrahmankabbo.com/
 * Description: Adds a Testimonials custom post type and a premium-style shortcode slider layout (image left, floating quote panel) with counter, fade animation, and optional autoplay.
 * Version: 1.1.3
 * Author: Sumon Rahman Kabbo
 * Author URI: https://sumonrahmankabbo.com/
 * Text Domain: srk
 */

if ( ! defined('ABSPATH') ) exit;

define('SRK_TST_SLIDER_VER', '1.1.3');
define('SRK_TST_SLIDER_FILE', __FILE__);
define('SRK_TST_SLIDER_DIR', plugin_dir_path(__FILE__));
define('SRK_TST_SLIDER_URL', plugin_dir_url(__FILE__));

require_once SRK_TST_SLIDER_DIR . 'includes/class-srk-testimonials-slider.php';

add_action('plugins_loaded', function(){
    SRK_Testimonials_Slider::instance();
});

register_activation_hook(__FILE__, function(){
    // Ensure CPT exists before flushing.
    SRK_Testimonials_Slider::register_cpt();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function(){
    flush_rewrite_rules();
});
