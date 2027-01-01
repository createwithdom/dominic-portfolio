<?php
defined( 'ABSPATH' ) || exit;
$roles = dominic_items( 'role' );
?>
<section class="experience wrap" id="experience">
	<div class="experience__about" data-reveal>
		<h2><?php echo esc_html( dominic_setting( 'about_title' ) ); ?></h2>
		<?php echo wp_kses_post( wpautop( esc_html( dominic_setting( 'about_text' ) ) ) ); ?>
		<?php if ( dominic_setting( 'linkedin' ) ) : ?>
			<a class="text-link" href="<?php echo esc_url( dominic_setting( 'linkedin' ) ); ?>"><?php esc_html_e( 'See my LinkedIn profile', 'dominic-otieno' ); ?></a>
		<?php endif; ?>
	</div>
	<?php if ( $roles ) : ?>
		<ul class="roles">
			<?php foreach ( $roles as $role ) : ?>
				<li class="role" data-reveal="line">
					<span class="role__dates"><?php echo esc_html( get_post_meta( $role->ID, 'role_dates', true ) ); ?></span>
					<span class="role__words">
						<strong><?php echo esc_html( get_the_title( $role ) ); ?></strong>
						<?php echo esc_html( get_post_meta( $role->ID, 'role_title', true ) ); ?>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
