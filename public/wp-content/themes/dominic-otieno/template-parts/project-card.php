<?php
/** One project. Expects $args['id'] and $args['heading'] (h2 or h3). */
defined( 'ABSPATH' ) || exit;
$id      = (int) $args['id'];
$tag     = 'h2' === $args['heading'] ? 'h2' : 'h3';
$is_wide = dominic_is_wide( $id );
$skills  = (string) get_post_meta( $id, 'project_skills', true );
?>
<article class="project<?php echo $is_wide ? ' project--wide' : ''; ?>">
	<?php if ( has_post_thumbnail( $id ) ) : ?>
		<div class="project__media" data-reveal="wipe" style="view-transition-name: project-<?php echo (int) $id; ?>">
			<?php echo get_the_post_thumbnail( $id, 'large', array( 'sizes' => $is_wide ? '(min-width: 1100px) 706px, 94vw' : '(min-width: 1100px) 600px, 94vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped by WordPress. ?>
		</div>
	<?php endif; ?>
	<div class="project__words" data-reveal>
		<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput -- h2 or h3 only. ?> class="project__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<p><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
		<?php if ( $skills ) : ?><p class="project__skills"><?php echo esc_html( $skills ); ?></p><?php endif; ?>
	</div>
</article>
