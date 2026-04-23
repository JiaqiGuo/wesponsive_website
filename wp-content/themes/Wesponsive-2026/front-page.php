<?php
/**
 * Template Name: Front Page
 * Home — Hero + Services + Why Us + Stats Banner + CTA
 *
 * @package Wesponsive
 */

get_header();

$contact_url  = esc_url( home_url( '/contact/' ) );
$services_url = esc_url( home_url( '/services/' ) );
$about_url    = esc_url( home_url( '/about/' ) );

$services = array(
	array( 'icon' => 'monitor',    'title' => 'Web Development', 'body' => 'Custom websites built with modern technologies. Responsive, fast, and optimized for search engines.' ),
	array( 'icon' => 'smartphone', 'title' => 'App Development', 'body' => 'Native and cross-platform mobile applications that deliver exceptional user experiences.' ),
	array( 'icon' => 'server',     'title' => 'Web Hosting',     'body' => 'Reliable, secure hosting solutions with 99.9% uptime guarantee and 24/7 support.' ),
);

$features = array(
	array( 'icon' => 'zap',    'title' => 'Fast Delivery',       'body' => 'We deliver projects on time without compromising on quality. Our agile process ensures efficient development.' ),
	array( 'icon' => 'shield', 'title' => 'Secure & Reliable',   'body' => 'Security is our priority. All our solutions follow industry best practices and security standards.' ),
	array( 'icon' => 'life',   'title' => '24/7 Support',        'body' => 'Our dedicated support team is always available to help you with any issues or questions.' ),
	array( 'icon' => 'dollar', 'title' => 'Affordable Pricing',  'body' => "Quality doesn't have to be expensive. We offer competitive pricing for all our services." ),
);

$stats = array(
	array( '100+',  'Projects Delivered' ),
	array( '50+',   'Happy Clients' ),
	array( '99.9%', 'Uptime Guarantee' ),
	array( '5+',    'Years Experience' ),
);
?>

<section class="ws-hero" id="top">
	<div class="ws-hero__bg" aria-hidden="true"></div>
	<div class="ws-hero__inner">
		<span class="ws-pill"><?php esc_html_e( 'Web Development Agency', 'wesponsive' ); ?></span>
		<h1 class="ws-hero__title">
			<?php esc_html_e( 'We Build', 'wesponsive' ); ?>
			<span class="ws-grad"><?php esc_html_e( 'Digital Experiences', 'wesponsive' ); ?></span>
			<?php esc_html_e( 'That Drive Results', 'wesponsive' ); ?>
		</h1>
		<p class="ws-hero__sub">
			<?php esc_html_e( 'From stunning websites to powerful mobile apps, we help businesses establish a strong digital presence and grow online.', 'wesponsive' ); ?>
		</p>
		<div class="ws-hero__cta">
			<a href="<?php echo $contact_url; ?>" class="ws-btn ws-btn--hero"><?php esc_html_e( 'Get Started', 'wesponsive' ); ?></a>
			<a href="#services" class="ws-btn ws-btn--outline"><?php esc_html_e( 'Learn More', 'wesponsive' ); ?></a>
		</div>
		<div class="ws-hero__stats">
			<div><span class="ws-stat-num">100+</span><span class="ws-stat-lbl"><?php esc_html_e( 'Projects Completed', 'wesponsive' ); ?></span></div>
			<div><span class="ws-stat-num">50+</span><span class="ws-stat-lbl"><?php esc_html_e( 'Happy Clients', 'wesponsive' ); ?></span></div>
			<div><span class="ws-stat-num">99.9%</span><span class="ws-stat-lbl"><?php esc_html_e( 'Uptime', 'wesponsive' ); ?></span></div>
		</div>
	</div>
</section>

<section class="ws-services" id="services">
	<div class="ws-section__head ws-reveal">
		<span class="ws-eyebrow"><?php esc_html_e( 'What We Do', 'wesponsive' ); ?></span>
		<h2><?php esc_html_e( 'Our Services', 'wesponsive' ); ?></h2>
		<p><?php esc_html_e( 'We offer comprehensive digital solutions to help your business thrive in the modern world.', 'wesponsive' ); ?></p>
	</div>
	<div class="ws-services__grid ws-reveal-group">
		<?php foreach ( $services as $s ) : ?>
			<article class="ws-card">
				<div class="ws-card__chip"><?php echo wesponsive_icon( $s['icon'], 28 ); ?></div>
				<h3><?php echo esc_html( $s['title'] ); ?></h3>
				<p><?php echo esc_html( $s['body'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="ws-why" id="why">
	<div class="ws-why__inner">
		<div class="ws-why__intro ws-reveal">
			<span class="ws-eyebrow ws-eyebrow--blue"><?php esc_html_e( 'Why Wesponsive', 'wesponsive' ); ?></span>
			<h2><?php esc_html_e( 'Why Choose Us', 'wesponsive' ); ?></h2>
			<p><?php esc_html_e( "We're committed to delivering excellence in every project we undertake.", 'wesponsive' ); ?></p>
		</div>
		<div class="ws-why__grid ws-reveal-group">
			<?php foreach ( $features as $f ) : ?>
				<div class="ws-feat">
					<div class="ws-feat__ico"><?php echo wesponsive_icon( $f['icon'], 22 ); ?></div>
					<div>
						<h4><?php echo esc_html( $f['title'] ); ?></h4>
						<p><?php echo esc_html( $f['body'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="ws-stats" aria-labelledby="ws-stats-heading">
	<h2 id="ws-stats-heading" class="screen-reader-text"><?php esc_html_e( 'Our impact by the numbers', 'wesponsive' ); ?></h2>
	<div class="ws-stats__grid ws-reveal-group">
		<?php foreach ( $stats as $pair ) : ?>
			<div>
				<div class="ws-stats__num"><?php echo esc_html( $pair[0] ); ?></div>
				<div class="ws-stats__lbl"><?php echo esc_html( $pair[1] ); ?></div>
			</div>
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
