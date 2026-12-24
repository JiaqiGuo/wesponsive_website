<?php
/**
 * Single case study — title on night, full-width cover, facts, the story, the next project.
 *
 * @package Wesponsive
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ws_meta = array();
	foreach ( array( 'kind', 'client', 'year', 'url', 'app_store', 'platform', 'credits' ) as $ws_key ) {
		$ws_meta[ $ws_key ] = (string) get_post_meta( get_the_ID(), 'ws_case_' . $ws_key, true );
	}
	$ws_own = 'Wesponsive product' === $ws_meta['client'];

	// Label => lines. Empty ones are left out; a client named like the project says nothing new.
	$ws_facts = array_filter( array(
		__( 'Project', 'wesponsive' )    => array_filter( array( $ws_meta['kind'], $ws_own ? __( 'Our own product', 'wesponsive' ) : '' ) ),
		__( 'Client', 'wesponsive' )     => $ws_own || get_the_title() === $ws_meta['client'] ? array() : array_filter( array( $ws_meta['client'] ) ),
		__( 'Year', 'wesponsive' )       => array_filter( array( $ws_meta['year'] ) ),
		__( 'Services', 'wesponsive' )   => wesponsive_work_terms(),
		__( 'Platform', 'wesponsive' )   => array_filter( array_map( 'trim', explode( "\n", $ws_meta['platform'] ) ) ),
		__( 'Credits', 'wesponsive' )    => array_filter( array_map( 'trim', explode( "\n", $ws_meta['credits'] ) ) ),
	) );
	?>

	<article <?php post_class( 'ws-case' ); ?>>
		<header class="ws-case__head ws-night">
			<div class="ws-wrap">
				<?php
				get_template_part( 'template-parts/breadcrumbs', null, array(
					'items' => array(
						array( __( 'Work', 'wesponsive' ), wesponsive_work_url() ),
						array( get_the_title(), '' ),
					),
				) );
				?>
				<h1 class="ws-h1 ws-case__title" data-reveal="lines"><?php the_title(); ?></h1>
				<div class="ws-case__intro">
					<?php if ( has_excerpt() ) : ?>
						<p class="ws-lead ws-case__lead" data-reveal="rise"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
					<?php if ( $ws_meta['url'] || $ws_meta['app_store'] ) : ?>
						<div class="ws-case__links">
							<?php
							foreach ( array(
								array( $ws_meta['url'], 'ws-btn--primary', __( 'Visit site', 'wesponsive' ) ),
								array( $ws_meta['app_store'], 'ws-btn--light', __( 'App Store', 'wesponsive' ) ),
							) as $ws_link ) :
								if ( ! $ws_link[0] ) {
									continue;
								}
								?>
								<a class="ws-btn <?php echo esc_attr( $ws_link[1] ); ?>" href="<?php echo esc_url( $ws_link[0] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $ws_link[2] ); ?>
									<?php echo wesponsive_icon( 'external', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'wesponsive' ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<?php
		wesponsive_work_cover( array(
			'class' => 'ws-case__cover',
			'eager' => true,
			'alt'   => (string) get_post_meta( (int) get_post_thumbnail_id(), '_wp_attachment_image_alt', true ),
		) );
		?>

		<div class="ws-wrap">
			<?php if ( $ws_facts ) : ?>
				<dl class="ws-case__facts">
					<?php foreach ( $ws_facts as $ws_label => $ws_lines ) : ?>
						<div>
							<dt class="ws-meta"><?php echo esc_html( $ws_label ); ?></dt>
							<?php foreach ( $ws_lines as $ws_line ) : ?>
								<dd>
									<?php if ( $ws_line instanceof WP_Term ) : ?>
										<a href="<?php echo esc_url( get_term_link( $ws_line ) ); ?>"><?php echo esc_html( $ws_line->name ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $ws_line ); ?>
									<?php endif; ?>
								</dd>
							<?php endforeach; ?>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<div class="ws-prose ws-case__content">
				<?php the_content(); ?>
			</div>
		</div>

		<?php
		$ws_next = wesponsive_work_next();
		if ( $ws_next ) :
			$GLOBALS['post'] = $ws_next; // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- reset below.
			setup_postdata( $ws_next );
			?>
			<nav class="ws-case-next" aria-label="<?php esc_attr_e( 'More case studies', 'wesponsive' ); ?>">
				<a href="<?php the_permalink(); ?>">
					<span class="ws-case-next__text">
						<span class="ws-meta"><?php esc_html_e( 'Next project', 'wesponsive' ); ?></span>
						<span class="ws-case-next__title"><?php the_title(); ?></span>
						<span class="ws-case-next__kind"><?php echo esc_html( wesponsive_work_kind() ); ?></span>
						<?php echo wesponsive_work_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
					</span>
					<?php wesponsive_work_cover( array( 'class' => 'ws-case-next__cover', 'sizes' => '(max-width: 860px) 100vw, 60vw' ) ); ?>
				</a>
			</nav>
			<?php
			wp_reset_postdata();
		endif;
		?>
	</article>

	<?php
endwhile;

get_template_part( 'template-parts/cta' );
get_footer();
