/**
 * The ready size tables (includes/ready-tables.php) as Size Table attributes.
 */
const tables = window.dosgEditor?.tables ?? {};

/**
 * The names of the ready tables: `name` and `title`.
 */
export const READY_TABLES = Object.entries( tables ).map(
	( [ name, { title } ] ) => ( { name, title } )
);

/**
 * Returns the attributes of a ready table.
 *
 * @param {string} name     Table name.
 * @param {number} maxCount Most rows to take.
 * @return {Object} Attributes.
 */
export const getReadyTable = ( name, maxCount = Infinity ) => ( {
	columns: tables[ name ]?.columns ?? [],
	rows: tables[ name ]?.rows.slice( 0, maxCount ) ?? [],
	unit: 'cm',
} );
