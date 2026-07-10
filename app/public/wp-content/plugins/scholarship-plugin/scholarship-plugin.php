<?php
/**
 * Plugin Name:       Scholarship Notice
 * Description:       Adds a toggleable "Scholarship Available Now" announcement
 *                     banner (shortcode + admin settings) for the Summer Research
 *                     Program site. Built as a standalone plugin so it survives
 *                     theme switches.
 * Version:           1.0.0
 * Author:            Department of Fictional Studies
 * License:           GPL v2 or later
 */

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SN_OPTION_KEY', 'sn_settings' );

/**
 * ------------------------------------------------------------------
 * 1. ON ACTIVATION — set sensible defaults so the shortcode works
 *    immediately, even before an admin visits the settings page.
 * ------------------------------------------------------------------
 */
function sn_activate() {
	if ( false === get_option( SN_OPTION_KEY ) ) {
		add_option( SN_OPTION_KEY, array(
			'enabled'     => 1,
			'message'     => 'Scholarship funding is available now for this year\'s cohort!',
			'link_url'    => '',
			'link_label'  => 'Learn more',
		) );
	}
}
register_activation_hook( __FILE__, 'sn_activate' );

/**
 * ------------------------------------------------------------------
 * 2. SETTINGS PAGE — lets a non-technical coordinator turn the
 *    banner on/off and edit its text without touching code.
 * ------------------------------------------------------------------
 */
function sn_register_settings() {
	register_setting( 'sn_settings_group', SN_OPTION_KEY, 'sn_sanitize_settings' );

	add_settings_section(
		'sn_main_section',
		'Scholarship Notice',
		function () {
			echo '<p>Controls the [scholarship_notice] banner shown on the site.</p>';
		},
		'sn-settings'
	);

	add_settings_field(
		'enabled',
		'Show Banner',
		function () {
			$options = get_option( SN_OPTION_KEY );
			printf(
				'<label><input type="checkbox" name="%1$s[enabled]" value="1" %2$s /> Enabled</label>',
				esc_attr( SN_OPTION_KEY ),
				checked( 1, $options['enabled'] ?? 0, false )
			);
		},
		'sn-settings',
		'sn_main_section'
	);

	add_settings_field(
		'message',
		'Banner Message',
		function () {
			$options = get_option( SN_OPTION_KEY );
			printf(
				'<input type="text" name="%1$s[message]" value="%2$s" class="regular-text" style="width:400px;" />',
				esc_attr( SN_OPTION_KEY ),
				esc_attr( $options['message'] ?? '' )
			);
		},
		'sn-settings',
		'sn_main_section'
	);

	add_settings_field(
		'link_url',
		'Link URL (optional)',
		function () {
			$options = get_option( SN_OPTION_KEY );
			printf(
				'<input type="url" name="%1$s[link_url]" value="%2$s" class="regular-text" placeholder="https://example.edu/apply" />',
				esc_attr( SN_OPTION_KEY ),
				esc_attr( $options['link_url'] ?? '' )
			);
		},
		'sn-settings',
		'sn_main_section'
	);

	add_settings_field(
		'link_label',
		'Link Text',
		function () {
			$options = get_option( SN_OPTION_KEY );
			printf(
				'<input type="text" name="%1$s[link_label]" value="%2$s" class="regular-text" />',
				esc_attr( SN_OPTION_KEY ),
				esc_attr( $options['link_label'] ?? 'Learn more' )
			);
		},
		'sn-settings',
		'sn_main_section'
	);
}
add_action( 'admin_init', 'sn_register_settings' );

function sn_sanitize_settings( $input ) {
	return array(
		'enabled'    => ! empty( $input['enabled'] ) ? 1 : 0,
		'message'    => sanitize_text_field( $input['message'] ?? '' ),
		'link_url'   => esc_url_raw( $input['link_url'] ?? '' ),
		'link_label' => sanitize_text_field( $input['link_label'] ?? 'Learn more' ),
	);
}

function sn_add_settings_page() {
	add_options_page(
		'Scholarship Notice',
		'Scholarship Notice',
		'manage_options',
		'sn-settings',
		'sn_render_settings_page'
	);
}
add_action( 'admin_menu', 'sn_add_settings_page' );

function sn_render_settings_page() {
	?>
	<div class="wrap">
		<h1>Scholarship Notice Settings</h1>
		<form method="post" action="options.php">
			<?php
			settings_fields( 'sn_settings_group' );
			do_settings_sections( 'sn-settings' );
			submit_button( 'Save Settings' );
			?>
		</form>
		<p><strong>Usage:</strong> add <code>[scholarship_notice]</code> to any page or post.</p>
	</div>
	<?php
}

/**
 * ------------------------------------------------------------------
 * 3. SHORTCODE — [scholarship_notice]
 *    Renders the banner only if it's turned on in settings.
 * ------------------------------------------------------------------
 */
function sn_notice_shortcode() {
	$options = get_option( SN_OPTION_KEY );

	if ( empty( $options['enabled'] ) ) {
		return '';
	}

	$message    = $options['message'] ?? '';
	$link_url   = $options['link_url'] ?? '';
	$link_label = $options['link_label'] ?? 'Learn more';

	if ( empty( $message ) ) {
		return '';
	}

	ob_start();
	?>
	<div class="sn-banner">
		<span class="sn-banner__icon" aria-hidden="true">&#9733;</span>
		<span class="sn-banner__text"><?php echo esc_html( $message ); ?></span>
		<?php if ( ! empty( $link_url ) ) : ?>
			<a class="sn-banner__link" href="<?php echo esc_url( $link_url ); ?>">
				<?php echo esc_html( $link_label ); ?> &rarr;
			</a>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'scholarship_notice', 'sn_notice_shortcode' );

/**
 * ------------------------------------------------------------------
 * 4. STYLES — only loaded on pages that actually use the shortcode.
 * ------------------------------------------------------------------
 */
function sn_enqueue_styles() {
	global $post;
	if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'scholarship_notice' ) ) {
		wp_register_style( 'sn-style', false, array(), '1.0.0' );
		wp_enqueue_style( 'sn-style' );
		wp_add_inline_style( 'sn-style', '
			.sn-banner{display:flex;flex-wrap:wrap;align-items:center;gap:.6rem 1rem;
				background:#fff7e6;border:1px solid #ffd591;border-radius:8px;
				padding:.9rem 1.25rem;margin:1rem 0;}
			.sn-banner__icon{color:#d48806;font-size:1.1rem;}
			.sn-banner__text{font-weight:600;color:#613400;}
			.sn-banner__link{margin-left:auto;font-weight:700;color:#2563eb;text-decoration:none;}
			.sn-banner__link:hover{text-decoration:underline;}
			@media (max-width:480px){.sn-banner__link{margin-left:0;}}
		' );
	}
}
add_action( 'wp_enqueue_scripts', 'sn_enqueue_styles' );

/**
 * ------------------------------------------------------------------
 * 5. ADMIN NOTICE — also surfaces the same message in wp-admin so
 *    editors see it without visiting the front end.
 * ------------------------------------------------------------------
 */
function sn_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$options = get_option( SN_OPTION_KEY );
	if ( empty( $options['enabled'] ) || empty( $options['message'] ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info is-dismissible"><p><strong>Scholarship Notice is live:</strong> %s</p></div>',
		esc_html( $options['message'] )
	);
}
add_action( 'admin_notices', 'sn_admin_notice' );