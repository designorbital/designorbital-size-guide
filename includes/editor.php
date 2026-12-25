<?php
/**
 * Editor-wide additions: the inserter category and the data the blocks need.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The inserter category, shared with the other DesignOrbital plugins so all
 * DesignOrbital blocks sit together.
 */
define( 'DOSG_BLOCK_CATEGORY', 'designorbital-starter-blocks' );

/**
 * Adds the "DesignOrbital Blocks" category at the top of the inserter, unless
 * another DesignOrbital plugin has already added it.
 *
 * Other block plugins also put their category first, so this runs last.
 *
 * @param array $categories Block categories.
 * @return array Block categories.
 */
function dosg_block_categories( $categories ) {
	$categories = (array) $categories;

	if ( in_array( DOSG_BLOCK_CATEGORY, wp_list_pluck( $categories, 'slug' ), true ) ) {
		return $categories;
	}

	// The logo is set in src/editor/index.js.
	array_unshift(
		$categories,
		array(
			'slug'  => DOSG_BLOCK_CATEGORY,
			'title' => __( 'DesignOrbital Blocks', 'designorbital-size-guide' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'dosg_block_categories', PHP_INT_MAX );

/**
 * Returns the data the blocks need in the editor.
 *
 * @return array Data.
 */
function dosg_get_editor_data() {
	return array(
		'category'  => DOSG_BLOCK_CATEGORY,
		'tables'    => dosg_get_ready_tables(),
		// Only for users who may open the list.
		'chartsUrl' => current_user_can( get_post_type_object( DOSG_CHART )->cap->edit_posts ) ? admin_url( 'edit.php?post_type=' . DOSG_CHART ) : '',
	);
}

/**
 * Enqueues the editor script: category logo and the blocks' data.
 */
function dosg_enqueue_editor_script() {
	$asset_file = DOSG_DIR . 'build/editor/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'dosg-editor',
		plugin_dir_url( DOSG_FILE ) . 'build/editor/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_add_inline_script(
		'dosg-editor',
		'window.dosgEditor = ' . wp_json_encode( dosg_get_editor_data(), JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'dosg_enqueue_editor_script' );

/**
 * Enqueues the "Where it shows" panel on the edit screen of a chart.
 */
function dosg_enqueue_chart_panel() {
	$asset_file = DOSG_DIR . 'build/chart/index.asset.php';

	if ( DOSG_CHART !== get_current_screen()->post_type || ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script(
		'dosg-chart',
		plugin_dir_url( DOSG_FILE ) . 'build/chart/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'dosg-chart', 'designorbital-size-guide' );
}
add_action( 'enqueue_block_editor_assets', 'dosg_enqueue_chart_panel' );
