<?php
defined( 'ABSPATH' ) || exit;
get_header();
foreach ( array( 'lens', 'overview', 'career', 'skills', 'work', 'about', 'contact' ) as $section ) {
	get_template_part( 'template-parts/' . $section );
}
get_footer();
