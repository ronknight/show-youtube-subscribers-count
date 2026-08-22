<?php
/**
 * Front-end assets.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register YouTube's platform.js.
 *
 * Registered rather than enqueued, so the request to Google is only made on
 * pages that actually render a subscribe button. ytsub_render_button()
 * enqueues it. See "External services" in readme.txt.
 */
function ytsub_register_scripts() {
    wp_register_script(
        'ytsub-youtube-platform',
        'https://apis.google.com/js/platform.js',
        array(),
        null, // Google versions the URL itself; a ?ver= query would be ignored.
        true
    );
}
add_action( 'wp_enqueue_scripts', 'ytsub_register_scripts' );
