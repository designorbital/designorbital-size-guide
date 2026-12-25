<?php
/**
 * Plugin Name:       DesignOrbital Size Guide
 * Description:       Shows customers their size, with size charts you make in the block editor and a block you can place and style anywhere in your WooCommerce store.
 * Version:           1.0.0
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            DesignOrbital
 * Author URI:        https://designorbital.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       designorbital-size-guide
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the plugin, unless the Pro version is active and replaces it.
 *
 * Checked on `plugins_loaded`, so every plugin is loaded whatever the order.
 */
function dosg_lite_load() {
	if ( defined( 'DOSG_PRO_VERSION' ) ) {
		return;
	}

	define( 'DOSG_VERSION', '1.0.0' );
	define( 'DOSG_FILE', __FILE__ );
	define( 'DOSG_DIR', trailingslashit( plugin_dir_path( DOSG_FILE ) ) );
	define( 'DOSG_ADMIN_PAGE', 'designorbital-size-guide-page' );

	require_once DOSG_DIR . 'includes/bootstrap.php';
	require_once DOSG_DIR . 'includes/review-notice.php';

	add_action( 'admin_init', 'dosg_activation_redirect' );
}
add_action( 'plugins_loaded', 'dosg_lite_load', 5 );

/**
 * Asks for the plugin's page to open after activation.
 *
 * Only a short-lived flag is set here; the redirect happens on the next admin
 * load. Network-wide activation does not redirect.
 *
 * @param bool $network_wide Whether the plugin is activated for the whole network.
 */
function dosg_activate( $network_wide = false ) {
	if ( ! $network_wide ) {
		set_transient( 'dosg_activation_redirect', 1, 30 );
	}
}
register_activation_hook( __FILE__, 'dosg_activate' );

/**
 * Opens the plugin's page once, right after the plugin is activated.
 *
 * Skipped when several plugins are activated together, in the network admin
 * and for users who cannot open the page.
 */
function dosg_activation_redirect() {
	// Background requests leave the flag for the next page load.
	if ( wp_doing_ajax() || ! get_transient( 'dosg_activation_redirect' ) ) {
		return;
	}

	delete_transient( 'dosg_activation_redirect' );

	if (
		is_network_admin() ||
		! current_user_can( 'manage_options' ) ||
		isset( $_GET['activate-multi'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks which WordPress screen this is.
	) {
		return;
	}

	wp_safe_redirect( admin_url( 'admin.php?page=' . DOSG_ADMIN_PAGE ) );
	exit;
}
