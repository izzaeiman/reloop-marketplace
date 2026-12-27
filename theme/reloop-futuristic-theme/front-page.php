<?php
/** Homepage. Content comes from the Customizer, categories and WooCommerce products. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();

$shop = reloop_shop_url();
$how  = reloop_page_url( 'how-it-works', '#how-it-works' );
$img  = (int) reloop_opt( 'hero_image' );
?>

<main id="main" class="rl-home">

<section class="rl-hero">
    <div class="rl-wrap rl-hero__grid">
        <div class="rl-hero__copy">
            <p class="rl-eyebrow"><?php echo esc_html( reloop_opt( 'hero_eyebrow' ) ); ?></p>
            <h1><?php echo esc_html( reloop_opt( 'hero_title' ) ); ?></h1>
            <p class="rl-lead"><?php echo esc_html( reloop_opt( 'hero_text' ) ); ?></p>
            <div class="rl-actions">
                <a class="rl-btn rl-btn--lg" href="<?php echo esc_url( $shop ); ?>"><?php echo esc_html( reloop_opt( 'hero_cta1_label' ) ); ?> <?php echo reloop_icon( 'arrow' ); ?></a>
                <a class="rl-btn rl-btn--ghost rl-btn--lg" href="<?php echo esc_url( $how ); ?>"><?php echo esc_html( reloop_opt( 'hero_cta2_label' ) ); ?></a>
				<div class="rl-hero__search" style="margin-top:22px;max-width:520px"><?php echo do_shortcode( '[fibosearch]' ); ?></div>
            </div>
        </div>
        <div class="rl-hero__visual">
            <div class="rl-hero__media">
                <?php echo $img ? wp_get_attachment_image( $img, 'large', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ) : '<div class="rl-orb" aria-hidden="true"><span></span><span></span><span></span></div>'; ?>
            </div>
            <ul class="rl-console">
                <?php
                $modes = array(
                    'buy'      => array( __( 'Buy', 'reloop' ), __( 'Own it for good', 'reloop' ) ),
                    'borrow'   => array( __( 'Borrow', 'reloop' ), __( 'Use it for a few days', 'reloop' ) ),
                    'exchange' => array( __( 'Exchange', 'reloop' ), __( 'Swap for something you own', 'reloop' ) ),
                );
                foreach ( $modes as $k => $modes_text ) :
                    if ( ! reloop_market_on() && 'buy' !== $k ) { continue; }
                    $url = add_query_arg( 'access', $k, $shop );
                ?>
                    <li>
                        <a class="rl-console__item rl-mode--<?php echo esc_attr( $k ); ?>" href="<?php echo esc_url( 'buy' === $k ? $shop : $url ); ?>">
                            <span class="rl-mode__ic"><?php echo reloop_icon( $k ); ?></span>
                            <span><b><?php echo esc_html( $modes_text[0] ); ?></b><small><?php echo esc_html( $modes_text[1] ); ?></small></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<?php
$cats = reloop_top_categories( 6 );

$reloop_category_image_keys = array(
    'cameras-media'     => 'cameras_media',
    'events'            => 'events',
    'hostel'            => 'hostel',
    'lifestyle'         => 'lifestyle',
    'professional'      => 'professional',
    'project-equipment' => 'project_equipment',
);

if ( $cats ) :
?>
<section class="rl-section" id="categories">
    <div class="rl-wrap">
        <header class="rl-head">
            <div>
                <h2><?php echo esc_html( reloop_opt( 'category_title' ) ); ?></h2>
                <p><?php echo esc_html( reloop_opt( 'category_text' ) ); ?></p>
            </div>
        </header>

        <ul class="rl-cats">
            <?php foreach ( $cats as $c ) :
                $key = isset( $reloop_category_image_keys[ $c->slug ] )
                    ? $reloop_category_image_keys[ $c->slug ]
                    : '';

                $custom_image_id = $key
                    ? absint( get_theme_mod( 'reloop_category_image_' . $key, 0 ) )
                    : 0;

                $term_image_id = (int) get_term_meta( $c->term_id, 'thumbnail_id', true );
                $image_id = $custom_image_id ? $custom_image_id : $term_image_id;
            ?>
                <li>
                    <a class="rl-cat" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
                        <span class="rl-cat__media">
                            <?php
                            if ( $image_id ) {
                                echo wp_get_attachment_image(
                                    $image_id,
                                    'medium',
                                    false,
                                    array(
                                        'loading' => 'lazy',
                                        'alt'     => esc_attr( $c->name ),
                                    )
                                );
                            } else {
                                echo reloop_placeholder( 'box' );
                            }
                            ?>
                        </span>
                        <span class="rl-cat__name"><?php echo esc_html( $c->name ); ?><small class="rl-cat__count" style="display:block;font-size:.8rem;font-weight:400;opacity:.7;margin-top:4px"><?php echo esc_html( sprintf( _n( '%d item', '%d items', (int) $c->count, 'reloop' ), (int) $c->count ) ); ?></small></span>
                        <span class="rl-cat__go"><?php echo reloop_icon( 'arrow' ); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<section class="rl-section rl-section--tint" id="featured">
    <div class="rl-wrap">
        <header class="rl-head">
            <div>
                <h2><?php echo esc_html( reloop_opt( 'featured_title' ) ); ?></h2>
                <p><?php echo esc_html( reloop_opt( 'featured_text' ) ); ?></p>
            </div>
            <a class="rl-link" href="<?php echo esc_url( $shop ); ?>"><?php echo esc_html( reloop_opt( 'featured_link' ) ); ?> <?php echo reloop_icon( 'arrow' ); ?></a>
        </header>

        <?php
        if ( reloop_has_wc() ) {
            $count = (int) reloop_opt( 'featured_count' );
            $ids = array();

            if ( 'featured' === reloop_opt( 'featured_source' ) ) {
                $ids = wc_get_featured_product_ids();
            }

            $args = array(
                'post_type'           => 'product',
                'post_status'         => 'publish',
                'posts_per_page'      => $count,
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
            );

            $q = new WP_Query(
                $ids
                    ? array_merge( $args, array( 'post__in' => $ids, 'orderby' => 'post__in' ) )
                    : $args
            );

            if ( $ids && $q->post_count < $count ) {
                $more = new WP_Query(
                    array_merge(
                        $args,
                        array(
                            'post__not_in'  => $ids,
                            'posts_per_page' => $count - $q->post_count,
                        )
                    )
                );

                $q->posts = array_merge( $q->posts, $more->posts );
                $q->post_count = count( $q->posts );
            }

            if ( $q->have_posts() ) {
                echo '<ul class="products rl-grid">';
                while ( $q->have_posts() ) {
                    $q->the_post();
                    wc_get_template_part( 'content', 'product' );
                }
                echo '</ul>';
                wp_reset_postdata();
            } else {
                echo '<div class="rl-empty"><p>' . esc_html__( 'No products yet. Add your first product and it will appear here.', 'reloop' ) . '</p>';

                if ( current_user_can( 'edit_products' ) ) {
                    echo '<a class="rl-btn" href="' . esc_url( admin_url( 'post-new.php?post_type=product' ) ) . '">' . esc_html__( 'Add a product', 'reloop' ) . '</a> <a class="rl-btn rl-btn--ghost" href="' . esc_url( admin_url( 'themes.php?page=reloop-setup' ) ) . '">' . esc_html__( 'Add demo products', 'reloop' ) . '</a>';
                }

                echo '</div>';
            }
        } else {
            echo '<div class="rl-empty"><p>' . esc_html__( 'Install and activate WooCommerce to show your listings here.', 'reloop' ) . '</p></div>';
        }
        ?>
    </div>
</section>

<section class="rl-section rl-promo" id="sale">
	<div class="rl-wrap">
		<div style="background:#1f3d33;color:#fff;border-radius:24px;padding:40px 36px;margin-bottom:28px">
			<p style="letter-spacing:.15em;text-transform:uppercase;font-size:.8rem;opacity:.8;margin:0 0 8px">Winter sale</p>
			<h2 style="color:#fff;margin:0 0 10px">Up to 17% off student favourites</h2>
			<p style="margin:0 0 18px;max-width:640px">The Arduino Starter Kit, LED Ring Light Kit, Badminton Racket Set and Electric Kettle are on sale now. New to RELOOP? Use code <strong>WELCOME10</strong> at checkout for 10% off your first order.</p>
			<a class="rl-btn" style="background:#fff;color:#1f3d33" href="<?php echo esc_url( reloop_shop_url() ); ?>">Shop now</a>
		</div>
		<?php if ( function_exists( 'WC' ) ) { echo do_shortcode( '[sale_products limit="4" columns="4"]' ); } ?>
	</div>
</section>

<section class="rl-section" id="how-it-works">
    <div class="rl-wrap">
        <header class="rl-head">
            <div>
                <h2><?php echo esc_html( reloop_opt( 'how_title' ) ); ?></h2>
                <p><?php esc_html_e( 'Pick the option that fits the moment.', 'reloop' ); ?></p>
            </div>
        </header>

        <div class="rl-how">
            <article class="rl-feature rl-mode--buy">
                <span class="rl-mode__ic"><?php echo reloop_icon( 'buy' ); ?></span>
                <h3><?php esc_html_e( 'Buy', 'reloop' ); ?></h3>
                <p><?php esc_html_e( 'Take it home for good. Often a second-hand price for something that still has plenty of life.', 'reloop' ); ?></p>
            </article>

            <?php if ( reloop_market_on() ) : ?>
                <article class="rl-feature rl-mode--borrow">
                    <span class="rl-mode__ic"><?php echo reloop_icon( 'borrow' ); ?></span>
                    <h3><?php esc_html_e( 'Borrow', 'reloop' ); ?></h3>
                    <p><?php esc_html_e( 'Need it for a weekend or a project? Choose your dates and pay a daily rate plus a refundable deposit.', 'reloop' ); ?></p>
                </article>

                <article class="rl-feature rl-mode--exchange">
                    <span class="rl-mode__ic"><?php echo reloop_icon( 'exchange' ); ?></span>
                    <h3><?php esc_html_e( 'Exchange', 'reloop' ); ?></h3>
                    <p><?php esc_html_e( 'Swap something you no longer use for something you need. Send the owner an offer.', 'reloop' ); ?></p>
                </article>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="rl-trust" id="trust">
    <div class="rl-wrap rl-trust__grid">
        <div>
            <p class="rl-eyebrow rl-eyebrow--light"><?php esc_html_e( 'Why RELOOP', 'reloop' ); ?></p>
            <h2><?php echo esc_html( reloop_opt( 'trust_title' ) ); ?></h2>
            <p><?php echo esc_html( reloop_opt( 'trust_text' ) ); ?></p>
        </div>

        <ul class="rl-trust__list">
            <li><?php echo reloop_icon( 'loop' ); ?><div><b><?php esc_html_e( 'Reuse first', 'reloop' ); ?></b><span><?php esc_html_e( 'Things stay in use for longer.', 'reloop' ); ?></span></div></li>
            <li><?php echo reloop_icon( 'leaf' ); ?><div><b><?php esc_html_e( 'More affordable', 'reloop' ); ?></b><span><?php esc_html_e( 'Borrow or buy second-hand instead of paying new prices.', 'reloop' ); ?></span></div></li>
            <li><?php echo reloop_icon( 'shield' ); ?><div><b><?php esc_html_e( 'Clear terms', 'reloop' ); ?></b><span><?php esc_html_e( 'Prices, deposits and conditions are shown before you order.', 'reloop' ); ?></span></div></li>
        </ul>
    </div>
</section>

</main>

<?php get_footer(); ?>
