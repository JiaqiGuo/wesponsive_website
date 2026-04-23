<?php
/**
 * Template Name: Services Page
 * Services — PageHeader + detailed 3-up with checklists + CTA
 *
 * @package Wesponsive
 */

get_header();

$services = array(
	array(
		'icon'   => 'monitor',
		'title'  => 'Web Development',
		'body'   => 'Custom websites built with modern technologies. Responsive, fast, and optimized for search engines.',
		'points' => array( 'Responsive design', 'SEO optimization', 'CMS integration' ),
	),
	array(
		'icon'   => 'smartphone',
		'title'  => 'App Development',
		'body'   => 'Native and cross-platform mobile applications that deliver exceptional user experiences.',
		'points' => array( 'iOS & Android', 'React Native', 'App Store deployment' ),
	),
	array(
		'icon'   => 'server',
		'title'  => 'Web Hosting',
		'body'   => 'Reliable, secure hosting solutions with 99.9% uptime guarantee and 24/7 support.',
		'points' => array( '99.9% uptime SLA', 'Daily backups', '24/7 monitoring' ),
	),
);
?>

<section class="ws-pagehead">
	<div class="ws-pagehead__bg" aria-hidden="true"></div>
	<div class="ws-pagehead__inner">
		<span class="ws-pill"><?php esc_html_e( 'Services', 'wesponsive' ); ?></span>
		<h1><?php esc_html_e( 'Everything You Need to Grow Online', 'wesponsive' ); ?></h1>
		<p><?php esc_html_e( 'From stunning websites to powerful mobile apps and reliable hosting — we handle the full digital stack so you can focus on your business.', 'wesponsive' ); ?></p>
	</div>
</section>

<section class="ws-services">
	<div class="ws-services__grid ws-reveal-group">
		<?php foreach ( $services as $s ) : ?>
			<article class="ws-card">
				<div class="ws-card__chip"><?php echo wesponsive_icon( $s['icon'], 28 ); ?></div>
				<h3><?php echo esc_html( $s['title'] ); ?></h3>
				<p><?php echo esc_html( $s['body'] ); ?></p>
				<ul class="ws-svc__list">
					<?php foreach ( $s['points'] as $p ) : ?>
						<li><?php echo wesponsive_icon( 'shield', 14 ); ?><?php echo esc_html( $p ); ?></li>
					<?php endforeach; ?>
				</ul>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="ws-cta" id="cta">
	<div class="ws-cta__inner ws-reveal">
		<h2><?php esc_html_e( 'Ready to Start Your Project?', 'wesponsive' ); ?></h2>
		<p><?php esc_html_e( "Let's discuss how we can help you achieve your digital goals. Get in touch with us today.", 'wesponsive' ); ?></p>
		<div class="ws-cta__row">
			<a href="mailto:info@wesponsive.com" class="ws-btn ws-btn--hero"><?php esc_html_e( 'Contact Us', 'wesponsive' ); ?></a>
			<a href="tel:4168288060" class="ws-btn ws-btn--outline">
				<?php echo wesponsive_icon( 'phone', 18 ); ?>
				<?php esc_html_e( 'Call Now', 'wesponsive' ); ?>
			</a>
		</div>
	</div>
</section>

<?php get_footer();
