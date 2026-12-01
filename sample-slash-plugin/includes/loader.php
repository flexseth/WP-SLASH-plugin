<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Conditionally load plugin files based on request context.
 */
function slash_demo_load_files() {
	$dir = slash_demo()->plugin_dir . 'includes/';

	// Always load centralized action/filter bindings.
	require_once $dir . 'actions.php';

	// Only load admin screens and handlers inside wp-admin.
	if ( is_admin() ) {
		require_once $dir . 'admin/screens.php';
		require_once $dir . 'admin/handlers.php';
	}
}
