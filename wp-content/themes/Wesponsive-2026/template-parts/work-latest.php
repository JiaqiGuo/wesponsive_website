<?php
/**
 * Home section: every project as a large index of names, beside a cover that
 * stays on screen and wipes to the project being read, pointed at or focused
 * (assets/js/motion.js, data-index-stage). On phones, and without JS, each
 * project shows its own cover instead. Prints nothing when there are no cases.
 *
 * @package Wesponsive
 */

if ( ! post_type_exists( 'ws_case' ) ) {
	return;
}

$ws_cases = new WP_Query( array(
	'post_type'      => 'ws_case',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'orderby'        => wesponsive_work_orderby(),
	'no_found_rows'  => true,
) );

if ( ! $ws_cases->have_posts() ) {
	return;
}
?>
<section class="ws-section ws-work-latest" aria-labelledby="ws-work-latest-title">
	<div class="ws-wrap">
		<div class="ws-head">
			<h2 id="ws-work-latest-title" class="ws-h2"><?php esc_html_e( 'Selected work', 'wesponsive' ); ?></h2>
			<a class="ws-link" href="<?php echo esc_url( wesponsive_work_url() ); ?>"><?php esc_html_e( 'All work', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
		<div class="ws-windex" data-index>
			<ul class="ws-windex__list" role="list">
				<?php
				while ( $ws_cases->have_posts() ) :
					$ws_cases->the_post();
					?>
					<li data-index-row>
						<a href="<?php the_permalink(); ?>">
							<?php wesponsive_work_cover( array( 'class' => 'ws-windex__inline', 'sizes' => 0 === $ws_cases->current_post % 3 ? '(max-width: 860px) 100vw, 560px' : '(max-width: 860px) 50vw, 560px' ) ); ?>
							<h3 class="ws-windex__title"><?php the_title(); ?></h3>
							<span class="ws-windex__kind"><?php echo esc_html( wesponsive_work_kind() ); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<div class="ws-windex__stage" aria-hidden="true" data-index-stage>
				<div class="ws-windex__frame" data-reveal="wipe">
					<?php
					$ws_cases->rewind_posts();
					while ( $ws_cases->have_posts() ) :
						$ws_cases->the_post();
						?>
						<a class="ws-windex__layer<?php echo 0 === $ws_cases->current_post ? ' is-on' : ''; ?>" href="<?php the_permalink(); ?>" tabindex="-1">
							<?php wesponsive_work_cover( array( 'class' => 'ws-windex__cover', 'sizes' => '(max-width: 1440px) 60vw, 1100px' ) ); ?>
						</a>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				</div>
			</div>
		</div>
	</div>
</section>
