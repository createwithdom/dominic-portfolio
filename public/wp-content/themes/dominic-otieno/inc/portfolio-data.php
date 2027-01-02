<?php
/**
 * Works out what the dashboard shows: years, timeline positions and where each skill is used.
 */
defined( 'ABSPATH' ) || exit;

/** Which view was asked for, for example /?for=web. Lets you send each employer the right link. */
function dominic_lens(): string {
	$lens = isset( $_GET['for'] ) && is_string( $_GET['for'] ) ? sanitize_key( wp_unslash( $_GET['for'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- only chooses a view.
	return isset( dominic_groups()[ $lens ] ) ? $lens : 'all';
}

/** The kinds of work an item belongs to. */
function dominic_item_groups( int $post_id, string $key ): array {
	$groups = array_intersect( explode( ',', (string) get_post_meta( $post_id, $key, true ) ), array_keys( dominic_groups() ) );
	return $groups ? array_values( $groups ) : array( 'marketing' );
}

/** " hidden" when an item doesn't belong to the current view. */
function dominic_hidden( array $groups ): string {
	return 'all' === dominic_lens() || in_array( dominic_lens(), $groups, true ) ? '' : ' hidden';
}

/** "2022-03" as a count of months, so dates can be compared and subtracted. */
function dominic_months( string $month ): int {
	if ( ! preg_match( '/^(\d{4})-(\d{2})$/', $month, $m ) ) {
		$m = array( '', wp_date( 'Y' ), wp_date( 'm' ) );
	}
	return (int) $m[1] * 12 + (int) $m[2] - 1;
}

/** Jobs and education with everything the timeline needs. */
function dominic_roles(): array {
	static $roles = null;
	if ( null !== $roles ) {
		return $roles;
	}
	$roles = array();
	foreach ( dominic_items( 'role' ) as $post ) {
		$start = (string) get_post_meta( $post->ID, 'role_start', true );
		if ( ! $start ) {
			continue;
		}
		$end     = (string) get_post_meta( $post->ID, 'role_end', true );
		$from    = dominic_months( $start );
		$to      = dominic_months( $end ) + 1;
		$length  = max( 1, $to - $from );
		$years   = intdiv( $length, 12 );
		$months  = $length % 12;
		$roles[] = array(
			'id'     => $post->ID,
			'name'   => get_the_title( $post ),
			'title'  => (string) get_post_meta( $post->ID, 'role_title', true ),
			'text'   => $post->post_excerpt,
			'result' => (string) get_post_meta( $post->ID, 'role_result', true ),
			'groups' => dominic_item_groups( $post->ID, 'role_groups' ),
			'from'   => $from,
			'to'     => $to,
			'dates'  => substr( $start, 0, 4 ) === substr( $end, 0, 4 )
				? wp_date( 'M', strtotime( "$start-15" ) ) . ' – ' . wp_date( 'M Y', strtotime( "$end-15" ) )
				: substr( $start, 0, 4 ) . ' – ' . ( $end ? substr( $end, 0, 4 ) : __( 'present', 'dominic-otieno' ) ),
			// A job that started in the last few months shows its start date and no length.
			'length' => '' === $end && $length < 6 ? '' : trim( ( $years ? sprintf( _n( '%d year', '%d years', $years, 'dominic-otieno' ), $years ) : '' ) . ( $months && $years < 2 ? ' ' . sprintf( _n( '%d month', '%d months', $months, 'dominic-otieno' ), $months ) : '' ) ),
			'skills' => wp_get_post_terms( $post->ID, 'skill', array( 'fields' => 'names' ) ),
		);
	}
	return $roles;
}

/** Sample plans show how I think. They are always labelled and never counted as experience. */
function dominic_is_sample( int $post_id ): bool {
	return 'sample' === get_post_meta( $post_id, 'project_sample', true );
}

/** Full years since the first marketing job. */
function dominic_years(): int {
	$starts = array_column( array_filter( dominic_roles(), fn( $role ) => in_array( 'marketing', $role['groups'], true ) && $role['title'] ), 'from' );
	return $starts ? max( 1, intdiv( dominic_months( '' ) - min( $starts ), 12 ) ) : 1;
}

/**
 * Every skill with the places it was used. A company that is both a job and a project counts once.
 */
function dominic_skills(): array {
	static $skills = null;
	if ( null !== $skills ) {
		return $skills;
	}
	$skills = array();
	$terms  = get_terms( array( 'taxonomy' => 'skill', 'hide_empty' => true ) );
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$group                    = get_term_meta( $term->term_id, 'skill_group', true );
		$skills[ $term->term_id ] = array( 'id' => $term->term_id, 'name' => $term->name, 'group' => isset( dominic_groups()[ $group ] ) ? $group : 'marketing', 'used' => array() );
	}
	foreach ( array_merge( dominic_items( 'project' ), dominic_items( 'role' ) ) as $post ) {
		if ( dominic_is_sample( $post->ID ) ) {
			continue;
		}
		$title  = get_the_title( $post );
		$is_job = 'role' === $post->post_type;
		foreach ( wp_get_post_terms( $post->ID, 'skill', array( 'fields' => 'ids' ) ) as $term_id ) {
			if ( isset( $skills[ $term_id ] ) && ! isset( $skills[ $term_id ]['used'][ $title ] ) ) {
				$skills[ $term_id ]['used'][ $title ] = array(
					'name' => $title,
					'note' => (string) get_post_meta( $post->ID, $is_job ? 'role_title' : 'project_skills', true ),
					'url'  => $is_job ? '' : get_permalink( $post ),
				);
			}
		}
	}
	$skills = array_filter( $skills, fn( $skill ) => $skill['used'] );
	usort( $skills, fn( $a, $b ) => count( $b['used'] ) <=> count( $a['used'] ) ?: strcasecmp( $a['name'], $b['name'] ) );
	return $skills;
}
