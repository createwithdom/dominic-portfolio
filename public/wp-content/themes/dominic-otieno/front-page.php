<?php
defined( 'ABSPATH' ) || exit;
get_header();
foreach ( array( 'hero', 'work', 'services', 'experience', 'contact' ) as $section ) {
	get_template_part( 'template-parts/' . $section );
}
get_footer();
