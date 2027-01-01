<?php
/**
 * The contact form. Each message is saved in the dashboard first and then emailed,
 * so nothing is lost if the email fails.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'contact_message', array(
		'labels'          => array( 'name' => 'Messages', 'singular_name' => 'Message', 'edit_item' => 'Message', 'not_found' => 'No messages yet.' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 22,
		'supports'        => array( 'title', 'editor' ),
		// Only administrators can read messages, and nobody can add one by hand.
		'map_meta_cap'    => false,
		'capabilities'    => array_fill_keys( array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts' ), 'manage_options' ) + array( 'create_posts' => 'do_not_allow' ),
	) );
} );

add_filter( 'manage_contact_message_posts_columns', function ( array $columns ): array {
	return array( 'cb' => $columns['cb'], 'title' => 'From', 'sender' => 'Email', 'emailed' => 'Emailed to you', 'date' => $columns['date'] );
} );
add_action( 'manage_contact_message_posts_custom_column', function ( string $column, int $post_id ) {
	if ( 'sender' === $column ) {
		$email = (string) get_post_meta( $post_id, 'sender_email', true );
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	} elseif ( 'emailed' === $column ) {
		echo get_post_meta( $post_id, 'emailed', true ) ? 'Yes' : 'No, read it here';
	}
}, 10, 2 );

function dominic_contact_notices(): array {
	return array(
		'sent'    => 'Thank you. Your message has been sent, and I’ll reply by email.',
		'missing' => 'Please fill in your name, a valid email address and a message.',
		'expired' => 'This page was open for too long. Your message is still here, so please send it again.',
		'busy'    => 'You’ve sent several messages already. Please try again in an hour, or email me directly.',
		'failed'  => 'Your message couldn’t be sent. Please email or WhatsApp me instead.',
	);
}

function dominic_contact_redirect( string $result, array $values = array() ): never {
	$arguments = array( 'message' => $result );
	if ( $values ) {
		// Keep what the visitor typed for ten minutes, so an error never costs them their message.
		$arguments['draft'] = wp_generate_password( 20, false );
		set_transient( 'dominic_draft_' . $arguments['draft'], $values, 10 * MINUTE_IN_SECONDS );
	}
	nocache_headers();
	wp_safe_redirect( add_query_arg( $arguments, home_url( '/' ) ) . '#contact' );
	exit;
}

function dominic_contact_draft(): array {
	$empty = array( 'name' => '', 'email' => '', 'message' => '' );
	$key   = isset( $_GET['draft'] ) && is_string( $_GET['draft'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['draft'] ) ) : ''; // phpcs:ignore WordPress.Security -- read only, letters and digits only.
	$draft = $key ? get_transient( "dominic_draft_$key" ) : false;
	return is_array( $draft ) ? $draft + $empty : $empty;
}

function dominic_handle_contact(): never {
	$field  = static fn( string $key ): string => isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security -- each value is cleaned below and the nonce is checked below.
	$values = array(
		'name'    => mb_substr( sanitize_text_field( $field( 'sender_name' ) ), 0, 100 ),
		'email'   => sanitize_email( $field( 'sender_email' ) ),
		'message' => mb_substr( sanitize_textarea_field( $field( 'sender_message' ) ), 0, 5000 ),
	);

	// Spam checks: a hidden field that people never see, and a form filled in faster than anyone can type.
	$started = absint( $field( 'started' ) );
	if ( '' !== $field( 'company_site' ) || ( $started && time() - $started < 3 ) ) {
		dominic_contact_redirect( 'sent' ); // Bots get no hint that they were caught.
	}
	if ( ! wp_verify_nonce( sanitize_text_field( $field( 'contact_nonce' ) ), 'dominic_contact' ) ) {
		dominic_contact_redirect( 'expired', $values );
	}
	if ( '' === $values['name'] || ! is_email( $values['email'] ) || '' === trim( $values['message'] ) ) {
		dominic_contact_redirect( 'missing', $values );
	}

	// Five messages an hour from one address. The address is stored only as a one-way hash.
	$address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$limit   = 'dominic_limit_' . substr( wp_hash( $address ), 0, 20 );
	$count   = (int) get_transient( $limit );
	if ( $count >= 5 ) {
		dominic_contact_redirect( 'busy', $values );
	}
	set_transient( $limit, $count + 1, HOUR_IN_SECONDS );

	$id = wp_insert_post( wp_slash( array(
		'post_type'    => 'contact_message',
		'post_status'  => 'private',
		'post_title'   => $values['name'],
		'post_content' => $values['message'],
		'meta_input'   => array( 'sender_email' => $values['email'] ),
	) ) );

	$emailed = wp_mail(
		dominic_setting( 'email' ),
		sprintf( 'Website message from %s', $values['name'] ),
		"Name: {$values['name']}\nEmail: {$values['email']}\n\n{$values['message']}\n",
		array( 'Reply-To: ' . $values['email'] )
	);
	if ( $id && $emailed ) {
		update_post_meta( $id, 'emailed', 1 );
	}
	dominic_contact_redirect( $id || $emailed ? 'sent' : 'failed', $id || $emailed ? array() : $values );
}
add_action( 'admin_post_nopriv_dominic_contact', 'dominic_handle_contact' );
add_action( 'admin_post_dominic_contact', 'dominic_handle_contact' );
