<?php if ( ! defined( 'ABSPATH' ) || post_password_required() ) { return; } ?>
<section class="rl-comments" id="comments">
<?php if ( have_comments() ) : ?>
	<h2><?php echo esc_html( sprintf( _n( '%d comment', '%d comments', get_comments_number(), 'reloop' ), get_comments_number() ) ); ?></h2>
	<ol class="rl-comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'avatar_size' => 40 ) ); ?></ol>
	<?php the_comments_navigation(); ?>
<?php endif; comment_form(); ?>
</section>
