<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Admin hooks.
if ( is_admin() ) {
	// Screen registration.
	add_action( 'admin_menu', 'slash_demo_register_admin_menu' );

	// Form submission handler (fires on admin_init before screen HTML renders).
	add_action( 'admin_init', 'slash_demo_handle_settings_save' );
}
