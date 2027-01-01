<?php
/**
 * `wp portfolio seed` adds your existing content once. Running it again changes nothing.
 */
defined( 'ABSPATH' ) || exit;

WP_CLI::add_command( 'portfolio seed', function () {
	$add = static function ( string $type, string $title, int $order, array $fields, array $post = array() ): int {
		$found = get_posts( array( 'post_type' => $type, 'title' => $title, 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( $found ) {
			WP_CLI::log( "Already there: $title" );
			return 0;
		}
		$id = wp_insert_post( wp_slash( $post + array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish', 'menu_order' => $order, 'meta_input' => $fields ) ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		WP_CLI::log( "Added: $title" );
		return $id;
	};

	$add_image = static function ( int $post_id, string $file, string $alt ): void {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$upload = wp_upload_bits( $file, null, file_get_contents( get_theme_file_path( "starter/$file" ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- a local theme file.
		if ( $upload['error'] ) {
			WP_CLI::warning( "$file: {$upload['error']}" );
			return;
		}
		$image = wp_insert_attachment( array( 'post_mime_type' => $upload['type'], 'post_title' => $alt, 'post_status' => 'inherit' ), $upload['file'], $post_id );
		wp_update_attachment_metadata( $image, wp_generate_attachment_metadata( $image, $upload['file'] ) );
		update_post_meta( $image, '_wp_attachment_image_alt', $alt );
		set_post_thumbnail( $post_id, $image );
	};
	$text = static fn( string ...$paragraphs ): string => implode( "\n\n", array_map( static fn( $p ) => "<!-- wp:paragraph -->\n<p>$p</p>\n<!-- /wp:paragraph -->", $paragraphs ) );

	$projects = array(
		array( 'Movin Africa', 'Marketing strategist and copywriter', 'Graphic design, campaigns, SEO', 'movin.webp', 'Green Movin Africa graphic reading Shaping Africa’s Future, with an aerial photo of Nairobi',
			'Social graphics for a company backing African startups. I also run its campaigns, content and search optimisation.',
			$text( 'Movin Africa supports startups across the continent. It has to speak to founders looking for backing and to investors looking for founders.', 'I design its social graphics, run its marketing campaigns and write its content. I also handle search optimisation, monitor paid advertising and help bring new investors and founders on board.' ) ),
		array( 'NGENI Labs', 'Web3 copywriter', 'Graphic design, Web3 copywriting', 'ngeni.webp', 'Dark NGENI Labs graphic reading Generative AI, with a robotic hand',
			'A generative AI announcement for a technology lab, alongside newsletters, documentation and white papers on blockchain.',
			$text( 'NGENI Labs works with technology that takes explaining. My job is to make it clear without making it wrong.', 'I write social media calendars, newsletters, documentation and white papers on Web3 and blockchain, and see client projects through from onboarding to completion.' ) ),
		array( 'Leo Club of Zetech University', 'Designer', 'Print design, layout', 'leo.webp', 'Cover spread of the Zetech University Leo Club member manual in blue and grey',
			'A member manual that introduces new students to the club: why it exists, what they gain and how to join.',
			$text( 'The Leo Club of Zetech University needed one document to hand to new students.', 'The manual explains what the club does, why it is worth joining and what happens after you sign up.' ) ),
	);
	foreach ( $projects as $i => $p ) {
		$id = $add( 'project', $p[0], $i + 1, array( 'project_role' => $p[1], 'project_skills' => $p[2], 'project_url' => '' ), array( 'post_excerpt' => $p[5], 'post_content' => $p[6] ) );
		if ( $id ) {
			$add_image( $id, $p[3], $p[4] );
		}
	}
	// A draft stays hidden from visitors until you complete and publish it.
	$add( 'project', '[Website project to confirm]', 4, array( 'project_role' => '', 'project_skills' => 'WordPress, web development', 'project_url' => '' ), array( 'post_status' => 'draft', 'post_excerpt' => '[What the website was for, and what you did.]' ) );

	$services = array(
		array( 'Strategy and campaigns', 'marketing', 'You have a budget and too many options. I set the plan, run the ads and report on what they did.' ),
		array( 'Copywriting and content', 'marketing', 'Your product makes sense to you, but not yet to your customer. I write web pages, newsletters and long documents that close the gap.' ),
		array( 'Social media', 'marketing', 'Posting happens when someone remembers. I build the calendar, make the content and keep it going.' ),
		array( 'WordPress websites', 'technical', 'Your campaign is only as good as the page it lands on. I work on sites your team can update without calling a developer.' ),
		array( 'Search engine optimisation', 'technical', 'People search for what you sell and find someone else. I fix the pages, the structure and the writing behind them.' ),
		array( 'Analytics and reporting', 'technical', 'The numbers exist, but nobody reads them. I use Google Analytics and Meta Business to show what to keep and what to stop.' ),
	);
	foreach ( $services as $i => $s ) {
		$add( 'service', $s[0], $i + 1, array( 'service_half' => $s[1] ), array( 'post_excerpt' => $s[2] ) );
	}

	$roles = array(
		array( 'Movin Africa', 'Investment marketing strategist and copywriter', '2023 – present' ),
		array( 'NGENI Labs', 'Web3 copywriter', '2023 – present' ),
		array( 'Mactech Design Hub', 'Co-founder and marketing director', '2022 – present' ),
		array( 'Wabunifu Classic Entertainment', 'Marketing director', '2022 – present' ),
		array( 'Shamiri Communications', 'Digital marketing intern', 'Jan – Apr 2022' ),
		array( 'Global Desarts Media', 'Marketing executive, social media manager and SEO specialist', '2020 – 2022' ),
		array( 'Zetech University', 'BSc Information Technology, second class honours', '2019 – 2023' ),
	);
	foreach ( $roles as $i => $r ) {
		$add( 'role', $r[0], $i + 1, array( 'role_title' => $r[1], 'role_dates' => $r[2] ) );
	}
	flush_rewrite_rules();
	WP_CLI::success( 'Your portfolio content is ready.' );
} );
