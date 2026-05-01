<?php
/**
 * template-parts/header/navigation.php — Primary navigation
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?>
<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'bertex-starter' ); ?>">

	<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'bertex-starter' ); ?>">
		<span class="icon-bar" aria-hidden="true"></span>
		<span class="icon-bar" aria-hidden="true"></span>
		<span class="icon-bar" aria-hidden="true"></span>
		<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'bertex-starter' ); ?></span>
	</button>

	<?php
	wp_nav_menu( [
		'theme_location'  => 'primary',
		'menu_id'         => 'primary-menu',
		'menu_class'      => 'nav-menu',
		'container'       => false,
		'fallback_cb'     => 'btx_nav_fallback',
		'link_before'     => '',
		'link_after'      => '',
		'walker'          => new Walker_Nav_Menu(),
	] );
	?>

</nav><!-- #site-navigation -->

<?php
if ( ! function_exists( 'btx_nav_fallback' ) ) :
	/**
	 * Fallback when no primary menu is assigned — shows Pages list.
	 *
	 * @param array $args wp_nav_menu arguments.
	 */
	function btx_nav_fallback( array $args ): void {
		if ( current_user_can( 'manage_options' ) ) {
			printf(
				'<ul id="%s" class="%s"><li><a href="%s">%s</a></li></ul>',
				esc_attr( $args['menu_id'] ),
				esc_attr( $args['menu_class'] ),
				esc_url( admin_url( 'nav-menus.php' ) ),
				esc_html__( '+ Add a menu', 'bertex-starter' )
			);
		} else {
			wp_page_menu( [
				'menu_class'  => $args['menu_class'],
				'menu_id'     => $args['menu_id'],
				'before'      => '',
				'after'       => '',
				'link_before' => '',
				'link_after'  => '',
				'echo'        => true,
			] );
		}
	}
endif;
