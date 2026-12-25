/**
 * Size Table: sizes and measurements, entered in one unit.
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
import { getReadyTable } from '../shared/tables';

registerBlockType( metadata.name, {
	icon: blockTable,
	edit: Edit,
	// Dynamic: printed by render.php.
	save: () => null,
	// The preview in the inserter.
	example: {
		attributes: getReadyTable( 'women', 5 ),
		viewportWidth: 480,
	},
} );
