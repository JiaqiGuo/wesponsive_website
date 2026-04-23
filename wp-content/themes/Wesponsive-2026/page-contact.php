<?php
/**
 * Template Name: Contact Page
 * Contact — PageHeader + Info block
 *
 * @package Wesponsive
 */

get_header();
?>

<section class="ws-pagehead">
	<div class="ws-pagehead__bg" aria-hidden="true"></div>
	<div class="ws-pagehead__inner">
		<span class="ws-pill"><?php esc_html_e( 'Contact Us', 'wesponsive' ); ?></span>
		<h1><?php esc_html_e( "Let's Start a Conversation", 'wesponsive' ); ?></h1>
		<p><?php esc_html_e( "Have a project in mind? We'd love to hear about it. Get in touch and let's create something amazing together.", 'wesponsive' ); ?></p>
	</div>
</section>

<section class="ws-contact">
	<div class="ws-contact__inner ws-contact__inner--single">
		<div class="ws-contact__info ws-reveal">
			<span class="ws-eyebrow ws-eyebrow--blue"><?php esc_html_e( 'Get In Touch', 'wesponsive' ); ?></span>
			<h2><?php esc_html_e( "We're here to help.", 'wesponsive' ); ?></h2>
			<p><?php esc_html_e( 'Answer any question, scope any project, or just say hi — we look forward to hearing from you.', 'wesponsive' ); ?></p>

			<div class="ws-contact__details">
				<div class="ws-contact__row">
					<div class="ws-contact__ico"><?php echo wesponsive_icon( 'phone', 18 ); ?></div>
					<div>
						<span class="ws-label"><?php esc_html_e( 'Phone', 'wesponsive' ); ?></span>
						<a href="tel:4168288060">(416) 828-8060</a>
					</div>
				</div>
				<div class="ws-contact__row">
					<div class="ws-contact__ico"><?php echo wesponsive_icon( 'mail', 18 ); ?></div>
					<div>
						<span class="ws-label"><?php esc_html_e( 'Email', 'wesponsive' ); ?></span>
						<a href="mailto:info@wesponsive.com">info@wesponsive.com</a>
					</div>
				</div>
				<div class="ws-contact__row">
					<div class="ws-contact__ico"><?php echo wesponsive_icon( 'pin', 18 ); ?></div>
					<div>
						<span class="ws-label"><?php esc_html_e( 'Location', 'wesponsive' ); ?></span>
						<span><?php esc_html_e( 'Toronto, ON, Canada', 'wesponsive' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
