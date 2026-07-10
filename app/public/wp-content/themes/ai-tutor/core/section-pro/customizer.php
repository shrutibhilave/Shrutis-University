<?php 
/**
 * Theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class AI_Tutor_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	*/
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_theme_file_path() ) . '/core/section-pro/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'AI_Tutor_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section( new AI_Tutor_Customize_Section_Pro( $manager,'ai_tutor_go_pro', array(
			'priority'   => 1,
			'title'    => esc_html__( 'AI Tutor Pro', 'ai-tutor' ),
			'pro_text' => esc_html__( 'Upgrade Pro', 'ai-tutor' ),
			'pro_url'  => esc_url('https://www.thealphablocks.com/themes/school-wordpress-theme/'),
			'bundle_text' => esc_html__( 'Get All Our Themes', 'ai-tutor' ),
			'bundle_url'  => esc_url('https://www.thealphablocks.com/themes/wordpress-theme-bundle/'),
		) )	);
	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_style( 'ai-tutor-customize-controls', trailingslashit( get_theme_file_uri() ) . '/css/customize-controls.css' );
	}
}

// Doing this customizer thang!
AI_Tutor_Customize::get_instance();