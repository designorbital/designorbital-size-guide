/**
 * Size Guide: holds a design made of WordPress blocks. A Button without a link
 * opens the size chart in a popup; a Size Chart block shows it on the page.
 */

/**
 * WordPress dependencies
 */
import { InnerBlocks } from '@wordpress/block-editor';
import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { table } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import metadata from './block.json';
import './style.scss';
import Edit from './edit';
import variations from './variations';

registerBlockType( metadata.name, {
	icon: table,
	edit: Edit,
	// Only the inner blocks; render.php prints the wrapper.
	save: () => <InnerBlocks.Content />,
	variations,
	// The preview in the inserter: the card design.
	example: {
		attributes: { className: 'is-style-card' },
		innerBlocks: [
			{
				name: 'core/heading',
				attributes: {
					level: 3,
					content: __( 'Size guide', 'designorbital-size-guide' ),
				},
			},
			{ name: 'designorbital-size-guide/size-chart' },
		],
		viewportWidth: 480,
	},
} );
