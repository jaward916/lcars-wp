<?php
/**
 * Main template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<section class="command-hero">
	<div class="command-hero__rail" aria-hidden="true">
		<span>47</span><span>1701</span><span>09</span>
	</div>
	<div class="command-hero__content">
		<p class="eyebrow"><?php esc_html_e('Library Computer Access', 'johnny-lcars'); ?></p>
		<h2><?php echo esc_html(get_bloginfo('name')); ?></h2>
		<p><?php echo esc_html(get_bloginfo('description') ?: __('Personal logs, technical notes, and field reports.', 'johnny-lcars')); ?></p>
	</div>
</section>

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
