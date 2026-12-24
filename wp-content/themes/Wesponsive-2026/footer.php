<?php
/**
 * Footer — four quiet columns, legal bar, then the wordmark in solid white.
 * Continues the night step of template-parts/cta.php; on its own it also closes a page.
 *
 * @package Wesponsive
 */

$services  = wesponsive_services();
$site_name = get_bloginfo( 'name' );

$company = array(
	array( home_url( '/about/' ),     __( 'About', 'wesponsive' ) ),
	array( wesponsive_work_url(),     __( 'Work', 'wesponsive' ) ),
	array( wesponsive_insights_url(), __( 'Insights', 'wesponsive' ) ),
	array( home_url( '/contact/' ),   __( 'Contact', 'wesponsive' ) ),
	array( home_url( '/simple-mail/' ), __( 'Simple Mail plugin', 'wesponsive' ) ),
);
?>

</main><!-- #primary -->

<footer class="ws-footer ws-night" id="colophon">
	<div class="ws-wrap">
		<div class="ws-footer__grid">
			<p class="ws-footer__tag"><?php esc_html_e( 'Websites, apps and hosting from one team in Toronto.', 'wesponsive' ); ?></p>

			<nav class="ws-footer__col" aria-labelledby="ws-footer-services">
				<h2 class="ws-footer__h ws-meta" id="ws-footer-services"><?php esc_html_e( 'Services', 'wesponsive' ); ?></h2>
				<ul>
					<?php foreach ( $services as $service ) : ?>
						<li><a href="<?php echo esc_url( wesponsive_service_url( $service['slug'] ) ); ?>"><?php echo esc_html( $service['title'] ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services', 'wesponsive' ); ?></a></li>
				</ul>
			</nav>

			<nav class="ws-footer__col" aria-labelledby="ws-footer-company">
				<h2 class="ws-footer__h ws-meta" id="ws-footer-company"><?php esc_html_e( 'Company', 'wesponsive' ); ?></h2>
				<ul>
					<?php foreach ( $company as $c ) : ?>
						<li><a href="<?php echo esc_url( $c[0] ); ?>"><?php echo esc_html( $c[1] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="ws-footer__col">
				<h2 class="ws-footer__h ws-meta"><?php esc_html_e( 'Contact', 'wesponsive' ); ?></h2>
				<address class="ws-footer__contact">
					<a href="mailto:info@wesponsive.com">info@wesponsive.com</a>
					<a href="tel:+14168288060">(416) 828-8060</a>
					<span><?php esc_html_e( 'Toronto, ON, Canada', 'wesponsive' ); ?></span>
				</address>
			</div>
		</div>

		<div class="ws-footer__bar ws-meta">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( $site_name ); ?></p>
			<ul class="ws-footer__legal">
				<?php
				// Legal links print only once the pages are published, so the footer never links to a 404.
				$ws_privacy = get_privacy_policy_url();
				$ws_terms   = get_page_by_path( 'terms' );
				$ws_terms   = ( $ws_terms && 'publish' === $ws_terms->post_status ) ? get_permalink( $ws_terms ) : '';
				?>
				<?php if ( $ws_privacy ) : ?>
					<li><a href="<?php echo esc_url( $ws_privacy ); ?>"><?php esc_html_e( 'Privacy', 'wesponsive' ); ?></a></li>
				<?php endif; ?>
				<?php if ( $ws_terms ) : ?>
					<li><a href="<?php echo esc_url( $ws_terms ); ?>"><?php esc_html_e( 'Terms', 'wesponsive' ); ?></a></li>
				<?php endif; ?>
				<?php if ( wesponsive_tracks_visits() ) : ?>
					<li><button type="button" data-visit-choice><?php esc_html_e( 'Visit tracking', 'wesponsive' ); ?></button></li>
				<?php endif; ?>
				<li><a href="#top"><?php esc_html_e( 'Back to top', 'wesponsive' ); ?></a></li>
			</ul>
		</div>

		<?php // The viewBox is the ink box of the word in Inter Tight 500, so it spans the container exactly. ?>
		<svg class="ws-footer__mark" viewBox="2 -757 4890 962" aria-hidden="true" focusable="false"><text textLength="4866" lengthAdjust="spacingAndGlyphs">Wesponsive</text></svg>
	</div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
