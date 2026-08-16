<?php
/**
 * Adds YT_Sub widget.
 */
class YT_Sub_Widget extends WP_Widget {

	/**
	 * Register widget with WordPress.
	 */
	function __construct() {
		parent::__construct(
			'YT_Sub_Widget', // Base ID
			esc_html__( 'Youtube Subscribers', 'show-youtube-subscribers-count' ), // Name
			array( 'description' => esc_html__( 'Widget to display Youtube Subscriber Count', 'show-youtube-subscribers-count' ), ) // Args
		);
	}

	/**
	 * Front-end display of widget.
	 *
	 * @see WP_Widget::widget()
	 *
	 * @param array $args     Widget arguments.
	 * @param array $instance Saved values from database.
	 */
	public function widget( $args, $instance ) {
        echo $args['before_widget']; //display anything before widget

		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . esc_html( apply_filters( 'widget_title', $instance['title'] ) ) . $args['after_title'];
        }
        //Widget Content Output
        echo '<div class="g-ytsubscribe" data-channelid="'.esc_attr( $instance['channel'] ).'" data-layout="'.esc_attr( $instance['layout'] ).'" data-theme="'.esc_attr( $instance['theme'] ).'" data-count="'.esc_attr( $instance['count'] ).'"></div>';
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
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Youtube Subscribers', 'show-youtube-subscribers-count' );
		$channel = ! empty( $instance['channel'] ) ? $instance['channel'] : esc_html__( 'UCeoETAlg3skyMcQPqr97omg', 'show-youtube-subscribers-count' );
		$layout = ! empty( $instance['layout'] ) ? $instance['layout'] : esc_html__( 'default', 'show-youtube-subscribers-count' );
		$theme = ! empty( $instance['theme'] ) ? $instance['theme'] : esc_html__( 'default', 'show-youtube-subscribers-count' );
		$count = ! empty( $instance['count'] ) ? $instance['count'] : esc_html__( 'default', 'show-youtube-subscribers-count' );
		?>
        <!-- Title -->
		<p>
		    <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
                <?php esc_attr_e( 'Title:', 'show-youtube-subscribers-count' ); ?>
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
                <?php esc_attr_e( 'Channel ID:', 'show-youtube-subscribers-count' ); ?>
            </label>

		    <input
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'channel' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'channel' ) ); ?>"
            type="text"
            value="<?php echo esc_attr( $channel ); ?>">

		</p>

		<!-- Layout -->
		<p>
		    <label for="<?php echo esc_attr( $this->get_field_id( 'layout' ) ); ?>">
                <?php esc_attr_e( 'Layout:', 'show-youtube-subscribers-count' ); ?>
            </label>

			<select
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'layout' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'layout' ) ); ?>">
			<option value="default" <?php selected( $layout, 'default' ); ?>>
				Default
			</option>
			<option value="full" <?php selected( $layout, 'full' ); ?>>
				Full
			</option>
			</select>
		</p>

		<!-- Theme -->
		<p>
		    <label for="<?php echo esc_attr( $this->get_field_id( 'theme' ) ); ?>">
                <?php esc_attr_e( 'Theme:', 'show-youtube-subscribers-count' ); ?>
            </label>

			<select
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'theme' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'theme' ) ); ?>">
			<option value="default" <?php selected( $theme, 'default' ); ?>>
				Default
			</option>
			<option value="dark" <?php selected( $theme, 'dark' ); ?>>
				Dark
			</option>
			</select>
		</p>

		<!-- Count -->
		<p>
		    <label for="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>">
                <?php esc_attr_e( 'Count:', 'show-youtube-subscribers-count' ); ?>
            </label>

			<select
            class="widefat"
            id="<?php echo esc_attr( $this->get_field_id( 'count' ) ); ?>"
            name="<?php echo esc_attr( $this->get_field_name( 'count' ) ); ?>">
			<option value="default" <?php selected( $count, 'default' ); ?>>
				Default
			</option>
			<option value="hidden" <?php selected( $count, 'hidden' ); ?>>
				Hidden
			</option>
			</select>
		</p>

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
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['channel'] = ( ! empty( $new_instance['channel'] ) ) ? sanitize_text_field( $new_instance['channel'] ) : '';
		$instance['layout'] = ( ! empty( $new_instance['layout'] ) ) ? sanitize_text_field( $new_instance['layout'] ) : '';
		$instance['theme'] = ( ! empty( $new_instance['theme'] ) ) ? sanitize_text_field( $new_instance['theme'] ) : '';
		$instance['count'] = ( ! empty( $new_instance['count'] ) ) ? sanitize_text_field( $new_instance['count'] ) : '';
		return $instance;
	}

} // class YT_Sub_Widget
