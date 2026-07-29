<?php
/**
 * Search result card.
 *
 * @package Johnny_LCARS
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('entry-card entry-card--compact lcars-panel'); ?>>
	<div class="entry-card__accent" aria-hidden="true">
		<span><?php echo esc_html(get_post_type()); ?></span>
	</div>
	<div class="entry-card__body">
		<header class="entry-header">
			<p class="entry-meta"><?php johnny_lcars_posted_on(); ?></p>
			<?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
		</header>
		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>
	</div>
</article>
