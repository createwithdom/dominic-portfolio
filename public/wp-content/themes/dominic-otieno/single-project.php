<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$role    = (string) get_post_meta( get_the_ID(), 'project_role', true );
	$skills  = wp_get_post_terms( get_the_ID(), 'skill', array( 'fields' => 'names' ) );
	$details = array_filter( array( __( 'My role', 'dominic-otieno' ) => $role, __( 'Skills and tools', 'dominic-otieno' ) => is_array( $skills ) ? implode( ', ', $skills ) : '' ) );
	$links   = array_filter( array( __( 'Visit the live site', 'dominic-otieno' ) => (string) get_post_meta( get_the_ID(), 'project_url', true ), __( 'See the code', 'dominic-otieno' ) => (string) get_post_meta( get_the_ID(), 'project_code', true ) ) );
	$all     = dominic_items( 'project' );
	$here    = array_search( get_the_ID(), wp_list_pluck( $all, 'ID' ), true );
	$next    = false !== $here && count( $all ) > 1 ? $all[ ( $here + 1 ) % count( $all ) ] : null;
	?>
	<article class="case">
		<header class="case__head">
			<p><a class="text-link" href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'All work', 'dominic-otieno' ); ?></a></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( dominic_is_sample( get_the_ID() ) ) : ?><p class="sample-label"><?php esc_html_e( 'This is a sample plan for an imaginary company. The figures are targets and not results.', 'dominic-otieno' ); ?></p><?php endif; ?>
			<p class="intro__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="case__media" style="view-transition-name: project-<?php the_ID(); ?>">
				<?php the_post_thumbnail( 'full', array( 'sizes' => '(min-width: 1100px) 860px, 94vw', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			</div>
		<?php endif; ?>
		<?php dominic_number_list( dominic_rows( (string) get_post_meta( get_the_ID(), 'project_numbers', true ), 2 ), 'case__numbers' ); ?>
		<div class="case__row">
			<div class="prose"><?php the_content(); ?></div>
			<div class="panel case__facts">
				<dl>
					<?php foreach ( $details as $label => $value ) : ?>
						<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<?php foreach ( $links as $label => $url ) : ?>
					<a class="button<?php echo array_key_first( $links ) === $label ? '' : ' button--line'; ?>" href="<?php echo esc_url( $url ); ?>"<?php dominic_new_tab( $url ); ?>><span><?php echo esc_html( $label ); ?></span></a>
				<?php endforeach; ?>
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
