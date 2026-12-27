<?php
/**
 * Optional marketplace layer on top of WooCommerce.
 *
 * Honest scope: WooCommerce itself only sells. This file adds three simple, real features that
 * work with standard WooCommerce data:
 *  - Borrow: a dated cart line priced rate x days, plus a refundable deposit fee.
 *  - Exchange: an offer form that emails the product owner.
 *  - Filters for access type and condition.
 * It does NOT manage availability calendars, return tracking or deposit refunds. Handle those
 * manually or with a booking plugin.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function reloop_market_on() { return (bool) get_theme_mod( 'reloop_market_features', true ); }
function reloop_borrow_rate( $id ) { return (float) get_post_meta( $id, '_reloop_borrow_rate', true ); }
function reloop_deposit( $id ) { return (float) get_post_meta( $id, '_reloop_deposit', true ); }
function reloop_can_exchange( $id ) { return 'yes' === get_post_meta( $id, '_reloop_exchange', true ); }

/* ---------- Product fields in the dashboard ---------- */
add_action( 'woocommerce_product_options_general_product_data', function () {
	if ( ! reloop_market_on() ) { return; }
	echo '<div class="options_group"><p class="form-field"><strong>RELOOP listing options</strong></p>';
	woocommerce_wp_text_input( array( 'id' => '_reloop_borrow_rate', 'label' => 'Borrow rate per day', 'type' => 'number', 'custom_attributes' => array( 'step' => 'any', 'min' => '0' ), 'desc_tip' => true, 'description' => 'Leave empty if this item cannot be borrowed.' ) );
	woocommerce_wp_text_input( array( 'id' => '_reloop_deposit', 'label' => 'Refundable deposit', 'type' => 'number', 'custom_attributes' => array( 'step' => 'any', 'min' => '0' ), 'desc_tip' => true, 'description' => 'Charged with a borrow order. You refund it yourself when the item is returned.' ) );
	woocommerce_wp_checkbox( array( 'id' => '_reloop_exchange', 'label' => 'Open to exchange', 'description' => 'Shows an exchange offer form on the product page.' ) );
	woocommerce_wp_select( array( 'id' => '_reloop_condition', 'label' => 'Condition', 'options' => array( '' => 'Not stated', 'new' => 'Like new', 'good' => 'Good', 'fair' => 'Fair' ) ) );
	woocommerce_wp_text_input( array( 'id' => '_reloop_location', 'label' => 'Location' ) );
	echo '</div>';
} );
add_action( 'woocommerce_process_product_meta', function ( $id ) {
	if ( ! current_user_can( 'edit_post', $id ) ) { return; }
	// Nonce is verified by WooCommerce before this hook runs.
	foreach ( array( '_reloop_borrow_rate', '_reloop_deposit' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$v = wc_clean( wp_unslash( $_POST[ $k ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			'' === $v ? delete_post_meta( $id, $k ) : update_post_meta( $id, $k, max( 0, (float) $v ) );
		}
	}
	foreach ( array( '_reloop_condition', '_reloop_location' ) as $k ) {
		if ( isset( $_POST[ $k ] ) ) { update_post_meta( $id, $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ); } // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
	update_post_meta( $id, '_reloop_exchange', isset( $_POST['_reloop_exchange'] ) ? 'yes' : 'no' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
} );

/* A product with a borrow rate but no buy price can still be borrowed. */
add_filter( 'woocommerce_is_purchasable', function ( $ok, $product ) {
	if ( ! $ok && reloop_market_on() && $product->exists() && 'publish' === $product->get_status() && reloop_borrow_rate( $product->get_id() ) > 0 && $product->is_in_stock() ) {
		return true;
	}
	return $ok;
}, 10, 2 );

/* ---------- Archive filters ---------- */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! reloop_has_wc() || ! ( is_shop() || is_product_taxonomy() ) || ! reloop_market_on() ) { return; }
	$meta = (array) $q->get( 'meta_query' );
	$access = isset( $_GET['access'] ) ? sanitize_key( wp_unslash( $_GET['access'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'borrow' === $access ) {
		$meta[] = array( 'key' => '_reloop_borrow_rate', 'value' => 0, 'type' => 'NUMERIC', 'compare' => '>' );
	} elseif ( 'exchange' === $access ) {
		$meta[] = array( 'key' => '_reloop_exchange', 'value' => 'yes' );
	}
	$cond = isset( $_GET['condition'] ) ? sanitize_key( wp_unslash( $_GET['condition'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $cond, array( 'new', 'good', 'fair' ), true ) ) {
		$meta[] = array( 'key' => '_reloop_condition', 'value' => $cond );
	}
	if ( $meta ) { $q->set( 'meta_query', $meta ); }
} );

/* ---------- Product page: access selector ---------- */
add_action( 'woocommerce_before_add_to_cart_button', function () {
	global $product;
	if ( ! reloop_market_on() || ! $product->is_type( 'simple' ) ) { return; }
	$id = $product->get_id();
	$modes = reloop_modes( $product );
	if ( count( $modes ) < 2 && ! in_array( 'borrow', $modes, true ) ) { return; }
	$rate = reloop_borrow_rate( $id );
	$dep  = reloop_deposit( $id );
	$sym  = html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' );
	?>
	<div class="rl-box" id="rl-box" data-rate="<?php echo esc_attr( $rate ); ?>" data-deposit="<?php echo esc_attr( $dep ); ?>" data-symbol="<?php echo esc_attr( $sym ); ?>" data-decimals="<?php echo esc_attr( wc_get_price_decimals() ); ?>" data-default="<?php echo esc_attr( $modes[0] ); ?>">
		<fieldset class="rl-modes">
			<legend class="screen-reader-text"><?php esc_html_e( 'How do you want it?', 'reloop' ); ?></legend>
			<?php foreach ( $modes as $m ) : ?>
				<label class="rl-mode rl-mode--<?php echo esc_attr( $m ); ?>">
					<input type="radio" name="reloop_mode" value="<?php echo esc_attr( $m ); ?>" <?php checked( $m, $modes[0] ); ?>>
					<span class="rl-mode__ic"><?php echo reloop_icon( $m ); // phpcs:ignore ?></span>
					<span class="rl-mode__t"><?php echo esc_html( reloop_mode_label( $m ) ); ?></span>
					<small><?php
					if ( 'buy' === $m ) { echo wp_kses_post( wc_price( $product->get_price() ) ); }
					elseif ( 'borrow' === $m ) { echo wp_kses_post( wc_price( $rate ) ) . ' / ' . esc_html__( 'day', 'reloop' ); }
					else { esc_html_e( 'Make an offer', 'reloop' ); }
					?></small>
				</label>
			<?php endforeach; ?>
		</fieldset>
		<?php if ( in_array( 'buy', $modes, true ) ) : ?>
			<div class="rl-panel" data-panel="buy"><p class="rl-note"><?php esc_html_e( 'Pay the listed price and the item is yours.', 'reloop' ); ?></p></div>
		<?php endif; ?>
		<?php if ( in_array( 'borrow', $modes, true ) ) : ?>
			<div class="rl-panel" data-panel="borrow">
				<div class="rl-dates">
					<div><label for="reloop_start"><?php esc_html_e( 'Pick up', 'reloop' ); ?></label><input type="date" id="reloop_start" name="reloop_start"></div>
					<div><label for="reloop_end"><?php esc_html_e( 'Return', 'reloop' ); ?></label><input type="date" id="reloop_end" name="reloop_end"></div>
				</div>
				<p class="rl-calc" id="rl-calc" aria-live="polite"><?php esc_html_e( 'Choose your dates to see the price.', 'reloop' ); ?></p>
				<p class="rl-note"><?php esc_html_e( 'A refundable deposit is added to your order and returned when the item is back in the same condition.', 'reloop' ); ?></p>
			</div>
		<?php endif; ?>
		<?php if ( in_array( 'exchange', $modes, true ) ) : ?>
			<div class="rl-panel" data-panel="exchange"><p class="rl-note"><?php esc_html_e( 'The owner is open to a swap. Describe what you can offer in the form below.', 'reloop' ); ?></p></div>
		<?php endif; ?>
	</div>
	<?php
} );

add_action( 'woocommerce_after_add_to_cart_form', function () {
	global $product;
	if ( ! reloop_market_on() || ! reloop_can_exchange( $product->get_id() ) ) { return; }
	?>
	<form class="rl-form rl-box" id="rl-exchange" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
		<h3><?php esc_html_e( 'Make an exchange offer', 'reloop' ); ?></h3>
		<input type="hidden" name="action" value="reloop_offer">
		<input type="hidden" name="product_id" value="<?php echo esc_attr( $product->get_id() ); ?>">
		<?php wp_nonce_field( 'reloop_offer', 'reloop_nonce' ); reloop_honeypot(); ?>
		<div><label for="ex-name"><?php esc_html_e( 'Your name', 'reloop' ); ?></label><input id="ex-name" type="text" name="name" autocomplete="name" required></div>
		<div><label for="ex-email"><?php esc_html_e( 'Your email', 'reloop' ); ?></label><input id="ex-email" type="email" name="email" autocomplete="email" required></div>
		<div><label for="ex-offer"><?php esc_html_e( 'What would you like to offer?', 'reloop' ); ?></label><textarea id="ex-offer" name="offer" rows="3" required></textarea></div>
		<button class="rl-btn" type="submit"><?php esc_html_e( 'Send offer', 'reloop' ); ?></button>
	</form>
	<?php
} );

add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! reloop_market_on() ) { return; }
	$loc  = get_post_meta( $product->get_id(), '_reloop_location', true );
	$cond = get_post_meta( $product->get_id(), '_reloop_condition', true );
	$labels = array( 'new' => __( 'Like new', 'reloop' ), 'good' => __( 'Good', 'reloop' ), 'fair' => __( 'Fair', 'reloop' ) );
	if ( ! $loc && ! isset( $labels[ $cond ] ) ) { return; }
	echo '<ul class="rl-facts">';
	if ( isset( $labels[ $cond ] ) ) { echo '<li><span>' . esc_html__( 'Condition', 'reloop' ) . '</span><b>' . esc_html( $labels[ $cond ] ) . '</b></li>'; }
	if ( $loc ) { echo '<li><span>' . esc_html__( 'Location', 'reloop' ) . '</span><b>' . esc_html( $loc ) . '</b></li>'; }
	echo '</ul>';
}, 35 );

/* ---------- Cart: borrow data, price, deposit ---------- */
function reloop_posted_borrow() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the add-to-cart request.
	$mode = isset( $_POST['reloop_mode'] ) ? sanitize_key( wp_unslash( $_POST['reloop_mode'] ) ) : '';
	if ( 'borrow' !== $mode ) { return null; }
	$ts = isset( $_POST['reloop_start'] ) ? strtotime( sanitize_text_field( wp_unslash( $_POST['reloop_start'] ) ) ) : 0;
	$te = isset( $_POST['reloop_end'] ) ? strtotime( sanitize_text_field( wp_unslash( $_POST['reloop_end'] ) ) ) : 0;
	// phpcs:enable
	return array( $ts, $te );
}

add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( ! reloop_market_on() ) { return $ok; }
	$b = reloop_posted_borrow();
	if ( null !== $b ) {
		if ( ! $b[0] || ! $b[1] || $b[1] < $b[0] || $b[0] < strtotime( 'today' ) ) {
			wc_add_notice( __( 'Please choose valid pick-up and return dates to borrow this item.', 'reloop' ), 'error' );
			return false;
		}
		if ( reloop_borrow_rate( $product_id ) <= 0 ) { return false; }
		return $ok;
	}
	$p = wc_get_product( $product_id );
	if ( $p && '' === $p->get_price() ) {
		wc_add_notice( __( 'This item is for borrowing only. Choose your dates and select Borrow.', 'reloop' ), 'error' );
		return false;
	}
	return $ok;
}, 10, 2 );

