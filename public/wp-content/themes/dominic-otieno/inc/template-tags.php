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

/** The dashboard's sections, used for the menu until you create your own under Appearance > Menus. */
function dominic_default_menu(): void {
	echo '<ul>';
	foreach ( array( 'overview' => 'Overview', 'career' => 'Career', 'skills' => 'Skills', 'work' => 'Work', 'about' => 'About', 'contact' => 'Contact' ) as $id => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( "/#$id" ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

function dominic_is_external( string $url ): bool {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	return $host && strcasecmp( $host, (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) !== 0;
}

/** Prints the attributes that open an outside link in a new tab, and tell screen readers so. */
function dominic_new_tab( string $url ): void {
	if ( dominic_is_external( $url ) ) {
		echo ' target="_blank" rel="noopener" aria-describedby="new-tab"';
	}
}

// Do the same for links typed into a page or added to a menu.
add_filter( 'the_content', function ( string $html ): string {
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'a' ) ) {
		if ( dominic_is_external( (string) $tags->get_attribute( 'href' ) ) ) {
			$tags->set_attribute( 'target', '_blank' );
			$tags->set_attribute( 'rel', 'noopener' );
			$tags->set_attribute( 'aria-describedby', 'new-tab' );
		}
	}
	return $tags->get_updated_html();
}, 20 );
add_filter( 'nav_menu_link_attributes', function ( array $attributes ): array {
	return dominic_is_external( (string) ( $attributes['href'] ?? '' ) ) ? array( 'target' => '_blank', 'rel' => 'noopener', 'aria-describedby' => 'new-tab' ) + $attributes : $attributes;
} );

function dominic_pdf_url(): string {
	$custom = wp_get_attachment_url( absint( get_theme_mod( 'portfolio_pdf', 0 ) ) );
	return $custom ? $custom : get_theme_file_uri( 'assets/Dominic-Otieno-Portfolio.pdf' );
}

function dominic_icon( string $name ): void {
	$paths = array(
		'download' => '<path d="M12 4v11m-5-4 5 5 5-5M5 20h14"/>',
		'moon'     => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z"/>',
		'sun'      => '<circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2m0 15v2m9.5-9.5h-2m-15 0h-2m16.2-6.7-1.4 1.4M6.7 17.3l-1.4 1.4m0-13.4 1.4 1.4m10.6 10.6 1.4 1.4"/>',
		'up'       => '<path d="M12 19V6m-6 6 6-6 6 6"/>',
		'menu'     => '<path d="M4 8h16M4 16h16"/>',
		'out'      => '<path d="M8 16 17 7m-8 0h8v8"/>',
	);
	echo '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed drawings from the list above.
}

/** "number | meaning" rows as a small list. */
function dominic_number_list( array $rows, string $class ): void {
	if ( ! $rows ) {
		return;
	}
	echo '<dl class="' . esc_attr( $class ) . '">';
	foreach ( $rows as $row ) {
		printf( '<div><dt>%s</dt><dd>%s</dd></div>', esc_html( $row[1] ), esc_html( $row[0] ) );
	}
	echo '</dl>';
}
