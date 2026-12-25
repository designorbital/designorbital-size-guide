/**
 * Start blank: simple layouts, shown by the placeholder.
 */

/**
 * WordPress dependencies
 */
import { __ } from '@wordpress/i18n';
import { button, details, table } from '@wordpress/icons';

const CHART = [ 'designorbital-size-guide/size-chart' ];
const LABEL = __( 'Size guide', 'designorbital-size-guide' );

const variations = [
	{
		name: 'popup',
		title: __( 'Button with popup', 'designorbital-size-guide' ),
		description: __(
			'A button that opens the size chart in a popup.',
			'designorbital-size-guide'
		),
		icon: button,
		scope: [ 'block' ],
		innerBlocks: [
			[
				'core/buttons',
				{},
				[ [ 'core/button', { tagName: 'button', text: LABEL } ] ],
			],
		],
	},
	{
		name: 'page',
		title: __( 'On the page', 'designorbital-size-guide' ),
		description: __(
			'A heading with the size chart below it.',
			'designorbital-size-guide'
		),
		icon: table,
		scope: [ 'block' ],
		innerBlocks: [
			[ 'core/heading', { level: 3, content: LABEL } ],
			CHART,
		],
	},
	{
		name: 'details',
		title: __( 'Open and close', 'designorbital-size-guide' ),
		description: __(
			'The size chart opens on the page, below its title.',
			'designorbital-size-guide'
		),
		icon: details,
		scope: [ 'block' ],
		innerBlocks: [ [ 'core/details', { summary: LABEL }, [ CHART ] ] ],
	},
];

export default variations;
