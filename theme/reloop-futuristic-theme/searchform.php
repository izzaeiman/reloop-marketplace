<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<form role="search" method="get" class="rl-searchform rl-searchform--inline" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="sf-<?php echo esc_attr( wp_unique_id() ); ?>"><?php esc_html_e( 'Search', 'reloop' ); ?></label>
	<input id="sf-<?php echo esc_attr( wp_unique_id() ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
	<button class="rl-btn" type="submit"><?php esc_html_e( 'Search', 'reloop' ); ?></button>
</form>
