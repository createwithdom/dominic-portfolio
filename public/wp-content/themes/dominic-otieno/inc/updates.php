<?php
/**
 * Shows new versions of this theme under Dashboard > Updates.
 *
 * Every merge to main on GitHub builds a numbered release (see .github/workflows/release.yml).
 * WordPress asks this file whether there is a newer one. The repository must stay public for that.
 */
defined( 'ABSPATH' ) || exit;

const DOMINIC_RELEASES = 'https://github.com/createwithdom/dominic-portfolio/releases/';

// WordPress calls this because "Update URI" in style.css points to github.com.
add_filter( 'update_themes_github.com', function ( $update, $theme, string $stylesheet ) {
	// On your computer Git manages the files, so never offer to overwrite them.
	if ( 'dominic-otieno' !== $stylesheet || in_array( wp_get_environment_type(), array( 'local', 'development' ), true ) || getenv( 'IS_DDEV_PROJECT' ) ) {
		return $update;
	}

	$response = wp_remote_get( DOMINIC_RELEASES . 'latest/download/version.json', array( 'timeout' => 8 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return $update; // GitHub can't be reached. WordPress asks again later.
	}
	$version = json_decode( wp_remote_retrieve_body( $response ), true )['version'] ?? '';
	if ( ! is_string( $version ) || ! preg_match( '/^\d+\.\d+\.\d+$/', $version ) ) {
		return $update;
	}

	return array(
		'theme'   => $stylesheet,
		'version' => $version,
		'url'     => DOMINIC_RELEASES . 'tag/v' . $version,
		'package' => DOMINIC_RELEASES . "download/v$version/dominic-otieno.zip",
	);
}, 10, 3 );
