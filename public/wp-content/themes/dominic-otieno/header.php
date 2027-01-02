<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'dominic-otieno' ); ?></a>
<div class="pattern" aria-hidden="true"></div>
<header class="side">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/mark.svg' ) ); ?>" alt="" width="44" height="44">
		<?php bloginfo( 'name' ); ?>
	</a>
	<button class="side__menu" type="button" aria-expanded="false" aria-controls="side-body" aria-label="<?php esc_attr_e( 'Menu', 'dominic-otieno' ); ?>"><?php dominic_icon( 'menu' ); ?></button>
	<div class="side__body" id="side-body">
		<nav class="side__nav" aria-label="<?php esc_attr_e( 'Main', 'dominic-otieno' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'dominic_default_menu' ) ); ?>
		</nav>
		<div class="side__tools">
			<a class="tool" href="<?php echo esc_url( dominic_pdf_url() ); ?>" download><?php dominic_icon( 'download' ); ?><?php esc_html_e( 'Portfolio PDF', 'dominic-otieno' ); ?></a>
			<button class="tool theme-toggle" type="button" aria-pressed="false"><?php dominic_icon( 'moon' ); ?><?php dominic_icon( 'sun' ); ?><?php esc_html_e( 'Dark mode', 'dominic-otieno' ); ?></button>
			<?php foreach ( array( 'linkedin' => 'LinkedIn', 'github' => 'GitHub' ) as $key => $label ) : ?>
				<?php if ( dominic_setting( $key ) ) : ?>
					<a class="tool" href="<?php echo esc_url( dominic_setting( $key ) ); ?>"<?php dominic_new_tab( dominic_setting( $key ) ); ?>><?php dominic_icon( 'out' ); ?><?php echo esc_html( $label ); ?></a>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</header>
<div class="stage">
<main id="main" tabindex="-1">
