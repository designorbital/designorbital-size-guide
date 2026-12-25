<?php
/**
 * Size Guide: prints the design, or nothing when the product has no chart. A
 * Button without a link opens the chart in a popup, printed in the footer.
 *
 * @package DesignOrbitalSizeGuide
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Rendered inner blocks.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dosg_chart_id = dosg_get_block_chart_id( $block, $attributes['chartId'] );

if ( '' === dosg_render_chart( $dosg_chart_id ) ) {
	return;
}

$dosg_html      = new WP_HTML_Tag_Processor( $content );
$dosg_has_popup = false;

while ( $dosg_html->next_tag( array( 'class_name' => 'wp-block-button__link' ) ) ) {
	if ( 'A' === $dosg_html->get_tag() ) {
		if ( $dosg_html->get_attribute( 'href' ) ) {
			continue;
		}
		$dosg_html->set_attribute( 'role', 'button' );
		$dosg_html->set_attribute( 'tabindex', '0' );
		$dosg_html->set_attribute( 'data-wp-on--keydown', 'actions.openPopupByKey' );
	}

	$dosg_html->set_attribute( 'aria-haspopup', 'dialog' );
	$dosg_html->set_attribute( 'data-wp-on--click', 'actions.openPopup' );
	$dosg_has_popup = true;
}

if ( $dosg_has_popup ) {
	dosg_add_popup( $dosg_chart_id );
}

printf(
	'<div %1$s data-wp-interactive="dosg" %2$s>%3$s</div>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
	wp_interactivity_data_wp_context( array( 'popup' => 'dosg-size-guide-' . $dosg_chart_id ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
	$dosg_html->get_updated_html() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.
);
