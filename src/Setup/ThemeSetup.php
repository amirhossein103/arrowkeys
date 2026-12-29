<?php
declare(strict_types=1);
namespace ArrowKeys\Setup;
class ThemeSetup {
	public function register(): void {
		add_action( 'after_setup_theme', [ $this, 'afterSetupTheme' ] );
		add_action('widgets_init', [ $this, 'registerWidgets' ] );
	}

	function afterSetupTheme(): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-formats' );
		add_theme_support( 'html5',
			[
				'search-form',
				'caption',
				'comment-form',
				'comment-list',
				'gallery',
				'header',
				'style',
				'script',
			] );

		register_nav_menus([
			'primary' => __('منوی اصلی هدر', 'arrowkeys'),

			'footer_library' => __('فوتر - کتابخانه', 'arrowkeys'),

			'footer_about' => __('فوتر - درباره ArrowKeys', 'arrowkeys'),
		]);

		register_post_type('lesson', [
			'labels' => [
				'name'          => __('درس‌ها', 'arrowkeys'),
				'singular_name' => __('درس', 'arrowkeys'),
			],
			'public'       => true,
			'show_in_rest' => true,
			'has_archive' => true,
			'rewrite' => [
				'slug' => 'lessons',
			],
			'exclude_from_search' => false,
			'supports' => [
				'title',
				'editor',
				'excerpt',
				'thumbnail',
				'revisions',
				'author',
				'comments'
			],
			'menu_position' => 5,
			'menu_icon' => 'dashicons-book-alt',
		]);

		register_taxonomy('subject', ['lesson'], [
			'labels' => [
				'name'          => __('موضوعات', 'arrowkeys'),
				'singular_name' => __('موضوع', 'arrowkeys'),
			],
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite' => [
				'slug' => 'subject',
				'hierarchical' => true,
			],
		]);

	}
	function registerWidgets(): void {
		register_sidebar( [
			'name'          => __( 'Sidebar', 'arrowkeys' ),
			'id'            => 'sidebar-1',
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 id="%1$s" class="widget flex %2$s"><span class="widget-icon"></span>',
			'after_title'   => '</h3>',
		]);
	}
}