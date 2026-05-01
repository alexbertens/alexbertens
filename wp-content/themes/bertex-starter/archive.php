<?php
/**
 * archive.php — Archive template (categories, tags, authors, dates, CPT archives)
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
						<?php btx_archive_title(); ?>
					</h1>
					<?php
					$archive_description = get_the_archive_description();
					if ( $archive_description ) :
					?>
						<div class="archive-description">
							<?php echo wp_kses_post( $archive_description ); ?>
						</div>
					<?php endif; ?>
				</header><!-- .page-header -->

				<div class="posts-loop">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/content/content', get_post_type() ); ?>
					<?php endwhile; ?>
				</div><!-- .posts-loop -->

				<?php the_posts_pagination( [
					'mid_size'           => 2,
					'prev_text'          => esc_html__( '← Previous', 'bertex-starter' ),
					'next_text'          => esc_html__( 'Next →',     'bertex-starter' ),
					'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'bertex-starter' ) . ' </span>',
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
