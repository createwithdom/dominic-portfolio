<?php
/**
 * Switches on the WordPress features this theme uses.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	register_nav_menus( array( 'primary' => __( 'Main menu', 'dominic-otieno' ) ) );
} );

// Project addresses (/work/...) only work once WordPress rebuilds its URL rules.
add_action( 'after_switch_theme', function () {
	dominic_register_content_types();
	flush_rewrite_rules();
} );
