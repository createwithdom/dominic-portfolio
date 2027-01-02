<?php
defined( 'ABSPATH' ) || exit;
$tools        = dominic_rows( dominic_setting( 'tools' ), 2 );
$certificates = dominic_rows( dominic_setting( 'certificates' ), 2 );
?>
<section id="about" class="about">
	<div class="panel about__words" data-reveal>
		<h2><?php echo esc_html( dominic_setting( 'about_title' ) ); ?></h2>
		<?php echo wp_kses_post( wpautop( esc_html( dominic_setting( 'about_text' ) ) ) ); ?>
	</div>
	<?php if ( $certificates ) : ?>
		<div class="panel" data-reveal>
			<h2><?php esc_html_e( 'Courses and certificates', 'dominic-otieno' ); ?></h2>
			<ul class="certificates">
				<?php foreach ( $certificates as $certificate ) : ?>
					<li><strong><?php echo esc_html( $certificate[0] ); ?></strong><span><?php echo esc_html( $certificate[1] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
	<?php if ( $tools ) : ?>
		<div class="panel about__tools" data-reveal>
			<h2><?php esc_html_e( 'Tools and stack', 'dominic-otieno' ); ?></h2>
			<dl>
				<?php foreach ( $tools as $group ) : ?>
					<div><dt><?php echo esc_html( $group[0] ); ?></dt><dd><?php echo esc_html( $group[1] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	<?php endif; ?>
</section>
