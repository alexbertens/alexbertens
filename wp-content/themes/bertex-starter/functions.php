<?php
/**
 * Bertex Starter — functions.php
 *
 * Bootstraps the theme by defining constants and loading modular include files.
 * Child themes: use add_action / add_filter hooks defined throughout inc/ to
 * override or extend any behaviour without editing this file.
 *
 * @package BertexStarter
 * @since   1.0.0
 */

// Guard against direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ---------------------------------------------------------------------------
// Constants
// ---------------------------------------------------------------------------

/** Theme version — bump on release to bust asset caches. */
define( 'BTX_VERSION', '1.0.0' );

/** Absolute path to the theme directory (no trailing slash). */
define( 'BTX_DIR', get_template_directory() );

/** URI to the theme directory (no trailing slash). */
define( 'BTX_URI', get_template_directory_uri() );

// ---------------------------------------------------------------------------
// Load modular include files
// ---------------------------------------------------------------------------

$btx_includes = [
	'/inc/setup.php',         // Theme supports, nav menus, image sizes.
	'/inc/enqueue.php',       // Scripts & styles.
	'/inc/template-tags.php', // Helper functions used in templates.
	'/inc/customizer.php',    // Customizer sections, settings, controls.
	'/inc/helpers.php',       // General utility functions.
	'/inc/design-system.php', // Design system: theme.json + inline CSS, admin UI.
];

foreach ( $btx_includes as $btx_file ) {
	require_once BTX_DIR . $btx_file;
}
