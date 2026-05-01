<?php
/**
 * Customizer API
 *
 * Slim Customizer for theme-only options (header, footer, layout breakpoint).
 * Brand colors and typography are owned by the design system — see
 * inc/design-system.php and Appearance → Design System.
 *
 * Child themes: hook into 'btx_customizer_register' to add/remove settings.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Register sections / settings / controls
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_customize_register' ) ) :
	/**
	 * @param WP_Customize_Manager $wp_customize
	 *
	 * @hook customize_register
	 */
	function btx_customize_register( WP_Customize_Manager $wp_customize ): void {

		$wp_customize->add_panel(
			'btx_theme_options',
			[
				'title'       => esc_html__( 'Theme Options', 'bertex-starter' ),
				'description' => esc_html__( 'Customize your starter theme. Brand colors and typography live under Appearance → Design System.', 'bertex-starter' ),
				'priority'    => 130,
			]
		);

		// --- Header -----------------------------------------------------
		$wp_customize->add_section(
			'btx_header',
			[
				'title'    => esc_html__( 'Header', 'bertex-starter' ),
				'panel'    => 'btx_theme_options',
				'priority' => 10,
			]
		);
		$wp_customize->add_setting(
			'btx_sticky_header',
			[
				'default'           => true,
				'sanitize_callback' => 'btx_sanitize_checkbox',
				'transport'         => 'postMessage',
			]
		);
		$wp_customize->add_control(
			'btx_sticky_header',
			[
				'label'   => esc_html__( 'Enable sticky header', 'bertex-starter' ),
				'section' => 'btx_header',
				'type'    => 'checkbox',
			]
		);

		// --- Footer -----------------------------------------------------
		$wp_customize->add_section(
			'btx_footer',
			[
				'title'    => esc_html__( 'Footer', 'bertex-starter' ),
				'panel'    => 'btx_theme_options',
				'priority' => 40,
			]
		);
		$wp_customize->add_setting(
			'btx_footer_copyright',
			[
				'default'           => '',
				'sanitize_callback' => 'wp_kses_post',
				'transport'         => 'postMessage',
			]
		);
		$wp_customize->add_control(
			'btx_footer_copyright',
			[
				'label'       => esc_html__( 'Copyright text', 'bertex-starter' ),
				'description' => esc_html__( 'Leave blank to use the default. HTML allowed.', 'bertex-starter' ),
				'section'     => 'btx_footer',
				'type'        => 'textarea',
			]
		);
		$wp_customize->add_setting(
			'btx_footer_show_nav',
			[
				'default'           => true,
				'sanitize_callback' => 'btx_sanitize_checkbox',
				'transport'         => 'postMessage',
			]
		);
		$wp_customize->add_control(
			'btx_footer_show_nav',
			[
				'label'   => esc_html__( 'Show footer navigation', 'bertex-starter' ),
				'section' => 'btx_footer',
				'type'    => 'checkbox',
			]
		);

		// --- Layout -----------------------------------------------------
		$wp_customize->add_section(
			'btx_layout',
			[
				'title'       => esc_html__( 'Layout', 'bertex-starter' ),
				'description' => esc_html__( 'Container max-width is owned by the Design System (Appearance → Design System → Layout). Settings here control theme breakpoint behavior.', 'bertex-starter' ),
				'panel'       => 'btx_theme_options',
				'priority'    => 50,
			]
		);
		$wp_customize->add_setting(
			'btx_breakpoint_xl',
			[
				'default'           => '1280',
				'sanitize_callback' => 'absint',
				'transport'         => 'postMessage',
			]
		);
		$wp_customize->add_control(
			'btx_breakpoint_xl',
			[
				'label'       => esc_html__( 'XL breakpoint (px)', 'bertex-starter' ),
				'description' => esc_html__( 'Used by theme media queries for layout switches.', 'bertex-starter' ),
				'section'     => 'btx_layout',
				'type'        => 'number',
				'input_attrs' => [ 'min' => 960, 'max' => 1920, 'step' => 40 ],
			]
		);

		do_action( 'btx_customizer_register', $wp_customize );
	}
endif;
add_action( 'customize_register', 'btx_customize_register' );

// ---------------------------------------------------------------------------
// Sanitization callbacks
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_sanitize_checkbox' ) ) :
	function btx_sanitize_checkbox( $checked ): bool {
		return isset( $checked ) && true === (bool) $checked;
	}
endif;

if ( ! function_exists( 'btx_sanitize_select' ) ) :
	function btx_sanitize_select( string $value, object $setting ): string {
		$choices = $setting->manager->get_control( $setting->id )->choices ?? [];
		return array_key_exists( $value, $choices ) ? $value : $setting->default;
	}
endif;

// ---------------------------------------------------------------------------
// Output Customizer CSS in <head>
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_customizer_css' ) ) :
	/**
	 * Inline CSS for theme-only Customizer settings (sticky header, breakpoint).
	 * Brand tokens come from the design system — never emitted here.
	 *
	 * @hook wp_head
	 */
	function btx_customizer_css(): void {
		$breakpoint = (int) get_theme_mod( 'btx_breakpoint_xl', 1280 );
		$css        = ':root{--container-xl:' . absint( $breakpoint ) . 'px;}';

		if ( ! get_theme_mod( 'btx_sticky_header', true ) ) {
			$css .= '.site-header{position:static;}';
		}

		echo '<style id="btx-customizer-css">' . wp_strip_all_tags( $css ) . '</style>' . "\n";
	}
endif;
add_action( 'wp_head', 'btx_customizer_css' );
