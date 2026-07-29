<?php
/**
 * Main template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<div class="content-grid">
	<section class="posts-loop" aria-label="<?php esc_attr_e('Posts', 'johnny-lcars'); ?>">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<?php get_template_part('template-parts/content', get_post_type()); ?>
			<?php endwhile; ?>

			<nav class="pagination-wrap" aria-label="<?php esc_attr_e('Posts pagination', 'johnny-lcars'); ?>">
				<?php the_posts_pagination(array(
					'mid_size'  => 1,
					'prev_text' => __('Previous', 'johnny-lcars'),
					'next_text' => __('Next', 'johnny-lcars'),
				)); ?>
			</nav>
		<?php else : ?>
			<?php get_template_part('template-parts/content', 'none'); ?>
		<?php endif; ?>
	</section>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
