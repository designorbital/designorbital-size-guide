/**
 * WordPress dependencies
 */
import {
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis -- core's Post Template and Post Content draw their previews with it; there is no stable one.
	__experimentalUseBlockPreview as useBlockPreview,
	useBlockProps,
} from '@wordpress/block-editor';
import { createBlock, parse } from '@wordpress/blocks';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { useMemo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { getReadyTable } from '../shared/tables';

const TABLE = 'designorbital-size-guide/size-table';

/**
 * Editor view: the chosen chart. Without one, the newest chart, or a sample,
 * stands in for the chart each product will show.
 *
 * @param {Object} props         Props.
 * @param {Object} props.context Block context.
 * @return {Element} Block in the editor.
 */
export default function Edit( { context } ) {
	const chartId = context[ 'dosg/chartId' ];
	const content = useSelect(
		( select ) => {
			const { getEntityRecord, getEntityRecords } = select( coreStore );
			const chart = chartId
				? getEntityRecord( 'postType', 'dosg_chart', chartId )
				: getEntityRecords( 'postType', 'dosg_chart', {
						per_page: 1,
						status: 'publish',
					} )?.[ 0 ];

			return chart?.content?.raw;
		},
		[ chartId ]
	);
	const blocks = useMemo(
		() =>
			content
				? parse( content )
				: [ createBlock( TABLE, getReadyTable( 'women', 4 ) ) ],
		[ content ]
	);
	const previewProps = useBlockPreview( {
		blocks,
		props: { className: 'is-layout-flow' },
	} );

	return (
		<div { ...useBlockProps() }>
			<div { ...previewProps } />
		</div>
	);
}
