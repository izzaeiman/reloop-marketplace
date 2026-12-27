<?php
/** Small helpers used by templates. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function reloop_has_wc() { return class_exists( 'WooCommerce' ); }

function reloop_shop_url() {
	return reloop_has_wc() ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

function reloop_page_url( $slug, $fallback_anchor = '' ) {
	$p = get_page_by_path( $slug );
	if ( $p ) { return get_permalink( $p ); }
	return home_url( '/' ) . $fallback_anchor;
}

function reloop_logo() {
	if ( has_custom_logo() ) { return get_custom_logo(); }
	return '<a class="rl-logo" href="' . esc_url( home_url( '/' ) ) . '" rel="home"><img src="' . esc_url( RELOOP_URI . '/assets/img/logo.png' ) . '" width="150" height="111" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '"></a>';
}

function reloop_cart_count() {
	$n = ( reloop_has_wc() && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	echo '<span class="rl-cart-count" aria-label="' . esc_attr( sprintf( _n( '%d item in cart', '%d items in cart', $n, 'reloop' ), $n ) ) . '">' . esc_html( $n ) . '</span>';
}

function reloop_top_categories( $limit = 0 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) { return array(); }
	$args = array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false, 'orderby' => 'menu_order', 'exclude' => array( (int) get_option( 'default_product_cat' ) ) );
	if ( $limit ) { $args['number'] = $limit; }
	$terms = get_terms( $args );
	return is_wp_error( $terms ) ? array() : $terms;
}

/** Listing modes available for a product, based only on real product data. */
function reloop_modes( $product ) {
	$modes = array();
	if ( '' !== $product->get_price() ) { $modes[] = 'buy'; }
	if ( reloop_market_on() ) {
		if ( reloop_borrow_rate( $product->get_id() ) > 0 ) { $modes[] = 'borrow'; }
		if ( reloop_can_exchange( $product->get_id() ) ) { $modes[] = 'exchange'; }
	}
	return $modes;
}

function reloop_mode_label( $mode ) {
	$l = array( 'buy' => __( 'Buy', 'reloop' ), 'borrow' => __( 'Borrow', 'reloop' ), 'exchange' => __( 'Exchange', 'reloop' ) );
	return isset( $l[ $mode ] ) ? $l[ $mode ] : '';
}

/** Inline SVG icons (no external requests). */
function reloop_icon( $name ) {
	$p = array(
		'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>',
		'bag'      => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
		'menu'     => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'    => '<path d="m6 6 12 12M18 6 6 18"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'buy'      => '<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8a3 3 0 0 1 6 0"/>',
		'borrow'   => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/>',
		'exchange' => '<path d="M4 8h13l-3-3M20 16H7l3 3"/>',
		'leaf'     => '<path d="M5 19c0-9 5-14 14-14 0 9-5 14-14 14Z"/><path d="M5 19 13 11"/>',
		'shield'   => '<path d="M12 3 5 6v5c0 5 3 8 7 10 4-2 7-5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'loop'     => '<path d="M4 12a8 8 0 0 1 14-5l2 2M20 12a8 8 0 0 1-14 5l-2-2"/><path d="M20 4v5h-5M4 20v-5h5"/>',
		'box'      => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="m3 7.5 9 4.5 9-4.5M12 12v9"/>',
	);
	if ( ! isset( $p[ $name ] ) ) { return ''; }
	return '<svg class="rl-i" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/** Elegant placeholder shown when a product, category or hero has no image. */
function reloop_placeholder( $icon = 'box' ) {
	return '<div class="rl-ph" aria-hidden="true">' . reloop_icon( $icon ) . '</div>';
}

/** Menu fallback used until a menu is assigned. */
function reloop_fallback_menu() {
	echo '<ul class="rl-menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'reloop' ) . '</a></li>';
	echo '<li><a href="' . esc_url( reloop_shop_url() ) . '">' . esc_html__( 'Explore', 'reloop' ) . '</a></li>';
	echo '<li class="menu-item-has-children"><a href="' . esc_url( reloop_shop_url() ) . '">' . esc_html__( 'Categories', 'reloop' ) . '</a><ul class="sub-menu">';
	foreach ( reloop_top_categories() as $c ) {
		echo '<li><a href="' . esc_url( get_term_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
	}
	echo '</ul></li>';
	echo '<li><a href="' . esc_url( reloop_page_url( 'how-it-works', '#how-it-works' ) ) . '">' . esc_html__( 'How It Works', 'reloop' ) . '</a></li>';
	echo '<li><a href="' . esc_url( reloop_page_url( 'about', '#trust' ) ) . '">' . esc_html__( 'About', 'reloop' ) . '</a></li>';
	echo '</ul>';
}
