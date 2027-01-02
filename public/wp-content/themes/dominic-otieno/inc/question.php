<?php
/**
 * The quick question that keeps robots out of the contact form. No outside service and no cookies.
 *
 * The page receives the question and a signed token, never the answer. When the form comes back,
 * the token tells us which question was asked, and the signature proves nobody changed it.
 */
defined( 'ABSPATH' ) || exit;

function dominic_quiz(): array {
	return array(
		array( 'How many days are in a week?', array( '7', 'seven' ) ),
		array( 'Which city is the capital of Kenya?', array( 'nairobi', 'nairobi city' ) ),
		array( 'Which month comes after March?', array( 'april' ) ),
		array( 'Which number is larger: 12 or 21?', array( '21', 'twenty-one', 'twenty one' ) ),
		array( 'What is the opposite of “closed”?', array( 'open', 'opened' ) ),
		array( 'Type the first word of this question.', array( 'type' ) ),
	);
}

/** @return array{text: string, token: string} */
function dominic_new_question(): array {
	if ( wp_rand( 0, 1 ) ) {
		$a       = wp_rand( 2, 9 );
		$b       = wp_rand( 2, 9 );
		$text    = "What is $a plus $b?";
		$payload = "sum.$a.$b";
	} else {
		$index   = wp_rand( 0, count( dominic_quiz() ) - 1 );
		$text    = dominic_quiz()[ $index ][0];
		$payload = "quiz.$index.0";
	}
	$payload .= '.' . time() . '.' . wp_rand( 1000, 999999 );
	return array( 'text' => $text, 'token' => $payload . '.' . wp_hash( $payload ) );
}

function dominic_check_answer( string $token, string $answer ): bool {
	$parts = explode( '.', $token );
	if ( 6 !== count( $parts ) ) {
		return false;
	}
	$signature = array_pop( $parts );
	$used      = 'dominic_used_' . substr( $signature, 0, 32 );
	if ( ! hash_equals( wp_hash( implode( '.', $parts ) ), $signature ) || time() - (int) $parts[3] > DAY_IN_SECONDS || get_transient( $used ) ) {
		return false;
	}
	set_transient( $used, 1, DAY_IN_SECONDS ); // Each question works once.

	$answer = trim( mb_strtolower( $answer ), " \t\n.!?\"'" );
	if ( 'sum' === $parts[0] ) {
		$sum   = (int) $parts[1] + (int) $parts[2];
		$words = array( 4 => 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen' );
		return (string) $sum === $answer || ( $words[ $sum ] ?? null ) === $answer;
	}
	return in_array( $answer, dominic_quiz()[ (int) $parts[1] ][1] ?? array(), true );
}

// Lets the "different question" button work without losing what has been typed.
add_action( 'rest_api_init', function () {
	register_rest_route( 'dominic/v1', '/question', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$response = new WP_REST_Response( dominic_new_question() );
			$response->header( 'Cache-Control', 'no-store' );
			return $response;
		},
	) );
} );
