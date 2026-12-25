/**
 * Front end: opens and closes the popup, a native dialog, so the browser keeps
 * the focus inside, closes it with Escape and puts the focus back.
 */

/**
 * WordPress dependencies
 */
import {
	getContext,
	getElement,
	store,
	withSyncEvent,
} from '@wordpress/interactivity';

const open = ( id ) => {
	const popup = document.getElementById( id );

	if ( popup ) {
		popup.showModal();
		return;
	}

	// Products loaded without a new page (pagination) can need a popup this
	// page does not have. Load the page itself, which then opens it.
	window.location.hash = id;
	window.location.reload();
};

store( 'dosg', {
	actions: {
		openPopup: withSyncEvent( ( event ) => {
			event.preventDefault();
			open( getContext().popup );
		} ),
		openPopupByKey: withSyncEvent( ( event ) => {
			if ( event.key === 'Enter' || event.key === ' ' ) {
				event.preventDefault();
				open( getContext().popup );
			}
		} ),
		closePopup() {
			getElement().ref.closest( 'dialog' ).close();
		},
		closeOnBackdrop: withSyncEvent( ( event ) => {
			// The dialog itself is only hit outside its content.
			if ( event.target === event.currentTarget ) {
				event.currentTarget.close();
			}
		} ),
	},
	callbacks: {
		openFromAddress() {
			const { ref } = getElement();
			if ( window.location.hash === `#${ ref.id }` && ! ref.open ) {
				ref.showModal();
			}
		},
	},
} );
