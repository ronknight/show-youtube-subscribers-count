<?php
/**
 * Settings screen under the WordPress Settings menu.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add the options page.
 */
function ytsub_add_settings_page() {
    $hook = add_options_page(
        __( 'YT Sub Counter', 'show-youtube-subscribers-count' ),
        __( 'YT Sub Counter', 'show-youtube-subscribers-count' ),
        'manage_options',
        'ytsub-settings',
        'ytsub_render_settings_page'
    );

    if ( $hook ) {
        add_action( 'load-' . $hook, 'ytsub_settings_help_tab' );
    }
}
add_action( 'admin_menu', 'ytsub_add_settings_page' );

/**
 * Register the option with its sanitize callback.
 */
function ytsub_register_settings() {
    register_setting(
        'ytsub_settings_group',
        YTSUB_OPTION,
        array(
            'type'              => 'array',
            'sanitize_callback' => 'ytsub_sanitize_settings',
            'default'           => ytsub_default_settings(),
        )
    );
}
add_action( 'admin_init', 'ytsub_register_settings' );

/**
 * Styles and scripts for the settings screen only.
 *
 * @param string $hook Current admin page.
 */
function ytsub_settings_assets( $hook ) {
    if ( 'settings_page_ytsub-settings' !== $hook ) {
        return;
    }

    wp_enqueue_style( 'ytsub-preview' );

    wp_enqueue_style(
        'ytsub-admin',
        plugins_url( 'assets/admin.css', YTSUB_PLUGIN_FILE ),
        array( 'ytsub-preview' ),
        YTSUB_VERSION
    );

    wp_enqueue_script(
        'ytsub-admin',
        plugins_url( 'assets/admin.js', YTSUB_PLUGIN_FILE ),
        array(),
        YTSUB_VERSION,
        true
    );

    wp_localize_script(
        'ytsub-admin',
        'ytsubAdmin',
        array(
            'subscribe' => __( 'Subscribe', 'show-youtube-subscribers-count' ),
            'full'      => __( 'YouTube', 'show-youtube-subscribers-count' ),
            'copied'    => __( 'Copied to clipboard.', 'show-youtube-subscribers-count' ),
        )
    );
}
add_action( 'admin_enqueue_scripts', 'ytsub_settings_assets' );

/**
 * Contextual help, where WordPress users expect to find it.
 */
function ytsub_settings_help_tab() {
    $screen = get_current_screen();

    if ( ! $screen ) {
        return;
    }

    $screen->add_help_tab(
        array(
            'id'      => 'ytsub-help-channel',
            'title'   => __( 'Channel ID', 'show-youtube-subscribers-count' ),
            'content' => '<p>' . esc_html__( 'A channel ID starts with "UC" and is 24 characters long. It is not your @handle or your custom URL, and the button will not render without it. You can copy yours from YouTube under Settings > Advanced settings.', 'show-youtube-subscribers-count' ) . '</p>',
        )
    );

    $screen->add_help_tab(
        array(
            'id'      => 'ytsub-help-placing',
            'title'   => __( 'Placing the button', 'show-youtube-subscribers-count' ),
            'content' => '<p>' . esc_html__( 'Add the "YouTube Subscribe" block in the editor, or the [ytsub] shortcode where blocks are not available. Both use the settings on this screen unless you override them.', 'show-youtube-subscribers-count' ) . '</p>',
        )
    );

    $screen->set_help_sidebar(
        '<p><strong>' . esc_html__( 'More information', 'show-youtube-subscribers-count' ) . '</strong></p>' .
        '<p><a href="https://developers.google.com/youtube/youtube_subscribe_button" target="_blank" rel="noopener noreferrer">' . esc_html__( 'YouTube subscribe button docs', 'show-youtube-subscribers-count' ) . '</a></p>'
    );
}

/**
 * Link straight to the settings from the plugins list.
 *
 * @param array $links Existing action links.
 * @return array
 */
