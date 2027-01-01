<?php
/**
 * Theme entry point. Each file in /inc has one job; this file only loads them.
 */
defined( 'ABSPATH' ) || exit;

define( 'DOMINIC_VERSION', '1.0.0' );

foreach ( array( 'setup', 'assets', 'content-types', 'settings', 'template-tags', 'contact', 'seo' ) as $dominic_file ) {
	require get_theme_file_path( "inc/$dominic_file.php" );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require get_theme_file_path( 'inc/starter-content.php' );
}
