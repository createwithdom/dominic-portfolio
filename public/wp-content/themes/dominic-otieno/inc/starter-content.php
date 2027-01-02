<?php
/**
 * `wp portfolio seed` adds the starting content. It is safe to repeat: it fills in what is
 * missing and never overwrites a field you have edited.
 */
defined( 'ABSPATH' ) || exit;

WP_CLI::add_command( 'portfolio seed', function () {
	$groups = array(
		'marketing' => array( 'SEO', 'Copywriting', 'Content strategy', 'Social media', 'Paid advertising', 'Campaign planning', 'Graphic design', 'Brand identity', 'Web3 marketing', 'Analytics', 'Client onboarding', 'Team leadership', 'Budget management' ),
		'web'       => array( 'HTML and CSS', 'JavaScript', 'PHP', 'WordPress', 'TypeScript', 'Vue', 'Tailwind CSS', 'Vite', 'Git and GitHub', 'Accessibility', 'Automated testing' ),
		'it'        => array( 'Technical support', 'Website management', 'Hosting and cPanel', 'Automated deployment', 'Email setup (SMTP)', 'Docker', 'Linux', 'Databases', 'Technical documentation' ),
	);
	foreach ( $groups as $group => $names ) {
		foreach ( $names as $name ) {
			$term = term_exists( $name, 'skill' ) ?: wp_insert_term( $name, 'skill' );
			if ( ! is_wp_error( $term ) && ! get_term_meta( (int) $term['term_id'], 'skill_group', true ) ) {
				update_term_meta( (int) $term['term_id'], 'skill_group', $group );
			}
		}
	}

	$save = static function ( string $type, string $title, int $order, array $fields, array $post = array(), array $skills = array() ): int {
		$found  = get_posts( array( 'post_type' => $type, 'title' => $title, 'post_status' => 'any', 'posts_per_page' => 1 ) );
		$marker = array( 'project' => 'project_groups', 'role' => 'role_start', 'service' => 'service_group' )[ $type ];
		if ( $found && get_post_meta( $found[0]->ID, $marker, true ) ) {
			WP_CLI::log( "Already there: $title" );
			return $found[0]->ID;
		}
		if ( $found ) { // Made by version 1 of the theme: add what version 2 needs.
			$id = $found[0]->ID;
			wp_update_post( wp_slash( array( 'ID' => $id, 'menu_order' => $order ) + ( $found[0]->post_excerpt ? array() : array_intersect_key( $post, array( 'post_excerpt' => 1 ) ) ) ) );
			foreach ( $fields as $key => $value ) {
				if ( '' === (string) get_post_meta( $id, $key, true ) ) {
					update_post_meta( $id, $key, wp_slash( $value ) );
				}
			}
			WP_CLI::log( "Updated: $title" );
		} else {
			$id = wp_insert_post( wp_slash( $post + array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish', 'menu_order' => $order, 'meta_input' => $fields ) ), true );
			if ( is_wp_error( $id ) ) {
				WP_CLI::error( $id->get_error_message() );
			}
			WP_CLI::log( "Added: $title" );
		}
		if ( $skills ) {
			wp_set_object_terms( $id, $skills, 'skill' );
		}
		return $id;
	};

	$add_image = static function ( int $post_id, string $file, string $alt ): void {
		if ( ! $post_id || has_post_thumbnail( $post_id ) || ! is_readable( get_theme_file_path( "starter/$file" ) ) ) {
			return;
		}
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
		array( 'SAMLINC Smart Solutions', 'marketing,web,it', 'Designer, writer and developer', 'Website for a phone, electronics and solar shop in Kisumu',
			"2 interactive tools | that help shoppers choose a phone and size a solar system\n5 buying guides | one for each product category\n11 questions | answered before a customer has to call",
			'https://samlincsmartsolutions.co.ke', 'https://github.com/createwithdom/samlinc-smart-solutions', 'samlinc.webp', 'SAMLINC homepage with the headline Smart choices, Better living and an illustrated phone and solar panel',
			'A shop website that helps people choose well before they visit, with a phone finder and a solar calculator.',
			$text( 'Shoppers in Kisumu often walk in unsure which phone suits them or how much solar power they need. The site answers that first, in plain language, so they arrive ready to buy.', 'I wrote, designed and built it with HTML, CSS, JavaScript and PHP. There is no framework and no database, so it’s quick and simple to look after. If an enquiry can’t be emailed, the visitor is offered a ready-made WhatsApp message, so the lead isn’t lost.', 'Every change is reviewed on GitHub and goes live automatically over an encrypted connection. I also wrote the maintenance guide.' ),
			array( 'HTML and CSS', 'JavaScript', 'PHP', 'SEO', 'Copywriting', 'Accessibility', 'Git and GitHub', 'Automated deployment', 'Hosting and cPanel', 'Email setup (SMTP)', 'Technical documentation' ) ),
		array( 'Movin Africa', 'marketing', 'Marketing strategist and copywriter', 'Campaigns, content and search for a startup investment company', '', '', '', 'movin.webp', 'Green Movin Africa graphic reading Shaping Africa’s Future, with an aerial photo of Nairobi',
			'Social graphics for a company backing African startups. I also run its campaigns, content and search optimisation.',
			$text( 'Movin Africa supports startups across the continent. It has to speak to founders looking for backing and to investors looking for founders.', 'I design its social graphics, run its marketing campaigns and write its content. I also handle search optimisation, monitor paid advertising and help bring new investors and founders on board.' ),
			array( 'Campaign planning', 'Social media', 'Copywriting', 'SEO', 'Paid advertising', 'Graphic design', 'Client onboarding', 'Budget management' ) ),
		array( 'Mactech Design Hub', 'marketing,web', 'Co-founder and marketing director', 'Brand, content and website for the agency I co-founded',
			"18 projects | published, from packaging and brand identity to events\n6 services | each with its own page",
			'https://mactechdesignhub.co.ke', '', 'mactech.webp', 'Mactech Design Hub work page showing branded packaging, an event media wall and a product tag',
			'The WordPress website of the branding and digital agency I co-founded, with a filterable library of client work.',
			$text( 'An agency’s own site has to prove what it sells. This one opens with the work and lets visitors filter it by brand identity, packaging, events, editorial, advertising and video.', 'It runs on WordPress, so the team can publish projects and articles without a developer.' ),
			array( 'WordPress', 'HTML and CSS', 'Git and GitHub', 'Copywriting', 'Brand identity', 'SEO' ) ),
		array( 'taim', 'web', 'Designer and developer', 'World clock and meeting planner for teams in different time zones',
			"6 automated tests | that check the time calculations",
			'', 'https://github.com/createwithdom/taim', 'taim.webp', 'taim dashboard in dark mode, showing clocks for the UK, the Gulf and the US, and a meeting time converter',
			'A dashboard that shows when your colleagues are at work, and turns one meeting time into everyone else’s.',
			$text( 'Working with teams in London, Dubai and New York means doing time zone sums in your head, and getting them wrong twice a year when the clocks change.', 'taim does the sums. It handles daylight saving, shows each person’s working hours and copies a schedule you can share. It’s built with Vue, TypeScript and Tailwind CSS.' ),
			array( 'Vue', 'TypeScript', 'Tailwind CSS', 'Vite', 'HTML and CSS', 'Automated testing', 'Git and GitHub' ) ),
		array( 'akaunt', 'marketing,web', 'Founder, designer and developer', 'Personal finance product for Kenya, in development', '', 'https://akaunt.co.ke', 'https://github.com/createwithdom/akaunt-coming-soon', 'akaunt.webp', 'akaunt launch page with the headline Your money, in a new light, beside a gold coin',
			'A personal finance product made for Kenya. The launch page is live while the app is being built.',
			$text( 'akaunt is being built to help people and small businesses in Kenya see where their money goes.', 'The launch page came first, to give the name a presence while the app is in development. It’s one file of HTML, CSS and JavaScript, with nothing else to load.' ),
			array( 'HTML and CSS', 'JavaScript', 'Copywriting', 'Brand identity', 'Git and GitHub' ) ),
		array( 'Leo District 411A', 'web,it', 'Designer and developer', 'Website for a youth service movement in three countries',
			"3 countries | served by one site: Kenya, Ethiopia and Seychelles",
			'', 'https://github.com/createwithdom/leo-d411a-coming-soon', 'leo411.webp', 'Leo District 411A site with the headline Young in age, Limitless in impact',
			'A new site for the youth wing of Lions Clubs International in Kenya, Ethiopia and Seychelles.',
			$text( 'The movement needed a page to introduce it while the full website is planned.', 'I worked from the international brand guidelines, checked every colour pair for contrast and kept all the wording in one file so it’s easy to update. The project includes design, technical and testing notes for whoever works on it next.' ),
			array( 'HTML and CSS', 'JavaScript', 'Accessibility', 'Git and GitHub', 'Automated deployment', 'Technical documentation' ) ),
		array( 'NGENI Labs', 'marketing', 'Web3 copywriter', 'Explaining AI and blockchain in plain words', '', '', '', 'ngeni.webp', 'Dark NGENI Labs graphic reading Generative AI, with a robotic hand',
			'A generative AI announcement for a technology lab, alongside newsletters, documentation and white papers on blockchain.',
			$text( 'NGENI Labs works with technology that takes explaining. My job is to make it clear without making it wrong.', 'I write social media calendars, newsletters, documentation and white papers on Web3 and blockchain, and see client projects through from onboarding to completion.' ),
			array( 'Copywriting', 'Web3 marketing', 'Content strategy', 'SEO', 'Graphic design', 'Client onboarding', 'Technical documentation' ) ),
		array( 'This portfolio', 'web,it', 'Designer and developer', 'The custom WordPress theme you’re looking at',
			"100 out of 100 | for accessibility and SEO in Lighthouse\n0 plugins | needed to run it",
			'', '', 'portfolio.webp', 'The dashboard homepage of this website',
			'A dashboard built as a custom WordPress theme. The timeline and skill counts are worked out from the content itself.',
			$text( 'A list of skills with percentages proves nothing. Here each skill is counted from the jobs and projects it was used on, and you can open any of them.', 'It runs on a custom WordPress theme with no plugins or page builder. I develop it on Linux with Docker, and everything on it can be edited from the dashboard.' ),
			array( 'WordPress', 'PHP', 'JavaScript', 'HTML and CSS', 'Accessibility', 'SEO', 'Git and GitHub', 'Docker', 'Linux' ) ),
		array( 'Leo Club of Zetech University', 'marketing', 'Designer', 'Print design for a student service club', '', '', '', 'leo.webp', 'Cover spread of the Zetech University Leo Club member manual in blue and grey',
			'A member manual that introduces new students to the club: why it exists, what they gain and how to join.',
			$text( 'The Leo Club of Zetech University needed one document to hand to new students.', 'The manual explains what the club does, why it is worth joining and what happens after you sign up.' ),
			array( 'Graphic design' ) ),
	);
	foreach ( $projects as $i => $p ) {
		$id = $save( 'project', $p[0], $i + 1, array( 'project_groups' => $p[1], 'project_role' => $p[2], 'project_skills' => $p[3], 'project_numbers' => $p[4], 'project_url' => $p[5], 'project_code' => $p[6] ), array( 'post_excerpt' => $p[9], 'post_content' => $p[10] ), $p[11] );
		$add_image( $id, $p[7], $p[8] );
	}

	// Private GitHub projects stay hidden as drafts until you decide to show them.
	foreach ( array( 'WINA Online' => 'WordPress', 'VMS website' => 'WordPress', 'Lions MD411 Convention' => 'JavaScript' ) as $title => $skill ) {
		$save( 'project', $title, 20, array( 'project_groups' => 'web' ), array( 'post_status' => 'draft', 'post_excerpt' => '[What the website was for, and what you did.]' ), array( $skill ) );
	}
	foreach ( get_posts( array( 'post_type' => 'project', 'title' => '[Website project to confirm]', 'post_status' => 'draft' ) ) as $old ) {
		wp_trash_post( $old->ID );
		WP_CLI::log( 'Moved the old placeholder project to the trash.' );
	}

	$services = array(
		array( 'Strategy and campaigns', 'marketing', 'You have a budget and too many options. I set the plan, run the ads and report on what they did.' ),
		array( 'Copywriting and content', 'marketing', 'Your product makes sense to you, but not yet to your customer. I write web pages, newsletters and long documents that close the gap.' ),
		array( 'Social media', 'marketing', 'Posting happens when someone remembers. I build the calendar, make the content and keep it going.' ),
		array( 'Search engine optimisation', 'marketing', 'People search for what you sell and find someone else. I fix the pages, the structure and the writing behind them.' ),
		array( 'Analytics and reporting', 'marketing', 'The numbers exist, but nobody reads them. I use Google Analytics and Meta Business to show what to keep and what to stop.' ),
		array( 'WordPress websites', 'web', 'Your campaign is only as good as the page it lands on. I build sites your team can update without calling a developer.' ),
		array( 'Web tools and apps', 'web', 'Some questions need more than a page. I build calculators, finders and dashboards that give people an answer.' ),
		array( 'Repairs and redesigns', 'web', 'The site is slow, dated or awkward on a phone. I find out why, fix it and show you the before and after.' ),
		array( 'User and client support', 'it', 'Someone is stuck and the explanation made it worse. I sort it out and explain it in words they’ll remember.' ),
		array( 'Hosting, domains and email', 'it', 'Messages land in spam, or the site goes down and nobody knows who to call. I set it up properly and look after it.' ),
		array( 'Safe updates and documentation', 'it', 'Changes get made straight on the live site. I set up reviewed, automatic releases and write down how they work.' ),
	);
	foreach ( $services as $i => $s ) {
		$save( 'service', $s[0], $i + 1, array( 'service_group' => $s[1] ), array( 'post_excerpt' => $s[2] ) );
	}

	$roles = array(
		array( 'Movin Africa', 'Investment marketing strategist and copywriter', '2023-01', '', 'marketing', 'Run marketing campaigns, social media and content. Oversee search and paid advertising, bring investors and founders on board, and prepare the department’s monthly budget.', array( 'Campaign planning', 'Social media', 'Copywriting', 'SEO', 'Paid advertising', 'Client onboarding', 'Budget management' ) ),
		array( 'NGENI Labs', 'Web3 copywriter', '2023-01', '', 'marketing', 'Write newsletters, documentation and white papers on Web3 and blockchain for regional audiences. Manage client projects from onboarding to completion.', array( 'Copywriting', 'Web3 marketing', 'Content strategy', 'SEO', 'Client onboarding', 'Technical documentation' ) ),
		array( 'Lions Clubs District 411A', 'Marketing specialist, design and IT', '2024-07', '2025-06', 'marketing,web,it', 'Managed the district website, newsletters and the District Governor’s creative designs, for clubs in Kenya, Ethiopia and Seychelles. A volunteer role.', array( 'Website management', 'Graphic design', 'Content strategy', 'Technical support' ) ),
		array( 'Mactech Design Hub', 'Co-founder and marketing director', '2022-01', '', 'marketing,web', 'Co-founded a branding and digital agency and lead its marketing. The team works on brand identity, packaging, events, advertising and websites.', array( 'Team leadership', 'Campaign planning', 'Brand identity', 'Graphic design', 'WordPress', 'SEO' ) ),
		array( 'Wabunifu Classic Entertainment', 'Marketing director', '2022-01', '', 'marketing', 'Oversee all marketing for a music production studio in Nairobi.', array( 'Campaign planning', 'Team leadership' ) ),
		array( 'Shamiri Communications', 'Digital marketing intern', '2022-01', '2022-04', 'marketing,it', 'Created content for client pages, gave clients technical support, attended briefs and tracked traffic with Google Analytics and Meta Business.', array( 'Social media', 'Copywriting', 'Analytics', 'Technical support' ) ),
		array( 'Global Desarts Media', 'Marketing executive, social media manager and SEO specialist', '2020-01', '2022-12', 'marketing', 'Approved weekly content calendars, wrote and optimised the company website, and ran paid adverts. Brought in new clients, assigned their projects and followed them through.', array( 'SEO', 'Copywriting', 'Content strategy', 'Social media', 'Paid advertising', 'Client onboarding', 'Analytics' ) ),
		array( 'Zetech University', 'BSc Information Technology, second class honours', '2019-01', '2023-12', 'web,it', 'For my final-year project I built a hospital appointment system in PHP, with patient sign-up, doctor schedules and bookings.', array( 'PHP', 'HTML and CSS', 'Databases' ) ),
	);
	foreach ( $roles as $i => $r ) {
		$save( 'role', $r[0], $i + 1, array( 'role_title' => $r[1], 'role_start' => $r[2], 'role_end' => $r[3], 'role_groups' => $r[4] ), array( 'post_excerpt' => $r[5] ), $r[6] );
	}
	flush_rewrite_rules();
	WP_CLI::success( 'Your portfolio content is ready.' );
} );
