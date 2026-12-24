<?php
/**
 * 404 — 4, a chrome ring, 4: say what happened, offer a search and the main ways back in.
 *
 * @package Wesponsive
 */

get_header();

$routes = array(
	array( home_url( '/services/' ),   __( 'Services', 'wesponsive' ) ),
	array( wesponsive_work_url(),      __( 'Work', 'wesponsive' ) ),
	array( wesponsive_insights_url(),  __( 'Insights', 'wesponsive' ) ),
	array( home_url( '/contact/' ),    __( 'Contact', 'wesponsive' ) ),
);
?>

<section class="ws-nf ws-night" aria-labelledby="notfound-title">
	<div class="ws-wrap">
		<div class="ws-nf__code" aria-hidden="true">
			<span>4</span>
			<div class="ws-media ws-media--night"><canvas data-chrome="ring" data-tone="night"></canvas></div>
			<span>4</span>
		</div>
		<div class="ws-nf__say">
			<h1 id="notfound-title" class="ws-h2"><?php esc_html_e( 'This page could not be found.', 'wesponsive' ); ?></h1>
			<div>
				<p class="ws-lead"><?php esc_html_e( 'It may have moved, or the address may be mistyped.', 'wesponsive' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</div>
		<nav class="ws-nf__routes" aria-label="<?php esc_attr_e( 'Main sections', 'wesponsive' ); ?>">
			<ul>
				<?php foreach ( $routes as $route ) : ?>
					<li>
						<a href="<?php echo esc_url( $route[0] ); ?>">
							<span><?php echo esc_html( $route[1] ); ?></span>
							<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</section>

<?php
get_footer();
