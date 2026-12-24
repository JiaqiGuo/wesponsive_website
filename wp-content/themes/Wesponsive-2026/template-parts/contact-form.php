<?php
/**
 * Quote request form. The live site is static files, so the browser hands the enquiry to our own
 * service (repository visitor-id, POST /api/enquiry), which emails it to info@wesponsive.com.
 * If that fails, the same enquiry opens in the visitor's email app, so none gets lost.
 *
 * @package Wesponsive
 */

$ws_choices             = wp_list_pluck( wesponsive_services(), 'title', 'slug' );
$ws_choices['not-sure'] = __( 'Not sure yet', 'wesponsive' );

// Each service's chrome object, by slug.
$ws_scenes = wp_list_pluck( wesponsive_services(), 'type', 'slug' );
// Drawn behind the canvas: what a visitor without WebGL sees.
$ws_icons = array( 'web' => 'monitor', 'app' => 'smartphone', 'host' => 'server' );

$ws_required = '<span class="ws-field__req" aria-hidden="true">*</span>';
?>
<form class="ws-frame ws-quote" method="dialog"><?php // Without the script below, "dialog" sends nothing; a plain form would put the answers in the address. ?>
	<?php wesponsive_stars(); ?>

	<fieldset class="ws-choose">
		<legend class="ws-quote__title"><?php esc_html_e( 'What do you need?', 'wesponsive' ); ?> <?php echo $ws_required; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></legend>
		<div class="ws-choose__strip">
			<?php foreach ( $ws_choices as $ws_slug => $ws_title ) : ?>
				<label class="ws-choice<?php echo isset( $ws_scenes[ $ws_slug ] ) ? '' : ' ws-choice--plain'; ?>">
					<input type="radio" name="service" id="ws-<?php echo esc_attr( $ws_slug ); ?>" value="<?php echo esc_attr( $ws_title ); ?>" required>
					<?php if ( isset( $ws_scenes[ $ws_slug ] ) ) : ?>
						<span class="ws-media ws-choice__media"><?php echo wesponsive_icon( $ws_icons[ $ws_scenes[ $ws_slug ] ], 96 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><canvas data-chrome="<?php echo esc_attr( $ws_scenes[ $ws_slug ] ); ?>" data-tone="light" aria-hidden="true"></canvas></span>
					<?php endif; ?>
					<span class="ws-choice__bar"><?php echo esc_html( $ws_title ); ?><span class="ws-choice__mark" aria-hidden="true"><?php echo wesponsive_star(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span></span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>

	<fieldset class="ws-quote__row">
		<legend class="ws-quote__title"><?php esc_html_e( 'About you', 'wesponsive' ); ?></legend>
		<div class="ws-quote__fields">
			<div class="ws-field">
				<label class="ws-field__label" for="ws-name"><?php esc_html_e( 'Name', 'wesponsive' ); ?> <?php echo $ws_required; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></label>
				<input class="ws-input" id="ws-name" name="name" type="text" autocomplete="name" maxlength="120" required>
			</div>
			<div class="ws-field">
				<label class="ws-field__label" for="ws-email"><?php esc_html_e( 'Email', 'wesponsive' ); ?> <?php echo $ws_required; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></label>
				<input class="ws-input" id="ws-email" name="email" type="email" autocomplete="email" maxlength="254" required>
			</div>
			<div class="ws-field ws-field--wide">
				<label class="ws-field__label" for="ws-company"><?php esc_html_e( 'Company', 'wesponsive' ); ?> <span class="ws-field__opt"><?php esc_html_e( '(optional)', 'wesponsive' ); ?></span></label>
				<input class="ws-input" id="ws-company" name="company" type="text" autocomplete="organization" maxlength="120">
			</div>
		</div>
	</fieldset>

	<div class="ws-quote__row">
		<div>
			<label class="ws-quote__title" for="ws-message"><?php esc_html_e( 'Project details', 'wesponsive' ); ?> <?php echo $ws_required; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static markup. ?></label>
			<p class="ws-field__hint" id="ws-message-hint"><?php esc_html_e( 'What you want to build or improve, and anything we should know about timing or budget.', 'wesponsive' ); ?></p>
		</div>
		<textarea class="ws-input ws-textarea" id="ws-message" name="message" aria-describedby="ws-message-hint" rows="7" maxlength="5000" required></textarea>
	</div>

	<div class="ws-quote__trap" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

	<button type="submit" class="ws-btn ws-btn--primary ws-quote__send">
		<span><?php esc_html_e( 'Send enquiry', 'wesponsive' ); ?></span>
		<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
	</button>
	<p class="ws-quote__note"><?php esc_html_e( 'We use what you send to answer you.', 'wesponsive' ); ?> <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'wesponsive' ); ?></a></p>
	<noscript><p class="ws-quote__note"><?php esc_html_e( 'This form needs JavaScript. You can also write to', 'wesponsive' ); ?> <a href="mailto:info@wesponsive.com">info@wesponsive.com</a>.</p></noscript>
	<div class="ws-quote__result" id="ws-quote-result" role="status"></div>
	<template id="ws-quote-sent">
		<p class="ws-h3"><?php esc_html_e( 'Thank you. Your enquiry is on its way to us.', 'wesponsive' ); ?></p>
		<p><?php esc_html_e( 'We will reply to the email address you gave us.', 'wesponsive' ); ?></p>
	</template>
	<template id="ws-quote-failed">
		<p class="ws-h3"><?php esc_html_e( 'We could not send it from here.', 'wesponsive' ); ?></p>
		<p><?php esc_html_e( 'Your text is safe.', 'wesponsive' ); ?> <a data-mail><?php esc_html_e( 'Open it in your email app', 'wesponsive' ); ?></a>, <?php esc_html_e( 'or', 'wesponsive' ); ?> <button type="button"><?php esc_html_e( 'copy the message', 'wesponsive' ); ?></button> <?php esc_html_e( 'and send it to', 'wesponsive' ); ?> <a href="mailto:info@wesponsive.com">info@wesponsive.com</a>.</p>
	</template>
</form>

<script>
( function () {
	var form = document.querySelector( '.ws-quote' );
	var send = form.querySelector( '.ws-quote__send' );
	var label = send.querySelector( 'span' );
	var idle = label.textContent;
	var result = document.getElementById( 'ws-quote-result' );

	// Links from a service bring it along: /contact/?service=web-hosting
	var wanted = document.getElementById( 'ws-' + new URLSearchParams( location.search ).get( 'service' ) );
	if ( wanted && wanted.name === 'service' ) { wanted.checked = true; }

	function show( id ) {
		result.replaceChildren( document.getElementById( id ).content.cloneNode( true ) );
		result.scrollIntoView( { block: 'nearest' } );
	}

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();
		if ( send.disabled ) { return; }
		var data = Object.fromEntries( new FormData( form ) );
		send.disabled = true;
		label.textContent = 'Sending…';
		result.replaceChildren();
		fetch( 'https://id.wesponsive.com/api/enquiry', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify( data ),
			signal: AbortSignal.timeout( 15000 )
		} ).then( function ( response ) {
			if ( ! response.ok ) { throw new Error( response.status ); }
			return response.json();
		} ).then( function ( answer ) {
			if ( ! answer.ok ) { throw new Error( 'Not sent' ); }
			form.reset();
			sync( false );
			show( 'ws-quote-sent' );
		} ).catch( function () {
			var text = data.message.trim() + '\n\n' + [ data.name, data.company, data.email ].filter( Boolean ).join( ', ' );
			show( 'ws-quote-failed' );
			result.querySelector( '[data-mail]' ).href = 'mailto:info@wesponsive.com?subject=' + encodeURIComponent( 'Project enquiry: ' + data.service ) +
				'&body=' + encodeURIComponent( text.replace( /\r?\n/g, '\r\n' ) );
			result.querySelector( 'button' ).addEventListener( 'click', function () {
				var button = this;
				navigator.clipboard.writeText( text ).then( function () { button.textContent = 'copied: paste it into an email'; } );
			} );
		} ).finally( function () {
			send.disabled = false;
			label.textContent = idle;
		} );
	} );

	// The chosen service's object melts, turns cobalt and sets again. The radios work without this.
	var ORDER = { web: 0, app: 1, host: 2 };
	var still = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var tiles = Array.prototype.map.call( document.querySelectorAll( '.ws-choice' ), function ( el ) {
		var canvas = el.querySelector( 'canvas' );
		return { input: el.querySelector( 'input' ), canvas: canvas, at: canvas && ORDER[ canvas.dataset.chrome ] };
	} );
	function sync( melt ) {
		tiles.forEach( function ( t ) {
			if ( ! t.canvas ) { return; }
			var tone = t.input.checked ? 'cobalt' : 'light';
			if ( t.canvas.dataset.tone === tone ) { return; }
			t.canvas.dataset.tone = tone;
			if ( ! melt || still.matches || ! t.input.checked ) { return; }
			t.canvas.dataset.morph = t.at === 2 ? 1.5 : t.at + 0.5;
			t.canvas.dataset.chrome = 'morph';
			clearTimeout( t.timer );
			t.timer = setTimeout( function () { t.canvas.dataset.morph = t.at; }, 320 );
		} );
	}
	sync( false );
	document.querySelector( '.ws-choose' ).addEventListener( 'change', function () { sync( true ); } );
	window.addEventListener( 'pageshow', function () { sync( false ); } ); // the browser may restore an earlier choice
}() );
</script>
