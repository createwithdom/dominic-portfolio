<?php
/**
 * Loads one stylesheet, one script and one font.
 */
defined( 'ABSPATH' ) || exit;

/** Uses the file's modified time as its version, so browsers fetch a new copy after each edit. */
function dominic_asset_version( string $path ): string {
	$time = filemtime( get_theme_file_path( $path ) );
	return $time ? (string) $time : DOMINIC_VERSION;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'dominic', get_theme_file_uri( 'assets/css/main.css' ), array(), dominic_asset_version( 'assets/css/main.css' ) );
	wp_enqueue_script( 'dominic', get_theme_file_uri( 'assets/js/main.js' ), array(), dominic_asset_version( 'assets/js/main.js' ), array( 'strategy' => 'defer', 'in_footer' => false ) );

	// The homepage has no editor blocks, so it doesn't need the block styles.
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

// Only load the styles of blocks that a page really contains.
add_filter( 'should_load_separate_core_block_assets', '__return_true' );

add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/raleway-latin.woff2' ) ) );
	// Play the homepage introduction once per visit, not every time someone returns to the page.
	if ( is_front_page() ) {
		echo "<script>try{if(sessionStorage.getItem('intro'))document.documentElement.classList.add('intro-seen');sessionStorage.setItem('intro','1')}catch(e){}</script>\n";
	}
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/img/mark.svg' ) ) );
	}
}, 1 );

// Browsers draw emoji themselves, so WordPress's extra emoji script isn't needed.
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
