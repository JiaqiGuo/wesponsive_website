<?php
/**
 * The header — utility bar, sticky main bar with a Services mega menu,
 * and the full-screen mobile menu dialog.
 *
 * @package Wesponsive
 */

$home_url     = home_url( '/' );
$services_url = home_url( '/services/' );
$about_url    = home_url( '/about/' );
$contact_url  = home_url( '/contact/' );
$quote_url    = home_url( '/contact/#quote' );
$work_url     = wesponsive_work_url();
$insights_url = wesponsive_insights_url();
$services     = wesponsive_services();
$logo_src     = get_template_directory_uri() . '/assets/images/wesponsive-logo.png';
$site_name    = get_bloginfo( 'name' );

$is_services = is_page( 'services' );
$is_work     = is_post_type_archive( 'ws_case' ) || is_singular( 'ws_case' ) || is_tax( 'ws_service' );
$is_insights = ( is_home() && ! is_front_page() ) || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date();

// Plain links after the Services menu: URL, label, current.
$links = array(
	array( $work_url,     __( 'Work', 'wesponsive' ),     $is_work ),
	array( $insights_url, __( 'Insights', 'wesponsive' ), $is_insights ),
	array( $about_url,    __( 'About', 'wesponsive' ),    is_page( 'about' ) ),
	array( $contact_url,  __( 'Contact', 'wesponsive' ),  is_page( 'contact' ) ),
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'wesponsive' ); ?></a>

<div class="ws-util" id="ws-util">
	<div class="ws-wrap ws-util__inner">
		<p class="ws-meta"><?php esc_html_e( '24/7 support', 'wesponsive' ); ?></p>
		<ul class="ws-util__links ws-meta">
			<li><a href="tel:+14168288060">(416) 828-8060</a></li>
			<li><a href="mailto:info@wesponsive.com">info@wesponsive.com</a></li>
		</ul>
	</div>
</div>

<header class="ws-nav" id="masthead">
	<div class="ws-wrap ws-nav__inner">
		<a class="ws-brand" href="<?php echo esc_url( $home_url ); ?>" rel="home"<?php echo wesponsive_current( is_front_page() ); ?>>
			<img src="<?php echo esc_url( $logo_src ); ?>" alt="" width="28" height="28">
			<span><?php echo esc_html( $site_name ); ?></span>
		</a>

		<nav class="ws-nav__primary" aria-label="<?php esc_attr_e( 'Primary', 'wesponsive' ); ?>">
			<ul class="ws-nav__links">
				<li class="ws-nav__item ws-nav__item--mega">
					<button type="button" class="ws-nav__trigger<?php echo $is_services ? ' is-current' : ''; ?>" aria-expanded="false" aria-controls="ws-mega">
						<?php esc_html_e( 'Services', 'wesponsive' ); ?>
						<?php echo wesponsive_icon( 'chevron-down', 16 ); ?>
					</button>
					<div class="ws-mega" id="ws-mega" hidden>
						<div class="ws-wrap ws-mega__grid">
							<ul class="ws-mega__list">
								<?php foreach ( $services as $i => $service ) : ?>
									<li>
										<a class="ws-mega__item<?php echo 0 === $i ? ' is-active' : ''; ?>" href="<?php echo esc_url( wesponsive_service_url( $service['slug'] ) ); ?>">
											<span class="ws-mega__title"><?php echo esc_html( $service['title'] ); ?></span>
											<span class="ws-mega__summary"><?php echo esc_html( $service['summary'] ); ?></span>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
							<a class="ws-link ws-mega__more" href="<?php echo esc_url( $services_url ); ?>"<?php echo wesponsive_current( $is_services ); ?>>
								<?php esc_html_e( 'All services', 'wesponsive' ); ?>
								<?php echo wesponsive_icon( 'arrow', 16 ); ?>
							</a>
							<div class="ws-mega__media"><canvas data-chrome="morph" data-tone="cobalt" data-morph="0" aria-hidden="true"></canvas></div>
						</div>
					</div>
				</li>
				<?php foreach ( $links as $l ) : ?>
					<li class="ws-nav__item"><a href="<?php echo esc_url( $l[0] ); ?>"<?php echo wesponsive_current( $l[2] ); ?>><?php echo esc_html( $l[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<a class="ws-btn ws-btn--primary ws-nav__cta" href="<?php echo esc_url( $quote_url ); ?>">
			<?php esc_html_e( 'Get a quote', 'wesponsive' ); ?>
			<svg class="ws-arrow" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
		</a>

		<button type="button" class="ws-nav__toggle" aria-label="<?php esc_attr_e( 'Open menu', 'wesponsive' ); ?>" aria-controls="ws-mnav" aria-expanded="false">
			<svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 9h24M1 17h24"/></svg>
		</button>
		<noscript><a class="ws-nav__nojs" href="#colophon"><?php esc_html_e( 'Menu', 'wesponsive' ); ?></a></noscript>
	</div>
</header>

<div id="ws-mnav" class="ws-mnav ws-night" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'wesponsive' ); ?>">
	<div class="ws-wrap ws-mnav__head">
		<a class="ws-brand" href="<?php echo esc_url( $home_url ); ?>" rel="home">
			<img src="<?php echo esc_url( $logo_src ); ?>" alt="" width="28" height="28">
			<span><?php echo esc_html( $site_name ); ?></span>
		</a>
		<button type="button" class="ws-mnav__close" aria-label="<?php esc_attr_e( 'Close menu', 'wesponsive' ); ?>">
			<svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m4 4 18 18M22 4 4 22"/></svg>
		</button>
	</div>

	<div class="ws-mnav__body">
		<nav class="ws-wrap" aria-label="<?php esc_attr_e( 'Mobile', 'wesponsive' ); ?>">
			<ul class="ws-mnav__links" data-stagger>
				<li>
					<button type="button" class="ws-mnav__acc<?php echo $is_services ? ' is-current' : ''; ?>" aria-expanded="false" aria-controls="ws-mnav-services">
						<?php esc_html_e( 'Services', 'wesponsive' ); ?>
						<?php echo wesponsive_icon( 'chevron-down', 20 ); ?>
					</button>
					<ul class="ws-mnav__sub" id="ws-mnav-services" hidden>
						<?php foreach ( $services as $service ) : ?>
							<li>
								<a href="<?php echo esc_url( wesponsive_service_url( $service['slug'] ) ); ?>">
									<?php echo esc_html( $service['title'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
						<li>
							<a href="<?php echo esc_url( $services_url ); ?>"<?php echo wesponsive_current( $is_services ); ?>>
								<?php esc_html_e( 'All services', 'wesponsive' ); ?>
							</a>
						</li>
					</ul>
				</li>
				<?php foreach ( $links as $l ) : ?>
					<li><a href="<?php echo esc_url( $l[0] ); ?>"<?php echo wesponsive_current( $l[2] ); ?>><?php echo esc_html( $l[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="ws-wrap ws-mnav__foot">
			<canvas class="ws-mnav__chrome" data-chrome="mark" data-tone="night" aria-hidden="true"></canvas>
			<ul class="ws-mnav__contact">
				<li><a href="mailto:info@wesponsive.com">info@wesponsive.com</a></li>
				<li><a href="tel:+14168288060">(416) 828-8060</a></li>
			</ul>
			<a class="ws-btn ws-btn--primary" href="<?php echo esc_url( $quote_url ); ?>">
				<?php esc_html_e( 'Get a quote', 'wesponsive' ); ?>
				<svg class="ws-arrow" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
			</a>
		</div>
	</div>
</div>

<main id="primary" class="site-main">
