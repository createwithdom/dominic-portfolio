<?php
defined( 'ABSPATH' ) || exit;
$halves = array( 'marketing' => array(), 'technical' => array() );
foreach ( dominic_items( 'service' ) as $service ) {
	$half              = 'technical' === get_post_meta( $service->ID, 'service_half', true ) ? 'technical' : 'marketing';
	$halves[ $half ][] = $service;
}
$halves = array_filter( $halves );
if ( ! $halves ) {
	return;
}
$titles = array( 'marketing' => __( 'The marketing half', 'dominic-otieno' ), 'technical' => __( 'The technical half', 'dominic-otieno' ) );
?>
<section class="services" id="services" aria-label="<?php esc_attr_e( 'Services', 'dominic-otieno' ); ?>">
	<?php foreach ( $halves as $half => $services ) : ?>
		<div class="half half--<?php echo esc_attr( $half ); ?>" data-reveal="join">
			<h2><?php echo esc_html( $titles[ $half ] ); ?></h2>
			<?php foreach ( $services as $service ) : ?>
				<div class="service">
					<h3><?php echo esc_html( get_the_title( $service ) ); ?></h3>
					<p><?php echo esc_html( $service->post_excerpt ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endforeach; ?>
</section>
