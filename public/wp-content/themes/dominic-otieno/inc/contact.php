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

/** The three reasons to write. "employ" is offered only while you're available. */
function dominic_contact_types(): array {
	$types = array(
		'employ'  => array( 'Employ me', 'A full-time or contract role', 'Job opportunity' ),
		'project' => array( 'Hire me for a project', 'A campaign, website or fix', 'Project request' ),
		'general' => array( 'General inquiry', 'Questions, talks and partnerships', 'General inquiry' ),
	);
	if ( ! dominic_is_available() ) {
		unset( $types['employ'] );
	}
	return $types;
}

/** Extra questions for each type. Name => array( type, label, kind, choices or hint ). */
function dominic_contact_extras(): array {
	return array(
		'company'  => array( 'employ', 'Company', 'text', 'organization' ),
		'position' => array( 'employ', 'Role', 'text', 'off' ),
		'contract' => array( 'employ', 'Type of role', 'select', array( 'Full-time', 'Part-time', 'Contract', 'Internship or trial' ) ),
		'place'    => array( 'employ', 'Where', 'select', array( 'Remote', 'Hybrid', 'On-site in Nairobi', 'On-site elsewhere' ) ),
		'advert'   => array( 'employ', 'Link to the job description (optional)', 'url', 'off' ),
		'needs'    => array( 'project', 'What do you need? Choose any that fit', 'checks', array( 'Marketing campaign', 'SEO and content', 'Social media', 'Website or web app', 'IT support', 'Not sure yet' ) ),
		'budget'   => array( 'project', 'Budget', 'select', array( 'Under KES 50,000', 'KES 50,000 to 150,000', 'KES 150,000 to 500,000', 'Over KES 500,000', 'Not sure yet' ) ),
		'start'    => array( 'project', 'When would you like to start?', 'select', array( 'As soon as possible', 'Within a month', 'In one to three months', 'Just exploring' ) ),
	);
}

add_filter( 'manage_contact_message_posts_columns', function ( array $columns ): array {
	return array( 'cb' => $columns['cb'], 'title' => 'From', 'kind' => 'About', 'sender' => 'Email', 'phone' => 'Phone', 'emailed' => 'Emailed to you', 'date' => $columns['date'] );
} );
add_action( 'manage_contact_message_posts_custom_column', function ( string $column, int $post_id ) {
	if ( 'sender' === $column ) {
		$email = (string) get_post_meta( $post_id, 'sender_email', true );
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	} elseif ( 'phone' === $column ) {
		$phone = (string) get_post_meta( $post_id, 'sender_phone', true );
		printf( '<a href="%s">%s</a>', esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $phone ) ), esc_html( $phone ) );
	} elseif ( 'kind' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, 'kind', true ) );
	} elseif ( 'emailed' === $column ) {
		echo get_post_meta( $post_id, 'emailed', true ) ? 'Yes' : 'No, read it here';
	}
}, 10, 2 );

