<?php
/**
 * Search and social sharing details. WordPress already provides titles, canonical
 * links for single pages, and the sitemap at /wp-sitemap.xml.
 */
defined( 'ABSPATH' ) || exit;

function dominic_description(): string {
	if ( is_singular() && ! is_front_page() ) {
		return wp_trim_words( wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) ), 30, '…' );
	}
	if ( is_post_type_archive( 'project' ) ) {
		return dominic_setting( 'work_text' );
	}
	return is_front_page() ? dominic_setting( 'seo_description' ) : '';
}

add_action( 'wp_head', function () {
	if ( is_404() || is_search() ) {
		return;
	}
	$description = dominic_description();
	$url         = is_front_page() ? home_url( '/' ) : ( is_singular() ? (string) get_permalink() : ( is_post_type_archive( 'project' ) ? (string) get_post_type_archive_link( 'project' ) : '' ) );
	$image       = is_singular() && has_post_thumbnail() ? (string) get_the_post_thumbnail_url( null, 'large' ) : get_theme_file_uri( 'assets/img/share.jpg' );

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
	if ( $url && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
	}
	$tags = array(
		'og:type'        => is_singular( 'post' ) ? 'article' : 'website',
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:title'       => wp_get_document_title(),
		'og:description' => $description,
		'og:url'         => $url,
		'og:image'       => $image,
	);
	foreach ( array_filter( $tags ) as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( $content ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	if ( is_front_page() ) {
		$person = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Person',
			'name'     => get_bloginfo( 'name' ),
			'jobTitle' => 'AI digital marketer and web developer',
			'url'      => home_url( '/' ),
			'knowsAbout' => wp_list_pluck( dominic_skills(), 'name' ),
			'image'    => get_theme_file_uri( 'assets/img/portrait-906.webp' ),
			'address'  => array( '@type' => 'PostalAddress', 'addressLocality' => 'Nairobi', 'addressCountry' => 'KE' ),
			'alumniOf' => array( '@type' => 'CollegeOrUniversity', 'name' => 'Zetech University' ),
			'sameAs'   => array_values( array_filter( array( dominic_setting( 'linkedin' ), dominic_setting( 'github' ) ) ) ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $person, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON, with tags encoded.
	}
}, 5 );

// The homepage title says what you do, not only your name.
add_filter( 'document_title_parts', function ( array $parts ): array {
	if ( is_front_page() ) {
		return array( 'title' => get_bloginfo( 'name' ), 'tagline' => 'AI digital marketing and web development' );
	}
	if ( is_post_type_archive( 'project' ) ) {
		$parts['title'] = 'Marketing campaigns and websites';
	}
	// Project titles say what the work was, because few people search for a client's name.
	$line = is_singular( 'project' ) ? (string) get_post_meta( get_queried_object_id(), 'project_skills', true ) : '';
	if ( $line ) {
		$parts['title'] .= ': ' . $line;
	}
	return $parts;
} );

// Keep login names out of the public sitemap.
add_filter( 'wp_sitemaps_add_provider', fn( $provider, string $name ) => 'users' === $name ? false : $provider, 10, 2 );

// Category, tag, author and date lists repeat other pages, so search engines can skip them.
add_filter( 'wp_sitemaps_add_provider', fn( $provider, string $name ) => 'taxonomies' === $name ? false : $provider, 10, 2 );
add_filter( 'wp_robots', function ( array $robots ): array {
	if ( is_category() || is_tag() || is_author() || is_date() || is_search() || is_attachment() ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );
