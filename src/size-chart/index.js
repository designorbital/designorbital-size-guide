/**
 * Size Chart: the place of the chart inside a Size Guide.
 */

/**
 * WordPress dependencies
 */
import { registerBlockType } from '@wordpress/blocks';
import { blockTable } from '@wordpress/icons';

/**
 * Internal dependencies
 */
import metadata from './block.json';
import './style.scss';
import Edit from './edit';

registerBlockType( metadata.name, {
	icon: blockTable,
	edit: Edit,
	// Dynamic: printed by render.php.
	save: () => null,
} );
