<?php
/**
 * Home section: the latest insights as a ruled index beside one cover, which
 * changes to the article being pointed at. Prints nothing when there are no posts.
 *
 * Optional $args: 'count' (default 3, the most the covers support).
 *
 * @package Wesponsive
 */

$ws_count = isset( $args['count'] ) ? min( 3, max( 1, (int) $args['count'] ) ) : 3;

$ws_latest = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $ws_count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );

if ( ! $ws_latest->have_posts() ) {
	return;
}
?>
<section class="ws-section ws-latest" aria-labelledby="ws-latest-title">
	<div class="ws-wrap">
		<div class="ws-head">
			<h2 id="ws-latest-title" class="ws-h2"><?php esc_html_e( 'Insights', 'wesponsive' ); ?></h2>
			<a class="ws-link" href="<?php echo esc_url( wesponsive_insights_url() ); ?>"><?php esc_html_e( 'All insights', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
		<div class="ws-latest__grid">
			<div class="ws-latest__covers" data-reveal="wipe" aria-hidden="true">
				<?php
				while ( $ws_latest->have_posts() ) :
					$ws_latest->the_post();
					wesponsive_post_cover( '', '(max-width: 860px) 100vw, (max-width: 1384px) 41vw, 536px' );
				endwhile;
				$ws_latest->rewind_posts();
				?>
			</div>
			<ul class="ws-rows" role="list" data-stagger>
				<?php
				while ( $ws_latest->have_posts() ) :
					$ws_latest->the_post();
					get_template_part( 'template-parts/post-card', null, array( 'cover' => false ) );
				endwhile;
				wp_reset_postdata();
				?>
			</ul>
		</div>
	</div>
</section>
