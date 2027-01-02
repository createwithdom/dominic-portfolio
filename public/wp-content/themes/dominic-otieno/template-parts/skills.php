<?php
defined( 'ABSPATH' ) || exit;
$skills = dominic_skills();
if ( ! $skills ) {
	return;
}
$most   = max( array_map( fn( $skill ) => count( $skill['used'] ), $skills ) );
$lens   = dominic_lens();
$chosen = current( array_filter( $skills, fn( $skill ) => 'all' === $lens || $skill['group'] === $lens ) );
$data   = array_column( array_map( fn( $skill ) => array( 'id' => $skill['id'], 'name' => $skill['name'], 'used' => array_values( $skill['used'] ) ), $skills ), null, 'id' );
?>
<section id="skills" class="panel skills">
	<div class="panel__head">
		<h2><?php esc_html_e( 'Skills, with proof', 'dominic-otieno' ); ?></h2>
		<p><?php esc_html_e( 'The number is how many jobs and projects I’ve used each skill on. Choose one to see where.', 'dominic-otieno' ); ?></p>
	</div>
	<div class="skills__row">
		<?php foreach ( dominic_groups() as $group => $label ) : ?>
			<div class="skills__group skills__group--<?php echo esc_attr( $group ); ?>" data-groups="<?php echo esc_attr( $group ); ?>" data-reveal="bars"<?php echo dominic_hidden( array( $group ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
				<h3><?php echo esc_html( $label ); ?></h3>
				<ul>
					<?php foreach ( array_filter( $skills, fn( $skill ) => $skill['group'] === $group ) as $skill ) : ?>
						<li><button type="button" data-skill="<?php echo (int) $skill['id']; ?>" aria-pressed="<?php echo $chosen && $chosen['id'] === $skill['id'] ? 'true' : 'false'; ?>">
							<span><?php echo esc_html( $skill['name'] ); ?></span> <b><?php echo count( $skill['used'] ); ?></b>
							<i style="width: <?php echo esc_attr( round( count( $skill['used'] ) / $most * 100 ) ); ?>%"></i>
						</button></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
		<?php if ( $chosen ) : ?>
			<div class="proof" id="proof" aria-live="polite">
				<h3><?php echo esc_html( $chosen['name'] ); ?></h3>
				<ul>
					<?php foreach ( $chosen['used'] as $use ) : ?>
						<li><?php if ( $use['url'] ) : ?><a href="<?php echo esc_url( $use['url'] ); ?>"><?php echo esc_html( $use['name'] ); ?></a><?php else : ?><strong><?php echo esc_html( $use['name'] ); ?></strong><?php endif; ?><span><?php echo esc_html( $use['note'] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<script type="application/json" id="skill-data"><?php echo wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); // phpcs:ignore WordPress.Security.EscapeOutput -- JSON, with tags encoded. ?></script>
</section>
