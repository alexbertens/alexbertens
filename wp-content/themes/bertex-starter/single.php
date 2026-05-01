<?php
/**
 * single.php — Single post template
 *
 * @package BertexStarter
 * @since   1.0.0
 */

get_header();
?>

<div id="content" class="site-content">
	<div class="wrap">

		<main id="main" class="content-area" role="main">

			<?php while ( have_posts() ) : the_post(); ?>

				<?php btx_track_post_views( get_the_ID() ); ?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/Article">

					<header class="entry-header">
						<?php btx_post_thumbnail( 'btx-featured' ); ?>
						<?php the_title( '<h1 class="entry-title" itemprop="headline">', '</h1>' ); ?>
						<?php btx_entry_meta( true, false ); ?>
					</header><!-- .entry-header -->

					<div class="entry-content" itemprop="articleBody">
						<?php
						the_content(
							sprintf(
								wp_kses(
									/* translators: %s: post title */
									__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'bertex-starter' ),
									[ 'span' => [ 'class' => [] ] ]
								),
								wp_kses_post( get_the_title() )
							)
						);
						wp_link_pages( [
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bertex-starter' ),
							'after'  => '</div>',
						] );
						?>
					</div><!-- .entry-content -->

					<footer class="entry-footer">
						<?php btx_entry_footer(); ?>
						<?php edit_post_link( esc_html__( 'Edit', 'bertex-starter' ), '<span class="edit-link">', '</span>' ); ?>
					</footer><!-- .entry-footer -->

				</article><!-- #post-<?php the_ID(); ?> -->

				<?php
				the_post_navigation( [
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( '← Previous Post', 'bertex-starter' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next Post →',     'bertex-starter' ) . '</span> <span class="nav-title">%title</span>',
				] );
				?>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<?php comments_template(); ?>
				<?php endif; ?>

			<?php endwhile; ?>

		</main><!-- #main -->

		<?php if ( btx_has_sidebar() ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>

	</div><!-- .wrap -->
</div><!-- #content -->

<?php get_footer();
