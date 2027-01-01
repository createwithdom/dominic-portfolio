<?php defined( 'ABSPATH' ) || exit; ?>
<section class="hero wrap">
	<div class="hero__words">
		<h1 class="hero__title">
			<span class="line line--red"><span><?php echo esc_html( dominic_setting( 'hero_red' ) ); ?></span></span>
			<span class="line line--blue"><span><?php echo esc_html( dominic_setting( 'hero_blue' ) ); ?></span></span>
		</h1>
		<p class="hero__text"><?php echo esc_html( dominic_setting( 'hero_text' ) ); ?></p>
		<div class="hero__actions">
			<a class="button" href="#contact"><span><?php esc_html_e( 'Tell me about your project', 'dominic-otieno' ); ?></span></a>
			<a class="text-link" href="#work"><?php esc_html_e( 'See selected work', 'dominic-otieno' ); ?></a>
		</div>
	</div>
	<div class="hero__mark">
		<div class="hero__stem"></div>
		<div class="hero__photo"><?php dominic_portrait(); ?></div>
	</div>
</section>
