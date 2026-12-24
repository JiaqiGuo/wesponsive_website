<?php
/**
 * Template Name: About Page
 * About — who we are, the mission, what we hold to, the numbers,
 * how we work, contact.
 *
 * @package Wesponsive
 */

get_header();

$values = array(
	array( __( 'Quality first', 'wesponsive' ),      __( 'Every project is held to the same standard, whatever its size.', 'wesponsive' ) ),
	array( __( 'Client partnership', 'wesponsive' ), __( 'Your goals set the direction; we work toward them with you.', 'wesponsive' ) ),
	array( __( 'Innovation', 'wesponsive' ),         __( 'We adopt new tools when they make the work better, so our clients stay ahead as the web changes.', 'wesponsive' ) ),
);

get_template_part(
	'template-parts/pagehead',
	null,
	array(
		'title'  => __( 'Founded in Toronto, built for everyone.', 'wesponsive' ),
		'lead'   => __( 'A team of developers, designers and digital strategists helping businesses succeed online.', 'wesponsive' ),
		'crumbs' => array( array( __( 'About', 'wesponsive' ), '' ) ),
		'chrome' => 'mark',
	)
);
?>

<section class="ws-mission" aria-labelledby="story-title">
	<div class="ws-wrap">
		<?php // The sentence grows line by line, from small to very large: every size. ?>
		<p class="screen-reader-text"><?php esc_html_e( 'Make professional web development accessible to businesses of every size.', 'wesponsive' ); ?></p>
		<div class="ws-mission__say" aria-hidden="true">
			<span><?php esc_html_e( 'Make professional', 'wesponsive' ); ?></span>
			<span><?php esc_html_e( 'web development accessible', 'wesponsive' ); ?></span>
			<span><?php esc_html_e( 'to businesses of', 'wesponsive' ); ?></span>
			<div class="ws-cut" data-reveal="wipe"><canvas data-chrome="wave" data-tone="deep" data-seed="3"></canvas><span><?php esc_html_e( 'every size.', 'wesponsive' ); ?></span></div>
		</div>
		<div class="ws-mission__story">
			<h2 id="story-title" class="ws-h3"><?php esc_html_e( 'Our story', 'wesponsive' ); ?></h2>
			<p><?php esc_html_e( 'That was the mission Wesponsive started with, because every business deserves a strong presence online.', 'wesponsive' ); ?></p>
			<p><?php esc_html_e( 'We have grown from a small team into a full-service digital agency.', 'wesponsive' ); ?></p>
		</div>
	</div>
</section>

<section class="ws-values ws-night" aria-labelledby="values-title">
	<div class="ws-wrap">
		<h2 id="values-title" class="ws-h3"><?php esc_html_e( 'What we stand for', 'wesponsive' ); ?></h2>
		<ul>
			<?php foreach ( $values as $value ) : ?>
				<li>
					<h3 data-reveal="lines"><?php echo esc_html( $value[0] ); ?></h3>
					<p data-reveal="rise"><?php echo esc_html( $value[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
$ws_own = wesponsive_work_own();
if ( $ws_own ) :
	?>
	<section class="ws-own" aria-labelledby="own-title">
		<div class="ws-wrap">
			<h2 id="own-title" class="ws-h3"><?php esc_html_e( 'We also make and run products of our own.', 'wesponsive' ); ?></h2>
			<ul>
				<?php foreach ( $ws_own as $ws_product ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $ws_product ) ); ?>">
							<span class="ws-own__name"><?php echo esc_html( get_the_title( $ws_product ) ); ?></span>
							<span class="ws-own__kind"><?php echo esc_html( wesponsive_work_kind( $ws_product->ID ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/figures' ); ?>

<section class="ws-how" aria-labelledby="how-title">
	<div class="ws-wrap">
		<h2 id="how-title" class="ws-h3"><?php esc_html_e( 'How we work', 'wesponsive' ); ?></h2>
		<div>
			<p class="ws-h2"><?php esc_html_e( 'An agile process, with support around the clock once you are live.', 'wesponsive' ); ?></p>
			<a class="ws-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'See services', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta',
	null,
	array(
		'title' => __( 'Let’s work together', 'wesponsive' ),
	)
);

get_footer();
