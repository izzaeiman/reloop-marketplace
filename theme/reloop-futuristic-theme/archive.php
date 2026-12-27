<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header(); ?>
<div class="rl-pagehead"><div class="rl-wrap"><h1><?php the_archive_title(); ?></h1><?php the_archive_description( '<div class="rl-meta">', '</div>' ); ?></div></div>
<main id="main" class="rl-main rl-wrap">
<?php if ( have_posts() ) : ?>
	<div class="rl-posts">
	<?php while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'rl-post' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>" class="rl-post__img"><?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?></a><?php endif; ?>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<p class="rl-meta"><?php echo esc_html( get_the_date() ); ?></p>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; ?>
	</div>
	<?php the_posts_pagination(); ?>
<?php else : ?>
	<p><?php esc_html_e( 'Nothing here yet.', 'reloop' ); ?></p>
<?php endif; ?>
</main>
<?php get_footer();