function ytsub_plugin_action_links( $links ) {
    $settings_link = sprintf(
        '<a href="%1$s">%2$s</a>',
        esc_url( admin_url( 'options-general.php?page=ytsub-settings' ) ),
        esc_html__( 'Settings', 'show-youtube-subscribers-count' )
    );

    array_unshift( $links, $settings_link );

    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( YTSUB_PLUGIN_FILE ), 'ytsub_plugin_action_links' );

/**
 * Render the settings form.
 */
function ytsub_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $settings = ytsub_get_settings();
    $labels   = ytsub_option_labels();
    $option   = esc_attr( YTSUB_OPTION );

    $select_fields = array(
        'layout' => array(
            'label' => __( 'Layout', 'show-youtube-subscribers-count' ),
            'help'  => __( 'Full adds your channel avatar.', 'show-youtube-subscribers-count' ),
        ),
        'theme'  => array(
            'label' => __( 'Theme', 'show-youtube-subscribers-count' ),
            'help'  => __( 'Dark suits dark backgrounds.', 'show-youtube-subscribers-count' ),
        ),
        'count'  => array(
            'label' => __( 'Subscriber count', 'show-youtube-subscribers-count' ),
            'help'  => __( 'The count comes from YouTube.', 'show-youtube-subscribers-count' ),
        ),
    );
    ?>
    <div class="wrap ytsub-settings">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

        <?php if ( '' === $settings['channel'] ) : ?>
            <div class="notice notice-warning inline">
                <p>
                    <?php esc_html_e( 'No channel ID yet, so nothing is displayed on your site. Add one below to switch the button on.', 'show-youtube-subscribers-count' ); ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="ytsub-columns">
            <div class="ytsub-main">
                <form action="options.php" method="post">
                    <?php settings_fields( 'ytsub_settings_group' ); ?>

                    <div class="ytsub-card">
                        <h2 class="ytsub-card__title"><?php esc_html_e( 'Your channel', 'show-youtube-subscribers-count' ); ?></h2>
                        <p class="ytsub-card__intro">
                            <?php esc_html_e( 'The channel visitors subscribe to. Everything else on this screen is optional.', 'show-youtube-subscribers-count' ); ?>
                        </p>

                        <div class="ytsub-field">
                            <label for="ytsub_channel">
                                <?php esc_html_e( 'Channel ID', 'show-youtube-subscribers-count' ); ?>
                            </label>
                            <input
                                type="text"
                                class="regular-text code"
                                id="ytsub_channel"
                                name="<?php echo $option; ?>[channel]"
                                value="<?php echo esc_attr( $settings['channel'] ); ?>"
                                placeholder="UCxxxxxxxxxxxxxxxxxxxxxx"
                                spellcheck="false"
                                autocomplete="off">
                            <p class="description">
                                <?php
                                printf(
                                    /* translators: %s: link to the YouTube advanced account settings. */
                                    esc_html__( 'Starts with "UC". Not your @handle or custom URL — copy it from %s.', 'show-youtube-subscribers-count' ),
                                    '<a href="https://www.youtube.com/account_advanced" target="_blank" rel="noopener noreferrer">' . esc_html__( 'YouTube advanced settings', 'show-youtube-subscribers-count' ) . '</a>'
                                );
                                ?>
                            </p>
                        </div>
                    </div>

                    <div class="ytsub-card">
                        <h2 class="ytsub-card__title"><?php esc_html_e( 'Appearance', 'show-youtube-subscribers-count' ); ?></h2>
                        <p class="ytsub-card__intro">
                            <?php esc_html_e( 'Defaults for every button on the site. Any block or shortcode can override them.', 'show-youtube-subscribers-count' ); ?>
                        </p>

                        <div class="ytsub-options">
                            <?php foreach ( $select_fields as $key => $field ) : ?>
                                <div class="ytsub-field">
                                    <label for="ytsub_<?php echo esc_attr( $key ); ?>">
                                        <?php echo esc_html( $field['label'] ); ?>
                                    </label>
                                    <select
                                        id="ytsub_<?php echo esc_attr( $key ); ?>"
                                        data-ytsub-option="<?php echo esc_attr( $key ); ?>"
                                        name="<?php echo $option; ?>[<?php echo esc_attr( $key ); ?>]">
                                        <?php foreach ( $labels[ $key ] as $value => $option_label ) : ?>
                                            <option
                                                value="<?php echo esc_attr( $value ); ?>"
                                                <?php selected( $settings[ $key ], $value ); ?>>
                                                <?php echo esc_html( $option_label ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <p class="description"><?php echo esc_html( $field['help'] ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="ytsub-stage">
                            <?php
                            // Built and escaped in ytsub_preview_markup().
                            echo ytsub_preview_markup( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            ?>
                        </div>
                        <p class="description">
                            <?php esc_html_e( 'A preview. The real button, with your live subscriber count, is drawn by YouTube on the front end.', 'show-youtube-subscribers-count' ); ?>
                        </p>
                    </div>

                    <p class="ytsub-submit"><?php submit_button( null, 'primary', 'submit', false ); ?></p>
                </form>
            </div>

            <div class="ytsub-side">
                <div class="ytsub-card">
                    <h2 class="ytsub-card__title"><?php esc_html_e( 'Add it with the block', 'show-youtube-subscribers-count' ); ?></h2>
                    <ol class="ytsub-steps">
                        <li><?php esc_html_e( 'Edit a post, page or template.', 'show-youtube-subscribers-count' ); ?></li>
                        <li><?php esc_html_e( 'Add the "YouTube Subscribe" block.', 'show-youtube-subscribers-count' ); ?></li>
                        <li><?php esc_html_e( 'Leave its options on "Use site default", or override them for that one block.', 'show-youtube-subscribers-count' ); ?></li>
                    </ol>
                    <p class="description">
                        <?php esc_html_e( 'The block works in the Site Editor too, so it can live in a header or footer, or in a Row next to the Social Icons block.', 'show-youtube-subscribers-count' ); ?>
                    </p>
                </div>

                <div class="ytsub-card">
                    <h2 class="ytsub-card__title"><?php esc_html_e( 'Or use the shortcode', 'show-youtube-subscribers-count' ); ?></h2>
                    <p class="ytsub-card__intro">
                        <?php esc_html_e( 'For theme templates and anywhere blocks are not available.', 'show-youtube-subscribers-count' ); ?>
                    </p>
                    <p class="ytsub-shortcode">
                        <label class="screen-reader-text" for="ytsub-shortcode-basic">
                            <?php esc_html_e( 'Shortcode', 'show-youtube-subscribers-count' ); ?>
                        </label>
                        <input type="text" id="ytsub-shortcode-basic" readonly value="[ytsub]">
                        <button type="button" class="button" data-ytsub-copy="ytsub-shortcode-basic">
                            <?php esc_html_e( 'Copy', 'show-youtube-subscribers-count' ); ?>
                        </button>
                    </p>
                    <p class="description" id="ytsub-copy-status" role="status" aria-live="polite"></p>
                    <p class="description">
                        <?php esc_html_e( 'Every setting can be overridden per shortcode:', 'show-youtube-subscribers-count' ); ?>
                        <code>[ytsub theme="dark" count="hidden"]</code>
                    </p>
                </div>

                <div class="ytsub-card">
                    <h2 class="ytsub-card__title"><?php esc_html_e( 'Using the widget?', 'show-youtube-subscribers-count' ); ?></h2>
                    <p>
                        <?php esc_html_e( 'The "Youtube Subscribers" widget still works and existing ones keep running. It is kept for older themes only — block themes have no widget areas, so use the block there.', 'show-youtube-subscribers-count' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php
}
