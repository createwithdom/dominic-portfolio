<?php
/**
 * Projects, services and experience: the content you edit from the dashboard.
 */
defined( 'ABSPATH' ) || exit;

function dominic_labels( string $one, string $many ): array {
	return array(
		'name'          => $many,
		'singular_name' => $one,
		'add_new_item'  => "Add $one",
		'edit_item'     => "Edit $one",
		'new_item'      => "New $one",
		'view_item'     => "View $one",
		'search_items'  => "Search $many",
		'not_found'     => "Nothing here yet.",
		'all_items'     => "All $many",
		'menu_name'     => $many,
	);
}

function dominic_register_content_types(): void {
	register_post_type( 'project', array(
		'labels'        => dominic_labels( 'Project', 'Projects' ),
		'public'        => true,
		'has_archive'   => 'work',
		'rewrite'       => array( 'slug' => 'work', 'with_front' => false ),
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 20,
		'show_in_rest'  => true,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
	) );

	// Services and experience appear only on the homepage, so they get no page of their own.
	$homepage_only = array(
		'public'        => false,
		'show_ui'       => true,
		'menu_position' => 21,
		'supports'      => array( 'title', 'page-attributes', 'revisions' ),
	);
	register_post_type( 'service', array(
		'labels'    => dominic_labels( 'Service', 'Services' ),
		'menu_icon' => 'dashicons-hammer',
		'supports'  => array( 'title', 'excerpt', 'page-attributes', 'revisions' ),
	) + $homepage_only );
	register_post_type( 'role', array(
		'labels'    => dominic_labels( 'Experience', 'Experience' ),
		'menu_icon' => 'dashicons-businessperson',
	) + $homepage_only );
}
add_action( 'init', 'dominic_register_content_types' );

/** The extra fields each content type has. */
function dominic_fields(): array {
	return array(
		'project' => array(
			'project_role'   => array( 'My role', 'text', 'For example: Marketing strategist and copywriter' ),
			'project_skills' => array( 'Skills and tools used', 'text', 'For example: Graphic design, SEO' ),
			'project_url'    => array( 'Link to the live project', 'url', 'Leave empty if there is no public link' ),
		),
		'service' => array(
			'service_half' => array( 'Which half does this belong to?', 'select', '', array( 'marketing' => 'The marketing half (red)', 'technical' => 'The technical half (blue)' ) ),
		),
		'role'    => array(
			'role_title' => array( 'Job title or qualification', 'text', 'The title above is the company or school' ),
			'role_dates' => array( 'Dates', 'text', 'For example: 2022 – present' ),
		),
	);
}

add_action( 'add_meta_boxes', function () {
	foreach ( dominic_fields() as $type => $fields ) {
		add_meta_box( 'dominic-details', 'Details', 'dominic_render_fields', $type, 'normal', 'high' );
	}
} );

function dominic_render_fields( WP_Post $post ): void {
	wp_nonce_field( 'dominic_save_fields', 'dominic_fields_nonce' );
	foreach ( dominic_fields()[ $post->post_type ] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $field[0] ) );
		if ( 'select' === $field[1] ) {
			printf( '<select id="%1$s" name="%1$s">', esc_attr( $key ) );
			foreach ( $field[3] as $option => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $label ) );
			}
			echo '</select>';
		} else {
			printf( '<input class="widefat" id="%1$s" name="%1$s" type="%2$s" value="%3$s">', esc_attr( $key ), esc_attr( $field[1] ), esc_attr( $value ) );
		}
		if ( $field[2] ) {
			printf( '<br><span class="description">%s</span>', esc_html( $field[2] ) );
		}
		echo '</p>';
	}
	echo '<p class="description">To change the display order, use the Order number under Page Attributes. Lower numbers come first.</p>';
}

add_action( 'save_post', function ( int $post_id, WP_Post $post ) {
	$fields = dominic_fields()[ $post->post_type ] ?? null;
	$nonce  = isset( $_POST['dominic_fields_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['dominic_fields_nonce'] ) ) : '';
	if ( ! $fields
		|| ! wp_verify_nonce( $nonce, 'dominic_save_fields' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( $fields as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned on the next line.
		$value = 'url' === $field[1] ? esc_url_raw( $raw, array( 'http', 'https' ) ) : sanitize_text_field( $raw );
		if ( 'select' === $field[1] && ! isset( $field[3][ $value ] ) ) {
			continue;
		}
		update_post_meta( $post_id, $key, $value );
	}
}, 10, 2 );

// List projects, services and experience in their chosen order in the dashboard and on /work/.
add_action( 'pre_get_posts', function ( WP_Query $query ) {
	if ( ! $query->is_main_query() || $query->get( 'orderby' ) ) {
		return;
	}
	if ( in_array( $query->get( 'post_type' ), array( 'project', 'service', 'role' ), true ) && ( is_admin() || $query->is_post_type_archive( 'project' ) ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
} );
