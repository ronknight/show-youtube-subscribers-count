/**
 * Settings screen behaviour: keep the preview in step with the selects, and
 * make the shortcode easy to copy.
 *
 * No build step and no jQuery, so it stays readable next to the PHP.
 */
( function () {
	'use strict';

	var strings = window.ytsubAdmin || { subscribe: 'Subscribe', full: 'YouTube', copied: 'Copied' };

	function syncPreview() {
		var preview = document.querySelector( '.ytsub-preview' );

		if ( ! preview ) {
			return;
		}

		var values = {};

		Array.prototype.forEach.call(
			document.querySelectorAll( '[data-ytsub-option]' ),
			function ( field ) {
				values[ field.getAttribute( 'data-ytsub-option' ) ] = field.value;
			}
		);

		preview.classList.toggle( 'is-full', 'full' === values.layout );
		preview.classList.toggle( 'is-dark', 'dark' === values.theme );
		preview.classList.toggle( 'is-count-hidden', 'hidden' === values.count );

		var label = preview.querySelector( '.ytsub-preview__label' );

		if ( label ) {
			// YouTube labels the wide button with the channel's own name; the
			// compact one always says "Subscribe".
			label.textContent = 'full' === values.layout ? strings.full : strings.subscribe;
		}
	}

	function copyShortcode( button ) {
		var input = document.getElementById( button.getAttribute( 'data-ytsub-copy' ) );

		if ( ! input ) {
			return;
		}

		input.select();
		input.setSelectionRange( 0, input.value.length );

		var done = function () {
			var status = document.getElementById( 'ytsub-copy-status' );

			if ( status ) {
				status.textContent = strings.copied;
			}
		};

		if ( navigator.clipboard && navigator.clipboard.writeText ) {
			navigator.clipboard.writeText( input.value ).then( done, function () {} );
			return;
		}

		// Older browsers, and any context where the clipboard API is blocked.
		try {
			if ( document.execCommand( 'copy' ) ) {
				done();
			}
		} catch ( e ) {}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		Array.prototype.forEach.call(
			document.querySelectorAll( '[data-ytsub-option]' ),
			function ( field ) {
				field.addEventListener( 'change', syncPreview );
			}
		);

		Array.prototype.forEach.call(
			document.querySelectorAll( '[data-ytsub-copy]' ),
			function ( button ) {
				button.addEventListener( 'click', function ( event ) {
					event.preventDefault();
					copyShortcode( button );
				} );
			}
		);

		syncPreview();
	} );
} )();
