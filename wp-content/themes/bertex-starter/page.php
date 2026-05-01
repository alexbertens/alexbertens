<?php
/**
 * page.php — Static page template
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

				<?php get_template_part( 'template-parts/content/content', 'page' ); ?>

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
