<?php
/** One project. Expects $args['id'] and $args['heading'] (h2 or h3). */
defined( 'ABSPATH' ) || exit;
$id     = (int) $args['id'];
$tag    = 'h2' === $args['heading'] ? 'h2' : 'h3';
$groups = dominic_item_groups( $id, 'project_groups' );
$numbers = dominic_rows( (string) get_post_meta( $id, 'project_numbers', true ), 2 );
$cover   = ! has_post_thumbnail( $id ) && $numbers ? array_shift( $numbers ) : null; // Campaigns without a picture lead with their main result.
$number  = $numbers[0] ?? null;
?>
<article class="project panel" data-groups="<?php echo esc_attr( implode( ' ', $groups ) ); ?>"<?php echo is_front_page() ? dominic_hidden( $groups ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( has_post_thumbnail( $id ) ) : ?>
		<div class="project__media" style="view-transition-name: project-<?php echo (int) $id; ?>">
			<?php echo get_the_post_thumbnail( $id, 'large', array( 'sizes' => '(min-width: 1500px) 370px, (min-width: 1100px) 30vw, (min-width: 700px) 46vw, 92vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped by WordPress. ?>
		</div>
	<?php elseif ( $cover ) : ?>
		<p class="project__cover<?php echo dominic_is_sample( $id ) ? ' project__cover--sample' : ''; ?>"><strong><?php echo esc_html( $cover[0] ); ?></strong> <span><?php echo esc_html( $cover[1] ); ?></span></p>
	<?php endif; ?>
	<div class="project__words">
		<?php if ( dominic_is_sample( $id ) ) : ?><p class="sample-label"><?php esc_html_e( 'Sample plan, not client work', 'dominic-otieno' ); ?></p><?php endif; ?>
		<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput -- h2 or h3 only. ?> class="project__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<p><?php echo esc_html( get_the_excerpt( $id ) ); ?></p>
		<?php if ( $number ) : ?><p class="project__number"><strong><?php echo esc_html( $number[0] ); ?></strong> <?php echo esc_html( $number[1] ); ?></p><?php endif; ?>
	</div>
</article>
