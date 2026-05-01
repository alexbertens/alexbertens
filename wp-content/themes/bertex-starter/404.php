<?php
/**
 * 404.php — Error 404 page template
 *
 * @package BertexStarter
 * @since   1.0.0
 */

get_header();
?>

<div id="content" class="site-content">
	<div class="wrap">

		<main id="main" class="content-area" role="main">

			<section class="error-404 not-found">
				<header class="page-header">
					<h1 class="page-title"><?php esc_html_e( '404 — Page Not Found', 'bertex-starter' ); ?></h1>
				</header><!-- .page-header -->

				<div class="page-content">
					<p>
						<?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'bertex-starter' ); ?>
					</p>

					<?php get_search_form(); ?>

					<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
						<div class="widget-area 404-widgets">
							<?php dynamic_sidebar( 'sidebar-1' ); ?>
						</div>
					<?php endif; ?>

				</div><!-- .page-content -->
			</section><!-- .error-404 -->

		</main><!-- #main -->

	</div><!-- .wrap -->
</div><!-- #content -->

<?php get_footer();
