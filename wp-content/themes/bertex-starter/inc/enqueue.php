<?php
/**
 * Scripts & Styles Enqueuing
 *
 * Child themes: the main stylesheet is NOT auto-enqueued — child themes should
 * call wp_enqueue_style( 'bertex-starter-style', get_template_directory_uri() . '/style.css' )
 * to load the parent styles, then enqueue their own stylesheet on top.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Front-end assets
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_scripts' ) ) :
	/**
	 * Enqueue front-end scripts and styles.
	 *
	 * @hook wp_enqueue_scripts
	 */
	function btx_scripts(): void {

		// --- Styles -------------------------------------------------------

		// Parent theme stylesheet (usable as a dependency by child themes).
		wp_enqueue_style(
			'bertex-starter-style',
			get_template_directory_uri() . '/style.css',
			[],
			BTX_VERSION
		);

		// If this IS a child theme, also load the child stylesheet.
		if ( is_child_theme() ) {
			wp_enqueue_style(
				'bertex-starter-child-style',
				get_stylesheet_uri(),
				[ 'bertex-starter-style' ],
				wp_get_theme()->get( 'Version' )
			);
		}

		// --- Scripts ------------------------------------------------------

		// Accessible navigation (menu toggling, keyboard dropdowns).
		wp_enqueue_script(
			'bertex-starter-navigation',
			BTX_URI . '/assets/js/navigation.js',
			[],
			BTX_VERSION,
			[ 'strategy' => 'defer', 'in_footer' => true ]
		);

		// Main site script.
		wp_enqueue_script(
			'bertex-starter-main',
			BTX_URI . '/assets/js/main.js',
			[],
			BTX_VERSION,
			[ 'strategy' => 'defer', 'in_footer' => true ]
		);

		// Pass PHP values to JS via wp_localize_script.
		wp_localize_script(
			'bertex-starter-main',
			'btxData',
			apply_filters(
				'btx_script_data',
				[
					'ajaxUrl' => admin_url( 'admin-ajax.php' ),
					'nonce'   => wp_create_nonce( 'btx_nonce' ),
					'i18n'    => [
						'menuOpen'  => esc_html__( 'Open Menu',  'bertex-starter' ),
						'menuClose' => esc_html__( 'Close Menu', 'bertex-starter' ),
					],
				]
			)
		);

		// Comment reply script (only on single posts with comments open).
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'btx_scripts' );

// ---------------------------------------------------------------------------
// Block editor assets
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_block_editor_assets' ) ) :
	/**
	 * Enqueue assets for the block editor.
	 *
	 * @hook enqueue_block_editor_assets
	 */
	function btx_block_editor_assets(): void {
		// Editor-specific overrides (font loading, spacing etc.) are handled
		// via add_editor_style() in setup.php; add any block JS here.
	}
endif;
add_action( 'enqueue_block_editor_assets', 'btx_block_editor_assets' );

// ---------------------------------------------------------------------------
// Customizer preview script
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_customizer_preview_scripts' ) ) :
	/**
	 * Enqueue the Customizer live-preview script.
	 *
	 * @hook customize_preview_init
	 */
	function btx_customizer_preview_scripts(): void {
		wp_enqueue_script(
			'bertex-starter-customizer-preview',
			BTX_URI . '/assets/js/customizer-preview.js',
			[ 'customize-preview' ],
			BTX_VERSION,
			true
		);
	}
endif;
add_action( 'customize_preview_init', 'btx_customizer_preview_scripts' );
