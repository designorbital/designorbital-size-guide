/**
 * The "Where it shows" panel on the edit screen of a size chart.
 */

/**
 * WordPress dependencies
 */
import { useEntityProp } from '@wordpress/core-data';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';

/**
 * Internal dependencies
 */
import EntityField from './entity-field';

const CHART = 'dosg_chart';

/**
 * The panel.
 *
 * @return {Element|null} Panel, only while a chart is edited.
 */
function RulesPanel() {
	const { postType, postId } = useSelect( ( select ) => {
		const { getCurrentPostId, getCurrentPostType } = select( editorStore );
		return { postType: getCurrentPostType(), postId: getCurrentPostId() };
	}, [] );
	const [ meta, setMeta ] = useEntityProp(
		'postType',
		CHART,
		'meta',
		postType === CHART ? postId : undefined
	);

	// Meta is missing for users who may not edit the chart.
	if ( postType !== CHART || ! meta?.dosg_rules ) {
		return null;
	}

	const rules = meta.dosg_rules;
	const setRules = ( changes ) =>
		setMeta( { dosg_rules: { ...rules, ...changes } } );

	return (
		<PluginDocumentSettingPanel
			name="dosg-rules"
			title={ __( 'Where it shows', 'designorbital-size-guide' ) }
		>
			<EntityField
				kind="taxonomy"
				name="product_cat"
				label={ __( 'Product categories', 'designorbital-size-guide' ) }
				help={ __(
					'Their subcategories too, unless one has its own chart.',
					'designorbital-size-guide'
				) }
				value={ rules.categories }
				onChange={ ( categories ) => setRules( { categories } ) }
			/>
			<EntityField
				kind="postType"
				name="product"
				label={ __( 'Products', 'designorbital-size-guide' ) }
				help={ __(
					'A product chosen here uses this chart instead of the one of its category. If two charts have the same product or category, the newest chart shows.',
					'designorbital-size-guide'
				) }
				value={ rules.products }
				onChange={ ( products ) => setRules( { products } ) }
			/>
		</PluginDocumentSettingPanel>
	);
}

registerPlugin( 'dosg-chart', { render: RulesPanel } );
