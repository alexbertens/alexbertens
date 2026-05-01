<?php
/**
 * footer.php — Site footer
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?>

	</div><!-- #content -->
</div><!-- #page .site -->

<footer id="colophon" class="site-footer" role="contentinfo">

	<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) || is_active_sidebar( 'footer-4' ) ) : ?>
		<div class="footer-widgets">
			<div class="container">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php if ( is_active_sidebar( "footer-{$i}" ) ) : ?>
						<div class="footer-widget-column">
							<?php dynamic_sidebar( "footer-{$i}" ); ?>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div><!-- .container -->
		</div><!-- .footer-widgets -->
	<?php endif; ?>

	<div class="container">
		<div class="site-info">

			<span class="copyright">
				<?php btx_copyright(); ?>
			</span>

			<?php if ( get_theme_mod( 'btx_footer_show_nav', true ) && has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer Navigation', 'bertex-starter' ); ?>">
					<?php
					wp_nav_menu( [
						'theme_location' => 'footer',
						'menu_class'     => 'nav-menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					] );
					?>
				</nav>
			<?php endif; ?>

		</div><!-- .site-info -->
	</div><!-- .container -->

</footer><!-- #colophon -->

<?php get_template_part( 'template-parts/footer/site-info' ); ?>

<?php wp_footer(); ?>

</body>
</html>
