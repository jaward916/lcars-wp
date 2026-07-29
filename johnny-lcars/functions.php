<?php
/**
 * Johnny LCARS theme setup.
 *
 * @package Johnny_LCARS
 */

if (!defined('ABSPATH')) {
	exit;
}

function johnny_lcars_setup() {
	load_theme_textdomain('johnny-lcars', get_template_directory() . '/languages');

	add_theme_support('automatic-feed-links');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('responsive-embeds');
	add_theme_support('align-wide');
	add_editor_style('assets/css/lcars.css');
	add_theme_support('custom-logo', array(
		'height'      => 96,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	));
	add_theme_support('html5', array(
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'search-form',
		'style',
		'script',
	));

	register_nav_menus(array(
		'primary' => __('Primary Command Menu', 'johnny-lcars'),
		'footer'  => __('Footer Utility Menu', 'johnny-lcars'),
	));
}
add_action('after_setup_theme', 'johnny_lcars_setup');

function johnny_lcars_content_width() {
	$GLOBALS['content_width'] = apply_filters('johnny_lcars_content_width', 920);
}
add_action('after_setup_theme', 'johnny_lcars_content_width', 0);

function johnny_lcars_widgets_init() {
	register_sidebar(array(
		'name'          => __('Sidebar Panels', 'johnny-lcars'),
		'id'            => 'sidebar-1',
		'description'   => __('Widgets appear as LCARS auxiliary panels beside archive and post content.', 'johnny-lcars'),
		'before_widget' => '<section id="%1$s" class="widget lcars-panel %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	));
}
add_action('widgets_init', 'johnny_lcars_widgets_init');

function johnny_lcars_enqueue_assets() {
	wp_enqueue_style(
		'johnny-lcars-fonts',
		'https://fonts.googleapis.com/css2?family=Antonio:wght@300;400;600;700&family=Share+Tech+Mono&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'johnny-lcars-style',
		get_template_directory_uri() . '/assets/css/lcars.css',
		array('johnny-lcars-fonts'),
		wp_get_theme()->get('Version')
	);

	wp_enqueue_script(
		'johnny-lcars-interface',
		get_template_directory_uri() . '/assets/js/interface.js',
		array(),
		wp_get_theme()->get('Version'),
		true
	);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'johnny_lcars_enqueue_assets');

function johnny_lcars_excerpt_more() {
	return '&hellip;';
}
add_filter('excerpt_more', 'johnny_lcars_excerpt_more');

function johnny_lcars_reading_time() {
	$word_count = str_word_count(wp_strip_all_tags(get_the_content()));
	$minutes    = max(1, (int) ceil($word_count / 220));

	return sprintf(
		/* translators: %d: estimated reading time in minutes. */
		_n('%d min read', '%d min read', $minutes, 'johnny-lcars'),
		$minutes
	);
}

function johnny_lcars_posted_on() {
	printf(
		'<span class="entry-date"><time datetime="%1$s">%2$s</time></span>',
		esc_attr(get_the_date(DATE_W3C)),
		esc_html(get_the_date())
	);
}

function johnny_lcars_posted_by() {
	printf(
		'<span class="entry-author">%1$s <a href="%2$s">%3$s</a></span>',
		esc_html__('By', 'johnny-lcars'),
		esc_url(get_author_posts_url(get_the_author_meta('ID'))),
		esc_html(get_the_author())
	);
}
