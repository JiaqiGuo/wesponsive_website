<?php
/**
 * Footer — 4-column brand/services/company/contact per design.
 *
 * @package Wesponsive
 */

$home_url     = esc_url( home_url( '/' ) );
$about_url    = esc_url( home_url( '/about/' ) );
$services_url = esc_url( home_url( '/services/' ) );
$contact_url  = esc_url( home_url( '/contact/' ) );
$privacy_url  = esc_url( home_url( '/privacy-policy/' ) );
$terms_url    = esc_url( home_url( '/terms/' ) );
$logo_src     = get_template_directory_uri() . '/assets/images/wesponsive-logo.png';
?>

</main><!-- #primary -->

<footer class="ws-footer" id="colophon">
	<div class="ws-footer__inner">
		<div class="ws-footer__brand">
			<a class="ws-footer__logo" href="<?php echo $home_url; ?>" rel="home">
				<img src="<?php echo esc_url( $logo_src ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="28" height="28">
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
			<p><?php esc_html_e( "We build digital experiences that help businesses grow. From websites to apps, we've got you covered.", 'wesponsive' ); ?></p>
		</div>

		<div class="ws-footer__col">
			<h5><?php esc_html_e( 'Services', 'wesponsive' ); ?></h5>
			<ul>
				<li><a href="<?php echo $services_url; ?>"><?php esc_html_e( 'Web Development', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $services_url; ?>"><?php esc_html_e( 'App Development', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $services_url; ?>"><?php esc_html_e( 'Web Hosting', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $services_url; ?>"><?php esc_html_e( 'Maintenance', 'wesponsive' ); ?></a></li>
			</ul>
		</div>

		<div class="ws-footer__col">
			<h5><?php esc_html_e( 'Company', 'wesponsive' ); ?></h5>
			<ul>
				<li><a href="<?php echo $about_url; ?>"><?php esc_html_e( 'About Us', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $contact_url; ?>"><?php esc_html_e( 'Contact', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $privacy_url; ?>"><?php esc_html_e( 'Privacy Policy', 'wesponsive' ); ?></a></li>
				<li><a href="<?php echo $terms_url; ?>"><?php esc_html_e( 'Terms of Service', 'wesponsive' ); ?></a></li>
			</ul>
		</div>

		<div class="ws-footer__col ws-footer__contact">
			<h5><?php esc_html_e( 'Contact', 'wesponsive' ); ?></h5>
			<a href="tel:4168288060"><?php echo wesponsive_icon( 'phone', 16 ); ?><span>(416) 828-8060</span></a>
			<a href="mailto:info@wesponsive.com"><?php echo wesponsive_icon( 'mail', 16 ); ?><span>info@wesponsive.com</span></a>
			<div><?php echo wesponsive_icon( 'pin', 16 ); ?><span><?php esc_html_e( 'Toronto, ON, Canada', 'wesponsive' ); ?></span></div>
		</div>
	</div>

	<div class="ws-footer__bar">
		<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'wesponsive' ); ?></p>
		<div>
			<a href="<?php echo $privacy_url; ?>"><?php esc_html_e( 'Privacy', 'wesponsive' ); ?></a>
			<a href="<?php echo $terms_url; ?>"><?php esc_html_e( 'Terms', 'wesponsive' ); ?></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
