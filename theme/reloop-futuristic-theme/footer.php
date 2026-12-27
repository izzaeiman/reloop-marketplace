<?php if ( ! defined( 'ABSPATH' ) ) { exit; }
$email = reloop_opt( 'contact_email' ); $phone = reloop_opt( 'contact_phone' ); $addr = reloop_opt( 'contact_address' );
?>
<footer class="rl-footer">
	<div class="rl-wrap rl-footer__grid">
		<div class="rl-footer__brand">
			<img src="<?php echo esc_url( RELOOP_URI . '/assets/img/logo.png' ); ?>" width="120" height="89" alt="RELOOP" loading="lazy">
			<p><?php esc_html_e( 'Buy Less. Experience More.', 'reloop' ); ?><br><span><?php esc_html_e( 'A circular marketplace to buy, borrow or exchange useful products.', 'reloop' ); ?></span></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'reloop' ); ?>">
			<h2><?php esc_html_e( 'Explore', 'reloop' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) );
			} else {
				echo '<ul><li><a href="' . esc_url( reloop_shop_url() ) . '">' . esc_html__( 'Explore the store', 'reloop' ) . '</a></li><li><a href="' . esc_url( reloop_page_url( 'how-it-works', '#how-it-works' ) ) . '">' . esc_html__( 'How It Works', 'reloop' ) . '</a></li><li><a href="' . esc_url( reloop_page_url( 'about', '#trust' ) ) . '">' . esc_html__( 'About', 'reloop' ) . '</a></li><li><a href="' . esc_url( reloop_page_url( 'contact', '' ) ) . '">' . esc_html__( 'Contact', 'reloop' ) . '</a></li></ul>';
			}
			?>
		</nav>
		<div>
			<h2><?php esc_html_e( 'Categories', 'reloop' ); ?></h2>
			<ul>
				<?php foreach ( reloop_top_categories( 6 ) as $c ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $c ) ); ?>"><?php echo esc_html( $c->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div>
			<h2><?php esc_html_e( 'Contact', 'reloop' ); ?></h2>
			<ul>
				<?php if ( $email ) : ?><li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li><?php endif; ?>
				<?php if ( $phone ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li><?php endif; ?>
				<?php if ( $addr ) : ?><li><?php echo esc_html( $addr ); ?></li><?php endif; ?>
				<li><a href="<?php echo esc_url( reloop_page_url( 'contact', '' ) ); ?>"><?php esc_html_e( 'Send us a message', 'reloop' ); ?></a></li>
				<?php if ( ! $email && ! $phone && ! $addr && current_user_can( 'edit_theme_options' ) ) : ?><li class="rl-hint"><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=reloop_footer' ) ); ?>"><?php esc_html_e( 'Admin: add contact details in the Customizer', 'reloop' ); ?></a></li><?php endif; ?>
			</ul>
		</div>
	</div>
	<div class="rl-wrap rl-footer__bottom">
		<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> RELOOP</span>
		<nav aria-label="Policies" style="display:flex;gap:18px;flex-wrap:wrap">
			<a href="<?php echo esc_url( home_url( '/refund_returns/' ) ); ?>">Refund &amp; Returns Policy</a>
			<a href="<?php echo esc_url( home_url( '/trust-and-safety/' ) ); ?>">Trust &amp; Safety</a>
			<a href="<?php echo esc_url( home_url( '/help-and-faq/' ) ); ?>">Help &amp; FAQ</a>
			<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
			<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact Us</a>
		</nav>
		<a href="#top"><?php esc_html_e( 'Back to top', 'reloop' ); ?></a>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
