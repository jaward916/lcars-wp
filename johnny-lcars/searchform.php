<?php
/**
 * Search form.
 *
 * @package Johnny_LCARS
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
	<label>
		<span class="screen-reader-text"><?php esc_html_e('Search for:', 'johnny-lcars'); ?></span>
		<input type="search" class="search-field" placeholder="<?php esc_attr_e('Enter query', 'johnny-lcars'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s">
	</label>
	<button type="submit" class="search-submit"><?php esc_html_e('Search', 'johnny-lcars'); ?></button>
</form>
