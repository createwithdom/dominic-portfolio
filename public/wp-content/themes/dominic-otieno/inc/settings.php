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
		'intro_all'        => array( 'home', 'Introduction ({years} fills itself in)', 'textarea', 'I’m Dominic Otieno, a marketing strategist in Nairobi with {years} years in the field and a degree in information technology. I plan the campaign, write it and design it. Then I build the website it leads to, and keep everything behind it running.' ),
		'title_marketing'  => array( 'home', 'Marketing view: headline', 'text', 'I get brands found, understood and chosen.' ),
		'intro_marketing'  => array( 'home', 'Marketing view: introduction', 'textarea', '{years} years of search, campaigns, copywriting and social media, for startups, agencies and institutions in Africa, Europe and the Gulf. I set the strategy, lead the people and do the work, so what was promised in the plan is what goes live.' ),
		'title_web'        => array( 'home', 'Web view: headline', 'text', 'I build websites that have a job to do.' ),
		'intro_web'        => array( 'home', 'Web view: introduction', 'textarea', 'Most developers hand over a site. I hand over one that’s written, designed, easy to find on Google and ready for customers, because I’ve spent {years} years on the marketing side of the same page. WordPress, PHP, JavaScript, TypeScript and Vue.' ),
		'title_it'         => array( 'home', 'IT view: headline', 'text', 'I keep people and systems working.' ),
		'intro_it'         => array( 'home', 'IT view: introduction', 'textarea', 'I have an IT degree, client support experience and the patience to explain a problem in plain words. I set up hosting, email and deployments, look after live websites, and write down how it all works so the next person isn’t stuck.' ),
		'numbers'          => array( 'home', 'Headline numbers, one per line: number | meaning | marketing, web or it', 'textarea', "{years} years | in marketing, since January 2020 | marketing\n7 markets | in Africa, Europe and the Gulf | marketing\n6 creatives | led in one team, with its monthly budget | marketing\nPage 1 | on Google for “best SEO company in Kenya” | marketing\n18 projects | published by the agency I co-founded | marketing\n201 contributions | on GitHub in the year to January 2027 | web" ),
		'markets'          => array( 'home', 'Markets, one per line: code | country | note', 'textarea', "ke | Kenya | Home base. Agency, startup, retail and non-profit work.\nug | Uganda | Movin Africa, and the Code3Camp bootcamp.\nrw | Rwanda | Startup marketing with Movin Africa.\nae | United Arab Emirates | Startup marketing with Movin Africa.\ngb | United Kingdom |\nza | South Africa |\nde | Germany |" ),
		'site_scores'      => array( 'home', 'This website’s test scores, one per line: score | test', 'textarea', "97 | Performance\n100 | Accessibility\n100 | Best practices\n100 | SEO" ),
		'site_scores_note' => array( 'home', 'Note under the test scores', 'text', 'Lighthouse mobile test of this homepage, January 2027.' ),
		'work_text'        => array( 'home', 'Work introduction', 'textarea', 'Live client websites, products I’m building and campaigns I’ve run. Open any one for the details.' ),
		'about_title'      => array( 'home', 'About heading', 'text', 'Why both halves matter' ),
		'about_text'       => array( 'home', 'About text', 'textarea', "I studied information technology and worked in marketing at the same time. By the time I graduated I had handled client accounts, search and paid ads, and co-founded an agency.\n\nIt means fewer handovers for you. The person who knows why the campaign exists also knows why the form isn’t sending." ),
		'certificates'     => array( 'home', 'Certificates, one per line: name | where and when', 'textarea', "Digital Marketing and E-Commerce | Ajira Digital, 2021\nCustomer Service Skills | Alison, 2023" ),
		'contact_title'    => array( 'home', 'Contact heading', 'text', 'Hiring? Let’s talk.' ),
		'contact_text'     => array( 'home', 'Contact text', 'textarea', 'Tell me about the role or the project, and what’s not working today. I’ll tell you plainly whether I can help.' ),
		'seo_description'  => array( 'home', 'Description for search results', 'textarea', 'Dominic Otieno is a marketing strategist and web developer in Nairobi with an IT degree. See his work, career timeline and skills, or download the PDF.' ),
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
