/* Asks before visits are recorded. The VisitorID script is only loaded after "Yes, that is fine".
   <script src="/consent.js" data-tracker="address"> asks and tracks; without data-tracker it only
   serves the buttons [data-visit-choice] that let people change their mind. */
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
		notice.className = 'ws-consent';
		notice.setAttribute( 'aria-label', 'Recording your visit' );
		notice.innerHTML = '<p><strong>May we record your visit?</strong> It shows us which pages are useful and which companies are interested. The website works the same either way. <a href="/privacy-policy/">What we record</a></p>' +
			'<div><button type="button" data-answer="no">No, thanks</button><button type="button" data-answer="yes">Yes, that is fine</button></div>';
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

	var style = document.createElement( 'style' );
	style.textContent = '.ws-consent{position:fixed;right:20px;bottom:20px;left:20px;z-index:50;box-sizing:border-box;max-width:460px;margin-left:auto;padding:20px 22px;border:1px solid #cbd5e1;border-radius:12px;background:#fff;box-shadow:0 10px 30px -4px rgba(15,23,42,.18)}' +
		'.ws-consent p{margin:0 0 16px;font-size:15px;line-height:1.55}.ws-consent a{text-decoration:underline}' +
		'.ws-consent div{display:flex;gap:10px}.ws-consent button{flex:1;min-height:44px;padding:8px 12px;border:2px solid #2563eb;border-radius:8px;background:#fff;color:#1d4ed8;font-family:inherit;font-size:15px;font-weight:600;line-height:1.2;cursor:pointer}' +
		'.ws-consent button:hover{background:#eff6ff}.ws-consent button:focus-visible,[data-visit-choice]:focus-visible{outline:3px solid #0f172a;outline-offset:2px}' +
		'[data-visit-choice]{padding:0;border:0;background:none;color:inherit;font:inherit;text-decoration:underline;text-underline-offset:3px;cursor:pointer}' +
		'@media print{.ws-consent{display:none}}';
	document.head.appendChild( style );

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
