/**
 * WordPress dependencies
 */
import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	cloneBlock,
	createBlocksFromInnerBlocksTemplate,
} from '@wordpress/blocks';
import {
	ExternalLink,
	PanelBody,
	SelectControl,
	ToolbarButton,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useDispatch, useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __ } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import {
	DesignModal,
	DesignPlaceholder,
	usePatterns,
} from '../shared/design-picker';

const QUERY = {
	per_page: -1,
	status: 'publish',
	orderby: 'title',
	order: 'asc',
	_fields: 'id,title',
};

/**
 * The sidebar panel: which chart shows.
 *
 * @param {Object}               props          Props.
 * @param {number}               props.chartId  Chosen chart ID, 0 for automatic.
 * @param {(id: number) => void} props.onChange Receives the new chart ID.
 * @return {Element} Panel.
 */
function ChartPanel( { chartId, onChange } ) {
	const { chartsUrl } = window.dosgEditor;
	const charts = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'postType',
				'dosg_chart',
				QUERY
			),
		[]
	);
	const options = ( charts ?? [] ).map( ( { id, title } ) => ( {
		value: id,
		label:
			decodeEntities( title.rendered ) ||
			__( '(no title)', 'designorbital-size-guide' ),
	} ) );

	// Also a chart that is no longer published, so the setting stays visible.
	if ( charts && chartId && ! charts.some( ( { id } ) => id === chartId ) ) {
		options.push( {
			value: chartId,
			label: __( 'Not published', 'designorbital-size-guide' ),
		} );
	}

	return (
		<PanelBody title={ __( 'Size chart', 'designorbital-size-guide' ) }>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Chart', 'designorbital-size-guide' ) }
				help={
					chartId
						? __(
								'This chart shows here, whatever the product.',
								'designorbital-size-guide'
							)
						: __(
								'Each product shows its own chart, or that of its category. Without a chart, visitors see nothing here.',
								'designorbital-size-guide'
							)
				}
				value={ chartId }
				options={ [
					{
						value: 0,
						label: __(
							'Automatic, by product',
							'designorbital-size-guide'
						),
					},
					...options,
				] }
				onChange={ ( value ) => onChange( Number( value ) ) }
			/>
			<p>
				{ __(
					'A Button without a link opens the chart in a popup. A Size Chart block shows it on the page.',
					'designorbital-size-guide'
				) }
			</p>
			{ chartsUrl && (
				<ExternalLink href={ chartsUrl }>
					{ __( 'Edit size charts', 'designorbital-size-guide' ) }
				</ExternalLink>
			) }
		</PanelBody>
	);
}

/**
 * Editor view: a placeholder until a design is chosen, then the design.
 *
 * @param {Object}                       props               Props.
 * @param {string}                       props.name          Block name.
 * @param {string}                       props.clientId      Block client ID.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @return {Element} Block in the editor.
 */
export default function Edit( { name, clientId, attributes, setAttributes } ) {
	const { chartId } = attributes;
	const [ isModalOpen, setModalOpen ] = useState( false );
	const patterns = usePatterns( name, clientId );
	const hasInnerBlocks = useSelect(
		( select ) => select( blockEditorStore ).getBlockCount( clientId ) > 0,
		[ clientId ]
	);
	const { replaceBlock, replaceInnerBlocks } =
		useDispatch( blockEditorStore );
	const blockProps = useBlockProps();
	const innerBlocksProps = useInnerBlocksProps( blockProps );

	const modal = isModalOpen && (
		<DesignModal
			name={ name }
			clientId={ clientId }
			onChoose={ ( blocks ) =>
				// The new design keeps the chosen chart.
				replaceBlock(
					clientId,
					blocks.map( ( block ) =>
						block.name === name
							? cloneBlock( block, { chartId } )
							: block
					)
				)
			}
			onClose={ () => setModalOpen( false ) }
		/>
	);

	return (
		<>
			<InspectorControls>
				<ChartPanel
					chartId={ chartId }
					onChange={ ( value ) =>
						setAttributes( { chartId: value } )
					}
				/>
			</InspectorControls>
			{ hasInnerBlocks && patterns.length > 0 && (
				<BlockControls group="other">
					<ToolbarButton onClick={ () => setModalOpen( true ) }>
						{ __( 'Change design', 'designorbital-size-guide' ) }
					</ToolbarButton>
				</BlockControls>
			) }
			{ hasInnerBlocks ? (
				<div { ...innerBlocksProps } />
			) : (
				<div { ...blockProps }>
					<DesignPlaceholder
						name={ name }
						clientId={ clientId }
						instructions={ __(
							'Choose a design for your size guide, or start blank.',
							'designorbital-size-guide'
						) }
						blankText={ __(
							'Choose a layout to start from.',
							'designorbital-size-guide'
						) }
						onOpen={ () => setModalOpen( true ) }
						onStart={ ( variation ) =>
							replaceInnerBlocks(
								clientId,
								createBlocksFromInnerBlocksTemplate(
									variation.innerBlocks
								),
								true
							)
						}
					/>
				</div>
			) }
			{ modal }
		</>
	);
}
