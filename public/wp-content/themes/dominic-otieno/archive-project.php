<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="wrap page">
	<h1><?php esc_html_e( 'Selected work', 'dominic-otieno' ); ?></h1>
	<div class="projects">
		<?php
		while ( have_posts() ) {
			the_post();
			get_template_part( 'template-parts/project-card', null, array( 'id' => get_the_ID(), 'heading' => 'h2' ) );
		}
		?>
	</div>
	<?php the_posts_pagination(); ?>
</section>
<?php
get_footer();
