<?php
/**
 * /portfolio-print/ lays the same content out on A4 pages, ready to save as a PDF.
 * Only people who can edit the site see it, so search engines never index a second copy.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	add_rewrite_rule( '^portfolio-print/?$', 'index.php?portfolio_print=1', 'top' );
} );
add_filter( 'query_vars', fn( array $vars ): array => array_merge( $vars, array( 'portfolio_print' ) ) );
add_filter( 'template_include', function ( string $template ): string {
	if ( ! get_query_var( 'portfolio_print' ) ) {
		return $template;
	}
	if ( ! current_user_can( 'edit_pages' ) ) {
		auth_redirect();
	}
	nocache_headers();
	return get_theme_file_path( 'print-portfolio.php' );
} );
