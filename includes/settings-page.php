<?php
/**
 * The plugin's admin page. Its screens are in src/admin/index.js.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the page to the admin menu.
 */
function dosg_add_settings_page() {
	$hook = add_submenu_page(
		'woocommerce',
		__( 'Size Guide', 'designorbital-size-guide' ),
		__( 'Size Guide', 'designorbital-size-guide' ),
		'manage_options',
		DOSG_ADMIN_PAGE,
		'dosg_render_settings_page'
	);

	if ( $hook ) {
		add_action( 'admin_print_scripts-' . $hook, 'dosg_enqueue_settings_page' );
	}
}
add_action( 'admin_menu', 'dosg_add_settings_page' );

/**
 * Prints the element the page is drawn into by build/admin/index.js.
 */
function dosg_render_settings_page() {
	printf(
		'<div id="dosg-settings"><p class="dosg-loading">%s</p></div>',
		esc_html__( 'Loading…', 'designorbital-size-guide' )
	);
}

/**
 * Returns the data the admin page needs.
 *
 * @return array Data.
 */
function dosg_get_admin_data() {
	$data = array(
		'version'   => DOSG_VERSION,
		'chartsUrl' => admin_url( 'edit.php?post_type=' . DOSG_CHART ),
		'newChart'  => admin_url( 'post-new.php?post_type=' . DOSG_CHART ),
		// Only a block theme has the Single Product template in the Site Editor.
		'editorUrl' => wp_is_block_theme() ? admin_url( 'site-editor.php?p=/template' ) : '',
		'links'     => dosg_get_links(),
		'blocks'    => dosg_get_block_cards(),
	);

	/**
	 * Filters the data of the admin page.
	 *
	 * @param array $data Data.
	 */
	return (array) apply_filters( 'dosg_admin_data', $data );
}

/**
 * Enqueues the page's script and styles.
 */
function dosg_enqueue_settings_page() {
	$asset_file = DOSG_DIR . 'build/admin/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'dosg-settings',
		plugin_dir_url( DOSG_FILE ) . 'build/admin/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_enqueue_style(
		'dosg-settings',
		plugin_dir_url( DOSG_FILE ) . 'build/admin/index.css',
		array( 'wp-components' ),
		$asset['version']
	);
	wp_style_add_data( 'dosg-settings', 'rtl', 'replace' );
	wp_set_script_translations( 'dosg-settings', 'designorbital-size-guide' );
	wp_add_inline_script(
		'dosg-settings',
		'window.dosgAdmin = ' . wp_json_encode( dosg_get_admin_data(), JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}

/**
 * Adds a "Settings" link to the plugin's row on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[] Action links.
 */
function dosg_plugin_action_links( $links ) {
	array_unshift(
		$links,
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'admin.php?page=' . DOSG_ADMIN_PAGE ) ),
			esc_html__( 'Settings', 'designorbital-size-guide' )
		)
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( DOSG_FILE ), 'dosg_plugin_action_links' );
