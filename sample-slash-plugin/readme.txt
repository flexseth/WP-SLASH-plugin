=== SLASH Architecture Demo ===
Contributors: The WordPress Contributors
Tags: admin, settings, demo, architecture, SLASH
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Stable tag: 1.0.0

== Description ==

Note: This readme currently contains stubbed, superficial content and was added only to meet the minimum documentation standards for submission. Replace it with complete, accurate plugin documentation before submitting. Update the WordPress and PHP version fields to reflect the minimum versions the plugin supports, and keep "Tested up to" accurate for the WordPress version tested.

SLASH Architecture Demo is a minimal WordPress plugin example that separates plugin setup, hook registration, admin screens, and form handling into focused files.

The plugin adds a SLASH Demo page to the WordPress admin menu. Users with the `manage_options` capability can enter and save a welcome message. The message is stored in the `slash_demo_welcome_message` option and shown again in the settings form.

Saving the form requires a valid WordPress nonce. The submitted message is unslashed and sanitized before it is saved. After saving, the plugin redirects back to the settings page and displays a success notice.

The message is stored as a WordPress option. This demo does not display it on the public-facing site.

= Architecture =

* `slash-demo.php` defines the `Slash_Demo` singleton, sets plugin paths, loads the plugin files, and boots the plugin on `plugins_loaded`.
* `includes/loader.php` loads the shared hook bindings and, for admin requests, the settings screen and form handler.
* `includes/actions.php` registers the admin menu and settings-save hooks.
* `includes/admin/screens.php` registers the menu page and renders the settings form and confirmation notice.
* `includes/admin/handlers.php` checks the submitted nonce and user capability, sanitizes and saves the message, then redirects back to the settings page.

== Installation ==

1. Copy the `sample-slash-plugin` directory into `wp-content/plugins`.
2. In the WordPress admin, activate **SLASH Architecture Demo**.
3. Open **SLASH Demo**, enter a welcome message, and select **Save Settings**.

== Plugin Header ==

Update values for your plugin.

== Frequently Asked Questions ==

= Where is the welcome message displayed? =

It is shown in the plugin's settings form after it has been saved. The demo does not add it to the public-facing site.

= Who can manage the setting? =

Users with the `manage_options` capability can access the settings page and save the message.

== Changelog ==

= 1.0.0 =

* Initial architecture demo.
