<?php
/**
 * Static preview of the subscribe button.
 *
 * YouTube's platform.js only renders the real button on the front end, so the
 * settings screen and the block editor draw this stand-in instead. It follows
 * the same layout/theme/count options, so what an admin sees while choosing
 * options matches what visitors get.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register the preview stylesheet.
 *
 * Shared by the settings screen and the block editor, which is why it is a
 * handle of its own rather than part of either one's assets.
 */
function ytsub_register_preview_style() {
    wp_register_style(
        'ytsub-preview',
        plugins_url( 'assets/preview.css', YTSUB_PLUGIN_FILE ),
        array(),
        YTSUB_VERSION
    );
}
add_action( 'init', 'ytsub_register_preview_style' );

/**
 * Class names describing one set of display options.
 *
 * Kept in one place because the block editor mirrors these same modifiers in
 * JavaScript.
 *
 * @param array $args Display options.
 * @return string
 */
function ytsub_preview_classes( $args ) {
    $args = ytsub_sanitize_settings( $args );

    $classes = array( 'ytsub-preview' );

    if ( 'full' === $args['layout'] ) {
        $classes[] = 'is-full';
    }

    if ( 'dark' === $args['theme'] ) {
        $classes[] = 'is-dark';
    }

    if ( 'hidden' === $args['count'] ) {
        $classes[] = 'is-count-hidden';
    }

    return implode( ' ', $classes );
}

/**
 * The stand-in button markup.
 *
 * @param array $args Display options.
 * @return string
 */
function ytsub_preview_markup( $args ) {
    $args  = ytsub_sanitize_settings( $args );
    $label = ( 'full' === $args['layout'] )
        ? __( 'YouTube', 'show-youtube-subscribers-count' )
        : __( 'Subscribe', 'show-youtube-subscribers-count' );

    ob_start();
    ?>
    <span class="<?php echo esc_attr( ytsub_preview_classes( $args ) ); ?>" aria-hidden="true">
        <span class="ytsub-preview__avatar"></span>
        <span class="ytsub-preview__button">
            <span class="ytsub-preview__glyph"></span>
            <span class="ytsub-preview__label"><?php echo esc_html( $label ); ?></span>
        </span>
        <span class="ytsub-preview__count">1.2K</span>
    </span>
    <?php
    return trim( ob_get_clean() );
}
