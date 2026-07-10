<?php
/**
 * School Classroom functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package School Classroom
 */



if ( ! function_exists( 'school_classroom_support' ) ) :
	function school_classroom_support() {

		load_theme_textdomain( 'school-classroom', get_template_directory() . '/languages' );
		
		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		add_theme_support( 'custom-background', apply_filters( 'school_classroom_custom_background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
		
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'style.css' );

		define('SCHOOL_CLASSROOM_BUY_NOW',__('https://www.themescarts.com/products/solar-wordpress-theme/','school-classroom'));
		define('SCHOOL_CLASSROOM_FOOTER_BUY_NOW',__('https://www.themescarts.com/products/school-classroom/','school-classroom'));

	}
endif;
add_action( 'after_setup_theme', 'school_classroom_support' );


if ( ! function_exists( 'school_classroom_setup' ) ) :
	function school_classroom_setup() {

		load_theme_textdomain( 'school-classroom', get_template_directory() . '/languages' );
		
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 192,
				'width'       => 192,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
		add_theme_support( 'block-nav-menus' );
		add_theme_support( 'experimental-link-color' );
		register_nav_menus(
			array(
				'primary' => __( 'Primary Navigation', 'school-classroom' ),
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'school_classroom_setup' );

/**
 * Enqueue scripts and styles.
 */
function school_classroom_scripts() {
	$min  = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

	$theme_version = wp_get_theme()->get( 'Version' );

	$deps = array( 'dashicons' );
	global $wp_styles;
	if ( in_array( 'wc-blocks-vendors-style', $wp_styles->queue ) ) {
		$deps[] = 'wc-blocks-vendors-style';
	}

	// Enqueue for frontend
	wp_enqueue_script( 'school-classroom-theme-script', get_theme_file_uri( '/js/theme.js' ), array( 'jquery' ), true );

	wp_enqueue_style( 'school-classroom-style', get_stylesheet_uri(), $deps, date( 'Ymd-Gis', filemtime( get_theme_file_path( 'style.css' ) ) ) );

	$school_classroom_enable_animations = get_option( 'school_classroom_enable_animations', true );

    if ( $school_classroom_enable_animations ) {
        //animation
		wp_enqueue_script( 'animate-js', get_theme_file_uri( '/js/animate.js' ), array( 'jquery' ), true );

		wp_enqueue_style( 'animate-css', get_template_directory_uri().'/css/animate.css' );
    }
	
	wp_style_add_data('school-classroom', 'rtl', 'replace');

	wp_enqueue_style( 'animatecss', get_template_directory_uri() . '/css/animate.css');
	wp_enqueue_style( 'owl.carousel-css', get_template_directory_uri() . '/css/owl.carousel.css', array(),'2.3.4');

	
	wp_enqueue_script( 'owl.carousel-js', get_template_directory_uri() . '/js/owl.carousel.js', array('jquery'), '2.3.4', TRUE );

	wp_enqueue_script('school-classroom-main-script', get_template_directory_uri() . '/js/script.js', array('jquery'), SCHOOL_CLASSROOM_VERSION, true);

		//font-awesome
	wp_enqueue_style( 'fontawesome', get_template_directory_uri() . '/css/font-awesome/css/all.css', array(), '5.15.3' );

}
add_action( 'wp_enqueue_scripts', 'school_classroom_scripts' );

/**
 * Enqueue admin scripts and styles.
 */
function school_classroom_admin_scripts() {
	$min  = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

	$theme_version = wp_get_theme()->get( 'Version' );

	$deps = array();

	$screen = get_current_screen();
	if ( is_admin() && $screen && !$screen->is_block_editor() ) {
		wp_enqueue_style( 'school-classroom-admin-style', get_stylesheet_directory_uri() . '/css/admin-style.css', $deps, date( 'Ymd-Gis', filemtime( get_theme_file_path( 'style.css' ) ) ) );
	}

	wp_enqueue_style(
		'school-classroom-admin-css',
		get_template_directory_uri() . '/notice-getstart/theme-info.css',
		[],
		wp_get_theme()->get( 'Version' )
	);

	// Enqueue JS
	wp_enqueue_script(
		'school-classroom-admin-js',
		get_template_directory_uri() . '/notice-getstart/theme-info.js',
		[],
		wp_get_theme()->get( 'Version' ),
		true // Load in footer
	);
}
add_action( 'admin_enqueue_scripts', 'school_classroom_admin_scripts' );

/**
 * Load core file.
 */
require_once get_template_directory() . '/core/init.php';


require_once get_template_directory() . '/core/tgm/tgm.php';


/** 
 * Customizer
 */
require get_parent_theme_file_path( '/core/section-pro/customizer.php' );


/** 
 * Animation
 */

require get_template_directory() . '/animation-setting.php';




/**
 * Current theme path.
 * Current theme url.
 * Current theme version.
 * Current theme name.
 * Current theme option name.
 */
define( 'SCHOOL_CLASSROOM_PATH', trailingslashit( get_template_directory() ) );
define( 'SCHOOL_CLASSROOM_URL', trailingslashit( get_template_directory_uri() ) );
define( 'SCHOOL_CLASSROOM_VERSION', '1.0.0' );
define( 'SCHOOL_CLASSROOM_THEME_NAME', 'school-classroom' );
define( 'SCHOOL_CLASSROOM_OPTION_NAME', 'school-classroom' );

/**
 * The core theme class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */

function school_classroom_main_getstart_function() {
	require get_parent_theme_file_path( 'notice-getstart/main.php');
}
add_action( 'init', 'school_classroom_main_getstart_function' );


/**
 * Begins execution of the theme.
 *
 * @since    1.0.0
 */
function school_classroom_run() {
	new School_Classroom();
}
add_action( 'init', 'school_classroom_run' );





