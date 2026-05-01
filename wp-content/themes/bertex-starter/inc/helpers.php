<?php
/**
 * Helper Functions
 *
 * General-purpose utilities used across templates and includes.
 * All functions are guarded by function_exists so child themes can override.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Sidebar helpers
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_has_sidebar' ) ) :
	/**
	 * Return true when the primary sidebar should be displayed.
	 *
	 * @return bool
	 */
	function btx_has_sidebar(): bool {
		$show = is_active_sidebar( 'sidebar-1' )
			&& ! is_page_template( 'full-width.php' )
			&& ! is_page_template( 'no-sidebar.php' )
			&& ! is_page_template( 'landing-page.php' );

		return (bool) apply_filters( 'btx_show_sidebar', $show );
	}
endif;

// ---------------------------------------------------------------------------
// SVG icon helper
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_icon' ) ) :
	/**
	 * Return an inline SVG icon markup from /assets/images/icons/.
	 *
	 * @param  string $icon  Icon filename without extension.
	 * @param  array  $attrs Optional HTML attributes (class, aria-hidden, etc.).
	 * @return string
	 */
	function btx_icon( string $icon, array $attrs = [] ): string {
		$file = BTX_DIR . '/assets/images/icons/' . sanitize_file_name( $icon ) . '.svg';

		if ( ! file_exists( $file ) ) {
			return '';
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$svg = file_get_contents( $file );

		if ( empty( $svg ) ) {
			return '';
		}

		// Default attributes.
		$defaults = [
			'aria-hidden' => 'true',
			'focusable'   => 'false',
			'role'        => 'img',
		];

		$attrs = array_merge( $defaults, $attrs );

		// Build attribute string.
		$attr_str = '';
		foreach ( $attrs as $key => $val ) {
			$attr_str .= ' ' . esc_attr( $key ) . '="' . esc_attr( $val ) . '"';
		}

		// Inject attributes into the opening <svg> tag.
		$svg = preg_replace( '/<svg/', '<svg' . $attr_str, $svg, 1 );

		return $svg ?? '';
	}
endif;

// ---------------------------------------------------------------------------
// Schema / SEO helpers
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_schema_type' ) ) :
	/**
	 * Return a schema.org itemtype URL for the current context.
	 *
	 * @return string
	 */
	function btx_schema_type(): string {
		if ( is_single() ) {
			return 'https://schema.org/Article';
		}
		if ( is_author() ) {
			return 'https://schema.org/Person';
		}
		return 'https://schema.org/WebPage';
	}
endif;

// ---------------------------------------------------------------------------
// Breadcrumbs (basic, no plugin dependency)
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_breadcrumbs' ) ) :
	/**
	 * Output a simple accessible breadcrumb trail.
	 * Hook: btx_before_breadcrumbs / btx_after_breadcrumbs for wrapping markup.
	 */
	function btx_breadcrumbs(): void {
		if ( is_front_page() ) {
			return;
		}

		do_action( 'btx_before_breadcrumbs' );

		echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'bertex-starter' ) . '">';
		echo '<ol class="breadcrumbs__list" itemscope itemtype="https://schema.org/BreadcrumbList">';

		$position = 1;
		$crumbs   = [];

		$crumbs[] = [
			'url'  => home_url( '/' ),
			'name' => esc_html__( 'Home', 'bertex-starter' ),
		];

		if ( is_single() ) {
			if ( 'post' === get_post_type() ) {
				$categories = get_the_category();
				if ( $categories ) {
					$crumbs[] = [
						'url'  => esc_url( get_category_link( $categories[0] ) ),
						'name' => esc_html( $categories[0]->name ),
					];
				}
			}
			$crumbs[] = [
				'url'  => '',
				'name' => esc_html( get_the_title() ),
			];
		} elseif ( is_page() ) {
			$ancestors = get_post_ancestors( get_the_ID() );
			foreach ( array_reverse( $ancestors ) as $ancestor_id ) {
				$crumbs[] = [
					'url'  => esc_url( get_permalink( $ancestor_id ) ),
					'name' => esc_html( get_the_title( $ancestor_id ) ),
				];
			}
			$crumbs[] = [
				'url'  => '',
				'name' => esc_html( get_the_title() ),
			];
		} elseif ( is_category() ) {
			$crumbs[] = [
				'url'  => '',
				'name' => esc_html( single_cat_title( '', false ) ),
			];
		} elseif ( is_tag() ) {
			$crumbs[] = [
				'url'  => '',
				'name' => esc_html( single_tag_title( '', false ) ),
			];
		} elseif ( is_search() ) {
			$crumbs[] = [
				'url'  => '',
				/* translators: %s: search query */
				'name' => sprintf( esc_html__( 'Search: %s', 'bertex-starter' ), get_search_query() ),
			];
		} elseif ( is_404() ) {
			$crumbs[] = [
				'url'  => '',
				'name' => esc_html__( '404 Not Found', 'bertex-starter' ),
			];
		}

		foreach ( $crumbs as $key => $crumb ) {
			$is_last = ( $key === array_key_last( $crumbs ) );
			echo '<li class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">';
			if ( $crumb['url'] && ! $is_last ) {
				echo '<a class="breadcrumbs__link" itemprop="item" href="' . esc_url( $crumb['url'] ) . '">';
				echo '<span itemprop="name">' . esc_html( $crumb['name'] ) . '</span>';
				echo '</a>';
			} else {
				echo '<span class="breadcrumbs__current" itemprop="name" aria-current="page">' . esc_html( $crumb['name'] ) . '</span>';
			}
			echo '<meta itemprop="position" content="' . esc_attr( $position++ ) . '">';
			echo '</li>';
		}

		echo '</ol>';
		echo '</nav>';

		do_action( 'btx_after_breadcrumbs' );
	}
