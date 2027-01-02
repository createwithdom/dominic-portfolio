<?php
/**
 * The "available for a full-time job" switch. Click it in the bar at the top of any page
 * while logged in, or use Appearance > Customize > Portfolio > Contact details and links.
 */
defined( 'ABSPATH' ) || exit;

function dominic_is_available(): bool {
	return (bool) get_theme_mod( 'available', false );
}

add_action( 'customize_register', function ( WP_Customize_Manager $customize ) {
	$customize->add_setting( 'available', array( 'default' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ) );
	$customize->add_control( 'available', array(
		'section'     => 'dominic_contact',
		'type'        => 'checkbox',
		'label'       => 'I’m available for a full-time job',
		'description' => 'On: the form offers “Employ me” and the site says you’re open to offers. Off: both are hidden, and projects and general questions still work.',
		'priority'    => 1,
	) );
}, 20 );

add_action( 'admin_bar_menu', function ( WP_Admin_Bar $bar ) {
	if ( current_user_can( 'edit_theme_options' ) ) {
		$bar->add_node( array(
			'id'    => 'dominic-available',
			'title' => dominic_is_available() ? 'Full-time: available' : 'Full-time: not available',
			'href'  => wp_nonce_url( admin_url( 'admin-post.php?action=dominic_available' ), 'dominic_available' ),
			'meta'  => array( 'title' => dominic_is_available() ? 'Click to hide “Employ me”' : 'Click to show “Employ me”' ),
		) );
	}
}, 90 );

add_action( 'admin_post_dominic_available', function () {
	check_admin_referer( 'dominic_available' );
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'You can’t change this setting.', 403 );
	}
	set_theme_mod( 'available', ! dominic_is_available() );
	wp_safe_redirect( wp_get_referer() ?: home_url( '/' ) );
	exit;
} );
