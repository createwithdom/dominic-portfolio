<?php
/**
 * `wp portfolio seed` adds the starting content. It is safe to repeat: items that are already there are left alone.
 * `wp portfolio seed --refresh` also updates the wording, numbers and dates of those items to the latest version.
 * It replaces edits you made to them in the dashboard. Items you added yourself are never touched.
 */
defined( 'ABSPATH' ) || exit;

WP_CLI::add_command( 'portfolio seed', function ( array $args, array $options ) {
	$refresh = isset( $options['refresh'] );
	$find    = static fn( string $type, string $title ): ?WP_Post => get_posts( array( 'post_type' => $type, 'title' => $title, 'post_status' => 'any', 'posts_per_page' => 1 ) )[0] ?? null;

	// Items that changed name between versions. Renaming first means no duplicates.
	foreach ( array( array( 'role', 'Lions Clubs District 411A', 'Lions District 411A' ), array( 'project', 'Lions MD411 Convention', 'MD411 Lions Convention website' ) ) as $change ) {
		$old = $find( $change[0], $change[1] );
		if ( $old && $find( $change[0], $change[2] ) ) {
			wp_update_post( array( 'ID' => $old->ID, 'post_status' => 'draft' ) );
		} elseif ( $old ) {
			wp_update_post( array( 'ID' => $old->ID, 'post_title' => $change[2], 'post_name' => sanitize_title( $change[2] ), 'post_status' => 'publish' ) );
		}
	}

	$groups = array(
		'marketing' => array( 'SEO', 'Copywriting', 'Content strategy', 'Social media', 'Paid advertising', 'Campaign planning', 'Graphic design', 'Brand identity', 'Web3 marketing', 'Analytics', 'Client onboarding', 'Team leadership', 'Budget management', 'Go-to-market strategy', 'Community and events', 'AI-assisted marketing', 'Goal setting and reporting' ),
		'web'       => array( 'HTML and CSS', 'JavaScript', 'PHP', 'WordPress', 'TypeScript', 'Vue', 'Tailwind CSS', 'Vite', 'Git and GitHub', 'Accessibility', 'Automated testing', 'Laravel' ),
		'it'        => array( 'Technical support', 'Website management', 'Hosting and cPanel', 'Automated deployment', 'Email setup (SMTP)', 'Docker', 'Linux', 'PostgreSQL', 'Redis', 'Databases', 'Technical documentation' ),
	);
	foreach ( $groups as $group => $names ) {
		foreach ( $names as $name ) {
			$term = term_exists( $name, 'skill' ) ?: wp_insert_term( $name, 'skill' );
			if ( ! is_wp_error( $term ) && ! get_term_meta( (int) $term['term_id'], 'skill_group', true ) ) {
				update_term_meta( (int) $term['term_id'], 'skill_group', $group );
			}
		}
	}

	$save = static function ( string $type, string $title, int $order, array $fields, array $post = array(), array $skills = array() ) use ( $refresh, $find ): int {
		$found  = $find( $type, $title );
		$marker = array( 'project' => 'project_groups', 'role' => 'role_start', 'service' => 'service_group' )[ $type ];
		if ( $found && ! $refresh && get_post_meta( $found->ID, $marker, true ) ) {
			WP_CLI::log( "Already there: $title" );
			return $found->ID;
		}
		$details = $post + array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish', 'menu_order' => $order, 'meta_input' => $fields );
		if ( $found ) {
			if ( 'draft' === $details['post_status'] ) {
				return $found->ID; // Never rewrite a draft you may have started on.
			}
			$details['ID'] = $found->ID;
			$details['post_status'] = $found->post_status; // Anything you hid stays hidden.
		}
		$id = $found ? wp_update_post( wp_slash( $details ), true ) : wp_insert_post( wp_slash( $details ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		WP_CLI::log( ( $found ? 'Updated: ' : 'Added: ' ) . $title );
		if ( $skills ) {
			wp_set_object_terms( $id, $skills, 'skill' );
		}
		return $id;
	};

	$add_image = static function ( int $post_id, string $file, string $alt ) use ( $refresh ): void {
		// On a refresh, replace our own older screenshot. Pictures you chose yourself have other names and stay.
		$current = $refresh && $post_id ? (string) get_attached_file( (int) get_post_thumbnail_id( $post_id ) ) : '';
		if ( $current && str_starts_with( basename( $current ), basename( $file, '.webp' ) ) && is_readable( $current ) && is_readable( get_theme_file_path( "starter/$file" ) ) && md5_file( $current ) !== md5_file( get_theme_file_path( "starter/$file" ) ) ) {
			delete_post_thumbnail( $post_id );
		}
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

	// Title => groups, role, line, numbers, live link, code link, image file, image description, summary, text, skills.
	$projects = array(
		array( 'SAMLINC Smart Solutions', 'marketing,web,it', 'Designer, writer and developer', 'Website for a phone, electronics and solar shop in Kisumu',
			"2 interactive tools | that help shoppers choose a phone and size a solar system\n5 buying guides | one for each product category\n11 questions | answered before a customer has to call",
			'https://samlincsmartsolutions.co.ke', 'https://github.com/createwithdom/samlinc-smart-solutions', 'samlinc.webp', 'SAMLINC homepage with the headline Smart choices, Better living and an illustrated phone and solar panel',
			'A shop website that helps people choose well before they visit, with a phone finder and a solar calculator.',
			$text( 'Shoppers in Kisumu often walk in unsure which phone suits them or how much solar power they need. The site answers that first, in plain language, so they arrive ready to buy.', 'I wrote, designed and built it with HTML, CSS, JavaScript and PHP. There is no framework and no database, so it’s quick and simple to look after. If an enquiry can’t be emailed, the visitor is offered a ready-made WhatsApp message, so the lead isn’t lost.', 'Every change is reviewed on GitHub and goes live automatically over an encrypted connection. I also wrote the maintenance guide.' ),
			array( 'HTML and CSS', 'JavaScript', 'PHP', 'SEO', 'Copywriting', 'Accessibility', 'Git and GitHub', 'Automated deployment', 'Hosting and cPanel', 'Email setup (SMTP)', 'Technical documentation' ) ),
		array( 'Movin Africa', 'marketing', 'Investment marketing strategist', 'Turning LinkedIn and search into paying clients',
			"$5,000 deal | closed in under two weeks with VIMA App, Kigali\n17 inquiries | from LinkedIn, with 3 paying clients and 7 more in the pipeline\n30% more | organic traffic for “Web3 engineering studio in Kenya”\n250 followers | on LinkedIn in six months, from zero",
			'', '', 'movin.webp', 'Green Movin Africa graphic reading Shaping Africa’s Future, with an aerial photo of Nairobi',
			'A startup investment company needed founders to come to it. LinkedIn and search brought in 17 inquiries and three paying clients.',
			$text( '<strong>The problem.</strong> Movin Africa helps startups get ready for investors. It was new, unknown on LinkedIn and hard to find on Google.', '<strong>What I did.</strong> I built its LinkedIn page from nothing, with content aimed at founders who were about to raise money. I rewrote the site around one search phrase the right people were using. I led a team of six, with a designer, PR, marketing officers and a copywriter, and gave every campaign a target.', '<strong>What happened.</strong> A following of only 250 people produced 17 inquiries, because they were the right 250. Three became paying clients. One of them, VIMA App in Kigali, signed a $5,000 investor-readiness deal in under two weeks.', '<strong>What I took from it.</strong> A small audience that needs you is worth more than a large one that doesn’t.' ),
			array( 'Go-to-market strategy', 'Social media', 'SEO', 'Team leadership', 'Goal setting and reporting', 'Client onboarding', 'Graphic design', 'Copywriting' ) ),
		array( 'Agent Paul AI', 'marketing', 'Senior AI marketing strategist, LT Labs', 'Launching an AI product from zero',
			"70% | of beta users stayed with the product\n120+ insights | from users, leading to 3 major improvements\n30% faster | campaign cycles, using AI workflows\n15% engagement | on X within five days of launch",
			'', '', '', '',
			'I took an AI assistant from an idea to a working beta, and used what its first users said to shape the product.',
			$text( '<strong>The problem.</strong> Agent Paul was a concept with no users, no audience and no proof that anyone would come back to it.', '<strong>What I did.</strong> I set quarterly goals for sign-ups, product fit and retention. I led a creative team of four and worked with the engineers on messaging and design. Then I recruited a beta group of more than 40 people and kept talking to them.', '<strong>What happened.</strong> 70% of the group stayed. They gave us more than 120 useful insights in six weeks, and three major improvements came straight from them. Automating our TikTok and X campaigns cut the time from idea to launch by 30%.', '<strong>What I took from it.</strong> Early on, a user who explains why they left is as valuable as one who stays.' ),
			array( 'Go-to-market strategy', 'AI-assisted marketing', 'Team leadership', 'Social media', 'Goal setting and reporting', 'Community and events' ) ),
		array( 'MD411 Lions Convention website', 'web,it,marketing', 'Designer and developer, with the Leo Club of Nairobi Trailblazers Lumina', 'Event website for Lions clubs in five countries',
			"5 countries | served: Kenya, Uganda, Tanzania, Ethiopia and Seychelles\n600 places | planned for, with group booking for whole clubs",
			'https://md411lionsconvention.org', '', 'md411.webp', 'MD411 Lions Convention homepage with the headline The City of Tusks welcomes MD 411 and a photo of the Mombasa tusks',
			'Everything a delegate needs for the 2027 convention in Mombasa: fees, programme, hotels, travel and a registration demo.',
			$text( 'Delegates come from five countries and ask the same questions every year: what it costs, where to stay and how to get there. The site answers them in one place, with a hotel comparison, travel guides and a countdown.', 'Registration was designed for how clubs really book, so one person can paste in a list of names and make a single payment. That part is a demonstration for now, and real bookings go through the official registration page.', 'The site is credited to the Leo Club of Nairobi Trailblazers Lumina, where I’m charter president, and Vibe Marketing Syndicate.' ),
			array( 'HTML and CSS', 'JavaScript', 'Website management', 'Copywriting', 'Git and GitHub' ) ),
		array( 'Global Desarts Media', 'marketing', 'SEO specialist and digital marketer', 'Winning a search term every competitor wanted',
			"+300% | organic traffic to the agency’s website\n25% more | leads from people who found it on Google\nPage 1 | for “best SEO company in Kenya”",
			'', '', '', '',
			'An agency that sells SEO has to rank for it. I took its website to the first page of Google for “best SEO company in Kenya”.',
			$text( '<strong>The problem.</strong> The agency sold SEO, but people searching for an SEO company in Kenya found its competitors.', '<strong>What I did.</strong> I audited the site and its backlinks with SEMrush, then fixed the pages in order of value. I used Google’s Keyword Planner to find phrases with real demand and weaker competition, and wrote content for them. Google Ads covered the gaps while the rankings grew.', '<strong>What happened.</strong> The site reached page one for “best SEO company in Kenya”. Organic traffic rose by 300% and leads by 25%. I used the same method on client sites, and trained the interns who later worked on them.', '<strong>What I took from it.</strong> Traffic grew much faster than leads, so the page people land on matters as much as the ranking.' ),
			array( 'SEO', 'Copywriting', 'Content strategy', 'Paid advertising', 'Analytics' ) ),
		array( '22nd Lions MD411 Convention', 'marketing,it', 'Marketing, communications and online registration lead', 'Filling a five-country event',
			"670 delegates | registered, the highest in recent years\n8+ partners | joined through shared marketing\n5 countries | reached: Kenya, Ethiopia, Seychelles, Uganda and Tanzania",
			'', '', '', '',
			'I led marketing and online registration for the 2025 convention, which drew its highest attendance in recent years.',
			$text( '<strong>The problem.</strong> An annual convention relies on volunteers across five countries choosing to travel, pay and give up several days.', '<strong>What I did.</strong> I ran the promotion and the online registration together, so every message led to one clear next step. Partner organisations promoted it to their own members in return for visibility.', '<strong>What happened.</strong> 670 delegates registered, the most in recent years, and more than eight organisations came on board as partners.', '<strong>What I took from it.</strong> When the same person owns the message and the sign-up form, problems get fixed the same day.' ),
			array( 'Community and events', 'Campaign planning', 'Copywriting', 'Website management', 'Technical support' ) ),
		array( 'taim', 'web', 'Designer and developer', 'World clock and meeting planner for teams in different time zones',
			"6 automated tests | that check the time calculations",
			'', 'https://github.com/createwithdom/taim', 'taim.webp', 'taim dashboard in dark mode, showing clocks for the UK, the Gulf and the US, and a meeting time converter',
			'A dashboard that shows when your colleagues are at work, and turns one meeting time into everyone else’s.',
			$text( 'Working with teams in London, Dubai and New York means doing time zone sums in your head, and getting them wrong twice a year when the clocks change.', 'taim does the sums. It handles daylight saving, shows each person’s working hours and copies a schedule you can share. It’s built with Vue, TypeScript and Tailwind CSS.' ),
			array( 'Vue', 'TypeScript', 'Tailwind CSS', 'Vite', 'HTML and CSS', 'Automated testing', 'Git and GitHub' ) ),
		array( 'NGENI Labs', 'marketing', 'Web3 marketing and go-to-market strategist', 'Earning trust for a copy-trading app',
			"1,200+ people | reached through campus workshops\n64 beta users | signed up in three months\n79 feedback sessions | that cut feature clutter by 25%",
			'', '', 'ngeni.webp', 'Dark NGENI Labs graphic reading Generative AI, with a robotic hand',
			'Young Africans had reasons to distrust crypto. We met them on campus, listened and made the Dollars App simpler.',
			$text( '<strong>The problem.</strong> The Dollars App lets people copy experienced traders. Its market was young Africans, and many of them had only heard about crypto through scams.', '<strong>What I did.</strong> Adverts couldn’t fix a trust problem, so we went in person. I led a team of more than five that ran workshops and activations on campuses. I also wrote the blogs, white papers, newsletters and social content.', '<strong>What happened.</strong> We reached more than 1,200 people and signed up 64 beta users in three months. 79 feedback sessions led to a simpler sign-up and 25% less feature clutter. The investor material I produced won a pitch opportunity in the UAE.', '<strong>What I took from it.</strong> If people don’t trust the category, teach first and sell second.' ),
			array( 'Go-to-market strategy', 'Web3 marketing', 'Community and events', 'Team leadership', 'Copywriting', 'Content strategy' ) ),
		array( 'Kesho News', 'web,marketing', 'Web developer and author', 'News website for Kenyan readers',
			"8 sections | from business and tech to sport and lifestyle",
			'https://keshonews.com', '', 'kesho.webp', 'Kesho News technology section, showing an article about iCloud storage',
			'A busy news website on WordPress, with a team of writers. I work on the site and write for it too.',
			$text( 'A news site has to stay quick and organised while several writers publish to it. Kesho News runs on WordPress, with sections for business, education, technology, sport, lifestyle and politics, search, tabbed story lists and advertising space.', 'I also write for it, so I use the same tools as the other authors.' ),
			array( 'WordPress', 'Website management', 'SEO', 'Copywriting', 'Content strategy' ) ),
		array( 'akaunt', 'marketing,web', 'Designer and developer', 'Personal finance product for Kenya, in development', '', 'https://akaunt.co.ke', 'https://github.com/createwithdom/akaunt-coming-soon', 'akaunt.webp', 'akaunt launch page with the headline Your money, in a new light, beside a gold coin',
			'A personal finance product made for Kenya. The launch page is live while the app is being built.',
			$text( 'akaunt is being built to help people and small businesses in Kenya see where their money goes.', 'The launch page came first, to give the name a presence. It’s one file of HTML, CSS and JavaScript, with nothing else to load. The app behind it is in development with Laravel, PostgreSQL and Redis.' ),
			array( 'Laravel', 'PHP', 'PostgreSQL', 'Redis', 'Docker', 'HTML and CSS', 'JavaScript', 'Brand identity', 'Git and GitHub' ) ),
		array( 'Mactech Design Hub', 'marketing,web', 'Co-founder and marketing director', 'Brand, content and website for the agency I co-founded',
			"18 projects | published, from packaging and brand identity to events\n6 services | each with its own page",
			'https://mactechdesignhub.co.ke', '', 'mactech.webp', 'Mactech Design Hub work page showing branded packaging, an event media wall and a product tag',
			'The WordPress website of the branding and digital agency I co-founded, with a filterable library of client work.',
			$text( 'An agency’s own site has to prove what it sells. This one opens with the work and lets visitors filter it by brand identity, packaging, events, editorial, advertising and video.', 'It runs on WordPress, so the team can publish projects and articles without a developer.' ),
			array( 'WordPress', 'HTML and CSS', 'Git and GitHub', 'Copywriting', 'Brand identity', 'SEO' ) ),
		array( 'Leo District 411A', 'web,it', 'Designer and developer', 'Website for a youth service movement in three countries',
			"3 countries | served by one site: Kenya, Ethiopia and Seychelles",
			'', 'https://github.com/createwithdom/leo-d411a-coming-soon', 'leo411.webp', 'Leo District 411A site with the headline Young in age, Limitless in impact',
			'A new site for the youth wing of Lions Clubs International in Kenya, Ethiopia and Seychelles.',
			$text( 'The movement needed a page to introduce it while the full website is planned.', 'I worked from the international brand guidelines, checked every colour pair for contrast and kept all the wording in one file so it’s easy to update. The project includes design, technical and testing notes for whoever works on it next.' ),
			array( 'HTML and CSS', 'JavaScript', 'Accessibility', 'Git and GitHub', 'Automated deployment', 'Technical documentation' ) ),
		array( 'This portfolio', 'web,it', 'Designer and developer', 'The custom WordPress theme you’re looking at',
			"100 out of 100 | for accessibility and SEO in Lighthouse\n0 plugins | needed to run it",
			'', 'https://github.com/createwithdom/dominic-portfolio', 'portfolio.webp', 'The dashboard homepage of this website',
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
		if ( $p[7] ) {
			$add_image( $id, $p[7], $p[8] );
		}
	}

	// Sample plans for imaginary companies. The theme labels them everywhere they appear.
	$samples = array(
		array( 'Company X: a food delivery launch', '30-day social media plan for a new app in Nairobi',
			"Target: 1,000 | first orders in 30 days\nTarget: KES 200 | or less in advertising for each first order\nKES 200,000 | planned advertising budget",
			'How I’d launch an imaginary food delivery app in one part of Nairobi, with the targets I’d set and when I’d stop.',
			$text( '<strong>The situation.</strong> Company X is an imaginary delivery app with a small budget and two large competitors. Advertising to all of Nairobi would spread the money too thin.', '<strong>The idea.</strong> Own one area first. Choose one neighbourhood with many offices and flats, sign up the restaurants people there already love, and look unavoidable at lunchtime.', '<strong>Week 1: tease.</strong> Short videos of the area’s best-known cooks, filmed on a phone. The only call to action is a waiting list on WhatsApp.', '<strong>Week 2: open.</strong> The waiting list orders first. Six local creators each cover one restaurant. Adverts run only from 11:00 to 13:00 and from 18:00 to 20:00, within three kilometres.', '<strong>Weeks 3 and 4: repeat.</strong> Customers’ own videos replace ours. A second-order offer goes to everyone who ordered once.', '<strong>The budget.</strong> KES 100,000 for Instagram and Facebook adverts, KES 50,000 for creators, KES 30,000 for reminding people who looked but didn’t order, and KES 20,000 for tests.', '<strong>What I’d watch.</strong> Cost per first order, and how many people order again within 14 days. If a first order costs more than KES 300 after ten days, I’d pause the adverts and fix the offer.' ) ),
		array( 'Company Y: LinkedIn for a software firm', '90-day LinkedIn plan for a business software company',
			"Target: 30 | sales conversations in 90 days\n36 posts | planned, at three a week\nTarget: 10 | qualified opportunities",
			'How I’d turn an imaginary software company’s quiet LinkedIn page into sales conversations, without a large advertising budget.',
			$text( '<strong>The situation.</strong> Company Y is an imaginary firm that sells payroll software to companies with 50 to 300 staff. Its LinkedIn page posts holiday greetings and product updates.', '<strong>The idea.</strong> People trust people. The founder and the head of support become the voices, and the company page supports them.', '<strong>Month 1: listen.</strong> Interview ten finance managers about what goes wrong at the end of the month. Their words become the first 12 posts.', '<strong>Month 2: help.</strong> Publish one useful free tool, such as a payroll deadline checklist. Comment every day on posts by the people we want to meet.', '<strong>Month 3: invite.</strong> Hold a 30-minute online session with a real payroll question to solve. Follow up by hand with everyone who attends.', '<strong>What I’d watch.</strong> Conversations started with the right job titles. Likes and follower numbers would be in the report, but at the bottom.', '<strong>When I’d change course.</strong> If there are fewer than eight conversations by day 45, the topic is wrong. I’d go back to the interviews before spending on adverts.' ) ),
	);
	foreach ( $samples as $i => $p ) {
		$save( 'project', $p[0], 40 + $i, array( 'project_groups' => 'marketing', 'project_sample' => 'sample', 'project_role' => 'Strategist', 'project_skills' => $p[1], 'project_numbers' => $p[2], 'project_url' => '', 'project_code' => '' ), array( 'post_excerpt' => $p[3], 'post_content' => $p[4] ) );
	}

	// Private GitHub projects stay hidden as drafts until you decide to show them.
	foreach ( array( 'WINA Online' => 'WordPress', 'VMS website' => 'WordPress' ) as $title => $skill ) {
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

	// Name, title, start, end, groups, what I did, main result, skills.
	$roles = array(
		array( 'CloudPlexo', 'Growth marketing associate', '2026-12', '', 'marketing', 'CloudPlexo is a cloud and AI consulting company and AWS partner. I joined in December 2026 to work on growth marketing.', '', array() ),
		array( 'LT Labs', 'Senior AI marketing strategist', '2025-01', '2025-06', 'marketing', 'Led go-to-market for AI and Web3 products. Took Agent Paul AI from a concept to a working beta with a creative team of four, and automated TikTok and X campaigns.', '70% of beta users stayed, and campaigns ran 30% faster', array( 'Go-to-market strategy', 'AI-assisted marketing', 'Team leadership', 'Social media', 'Goal setting and reporting' ) ),
		array( 'NGENI Labs', 'Web3 marketing and go-to-market strategist', '2023-03', '2024-12', 'marketing', 'Planned the launch of the Dollars App, a copy-trading app for African markets. Led a team of more than five, ran campus workshops, wrote all the content and produced investor material.', '1,200+ young people reached and 64 beta users in three months', array( 'Go-to-market strategy', 'Web3 marketing', 'Community and events', 'Team leadership', 'Copywriting', 'Content strategy' ) ),
		array( 'Movin Africa', 'Investment marketing strategist', '2023-06', '2024-03', 'marketing', 'Built the company’s LinkedIn presence and search visibility from nothing. Managed six creatives, with targets and return tracked for every campaign.', '$5,000 deal closed in under two weeks', array( 'Social media', 'SEO', 'Team leadership', 'Goal setting and reporting', 'Client onboarding', 'Copywriting' ) ),
		array( 'Global Desarts Media', 'SEO specialist and digital marketer', '2019-07', '2023-01', 'marketing', 'Ran SEO and Google Ads for the agency and its clients. Audited sites with SEMrush, wrote search content, tracked behaviour in Google Analytics and mentored interns on live projects.', '300% more organic traffic and 25% more leads', array( 'SEO', 'Copywriting', 'Content strategy', 'Paid advertising', 'Analytics', 'Team leadership' ) ),
		array( 'Mactech Design Hub', 'Co-founder and marketing director', '2022-01', '', 'marketing,web', 'Co-founded a branding and digital agency and lead its marketing. The team works on brand identity, packaging, events, advertising and websites.', '', array( 'Team leadership', 'Campaign planning', 'Brand identity', 'Graphic design', 'WordPress', 'SEO' ) ),
		array( 'Nairobi Trailblazers Lumina Leo Club', 'Charter president, volunteer', '2025-06', '', 'marketing', 'Lead community projects, bring partners together and mentor new leaders within Lions Clubs International.', '', array( 'Community and events', 'Team leadership' ) ),
		array( 'Lions District 411A', 'Marketing specialist, design and IT, volunteer', '2024-07', '2025-06', 'marketing,web,it', 'Managed the district website, newsletters and the District Governor’s creative designs, for clubs in Kenya, Ethiopia and Seychelles. Led marketing and online registration for the 2025 convention.', '670 convention delegates, the most in recent years', array( 'Website management', 'Graphic design', 'Content strategy', 'Technical support', 'Community and events' ) ),
		array( 'Shamiri Communications', 'Digital marketing intern', '2022-01', '2022-04', 'marketing,it', 'Created content for client pages, gave clients technical support, attended briefs and tracked traffic with Google Analytics and Meta Business.', '', array( 'Social media', 'Copywriting', 'Analytics', 'Technical support' ) ),
		array( 'Zetech University', 'BSc Information Technology, second class honours', '2019-01', '2022-12', 'web,it', 'For my final-year project I built a hospital appointment system in PHP, with patient sign-up, doctor schedules and bookings.', '', array( 'PHP', 'HTML and CSS', 'Databases' ) ),
	);
	foreach ( $roles as $i => $r ) {
		$save( 'role', $r[0], $i + 1, array( 'role_title' => $r[1], 'role_start' => $r[2], 'role_end' => $r[3], 'role_groups' => $r[4], 'role_result' => $r[6] ), array( 'post_excerpt' => $r[5] ), $r[7] );
	}
	$old = $find( 'role', 'Wabunifu Classic Entertainment' );
	if ( $old && $refresh && 'publish' === $old->post_status ) {
		wp_update_post( array( 'ID' => $old->ID, 'post_status' => 'draft' ) );
		WP_CLI::log( 'Hidden as a draft, because your CV doesn’t list it: Wabunifu Classic Entertainment' );
	}

	// The contact form links to this page.
	if ( ! get_privacy_policy_url() ) {
		$page = wp_insert_post( wp_slash( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'How your details are used',
			'post_name'    => 'privacy',
			'post_content' => $text( 'This page covers what happens when you send me a message through this website.', '<strong>What I keep.</strong> Your name, your email address, your phone number if you give it, your message and any answers you chose in the form. I also keep the time you agreed to this.', '<strong>Why.</strong> Only to reply to you and to follow up on what you asked about. I don’t sell or share your details, and I don’t add you to a mailing list.', '<strong>Where.</strong> In this website’s private dashboard and in my email inbox.', '<strong>Keeping spam out.</strong> To limit repeated messages, the site keeps a scrambled version of your internet address for one hour. It can’t be turned back into the address.', '<strong>Cookies and tracking.</strong> This site has no advertising or visitor tracking. Your browser remembers your light or dark choice on your own device.', '<strong>Your choice.</strong> Email me at any time to see, correct or delete what I hold about you: ' . dominic_setting( 'email' ) ),
		) ) );
		update_option( 'wp_page_for_privacy_policy', $page );
		WP_CLI::log( 'Added: privacy page' );
	}
	flush_rewrite_rules();
	WP_CLI::success( 'Your portfolio content is ready.' );
} );
