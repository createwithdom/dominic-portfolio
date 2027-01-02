<?php
/** The timeline is drawn from the start and end dates of each Experience item. */
defined( 'ABSPATH' ) || exit;
$roles = dominic_roles();
if ( ! $roles ) {
	return;
}
$shown = current( array_filter( $roles, fn( $role ) => 'all' === dominic_lens() || in_array( dominic_lens(), $role['groups'], true ) ) )['id'] ?? 0;
$first = intdiv( min( array_column( $roles, 'from' ) ), 12 );
$last  = (int) wp_date( 'Y' ) + 1;
$span  = ( $last - $first ) * 12;
?>
<section id="career" class="panel career">
	<div class="panel__head">
		<h2><?php esc_html_e( 'Career timeline', 'dominic-otieno' ); ?></h2>
		<p class="key"><span class="key__red"><?php esc_html_e( 'Marketing', 'dominic-otieno' ); ?></span><span class="key__blue"><?php esc_html_e( 'Technology', 'dominic-otieno' ); ?></span><span class="key__both"><?php esc_html_e( 'Both', 'dominic-otieno' ); ?></span></p>
	</div>
	<div class="career__row">
		<div class="chart" style="--years: <?php echo (int) ( $last - $first ); ?>" data-reveal="chart">
			<div class="chart__years" aria-hidden="true">
				<?php for ( $year = $first; $year < $last; $year++ ) : ?><span><b><?php echo esc_html( substr( (string) $year, 0, 2 ) ); ?></b><?php echo esc_html( substr( (string) $year, 2 ) ); ?></span><?php endfor; ?>
			</div>
			<ul>
				<?php
				foreach ( $roles as $role ) :
					$is_marketing = in_array( 'marketing', $role['groups'], true );
					$kind         = $is_marketing && count( $role['groups'] ) > 1 ? 'both' : ( $is_marketing ? 'red' : 'blue' );
					?>
					<li data-groups="<?php echo esc_attr( implode( ' ', $role['groups'] ) ); ?>"<?php echo dominic_hidden( $role['groups'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
						<button type="button" data-role="<?php echo (int) $role['id']; ?>" aria-pressed="<?php echo $shown === $role['id'] ? 'true' : 'false'; ?>">
							<span class="chart__name"><?php echo esc_html( $role['name'] ); ?></span>
							<span class="chart__track"><span class="chart__bar chart__bar--<?php echo esc_attr( $kind ); ?>" style="left: <?php echo esc_attr( round( ( $role['from'] - $first * 12 ) / $span * 100, 2 ) ); ?>%; width: <?php echo esc_attr( round( ( $role['to'] - $role['from'] ) / $span * 100, 2 ) ); ?>%"></span></span>
							<span class="sr"><?php echo esc_html( $role['dates'] ); ?></span>
						</button>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="roles" aria-live="polite">
			<?php foreach ( $roles as $role ) : ?>
				<article class="role<?php echo $shown === $role['id'] ? ' is-on' : ''; ?>" data-role-detail="<?php echo (int) $role['id']; ?>">
					<p class="role__dates"><?php echo esc_html( $role['dates'] . ( $role['length'] ? ', ' . $role['length'] : '' ) ); ?></p>
					<h3><?php echo esc_html( $role['name'] ); ?></h3>
					<p class="role__title"><?php echo esc_html( $role['title'] ); ?></p>
					<?php if ( $role['result'] ) : ?><p class="role__result"><?php echo esc_html( $role['result'] ); ?></p><?php endif; ?>
					<?php if ( $role['text'] ) : ?><p><?php echo esc_html( $role['text'] ); ?></p><?php endif; ?>
					<?php if ( $role['skills'] ) : ?><p class="role__skills"><?php echo esc_html( implode( ', ', $role['skills'] ) ); ?></p><?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
