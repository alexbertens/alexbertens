<?php
/**
 * Bertex Design System — theme-integrated
 *
 * Single source of truth for design tokens. Drives:
 *   - theme.json (via wp_theme_json_data_theme filter) — colors, font sizes,
 *     spacing, shadows, font families, layout — so the block editor and
 *     core block CSS pick up user choices automatically
 *   - One inline <style> emitted in wp_head for the gaps theme.json can't
 *     express: OKLCH color shades (color-mix), motion vars, fluid radius
 *     scale, layout utility classes, plus aliases that namespace the WP
 *     preset variables under the user-chosen prefix
 *
 * No CSS files are written to disk. All output is runtime.
 *
 * Settings live in option `btx_design_system`. Admin UI lives at
 * Appearance → Design System.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BTX_Design_System {

	const OPTION       = 'btx_design_system';
	const NONCE_ACTION = 'btx_design_system_nonce';
	const AJAX_ACTION  = 'btx_design_system_save';
	const MENU_SLUG    = 'btx-design-system';
	const STYLE_ID     = 'btx-design-system-css';

	private static ?BTX_Design_System $instance = null;

	public static function instance(): BTX_Design_System {
		if ( self::$instance === null ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_filter( 'wp_theme_json_data_theme', [ $this, 'filter_theme_json' ] );
		add_action( 'wp_head',                  [ $this, 'output_inline_css' ], 5 );
		add_action( 'admin_head',               [ $this, 'output_inline_css' ], 5 );
		add_action( 'admin_menu',               [ $this, 'add_admin_menu' ] );
		add_action( 'admin_enqueue_scripts',    [ $this, 'enqueue_admin_assets' ] );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, [ $this, 'ajax_save' ] );
	}

	/* =====================================================================
	 * Settings & defaults
	 * =================================================================== */

	public function get_settings(): array {
		$stored   = get_option( self::OPTION, [] );
		$defaults = $this->get_defaults();
		return is_array( $stored ) ? array_replace_recursive( $defaults, $stored ) : $defaults;
	}

	public function get_defaults(): array {
		return [
			'prefix'    => 'btx',
			'viewports' => [
				'min' => 375,
				'max' => 1440,
			],
			'colors' => [
				'primary'        => 'oklch(60% 0.2 250)',
				'secondary'      => 'oklch(40% 0.2 250)',
				'accent'         => 'oklch(60% 0.2 30)',
				'text_primary'   => 'oklch(20% 0 0)',
				'text_secondary' => 'oklch(40% 0 0)',
			],
			'typography' => [
				'font_heading'      => 'system-ui',
				'font_body'         => 'system-ui',
				'base_min'          => 16,
				'base_max'          => 20,
				'scale_min'         => 1.2,
				'scale_max'         => 1.25,
				'heading_base_min'  => 16,
				'heading_base_max'  => 20,
				'heading_scale_min' => 1.2,
				'heading_scale_max' => 1.333,
			],
			'spacing' => [
				'base_min' => 14,
				'base_max' => 20,
			],
			'radius' => [
				'base_min' => 4,
				'base_max' => 10,
			],
			'shadows' => [
				'sm' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
				'md' => '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)',
				'lg' => '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)',
				'xl' => '0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)',
			],
			'motion' => [
				'ease_in'     => 'cubic-bezier(0.4, 0, 1, 1)',
				'ease_out'    => 'cubic-bezier(0, 0, 0.2, 1)',
				'ease_in_out' => 'cubic-bezier(0.4, 0, 0.2, 1)',
				'duration_sm' => '150ms',
				'duration_md' => '300ms',
				'duration_lg' => '500ms',
			],
			'layout' => [
				'max'  => 1440,
				'text' => 800,
			],
		];
	}

	/* =====================================================================
	 * Token tables
	 * =================================================================== */

	public function type_steps(): array {
		// Modular-scale powers. Negative = body subscale, positive = heading subscale.
		// Slugs containing a digit MUST be hyphenated (4-xl not 4xl) because
		// WP_Theme_JSON normalizes slugs via _wp_to_kebab_case, which inserts
		// a hyphen between any digit and letter — so "4xl" silently becomes
		// "4-xl" in the generated --wp--preset--font-size--* variable name.
		return [
			'xs'   => -2,
			'sm'   => -1,
			'base' => 0,
			'lg'   => 1,
			'xl'   => 2,
			'xxl'  => 3,
			'xxxl' => 4,
			'4-xl' => 5,
			'5-xl' => 6,
		];
	}

	public function spacing_steps(): array {
		return [
			'xs'      => 0.5,
			'sm'      => 0.75,
			'md'      => 1.0,
			'lg'      => 1.5,
			'xl'      => 2.0,
			'xxl'     => 3.0,
			'section' => 5.0,
		];
	}

	public function radius_steps(): array {
		return [
			'xs'  => 0.2,
			'sm'  => 0.4,
			'md'  => 0.6,
			'lg'  => 0.8,
			'xl'  => 1.0,
			'2xl' => 1.2,
			'3xl' => 1.4,
			'4xl' => 1.6,
		];
	}

	public function shade_steps(): array {
		// Lightness shades generated via color-mix. 500 is an alias of base.
		return [
			'50'  => [ 'white', 95 ],
			'100' => [ 'white', 90 ],
			'200' => [ 'white', 80 ],
			'300' => [ 'white', 60 ],
			'400' => [ 'white', 30 ],
			'600' => [ 'black', 20 ],
			'700' => [ 'black', 40 ],
			'800' => [ 'black', 60 ],
			'900' => [ 'black', 80 ],
			'950' => [ 'black', 90 ],
		];
	}

	/* =====================================================================
	 * Clamp math
	 * =================================================================== */

	public function get_clamp( float $min_size, float $max_size, float $min_vp, float $max_vp ): string {
		$rem = 16.0; // Browser default; theme does not use the 62.5% trick.
		$min_rem = $min_size / $rem;
		$max_rem = $max_size / $rem;
		if ( abs( $min_size - $max_size ) < 0.0001 ) {
			return number_format( $min_rem, 4, '.', '' ) . 'rem';
		}
		$slope       = ( $max_size - $min_size ) / ( $max_vp - $min_vp );
		$y_intersect = ( -1 * $min_vp * $slope ) + $min_size;
		return sprintf(
			'clamp(%srem, %srem + %svw, %srem)',
			number_format( $min_rem, 4, '.', '' ),
			number_format( $y_intersect / $rem, 4, '.', '' ),
			number_format( $slope * 100, 4, '.', '' ),
			number_format( $max_rem, 4, '.', '' )
		);
	}

	public function font_size_for_step( string $step, array $t, float $min_vp, float $max_vp ): string {
		$power = $this->type_steps()[ $step ] ?? 0;
		if ( $power > 1 ) {
			$bm = (float) $t['heading_base_min'];
			$bx = (float) $t['heading_base_max'];
			$sm = (float) $t['heading_scale_min'];
			$sx = (float) $t['heading_scale_max'];
		} else {
			$bm = (float) $t['base_min'];
			$bx = (float) $t['base_max'];
			$sm = (float) $t['scale_min'];
			$sx = (float) $t['scale_max'];
		}
		return $this->get_clamp( $bm * pow( $sm, $power ), $bx * pow( $sx, $power ), $min_vp, $max_vp );
	}

	/* =====================================================================
	 * Font scanner (assets/fonts/<FontName>/*.woff2)
	 * =================================================================== */

	public function get_available_fonts(): array {
		$dir = get_template_directory() . '/assets/fonts';
		$url = get_template_directory_uri() . '/assets/fonts';
		if ( ! is_dir( $dir ) ) {
			return [];
		}
		$out = [];
		foreach ( glob( $dir . '/*', GLOB_ONLYDIR ) ?: [] as $sub ) {
			$files = glob( $sub . '/*.woff2' );
			if ( ! $files ) {
				continue;
			}
			$name  = basename( $sub );
			$out[] = [
				'name'     => $name,
				'variants' => array_map( 'basename', $files ),
				'url'      => trailingslashit( $url ) . $name,
			];
		}
		return $out;
	}

	private function detect_font_meta( string $filename ): array {
		$lc = strtolower( $filename );
		$weight = 400;
		$style  = 'normal';
		if ( str_contains( $lc, 'thin' ) ) { $weight = 100; }
		elseif ( str_contains( $lc, 'extralight' ) || str_contains( $lc, 'ultralight' ) ) { $weight = 200; }
		elseif ( str_contains( $lc, 'light' ) ) { $weight = 300; }
		elseif ( str_contains( $lc, 'medium' ) ) { $weight = 500; }
		elseif ( str_contains( $lc, 'semibold' ) || str_contains( $lc, 'demibold' ) ) { $weight = 600; }
		elseif ( str_contains( $lc, 'extrabold' ) || str_contains( $lc, 'ultrabold' ) ) { $weight = 800; }
		elseif ( str_contains( $lc, 'black' ) || str_contains( $lc, 'heavy' ) ) { $weight = 900; }
		elseif ( str_contains( $lc, 'bold' ) ) { $weight = 700; }
		if ( str_contains( $lc, 'italic' ) || str_contains( $lc, 'oblique' ) ) {
			$style = 'italic';
		}
		return [ $weight, $style ];
	}

	/* =====================================================================
	 * theme.json filter — inject palette / sizes / spacing / shadows
	 * =================================================================== */

	public function filter_theme_json( $theme_json ) {
		$s        = $this->get_settings();
		$prefix   = $s['prefix'];
		$min_vp   = (float) $s['viewports']['min'];
		$max_vp   = (float) $s['viewports']['max'];

		$data = [
			'version'  => 3,
			'settings' => [],
		];

		// Color palette (base colors only — shades are emitted via inline CSS)
		$palette = [];
		foreach ( $s['colors'] as $key => $value ) {
			$slug = str_replace( '_', '-', sanitize_key( $key ) );
			$palette[] = [
				'slug'  => $slug,
				'color' => $value,
				'name'  => ucwords( str_replace( '-', ' ', $slug ) ),
			];
		}
		if ( $palette ) {
			$data['settings']['color']['palette'] = $palette;
		}

		// Font sizes — full 9-step fluid scale
		$font_sizes = [];
		foreach ( $this->type_steps() as $step => $_power ) {
			$font_sizes[] = [
				'slug' => $step,
				'size' => $this->font_size_for_step( $step, $s['typography'], $min_vp, $max_vp ),
				'name' => strtoupper( $step ),
			];
		}
		$data['settings']['typography']['fontSizes'] = $font_sizes;
		$data['settings']['typography']['fluid']     = true;

		// Font families — reference the prefixed CSS vars (defined in inline CSS)
		$data['settings']['typography']['fontFamilies'] = [
			[
				'slug'       => 'heading',
				'fontFamily' => "var(--{$prefix}-font-heading)",
				'name'       => 'Heading',
			],
			[
				'slug'       => 'body',
				'fontFamily' => "var(--{$prefix}-font-body)",
				'name'       => 'Body',
			],
		];

		// Spacing — fluid clamps for 7 semantic steps
		$spacing_sizes = [];
		$sp_min = (float) $s['spacing']['base_min'];
		$sp_max = (float) $s['spacing']['base_max'];
		foreach ( $this->spacing_steps() as $step => $mult ) {
			$spacing_sizes[] = [
				'slug' => $step,
				'size' => $this->get_clamp( $sp_min * $mult, $sp_max * $mult, $min_vp, $max_vp ),
				'name' => ucfirst( $step ),
			];
		}
		$data['settings']['spacing']['spacingSizes'] = $spacing_sizes;
		$data['settings']['spacing']['units']        = [ 'px', 'em', 'rem', '%', 'vw', 'vh' ];

		// Shadow presets
		$shadow_presets = [];
		foreach ( $s['shadows'] as $key => $val ) {
			$shadow_presets[] = [
				'slug'   => $key,
				'shadow' => $val,
				'name'   => ucfirst( $key ),
			];
		}
		if ( $shadow_presets ) {
			$data['settings']['shadow']['presets']    = $shadow_presets;
			$data['settings']['shadow']['defaultPresets'] = false;
		}

		// Layout
		$data['settings']['layout'] = [
			'contentSize' => (int) $s['layout']['text'] . 'px',
			'wideSize'    => (int) $s['layout']['max']  . 'px',
		];

		// WP < 6.1 doesn't pass an object; assume modern WP and use ->update()
		if ( is_object( $theme_json ) && method_exists( $theme_json, 'update_with' ) ) {
			$theme_json->update_with( $data );
		}
		return $theme_json;
	}

	/* =====================================================================
	 * Inline CSS — gaps that theme.json can't express
	 * =================================================================== */

	public function output_inline_css(): void {
		echo "<style id=\"" . esc_attr( self::STYLE_ID ) . "\">\n" . $this->build_inline_css() . "</style>\n";
	}

	public function build_inline_css(): string {
		$s         = $this->get_settings();
		$prefix    = 'btx'; // canonical — theme + theme.json depend on this
		$alias     = $s['prefix'] !== 'btx' ? $s['prefix'] : null;
		$min_vp    = (float) $s['viewports']['min'];
		$max_vp    = (float) $s['viewports']['max'];

		$out = '';

		// @font-face declarations
		$selected = array_unique( array_filter( [ $s['typography']['font_heading'], $s['typography']['font_body'] ], static fn( $f ) => $f && $f !== 'system-ui' ) );
		if ( $selected ) {
			$fonts = $this->get_available_fonts();
			foreach ( $selected as $family ) {
				$match = null;
				foreach ( $fonts as $f ) {
					if ( $f['name'] === $family ) {
						$match = $f;
						break;
					}
				}
				if ( ! $match ) {
					continue;
				}
				foreach ( $match['variants'] as $file ) {
					[ $weight, $style ] = $this->detect_font_meta( $file );
					$url = trailingslashit( $match['url'] ) . $file;
					$out .= "@font-face{font-family:'{$family}';src:url('{$url}') format('woff2');font-weight:{$weight};font-style:{$style};font-display:swap}\n";
				}
			}
		}

		$out .= ":root{\n";

		// Font families
		$head = $s['typography']['font_heading'] === 'system-ui'
			? 'system-ui, sans-serif'
			: "'{$s['typography']['font_heading']}', system-ui, sans-serif";
		$body = $s['typography']['font_body'] === 'system-ui'
			? 'system-ui, sans-serif'
			: "'{$s['typography']['font_body']}', system-ui, sans-serif";
		$out .= "--{$prefix}-font-heading:{$head};\n";
		$out .= "--{$prefix}-font-body:{$body};\n";

		// Color base + 11 shades each (50–950) via color-mix in oklch.
		// Also mirror the WP preset under the prefix for consistent naming.
		foreach ( $s['colors'] as $key => $value ) {
			$slug = str_replace( '_', '-', sanitize_key( $key ) );
			$out .= "--{$prefix}-{$slug}:var(--wp--preset--color--{$slug},{$value});\n";
			foreach ( $this->shade_steps() as $shade => [ $mix, $pct ] ) {
				$out .= "--{$prefix}-{$slug}-{$shade}:color-mix(in oklch,var(--{$prefix}-{$slug}),{$mix} {$pct}%);\n";
			}
			$out .= "--{$prefix}-{$slug}-500:var(--{$prefix}-{$slug});\n";
		}

		// Font sizes — alias WP presets under prefix
		foreach ( array_keys( $this->type_steps() ) as $step ) {
			$out .= "--{$prefix}-font-size-{$step}:var(--wp--preset--font-size--{$step});\n";
		}

		// Spacing — alias WP presets under prefix
		foreach ( array_keys( $this->spacing_steps() ) as $step ) {
			$out .= "--{$prefix}-space-{$step}:var(--wp--preset--spacing--{$step});\n";
		}

		// Shadows — alias WP presets under prefix
		foreach ( array_keys( $s['shadows'] ) as $step ) {
			$out .= "--{$prefix}-shadow-{$step}:var(--wp--preset--shadow--{$step});\n";
		}

		// Radius — fluid scale (theme.json has no radius preset scale)
		$rd_min = (float) $s['radius']['base_min'];
		$rd_max = (float) $s['radius']['base_max'];
		$ratio  = $rd_max > 0 ? $rd_min / $rd_max : 1.0;
		foreach ( $this->radius_steps() as $step => $mult ) {
			$max_v = $rd_max * $mult;
			$min_v = $max_v * $ratio;
			$out .= "--{$prefix}-radius-{$step}:" . $this->get_clamp( $min_v, $max_v, $min_vp, $max_vp ) . ";\n";
		}

		// Motion
		foreach ( $s['motion'] as $key => $val ) {
			$slug = str_replace( '_', '-', sanitize_key( $key ) );
			$out .= "--{$prefix}-motion-{$slug}:{$val};\n";
		}

		// Layout
		$out .= "--{$prefix}-layout-max:" . (int) $s['layout']['max']  . "px;\n";
		$out .= "--{$prefix}-layout-text:" . (int) $s['layout']['text'] . "px;\n";

		$out .= "}\n";

		// Layout utility classes
		$out .= ".{$prefix}-container{max-width:var(--{$prefix}-layout-max);margin-inline:auto;width:100%;padding-inline:var(--{$prefix}-space-md)}\n";
		$out .= ".{$prefix}-container-text{max-width:var(--{$prefix}-layout-text);margin-inline:auto}\n";
		$out .= ".{$prefix}-full-width{width:100vw;margin-inline:calc(50% - 50vw)}\n";

		// Alias block — mirror everything under the user-chosen prefix when it
		// differs from "btx", so custom CSS in posts/child themes can use a
		// site-specific namespace without breaking the theme's hardcoded refs.
		if ( $alias ) {
			$out .= ":root{\n";
			$out .= "--{$alias}-font-heading:var(--{$prefix}-font-heading);\n";
			$out .= "--{$alias}-font-body:var(--{$prefix}-font-body);\n";
			foreach ( $s['colors'] as $key => $_v ) {
				$slug = str_replace( '_', '-', sanitize_key( $key ) );
				$out .= "--{$alias}-{$slug}:var(--{$prefix}-{$slug});\n";
				foreach ( array_merge( array_keys( $this->shade_steps() ), [ '500' ] ) as $shade ) {
					$out .= "--{$alias}-{$slug}-{$shade}:var(--{$prefix}-{$slug}-{$shade});\n";
				}
			}
			foreach ( array_keys( $this->type_steps() ) as $step ) {
				$out .= "--{$alias}-font-size-{$step}:var(--{$prefix}-font-size-{$step});\n";
			}
			foreach ( array_keys( $this->spacing_steps() ) as $step ) {
				$out .= "--{$alias}-space-{$step}:var(--{$prefix}-space-{$step});\n";
			}
			foreach ( array_keys( $this->radius_steps() ) as $step ) {
				$out .= "--{$alias}-radius-{$step}:var(--{$prefix}-radius-{$step});\n";
			}
			foreach ( array_keys( $s['shadows'] ) as $step ) {
				$out .= "--{$alias}-shadow-{$step}:var(--{$prefix}-shadow-{$step});\n";
			}
			foreach ( $s['motion'] as $key => $_v ) {
				$slug = str_replace( '_', '-', sanitize_key( $key ) );
				$out .= "--{$alias}-motion-{$slug}:var(--{$prefix}-motion-{$slug});\n";
			}
			$out .= "--{$alias}-layout-max:var(--{$prefix}-layout-max);\n";
			$out .= "--{$alias}-layout-text:var(--{$prefix}-layout-text);\n";
			$out .= "}\n";
		}

		return $out;
	}

	/* =====================================================================
	 * Admin UI
	 * =================================================================== */

	public function add_admin_menu(): void {
		add_theme_page(
			__( 'Design System', 'bertex-starter' ),
			__( 'Design System', 'bertex-starter' ),
			'manage_options',
			self::MENU_SLUG,
			[ $this, 'render_admin_page' ]
		);
	}

	public function render_admin_page(): void {
		echo '<div class="wrap"><h1>' . esc_html__( 'Bertex Design System', 'bertex-starter' ) . '</h1>';
		echo '<div id="btx-design-system-app"><p>' . esc_html__( 'Loading…', 'bertex-starter' ) . '</p></div></div>';
	}

	public function enqueue_admin_assets( string $hook ): void {
		if ( $hook !== 'appearance_page_' . self::MENU_SLUG ) {
			return;
		}

		wp_enqueue_style(
			'btx-design-system-admin',
			get_template_directory_uri() . '/assets/admin/design-system.css',
			[],
			BTX_VERSION
		);
		wp_enqueue_script(
			'btx-design-system-admin',
			get_template_directory_uri() . '/assets/admin/design-system.js',
			[],
			BTX_VERSION,
			true
		);
		wp_localize_script( 'btx-design-system-admin', 'btxDesignSystemData', [
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( self::NONCE_ACTION ),
			'ajaxAction'     => self::AJAX_ACTION,
			'settings'       => $this->get_settings(),
			'defaults'       => $this->get_defaults(),
			'availableFonts' => $this->get_available_fonts(),
		] );
	}

	public function ajax_save(): void {
		check_ajax_referer( self::NONCE_ACTION, 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'Permission denied.', 'bertex-starter' ) ] );
		}
		$raw = isset( $_POST['settings'] ) ? wp_unslash( $_POST['settings'] ) : '';
		$decoded = json_decode( $raw, true );
		if ( ! is_array( $decoded ) ) {
			wp_send_json_error( [ 'message' => __( 'Invalid payload.', 'bertex-starter' ) ] );
		}
		$clean = $this->sanitize_settings( $decoded );
		update_option( self::OPTION, $clean );
		wp_send_json_success( [ 'message' => __( 'Saved.', 'bertex-starter' ) ] );
	}

	private function sanitize_settings( array $in ): array {
		$d   = $this->get_defaults();
		$out = $d;

		if ( isset( $in['prefix'] ) ) {
			$p = sanitize_key( $in['prefix'] );
			if ( $p !== '' ) {
				$out['prefix'] = $p;
			}
		}
		if ( isset( $in['viewports'] ) && is_array( $in['viewports'] ) ) {
			$out['viewports']['min'] = max( 1, (int) ( $in['viewports']['min'] ?? $d['viewports']['min'] ) );
			$out['viewports']['max'] = max( $out['viewports']['min'] + 1, (int) ( $in['viewports']['max'] ?? $d['viewports']['max'] ) );
		}
		if ( isset( $in['colors'] ) && is_array( $in['colors'] ) ) {
			$colors = [];
			foreach ( $in['colors'] as $k => $v ) {
				$slug = sanitize_key( $k );
				if ( $slug === '' ) {
					continue;
				}
				$colors[ $slug ] = sanitize_text_field( (string) $v );
			}
			if ( $colors ) {
				$out['colors'] = $colors;
			}
		}
		if ( isset( $in['typography'] ) && is_array( $in['typography'] ) ) {
			$t = $in['typography'];
			$td = $d['typography'];
			$out['typography'] = [
				'font_heading'      => sanitize_text_field( (string) ( $t['font_heading'] ?? $td['font_heading'] ) ),
				'font_body'         => sanitize_text_field( (string) ( $t['font_body']    ?? $td['font_body'] ) ),
				'base_min'          => (float) ( $t['base_min']          ?? $td['base_min'] ),
				'base_max'          => (float) ( $t['base_max']          ?? $td['base_max'] ),
				'scale_min'         => (float) ( $t['scale_min']         ?? $td['scale_min'] ),
				'scale_max'         => (float) ( $t['scale_max']         ?? $td['scale_max'] ),
				'heading_base_min'  => (float) ( $t['heading_base_min']  ?? $td['heading_base_min'] ),
				'heading_base_max'  => (float) ( $t['heading_base_max']  ?? $td['heading_base_max'] ),
				'heading_scale_min' => (float) ( $t['heading_scale_min'] ?? $td['heading_scale_min'] ),
				'heading_scale_max' => (float) ( $t['heading_scale_max'] ?? $td['heading_scale_max'] ),
			];
		}
		foreach ( [ 'spacing', 'radius' ] as $section ) {
			if ( isset( $in[ $section ]['base_min'] ) ) {
				$out[ $section ]['base_min'] = (float) $in[ $section ]['base_min'];
			}
			if ( isset( $in[ $section ]['base_max'] ) ) {
				$out[ $section ]['base_max'] = (float) $in[ $section ]['base_max'];
			}
		}
		if ( isset( $in['shadows'] ) && is_array( $in['shadows'] ) ) {
			foreach ( [ 'sm', 'md', 'lg', 'xl' ] as $k ) {
				if ( isset( $in['shadows'][ $k ] ) ) {
					$out['shadows'][ $k ] = sanitize_text_field( (string) $in['shadows'][ $k ] );
				}
			}
		}
		if ( isset( $in['motion'] ) && is_array( $in['motion'] ) ) {
			foreach ( array_keys( $d['motion'] ) as $k ) {
				if ( isset( $in['motion'][ $k ] ) ) {
					$out['motion'][ $k ] = sanitize_text_field( (string) $in['motion'][ $k ] );
				}
			}
		}
		if ( isset( $in['layout']['max'] ) ) {
			$out['layout']['max'] = max( 320, (int) $in['layout']['max'] );
		}
		if ( isset( $in['layout']['text'] ) ) {
			$out['layout']['text'] = max( 240, (int) $in['layout']['text'] );
		}
		return $out;
	}
}

BTX_Design_System::instance();
