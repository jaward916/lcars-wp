<?php
/**
 * Page template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<section class="page-panel">
	<?php
	while (have_posts()) :
		the_post();
		get_template_part('template-parts/content', 'page');

		if (comments_open() || get_comments_number()) {
			comments_template();
		}
	endwhile;
	?>
</section>

<?php
get_footer();
