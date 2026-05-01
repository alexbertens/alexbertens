<?php
/**
 * template-parts/content/content.php — Default post card (used in loop / archive)
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

	<?php btx_post_thumbnail( 'btx-card' ); ?>

	<div class="card-body">

		<header class="entry-header">
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
			endif;
			?>

			<?php if ( 'post' === get_post_type() ) : ?>
				<?php btx_entry_meta(); ?>
			<?php endif; ?>
		</header><!-- .entry-header -->

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div><!-- .entry-summary -->

		<a class="button button--secondary read-more" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read more about %s', 'bertex-starter' ), get_the_title() ) ); ?>">
			<?php esc_html_e( 'Read more', 'bertex-starter' ); ?>
		</a>

	</div><!-- .card-body -->

</article><!-- #post-<?php the_ID(); ?> -->
