<?php
/**
 * Homepage wording and contact details: Appearance > Customize > Portfolio.
 */
defined( 'ABSPATH' ) || exit;

/** Setting => array( section, label, field type, starting value ). */
function dominic_settings(): array {
	return array(
		'hero_red'         => array( 'home', 'Headline, red line', 'text', 'Half marketer.' ),
		'hero_blue'        => array( 'home', 'Headline, blue line', 'text', 'Half technologist.' ),
		'intro_all'        => array( 'home', 'Introduction ({years} fills itself in)', 'textarea', 'I’m Dominic Otieno, a growth marketer in Nairobi with {years} years in the field and a degree in information technology. I take products to market and turn attention into paying customers. I also build the websites those customers land on, and keep everything behind them running.' ),
		'title_marketing'  => array( 'home', 'Marketing view: headline', 'text', 'I turn attention into paying customers.' ),
		'intro_marketing'  => array( 'home', 'Marketing view: introduction', 'textarea', '{years} years of go-to-market, SEO, campaigns and content for AI, Web3, fintech and software products. I set quarterly goals, lead the creative team and report on the numbers that matter: leads, paying users and the customers who stay. I’m currently a growth marketing associate at CloudPlexo.' ),
		'title_web'        => array( 'home', 'Web view: headline', 'text', 'I build websites that have a job to do.' ),
		'intro_web'        => array( 'home', 'Web view: introduction', 'textarea', 'I hand over sites that are written, designed, easy to find on Google and ready for customers, because I’ve spent {years} years on the marketing side of the same page. I work in PHP, JavaScript, TypeScript, Vue and WordPress, and pick the one that suits the job.' ),
		'title_it'         => array( 'home', 'IT view: headline', 'text', 'I keep people and systems working.' ),
		'intro_it'         => array( 'home', 'IT view: introduction', 'textarea', 'I have an IT degree, client support experience and the patience to explain a problem in plain words. I set up hosting, email and automatic releases, look after live websites, and write down how it all works so the next person isn’t stuck.' ),
		'numbers'          => array( 'home', 'Headline numbers, one per line: number | meaning | marketing, web or it', 'textarea', "+300% | organic traffic for Global Desarts Media, with 25% more leads | marketing\n\$5,000 | deal closed in under two weeks at Movin Africa | marketing\n70% | of beta users stayed through the launch of Agent Paul AI | marketing\n670 delegates | signed up for the 2025 Lions convention, the most in recent years | marketing\n{years} years | in marketing, since July 2019 | marketing\n7 markets | in Africa, Europe and the Gulf | marketing\n8 websites and apps | designed or built, and linked below | web\n201 contributions | on GitHub in the year to January 2027 | web" ),
		'markets'          => array( 'home', 'Markets, one per line: code | country | note', 'textarea', "ke | Kenya | Home base. SEO, campaigns, events and websites.\nug | Uganda | Code3Camp bootcamp, and delegates for the 2025 Lions convention.\nrw | Rwanda | Closed the \$5,000 deal with VIMA App in Kigali.\nae | United Arab Emirates | Won a pitch opportunity for the Dollars App.\ngb | United Kingdom |\nza | South Africa |\nde | Germany |" ),
		'site_scores'      => array( 'home', 'This website’s test scores, one per line: score | test', 'textarea', "97 | Performance\n100 | Accessibility\n100 | Best practices\n100 | SEO" ),
		'site_scores_note' => array( 'home', 'Note under the test scores', 'text', 'Lighthouse mobile test of this homepage, January 2027.' ),
		'work_text'        => array( 'home', 'Work introduction', 'textarea', 'Campaigns with their real results, live websites and products I’m building. Open any one for the details.' ),
		'about_title'      => array( 'home', 'About heading', 'text', 'Why both halves matter' ),
		'about_text'       => array( 'home', 'About text', 'textarea', "I studied information technology and worked in marketing at the same time. By the time I graduated I had handled client accounts, search and paid ads, and co-founded an agency.\n\nIt means fewer handovers for you. The person who knows why the campaign exists also knows why the form isn’t sending.\n\nOutside work I’m charter president of the Nairobi Trailblazers Lumina Leo Club, where I run community projects and mentor new leaders." ),
		'certificates'     => array( 'home', 'Certificates, one per line: name | where and when', 'textarea', "Master in Digital Marketing and Business | Max Business School, in progress since 2024\nCareer Essentials in Generative AI | Microsoft and LinkedIn, 2025\nGenerative AI for Digital Marketers | LinkedIn, 2025\nDigital and Social Media Marketing | Atingi, 2024" ),
		'tools'            => array( 'home', 'Tools and stack, one group per line: group | tools', 'textarea', "Search and ads | SEMrush, Google Analytics, Google Ads, Keyword Planner, Meta Business Suite, LinkedIn Ads, TikTok Ads\nCustomers and email | HubSpot, Zoho CRM, Mailchimp\nAI and planning | ChatGPT, Microsoft Copilot, Notion, Trello\nDesign | Canva, Adobe\nWeb | PHP, Laravel, JavaScript, TypeScript, Vue, Tailwind CSS, WordPress\nData and hosting | PostgreSQL, MySQL, Redis, Docker, Linux, cPanel, GitHub Actions" ),
		'contact_title'    => array( 'home', 'Contact heading', 'text', 'Let’s build something people use.' ),
		'contact_text'     => array( 'home', 'Contact text', 'textarea', 'Pick what brings you here and the form will ask only what I need to know.' ),
		'seo_description'  => array( 'home', 'Description for search results', 'textarea', 'Dominic Otieno is a growth marketer and web developer in Nairobi. See campaigns with real results, live websites, a career timeline and a PDF portfolio.' ),
		'email'            => array( 'contact', 'Email (form messages go here too)', 'email', 'dominic@mactechdesignhub.co.ke' ),
		'phone'            => array( 'contact', 'Phone', 'text', '+254 793 685 721' ),
		'whatsapp'         => array( 'contact', 'WhatsApp link', 'url', 'https://wa.link/2otbkr' ),
		'location'         => array( 'contact', 'Location', 'text', 'Nairobi, Kenya (UTC+3)' ),
		'linkedin'         => array( 'contact', 'LinkedIn link', 'url', 'https://www.linkedin.com/in/marketingwithdommy/' ),
		'github'           => array( 'contact', 'GitHub link', 'url', 'https://github.com/createwithdom' ),
	);
}

