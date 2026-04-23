<?php
/**
 * Template Name: About Page
 * About — PageHeader + Story + Values + Dark CTA
 *
 * @package Wesponsive
 */

get_header();

$contact_url = esc_url( home_url( '/contact/' ) );

$values = array(
	array( 'icon' => 'shield', 'title' => 'Quality First',       'body' => 'We never compromise on quality. Every project we deliver meets the highest standards of excellence.' ),
	array( 'icon' => 'users',  'title' => 'Client Partnership',  'body' => 'We see our clients as partners. Your success is our success, and we work together to achieve your goals.' ),
	array( 'icon' => 'zap',    'title' => 'Innovation',          'body' => 'We stay at the forefront of technology, constantly learning and adopting new tools to deliver better solutions.' ),
);
?>

<section class="ws-pagehead">
	<div class="ws-pagehead__bg" aria-hidden="true"></div>
	<div class="ws-pagehead__inner">
		<span class="ws-pill"><?php esc_html_e( 'About Us', 'wesponsive' ); ?></span>
		<h1><?php esc_html_e( 'Building Digital Excellence Since Day One', 'wesponsive' ); ?></h1>
		<p><?php esc_html_e( "We're a passionate team of developers, designers, and digital strategists dedicated to helping businesses succeed online.", 'wesponsive' ); ?></p>
	</div>
</section>

<section class="ws-story">
	<div class="ws-story__inner ws-reveal">
		<span class="ws-eyebrow ws-eyebrow--blue"><?php esc_html_e( 'Our Story', 'wesponsive' ); ?></span>
		<h2><?php esc_html_e( 'Founded in Toronto, built for everyone.', 'wesponsive' ); ?></h2>
		<p><?php esc_html_e( 'Wesponsive started with a simple mission: to make professional web development accessible to businesses of all sizes. We believe that every business deserves a strong digital presence.', 'wesponsive' ); ?></p>
		<p><?php esc_html_e( "Over the years, we've grown from a small team to a full-service digital agency, but our core values remain the same. We're committed to delivering quality, innovation, and exceptional customer service in everything we do.", 'wesponsive' ); ?></p>
		<p><?php esc_html_e( 'Today, we continue to push boundaries and embrace new technologies to help our clients stay ahead in the ever-evolving digital landscape.', 'wesponsive' ); ?></p>
	</div>
</section>

<section class="ws-services">
	<div class="ws-section__head ws-reveal">
		<span class="ws-eyebrow"><?php esc_html_e( 'Our Values', 'wesponsive' ); ?></span>
		<h2><?php esc_html_e( 'What We Stand For', 'wesponsive' ); ?></h2>
		<p><?php esc_html_e( 'Our values guide everything we do and how we work with our clients.', 'wesponsive' ); ?></p>
	</div>
	<div class="ws-services__grid ws-reveal-group">
		<?php foreach ( $values as $v ) : ?>
			<article class="ws-card">
				<div class="ws-card__chip"><?php echo wesponsive_icon( $v['icon'], 28 ); ?></div>
				<h3><?php echo esc_html( $v['title'] ); ?></h3>
				<p><?php echo esc_html( $v['body'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="ws-cta-dark">
	<div class="ws-cta-dark__inner ws-reveal">
		<h2><?php esc_html_e( "Let's Work Together", 'wesponsive' ); ?></h2>
		<p><?php esc_html_e( "Ready to start your next project? We'd love to hear from you and discuss how we can help.", 'wesponsive' ); ?></p>
		<a href="<?php echo $contact_url; ?>" class="ws-btn ws-btn--white"><?php esc_html_e( 'Get In Touch', 'wesponsive' ); ?></a>
	</div>
</section>

<?php get_footer();
