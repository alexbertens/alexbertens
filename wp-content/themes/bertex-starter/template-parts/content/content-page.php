<?php
/**
 * template-parts/content/content-page.php — Static page content
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<header class="entry-header">
		<?php btx_post_thumbnail( 'btx-featured' ); ?>
		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
	</header><!-- .entry-header -->

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages( [
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bertex-starter' ),
			'after'  => '</div>',
		] );
		?>
	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php edit_post_link( esc_html__( 'Edit Page', 'bertex-starter' ), '<span class="edit-link">', '</span>' ); ?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->
