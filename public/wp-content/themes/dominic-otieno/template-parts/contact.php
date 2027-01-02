<?php
defined( 'ABSPATH' ) || exit;
$notices  = dominic_contact_notices();
$result   = isset( $_GET['message'] ) && is_string( $_GET['message'] ) ? sanitize_key( wp_unslash( $_GET['message'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- only chooses which notice to show.
$notice   = $notices[ $result ] ?? '';
$draft    = dominic_contact_draft();
$types    = dominic_contact_types();
$type     = isset( $types[ $draft['type'] ] ) ? $draft['type'] : array_key_first( $types );
$extras   = dominic_contact_extras();
$question = dominic_new_question();
$phone    = dominic_setting( 'phone' );
$privacy  = get_privacy_policy_url();
?>
<section class="contact" id="contact">
	<div class="contact__words">
		<p class="status<?php echo dominic_is_available() ? ' status--open' : ''; ?>"><?php echo esc_html( dominic_is_available() ? __( 'Open to jobs and projects', 'dominic-otieno' ) : __( 'Open to projects', 'dominic-otieno' ) ); ?></p>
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

		<fieldset class="kinds">
			<legend><?php esc_html_e( 'I’d like to', 'dominic-otieno' ); ?></legend>
			<?php foreach ( $types as $key => $labels ) : ?>
				<label class="kind kind--<?php echo esc_attr( $key ); ?>"><input type="radio" name="type" value="<?php echo esc_attr( $key ); ?>"<?php checked( $key, $type ); ?>><span><strong><?php echo esc_html( $labels[0] ); ?></strong> <small><?php echo esc_html( $labels[1] ); ?></small></span></label>
			<?php endforeach; ?>
		</fieldset>

		<div class="fields">
			<p><label for="sender-name"><?php esc_html_e( 'Your name', 'dominic-otieno' ); ?></label>
			<input id="sender-name" name="sender_name" type="text" autocomplete="name" maxlength="100" required value="<?php echo esc_attr( $draft['name'] ); ?>"></p>
			<p><label for="sender-email"><?php esc_html_e( 'Your email', 'dominic-otieno' ); ?></label>
			<input id="sender-email" name="sender_email" type="email" autocomplete="email" required value="<?php echo esc_attr( $draft['email'] ); ?>"></p>
			<p class="wide"><label for="sender-phone"><?php esc_html_e( 'Phone or WhatsApp (optional)', 'dominic-otieno' ); ?></label>
			<input id="sender-phone" name="sender_phone" type="tel" autocomplete="tel" maxlength="30" placeholder="+254 …" value="<?php echo esc_attr( $draft['phone'] ); ?>"></p>
		</div>

		<?php foreach ( array( 'employ', 'project' ) as $group ) : ?>
			<?php if ( isset( $types[ $group ] ) ) : ?>
				<div class="fields only only--<?php echo esc_attr( $group ); ?>">
					<?php
					foreach ( $extras as $key => $extra ) :
						if ( $extra[0] !== $group ) {
							continue;
						}
						if ( 'checks' === $extra[2] ) :
							?>
							<fieldset class="chips wide"><legend><?php echo esc_html( $extra[1] ); ?></legend>
								<?php foreach ( $extra[3] as $choice ) : ?>
									<label><input type="checkbox" name="<?php echo esc_attr( $key ); ?>[]" value="<?php echo esc_attr( $choice ); ?>"<?php checked( in_array( $choice, (array) $draft[ $key ], true ) ); ?>><span><?php echo esc_html( $choice ); ?></span></label>
								<?php endforeach; ?>
							</fieldset>
						<?php elseif ( 'select' === $extra[2] ) : ?>
							<p><label for="f-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $extra[1] ); ?></label>
							<select id="f-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>"><option value=""><?php esc_html_e( 'Choose one', 'dominic-otieno' ); ?></option><?php foreach ( $extra[3] as $choice ) : ?><option<?php selected( $choice, $draft[ $key ] ); ?>><?php echo esc_html( $choice ); ?></option><?php endforeach; ?></select></p>
						<?php else : ?>
							<p<?php echo 'url' === $extra[2] ? ' class="wide"' : ''; ?>><label for="f-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $extra[1] ); ?></label>
							<input id="f-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" type="<?php echo esc_attr( $extra[2] ); ?>" autocomplete="<?php echo esc_attr( $extra[3] ); ?>"<?php echo 'url' === $extra[2] ? ' placeholder="https://"' : ''; ?> value="<?php echo esc_attr( $draft[ $key ] ); ?>"></p>
							<?php
						endif;
					endforeach;
					?>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>

		<p><label for="sender-message"><?php esc_html_e( 'Your message', 'dominic-otieno' ); ?></label>
		<textarea id="sender-message" name="sender_message" rows="5" maxlength="5000" required><?php echo esc_textarea( $draft['message'] ); ?></textarea></p>

		<div class="quiz">
			<p><label for="answer"><?php esc_html_e( 'Quick question, to keep robots out:', 'dominic-otieno' ); ?> <strong id="question-text" aria-live="polite"><?php echo esc_html( $question['text'] ); ?></strong></label>
			<input id="answer" name="answer" type="text" autocomplete="off" autocapitalize="none" required></p>
			<input type="hidden" name="question" id="question-token" value="<?php echo esc_attr( $question['token'] ); ?>">
			<button class="quiz__new" type="button" data-question="<?php echo esc_url( rest_url( 'dominic/v1/question' ) ); ?>" hidden><?php esc_html_e( 'Ask me a different one', 'dominic-otieno' ); ?></button>
		</div>

		<p class="consent"><label><input type="checkbox" name="consent" value="1" required> <span><?php esc_html_e( 'I agree that Dominic can store these details to reply to me.', 'dominic-otieno' ); ?><?php if ( $privacy ) : ?> <a href="<?php echo esc_url( $privacy ); ?>" target="_blank" rel="noopener" aria-describedby="new-tab"><?php esc_html_e( 'How your details are used', 'dominic-otieno' ); ?></a><?php endif; ?></span></label></p>

		<button class="button" type="submit"><span><?php esc_html_e( 'Send message', 'dominic-otieno' ); ?></span></button>
	</form>
</section>
