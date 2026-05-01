<?php
/**
 * comments.php — Comments template
 *
 * @package BertexStarter
 * @since   1.0.0
 */

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="comments-area">

	<?php if ( have_comments() ) : ?>

		<h2 class="comments-title">
			<?php
			$btx_comments_count = get_comments_number();
			if ( '1' === $btx_comments_count ) {
				printf(
					/* translators: 1: post title */
					esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'bertex-starter' ),
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			} else {
				printf(
					/* translators: 1: comment count number, 2: post title */
					esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $btx_comments_count, 'comments title', 'bertex-starter' ) ),
					number_format_i18n( $btx_comments_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					'<span>' . wp_kses_post( get_the_title() ) . '</span>'
				);
			}
			?>
		</h2><!-- .comments-title -->

		<?php the_comments_navigation(); ?>

		<ol class="comment-list">
			<?php
			wp_list_comments( [
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
				'callback'    => 'btx_comment_template',
			] );
			?>
		</ol><!-- .comment-list -->

		<?php the_comments_navigation(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'bertex-starter' ); ?></p>
		<?php endif; ?>

	<?php endif; // have_comments() ?>

	<?php
	comment_form( [
		'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
		'title_reply_after'  => '</h2>',
	] );
	?>

</section><!-- #comments -->

<?php
if ( ! function_exists( 'btx_comment_template' ) ) :
	/**
	 * Custom comment template callback.
	 *
	 * @param WP_Comment $comment Comment object.
	 * @param array      $args    wp_list_comments arguments.
	 * @param int        $depth   Nesting depth.
	 */
	function btx_comment_template( WP_Comment $comment, array $args, int $depth ): void {
		$tag = 'div' === $args['style'] ? 'div' : 'li';
		?>
		<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $comment->has_children ? 'parent' : '' ); ?>>

			<article id="div-comment-<?php comment_ID(); ?>" class="comment-body">
				<div class="comment-author vcard">
					<?php
					$args['avatar_size'] = absint( $args['avatar_size'] ?? 48 );
					if ( $args['avatar_size'] !== 0 ) {
						echo get_avatar( $comment, $args['avatar_size'] );
					}
					?>
					<div class="comment-meta-wrap">
						<div class="comment-metadata">
							<span class="comment-author">
								<?php
								$comment_author_url = get_comment_author_url( $comment );
								if ( $comment_author_url ) {
									printf(
										'<a href="%1$s" rel="external nofollow ugc" class="url">%2$s</a>',
										esc_url( $comment_author_url ),
										esc_html( get_comment_author( $comment ) )
									);
								} else {
									echo esc_html( get_comment_author( $comment ) );
								}
								?>
							</span>
							<span class="sep"></span>
							<a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
								<time datetime="<?php echo esc_attr( get_comment_date( DATE_W3C, $comment ) ); ?>">
									<?php echo esc_html( get_comment_date( '', $comment ) ); ?>
								</time>
							</a>
							<?php edit_comment_link( esc_html__( 'Edit', 'bertex-starter' ), '<span class="edit-link">', '</span>' ); ?>
						</div><!-- .comment-metadata -->

						<?php if ( '0' === $comment->comment_approved ) : ?>
							<em class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'bertex-starter' ); ?></em>
						<?php endif; ?>
					</div>
				</div><!-- .comment-author -->

				<div class="comment-content">
					<?php comment_text(); ?>
				</div><!-- .comment-content -->

				<?php
				comment_reply_link( array_merge( $args, [
					'add_below' => 'div-comment',
					'depth'     => $depth,
					'max_depth' => $args['max_depth'],
					'before'    => '<div class="reply">',
					'after'     => '</div>',
				] ) );
				?>

			</article><!-- .comment-body -->
		<?php
		// Note: closing tag is handled by wp_list_comments.
	}
endif;
