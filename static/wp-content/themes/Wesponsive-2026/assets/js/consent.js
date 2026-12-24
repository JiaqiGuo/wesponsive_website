/* Asks before visits are recorded. The VisitorID script is only loaded after "Yes, that is fine".
   With data-tracker="address" on the script tag it asks and tracks; without, it only serves the
   buttons [data-visit-choice] that let people change their mind. Styles: assets/css/parts/nav.css. */
( function () {
	'use strict';

	var KEY = 'ws_visit_choice';
	var tracker = document.currentScript.dataset.tracker;
	var notice;

	function choice() {
		try {
			return localStorage.getItem( KEY );
		} catch ( e ) {
			return 'no';
		}
	}

	function forget() {
		try {
			localStorage.removeItem( '_vid' ); // The number VisitorID recognises a browser by.
		} catch ( e ) {}
	}

	function track() {
		if ( document.prerendering ) { // Loaded ahead by the browser: not a visit until it is opened.
			document.addEventListener( 'prerenderingchange', track, { once: true } );
			return;
		}
		if ( tracker ) {
			var script = document.createElement( 'script' );
			script.src = tracker;
			script.async = true;
			document.head.appendChild( script );
		}
	}

	function close() {
		notice.remove();
		notice = null;
	}

	function decide( answer ) {
		var before = choice();
		try {
			localStorage.setItem( KEY, answer );
		} catch ( e ) {}
		close();
		if ( answer === 'no' ) {
			forget();
			if ( before === 'yes' && tracker ) {
				location.reload(); // The only way to stop a script that is already running.
			}
		} else if ( before !== 'yes' ) {
			track();
		}
	}

	function ask( focus ) {
		if ( notice ) {
			return;
		}
		notice = document.createElement( 'section' );
		notice.className = 'ws-visit';
		notice.setAttribute( 'aria-label', 'Recording your visit' );
		notice.innerHTML = '<p><strong>May we record your visit?</strong> It shows us which pages are useful and which companies are interested. The website works the same either way. <a href="/privacy-policy/">What we record</a></p>' +
			'<div><button type="button" class="ws-btn" data-answer="no">No, thanks</button><button type="button" class="ws-btn" data-answer="yes">Yes, that is fine</button></div>';
		notice.addEventListener( 'click', function ( event ) {
			if ( event.target.dataset.answer ) {
				decide( event.target.dataset.answer );
			}
		} );
		document.body.appendChild( notice );
		if ( focus ) {
			notice.querySelector( 'button' ).focus();
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-visit-choice]' ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				ask( true );
			} );
		} );
		if ( choice() === 'yes' ) {
			track();
			return;
		}
		forget();
		// Browsers with Global Privacy Control have said no already.
		if ( tracker && ! choice() && ! navigator.globalPrivacyControl ) {
			ask( false );
		}
	} );
}() );
