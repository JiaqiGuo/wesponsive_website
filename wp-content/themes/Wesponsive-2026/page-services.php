<?php
/**
 * Template Name: Services Page
 * Services — a sticky index, then one full-bleed chapter per service
 * (anchored by slug), how a project runs, contact.
 *
 * @package Wesponsive
 */

get_header();

$services = wesponsive_services();

// Each service has its own surface; the composition follows from the class (pages.css).
$tones = array( 'web' => 'light', 'app' => 'cobalt', 'host' => 'night' );

$steps = array(
	array( __( 'Plan', 'wesponsive' ),          __( 'We learn your business and agree on scope and timeline.', 'wesponsive' ) ),
	array( __( 'Design', 'wesponsive' ),        __( 'We design the screens and agree on them with you before building.', 'wesponsive' ) ),
	array( __( 'Build', 'wesponsive' ),         __( 'An agile process in short cycles you can follow.', 'wesponsive' ) ),
	array( __( 'Launch & host', 'wesponsive' ), __( 'We put it live and keep it running, with support around the clock.', 'wesponsive' ) ),
);

get_template_part(
	'template-parts/pagehead',
	null,
	array(
		'title'  => __( 'Websites, apps and hosting.', 'wesponsive' ),
		'lead'   => __( 'We handle the full digital stack, so you can focus on running your business.', 'wesponsive' ),
		'crumbs' => array( array( __( 'Services', 'wesponsive' ), '' ) ),
		'chrome' => 'ring',
		'seed'   => 2,
	)
);
?>

<?php // The wrapper ends the sticky index with the last chapter. ?>
<div>
<nav class="ws-subnav" aria-label="<?php esc_attr_e( 'Services on this page', 'wesponsive' ); ?>">
	<ul class="ws-wrap ws-subnav__list">
		<?php foreach ( $services as $service ) : ?>
			<li><a href="#<?php echo esc_attr( $service['slug'] ); ?>"><?php echo esc_html( $service['title'] ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php foreach ( $services as $service ) : ?>
<section id="<?php echo esc_attr( $service['slug'] ); ?>" class="ws-sv ws-sv--<?php echo esc_attr( $service['type'] ); ?><?php echo 'host' === $service['type'] ? ' ws-night' : ''; ?>" aria-labelledby="<?php echo esc_attr( $service['slug'] . '-title' ); ?>">
	<div class="ws-wrap ws-sv__grid">
		<h2 id="<?php echo esc_attr( $service['slug'] . '-title' ); ?>" class="ws-sv__title" data-reveal="lines"><?php echo esc_html( $service['title'] ); ?></h2>
		<div class="ws-media ws-sv__media"><canvas data-chrome="<?php echo esc_attr( $service['type'] ); ?>" data-tone="<?php echo esc_attr( $tones[ $service['type'] ] ); ?>" aria-hidden="true"></canvas></div>
		<p class="ws-sv__body" data-reveal="rise"><?php echo esc_html( $service['body'] ); ?></p>
		<ul class="ws-sv__points" data-stagger>
			<?php foreach ( $service['points'] as $point ) : ?>
				<li data-reveal="rise"><?php echo esc_html( $point ); ?></li>
			<?php endforeach; ?>
		</ul>
		<a class="ws-btn <?php echo 'app' === $service['type'] ? 'ws-btn--light' : 'ws-btn--primary'; ?> ws-sv__go" href="<?php echo esc_url( add_query_arg( 'service', $service['slug'], home_url( '/contact/' ) ) . '#quote' ); ?>">
			<?php esc_html_e( 'Discuss your project', 'wesponsive' ); ?><span class="screen-reader-text"> <?php
				/* translators: %s: service name. */
				echo esc_html( sprintf( __( '(%s)', 'wesponsive' ), $service['title'] ) );
			?></span>
			<?php echo wesponsive_icon( 'arrow', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	</div>
	<?php
	$ws_projects = wesponsive_work_of_service( $service['slug'] );
	if ( $ws_projects ) :
		?>
		<div class="ws-wrap ws-sv__work">
			<h3 class="ws-h3"><?php esc_html_e( 'Projects', 'wesponsive' ); ?></h3>
			<ul>
				<?php foreach ( $ws_projects as $ws_project ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( $ws_project ) ); ?>"><?php echo esc_html( get_the_title( $ws_project ) ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
</section>
<?php endforeach; ?>
</div>

<section class="ws-track" aria-labelledby="process-title">
	<div class="ws-wrap">
		<h2 id="process-title" class="ws-h2"><?php esc_html_e( 'How a project runs', 'wesponsive' ); ?></h2>
		<ol class="ws-track__list" data-stagger>
			<?php foreach ( $steps as $step ) : ?>
				<li data-reveal="rise">
					<?php echo wesponsive_star(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
					<h3 class="ws-h3"><?php echo esc_html( $step[0] ); ?></h3>
					<p><?php echo esc_html( $step[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta',
	null,
	array(
		'title' => __( 'Ready to start your project?', 'wesponsive' ),
	)
);

// Marks the current chapter in the sticky index.
wp_enqueue_script( 'wesponsive-services', get_template_directory_uri() . '/assets/js/services.js', array(), filemtime( get_template_directory() . '/assets/js/services.js' ), true );

get_footer();
