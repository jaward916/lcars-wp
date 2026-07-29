<?php
/**
 * Single post content.
 *
 * @package Johnny_LCARS
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('single-entry lcars-panel'); ?>>
	<header class="single-entry__header">
		<p class="eyebrow"><?php esc_html_e('Personal Log', 'johnny-lcars'); ?></p>
		<?php the_title('<h1 class="entry-title">', '</h1>'); ?>
		<p class="entry-meta">
			<?php johnny_lcars_posted_on(); ?>
			<?php johnny_lcars_posted_by(); ?>
			<span><?php echo esc_html(johnny_lcars_reading_time()); ?></span>
		</p>
	</header>

	<?php if (has_post_thumbnail()) : ?>
		<figure class="single-entry__image">
			<?php the_post_thumbnail('large'); ?>
		</figure>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(array(
			'before' => '<nav class="page-links">' . esc_html__('Pages:', 'johnny-lcars'),
			'after'  => '</nav>',
		));
		?>
	</div>

	<footer class="single-entry__footer">
		<?php the_tags('<span class="tag-links">', ' ', '</span>'); ?>
		<?php edit_post_link(esc_html__('Edit', 'johnny-lcars'), '<span class="edit-link">', '</span>'); ?>
	</footer>
</article>
