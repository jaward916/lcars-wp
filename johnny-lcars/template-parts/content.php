<?php
/**
 * Default post card.
 *
 * @package Johnny_LCARS
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('entry-card lcars-panel'); ?>>
	<div class="entry-card__accent" aria-hidden="true">
		<span><?php echo esc_html(get_the_date('m.d')); ?></span>
	</div>

	<div class="entry-card__body">
		<header class="entry-header">
			<p class="entry-meta">
				<?php johnny_lcars_posted_on(); ?>
				<span><?php echo esc_html(johnny_lcars_reading_time()); ?></span>
			</p>
			<?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
		</header>

		<?php if (has_post_thumbnail()) : ?>
			<a class="entry-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail('large'); ?>
			</a>
		<?php endif; ?>

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>

		<footer class="entry-footer">
			<?php
			$categories = get_the_category_list(esc_html__(' / ', 'johnny-lcars'));
			if ($categories) :
				?>
				<span class="cat-links"><?php echo wp_kses_post($categories); ?></span>
			<?php endif; ?>
			<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e('Open Log', 'johnny-lcars'); ?></a>
		</footer>
	</div>
</article>
