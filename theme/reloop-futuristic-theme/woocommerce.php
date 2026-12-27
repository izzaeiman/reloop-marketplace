<?php
/** Wrapper for WooCommerce shop, category, search and product pages. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$is_list = is_shop() || is_product_taxonomy() || is_search();
// phpcs:disable WordPress.Security.NonceVerification.Recommended
$access = isset( $_GET['access'] ) ? sanitize_key( wp_unslash( $_GET['access'] ) ) : '';
$cond   = isset( $_GET['condition'] ) ? sanitize_key( wp_unslash( $_GET['condition'] ) ) : '';
$minp   = isset( $_GET['min_price'] ) ? absint( $_GET['min_price'] ) : '';
$maxp   = isset( $_GET['max_price'] ) ? absint( $_GET['max_price'] ) : '';
$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
// phpcs:enable
?>
<div class="rl-pagehead"><div class="rl-wrap">
	<?php woocommerce_breadcrumb( array( 'delimiter' => ' / ', 'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'reloop' ) . '">', 'wrap_after' => '</nav>' ) ); ?>
	<?php if ( $is_list ) : ?><h1><?php echo is_search() ? esc_html( sprintf( __( 'Results for "%s"', 'reloop' ), get_search_query() ) ) : esc_html( woocommerce_page_title( false ) ); ?></h1><?php endif; ?>
</div></div>
<main id="main" class="rl-main rl-wrap">
<?php if ( $is_list ) : ?>
	<div class="rl-shop">
		<aside class="rl-filters" aria-label="<?php esc_attr_e( 'Filters', 'reloop' ); ?>">
			<details class="rl-filters__d" open>
				<summary><?php esc_html_e( 'Filter listings', 'reloop' ); ?></summary>
				<form method="get" action="<?php echo esc_url( is_search() ? home_url( '/' ) : ( is_product_taxonomy() && get_queried_object() ? get_term_link( get_queried_object() ) : reloop_shop_url() ) ); ?>">
					<?php if ( is_search() ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product"><?php endif; ?>
					<?php if ( $orderby ) : ?><input type="hidden" name="orderby" value="<?php echo esc_attr( $orderby ); ?>"><?php endif; ?>
					<?php if ( reloop_market_on() ) : ?>
					<fieldset><legend><?php esc_html_e( 'Access type', 'reloop' ); ?></legend>
						<?php foreach ( array( '' => __( 'All', 'reloop' ), 'borrow' => __( 'Borrow', 'reloop' ), 'exchange' => __( 'Exchange', 'reloop' ) ) as $k => $l ) : ?>
							<label><input type="radio" name="access" value="<?php echo esc_attr( $k ); ?>" <?php checked( $access, $k ); ?>> <?php echo esc_html( $l ); ?></label>
						<?php endforeach; ?>
					</fieldset>
					<?php endif; ?>
					<fieldset><legend><?php esc_html_e( 'Price', 'reloop' ); ?></legend>
						<div class="rl-row"><label class="screen-reader-text" for="f-min"><?php esc_html_e( 'Minimum price', 'reloop' ); ?></label><input id="f-min" type="number" min="0" name="min_price" placeholder="<?php esc_attr_e( 'Min', 'reloop' ); ?>" value="<?php echo esc_attr( $minp ); ?>"><label class="screen-reader-text" for="f-max"><?php esc_html_e( 'Maximum price', 'reloop' ); ?></label><input id="f-max" type="number" min="0" name="max_price" placeholder="<?php esc_attr_e( 'Max', 'reloop' ); ?>" value="<?php echo esc_attr( $maxp ); ?>"></div>
					</fieldset>
					<?php if ( reloop_market_on() ) : ?>
					<fieldset><legend><?php esc_html_e( 'Condition', 'reloop' ); ?></legend>
						<?php foreach ( array( '' => __( 'Any', 'reloop' ), 'new' => __( 'Like new', 'reloop' ), 'good' => __( 'Good', 'reloop' ), 'fair' => __( 'Fair', 'reloop' ) ) as $k => $l ) : ?>
							<label><input type="radio" name="condition" value="<?php echo esc_attr( $k ); ?>" <?php checked( $cond, $k ); ?>> <?php echo esc_html( $l ); ?></label>
						<?php endforeach; ?>
					</fieldset>
					<?php endif; ?>
					<button class="rl-btn rl-btn--block" type="submit"><?php esc_html_e( 'Apply filters', 'reloop' ); ?></button>
					<p class="rl-clear"><a href="<?php echo esc_url( reloop_shop_url() ); ?>"><?php esc_html_e( 'Clear all', 'reloop' ); ?></a></p>
				</form>
			</details>
		</aside>
		<div class="rl-shop__main"><?php woocommerce_content(); ?></div>
	</div>
<?php else : ?>
	<?php woocommerce_content(); ?>
<?php endif; ?>
</main>
<?php get_footer();
