<?php
/**
 * Small helpers that the templates share.
 */
defined( 'ABSPATH' ) || exit;

/** Published items of one type, in their chosen order. */
function dominic_items( string $type, int $limit = 50 ): array {
	return get_posts( array(
		'post_type'      => $type,
		'posts_per_page' => $limit,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
	) );
}

function dominic_portrait(): void {
	$attributes = array(
		'sizes'         => '(min-width: 1100px) 460px, 76vw',
		'loading'       => 'eager',
		'fetchpriority' => 'high',
		'decoding'      => 'async',
	);
	$custom = wp_get_attachment_image( absint( get_theme_mod( 'portrait', 0 ) ), 'large', false, $attributes );
	if ( $custom ) {
		echo $custom; // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped by WordPress.
		return;
	}
	$small = get_theme_file_uri( 'assets/img/portrait-600.webp' );
	$large = get_theme_file_uri( 'assets/img/portrait-906.webp' );
	printf(
		'<img src="%1$s" srcset="%1$s 600w, %2$s 906w" sizes="%3$s" width="906" height="952" alt="%4$s" fetchpriority="high" decoding="async">',
		esc_url( $small ),
		esc_url( $large ),
		esc_attr( $attributes['sizes'] ),
		esc_attr__( 'Dominic Otieno smiling at his desk behind a laptop', 'dominic-otieno' )
	);
}

/** Used until you create a menu under Appearance > Menus. */
function dominic_default_menu(): void {
	echo '<ul>';
	foreach ( array( 'work' => 'Work', 'services' => 'Services', 'experience' => 'Experience', 'contact' => 'Contact' ) as $id => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( "/#$id" ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/** Landscape images get a full-width row; square and tall ones sit side by side. */
function dominic_is_wide( int $post_id ): bool {
	$image = wp_get_attachment_image_src( (int) get_post_thumbnail_id( $post_id ), 'full' );
	return $image && $image[2] > 0 && $image[1] / $image[2] > 1.2;
}
