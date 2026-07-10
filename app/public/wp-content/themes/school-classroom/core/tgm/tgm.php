<?php

require get_template_directory() . '/core/tgm/class-tgm-plugin-activation.php';
/**
 * Recommended plugins.
 */
function school_classroom_register_recommended_plugins() {
	$plugins = array(
		array(
		    'name'             => __( 'Getwid', 'school-classroom' ),
		    'slug'             => 'getwid',
		    'source'           => '',
		    'required'         => false,
		    'force_activation' => false,
		)
	);
	$config = array();
	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'school_classroom_register_recommended_plugins' );