<?php
/**
 * Theme functions and definitions
 *
 * @package AlexBertens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'ALEX_BERTENS_VERSION', '1.0.0' );
define( 'ALEX_BERTENS_THEME_SLUG', 'alex-bertens' );
define( 'ALEX_BERTENS_THEME_PATH', get_template_directory() );
define( 'ALEX_BERTENS_THEME_URL', get_template_directory_uri() );
define( 'ALEX_BERTENS_THEME_ASSETS_PATH', ALEX_BERTENS_THEME_PATH . '/assets/' );
define( 'ALEX_BERTENS_THEME_ASSETS_URL', ALEX_BERTENS_THEME_URL . '/assets/' );
define( 'ALEX_BERTENS_THEME_SCRIPTS_PATH', ALEX_BERTENS_THEME_ASSETS_PATH . 'js/' );
define( 'ALEX_BERTENS_THEME_SCRIPTS_URL', ALEX_BERTENS_THEME_ASSETS_URL . 'js/' );
define( 'ALEX_BERTENS_THEME_STYLE_PATH', ALEX_BERTENS_THEME_ASSETS_PATH . 'css/' );
define( 'ALEX_BERTENS_THEME_STYLE_URL', ALEX_BERTENS_THEME_ASSETS_URL . 'css/' );
define( 'ALEX_BERTENS_THEME_IMAGES_PATH', ALEX_BERTENS_THEME_ASSETS_PATH . 'images/' );
define( 'ALEX_BERTENS_THEME_IMAGES_URL', ALEX_BERTENS_THEME_ASSETS_URL . 'images/' );

