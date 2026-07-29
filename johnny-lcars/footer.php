<?php
/**
 * Site footer.
 *
 * @package Johnny_LCARS
 */
?>
	</main>

	<footer class="site-footer" role="contentinfo">
		<div class="lcars-footer-bar" aria-hidden="true">
			<span></span><span></span><span></span>
		</div>
		<div class="site-footer__inner">
			<div>
				<p class="footer-label"><?php esc_html_e('End Transmission', 'johnny-lcars'); ?></p>
				<p>&copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?></p>
			</div>
			<?php
			wp_nav_menu(array(
				'theme_location' => 'footer',
				'menu_class'     => 'footer-menu',
				'container'      => 'nav',
				'fallback_cb'    => false,
			));
			?>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
