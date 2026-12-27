<?php
/**
 * Optional dashboard tools: Appearance > RELOOP Setup.
 *  1. Create missing pages and a menu (never overwrites existing ones).
 *  2. Add or remove demo products (every demo item is tagged so removal is exact).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_menu', function () {
	add_theme_page( __( 'RELOOP Setup', 'reloop' ), __( 'RELOOP Setup', 'reloop' ), 'manage_options', 'reloop-setup', 'reloop_setup_page' );
} );

function reloop_setup_page() {
	if ( ! current_user_can( 'manage_options' ) ) { return; }
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$msg = isset( $_GET['msg'] ) ? sanitize_text_field( wp_unslash( $_GET['msg'] ) ) : '';
	$demo_count = reloop_has_wc() ? count( get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_reloop_demo', 'fields' => 'ids', 'numberposts' => -1 ) ) ) : 0;
	echo '<div class="wrap"><h1>' . esc_html__( 'RELOOP Setup', 'reloop' ) . '</h1>';
	if ( $msg ) { echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $msg ) . '</p></div>'; }
	if ( ! reloop_has_wc() ) { echo '<div class="notice notice-warning"><p>' . esc_html__( 'WooCommerce is not active. Install it from Plugins > Add New to use the shop features.', 'reloop' ) . '</p></div>'; }

	echo '<h2>1. Pages and menu</h2><p>Creates Home, How It Works, About and Contact pages and a main menu only if they do not exist yet, and sets Home as your front page. Existing pages, menus and WooCommerce settings are not changed.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="reloop_setup_pages">';
	wp_nonce_field( 'reloop_setup_pages', 'reloop_nonce' );
	submit_button( __( 'Create pages and menu', 'reloop' ), 'primary', 'submit', false );
	echo '</form>';

	echo '<h2>2. Demo products (optional)</h2><p>Adds five categories and eight example listings so you can see the design filled in. They have no photos. Every demo item is tagged, so removing them is one click and never touches your own products.</p>';
	echo '<p><strong>' . esc_html( sprintf( _n( '%d demo product currently on the site.', '%d demo products currently on the site.', $demo_count, 'reloop' ), $demo_count ) ) . '</strong></p>';
	foreach ( array( 'add' => array( __( 'Add demo products', 'reloop' ), 'secondary' ), 'remove' => array( __( 'Remove demo products', 'reloop' ), 'delete' ) ) as $act => $btn ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin-right:10px"><input type="hidden" name="action" value="reloop_demo"><input type="hidden" name="do" value="' . esc_attr( $act ) . '">';
		wp_nonce_field( 'reloop_demo', 'reloop_nonce' );
		submit_button( $btn[0], $btn[1], 'submit', false, ( ! reloop_has_wc() ) ? array( 'disabled' => 'disabled' ) : array() );
		echo '</form>';
	}
	echo '</div>';
}

function reloop_admin_check( $action ) {
	if ( ! current_user_can( 'manage_options' ) || empty( $_POST['reloop_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['reloop_nonce'] ) ), $action ) ) {
		wp_die( esc_html__( 'Not allowed.', 'reloop' ), '', array( 'response' => 403 ) );
	}
}
function reloop_admin_back( $msg ) {
	wp_safe_redirect( add_query_arg( array( 'page' => 'reloop-setup', 'msg' => rawurlencode( $msg ) ), admin_url( 'themes.php' ) ) );
	exit;
}

function reloop_make_page( $title, $slug, $content ) {
	$p = get_page_by_path( $slug );
	if ( $p ) { return $p->ID; }
	return wp_insert_post( array( 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_status' => 'publish', 'post_type' => 'page' ) );
}

add_action( 'admin_post_reloop_setup_pages', function () {
	reloop_admin_check( 'reloop_setup_pages' );
	$home  = reloop_make_page( 'Home', 'home', '' );
	$how   = reloop_make_page( 'How It Works', 'how-it-works', '<h2>Buy, borrow or exchange</h2><p><strong>Buy</strong> something outright, <strong>borrow</strong> it for the days you need it, or <strong>exchange</strong> it for something you own. Browse the store, open a product and choose the option shown on its page.</p><h3>Borrowing</h3><p>Pick your pick-up and return dates. You pay the daily rate for those days plus a refundable deposit, which is returned after the item is back in the same condition.</p><h3>Exchanging</h3><p>On listings marked Exchange, describe what you can offer. The owner receives your offer by email and replies to you directly.</p>' );
	$about = reloop_make_page( 'About', 'about', '<p>RELOOP is a circular-commerce marketplace built around one idea: <strong>Buy Less. Experience More.</strong> Many useful things sit unused after a short time. RELOOP lets people share them, so access matters more than ownership.</p><p>Edit this page from Pages > About to tell your own story.</p>' );
	$contact = reloop_make_page( 'Contact', 'contact', '<p>Questions, feedback or a problem with an order? Send us a message and we will reply by email.</p>[reloop_contact]' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	if ( ! wp_get_nav_menu_object( 'RELOOP Main' ) ) {
		$mid  = wp_create_nav_menu( 'RELOOP Main' );
		$item = function ( $t, $args = array() ) use ( $mid ) {
			return wp_update_nav_menu_item( $mid, 0, array_merge( array( 'menu-item-title' => $t, 'menu-item-status' => 'publish' ), $args ) );
		};
		$item( 'Home', array( 'menu-item-url' => home_url( '/' ), 'menu-item-type' => 'custom' ) );
		$item( 'Explore', array( 'menu-item-url' => reloop_shop_url(), 'menu-item-type' => 'custom' ) );
		$cat = $item( 'Categories', array( 'menu-item-url' => reloop_shop_url(), 'menu-item-type' => 'custom' ) );
		foreach ( reloop_top_categories() as $c ) {
			$item( $c->name, array( 'menu-item-object' => 'product_cat', 'menu-item-object-id' => $c->term_id, 'menu-item-type' => 'taxonomy', 'menu-item-parent-id' => $cat ) );
		}
		$item( 'How It Works', array( 'menu-item-object' => 'page', 'menu-item-object-id' => $how, 'menu-item-type' => 'post_type' ) );
		$item( 'About', array( 'menu-item-object' => 'page', 'menu-item-object-id' => $about, 'menu-item-type' => 'post_type' ) );
		$locs = get_theme_mod( 'nav_menu_locations', array() );
		$locs['primary'] = $mid;
		set_theme_mod( 'nav_menu_locations', $locs );
	}
	reloop_admin_back( __( 'Pages and menu are ready. Categories shown in the menu are the ones that exist now; edit the menu under Appearance > Menus any time.', 'reloop' ) );
} );

add_action( 'admin_post_reloop_demo', function () {
	reloop_admin_check( 'reloop_demo' );
	if ( ! reloop_has_wc() ) { reloop_admin_back( __( 'WooCommerce is not active.', 'reloop' ) ); }
	$do = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';

	if ( 'remove' === $do ) {
		$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_reloop_demo', 'fields' => 'ids', 'numberposts' => -1 ) );
		foreach ( $ids as $id ) { wp_delete_post( $id, true ); }
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'meta_key' => '_reloop_demo' ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $t ) { if ( 0 === (int) $t->count ) { wp_delete_term( $t->term_id, 'product_cat' ); } }
		}
		reloop_admin_back( sprintf( __( 'Removed %d demo products.', 'reloop' ), count( $ids ) ) );
	}

	$cats = array();
	foreach ( array( 'Fashion', 'Technology', 'Study Essentials', 'Outdoor Gear', 'Home Essentials' ) as $name ) {
		$t = term_exists( $name, 'product_cat' );
		if ( ! $t ) {
			$t = wp_insert_term( $name, 'product_cat' );
			if ( ! is_wp_error( $t ) ) { add_term_meta( $t['term_id'], '_reloop_demo', 1, true ); }
		}
		if ( ! is_wp_error( $t ) ) { $cats[ $name ] = is_array( $t ) ? (int) $t['term_id'] : (int) $t; }
	}
	// title, category, buy price, borrow/day, deposit, exchange, condition, location
	$items = array(
		array( 'Canon DSLR Camera with 18-55mm Lens', 'Technology', 120000, 3500, 20000, true, 'good', 'Lahore' ),
		array( 'Arduino Starter Kit', 'Study Essentials', 4500, 300, 1000, true, 'good', 'Islamabad' ),
		array( 'Four-Person Camping Tent', 'Outdoor Gear', 12000, 800, 3000, true, 'fair', 'Rawalpindi' ),
		array( 'Formal Blazer, Medium', 'Fashion', 6000, 500, 1000, true, 'new', 'Islamabad' ),
		array( 'Epson Portable Projector', 'Technology', 45000, 1000, 8000, false, 'good', 'Islamabad' ),
		array( 'Scientific Calculator (Casio fx-991)', 'Study Essentials', 3500, 0, 0, true, 'good', 'Islamabad' ),
		array( 'Compact Desk Lamp', 'Home Essentials', 2500, 0, 0, false, 'new', 'Lahore' ),
		array( 'Trekking Backpack 50L', 'Outdoor Gear', 9000, 400, 1500, false, 'good', 'Rawalpindi' ),
	);
	$n = 0;
	foreach ( $items as $i => $it ) {
		$p = new WC_Product_Simple();
		$p->set_name( $it[0] );
		$p->set_status( 'publish' );
		$p->set_regular_price( (string) $it[2] );
		$p->set_featured( $i < 6 );
		$p->set_short_description( 'Demo listing. Replace this text from the product editor.' );
		$p->set_description( 'Demo listing created by RELOOP Setup. Edit or delete it from Products, or remove all demo items from Appearance > RELOOP Setup.' );
		if ( isset( $cats[ $it[1] ] ) ) { $p->set_category_ids( array( $cats[ $it[1] ] ) ); }
		$pid = $p->save();
		if ( $it[3] > 0 ) { update_post_meta( $pid, '_reloop_borrow_rate', $it[3] ); update_post_meta( $pid, '_reloop_deposit', $it[4] ); }
		update_post_meta( $pid, '_reloop_exchange', $it[5] ? 'yes' : 'no' );
		update_post_meta( $pid, '_reloop_condition', $it[6] );
		update_post_meta( $pid, '_reloop_location', $it[7] );
		update_post_meta( $pid, '_reloop_demo', 1 );
		$n++;
	}
	reloop_admin_back( sprintf( __( 'Added %d demo products.', 'reloop' ), $n ) );
} );
