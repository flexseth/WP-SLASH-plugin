<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process the admin settings form submission.
 */
function slash_demo_handle_settings_save() {
	// Bail early if our form was not submitted.
	if ( ! isset( $_POST['slash_demo_submit'] ) ) {
		return;
	}

	// Verify nonce.
	if ( ! isset( $_POST['slash_demo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['slash_demo_nonce'] ) ), 'slash_demo_save_action' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'slash-demo' ) );
	}

	// Verify user capabilities.
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to perform this action.', 'slash-demo' ) );
	}

	// Sanitize and save input.
	$message = isset( $_POST['slash_demo_message'] )
		? sanitize_text_field( wp_unslash( $_POST['slash_demo_message'] ) )
		: '';

	update_option( 'slash_demo_welcome_message', $message );

	// Redirect back to the screen with a confirmation flag.
	$redirect_url = add_query_arg(
		array(
			'page'          => 'slash-demo',
			'slash_updated' => '1',
		),
		admin_url( 'admin.php' )
	);

	wp_safe_redirect( $redirect_url );
	exit;
}
