<?php
/**
 * Size charts: a post type edited in the block editor, and the rules that say
 * which products show which chart.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOSG_CHART', 'dosg_chart' );

/**
 * Registers the post type. It has no pages of its own on the site: a chart
 * shows through the Size Guide block.
 */
function dosg_register_charts() {
	register_post_type(
		DOSG_CHART,
		array(
			'labels'            => array(
				'name'                     => __( 'Size charts', 'designorbital-size-guide' ),
				'singular_name'            => __( 'Size chart', 'designorbital-size-guide' ),
				'add_new'                  => __( 'Add size chart', 'designorbital-size-guide' ),
				'add_new_item'             => __( 'Add size chart', 'designorbital-size-guide' ),
				'edit_item'                => __( 'Edit size chart', 'designorbital-size-guide' ),
				'new_item'                 => __( 'New size chart', 'designorbital-size-guide' ),
				'search_items'             => __( 'Search size charts', 'designorbital-size-guide' ),
				'not_found'                => __( 'No size charts found.', 'designorbital-size-guide' ),
				'not_found_in_trash'       => __( 'No size charts found in Trash.', 'designorbital-size-guide' ),
				'all_items'                => __( 'Size charts', 'designorbital-size-guide' ),
				'item_published'           => __( 'Size chart published.', 'designorbital-size-guide' ),
				'item_updated'             => __( 'Size chart updated.', 'designorbital-size-guide' ),
				'item_reverted_to_draft'   => __( 'Size chart reverted to draft.', 'designorbital-size-guide' ),
				'item_trashed'             => __( 'Size chart trashed.', 'designorbital-size-guide' ),
				'item_published_privately' => __( 'Size chart published privately.', 'designorbital-size-guide' ),
				'item_scheduled'           => __( 'Size chart scheduled.', 'designorbital-size-guide' ),
			),
			'public'            => false,
			'show_ui'           => true,
			// Products → Size charts.
			'show_in_menu'      => 'edit.php?post_type=product',
			'show_in_admin_bar' => false,
			'show_in_rest'      => true,
			'rest_base'         => 'dosg-charts',
			// Whoever manages the products manages their size charts.
			'capability_type'   => 'product',
			'map_meta_cap'      => true,
			'supports'          => array( 'title', 'editor', 'revisions', 'custom-fields' ),
		)
	);

	$ids = array(
		'type'  => 'array',
		'items' => array(
			'type'    => 'integer',
			'minimum' => 1,
		),
	);

	register_post_meta(
		DOSG_CHART,
		'dosg_rules',
		array(
			'type'              => 'object',
			'single'            => true,
			'default'           => array(
				'products'   => array(),
				'categories' => array(),
			),
			'sanitize_callback' => 'dosg_sanitize_rules',
			'auth_callback'     => function ( $allowed, $key, $post_id, $user_id ) {
				return user_can( $user_id, 'edit_post', $post_id );
			},
			'show_in_rest'      => array(
				'schema' => array(
					'type'                 => 'object',
					'properties'           => array(
						'products'   => $ids,
						'categories' => $ids,
					),
					'additionalProperties' => false,
				),
			),
		)
	);
}
add_action( 'init', 'dosg_register_charts' );

/**
 * Keeps only lists of IDs.
 *
 * @param mixed $rules Rules.
 * @return array Lists of IDs keyed by `products` and `categories`.
 */
function dosg_sanitize_rules( $rules ) {
	$rules = is_array( $rules ) ? $rules : array();
	$clean = array();

	foreach ( array( 'products', 'categories' ) as $key ) {
		$ids           = is_array( $rules[ $key ] ?? null ) ? $rules[ $key ] : array();
		$clean[ $key ] = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	}

	return $clean;
}

/**
 * Suggests a name for a new chart.
 *
 * @param string  $text Placeholder of the title.
 * @param WP_Post $post Post.
 * @return string Placeholder.
 */
function dosg_chart_title_placeholder( $text, $post ) {
	return DOSG_CHART === $post->post_type
		? __( 'Name, such as Women’s clothing', 'designorbital-size-guide' )
		: $text;
}
add_filter( 'enter_title_here', 'dosg_chart_title_placeholder', 10, 2 );

/**
 * Returns which chart belongs to which product and category.
 *
 * Kept in one option, so a product page needs no query to find its chart.
 *
 * @return array[] Chart IDs keyed by ID, under `products` and `categories`.
 */
function dosg_get_index() {
	$index = get_option( 'dosg_index' );

	if ( is_array( $index ) ) {
		return $index;
	}

	$index  = array(
		'products'   => array(),
		'categories' => array(),
	);
	$charts = get_posts(
		array(
			'post_type'     => DOSG_CHART,
			'post_status'   => 'publish',
			'numberposts'   => -1,
			// The newest chart comes last and wins.
			'orderby'       => 'ID',
			'order'         => 'ASC',
			'fields'        => 'ids',
			'no_found_rows' => true,
		)
	);

	foreach ( $charts as $chart_id ) {
		$rules = dosg_sanitize_rules( get_post_meta( $chart_id, 'dosg_rules', true ) );

		foreach ( $rules as $key => $ids ) {
			foreach ( $ids as $id ) {
				$index[ $key ][ $id ] = $chart_id;
			}
		}
	}

	update_option( 'dosg_index', $index, true );

	return $index;
}

/**
 * Forgets the index, so it is made again when it is next needed.
 */
function dosg_reset_index() {
	delete_option( 'dosg_index' );
}

