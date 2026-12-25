<?php
/**
 * Loads the plugin's code.
 *
 * The plugin's main file defines DOSG_VERSION, DOSG_FILE and DOSG_DIR first.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DOSG_DIR . 'includes/units.php';
require_once DOSG_DIR . 'includes/charts.php';
require_once DOSG_DIR . 'includes/ready-tables.php';
require_once DOSG_DIR . 'includes/editor.php';
require_once DOSG_DIR . 'includes/patterns.php';
require_once DOSG_DIR . 'includes/blocks.php';
require_once DOSG_DIR . 'includes/links.php';
require_once DOSG_DIR . 'includes/settings-page.php';

/**
 * Tells WooCommerce that the plugin works with its order tables and with the
 * Cart and Checkout blocks.
 */
function dosg_declare_woocommerce_features() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', DOSG_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', DOSG_FILE, true );
	}
}
add_action( 'before_woocommerce_init', 'dosg_declare_woocommerce_features' );
