/**
 * Settings → Size Guide: a sidebar with the plugin's screens. A new feature
 * gets its own entry in NAV, once it works.
 */

/**
 * WordPress dependencies
 */
import { Button } from '@wordpress/components';
import { createRoot, useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import {
	blockDefault,
	chevronLeft,
	chevronRight,
	help,
	home,
	Icon,
} from '@wordpress/icons';

/**
 * Internal dependencies
 */
import Blocks from './blocks';
import Dashboard from './dashboard';
import GetStarted from './get-started';
import './admin.scss';

// Sidebar groups. A group without a heading sits at the top.
const NAV = [
	{
		items: [
			{
				id: 'dashboard',
				label: __( 'Dashboard', 'designorbital-size-guide' ),
				icon: home,
				Component: Dashboard,
			},
			{
				id: 'get-started',
				label: __( 'Get started', 'designorbital-size-guide' ),
				icon: help,
				Component: GetStarted,
			},
		],
	},
	{
		heading: __( 'Build', 'designorbital-size-guide' ),
		items: [
			{
				id: 'blocks',
				label: __( 'Blocks', 'designorbital-size-guide' ),
				icon: blockDefault,
				Component: Blocks,
			},
		],
	},
];

const SCREENS = NAV.flatMap( ( { items } ) => items );

const COLLAPSED_KEY = 'dosg-admin-sidebar-collapsed';

const screenFromHash = () =>
	SCREENS.find( ( { id } ) => `#/${ id }` === window.location.hash ) ??
	SCREENS[ 0 ];

const readCollapsed = () => {
	try {
		return window.localStorage.getItem( COLLAPSED_KEY ) === '1';
	} catch {
		return false;
	}
};

const writeCollapsed = ( value ) => {
	try {
		window.localStorage.setItem( COLLAPSED_KEY, value ? '1' : '0' );
	} catch {
		// The sidebar simply starts expanded next time.
	}
};

/**
 * The admin page.
 *
 * @return {Element} Page content.
 */
function App() {
	const [ screen, setScreen ] = useState( screenFromHash );
	const [ isCollapsed, setCollapsed ] = useState( readCollapsed );
	const { Component } = screen;
	const name = __( 'Size Guide', 'designorbital-size-guide' );

	useEffect( () => {
		const onHashChange = () => {
			setScreen( screenFromHash() );
			window.scrollTo( 0, 0 );
		};
		window.addEventListener( 'hashchange', onHashChange );
		return () => window.removeEventListener( 'hashchange', onHashChange );
	}, [] );

	return (
		<div className={ `dosg-app${ isCollapsed ? ' is-collapsed' : '' }` }>
			<div className="dosg-app__sidebar">
				<div className="dosg-app__brand">{ name }</div>
				<nav aria-label={ name }>
					{ NAV.map( ( { heading, items } ) => (
						<div
							className="dosg-app__nav-group"
							key={ items[ 0 ].id }
						>
							{ heading && (
								<h2 className="dosg-app__nav-heading">
									{ heading }
								</h2>
							) }
							{ items.map( ( { id, label, icon } ) => (
								<a
									key={ id }
									href={ `#/${ id }` }
									className="dosg-app__link"
									title={ isCollapsed ? label : undefined }
									aria-label={ label }
									aria-current={
										screen.id === id ? 'page' : undefined
									}
								>
									<Icon icon={ icon } />
									<span className="dosg-app__link-label">
										{ label }
									</span>
								</a>
							) ) }
						</div>
					) ) }
				</nav>
				<Button
					className="dosg-app__collapse"
					icon={ isCollapsed ? chevronRight : chevronLeft }
					label={
						isCollapsed
							? __( 'Expand sidebar', 'designorbital-size-guide' )
							: __(
									'Collapse sidebar',
									'designorbital-size-guide'
								)
					}
					aria-expanded={ ! isCollapsed }
					onClick={ () => {
						writeCollapsed( ! isCollapsed );
						setCollapsed( ! isCollapsed );
					} }
				/>
			</div>
			<div className="dosg-app__content">
				<Component />
			</div>
		</div>
	);
}

const container = document.getElementById( 'dosg-settings' );

if ( container ) {
	createRoot( container ).render( <App /> );
}
