<?php
/**
 * [ytsub] shortcode.
 *
 * Works in any theme, including block themes that have no widget areas.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Render the subscribe button.
 *
 * Attributes fall back to the site-wide settings when omitted.
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function ytsub_shortcode( $atts ) {
    $settings = ytsub_get_settings();

    $atts = shortcode_atts(
        array(
            'channel' => $settings['channel'],
            'layout'  => $settings['layout'],
            'theme'   => $settings['theme'],
            'count'   => $settings['count'],
        ),
        $atts,
        'ytsub'
    );

    // ytsub_render_button() sanitizes and escapes everything it is given.
    return ytsub_render_button( $atts );
}
add_shortcode( 'ytsub', 'ytsub_shortcode' );
