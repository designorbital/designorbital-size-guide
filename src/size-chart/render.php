<?php
/**
 * Size Chart: prints the chart of the Size Guide around it.
 *
 * @package DesignOrbitalSizeGuide
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Not used.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dosg_chart = dosg_render_chart( dosg_get_block_chart_id( $block, $block->context['dosg/chartId'] ?? 0 ) );

if ( '' === $dosg_chart ) {
	return;
}

printf(
	'<div %1$s>%2$s</div>',
	get_block_wrapper_attributes( array( 'class' => 'is-layout-flow' ) ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
	$dosg_chart // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered blocks.
);
