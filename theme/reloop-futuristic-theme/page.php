<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post();
	$wc = reloop_has_wc() && ( is_cart() || is_checkout() || is_account_page() );
	?>
<div class="rl-pagehead"><div class="rl-wrap">
	<nav class="woocommerce-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'reloop' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'reloop' ); ?></a> / <?php the_title(); ?></nav>
	<h1><?php the_title(); ?></h1>
</div></div>
<main id="main" class="rl-main rl-wrap">
	<?php if ( reloop_has_wc() && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) : ?>
		<ol class="rl-steps"><li><?php esc_html_e( 'Cart', 'reloop' ); ?></li><li class="on" aria-current="step"><?php esc_html_e( 'Details and payment', 'reloop' ); ?></li><li><?php esc_html_e( 'Confirmation', 'reloop' ); ?></li></ol>
	<?php endif; ?>
	<div class="rl-content <?php echo $wc ? 'rl-content--wide' : ''; ?>"><?php the_content(); ?></div>
</main>
<?php endwhile;
get_footer();
