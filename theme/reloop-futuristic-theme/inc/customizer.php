<?php
/** Customizer options: hero, featured listings, footer contact, marketplace features. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function reloop_defaults() {
	return array(
		'hero_eyebrow'      => 'Circular commerce',
		'hero_title'        => 'Buy Less. Experience More.',
		'hero_text'         => 'RELOOP is the marketplace where you buy, borrow or exchange useful products instead of always buying new. Get what you need, when you need it.',
		'hero_cta1_label'   => 'Explore the Store',
		'hero_cta2_label'   => 'How It Works',
		'hero_image'        => 0,
		'featured_title'    => 'Featured Listings',
		'featured_text'     => 'Good finds. Smarter ways to own.',
		'featured_link'     => 'See all listings',
		'featured_count'    => 8,
		'featured_source'   => 'featured',
		'category_title'    => 'Explore by category',
		'category_text'     => 'Find what you need, grouped the way you think.',
		'how_title'         => 'Three ways to get what you need',
		'trust_title'       => 'Own less. Use more. Waste less.',
		'trust_text'        => 'Many useful things sit unused after the first few weeks. RELOOP helps them find a second life with someone who needs them, so you can spend less and consume more thoughtfully.',
		'contact_email'     => '',
		'contact_phone'     => '',
		'contact_address'   => '',
		'market_features'   => true,
	);
}

function reloop_opt( $key ) {
	$d = reloop_defaults();
	$v = get_theme_mod( 'reloop_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
	return ( '' === $v && isset( $d[ $key ] ) && is_string( $d[ $key ] ) && ! in_array( $key, array( 'contact_email', 'contact_phone', 'contact_address' ), true ) ) ? $d[ $key ] : $v;
}

function reloop_sanitize_checkbox( $v ) { return (bool) $v; }
function reloop_sanitize_source( $v ) { return in_array( $v, array( 'featured', 'latest' ), true ) ? $v : 'featured'; }

add_action( 'customize_register', function ( $wp ) {
	$d = reloop_defaults();
	$wp->add_panel( 'reloop', array( 'title' => __( 'RELOOP theme', 'reloop' ), 'priority' => 30 ) );

	$sections = array(
		'hero'     => __( 'Homepage hero', 'reloop' ),
		'featured' => __( 'Featured listings', 'reloop' ),
		'content'  => __( 'Homepage text', 'reloop' ),
		'footer'   => __( 'Footer contact details', 'reloop' ),
		'market'   => __( 'Marketplace features', 'reloop' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp->add_section( 'reloop_' . $id, array( 'title' => $title, 'panel' => 'reloop' ) );
	}

	$text = array(
		array( 'hero_eyebrow', 'hero', 'Small label above the headline' ),
		array( 'hero_title', 'hero', 'Headline' ),
		array( 'hero_cta1_label', 'hero', 'Primary button label (links to the shop)' ),
		array( 'hero_cta2_label', 'hero', 'Secondary button label (links to How It Works)' ),
		array( 'featured_title', 'featured', 'Section heading' ),
		array( 'featured_text', 'featured', 'Supporting text' ),
		array( 'featured_link', 'featured', 'Link label' ),
		array( 'category_title', 'content', 'Categories heading' ),
		array( 'category_text', 'content', 'Categories supporting text' ),
		array( 'how_title', 'content', 'How it works heading' ),
		array( 'trust_title', 'content', 'Trust section heading' ),
		array( 'contact_email', 'footer', 'Contact email' ),
		array( 'contact_phone', 'footer', 'Contact phone' ),
		array( 'contact_address', 'footer', 'Address or city' ),
	);
	foreach ( $text as $t ) {
		$wp->add_setting( 'reloop_' . $t[0], array( 'default' => isset( $d[ $t[0] ] ) ? $d[ $t[0] ] : '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp->add_control( 'reloop_' . $t[0], array( 'label' => $t[2], 'section' => 'reloop_' . $t[1], 'type' => 'text' ) );
	}
	foreach ( array( array( 'hero_text', 'hero', 'Supporting paragraph' ), array( 'trust_text', 'content', 'Trust section paragraph' ) ) as $t ) {
		$wp->add_setting( 'reloop_' . $t[0], array( 'default' => $d[ $t[0] ], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp->add_control( 'reloop_' . $t[0], array( 'label' => $t[2], 'section' => 'reloop_' . $t[1], 'type' => 'textarea' ) );
	}
	$wp->add_setting( 'reloop_hero_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp->add_control( new WP_Customize_Cropped_Image_Control( $wp, 'reloop_hero_image', array(
		'label' => __( 'Hero image (optional)', 'reloop' ), 'section' => 'reloop_hero', 'width' => 900, 'height' => 800, 'flex_width' => true, 'flex_height' => true,
	) ) );

	$wp->add_setting( 'reloop_featured_count', array( 'default' => 8, 'sanitize_callback' => function ( $v ) { return max( 4, min( 16, absint( $v ) ) ); } ) );
	$wp->add_control( 'reloop_featured_count', array( 'label' => __( 'Number of listings (4 to 16)', 'reloop' ), 'section' => 'reloop_featured', 'type' => 'number', 'input_attrs' => array( 'min' => 4, 'max' => 16 ) ) );
	$wp->add_setting( 'reloop_featured_source', array( 'default' => 'featured', 'sanitize_callback' => 'reloop_sanitize_source' ) );
	$wp->add_control( 'reloop_featured_source', array( 'label' => __( 'Which products to show', 'reloop' ), 'section' => 'reloop_featured', 'type' => 'select', 'choices' => array( 'featured' => 'Products marked Featured (star in the product list), then newest', 'latest' => 'Newest products' ) ) );

	$wp->add_setting( 'reloop_market_features', array( 'default' => true, 'sanitize_callback' => 'reloop_sanitize_checkbox' ) );
	$wp->add_control( 'reloop_market_features', array( 'label' => __( 'Enable borrow and exchange fields on products', 'reloop' ), 'description' => __( 'Borrow rate, deposit and exchange options appear only on products where you fill them in. Turn this off for a plain shop.', 'reloop' ), 'section' => 'reloop_market', 'type' => 'checkbox' ) );
} );
/**
 * RELOOP category image controls.
 */
add_action( 'customize_register', function ( $wp ) {

    $categories = array(
        'cameras_media'    => 'Cameras & Media',
        'events'           => 'Events',
        'hostel'           => 'Hostel',
        'lifestyle'        => 'Lifestyle',
        'professional'     => 'Professional',
        'project_equipment'=> 'Project Equipment',
    );

    $wp->add_section( 'reloop_category_images', array(
        'title'    => __( 'Category images', 'reloop' ),
        'panel'    => 'reloop',
        'priority' => 35,
    ) );

    foreach ( $categories as $key => $label ) {

        $setting_id = 'reloop_category_image_' . $key;

        $wp->add_setting( $setting_id, array(
            'default'           => 0,
            'sanitize_callback' => 'absint',
            'transport'         => 'refresh',
        ) );

        $wp->add_control(
            new WP_Customize_Media_Control(
                $wp,
                $setting_id,
                array(
                    'label'     => $label . ' image',
                    'section'   => 'reloop_category_images',
                    'mime_type' => 'image',
                )
            )
        );
    }
} );