add_filter( 'woocommerce_add_cart_item_data', function ( $data, $product_id ) {
	if ( ! reloop_market_on() ) { return $data; }
	$b = reloop_posted_borrow();
	if ( $b && $b[0] && $b[1] && $b[1] >= $b[0] && reloop_borrow_rate( $product_id ) > 0 ) {
		$data['reloop'] = array( 'mode' => 'borrow', 'start' => gmdate( 'Y-m-d', $b[0] ), 'end' => gmdate( 'Y-m-d', $b[1] ), 'days' => (int) round( ( $b[1] - $b[0] ) / DAY_IN_SECONDS ) + 1 );
	}
	return $data;
}, 10, 2 );

add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) { return; }
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['reloop']['days'] ) ) {
			$item['data']->set_price( reloop_borrow_rate( $item['product_id'] ) * (int) $item['reloop']['days'] );
		}
	}
} );

add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) { return; }
	$dep = 0;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['reloop']['days'] ) ) { $dep += reloop_deposit( $item['product_id'] ) * $item['quantity']; }
	}
	if ( $dep > 0 ) { $cart->add_fee( __( 'Refundable deposit', 'reloop' ), $dep, false ); }
} );

add_filter( 'woocommerce_get_item_data', function ( $data, $item ) {
	if ( ! empty( $item['reloop']['days'] ) ) {
		$data[] = array( 'key' => __( 'Access', 'reloop' ), 'value' => __( 'Borrow', 'reloop' ) );
		$data[] = array( 'key' => __( 'Dates', 'reloop' ), 'value' => $item['reloop']['start'] . ' → ' . $item['reloop']['end'] . ' (' . (int) $item['reloop']['days'] . ' ' . __( 'days', 'reloop' ) . ')' );
	}
	return $data;
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $line, $key, $values ) {
	if ( ! empty( $values['reloop']['days'] ) ) {
		$line->add_meta_data( __( 'Access', 'reloop' ), __( 'Borrow', 'reloop' ) );
		$line->add_meta_data( __( 'Borrow dates', 'reloop' ), $values['reloop']['start'] . ' to ' . $values['reloop']['end'] );
	}
}, 10, 3 );
