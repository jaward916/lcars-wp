<?php
/**
 * Search template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<header class="archive-header lcars-panel">
	<p class="eyebrow"><?php esc_html_e('Search Results', 'johnny-lcars'); ?></p>
	<h1 class="archive-title"><?php printf(esc_html__('Query: %s', 'johnny-lcars'), '<span>' . esc_html(get_search_query()) . '</span>'); ?></h1>
	<?php get_search_form(); ?>
</header>

<div class="content-grid">
	<section class="posts-loop">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<?php get_template_part('template-parts/content', 'search'); ?>
			<?php endwhile; ?>
			<nav class="pagination-wrap" aria-label="<?php esc_attr_e('Search pagination', 'johnny-lcars'); ?>">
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
