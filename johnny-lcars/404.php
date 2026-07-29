<?php
/**
 * 404 template.
 *
 * @package Johnny_LCARS
 */

get_header();
?>

<section class="not-found lcars-panel">
	<p class="eyebrow"><?php esc_html_e('Signal Lost', 'johnny-lcars'); ?></p>
	<h1><?php esc_html_e('No record found in the archive.', 'johnny-lcars'); ?></h1>
	<p><?php esc_html_e('Try another query or return to the main command screen.', 'johnny-lcars'); ?></p>
	<?php get_search_form(); ?>
</section>

<?php
get_footer();
