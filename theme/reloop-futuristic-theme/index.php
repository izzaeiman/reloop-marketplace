<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<div class="rl-pagehead"><div class="rl-wrap"><h1><?php echo is_search() ? esc_html( sprintf( __( 'Results for "%s"', 'reloop' ), get_search_query() ) ) : esc_html__( 'Latest', 'reloop' ); ?></h1></div></div>
<main id="main" class="rl-main rl-wrap">
<?php if ( have_posts() ) : ?>
	<div class="rl-posts">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'rl-post' ); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; ?>
	</div>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<p><?php esc_html_e( 'Nothing found. Try a different search.', 'reloop' ); ?></p>
	<?php get_search_form(); ?>
<?php endif; ?>
</main>
<?php get_footer();
