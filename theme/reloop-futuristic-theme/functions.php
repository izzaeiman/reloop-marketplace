<?php
/**
 * RELOOP Futuristic theme bootstrap.
 *
 * @package reloop
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'RELOOP_VER', '2.0.0' );
define( 'RELOOP_DIR', get_template_directory() );
define( 'RELOOP_URI', get_template_directory_uri() );

require_once RELOOP_DIR . '/inc/customizer.php';
require_once RELOOP_DIR . '/inc/template-tags.php';
require_once RELOOP_DIR . '/inc/marketplace.php';
require_once RELOOP_DIR . '/inc/forms.php';
require_once RELOOP_DIR . '/inc/admin-tools.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'reloop', RELOOP_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 320, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_image_size( 'reloop-card', 640, 480, true );
	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'reloop' ),
		'footer'  => __( 'Footer menu', 'reloop' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'reloop-main', RELOOP_URI . '/assets/css/main.css', array(), RELOOP_VER );
	wp_enqueue_style( 'reloop-style', get_stylesheet_uri(), array( 'reloop-main' ), RELOOP_VER );
	wp_enqueue_script( 'reloop-main', RELOOP_URI . '/assets/js/main.js', array(), RELOOP_VER, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

/* The theme provides its own WooCommerce layout, so drop the plugin's float-based layout sheets
   (they are what squeezes product cards into narrow columns). Colours and form styles stay. */
add_filter( 'woocommerce_enqueue_styles', function ( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
} );
add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 12; } );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* Cart count refreshes through WooCommerce fragments. */
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	ob_start();
	reloop_cart_count();
	$fragments['span.rl-cart-count'] = ob_get_clean();
	return $fragments;
} );

/* The theme prints its own page heading in woocommerce.php. */
add_filter( 'woocommerce_show_page_title', '__return_false' );
