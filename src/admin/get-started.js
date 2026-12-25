/**
 * The Get started screen: the way to a first size guide.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * One card with steps and a button.
 *
 * @param {Object}   props          Props.
 * @param {string}   props.title    Title.
 * @param {string[]} props.steps    Steps.
 * @param {string}   props.href     Address of the button; without one, no button.
 * @param {string}   props.label    Text of the button.
 * @param {string}   props.variant  Look of the button.
 * @param {Element}  props.children Text below the steps.
 * @return {Element} Card.
 */
function Steps( { title, steps, href, label, variant, children } ) {
	return (
		<section className="dosg-card">
			<h2>{ title }</h2>
			<ol>
				{ steps.map( ( step ) => (
					<li key={ step }>{ step }</li>
				) ) }
			</ol>
			{ children }
			{ href && (
				<Button __next40pxDefaultSize variant={ variant } href={ href }>
					{ label }
				</Button>
			) }
		</section>
	);
}

/**
 * The Get started screen.
 *
 * @return {Element} Screen.
 */
export default function GetStarted() {
	const { newChart, editorUrl } = window.dosgAdmin;

	return (
		<>
			<header className="dosg-app__header">
				<h1>{ __( 'Get started', 'designorbital-size-guide' ) }</h1>
				<p>
					{ __(
						'Two steps: make a chart, then show it on your products.',
						'designorbital-size-guide'
					) }
				</p>
			</header>
			<div className="dosg-columns">
				<Steps
					title={ __(
						'1. Make a size chart',
						'designorbital-size-guide'
					) }
					steps={ [
						__(
							'Add a size chart and pick a ready one: women, men, kids or shoes.',
							'designorbital-size-guide'
						),
						__(
							'Check the sizes against your own products and change what is different.',
							'designorbital-size-guide'
						),
						__(
							'Under “Where it shows” in the sidebar, choose product categories or products.',
							'designorbital-size-guide'
						),
						__(
							'Give the chart a name, which visitors see above it, and publish.',
							'designorbital-size-guide'
						),
					] }
					href={ newChart }
					label={ __( 'Add size chart', 'designorbital-size-guide' ) }
					variant="primary"
				/>
				<Steps
					title={ __(
						'2. Show it on your products',
						'designorbital-size-guide'
					) }
					steps={ [
						__(
							'In the Site Editor, open the Single Product template.',
							'designorbital-size-guide'
						),
						__(
							'Add the Size Guide block, for example above the Add to Cart button.',
							'designorbital-size-guide'
						),
						__(
							'Choose a design, then save. Every product now shows its own chart.',
							'designorbital-size-guide'
						),
					] }
					href={ editorUrl }
					label={ __( 'Open templates', 'designorbital-size-guide' ) }
					variant="secondary"
				>
					<p>
						{ __(
							'On any other page, choose the chart in the block’s settings.',
							'designorbital-size-guide'
						) }
					</p>
				</Steps>
			</div>
		</>
	);
}
