/**
 * WordPress dependencies
 */
import {
	BlockControls,
	BlockIcon,
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	CheckboxControl,
	PanelBody,
	Placeholder,
	SelectControl,
	ToggleControl,
	ToolbarDropdownMenu,
} from '@wordpress/components';
import { useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';
import {
	blockTable,
	table as tableIcon,
	tableColumnAfter,
	tableColumnBefore,
	tableColumnDelete,
	tableRowAfter,
	tableRowBefore,
	tableRowDelete,
} from '@wordpress/icons';

/**
 * Internal dependencies
 */
import { getReadyTable, READY_TABLES } from '../shared/tables';
import {
	addColumn,
	addRow,
	removeColumn,
	removeRow,
	setCell,
	setColumn,
} from './table';
import './editor.scss';

const UNITS = {
	cm: __( 'cm', 'designorbital-size-guide' ),
	in: __( 'in', 'designorbital-size-guide' ),
};

/**
 * A small empty table for Start blank.
 *
 * @return {Object} Attributes.
 */
const getBlankTable = () => ( {
	columns: [
		{ label: __( 'Size', 'designorbital-size-guide' ), isLength: false },
		{ label: '', isLength: true },
		{ label: '', isLength: true },
	],
	rows: [ 'S', 'M', 'L' ].map( ( size ) => [ size, '', '' ] ),
} );

const getColumnName = ( { label }, index ) =>
	decodeEntities( label ) ||
	sprintf(
		/* translators: %d: column number. */
		__( 'Column %d', 'designorbital-size-guide' ),
		index + 1
	);

/**
 * One editable cell: plain text, no formatting.
 *
 * @param {Object} props Props of RichText.
 * @return {Element} Cell.
 */
const Cell = ( props ) => (
	<RichText
		allowedFormats={ [] }
		withoutInteractiveFormatting
		disableLineBreaks
		{ ...props }
	/>
);

/**
 * Editor view: a placeholder with the ready tables, then the table.
 *
 * @param {Object}                       props               Props.
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Updates attributes.
 * @param {boolean}                      props.isSelected    Whether the block is selected.
 * @return {Element} Block in the editor.
 */
export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { columns, rows, unit, showSwitch } = attributes;
	// The cell last clicked; row -1 is the heading.
	const [ cell, setSelectedCell ] = useState( null );
	const blockProps = useBlockProps( { 'data-unit': unit } );

	if ( ! columns.length ) {
		return (
			<div { ...blockProps }>
				<Placeholder
					icon={ <BlockIcon icon={ blockTable } /> }
					label={ __( 'Size Table', 'designorbital-size-guide' ) }
					instructions={ __(
						'Start from a ready table, or start blank. The ready sizes are common body measurements: please check them against your own products.',
						'designorbital-size-guide'
					) }
				>
					{ READY_TABLES.map( ( { name, title } ) => (
						<Button
							key={ name }
							__next40pxDefaultSize
							variant="primary"
							onClick={ () =>
								setAttributes( getReadyTable( name ) )
							}
						>
							{ title }
						</Button>
					) ) }
					<Button
						__next40pxDefaultSize
						variant="secondary"
						onClick={ () => setAttributes( getBlankTable() ) }
					>
						{ __( 'Start blank', 'designorbital-size-guide' ) }
					</Button>
				</Placeholder>
			</div>
		);
	}

	const change = ( action, index ) => {
		setAttributes( action( attributes, index ) );
		setSelectedCell( null );
	};
	const isRow = isSelected && cell?.row >= 0 && cell.row < rows.length;
	const isColumn = isSelected && cell && cell.column < columns.length;
	const controls = [
		{
			icon: tableRowBefore,
			title: __( 'Insert row before', 'designorbital-size-guide' ),
			isDisabled: ! isRow,
			onClick: () => change( addRow, cell.row ),
		},
		{
			icon: tableRowAfter,
			title: __( 'Insert row after', 'designorbital-size-guide' ),
			// From the heading: a new first row.
			isDisabled: ! isColumn,
			onClick: () => change( addRow, cell.row + 1 ),
		},
		{
			icon: tableRowDelete,
			title: __( 'Delete row', 'designorbital-size-guide' ),
			isDisabled: ! isRow || rows.length < 2,
			onClick: () => change( removeRow, cell.row ),
		},
		{
			icon: tableColumnBefore,
			title: __( 'Insert column before', 'designorbital-size-guide' ),
			isDisabled: ! isColumn,
			onClick: () => change( addColumn, cell.column ),
		},
		{
			icon: tableColumnAfter,
			title: __( 'Insert column after', 'designorbital-size-guide' ),
			isDisabled: ! isColumn,
			onClick: () => change( addColumn, cell.column + 1 ),
		},
		{
			icon: tableColumnDelete,
			title: __( 'Delete column', 'designorbital-size-guide' ),
			isDisabled: ! isColumn || columns.length < 2,
			onClick: () => change( removeColumn, cell.column ),
		},
	];
	const hasLengths = columns.some( ( { isLength } ) => isLength );

	return (
		<>
			<BlockControls group="other">
				<ToolbarDropdownMenu
					icon={ tableIcon }
					label={ __( 'Edit table', 'designorbital-size-guide' ) }
					controls={ controls }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody
					title={ __( 'Measurements', 'designorbital-size-guide' ) }
				>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Unit you type in',
							'designorbital-size-guide'
						) }
						help={ __(
							'Changing this does not convert the numbers already in the table.',
							'designorbital-size-guide'
						) }
						value={ unit }
						options={ [
							{
								value: 'cm',
								label: __(
									'Centimeters',
									'designorbital-size-guide'
								),
							},
							{
								value: 'in',
								label: __(
									'Inches',
									'designorbital-size-guide'
								),
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { unit: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Let visitors switch between cm and inches',
							'designorbital-size-guide'
						) }
						help={ __(
							'The other unit is worked out for you.',
							'designorbital-size-guide'
						) }
						checked={ showSwitch }
						onChange={ ( value ) =>
							setAttributes( { showSwitch: value } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __(
						'Columns with lengths',
						'designorbital-size-guide'
					) }
				>
					<p>
						{ __(
							'Only these columns are converted. Leave out sizes, ages and weights.',
							'designorbital-size-guide'
						) }
					</p>
					{ columns.map( ( column, index ) => (
						<CheckboxControl
							__nextHasNoMarginBottom
							key={ index }
							label={ getColumnName( column, index ) }
							checked={ !! column.isLength }
							onChange={ ( isLength ) =>
								setAttributes(
									setColumn( attributes, index, { isLength } )
								)
							}
						/>
					) ) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ showSwitch && hasLengths && (
					<div className="dosg-units" aria-hidden="true">
						{ Object.entries( UNITS ).map( ( [ key, label ] ) => (
							<span key={ key } data-is-shown={ key === unit }>
								{ label }
							</span>
						) ) }
					</div>
				) }
				<div className="dosg-table">
					<table>
						<thead>
							<tr>
								{ columns.map( ( column, index ) => (
									<th key={ index } scope="col">
										<Cell
											tagName="span"
											aria-label={ sprintf(
												/* translators: %d: column number. */
												__(
													'Heading of column %d',
													'designorbital-size-guide'
												),
												index + 1
											) }
											placeholder={ __(
												'Name',
												'designorbital-size-guide'
											) }
											value={ column.label }
											onChange={ ( label ) =>
												setAttributes(
													setColumn(
														attributes,
														index,
														{ label }
													)
												)
											}
											onFocus={ () =>
												setSelectedCell( {
													row: -1,
													column: index,
												} )
											}
										/>
										{ column.isLength &&
											` (${ UNITS[ unit ] })` }
									</th>
								) ) }
							</tr>
						</thead>
						<tbody>
							{ rows.map( ( row, rowIndex ) => (
								<tr key={ rowIndex }>
									{ columns.map( ( column, index ) => (
										<Cell
											key={ index }
											tagName={ index ? 'td' : 'th' }
											aria-label={ sprintf(
												/* translators: 1: column name, 2: row number. */
												__(
													'%1$s, row %2$d',
													'designorbital-size-guide'
												),
												getColumnName( column, index ),
												rowIndex + 1
											) }
											value={ row[ index ] ?? '' }
											onChange={ ( value ) =>
												setAttributes(
													setCell(
														attributes,
														rowIndex,
														index,
														value
													)
												)
											}
											onFocus={ () =>
												setSelectedCell( {
													row: rowIndex,
													column: index,
												} )
											}
										/>
									) ) }
								</tr>
							) ) }
						</tbody>
					</table>
				</div>
			</div>
		</>
	);
}
