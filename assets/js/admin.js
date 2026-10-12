/* 007AJ Security Scanner & Firewall: admin script. */
( function () {
	'use strict';
	// Ask before destructive buttons (for example "Clear log").
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '.ajsec-confirm' ) : null;
		if ( button && ! window.confirm( button.getAttribute( 'data-confirm' ) || '' ) ) {
			event.preventDefault();
		}
	} );
}() );
