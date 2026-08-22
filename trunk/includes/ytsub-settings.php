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
    add_options_page(
        __( 'YT Sub Counter', 'show-youtube-subscribers-count' ),
        __( 'YT Sub Counter', 'show-youtube-subscribers-count' ),
        'manage_options',
        'ytsub-settings',
        'ytsub_render_settings_page'
    );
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

    $select_fields = array(
        'layout' => __( 'Layout', 'show-youtube-subscribers-count' ),
        'theme'  => __( 'Theme', 'show-youtube-subscribers-count' ),
        'count'  => __( 'Subscriber count', 'show-youtube-subscribers-count' ),
    );
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

        <form action="options.php" method="post">
            <?php settings_fields( 'ytsub_settings_group' ); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">
                        <label for="ytsub_channel">
                            <?php esc_html_e( 'Channel ID', 'show-youtube-subscribers-count' ); ?>
                        </label>
                    </th>
                    <td>
                        <input
                            type="text"
                            class="regular-text"
                            id="ytsub_channel"
                            name="<?php echo esc_attr( YTSUB_OPTION ); ?>[channel]"
                            value="<?php echo esc_attr( $settings['channel'] ); ?>">
                        <p class="description">
                            <?php
                            printf(
                                /* translators: %s: link to the YouTube advanced account settings. */
                                esc_html__( 'Your channel ID, not a handle or custom URL. You can find it under %s.', 'show-youtube-subscribers-count' ),
                                '<a href="https://www.youtube.com/account_advanced" target="_blank" rel="noopener noreferrer">' . esc_html__( 'YouTube advanced settings', 'show-youtube-subscribers-count' ) . '</a>'
                            );
                            ?>
                        </p>
                    </td>
                </tr>

                <?php foreach ( $select_fields as $key => $label ) : ?>
                    <tr>
                        <th scope="row">
                            <label for="ytsub_<?php echo esc_attr( $key ); ?>">
                                <?php echo esc_html( $label ); ?>
                            </label>
                        </th>
                        <td>
                            <select
                                id="ytsub_<?php echo esc_attr( $key ); ?>"
                                name="<?php echo esc_attr( YTSUB_OPTION ); ?>[<?php echo esc_attr( $key ); ?>]">
                                <?php foreach ( $labels[ $key ] as $value => $option_label ) : ?>
                                    <option
                                        value="<?php echo esc_attr( $value ); ?>"
                                        <?php selected( $settings[ $key ], $value ); ?>>
                                        <?php echo esc_html( $option_label ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <?php submit_button(); ?>
        </form>

        <h2><?php esc_html_e( 'Displaying the button', 'show-youtube-subscribers-count' ); ?></h2>
        <p>
            <?php esc_html_e( 'In the editor, add the "YouTube Subscribe" block wherever you want the button. Search for it by name, or find it under the Widgets category in the block inserter.', 'show-youtube-subscribers-count' ); ?>
        </p>
        <p>
            <?php esc_html_e( 'The block works in posts and pages, and in the Site Editor, so you can place it in a header, footer or sidebar template. To show it alongside your other social links, put it in a Row block next to the Social Icons block.', 'show-youtube-subscribers-count' ); ?>
        </p>
        <p>
            <?php esc_html_e( 'Every option on the block is set to "Use site default" to begin with, which means the settings above. Change any of them on an individual block to override them just there.', 'show-youtube-subscribers-count' ); ?>
        </p>

        <h3><?php esc_html_e( 'Shortcode', 'show-youtube-subscribers-count' ); ?></h3>
        <p>
            <?php esc_html_e( 'Anywhere blocks are not available, such as in a theme template or a text field, use the shortcode:', 'show-youtube-subscribers-count' ); ?>
            <code>[ytsub]</code>
        </p>
        <p>
            <?php esc_html_e( 'It uses the settings above, and takes the same overrides:', 'show-youtube-subscribers-count' ); ?>
            <code>[ytsub channel="UCxxxxxxxxxxxxxxxxxxxxxx" theme="dark" count="hidden"]</code>
        </p>

        <h3><?php esc_html_e( 'Widget', 'show-youtube-subscribers-count' ); ?></h3>
        <p>
            <?php esc_html_e( 'The "Youtube Subscribers" widget still works, and existing ones keep running untouched. It is kept only for older themes: block themes have no widget areas, so use the block there instead.', 'show-youtube-subscribers-count' ); ?>
        </p>
    </div>
    <?php
}
