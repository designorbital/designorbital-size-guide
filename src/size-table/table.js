/**
 * Changes to the table. Each function returns the new `columns` and `rows`.
 */

const insertAt = ( list, index, item ) => [
	...list.slice( 0, index ),
	item,
	...list.slice( index ),
];
const removeAt = ( list, index ) => list.filter( ( _, at ) => at !== index );
const replaceAt = ( list, index, item ) =>
	list.map( ( current, at ) => ( at === index ? item : current ) );

export const setCell = ( { rows }, row, column, value ) => ( {
	rows: replaceAt( rows, row, replaceAt( rows[ row ], column, value ) ),
} );

export const setColumn = ( { columns }, index, changes ) => ( {
	columns: replaceAt( columns, index, { ...columns[ index ], ...changes } ),
} );

export const addRow = ( { columns, rows }, index ) => ( {
	rows: insertAt(
		rows,
		index,
		columns.map( () => '' )
	),
} );

export const removeRow = ( { rows }, index ) => ( {
	rows: removeAt( rows, index ),
} );

export const addColumn = ( { columns, rows }, index ) => ( {
	columns: insertAt( columns, index, { label: '', isLength: index > 0 } ),
	rows: rows.map( ( row ) => insertAt( row, index, '' ) ),
} );

export const removeColumn = ( { columns, rows }, index ) => ( {
	columns: removeAt( columns, index ),
	rows: rows.map( ( row ) => removeAt( row, index ) ),
} );
