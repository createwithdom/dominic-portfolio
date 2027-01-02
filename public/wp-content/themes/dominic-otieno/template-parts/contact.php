<?php
defined( 'ABSPATH' ) || exit;
$notices = dominic_contact_notices();
$result  = isset( $_GET['message'] ) && is_string( $_GET['message'] ) ? sanitize_key( wp_unslash( $_GET['message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- only chooses which notice to show.
$notice  = $notices[ $result ] ?? '';
$draft   = dominic_contact_draft();
$phone   = dominic_setting( 'phone' );
?>
<section class="contact panel" id="contact">
	<div class="contact__row">
		<div class="contact__words">
			<h2><?php echo esc_html( dominic_setting( 'contact_title' ) ); ?></h2>
			<p><?php echo esc_html( dominic_setting( 'contact_text' ) ); ?></p>
			<ul class="contact__links">
				<?php if ( dominic_setting( 'email' ) ) : ?>
					<li><a href="<?php echo esc_url( 'mailto:' . dominic_setting( 'email' ) ); ?>"><?php echo esc_html( dominic_setting( 'email' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $phone ) : ?>
					<li><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( dominic_setting( 'whatsapp' ) ) : ?>
					<li><a href="<?php echo esc_url( dominic_setting( 'whatsapp' ) ); ?>"<?php dominic_new_tab( dominic_setting( 'whatsapp' ) ); ?>><?php esc_html_e( 'Message me on WhatsApp', 'dominic-otieno' ); ?></a></li>
				<?php endif; ?>
			</ul>
			<p><?php echo esc_html( dominic_setting( 'location' ) ); ?></p>
		</div>
		<form class="contact__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( $notice ) : ?>
				<p class="notice<?php echo 'sent' === $result ? '' : ' notice--problem'; ?>" role="<?php echo 'sent' === $result ? 'status' : 'alert'; ?>" tabindex="-1"><?php echo esc_html( $notice ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="dominic_contact">
			<input type="hidden" name="started" value="<?php echo (int) time(); ?>">
			<?php wp_nonce_field( 'dominic_contact', 'contact_nonce', false ); ?>
			<p class="trap" aria-hidden="true"><label for="company-site">Leave this field empty</label><input id="company-site" name="company_site" type="text" tabindex="-1" autocomplete="off"></p>
			<p><label for="sender-name"><?php esc_html_e( 'Your name', 'dominic-otieno' ); ?></label>
			<input id="sender-name" name="sender_name" type="text" autocomplete="name" maxlength="100" required value="<?php echo esc_attr( $draft['name'] ); ?>"></p>
			<p><label for="sender-email"><?php esc_html_e( 'Your email', 'dominic-otieno' ); ?></label>
			<input id="sender-email" name="sender_email" type="email" autocomplete="email" required value="<?php echo esc_attr( $draft['email'] ); ?>"></p>
			<p><label for="sender-message"><?php esc_html_e( 'What do you need?', 'dominic-otieno' ); ?></label>
			<textarea id="sender-message" name="sender_message" rows="5" maxlength="5000" required><?php echo esc_textarea( $draft['message'] ); ?></textarea></p>
			<button class="button button--red" type="submit"><span><?php esc_html_e( 'Send message', 'dominic-otieno' ); ?></span></button>
		</form>
	</div>
</section>
