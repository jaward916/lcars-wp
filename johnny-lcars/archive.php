<?php
/**
 * Archive template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<header class="archive-header lcars-panel">
	<p class="eyebrow"><?php esc_html_e('Archive Query', 'johnny-lcars'); ?></p>
	<?php the_archive_title('<h1 class="archive-title">', '</h1>'); ?>
	<?php the_archive_description('<div class="archive-description">', '</div>'); ?>
</header>

<div class="content-grid">
	<section class="posts-loop">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<?php get_template_part('template-parts/content', get_post_type()); ?>
			<?php endwhile; ?>
			<nav class="pagination-wrap" aria-label="<?php esc_attr_e('Archive pagination', 'johnny-lcars'); ?>">
				<?php the_posts_pagination(); ?>
			</nav>
		<?php else : ?>
			<?php get_template_part('template-parts/content', 'none'); ?>
		<?php endif; ?>
	</section>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
