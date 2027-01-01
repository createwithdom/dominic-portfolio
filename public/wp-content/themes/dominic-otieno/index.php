<?php
/** Blog list, categories and search results. */
defined( 'ABSPATH' ) || exit;
get_header();
$title = is_home() ? __( 'Articles', 'dominic-otieno' ) : ( is_search() ? __( 'Search results', 'dominic-otieno' ) : wp_strip_all_tags( get_the_archive_title() ) );
?>
<section class="wrap page">
	<h1><?php echo esc_html( $title ); ?></h1>
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="entry">
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</article>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing here yet.', 'dominic-otieno' ); ?></p>
	<?php endif; ?>
</section>
<?php
get_footer();