function dominic_setting( string $key ): string {
	$value = (string) get_theme_mod( $key, dominic_settings()[ $key ][3] );
	return str_contains( $value, '{years}' ) ? str_replace( '{years}', (string) dominic_years(), $value ) : $value;
}

/** Turns "a | b | c" lines into rows. */
function dominic_rows( string $text, int $columns ): array {
	$rows = array();
	foreach ( preg_split( '/\R/', trim( $text ) ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$rows[] = array_pad( array_map( 'trim', explode( '|', $line, $columns ) ), $columns, '' );
		}
	}
	return $rows;
}

add_action( 'customize_register', function ( WP_Customize_Manager $customize ) {
	$customize->add_panel( 'dominic', array( 'title' => 'Portfolio', 'priority' => 10 ) );
	$customize->add_section( 'dominic_home', array( 'title' => 'Homepage wording', 'panel' => 'dominic' ) );
	$customize->add_section( 'dominic_contact', array( 'title' => 'Contact details and links', 'panel' => 'dominic' ) );

	$cleaners = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'email' => 'sanitize_email', 'url' => 'esc_url_raw' );
	foreach ( dominic_settings() as $key => $setting ) {
		$customize->add_setting( $key, array( 'default' => $setting[3], 'sanitize_callback' => $cleaners[ $setting[2] ] ) );
		$customize->add_control( $key, array( 'section' => 'dominic_' . $setting[0], 'label' => $setting[1], 'type' => $setting[2] ) );
	}

	$customize->add_setting( 'portrait', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$customize->add_control( new WP_Customize_Media_Control( $customize, 'portrait', array(
		'section'     => 'dominic_home',
		'label'       => 'Portrait',
		'description' => 'Leave empty to use the photo that comes with the theme.',
		'mime_type'   => 'image',
	) ) );

	$customize->add_setting( 'portfolio_pdf', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$customize->add_control( new WP_Customize_Media_Control( $customize, 'portfolio_pdf', array(
		'section'     => 'dominic_contact',
		'label'       => 'Portfolio PDF',
		'description' => 'Leave empty to use the PDF that comes with the theme. To make a new one, open /portfolio-print/ while logged in and save it as a PDF.',
		'mime_type'   => 'application/pdf',
	) ) );
} );
