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
		'supports'  => array( 'title', 'excerpt', 'page-attributes', 'revisions' ),
	) + $homepage_only );

	// One shared list of skills. The dashboard counts where each one is used,
	// so the numbers come from your work and not from a guess.
	register_taxonomy( 'skill', array( 'project', 'role' ), array(
		'labels'            => array( 'name' => 'Skills', 'singular_name' => 'Skill', 'add_new_item' => 'Add skill', 'search_items' => 'Search skills' ),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => false,
	) );
}
add_action( 'init', 'dominic_register_content_types' );

/** The three kinds of work the whole dashboard is organised by. */
function dominic_groups(): array {
	return array( 'marketing' => 'Marketing', 'web' => 'Web development', 'it' => 'IT support' );
}

/** The extra fields each content type has. */
function dominic_fields(): array {
	return array(
		'project' => array(
			'project_groups'  => array( 'Show this project to people hiring for', 'checks', '', dominic_groups() ),
			'project_sample'  => array( 'Sample work', 'checks', '', array( 'sample' => 'This is a sample plan, not client work. It gets a clear label and is left out of skill counts and the PDF.' ) ),
			'project_role'    => array( 'My role', 'text', 'For example: Designer and developer' ),
			'project_skills'  => array( 'Short line under the title', 'text', 'For example: Website for a solar and electronics shop' ),
			'project_numbers' => array( 'Numbers', 'textarea', 'One per line, as: number | what it means. For example: 40% | more enquiries in three months' ),
			'project_url'     => array( 'Link to the live project', 'url', 'Leave empty if there is no public link' ),
			'project_code'    => array( 'Link to the code', 'url', 'For example, a public GitHub repository' ),
		),
		'service' => array(
			'service_group' => array( 'Which kind of work is this?', 'select', '', dominic_groups() ),
		),
		'role'    => array(
			'role_title'  => array( 'Job title or qualification', 'text', 'The title above is the company or school' ),
			'role_start'  => array( 'Started', 'month', '' ),
			'role_end'    => array( 'Ended', 'month', 'Leave empty if this is current' ),
			'role_groups' => array( 'Show this to people hiring for', 'checks', '', dominic_groups() ),
			'role_result' => array( 'Main result', 'text', 'One line, with a number if you have one' ),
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
		} elseif ( 'checks' === $field[1] ) {
			printf( '<input type="hidden" name="%s[]" value="">', esc_attr( $key ) );
			foreach ( $field[3] as $option => $label ) {
				printf( '<label style="margin-right:16px"><input type="checkbox" name="%s[]" value="%s"%s> %s</label>', esc_attr( $key ), esc_attr( $option ), checked( in_array( $option, explode( ',', (string) $value ), true ), true, false ), esc_html( $label ) );
			}
		} elseif ( 'textarea' === $field[1] ) {
			printf( '<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $key ), esc_textarea( $value ) );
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
		if ( 'checks' === $field[1] && isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ) {
			$chosen = array_intersect( array_keys( $field[3] ), array_map( 'sanitize_key', wp_unslash( $_POST[ $key ] ) ) );
			update_post_meta( $post_id, $key, implode( ',', $chosen ) );
			continue;
		}
		if ( ! isset( $_POST[ $key ] ) || ! is_string( $_POST[ $key ] ) ) {
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned on the next line.
		$value = match ( $field[1] ) {
			'url'      => esc_url_raw( $raw, array( 'http', 'https' ) ),
			'textarea' => sanitize_textarea_field( $raw ),
			'month'    => preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $raw ) ? $raw : '',
			default    => sanitize_text_field( $raw ),
		};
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

// Each skill belongs to one kind of work, chosen on the skill's own screen.
function dominic_skill_group_field( $term ): void {
	$value = $term instanceof WP_Term ? get_term_meta( $term->term_id, 'skill_group', true ) : 'marketing';
	echo $term instanceof WP_Term ? '<tr class="form-field"><th scope="row"><label for="skill_group">Kind of work</label></th><td>' : '<div class="form-field"><label for="skill_group">Kind of work</label>';
	echo '<select id="skill_group" name="skill_group">';
	foreach ( dominic_groups() as $group => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $group ), selected( $value, $group, false ), esc_html( $label ) );
	}
	echo '</select>' . ( $term instanceof WP_Term ? '</td></tr>' : '</div>' );
}
add_action( 'skill_add_form_fields', 'dominic_skill_group_field' );
add_action( 'skill_edit_form_fields', 'dominic_skill_group_field' );
function dominic_save_skill_group( int $term_id ): void {
	// WordPress has already checked the nonce and permission for its own term forms.
	$group = isset( $_POST['skill_group'] ) && is_string( $_POST['skill_group'] ) ? sanitize_key( wp_unslash( $_POST['skill_group'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( isset( dominic_groups()[ $group ] ) && current_user_can( 'manage_categories' ) ) {
		update_term_meta( $term_id, 'skill_group', $group );
	}
}
add_action( 'created_skill', 'dominic_save_skill_group' );
add_action( 'edited_skill', 'dominic_save_skill_group' );
