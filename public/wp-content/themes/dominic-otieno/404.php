<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap page">
	<h1><?php esc_html_e( 'That page isn’t here', 'dominic-otieno' ); ?></h1>
	<p><?php esc_html_e( 'The link may be old, or the address may have a typing mistake.', 'dominic-otieno' ); ?></p>
	<p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span><?php esc_html_e( 'Go to the homepage', 'dominic-otieno' ); ?></span></a></p>
</section>
<?php
get_footer();
