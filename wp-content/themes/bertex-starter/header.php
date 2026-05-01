<?php
/**
 * header.php — Site header
 *
 * @package BertexStarter
 * @since   1.0.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> itemscope itemtype="<?php echo esc_attr( btx_schema_type() ); ?>">
<?php wp_body_open(); ?>

<div id="page" class="site">

	<a class="skip-link screen-reader-text" href="#main">
		<?php esc_html_e( 'Skip to content', 'bertex-starter' ); ?>
	</a>

	<header id="masthead" class="site-header" role="banner">
		<div class="container">

			<?php get_template_part( 'template-parts/header/site-branding' ); ?>

			<?php get_template_part( 'template-parts/header/navigation' ); ?>

		</div><!-- .container -->
	</header><!-- #masthead -->
