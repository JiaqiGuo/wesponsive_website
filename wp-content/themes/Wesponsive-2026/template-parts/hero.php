<?php
/**
 * Home hero — headline, services, call to action, and one website we built,
 * shown on a desktop and a phone.
 *
 * @package Wesponsive
 */

$img = get_template_directory_uri() . '/assets/images/';
?>
<section class="ws-hero" aria-labelledby="hero-title">
	<div class="ws-wrap ws-hero__grid">
		<h1 id="hero-title" class="ws-hero__title"><?php esc_html_e( 'Your website, handled.', 'wesponsive' ); ?></h1>
		<p class="ws-hero__lead"><?php esc_html_e( 'Websites, apps and hosting from one team.', 'wesponsive' ); ?></p>

		<ul class="ws-hero__services" role="list" aria-label="<?php esc_attr_e( 'Services', 'wesponsive' ); ?>">
			<?php foreach ( wesponsive_services() as $service ) : ?>
				<li><a href="<?php echo esc_url( wesponsive_service_url( $service['slug'] ) ); ?>"><?php echo esc_html( $service['title'] ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></li>
			<?php endforeach; ?>
		</ul>

		<a class="ws-hero__cta" href="<?php echo esc_url( home_url( '/contact/#quote' ) ); ?>">
			<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
			<span><?php esc_html_e( 'Start a project', 'wesponsive' ); ?></span>
		</a>

		<a class="ws-hero__show" href="<?php echo esc_url( home_url( '/work/mutoumise/' ) ); ?>" aria-label="<?php esc_attr_e( 'See the Mutoumise online shop, one of our projects', 'wesponsive' ); ?>">
			<img class="ws-hero__site" src="<?php echo esc_url( $img . 'hero-site-1600.webp' ); ?>" srcset="<?php echo esc_url( $img . 'hero-site-800.webp' ); ?> 800w, <?php echo esc_url( $img . 'hero-site-1600.webp' ); ?> 1600w" sizes="(max-width: 720px) 82vw, 760px" width="1600" height="958" alt="" fetchpriority="high">
			<img class="ws-hero__phone" src="<?php echo esc_url( $img . 'hero-phone.webp' ); ?>" width="480" height="1039" alt="">
		</a>
	</div>
</section>
