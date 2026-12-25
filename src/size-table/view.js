/**
 * Front end: the cm / inch switch. The choice counts for every table and is
 * remembered in the visitor's browser.
 */

/**
 * WordPress dependencies
 */
import { getContext, store } from '@wordpress/interactivity';

const KEY = 'dosg-unit';

const setUnit = ( unit ) => {
	state.unit = unit;
	try {
		window.localStorage.setItem( KEY, unit );
	} catch {
		// Not remembered; the switch still works.
	}
};

const { state } = store( 'dosg', {
	state: {
		// Empty until the visitor has chosen; each table then shows its own.
		unit: '',
	},
	actions: {
		showCm: () => setUnit( 'cm' ),
		showIn: () => setUnit( 'in' ),
	},
	callbacks: {
		loadUnit() {
			try {
				const unit = window.localStorage.getItem( KEY );
				if ( unit === 'cm' || unit === 'in' ) {
					state.unit = unit;
				}
			} catch {
				// Storage is blocked: every table shows its own unit.
			}
		},
		syncUnit() {
			if ( state.unit ) {
				const context = getContext();
				context.unit = state.unit;
				context.isCm = state.unit === 'cm';
				context.isIn = state.unit === 'in';
			}
		},
	},
} );
