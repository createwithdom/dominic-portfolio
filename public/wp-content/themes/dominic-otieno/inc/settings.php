<?php
/**
 * Homepage wording and contact details: Appearance > Customize > Portfolio.
 */
defined( 'ABSPATH' ) || exit;

/** Setting => array( section, label, field type, starting value ). */
function dominic_settings(): array {
	return array(
		'hero_red'        => array( 'home', 'Headline, red line', 'text', 'Half marketer.' ),
		'hero_blue'       => array( 'home', 'Headline, blue line', 'text', 'Half technologist.' ),
		'hero_text'       => array( 'home', 'Introduction', 'textarea', 'I’m Dominic Otieno, a digital marketing strategist in Nairobi with a degree in information technology. I plan the campaign, write the words and understand the website they lead to.' ),
		'work_text'       => array( 'home', 'Selected work introduction', 'textarea', 'Campaign graphics and print for a venture company, a technology lab and a student service club.' ),
		'about_title'     => array( 'home', 'About heading', 'text', 'How I got here' ),
		'about_text'      => array( 'home', 'About text', 'textarea', "I studied information technology and worked in marketing at the same time. By the time I graduated I had already handled client accounts, search and paid ads, and co-founded an agency.\n\nThat overlap is still how I work. I ask what the business needs first, then choose the words, the design and the tools." ),
		'contact_title'   => array( 'home', 'Contact heading', 'text', 'What are you trying to get moving?' ),
		'contact_text'    => array( 'home', 'Contact text', 'textarea', 'Tell me what you’re selling, who it’s for and what’s getting in the way. A few sentences is enough to start.' ),
		'seo_description' => array( 'home', 'Description for search results', 'textarea', 'Dominic Otieno is a digital marketing strategist in Nairobi with an IT degree. Campaigns, copywriting, SEO and WordPress websites.' ),
		'email'           => array( 'contact', 'Email (form messages go here too)', 'email', 'dominic@mactechdesignhub.co.ke' ),
		'phone'           => array( 'contact', 'Phone', 'text', '+254 793 685 721' ),
		'whatsapp'        => array( 'contact', 'WhatsApp link', 'url', 'https://wa.link/2otbkr' ),
		'location'        => array( 'contact', 'Location and hours', 'text', 'Kilimani, Nairobi. 08:00 to 20:00.' ),
		'linkedin'        => array( 'contact', 'LinkedIn link', 'url', 'https://www.linkedin.com/in/marketingwithdommy/' ),
		'instagram'       => array( 'contact', 'Instagram link', 'url', 'https://www.instagram.com/dommy_otieno/' ),
		'x'               => array( 'contact', 'X link', 'url', 'https://x.com/dO_MMiE' ),
	);
}

function dominic_setting( string $key ): string {
	return (string) get_theme_mod( $key, dominic_settings()[ $key ][3] );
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
} );
