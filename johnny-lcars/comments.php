<?php
/**
 * Comments template.
 *
 * @package Johnny_LCARS
 */

if (post_password_required()) {
	return;
}
?>

<section id="comments" class="comments-area lcars-panel">
	<?php if (have_comments()) : ?>
		<h2 class="comments-title">
			<?php
			printf(
				esc_html(_nx('%1$s response to %2$s', '%1$s responses to %2$s', get_comments_number(), 'comments title', 'johnny-lcars')),
				esc_html(number_format_i18n(get_comments_number())),
				'<span>' . esc_html(get_the_title()) . '</span>'
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments(array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size' => 48,
			));
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if (!comments_open() && get_comments_number()) :
		?>
		<p class="no-comments"><?php esc_html_e('Responses are closed.', 'johnny-lcars'); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
