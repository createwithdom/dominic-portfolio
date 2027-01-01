<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$details = array_filter( array(
		__( 'My role', 'dominic-otieno' )       => (string) get_post_meta( get_the_ID(), 'project_role', true ),
		__( 'Work and tools', 'dominic-otieno' ) => (string) get_post_meta( get_the_ID(), 'project_skills', true ),
	) );
	$url     = (string) get_post_meta( get_the_ID(), 'project_url', true );
	$all     = dominic_items( 'project' );
	$here    = array_search( get_the_ID(), wp_list_pluck( $all, 'ID' ), true );
	$next    = false !== $here && count( $all ) > 1 ? $all[ ( $here + 1 ) % count( $all ) ] : null;
	?>
	<article class="wrap case">
		<header class="case__head">
			<h1><?php the_title(); ?></h1>
			<p class="case__intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</header>
		<div class="case__row">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="case__media" style="view-transition-name: project-<?php the_ID(); ?>">
					<?php the_post_thumbnail( 'large', array( 'sizes' => '(min-width: 1100px) 706px, 94vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				</div>
			<?php endif; ?>
			<div class="case__words">
				<?php if ( $details ) : ?>
					<dl class="case__details">
						<?php foreach ( $details as $label => $value ) : ?>
							<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<div class="prose"><?php the_content(); ?></div>
				<?php if ( $url ) : ?>
					<a class="button" href="<?php echo esc_url( $url ); ?>"><span><?php esc_html_e( 'Visit the live project', 'dominic-otieno' ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $next ) : ?>
			<nav class="case__next" aria-label="<?php esc_attr_e( 'Next project', 'dominic-otieno' ); ?>">
				<span><?php esc_html_e( 'Next project', 'dominic-otieno' ); ?></span>
				<a href="<?php echo esc_url( get_permalink( $next ) ); ?>"><?php echo esc_html( get_the_title( $next ) ); ?></a>
			</nav>
		<?php endif; ?>
	</article>
	<?php
endwhile;
get_footer();
