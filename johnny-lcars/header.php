<?php
/**
 * Site header.
 *
 * @package Johnny_LCARS
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'johnny-lcars'); ?></a>

<div class="site-shell">
	<header class="site-header" role="banner">
		<div class="lcars-frame-top" aria-hidden="true">
			<span></span><span></span><span></span><span></span>
		</div>

		<div class="site-header__inner">
			<div class="brand-stack">
				<div class="brand-mark" aria-hidden="true">LCARS</div>
				<div class="site-branding">
					<?php if (has_custom_logo()) : ?>
						<?php the_custom_logo(); ?>
					<?php endif; ?>
					<?php if (is_front_page() && is_home()) : ?>
						<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></h1>
					<?php else : ?>
						<p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a></p>
					<?php endif; ?>
					<?php
					$johnny_lcars_description = get_bloginfo('description', 'display');
					if ($johnny_lcars_description || is_customize_preview()) :
						?>
						<p class="site-description"><?php echo esc_html($johnny_lcars_description); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false">
				<span class="menu-toggle__bars" aria-hidden="true"></span>
				<span class="menu-toggle__text"><?php esc_html_e('Menu', 'johnny-lcars'); ?></span>
			</button>

			<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e('Primary', 'johnny-lcars'); ?>">
				<?php
				wp_nav_menu(array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'primary-menu',
					'container'      => false,
					'fallback_cb'    => 'wp_page_menu',
				));
				?>
			</nav>
		</div>
	</header>

	<main id="primary" class="site-main">
