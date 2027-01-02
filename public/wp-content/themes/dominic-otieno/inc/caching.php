<?php
/**
 * Browser caching: returning visitors reuse files they already have.
 *
 * WordPress writes these rules into .htaccess when you save Settings > Permalinks.
 * Styles and scripts can be kept for a year because their address changes whenever they do.
 * Pages themselves are never cached here, so edits show at once and the contact form keeps working.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'mod_rewrite_rules', function ( string $rules ): string {
	return $rules . <<<'RULES'

# Browser caching, added by the Dominic Otieno theme
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType text/css "access plus 1 year"
ExpiresByType text/javascript "access plus 1 year"
ExpiresByType application/javascript "access plus 1 year"
ExpiresByType font/woff2 "access plus 1 year"
ExpiresByType image/webp "access plus 3 months"
ExpiresByType image/jpeg "access plus 3 months"
ExpiresByType image/png "access plus 3 months"
ExpiresByType image/svg+xml "access plus 3 months"
ExpiresByType application/pdf "access plus 1 hour"
</IfModule>

RULES;
} );
