<?php
/** Pages and blog articles. */
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="wrap page">
		<h1><?php the_title(); ?></h1>
		<?php if ( is_singular( 'post' ) ) : ?>
			<p class="page__date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<?php endif; ?>
		<div class="prose"><?php the_content(); ?></div>
		<?php wp_link_pages(); ?>
	</article>
	<?php
endwhile;
get_footer();