endif;

// ---------------------------------------------------------------------------
// Copyright
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_copyright' ) ) :
	/**
	 * Output the footer copyright line.
	 */
	function btx_copyright(): void {
		$custom = get_theme_mod( 'btx_footer_copyright', '' );

		if ( $custom ) {
			echo wp_kses_post( $custom );
			return;
		}

		printf(
			/* translators: 1: year, 2: site name */
			esc_html__( '© %1$s %2$s. All rights reserved.', 'bertex-starter' ),
			esc_html( date_i18n( 'Y' ) ),
			'<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a>'
		);
	}
endif;

// ---------------------------------------------------------------------------
// Miscellaneous
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_get_post_views' ) ) :
	/**
	 * Return a simple post view count stored in post meta.
	 * Increment with btx_track_post_views().
	 *
	 * @param  int|null $post_id
	 * @return int
	 */
	function btx_get_post_views( ?int $post_id = null ): int {
		$count = get_post_meta( $post_id ?? get_the_ID(), 'btx_post_views', true );
		return (int) $count;
	}
endif;

if ( ! function_exists( 'btx_track_post_views' ) ) :
	/**
	 * Increment post view count meta on singular views.
	 * Call from single.php or hook into template_redirect.
	 *
	 * @param int $post_id
	 */
	function btx_track_post_views( int $post_id ): void {
		if ( ! is_singular() || is_preview() || current_user_can( 'manage_options' ) ) {
			return;
		}
		$views = (int) get_post_meta( $post_id, 'btx_post_views', true );
		update_post_meta( $post_id, 'btx_post_views', $views + 1 );
	}
endif;

// ---------------------------------------------------------------------------
// Block pattern registration
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_register_block_patterns' ) ) :
	/**
	 * Register theme block patterns.
	 * Add your patterns in /block-patterns/ and register them here.
	 *
	 * @hook init
	 */
	function btx_register_block_patterns(): void {
		do_action( 'btx_register_block_patterns' );
	}
endif;
add_action( 'init', 'btx_register_block_patterns' );
