<?php
/**
 * Product card used on the homepage, shop, categories, search and related products.
 * Overrides WooCommerce's content-product.php (WC template version 9.4.0 structure).
 *
 * @package reloop
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) { return; }

$modes = reloop_modes( $product );
$rate  = reloop_market_on() ? reloop_borrow_rate( $product->get_id() ) : 0;
$terms = get_the_terms( $product->get_id(), 'product_cat' );
$cat   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$has_price = '' !== $product->get_price();
?>
<li <?php wc_product_class( 'rl-card', $product ); ?>>
	<a class="rl-card__media" href="<?php echo esc_url( get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $product->get_image_id() ) { echo wp_get_attachment_image( $product->get_image_id(), 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'class' => 'rl-card__img', 'alt' => '' ) ); } else { echo reloop_placeholder( 'box' ); } // phpcs:ignore ?>
		<?php if ( $product->is_on_sale() ) : ?><span class="rl-sale"><?php esc_html_e( 'Sale', 'reloop' ); ?></span><?php endif; ?>
	</a>
	<div class="rl-card__body">
		<div class="rl-card__meta">
			<?php if ( $cat ) : ?><span class="rl-card__cat"><?php echo esc_html( $cat ); ?></span><?php endif; ?>
			<span class="rl-tags">
				<?php foreach ( $modes as $m ) : ?><span class="rl-tag rl-tag--<?php echo esc_attr( $m ); ?>"><?php echo esc_html( strtoupper( reloop_mode_label( $m ) ) ); ?></span><?php endforeach; ?>
			</span>
		</div>
		<h3 class="rl-card__title"><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
		<div class="rl-card__prices">
			<?php if ( $has_price ) : ?>
				<div class="rl-price"><span class="rl-price__l"><?php esc_html_e( 'Buy', 'reloop' ); ?></span><span class="rl-price__v"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
			<?php endif; ?>
			<?php if ( $rate > 0 ) : ?>
				<div class="rl-price rl-price--borrow"><span class="rl-price__l"><?php esc_html_e( 'Borrow', 'reloop' ); ?></span><span class="rl-price__v"><?php echo wp_kses_post( wc_price( $rate ) ); ?><small> / <?php esc_html_e( 'day', 'reloop' ); ?></small></span></div>
			<?php endif; ?>
			<?php if ( ! $has_price && ! $rate ) : ?>
				<div class="rl-price"><span class="rl-price__v"><?php esc_html_e( 'See listing', 'reloop' ); ?></span></div>
			<?php endif; ?>
		</div>
		<?php if ( ! $product->is_in_stock() ) : ?><p class="rl-card__stock"><?php esc_html_e( 'Currently unavailable', 'reloop' ); ?></p><?php endif; ?>
	</div>
	<div class="rl-card__action">
		<?php
		if ( $has_price && $product->is_purchasable() && $product->is_in_stock() ) {
			// Real WooCommerce add-to-cart (AJAX for simple products, "Select options" for variable ones).
			woocommerce_template_loop_add_to_cart( array( 'class' => 'rl-btn rl-btn--block' ) );
		} else {
			$label = $rate > 0 ? __( 'View and borrow', 'reloop' ) : ( reloop_can_exchange( $product->get_id() ) && reloop_market_on() ? __( 'Make an offer', 'reloop' ) : __( 'View listing', 'reloop' ) );
			echo '<a class="rl-btn rl-btn--ghost rl-btn--block" href="' . esc_url( get_permalink() ) . '">' . esc_html( $label ) . '</a>';
		}
		?>
	</div>
</li>
