<?php
/**
 * The header — sticky top nav per the design system.
 *
 * @package Wesponsive
 */

$home_url    = esc_url( home_url( '/' ) );
$about_url   = esc_url( home_url( '/about/' ) );
$services_url = esc_url( home_url( '/services/' ) );
$contact_url = esc_url( home_url( '/contact/' ) );

$is_home     = is_front_page();
$is_about    = is_page( 'about' );
$is_services = is_page( 'services' );
$is_contact  = is_page( 'contact' );

$logo_src = get_template_directory_uri() . '/assets/images/wesponsive-logo.png';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'wesponsive' ); ?></a>

<header class="ws-nav" id="masthead">
	<div class="ws-nav__inner">
		<a class="ws-nav__brand" href="<?php echo $home_url; ?>" rel="home">
			<img src="<?php echo esc_url( $logo_src ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="32" height="32">
			<span><?php bloginfo( 'name' ); ?></span>
		</a>

		<nav class="ws-nav__links" aria-label="<?php esc_attr_e( 'Primary', 'wesponsive' ); ?>">
			<a href="<?php echo $home_url; ?>"     class="<?php echo $is_home     ? 'active' : ''; ?>"><?php esc_html_e( 'Home',     'wesponsive' ); ?></a>
			<a href="<?php echo $about_url; ?>"    class="<?php echo $is_about    ? 'active' : ''; ?>"><?php esc_html_e( 'About',    'wesponsive' ); ?></a>
			<a href="<?php echo $services_url; ?>" class="<?php echo $is_services ? 'active' : ''; ?>"><?php esc_html_e( 'Services', 'wesponsive' ); ?></a>
			<a href="<?php echo $contact_url; ?>"  class="<?php echo $is_contact  ? 'active' : ''; ?>"><?php esc_html_e( 'Contact',  'wesponsive' ); ?></a>
		</nav>

		<a href="<?php echo $contact_url; ?>" class="ws-btn ws-btn--hero ws-btn--sm ws-nav__cta">
			<?php esc_html_e( 'Get Started', 'wesponsive' ); ?>
		</a>

		<button type="button" class="ws-nav__toggle" aria-label="<?php esc_attr_e( 'Open menu', 'wesponsive' ); ?>" aria-controls="ws-mnav" aria-expanded="false">
			<?php echo wesponsive_icon( 'menu', 28 ); ?>
		</button>
	</div>
</header>

<nav id="ws-mnav" class="ws-mnav" aria-label="<?php esc_attr_e( 'Mobile', 'wesponsive' ); ?>">
	<div class="ws-mnav__head">
		<a class="ws-nav__brand" href="<?php echo $home_url; ?>" rel="home">
			<img src="<?php echo esc_url( $logo_src ); ?>" alt="<?php bloginfo( 'name' ); ?>" width="32" height="32">
			<span><?php bloginfo( 'name' ); ?></span>
		</a>
		<button type="button" class="ws-mnav__close" aria-label="<?php esc_attr_e( 'Close menu', 'wesponsive' ); ?>">
			<?php echo wesponsive_icon( 'close', 24 ); ?>
		</button>
	</div>
	<ul class="ws-mnav__links">
		<li><a href="<?php echo $home_url; ?>"     class="<?php echo $is_home     ? 'active' : ''; ?>"><?php esc_html_e( 'Home',     'wesponsive' ); ?></a></li>
		<li><a href="<?php echo $about_url; ?>"    class="<?php echo $is_about    ? 'active' : ''; ?>"><?php esc_html_e( 'About',    'wesponsive' ); ?></a></li>
		<li><a href="<?php echo $services_url; ?>" class="<?php echo $is_services ? 'active' : ''; ?>"><?php esc_html_e( 'Services', 'wesponsive' ); ?></a></li>
		<li><a href="<?php echo $contact_url; ?>"  class="<?php echo $is_contact  ? 'active' : ''; ?>"><?php esc_html_e( 'Contact',  'wesponsive' ); ?></a></li>
	</ul>
	<a href="<?php echo $contact_url; ?>" class="ws-btn ws-btn--hero"><?php esc_html_e( 'Get Started', 'wesponsive' ); ?></a>
</nav>

<main id="primary" class="site-main">
