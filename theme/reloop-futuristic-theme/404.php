<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<main id="main" class="rl-main rl-wrap rl-center">
	<h1><?php esc_html_e( 'That page has looped away', 'reloop' ); ?></h1>
	<p><?php esc_html_e( 'The page you wanted is not here. Try the store instead.', 'reloop' ); ?></p>
	<a class="rl-btn" href="<?php echo esc_url( reloop_shop_url() ); ?>"><?php esc_html_e( 'Explore the Store', 'reloop' ); ?></a>
</main>
<?php get_footer();
