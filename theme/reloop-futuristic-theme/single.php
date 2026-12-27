<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
while ( have_posts() ) : the_post(); ?>
<div class="rl-pagehead"><div class="rl-wrap"><p class="woocommerce-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'reloop' ); ?></a> / <?php the_title(); ?></p><h1><?php the_title(); ?></h1><p class="rl-meta"><?php echo esc_html( get_the_date() ); ?></p></div></div>
<main id="main" class="rl-main rl-wrap">
	<article <?php post_class( 'rl-content' ); ?>>
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'rl-post-img' ) ); } ?>
		<?php the_content(); ?>
		<?php wp_link_pages(); ?>
	</article>
	<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
</main>
<?php endwhile;
get_footer();
