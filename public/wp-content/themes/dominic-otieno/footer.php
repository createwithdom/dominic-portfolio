<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="site-footer">
	<div class="wrap site-footer__row">
		<p class="site-footer__name">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/mark.svg' ) ); ?>" alt="" width="44" height="44" loading="lazy">
			&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>
		</p>
		<nav aria-label="<?php esc_attr_e( 'Social', 'dominic-otieno' ); ?>">
			<ul class="site-footer__links">
				<?php
				foreach ( array( 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'x' => 'X' ) as $key => $label ) {
					if ( dominic_setting( $key ) ) {
						printf( '<li><a href="%s" rel="me">%s</a></li>', esc_url( dominic_setting( $key ) ), esc_html( $label ) );
					}
				}
				?>
			</ul>
		</nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