function dominic_contact_notices(): array {
	return array(
		'sent'    => 'Thank you. Your message has been sent, and I’ll reply by email.',
		'missing' => 'Please fill in your name, a valid email address and a message.',
		'phone'   => 'That phone number looks too short. Please check it, or leave it empty. Everything else you typed is still here.',
		'consent' => 'Please tick the box to let me store your details, so I can reply. Everything you typed is still here.',
		'answer'  => 'That answer wasn’t right. Here’s a new question, and everything else you typed is still here.',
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
	$empty = array( 'name' => '', 'email' => '', 'phone' => '', 'message' => '', 'type' => '', 'needs' => array() ) + array_fill_keys( array_keys( dominic_contact_extras() ), '' );
	$key   = isset( $_GET['draft'] ) && is_string( $_GET['draft'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', wp_unslash( $_GET['draft'] ) ) : ''; // phpcs:ignore WordPress.Security -- read only, letters and digits only.
	$draft = $key ? get_transient( "dominic_draft_$key" ) : false;
	return is_array( $draft ) ? $draft + $empty : $empty;
}

function dominic_handle_contact(): never {
	$field  = static fn( string $key ): string => isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security -- each value is cleaned below and the nonce is checked below.
	$values = array(
		'name'    => mb_substr( sanitize_text_field( $field( 'sender_name' ) ), 0, 100 ),
		'email'   => sanitize_email( $field( 'sender_email' ) ),
		'phone'   => mb_substr( trim( preg_replace( '/[^0-9+() -]/', '', $field( 'sender_phone' ) ) ), 0, 30 ),
		'message' => mb_substr( sanitize_textarea_field( $field( 'sender_message' ) ), 0, 5000 ),
		'type'    => isset( dominic_contact_types()[ $field( 'type' ) ] ) ? $field( 'type' ) : 'general',
	);
	$details = array();
	foreach ( dominic_contact_extras() as $key => $extra ) {
		if ( $extra[0] !== $values['type'] ) {
			continue;
		}
		if ( 'checks' === $extra[2] ) {
			$chosen         = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? array_map( 'strval', array_filter( wp_unslash( $_POST[ $key ] ), 'is_scalar' ) ) : array(); // phpcs:ignore WordPress.Security -- only values from our own list are kept, and the nonce is checked below.
			$values[ $key ] = array_values( array_intersect( $extra[3], $chosen ) );
			$text           = implode( ', ', $values[ $key ] );
		} elseif ( 'select' === $extra[2] ) {
			$values[ $key ] = in_array( $field( $key ), $extra[3], true ) ? $field( $key ) : '';
			$text           = $values[ $key ];
		} else {
			$values[ $key ] = 'url' === $extra[2] ? esc_url_raw( $field( $key ), array( 'http', 'https' ) ) : mb_substr( sanitize_text_field( $field( $key ) ), 0, 150 );
			$text           = $values[ $key ];
		}
		if ( '' !== $text ) {
			$details[] = preg_replace( '/( \(optional\)|\?.*)$/', '', $extra[1] ) . ': ' . $text;
		}
	}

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
	if ( '' !== trim( $field( 'sender_phone' ) ) && strlen( preg_replace( '/\D/', '', $values['phone'] ) ) < 7 ) {
		dominic_contact_redirect( 'phone', $values );
	}
	if ( '1' !== $field( 'consent' ) ) {
		dominic_contact_redirect( 'consent', $values );
	}
	if ( ! dominic_check_answer( $field( 'question' ), $field( 'answer' ) ) ) {
		dominic_contact_redirect( 'answer', $values );
	}

	// Five messages an hour from one address. The address is stored only as a one-way hash.
	$address = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$limit   = 'dominic_limit_' . substr( wp_hash( $address ), 0, 20 );
	$count   = (int) get_transient( $limit );
	if ( $count >= 5 ) {
		dominic_contact_redirect( 'busy', $values );
	}
	set_transient( $limit, $count + 1, HOUR_IN_SECONDS );

	$kind = dominic_contact_types()[ $values['type'] ][2];
	$body = ( $details ? implode( "\n", $details ) . "\n\n" : '' ) . $values['message'];
	$id   = wp_insert_post( wp_slash( array(
		'post_type'    => 'contact_message',
		'post_status'  => 'private',
		'post_title'   => $values['name'],
		'post_content' => $body,
		'meta_input'   => array( 'sender_email' => $values['email'], 'sender_phone' => $values['phone'], 'kind' => $kind, 'consent' => current_time( 'mysql', true ) . ' UTC' ),
	) ) );

	$emailed = wp_mail(
		dominic_setting( 'email' ),
		sprintf( '%s from %s', $kind, $values['name'] ),
		"Name: {$values['name']}\nEmail: {$values['email']}\n" . ( $values['phone'] ? "Phone: {$values['phone']}\n" : '' ) . "$body\n",
		array( 'Reply-To: ' . $values['email'] )
	);
	if ( $id && $emailed ) {
		update_post_meta( $id, 'emailed', 1 );
	}
	dominic_contact_redirect( $id || $emailed ? 'sent' : 'failed', $id || $emailed ? array() : $values );
}
add_action( 'admin_post_nopriv_dominic_contact', 'dominic_handle_contact' );
add_action( 'admin_post_dominic_contact', 'dominic_handle_contact' );
