<?php
/**
 * Adds YT_Sub widget.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class YT_Sub_Widget extends WP_Widget {

	/**
	 * Register widget with WordPress.
	 */
	public function __construct() {
		parent::__construct(
			'YT_Sub_Widget', // Base ID
			esc_html__( 'Youtube Subscribers', 'show-youtube-subscribers-count' ), // Name
			array( 'description' => esc_html__( 'Widget to display Youtube Subscriber Count', 'show-youtube-subscribers-count' ), ) // Args
		);
	}

	/**
	 * Front-end display of widget.
	 *
	 * Any option left empty on the widget falls back to the site-wide
	 * setting from Settings > YT Sub Counter.
	 *
	 * @see WP_Widget::widget()
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
		$settings = ytsub_get_settings();

		$button = ytsub_render_button(
			array(
				'channel' => ! empty( $instance['channel'] ) ? $instance['channel'] : $settings['channel'],
				'layout'  => ! empty( $instance['layout'] ) ? $instance['layout'] : $settings['layout'],
				'theme'   => ! empty( $instance['theme'] ) ? $instance['theme'] : $settings['theme'],
				'count'   => ! empty( $instance['count'] ) ? $instance['count'] : $settings['count'],
			)
		);

		if ( '' === $button ) {
			return;
		}

		echo $args['before_widget']; //display anything before widget

		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $instance['title'] ) ) . $args['after_title'];
		}

		// Markup is built and escaped in ytsub_render_button().
		echo $button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		echo $args['after_widget']; //display anything after widget
	}

	/**
	 * Back-end widget form.
	 *
	 * @see WP_Widget::form()
	 *
	 * @param array $instance Previously saved values from database.
	 */
	public function form( $instance ) {
		$settings = ytsub_get_settings();
		$labels   = ytsub_option_labels();

		$title   = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Youtube Subscribers', 'show-youtube-subscribers-count' );
		$channel = ! empty( $instance['channel'] ) ? $instance['channel'] : $settings['channel'];
		$layout  = ! empty( $instance['layout'] ) ? $instance['layout'] : $settings['layout'];
		$theme   = ! empty( $instance['theme'] ) ? $instance['theme'] : $settings['theme'];
		$count   = ! empty( $instance['count'] ) ? $instance['count'] : $settings['count'];

		$selects = array(
			'layout' => array(
				'label'   => __( 'Layout:', 'show-youtube-subscribers-count' ),
				'current' => $layout,
			),
			'theme'  => array(
				'label'   => __( 'Theme:', 'show-youtube-subscribers-count' ),
				'current' => $theme,
			),
			'count'  => array(
				'label'   => __( 'Count:', 'show-youtube-subscribers-count' ),
				'current' => $count,
			),
		);
		?>
		<!-- Title -->
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php esc_html_e( 'Title:', 'show-youtube-subscribers-count' ); ?>
			</label>

			<input
			class="widefat"
			id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"
			name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>"
			type="text"
			value="<?php echo esc_attr( $title ); ?>">
		</p>

		<!-- Channel -->
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'channel' ) ); ?>">
				<?php esc_html_e( 'Channel ID:', 'show-youtube-subscribers-count' ); ?>
			</label>

			<input
			class="widefat"
			id="<?php echo esc_attr( $this->get_field_id( 'channel' ) ); ?>"
			name="<?php echo esc_attr( $this->get_field_name( 'channel' ) ); ?>"
			type="text"
			value="<?php echo esc_attr( $channel ); ?>">
		</p>

		<?php foreach ( $selects as $key => $field ) : ?>
			<p>
				<label for="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>">
					<?php echo esc_html( $field['label'] ); ?>
				</label>

				<select
				class="widefat"
				id="<?php echo esc_attr( $this->get_field_id( $key ) ); ?>"
				name="<?php echo esc_attr( $this->get_field_name( $key ) ); ?>">
					<?php foreach ( $labels[ $key ] as $value => $option_label ) : ?>
						<option
						value="<?php echo esc_attr( $value ); ?>"
						<?php selected( $field['current'], $value ); ?>>
							<?php echo esc_html( $option_label ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</p>
		<?php endforeach; ?>
		<?php
	}

	/**
	 * Sanitize widget form values as they are saved.
	 *
	 * @see WP_Widget::update()
	 *
	 * @param array $new_instance Values just sent to be saved.
	 * @param array $old_instance Previously saved values from database.
	 *
	 * @return array Updated safe values to be saved.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = array();

		$instance['title']   = ! empty( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['channel'] = ytsub_sanitize_channel( isset( $new_instance['channel'] ) ? $new_instance['channel'] : '' );
		$instance['layout']  = ytsub_sanitize_choice( isset( $new_instance['layout'] ) ? $new_instance['layout'] : '', 'layout' );
		$instance['theme']   = ytsub_sanitize_choice( isset( $new_instance['theme'] ) ? $new_instance['theme'] : '', 'theme' );
		$instance['count']   = ytsub_sanitize_choice( isset( $new_instance['count'] ) ? $new_instance['count'] : '', 'count' );

		return $instance;
	}

} // class YT_Sub_Widget
