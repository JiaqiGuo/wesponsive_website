<?php
/**
 * Template Name: Contact Page
 * Contact — the direct details as enormous type on cobalt, then the quote request form.
 *
 * @package Wesponsive
 */

get_header();

get_template_part( 'template-parts/pagehead', null, array(
	'title'  => __( 'Let’s start a conversation.', 'wesponsive' ),
	'lead'   => __( 'Tell us about your project, or reach us directly.', 'wesponsive' ),
	'crumbs' => array( array( __( 'Contact', 'wesponsive' ), '' ) ),
	'chrome' => 'sphere',
	'seed'   => 2,
) );
?>

<section class="ws-direct" aria-labelledby="ws-direct-title">
	<div class="ws-wrap">
		<h2 class="screen-reader-text" id="ws-direct-title"><?php esc_html_e( 'Reach us directly', 'wesponsive' ); ?></h2>
		<dl class="ws-direct__list">
			<div class="ws-direct__mail" data-reveal="lines">
				<dt class="screen-reader-text"><?php esc_html_e( 'Email', 'wesponsive' ); ?></dt>
				<dd>
					<a href="mailto:info@wesponsive.com">info@wesponsive.com</a>
				</dd>
			</div>
			<div class="ws-direct__item">
				<dt class="screen-reader-text"><?php esc_html_e( 'Phone', 'wesponsive' ); ?></dt>
				<dd><a href="tel:+14168288060">(416) 828-8060</a></dd>
			</div>
			<div class="ws-direct__item">
				<dt class="screen-reader-text"><?php esc_html_e( 'Location', 'wesponsive' ); ?></dt>
				<dd><?php esc_html_e( 'Toronto, ON, Canada', 'wesponsive' ); ?></dd>
			</div>
		</dl>
	</div>
</section>

<section class="ws-section ws-request" id="quote" aria-labelledby="ws-quote-title">
	<div class="ws-wrap">
		<div class="ws-request__head">
			<h2 class="ws-h1" id="ws-quote-title" data-reveal="lines"><?php esc_html_e( 'Request a quote', 'wesponsive' ); ?></h2>
			<p class="ws-meta"><?php esc_html_e( 'Fields marked * are required.', 'wesponsive' ); ?></p>
		</div>
		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</div>
</section>

<?php
get_footer();
