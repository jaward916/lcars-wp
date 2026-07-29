<?php
/**
 * No content template.
 *
 * @package Johnny_LCARS
 */
?>

<section class="no-results lcars-panel">
	<p class="eyebrow"><?php esc_html_e('Null Result', 'johnny-lcars'); ?></p>
	<h1><?php esc_html_e('Nothing matched the query.', 'johnny-lcars'); ?></h1>
	<p><?php esc_html_e('The database is quiet here. Try a broader search or return to the latest logs.', 'johnny-lcars'); ?></p>
	<?php get_search_form(); ?>
</section>
