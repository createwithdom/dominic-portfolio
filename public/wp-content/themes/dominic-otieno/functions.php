<?php
/**
 * Theme entry point. Each file in /inc has one job; this file only loads them.
 */
defined( 'ABSPATH' ) || exit;

define( 'DOMINIC_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

foreach ( array( 'setup', 'assets', 'content-types', 'settings', 'template-tags', 'portfolio-data', 'question', 'mail', 'updates', 'caching', 'contact', 'availability', 'seo', 'print' ) as $dominic_file ) {
	require get_theme_file_path( "inc/$dominic_file.php" );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require get_theme_file_path( 'inc/starter-content.php' );
}
