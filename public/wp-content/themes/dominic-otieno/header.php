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
<header class="site-header">
	<div class="wrap site-header__row">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/mark.svg' ) ); ?>" alt="" width="48" height="48">
			<?php bloginfo( 'name' ); ?>
		</a>
		<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'dominic-otieno' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'depth' => 1, 'fallback_cb' => 'dominic_default_menu' ) ); ?>
		</nav>
	</div>
</header>
<main id="main" tabindex="-1">
