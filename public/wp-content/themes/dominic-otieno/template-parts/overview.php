<?php
defined( 'ABSPATH' ) || exit;
$lens    = dominic_lens();
$numbers = dominic_rows( dominic_setting( 'numbers' ), 3 );
$markets = dominic_rows( dominic_setting( 'markets' ), 3 );
$scores  = dominic_rows( dominic_setting( 'site_scores' ), 2 );
$map     = json_decode( (string) file_get_contents( get_theme_file_path( 'assets/img/map.json' ) ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- a local theme file.
?>
<section id="overview" class="board" aria-label="<?php esc_attr_e( 'Overview', 'dominic-otieno' ); ?>">
	<div class="intro">
		<h1>
			<span data-view="all"<?php echo 'all' === $lens ? '' : ' hidden'; ?>>
				<span class="line line--red"><span><?php echo esc_html( dominic_setting( 'hero_red' ) ); ?></span></span>
				<span class="line line--blue"><span><?php echo esc_html( dominic_setting( 'hero_blue' ) ); ?></span></span>
			</span>
			<?php foreach ( dominic_groups() as $key => $label ) : ?>
				<span class="intro__title--<?php echo esc_attr( $key ); ?>" data-view="<?php echo esc_attr( $key ); ?>"<?php echo $key === $lens ? '' : ' hidden'; ?>><?php echo esc_html( dominic_setting( "title_$key" ) ); ?></span>
			<?php endforeach; ?>
		</h1>
		<?php foreach ( array_merge( array( 'all' ), array_keys( dominic_groups() ) ) as $key ) : ?>
			<p class="intro__text" data-view="<?php echo esc_attr( $key ); ?>"<?php echo $key === $lens ? '' : ' hidden'; ?>><?php echo esc_html( dominic_setting( "intro_$key" ) ); ?></p>
		<?php endforeach; ?>
		<div class="intro__actions">
			<a class="button" href="#contact"><span><?php esc_html_e( 'Get in touch', 'dominic-otieno' ); ?></span></a>
			<a class="button button--line" href="<?php echo esc_url( dominic_pdf_url() ); ?>" download><span><?php esc_html_e( 'Download as PDF', 'dominic-otieno' ); ?></span></a>
		</div>
	</div>
	<div class="portrait">
		<div class="portrait__stem"></div>
		<div class="portrait__photo"><?php dominic_portrait(); ?></div>
	</div>

	<dl class="numbers">
		<?php
		foreach ( $numbers as $row ) :
			$groups = isset( dominic_groups()[ $row[2] ] ) ? $row[2] : 'marketing';
			$parts  = preg_match( '/^([\d.,+%]+) (.+)$/', $row[0], $m ) ? array( $m[1], $m[2] ) : array( $row[0] );
			?>
			<div class="number number--<?php echo esc_attr( $groups ); ?>">
				<dt><?php echo esc_html( $row[1] ); ?></dt>
				<dd><?php echo esc_html( $parts[0] ); ?><?php if ( isset( $parts[1] ) ) : ?> <span><?php echo esc_html( $parts[1] ); ?></span><?php endif; ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>

	<div class="board__main">
	<?php if ( $markets && $map ) : ?>
		<div class="panel markets" data-reveal>
			<div>
				<h2><?php esc_html_e( 'Markets I’ve worked in', 'dominic-otieno' ); ?></h2>
				<ul>
					<?php foreach ( $markets as $i => $market ) : ?>
						<li><button type="button" data-market="<?php echo esc_attr( $market[0] ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><?php echo esc_html( $market[1] ); ?></button>
						<?php if ( $market[2] ) : ?><p><?php echo esc_html( $market[2] ); ?></p><?php endif; ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<svg class="map" viewBox="0 0 <?php echo (int) $map['w']; ?> <?php echo (int) $map['h']; ?>" aria-hidden="true">
				<path class="map__land" d="<?php echo esc_attr( $map['land'] ); ?>"/>
				<?php
				foreach ( $markets as $i => $market ) :
					$place = $map['places'][ $market[0] ] ?? null;
					if ( ! $place ) {
						continue;
					}
					?>
					<g class="map__place<?php echo 0 === $i ? ' is-on' : ''; ?>" data-place="<?php echo esc_attr( $market[0] ); ?>">
						<path d="<?php echo esc_attr( $place['d'] ); ?>"/>
						<circle cx="<?php echo (float) $place['pin'][0]; ?>" cy="<?php echo (float) $place['pin'][1]; ?>" r="13"/>
					</g>
				<?php endforeach; ?>
			</svg>
		</div>
	<?php endif; ?>
		<?php if ( $scores ) : ?>
			<div class="panel scores" data-reveal>
				<h2><?php esc_html_e( 'This website, tested', 'dominic-otieno' ); ?></h2>
				<ul>
					<?php foreach ( $scores as $score ) : ?>
						<li>
							<svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="28"/><circle class="scores__arc" cx="32" cy="32" r="28" pathLength="100" stroke-dasharray="<?php echo (int) min( 100, max( 0, (int) $score[0] ) ); ?> 100"/></svg>
							<strong><?php echo esc_html( $score[0] ); ?></strong>
							<span><?php echo esc_html( $score[1] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<p><?php echo esc_html( dominic_setting( 'site_scores_note' ) ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<div class="board__side">
		<div class="panel offers" data-reveal>
			<h2><?php esc_html_e( 'What I can take on', 'dominic-otieno' ); ?></h2>
			<?php
			foreach ( dominic_groups() as $group => $label ) :
				$services = array_filter( dominic_items( 'service' ), fn( $post ) => get_post_meta( $post->ID, 'service_group', true ) === $group );
				if ( ! $services ) {
					continue;
				}
				?>
				<details class="offer offer--<?php echo esc_attr( $group ); ?>" data-groups="<?php echo esc_attr( $group ); ?>"<?php echo $group === $lens || ( 'all' === $lens && 'marketing' === $group ) ? ' open' : ''; ?><?php echo dominic_hidden( array( $group ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					<summary><?php echo esc_html( $label ); ?></summary>
					<dl>
						<?php foreach ( $services as $service ) : ?>
							<div><dt><?php echo esc_html( get_the_title( $service ) ); ?></dt><dd><?php echo esc_html( $service->post_excerpt ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
