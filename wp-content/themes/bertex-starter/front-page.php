<?php
/**
 * front-page.php — Static front page template
 *
 * @package BertexStarter
 * @since   1.0.0
 */

get_header();
?>

<div id="content" class="site-content">

	<?php while ( have_posts() ) : the_post(); ?>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="hero-image alignfull">
				<?php the_post_thumbnail( 'btx-wide', [ 'loading' => 'eager' ] ); ?>
			</div>
		<?php endif; ?>

		<div class="wrap">
			<main id="main" class="content-area" role="main">
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					</header>

					<div class="entry-content">
						<?php
						the_content();
						wp_link_pages( [
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bertex-starter' ),
							'after'  => '</div>',
						] );
						?>
					</div><!-- .entry-content -->

				</article><!-- #post-<?php the_ID(); ?> -->
			</main><!-- #main -->
		</div><!-- .wrap -->

	<?php endwhile; ?>

</div><!-- #content -->

<?php get_footer();