/**
 * Resets the index when a chart's rules change.
 *
 * @param int|int[] $meta_id   Meta ID, not used.
 * @param int       $object_id Post ID, not used.
 * @param string    $meta_key  Meta key.
 */
function dosg_reset_index_on_meta( $meta_id, $object_id, $meta_key ) {
	if ( 'dosg_rules' === $meta_key ) {
		dosg_reset_index();
	}
}
add_action( 'added_post_meta', 'dosg_reset_index_on_meta', 10, 3 );
add_action( 'updated_post_meta', 'dosg_reset_index_on_meta', 10, 3 );
add_action( 'deleted_post_meta', 'dosg_reset_index_on_meta', 10, 3 );

/**
 * Resets the index when a chart is published, unpublished or trashed.
 *
 * @param string  $new_status New status.
 * @param string  $old_status Old status.
 * @param WP_Post $post       Post.
 */
function dosg_reset_index_on_status( $new_status, $old_status, $post ) {
	if ( DOSG_CHART === $post->post_type && $new_status !== $old_status ) {
		dosg_reset_index();
	}
}
add_action( 'transition_post_status', 'dosg_reset_index_on_status', 10, 3 );

/**
 * Resets the index when a chart is deleted for good.
 *
 * @param int     $post_id Post ID, not used.
 * @param WP_Post $post    Post.
 */
function dosg_reset_index_on_delete( $post_id, $post ) {
	if ( DOSG_CHART === $post->post_type ) {
		dosg_reset_index();
	}
}
add_action( 'deleted_post', 'dosg_reset_index_on_delete', 10, 2 );

/**
 * Returns the chart of a product: its own, or that of its deepest category
 * with a chart. A category without a chart uses the one of its parent.
 *
 * @param int $product_id Product ID.
 * @return int Chart ID, 0 without a chart.
 */
function dosg_get_product_chart_id( $product_id ) {
	$index    = dosg_get_index();
	$chart_id = $index['products'][ $product_id ] ?? 0;

	if ( ! $chart_id && $index['categories'] ) {
		$terms = get_the_terms( $product_id, 'product_cat' );
		$best  = -1;

		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			// From the category itself up to its top parent.
			$path = array_merge( array( $term->term_id ), get_ancestors( $term->term_id, 'product_cat', 'taxonomy' ) );

			foreach ( $path as $step => $term_id ) {
				$found = $index['categories'][ $term_id ] ?? 0;

				if ( $found ) {
					$depth = count( $path ) - $step;

					// Equally deep: the newest chart, as everywhere.
					if ( $depth > $best || ( $depth === $best && $found > $chart_id ) ) {
						$best     = $depth;
						$chart_id = $found;
					}
					break;
				}
			}
		}
	}

	/**
	 * Filters which size chart a product shows.
	 *
	 * @param int $chart_id   Chart ID, 0 without a chart.
	 * @param int $product_id Product ID.
	 */
	return (int) apply_filters( 'dosg_product_chart_id', $chart_id, $product_id );
}

/**
 * Returns the content of a published chart, ready to print. Each chart is made
 * once per page view, however many products show it.
 *
 * @param int $chart_id Chart ID.
 * @return string HTML, empty when there is nothing to show.
 */
function dosg_render_chart( $chart_id ) {
	static $charts       = array();
	static $is_rendering = false;

	if ( isset( $charts[ $chart_id ] ) ) {
		return $charts[ $chart_id ];
	}

	$chart = $chart_id ? get_post( $chart_id ) : null;

	// A Size Guide block inside a chart would never end.
	if ( $is_rendering || ! $chart || DOSG_CHART !== $chart->post_type || 'publish' !== $chart->post_status ) {
		return '';
	}

	$is_rendering        = true;
	$charts[ $chart_id ] = trim( wp_filter_content_tags( do_blocks( $chart->post_content ), 'dosg_chart' ) );
	$is_rendering        = false;

	return $charts[ $chart_id ];
}

/**
 * Adds a column to the list of charts that says where each one shows.
 *
 * @param string[] $columns Columns.
 * @return string[] Columns.
 */
function dosg_chart_columns( $columns ) {
	$date = array_intersect_key( $columns, array( 'date' => '' ) );
	unset( $columns['date'] );

	return $columns + array( 'dosg_shows_on' => __( 'Shows on', 'designorbital-size-guide' ) ) + $date;
}
add_filter( 'manage_' . DOSG_CHART . '_posts_columns', 'dosg_chart_columns' );

/**
 * Prints the categories and products of a chart.
 *
 * @param string $column   Column.
 * @param int    $chart_id Chart ID.
 */
function dosg_print_chart_column( $column, $chart_id ) {
	if ( 'dosg_shows_on' !== $column ) {
		return;
	}

	$rules = dosg_sanitize_rules( get_post_meta( $chart_id, 'dosg_rules', true ) );
	$names = array();

	foreach ( $rules['categories'] as $term_id ) {
		$term = get_term( $term_id, 'product_cat' );

		if ( $term instanceof WP_Term ) {
			$names[] = $term->name;
		}
	}

	$count = count( $rules['products'] );

	if ( $count ) {
		$names[] = sprintf(
			/* translators: %s: number of products. */
			_n( '%s product', '%s products', $count, 'designorbital-size-guide' ),
			number_format_i18n( $count )
		);
	}

	echo esc_html( $names ? implode( ', ', $names ) : __( 'Nothing chosen yet', 'designorbital-size-guide' ) );
}
add_action( 'manage_' . DOSG_CHART . '_posts_custom_column', 'dosg_print_chart_column', 10, 2 );
