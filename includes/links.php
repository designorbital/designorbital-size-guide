<?php
/**
 * The pages on designorbital.com the admin page links to.
 *
 * One central list. A link left empty is not shown, so a page that is not
 * online yet never becomes a broken link.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the admin page's links.
 *
 * @return array Plugin pages keyed by `docs`, `preview`, `contact` and `review`, and under
 *               `blocks` the `docs` and `preview` pages keyed by block name.
 */
function dosg_get_links() {
	$demo = 'https://demo.designorbital.com/woo-plugins/size-guide/';
	$docs = 'https://designorbital.com/wordpress-doc/how-to-use-designorbital-size-guide/';

	/**
	 * Filters the admin page's links.
	 *
	 * @param array $links Links; an empty one is not shown.
	 */
	return (array) apply_filters(
		'dosg_links',
		array(
			'docs'    => $docs,
			'preview' => $demo,
			'contact' => 'https://designorbital.com/contact/',
			'review'  => '',
			'blocks'  => array(
				'designorbital-size-guide/size-guide' => array(
					'preview' => $demo,
					'docs'    => $docs,
				),
				'designorbital-size-guide/size-table' => array(
					'preview' => $demo,
					'docs'    => $docs,
				),
			),
		)
	);
}

/**
 * Returns the cards of the Blocks screen.
 *
 * @return array[] Arrays with `name`, `title`, `description`, `links` and `isInner`
 *                 (true for a block that only works inside another one).
 */
function dosg_get_block_cards() {
	$links = dosg_get_links();
	$cards = array();

	foreach ( array( 'size-guide', 'size-chart', 'size-table' ) as $slug ) {
		$name  = 'designorbital-size-guide/' . $slug;
		$block = WP_Block_Type_Registry::get_instance()->get_registered( $name );

		if ( $block ) {
			$cards[] = array(
				'name'        => $name,
				// The brand in the editor's block names is not needed on our own page.
				'title'       => str_replace( ' (DesignOrbital)', '', $block->title ),
				'description' => $block->description,
				'links'       => $links['blocks'][ $name ] ?? array(),
				'isInner'     => ! empty( $block->ancestor ),
			);
		}
	}

	return $cards;
}
