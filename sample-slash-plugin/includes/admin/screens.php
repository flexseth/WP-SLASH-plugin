<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the top-level admin menu item.
 */
function slash_demo_register_admin_menu() {
	add_menu_page(
		esc_html__( 'SLASH Demo Settings', 'slash-demo' ),
		esc_html__( 'SLASH Demo', 'slash-demo' ),
		'manage_options',
		'slash-demo',
		'slash_demo_render_settings_screen',
		'dashicons-admin-generic',
		80
	);
}

/**
 * Render the settings screen HTML.
 */
function slash_demo_render_settings_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$saved_message = get_option( 'slash_demo_welcome_message', '' );
	$updated       = isset( $_GET['slash_updated'] ) && '1' === $_GET['slash_updated'];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SLASH Architecture Settings', 'slash-demo' ); ?></h1>

		<?php if ( $updated ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><?php esc_html_e( 'Settings saved successfully.', 'slash-demo' ); ?></p>
			</div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'slash_demo_save_action', 'slash_demo_nonce' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="slash_demo_message">
							<?php esc_html_e( 'Welcome Message', 'slash-demo' ); ?>
						</label>
					</th>
					<td>
						<input
							type="text"
							id="slash_demo_message"
							name="slash_demo_message"
							value="<?php echo esc_attr( $saved_message ); ?>"
							class="regular-text"
						/>
					</td>
				</tr>
			</table>

			<?php submit_button( __( 'Save Settings', 'slash-demo' ), 'primary', 'slash_demo_submit' ); ?>
		</form>
	</div>
	<?php
}
