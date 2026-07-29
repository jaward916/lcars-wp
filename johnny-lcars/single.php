<?php
/**
 * Single post template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<div class="content-grid content-grid--single">
	<section class="posts-loop">
		<?php
		while (have_posts()) :
			the_post();
			get_template_part('template-parts/content', 'single');

			the_post_navigation(array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous log', 'johnny-lcars') . '</span><span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__('Next log', 'johnny-lcars') . '</span><span class="nav-title">%title</span>',
			));

			if (comments_open() || get_comments_number()) {
				comments_template();
			}
		endwhile;
		?>
	</section>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
