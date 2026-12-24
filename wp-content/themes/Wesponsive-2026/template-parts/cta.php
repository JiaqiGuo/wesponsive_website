<?php
/**
 * Closing call to action. A cobalt field with one chrome object; the email
 * address is the action, the phone is the quiet alternative. The night block
 * for the quote form is a step up from the night footer that follows.
 *
 * Optional $args: 'title', 'body'.
 *
 * @package Wesponsive
 */

$title = isset( $args['title'] ) ? $args['title'] : __( 'Have a project in mind?', 'wesponsive' );
$body  = isset( $args['body'] ) ? $args['body'] : __( 'Tell us what you are building.', 'wesponsive' );
?>
<section class="ws-close" aria-labelledby="ws-close-title">
	<div class="ws-close__chrome"><canvas data-chrome="sphere" data-tone="cobalt" aria-hidden="true"></canvas></div>
	<div class="ws-wrap ws-close__grid">
		<div class="ws-close__head">
			<h2 id="ws-close-title" class="ws-close__title" data-reveal="lines"><?php echo esc_html( $title ); ?></h2>
			<p class="ws-close__body"><?php echo esc_html( $body ); ?></p>
		</div>
		<div class="ws-close__contact">
			<a class="ws-close__mail" href="mailto:info@wesponsive.com">info@wesponsive.com</a>
			<p class="ws-close__call"><?php esc_html_e( 'or call', 'wesponsive' ); ?> <a href="tel:+14168288060">(416) 828-8060</a></p>
		</div>
		<a class="ws-close__quote" href="<?php echo esc_url( home_url( '/contact/#quote' ) ); ?>">
			<svg class="ws-arrow" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
			<span><?php esc_html_e( 'Get a quote', 'wesponsive' ); ?></span>
		</a>
	</div>
</section>
