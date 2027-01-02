<?php
/**
 * Sends email through a real mailbox when wp-config.php has its details. Many hosts switch off
 * PHP's own mail function, and email sent without a login often lands in spam.
 *
 * Add to wp-config.php on the live site, never to this file or to GitHub:
 *   define( 'DOMINIC_SMTP_HOST', 'mail.dominic.co.ke' );
 *   define( 'DOMINIC_SMTP_USER', 'hello@dominic.co.ke' );
 *   define( 'DOMINIC_SMTP_PASS', 'the mailbox password' );
 */
defined( 'ABSPATH' ) || exit;

if ( defined( 'DOMINIC_SMTP_HOST' ) && defined( 'DOMINIC_SMTP_USER' ) && defined( 'DOMINIC_SMTP_PASS' ) ) {
	add_action( 'phpmailer_init', function ( $mailer ) {
		$port = defined( 'DOMINIC_SMTP_PORT' ) ? (int) DOMINIC_SMTP_PORT : 465;
		$mailer->isSMTP();
		$mailer->Host       = DOMINIC_SMTP_HOST; // phpcs:disable WordPress.NamingConventions.ValidVariableName -- PHPMailer's own names.
		$mailer->Port       = $port;
		$mailer->SMTPAuth   = true;
		$mailer->SMTPSecure = 465 === $port ? 'ssl' : 'tls';
		$mailer->Username   = DOMINIC_SMTP_USER;
		$mailer->Password   = DOMINIC_SMTP_PASS;
		$mailer->Timeout    = 15; // phpcs:enable
	} );
	add_filter( 'wp_mail_from', fn() => DOMINIC_SMTP_USER );
	add_filter( 'wp_mail_from_name', fn() => get_bloginfo( 'name' ) . ' website' );
}
