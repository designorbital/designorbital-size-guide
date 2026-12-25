<?php
/**
 * Registers the blocks, and what they share on the front end.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers every block in the manifest made by `wp-scripts build-blocks-manifest`.
 */
function dosg_register_blocks() {
	$manifest = DOSG_DIR . 'build/blocks-manifest.php';

	if ( file_exists( $manifest ) ) {
		wp_register_block_types_from_metadata_collection( DOSG_DIR . 'build', $manifest );
	}
}
add_action( 'init', 'dosg_register_blocks' );

/**
 * Returns the chart a block shows: the chosen one, or that of the product.
 *
 * @param WP_Block $block  Block with `postId` in its context.
 * @param int      $chosen Chosen chart ID, 0 to find it by product.
 * @return int Chart ID, 0 without a chart.
 */
function dosg_get_block_chart_id( $block, $chosen ) {
	if ( $chosen ) {
		return (int) $chosen;
	}

	$post_id = (int) ( $block->context['postId'] ?? get_the_ID() );

	return 'product' === get_post_type( $post_id ) ? dosg_get_product_chart_id( $post_id ) : 0;
}

/**
 * Remembers which popups the page needs. Products that share a chart share its
 * popup.
 *
 * @param int $chart_id Chart to add, 0 to only read the list.
 * @return int[] Chart IDs.
 */
function dosg_add_popup( $chart_id = 0 ) {
	static $chart_ids = array();

	if ( $chart_id ) {
		$chart_ids[ $chart_id ] = $chart_id;
	}

	return $chart_ids;
}

/**
 * Prints the popups at the end of the page, so nothing around the block can
 * cut them off and they take the page's own colours.
 */
function dosg_print_popups() {
	$chart_ids = dosg_add_popup();

	if ( ! $chart_ids ) {
		return;
	}

	// Without a background in the theme there is nothing to inherit.
	$class = wp_get_global_styles( array( 'color', 'background' ) ) ? 'dosg-popup' : 'dosg-popup has-default-background';

	foreach ( $chart_ids as $chart_id ) {
		$id = 'dosg-size-guide-' . $chart_id;
		?>
		<dialog id="<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $class ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-title" data-wp-interactive="dosg" data-wp-init="callbacks.openFromAddress" data-wp-on--click="actions.closeOnBackdrop">
			<div class="dosg-popup__header">
				<h2 id="<?php echo esc_attr( $id ); ?>-title" class="dosg-popup__title"><?php echo esc_html( get_the_title( $chart_id ) ); ?></h2>
				<button type="button" class="dosg-popup__close" aria-label="<?php esc_attr_e( 'Close', 'designorbital-size-guide' ); ?>" data-wp-on--click="actions.closePopup">
					<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m13.06 12 6.47-6.47-1.06-1.06L12 10.94 5.53 4.47 4.47 5.53 10.94 12l-6.47 6.47 1.06 1.06L12 13.06l6.47 6.47 1.06-1.06L13.06 12Z"/></svg>
				</button>
			</div>
			<div class="dosg-popup__content is-layout-flow">
				<?php echo dosg_render_chart( $chart_id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks. ?>
			</div>
		</dialog>
		<?php
	}
}
add_action( 'wp_footer', 'dosg_print_popups', 5 );
