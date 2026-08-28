<?php
/**
 * The "YouTube Subscribe" block.
 *
 * The modern replacement for the widget: it works in post content, in the
 * Site Editor, and inside a Row next to core's Social Icons, none of which
 * widget areas can do on a block theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the editor script and the block itself.
 *
 * Bails quietly on WordPress versions without block support, so the widget
 * and shortcode keep working there.
 */
function ytsub_register_block() {
    // Defensive: the plugin requires WP 6.3 for the block's apiVersion 3,
    // well past the 5.5 that added block.json registration, but a site forced
    // onto something older should degrade to the shortcode and widget rather
    // than fatal.
    if ( ! function_exists( 'register_block_type_from_metadata' ) ) {
        return;
    }

    $block_dir = plugin_dir_path( YTSUB_PLUGIN_FILE ) . 'blocks/subscribe-button';

    if ( ! file_exists( $block_dir . '/block.json' ) ) {
        return;
    }

    wp_register_script(
        'ytsub-block-editor',
        plugins_url( 'blocks/subscribe-button/editor.js', YTSUB_PLUGIN_FILE ),
        array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
        YTSUB_VERSION,
        true
    );

    // The canvas draws the same stand-in button as the settings screen, so
    // the editor style is the preview stylesheet plus a few editor-only rules.
    wp_register_style(
        'ytsub-block-editor',
        plugins_url( 'assets/editor.css', YTSUB_PLUGIN_FILE ),
        array( 'ytsub-preview' ),
        YTSUB_VERSION
    );

    $settings = ytsub_get_settings();

    // Lets the editor placeholder show what an empty field falls back to.
    wp_localize_script(
        'ytsub-block-editor',
        'ytsubBlockDefaults',
        array(
            'channel'     => $settings['channel'],
            'layout'      => $settings['layout'],
            'theme'       => $settings['theme'],
            'count'       => $settings['count'],
            'settingsUrl' => admin_url( 'options-general.php?page=ytsub-settings' ),
        )
    );

    if ( function_exists( 'wp_set_script_translations' ) ) {
        wp_set_script_translations( 'ytsub-block-editor', 'show-youtube-subscribers-count' );
    }

    register_block_type_from_metadata(
        $block_dir,
        array(
            'render_callback' => 'ytsub_block_render',
        )
    );
}
add_action( 'init', 'ytsub_register_block' );

/**
 * Render the block on the front end.
 *
 * An attribute left empty means "inherit the site setting", which is why
 * these are checked with empty() rather than isset(). The literal string
 * "default" is a real YouTube option and must not be treated as unset.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function ytsub_block_render( $attributes ) {
    if ( ! is_array( $attributes ) ) {
        $attributes = array();
    }

    $settings = ytsub_get_settings();

    $button = ytsub_render_button(
        array(
            'channel' => ! empty( $attributes['channel'] ) ? $attributes['channel'] : $settings['channel'],
            'layout'  => ! empty( $attributes['layout'] ) ? $attributes['layout'] : $settings['layout'],
            'theme'   => ! empty( $attributes['theme'] ) ? $attributes['theme'] : $settings['theme'],
            'count'   => ! empty( $attributes['count'] ) ? $attributes['count'] : $settings['count'],
        )
    );

    if ( '' === $button ) {
        return '';
    }

    if ( ! function_exists( 'get_block_wrapper_attributes' ) ) {
        return $button;
    }

    // Markup is built and escaped in ytsub_render_button().
    return sprintf(
        '<div %1$s>%2$s</div>',
        get_block_wrapper_attributes(),
        $button
    );
}
