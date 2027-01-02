<?php
/** The switch that re-focuses the whole page. Each choice is a real link, so it can be shared and works without JavaScript. */
defined( 'ABSPATH' ) || exit;
$lens = dominic_lens();
?>
<nav class="lens" aria-label="<?php esc_attr_e( 'Choose what to focus on', 'dominic-otieno' ); ?>">
	<span class="lens__label"><?php echo esc_html( dominic_is_available() ? __( 'I’m hiring for', 'dominic-otieno' ) : __( 'Show me', 'dominic-otieno' ) ); ?></span>
	<ul>
		<?php foreach ( array( 'all' => __( 'Everything', 'dominic-otieno' ) ) + dominic_groups() as $key => $label ) : ?>
			<li><a href="<?php echo esc_url( 'all' === $key ? home_url( '/' ) : home_url( "/?for=$key" ) ); ?>" data-lens="<?php echo esc_attr( $key ); ?>"<?php echo $key === $lens ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<p class="sr" role="status" id="lens-status"></p>
</nav>
