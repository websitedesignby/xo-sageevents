/**
 * Joins the "service style" checkboxes into the hidden `service_style`
 * field (XO Forms accepts one value per field) and keeps the group's
 * required state in step, so the shared XO Forms error summary lists it.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.sage-catering-form' ).forEach( function ( form ) {
		var boxes = Array.prototype.slice.call( form.querySelectorAll( '.sage-form__style' ) );
		var hidden = form.querySelector( 'input[name="service_style"]' );

		if ( ! boxes.length || ! hidden ) {
			return;
		}

		function sync() {
			var values = boxes.filter( function ( box ) {
				return box.checked;
			} ).map( function ( box ) {
				return box.value;
			} );

			hidden.value = values.join( ', ' );
			boxes[ 0 ].setCustomValidity( values.length ? '' : 'Choose at least one style of service.' );
		}

		boxes.forEach( function ( box ) {
			box.addEventListener( 'change', function () {
				sync();
				boxes[ 0 ].dispatchEvent( new Event( 'input', { bubbles: true } ) );
			} );
		} );

		sync();
	} );
}() );
