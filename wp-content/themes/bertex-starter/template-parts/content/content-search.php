<?php
/**
 * template-parts/content/content-search.php — Search result card
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card post-card--search' ); ?>>

	<div class="card-body">
		<header class="entry-header">
			<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

			<?php if ( 'post' === get_post_type() ) : ?>
				<?php btx_entry_meta( true, false ); ?>
			<?php endif; ?>
		</header><!-- .entry-header -->

		<?php if ( has_post_thumbnail() ) : ?>
			<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1" class="post-thumbnail--search">
				<?php the_post_thumbnail( 'btx-card', [ 'alt' => '' ] ); ?>
			</a>
		<?php endif; ?>

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div><!-- .entry-summary -->
	</div><!-- .card-body -->

</article><!-- #post-<?php the_ID(); ?> -->
