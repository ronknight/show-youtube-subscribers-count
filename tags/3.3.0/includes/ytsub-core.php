<?php
/**
 * Shared configuration helpers and button markup.
 *
 * Used by the settings page, the shortcode and the widget so all three
 * agree on what a valid option value looks like.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Option name holding the site-wide defaults.
 */
if ( ! defined( 'YTSUB_OPTION' ) ) {
    define( 'YTSUB_OPTION', 'ytsub_settings' );
}

/**
 * Values each display option accepts.
 *
 * @return array
 */
function ytsub_allowed_values() {
    return array(
        'layout' => array( 'default', 'full' ),
        'theme'  => array( 'default', 'dark' ),
        'count'  => array( 'default', 'hidden' ),
    );
}

/**
 * Human readable labels for the select fields.
 *
 * @return array
 */
function ytsub_option_labels() {
    return array(
        'layout' => array(
            'default' => __( 'Default', 'show-youtube-subscribers-count' ),
            'full'    => __( 'Full', 'show-youtube-subscribers-count' ),
        ),
        'theme'  => array(
            'default' => __( 'Default', 'show-youtube-subscribers-count' ),
            'dark'    => __( 'Dark', 'show-youtube-subscribers-count' ),
        ),
        'count'  => array(
            'default' => __( 'Show subscriber count', 'show-youtube-subscribers-count' ),
            'hidden'  => __( 'Hide subscriber count', 'show-youtube-subscribers-count' ),
        ),
    );
}

/**
 * Fallback values used before anything is saved.
 *
 * @return array
 */
function ytsub_default_settings() {
    return array(
        'channel' => '',
        'layout'  => 'default',
        'theme'   => 'default',
        'count'   => 'default',
    );
}

/**
 * Site-wide settings, with defaults filled in.
 *
 * @return array
 */
function ytsub_get_settings() {
    $stored = get_option( YTSUB_OPTION, array() );

    if ( ! is_array( $stored ) ) {
        $stored = array();
    }

    return wp_parse_args( $stored, ytsub_default_settings() );
}

/**
 * A channel ID is alphanumeric plus dash and underscore.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function ytsub_sanitize_channel( $value ) {
    if ( ! is_string( $value ) ) {
        return '';
    }

    return substr( preg_replace( '/[^A-Za-z0-9_-]/', '', $value ), 0, 64 );
}

/**
 * Constrain a select value to its allow list.
 *
 * @param mixed  $value Raw value.
 * @param string $key   One of layout, theme or count.
 * @return string
 */
function ytsub_sanitize_choice( $value, $key ) {
    $allowed  = ytsub_allowed_values();
    $defaults = ytsub_default_settings();

    if ( ! isset( $allowed[ $key ] ) ) {
        return '';
    }

    if ( is_string( $value ) && in_array( $value, $allowed[ $key ], true ) ) {
        return $value;
    }

    return $defaults[ $key ];
}

/**
 * Sanitize a full set of options. Also the register_setting() callback.
 *
 * @param mixed $input Raw values.
 * @return array
 */
function ytsub_sanitize_settings( $input ) {
    if ( ! is_array( $input ) ) {
        $input = array();
    }

    return array(
        'channel' => ytsub_sanitize_channel( isset( $input['channel'] ) ? $input['channel'] : '' ),
        'layout'  => ytsub_sanitize_choice( isset( $input['layout'] ) ? $input['layout'] : '', 'layout' ),
        'theme'   => ytsub_sanitize_choice( isset( $input['theme'] ) ? $input['theme'] : '', 'theme' ),
        'count'   => ytsub_sanitize_choice( isset( $input['count'] ) ? $input['count'] : '', 'count' ),
    );
}

/**
 * Build the subscribe button markup.
 *
 * Returns escaped, ready to echo HTML, or an empty string when no channel
 * is configured so we never emit a button that can only fail.
 *
 * Enqueues YouTube's platform.js, which is what turns the markup below into
 * the rendered button. Doing it here rather than on every page load keeps the
 * request to Google off pages that show no button. platform.js is a footer
 * script, so enqueuing it this late still works.
 *
 * @param array $args Display options.
 * @return string
 */
function ytsub_render_button( $args ) {
    $args = ytsub_sanitize_settings( $args );

    if ( '' === $args['channel'] ) {
        return '';
    }

    wp_enqueue_script( 'ytsub-youtube-platform' );

    return sprintf(
        '<div class="g-ytsubscribe" data-channelid="%1$s" data-layout="%2$s" data-theme="%3$s" data-count="%4$s"></div>',
        esc_attr( $args['channel'] ),
        esc_attr( $args['layout'] ),
        esc_attr( $args['theme'] ),
        esc_attr( $args['count'] )
    );
}
