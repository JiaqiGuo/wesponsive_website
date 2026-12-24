<?php
/**
 * Template Name: Front Page
 * Portal home — headline, services and one website we built (template-parts/hero.php), the three services as one
 * melting object, recent work, the numbers, why clients stay, how a project runs,
 * recent insights, our plugin, contact. Styles: assets/css/parts/hero.css and home.css.
 *
 * @package Wesponsive
 */

get_header();

$services_url = home_url( '/services/' );

$steps = array(
	array( __( 'Plan', 'wesponsive' ),          __( 'We learn your business and agree on scope and timeline.', 'wesponsive' ) ),
	array( __( 'Design', 'wesponsive' ),        __( 'We design the screens and agree on them with you before building.', 'wesponsive' ) ),
	array( __( 'Build', 'wesponsive' ),         __( 'An agile process in short cycles you can follow.', 'wesponsive' ) ),
	array( __( 'Launch & host', 'wesponsive' ), __( 'We put it live and keep it running, with support around the clock.', 'wesponsive' ) ),
);

$points = array(
	array( __( 'On time', 'wesponsive' ),           __( 'An agile process that ships on the date we agree, without cutting corners.', 'wesponsive' ) ),
	array( __( 'Secure by default', 'wesponsive' ), __( 'Every build follows current security practice from the first commit.', 'wesponsive' ) ),
	array( __( 'Support, 24/7', 'wesponsive' ),     __( 'A real person answers when something needs fixing.', 'wesponsive' ) ),
	array( __( 'Fair pricing', 'wesponsive' ),      __( 'Quality work at a price that makes sense for a growing business.', 'wesponsive' ) ),
);
?>

<?php get_template_part( 'template-parts/hero' ); ?>

<section class="ws-hs ws-night" aria-labelledby="services-title" data-morph-scope>
	<div class="ws-hs__stage ws-media ws-media--night"><canvas data-chrome="morph" data-tone="night" aria-hidden="true"></canvas></div>
	<div class="ws-hs__body">
		<header class="ws-hs__intro">
			<h2 id="services-title" class="ws-h2"><?php esc_html_e( 'What we do', 'wesponsive' ); ?></h2>
			<p class="ws-lead"><?php esc_html_e( 'WordPress, iOS, Android, React Native and managed hosting, handled by one team.', 'wesponsive' ); ?></p>
			<a href="<?php echo esc_url( $services_url ); ?>" class="ws-link"><?php esc_html_e( 'All services', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</header>
		<ol class="ws-hs__steps">
			<?php foreach ( wesponsive_services() as $i => $service ) : ?>
				<li class="ws-hs__step" data-morph-step>
					<span class="ws-hs__num" aria-hidden="true">(<?php echo (int) $i + 1; ?>)</span>
					<h3 class="ws-hs__title"><?php echo esc_html( $service['title'] ); ?></h3>
					<p class="ws-hs__text"><?php echo esc_html( $service['summary'] ); ?></p>
					<ul class="ws-hs__points">
						<?php foreach ( $service['points'] as $point ) : ?>
							<li><?php echo esc_html( $point ); ?></li>
						<?php endforeach; ?>
					</ul>
					<a class="ws-link" href="<?php echo esc_url( wesponsive_service_url( $service['slug'] ) ); ?>">
						<?php esc_html_e( 'Learn more', 'wesponsive' ); ?><span class="screen-reader-text"> <?php
							/* translators: %s: service name. */
							echo esc_html( sprintf( __( 'about %s', 'wesponsive' ), $service['title'] ) );
						?></span>
						<?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php get_template_part( 'template-parts/work-latest', null, array( 'count' => 3 ) ); ?>

<?php get_template_part( 'template-parts/figures' ); ?>

<section class="ws-why" aria-labelledby="why-title">
	<div class="ws-wrap ws-why__grid">
		<h2 id="why-title" class="ws-h3"><?php esc_html_e( 'Why clients stay', 'wesponsive' ); ?></h2>
		<ul class="ws-why__list">
			<?php foreach ( $points as $point ) : ?>
				<li data-reveal="rise">
					<h3><?php echo esc_html( $point[0] ); ?></h3>
					<p><?php echo esc_html( $point[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="ws-climb" aria-labelledby="process-title">
	<div class="ws-wrap ws-climb__grid" data-progress>
		<header class="ws-climb__head">
			<h2 id="process-title" class="ws-h1"><?php esc_html_e( 'How a project runs', 'wesponsive' ); ?></h2>
			<p class="ws-lead"><?php esc_html_e( 'Four stages, from the first conversation to launch day, and after.', 'wesponsive' ); ?></p>
		</header>
		<ol class="ws-climb__steps">
			<?php foreach ( $steps as $i => $step ) : ?>
				<li>
					<span class="ws-climb__num" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
					<h3 class="ws-h3"><?php echo esc_html( $step[0] ); ?></h3>
					<p><?php echo esc_html( $step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php get_template_part( 'template-parts/insights-latest', null, array( 'count' => 3 ) ); ?>

<section class="ws-plug" aria-labelledby="plug-title">
	<div class="ws-wrap ws-plug__grid">
		<h2 id="plug-title" class="ws-h3"><?php esc_html_e( 'Is your WordPress email getting lost?', 'wesponsive' ); ?></h2>
		<div>
			<p class="ws-lead"><?php esc_html_e( 'Our free plugin Simple Mail sends it reliably, shows what happened to each email, and explains what to do when one fails. We can also set it up for you.', 'wesponsive' ); ?></p>
			<a href="<?php echo esc_url( home_url( '/simple-mail/' ) ); ?>" class="ws-link"><?php esc_html_e( 'See Simple Mail', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta' ); ?>

<?php
get_footer();
