<?php
/**
 * Theme Setup
 *
 * Declares theme supports, registers nav menus and custom image sizes.
 * Child themes: hook into 'after_setup_theme' with a higher priority to
 * add/remove supports, or use the btx_nav_menus / btx_image_sizes filters.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// after_setup_theme
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_setup' ) ) :
	/**
	 * Set up theme defaults and register support for various WordPress features.
	 *
	 * @hook after_setup_theme
	 */
	function btx_setup(): void {

		// Translations (load before anything else).
		load_theme_textdomain( 'bertex-starter', BTX_DIR . '/languages' );

		// RSS feed links in <head>.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage <title>.
		add_theme_support( 'title-tag' );

		// Featured images on posts & pages.
		add_theme_support( 'post-thumbnails' );

		// Responsive embeds (iframes etc.).
		add_theme_support( 'responsive-embeds' );

		// Wide / full-width block alignment.
		add_theme_support( 'align-wide' );

		// Block editor stylesheet.
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor-style.css' );

		// Custom logo.
		add_theme_support(
			'custom-logo',
			apply_filters(
				'btx_custom_logo_args',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
					'header-text' => [ 'site-title', 'site-description' ],
				]
			)
		);

		// HTML5 markup for WP core elements.
		add_theme_support(
			'html5',
			[
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			]
		);

		// Custom background colour / image.
		add_theme_support(
			'custom-background',
			apply_filters(
				'btx_custom_background_args',
				[
					'default-color' => 'ffffff',
				]
			)
		);

		// Custom header image.
		add_theme_support(
			'custom-header',
			apply_filters(
				'btx_custom_header_args',
				[
					'default-image'    => '',
					'default-text-color' => '000000',
					'width'            => 1920,
					'height'           => 1080,
					'flex-height'      => true,
					'flex-width'       => true,
					'wp-head-callback' => 'btx_header_style',
				]
			)
		);

		// Selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		// Core block patterns.
		add_theme_support( 'core-block-patterns' );

		// Post formats (enable only what you need per project).
		add_theme_support( 'post-formats', apply_filters( 'btx_post_formats', [
			'aside',
			'gallery',
			'image',
			'link',
			'quote',
			'status',
			'video',
		] ) );

		// Starter content.
		add_theme_support( 'starter-content', btx_starter_content() );

		// ---------------------------------------------------------------------------
		// Navigation menus
		// ---------------------------------------------------------------------------
		register_nav_menus(
			apply_filters(
				'btx_nav_menus',
				[
					'primary' => esc_html__( 'Primary Navigation', 'bertex-starter' ),
					'footer'  => esc_html__( 'Footer Navigation',  'bertex-starter' ),
					'social'  => esc_html__( 'Social Links Menu',  'bertex-starter' ),
				]
			)
		);

		// ---------------------------------------------------------------------------
		// Image sizes
		// ---------------------------------------------------------------------------
		$image_sizes = apply_filters(
			'btx_image_sizes',
			[
				'btx-featured' => [ 'width' => 1200, 'height' => 630,  'crop' => true  ],
				'btx-card'     => [ 'width' => 600,  'height' => 400,  'crop' => true  ],
				'btx-square'   => [ 'width' => 400,  'height' => 400,  'crop' => true  ],
				'btx-wide'     => [ 'width' => 1600, 'height' => 900,  'crop' => true  ],
			]
		);

		foreach ( $image_sizes as $name => $args ) {
			add_image_size( $name, $args['width'], $args['height'], $args['crop'] );
		}
	}
endif;
add_action( 'after_setup_theme', 'btx_setup' );

// ---------------------------------------------------------------------------
// Widgets / Sidebars
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_widgets_init' ) ) :
	/**
	 * Register widget areas.
	 *
	 * @hook widgets_init
	 */
	function btx_widgets_init(): void {

		$shared_args = [
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
		];

		$sidebars = apply_filters(
			'btx_sidebars',
			[
				'sidebar-1' => [
					'name'        => esc_html__( 'Primary Sidebar', 'bertex-starter' ),
					'id'          => 'sidebar-1',
					'description' => esc_html__( 'Main sidebar, displayed beside content.', 'bertex-starter' ),
				],
				'footer-1' => [
					'name'        => esc_html__( 'Footer — Column 1', 'bertex-starter' ),
					'id'          => 'footer-1',
					'description' => esc_html__( 'First footer widget column.', 'bertex-starter' ),
				],
				'footer-2' => [
					'name'        => esc_html__( 'Footer — Column 2', 'bertex-starter' ),
					'id'          => 'footer-2',
					'description' => esc_html__( 'Second footer widget column.', 'bertex-starter' ),
				],
				'footer-3' => [
					'name'        => esc_html__( 'Footer — Column 3', 'bertex-starter' ),
					'id'          => 'footer-3',
					'description' => esc_html__( 'Third footer widget column.', 'bertex-starter' ),
				],
				'footer-4' => [
					'name'        => esc_html__( 'Footer — Column 4', 'bertex-starter' ),
					'id'          => 'footer-4',
					'description' => esc_html__( 'Fourth footer widget column.', 'bertex-starter' ),
				],
			]
		);

		foreach ( $sidebars as $sidebar ) {
			register_sidebar( array_merge( $shared_args, $sidebar ) );
		}
	}
endif;
add_action( 'widgets_init', 'btx_widgets_init' );

// ---------------------------------------------------------------------------
// Custom header inline style callback
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_header_style' ) ) :
	/**
	 * Output inline CSS for the custom header text colour.
	 */
	function btx_header_style(): void {
		$header_text_color = get_header_textcolor();

		if ( get_theme_support( 'custom-header', 'default-text-color' ) === $header_text_color ) {
			return;
		}

		if ( ! display_header_text() ) {
			echo '<style>.site-title, .site-description { position: absolute; clip: rect(1px, 1px, 1px, 1px); }</style>' . "\n";
		} else {
			echo '<style>.site-title a, .site-description { color: #' . esc_attr( $header_text_color ) . '; }</style>' . "\n";
		}
	}
endif;

// ---------------------------------------------------------------------------
// Starter content (shown during fresh install)
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_starter_content' ) ) :
	/**
	 * Returns starter content array.
	 *
	 * @return array
	 */
	function btx_starter_content(): array {
		return apply_filters( 'btx_starter_content', [
			'widgets' => [
				'sidebar-1' => [ 'text_about' ],
				'footer-1'  => [ 'text_business_info' ],
				'footer-2'  => [ 'text_about' ],
			],
			'nav_menus' => [
				'primary' => [
					'name'  => __( 'Primary Menu', 'bertex-starter' ),
					'items' => [
						'link_home',
						'page_about',
						'page_blog',
						'page_contact',
					],
				],
			],
			'options' => [
				'show_on_front' => 'page',
			],
			'theme_mods' => [
				'custom_logo' => '{{logo}}',
			],
			'posts' => [
				'home'    => [ 'post_type' => 'page', 'post_title' => 'Home' ],
				'about'   => [ 'post_type' => 'page', 'post_title' => 'About' ],
				'blog'    => [ 'post_type' => 'page', 'post_title' => 'Blog' ],
				'contact' => [ 'post_type' => 'page', 'post_title' => 'Contact' ],
			],
		] );
	}
endif;
