<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'reloop' ); ?></a>
<header class="rl-header" id="top">
	<div class="rl-wrap rl-header__row">
		<?php echo reloop_logo(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<nav class="rl-nav" id="rl-nav" aria-label="<?php esc_attr_e( 'Primary', 'reloop' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'rl-menu', 'fallback_cb' => 'reloop_fallback_menu', 'depth' => 2 ) ); ?>
			<a class="rl-btn rl-btn--sm rl-nav__cta" href="<?php echo esc_url( reloop_shop_url() ); ?>"><?php esc_html_e( 'Shop now', 'reloop' ); ?></a>
		</nav>
		<div class="rl-tools">
			<button class="rl-iconbtn" type="button" id="rl-search-toggle" aria-expanded="false" aria-controls="rl-search"><?php echo reloop_icon( 'search' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'reloop' ); ?></span></button>
			<?php if ( reloop_has_wc() ) : ?>
				<a class="rl-iconbtn" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo reloop_icon( 'user' ); // phpcs:ignore ?><span class="screen-reader-text"><?php echo is_user_logged_in() ? esc_html__( 'My account', 'reloop' ) : esc_html__( 'Log in', 'reloop' ); ?></span></a>
				<a class="rl-iconbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo reloop_icon( 'bag' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Cart', 'reloop' ); ?></span><?php reloop_cart_count(); ?></a>
			<?php endif; ?>
			<button class="rl-iconbtn rl-burger" type="button" id="rl-burger" aria-expanded="false" aria-controls="rl-nav"><?php echo reloop_icon( 'menu' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'reloop' ); ?></span></button>
		</div>
	</div>
	<div class="rl-searchbar" id="rl-search" hidden>
		<form class="rl-wrap rl-searchform" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="rl-s"><?php esc_html_e( 'Search the store', 'reloop' ); ?></label>
			<input id="rl-s" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search cameras, kits, tents...', 'reloop' ); ?>">
			<?php if ( reloop_has_wc() ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button class="rl-btn" type="submit"><?php esc_html_e( 'Search', 'reloop' ); ?></button>
		</form>
	</div>
</header>
