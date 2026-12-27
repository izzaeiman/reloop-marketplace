<?php
/** Exchange offer and contact forms (real emails through wp_mail). */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function reloop_redirect_back( $arg ) {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( $arg, remove_query_arg( array( 'offer', 'sent' ), $back ) ) );
	exit;
}

/** Block obvious bots (honeypot) and floods (one message per IP per 30 seconds). */
function reloop_form_guard( $nonce_action ) {
	if ( empty( $_POST['reloop_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['reloop_nonce'] ) ), $nonce_action ) ) {
		wp_die( esc_html__( 'This form expired. Please go back, refresh the page and try again.', 'reloop' ), '', array( 'response' => 403, 'back_link' => true ) );
	}
	if ( ! empty( $_POST['website'] ) ) { exit; }
	$key = 'reloop_rl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x' );
	if ( get_transient( $key ) ) {
		wp_die( esc_html__( 'Please wait a moment before sending another message.', 'reloop' ), '', array( 'response' => 429, 'back_link' => true ) );
	}
	set_transient( $key, 1, 30 );
}

function reloop_honeypot() {
	echo '<div class="rl-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

add_action( 'admin_post_nopriv_reloop_offer', 'reloop_handle_offer' );
add_action( 'admin_post_reloop_offer', 'reloop_handle_offer' );
function reloop_handle_offer() {
	reloop_form_guard( 'reloop_offer' );
	$pid   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$offer = isset( $_POST['offer'] ) ? sanitize_textarea_field( wp_unslash( $_POST['offer'] ) ) : '';
	if ( ! $pid || 'product' !== get_post_type( $pid ) || ! is_email( $email ) || '' === $offer ) { reloop_redirect_back( array( 'offer' => 'error' ) ); }
	$owner = get_userdata( (int) get_post_field( 'post_author', $pid ) );
	$to    = ( $owner && is_email( $owner->user_email ) ) ? $owner->user_email : get_option( 'admin_email' );
	$title = get_the_title( $pid );
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
	if ( $to !== get_option( 'admin_email' ) ) { $headers[] = 'Cc: ' . get_option( 'admin_email' ); }
	wp_mail( $to, 'RELOOP exchange offer: ' . $title, "Exchange offer for \"$title\"\n\nFrom: $name <$email>\n\n$offer", $headers );
	reloop_redirect_back( array( 'offer' => 'sent' ) );
}

add_action( 'admin_post_nopriv_reloop_contact', 'reloop_handle_contact' );
add_action( 'admin_post_reloop_contact', 'reloop_handle_contact' );
function reloop_handle_contact() {
	reloop_form_guard( 'reloop_contact' );
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$topic = isset( $_POST['topic'] ) ? sanitize_text_field( wp_unslash( $_POST['topic'] ) ) : 'General';
	$msg   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	if ( ! is_email( $email ) || '' === $msg ) { reloop_redirect_back( array( 'sent' => 'error' ) ); }
	$to = reloop_opt( 'contact_email' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );
	wp_mail( $to, 'RELOOP contact: ' . $topic, "From: $name <$email>\nTopic: $topic\n\n$msg", array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	reloop_redirect_back( array( 'sent' => '1' ) );
}

add_shortcode( 'reloop_contact', function () {
	ob_start();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['sent'] ) && '1' === $_GET['sent'] ) { echo '<p class="rl-notice" role="status">' . esc_html__( 'Thank you. Your message was sent and we will reply by email.', 'reloop' ) . '</p>'; }
	if ( isset( $_GET['sent'] ) && 'error' === $_GET['sent'] ) { echo '<p class="rl-notice rl-notice--err" role="alert">' . esc_html__( 'Please enter a valid email and a message.', 'reloop' ) . '</p>'; }
	// phpcs:enable
	?>
	<form class="rl-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="reloop_contact">
		<?php wp_nonce_field( 'reloop_contact', 'reloop_nonce' ); reloop_honeypot(); ?>
		<div><label for="c-name"><?php esc_html_e( 'Name', 'reloop' ); ?></label><input id="c-name" type="text" name="name" autocomplete="name" required></div>
		<div><label for="c-email"><?php esc_html_e( 'Email', 'reloop' ); ?></label><input id="c-email" type="email" name="email" autocomplete="email" required></div>
		<div><label for="c-topic"><?php esc_html_e( 'Topic', 'reloop' ); ?></label><select id="c-topic" name="topic"><option>General question</option><option>Problem with an order</option><option>Borrowing or deposit</option><option>Report an issue</option></select></div>
		<div><label for="c-msg"><?php esc_html_e( 'Message', 'reloop' ); ?></label><textarea id="c-msg" name="message" rows="5" required></textarea></div>
		<button class="rl-btn" type="submit"><?php esc_html_e( 'Send message', 'reloop' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
} );
