/**
 * WordPress dependencies
 */
import { FormTokenField } from '@wordpress/components';
import { useDebounce } from '@wordpress/compose';
import { store as coreStore } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { decodeEntities } from '@wordpress/html-entities';

const EMPTY = [];

/**
 * Finds products or categories by name and keeps their IDs.
 *
 * @param {Object}                  props          Props.
 * @param {string}                  props.kind     Entity kind: `postType` or `taxonomy`.
 * @param {string}                  props.name     Entity name.
 * @param {string}                  props.label    Label.
 * @param {string}                  props.help     Help text.
 * @param {number[]}                props.value    Chosen IDs.
 * @param {(ids: number[]) => void} props.onChange Receives the new IDs.
 * @return {Element} Field.
 */
export default function EntityField( {
	kind,
	name,
	label,
	help,
	value,
	onChange,
} ) {
	const [ search, setSearch ] = useState( '' );
	const setSearchLater = useDebounce( setSearch, 300 );
	const { chosen, found } = useSelect(
		( select ) => {
			const { getEntityRecords } = select( coreStore );
			const isProduct = kind === 'postType';
			const _fields = isProduct ? 'id,title' : 'id,name';

			return {
				chosen: value.length
					? getEntityRecords( kind, name, {
							include: value,
							per_page: -1,
							_fields,
							...( isProduct && { status: 'any' } ),
						} )
					: EMPTY,
				found: getEntityRecords( kind, name, {
					search,
					per_page: 20,
					_fields,
				} ),
			};
		},
		[ kind, name, value, search ]
	);

	// Names are not unique, so every token ends with its ID.
	const toToken = ( { id, title, name: termName } ) =>
		`${ decodeEntities( title?.rendered ?? termName ) } (#${ id })`;
	const toId = ( token ) =>
		Number( token.match( /\(#(\d+)\)$/ )?.[ 1 ] ?? 0 );
	const records = new Map(
		( chosen ?? EMPTY ).map( ( record ) => [ record.id, record ] )
	);

	return (
		<div className="components-base-control">
			<FormTokenField
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				__experimentalExpandOnFocus
				__experimentalShowHowTo={ false }
				label={ label }
				value={ value.map( ( id ) =>
					records.has( id )
						? toToken( records.get( id ) )
						: `(#${ id })`
				) }
				suggestions={ ( found ?? EMPTY )
					.filter( ( { id } ) => ! value.includes( id ) )
					.map( toToken ) }
				__experimentalValidateInput={ ( token ) => toId( token ) > 0 }
				onInputChange={ setSearchLater }
				onChange={ ( tokens ) =>
					onChange( [
						...new Set( tokens.map( toId ).filter( Boolean ) ),
					] )
				}
			/>
			<p className="components-base-control__help">{ help }</p>
		</div>
	);
}
