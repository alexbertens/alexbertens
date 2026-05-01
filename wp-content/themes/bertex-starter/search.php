<?php
/**
 * search.php — Search results template
 *
 * @package BertexStarter
 * @since   1.0.0
 */

get_header();
?>

<div id="content" class="site-content">
	<div class="wrap">

		<main id="main" class="content-area" role="main">

			<?php if ( have_posts() ) : ?>

				<header class="page-header">
					<h1 class="page-title">
						<?php
						printf(
							/* translators: %s: search query */
							esc_html__( 'Search results for: %s', 'bertex-starter' ),
							'<span>' . get_search_query() . '</span>'
						);
						?>
					</h1>
				</header><!-- .page-header -->

				<div class="posts-loop">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/content/content', 'search' ); ?>
					<?php endwhile; ?>
				</div><!-- .posts-loop -->

				<?php the_posts_pagination( [
					'mid_size'           => 2,
					'prev_text'          => esc_html__( '← Previous', 'bertex-starter' ),
					'next_text'          => esc_html__( 'Next →',     'bertex-starter' ),
				] ); ?>

			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>

		</main><!-- #main -->

		<?php if ( btx_has_sidebar() ) : ?>
			<?php get_sidebar(); ?>
		<?php endif; ?>

	</div><!-- .wrap -->
</div><!-- #content -->

<?php get_footer();
