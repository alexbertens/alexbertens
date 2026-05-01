<?php
/**
 * Template Tags
 *
 * Custom helper functions used inside template files. Modelled after WordPress
 * core template-tags.php — child themes can override any function by declaring
 * it before the parent include runs (PHP function_exists guard).
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Posted-on / Posted-by
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_posted_on' ) ) :
	/**
	 * Print HTML for the post date/time link.
	 */
	function btx_posted_on(): void {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>'
				. '<time class="updated" datetime="%3$s" hidden>%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		printf(
			'<span class="posted-on"><a href="%1$s" rel="bookmark">%2$s</a></span>',
			esc_url( get_permalink() ),
			$time_string // Already escaped above.
		);
	}
endif;

if ( ! function_exists( 'btx_posted_by' ) ) :
	/**
	 * Print HTML for the post author link.
	 */
	function btx_posted_by(): void {
		printf(
			'<span class="byline"><span class="author vcard"><a class="url fn n" href="%1$s">%2$s</a></span></span>',
			esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
			esc_html( get_the_author() )
		);
	}
endif;

// ---------------------------------------------------------------------------
// Entry meta
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_entry_meta' ) ) :
	/**
	 * Print HTML for post meta (date, author, categories, comments).
	 *
	 * @param bool $show_cats     Whether to show category links.
	 * @param bool $show_comments Whether to show comment count.
	 */
	function btx_entry_meta( bool $show_cats = true, bool $show_comments = true ): void {
		echo '<div class="entry-meta">';

		btx_posted_on();
		echo '<span class="sep"></span>';
		btx_posted_by();

		if ( $show_cats && 'post' === get_post_type() ) {
			$categories_list = get_the_category_list( '<span class="sep"></span>' );
			if ( $categories_list ) {
				printf(
					'<span class="cat-links">%s</span>',
					$categories_list // Escaped by WP core.
				);
			}
		}

		if ( $show_comments && ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
			echo '<span class="comments-link">';
			comments_popup_link(
				esc_html__( 'Leave a comment', 'bertex-starter' ),
				esc_html__( '1 Comment',       'bertex-starter' ),
				/* translators: %s: number of comments */
				esc_html__( '% Comments',      'bertex-starter' )
			);
			echo '</span>';
		}

		edit_post_link(
			sprintf(
				wp_kses(
					/* translators: %s: post title */
					__( 'Edit <span class="screen-reader-text">%s</span>', 'bertex-starter' ),
					[ 'span' => [ 'class' => [] ] ]
				),
				wp_kses_post( get_the_title() )
			),
			'<span class="edit-link">',
			'</span>'
		);

		echo '</div>';
	}
endif;

// ---------------------------------------------------------------------------
// Entry footer
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_entry_footer' ) ) :
	/**
	 * Print HTML for post categories and tags.
	 */
	function btx_entry_footer(): void {
		if ( 'post' !== get_post_type() ) {
			return;
		}

		$tags_list = get_the_tag_list( '', '<span class="sep"></span>' );
		if ( $tags_list ) {
			printf(
				'<span class="tags-links"><span class="label">%1$s</span> %2$s</span>',
				esc_html__( 'Tags:', 'bertex-starter' ),
				$tags_list // Escaped by WP.
			);
		}
	}
endif;

// ---------------------------------------------------------------------------
// Post thumbnail
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_post_thumbnail' ) ) :
	/**
	 * Display a linked post thumbnail.
	 *
	 * @param string $size  Image size slug. Default 'post-thumbnail'.
	 * @param array  $attrs Additional image attributes.
	 */
	function btx_post_thumbnail( string $size = 'post-thumbnail', array $attrs = [] ): void {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) : ?>
			<div class="post-thumbnail">
				<?php the_post_thumbnail( $size, $attrs ); ?>
			</div>
		<?php else : ?>
			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
				the_post_thumbnail(
					$size,
					array_merge(
						[ 'alt' => the_title_attribute( [ 'echo' => false ] ) ],
						$attrs
					)
				);
				?>
			</a>
		<?php endif;
	}
endif;

// ---------------------------------------------------------------------------
// Reading time
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_reading_time' ) ) :
	/**
	 * Return estimated reading time in minutes.
	 *
	 * @param  int|null $post_id Post ID. Uses current post if null.
	 * @return int
	 */
	function btx_reading_time( ?int $post_id = null ): int {
		$content    = get_post_field( 'post_content', $post_id );
		$word_count = str_word_count( wp_strip_all_tags( $content ) );
		return (int) max( 1, round( $word_count / 200 ) );
	}
endif;

// ---------------------------------------------------------------------------
// Archive title & description
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_archive_title' ) ) :
	/**
	 * Print a cleaned-up archive title without prefixes.
	 */
	function btx_archive_title(): void {
		if ( is_category() ) {
			single_cat_title();
		} elseif ( is_tag() ) {
			single_tag_title();
		} elseif ( is_author() ) {
			the_author();
		} elseif ( is_year() ) {
			echo esc_html( get_the_date( 'Y' ) );
		} elseif ( is_month() ) {
			echo esc_html( get_the_date( 'F Y' ) );
		} elseif ( is_day() ) {
			echo esc_html( get_the_date() );
		} elseif ( is_post_type_archive() ) {
			post_type_archive_title();
		} elseif ( is_tax() ) {
			single_term_title();
		} else {
			esc_html_e( 'Archives', 'bertex-starter' );
		}
	}
endif;

// ---------------------------------------------------------------------------
// Body class additions
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_body_classes' ) ) :
	/**
	 * Add custom body classes.
	 *
	 * @param  string[] $classes Existing body classes.
	 * @return string[]
	 */
	function btx_body_classes( array $classes ): array {
		// Add 'has-sidebar' when sidebar is active.
		if ( is_active_sidebar( 'sidebar-1' ) && ! is_page_template( 'full-width' ) && ! is_page_template( 'no-sidebar' ) ) {
			$classes[] = 'has-sidebar';
		}

		// Add 'no-js' to be removed by JS.
		$classes[] = 'no-js';

		return $classes;
	}
endif;
add_filter( 'body_class', 'btx_body_classes' );

// ---------------------------------------------------------------------------
// Excerpt length
// ---------------------------------------------------------------------------

if ( ! function_exists( 'btx_excerpt_length' ) ) :
	/**
	 * Set custom excerpt length.
	 *
	 * @param  int $length Default excerpt word count.
	 * @return int
	 */
	function btx_excerpt_length( int $length ): int {
		return apply_filters( 'btx_excerpt_word_count', 30 );
	}
endif;
add_filter( 'excerpt_length', 'btx_excerpt_length', 999 );

if ( ! function_exists( 'btx_excerpt_more' ) ) :
	/**
	 * Replace the default […] excerpt suffix.
	 *
	 * @return string
	 */
	function btx_excerpt_more(): string {
		return apply_filters(
			'btx_excerpt_more_text',
			sprintf(
				' <a class="read-more" href="%1$s" aria-label="%2$s">%3$s</a>',
				esc_url( get_permalink() ),
				/* translators: %s: post title */
				esc_attr( sprintf( __( 'Continue reading %s', 'bertex-starter' ), get_the_title() ) ),
				esc_html__( 'Continue reading', 'bertex-starter' )
			)
		);
	}
endif;
add_filter( 'excerpt_more', 'btx_excerpt_more' );
