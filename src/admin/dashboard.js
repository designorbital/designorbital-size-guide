/**
 * The Dashboard screen: the first step, what the plugin offers, and help.
 */

/**
 * WordPress dependencies
 */
import { Button, ExternalLink } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import {
	Icon,
	lifesaver,
	page,
	seen,
	starEmpty as star,
} from '@wordpress/icons';

/**
 * The help cards. A card without a link is left out.
 *
 * @return {Element} Cards.
 */
function HelpCards() {
	const { docs, preview, contact, review } = window.dosgAdmin.links;
	const cards = [
		{
			href: docs,
			icon: page,
			title: __( 'Documentation', 'designorbital-size-guide' ),
			text: __(
				'Step-by-step help with charts, blocks and designs.',
				'designorbital-size-guide'
			),
			link: __( 'Read the docs', 'designorbital-size-guide' ),
		},
		{
			href: preview,
			icon: seen,
			title: __( 'Live Preview', 'designorbital-size-guide' ),
			text: __(
				'See every design at work before you use it.',
				'designorbital-size-guide'
			),
			link: __( 'View the designs', 'designorbital-size-guide' ),
		},
		{
			href: contact,
			icon: lifesaver,
			title: __( 'Need help?', 'designorbital-size-guide' ),
			text: __(
				'Questions, or something not working? Send us a message.',
				'designorbital-size-guide'
			),
			link: __( 'Contact us', 'designorbital-size-guide' ),
		},
		{
			href: review,
			icon: star,
			title: __( 'Enjoying the plugin?', 'designorbital-size-guide' ),
			text: __(
				'An honest review helps other people find it and helps us improve it.',
				'designorbital-size-guide'
			),
			link: __( 'Write a review', 'designorbital-size-guide' ),
		},
	].filter( ( { href } ) => href );

	return (
		<div className="dosg-help-cards">
			{ cards.map( ( { href, icon, title, text, link } ) => (
				<section key={ title } className="dosg-card">
					<h2>
						<Icon icon={ icon } size={ 24 } />
						{ title }
					</h2>
					<p>{ text }</p>
					<ExternalLink href={ href }>{ link }</ExternalLink>
				</section>
			) ) }
		</div>
	);
}

/**
 * The Dashboard screen.
 *
 * @return {Element} Screen.
 */
export default function Dashboard() {
	const { version } = window.dosgAdmin;

	return (
		<>
			<header className="dosg-app__header">
				<h1>{ __( 'Dashboard', 'designorbital-size-guide' ) }</h1>
			</header>
			<div className="dosg-dashboard">
				<div className="dosg-dashboard__main">
					<section className="dosg-card dosg-welcome">
						<h2>
							{ __(
								'Welcome to Size Guide',
								'designorbital-size-guide'
							) }
						</h2>
						<p>
							{ __(
								'Help customers pick the right size. Make a size chart, choose which products it is for, and add the Size Guide block to your product page.',
								'designorbital-size-guide'
							) }
						</p>
						<div className="dosg-welcome__actions">
							<Button
								__next40pxDefaultSize
								variant="primary"
								href="#/get-started"
							>
								{ __(
									'Get started',
									'designorbital-size-guide'
								) }
							</Button>
							<span>
								{ sprintf(
									/* translators: %s: plugin version number. */
									__(
										'Version %s',
										'designorbital-size-guide'
									),
									version
								) }
							</span>
						</div>
					</section>
				</div>
				<HelpCards />
			</div>
		</>
	);
}
