<?php
/**
 * Single insight (post): title in the frame, wide cover with the lead set into
 * its corner, body at a reading measure beside a rail of facts, comments when
 * there are any, related insights, closing CTA.
 *
 * @package Wesponsive
 */

get_header();

while ( have_posts() ) :
	the_post();

	$ws_post_id = get_the_ID();
	$ws_cat     = wesponsive_primary_category();
	$ws_crumbs  = array( array( __( 'Insights', 'wesponsive' ), wesponsive_insights_url() ) );
	if ( $ws_cat ) {
		$ws_crumbs[] = array( $ws_cat->name, get_category_link( $ws_cat ) );
	}
	$ws_crumbs[] = array( wp_trim_words( wp_strip_all_tags( get_the_title() ), 8, '&hellip;' ), '' );

	// An author without a display name of their own would show their login: sign as the studio instead.
	$ws_author  = get_the_author() && get_the_author() !== get_the_author_meta( 'user_login' ) ? get_the_author() : get_bloginfo( 'name' );
	$ws_tags    = get_the_tags();
	$ws_caption = has_post_thumbnail() && ! post_password_required() ? get_the_post_thumbnail_caption() : '';
	$ws_long    = mb_strlen( wp_strip_all_tags( get_the_title() ) ) > 60;
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ws-article' ); ?>>
		<header class="ws-pagehead ws-article__head">
			<div class="ws-wrap">
				<?php get_template_part( 'template-parts/breadcrumbs', null, array( 'items' => $ws_crumbs ) ); ?>

				<div class="ws-frame ws-article__frame">
					<?php wesponsive_stars(); ?>
					<h1 class="ws-article__title<?php echo $ws_long ? ' ws-article__title--long' : ''; ?>" data-reveal="lines"><?php echo wp_kses_post( preg_replace( '/\b\w{1,8}-\w{1,8}\b/u', '<span class="ws-nobr">$0</span>', get_the_title() ) ); // Short compounds stay on one line. ?></h1>
				</div>

				<div class="ws-article__stage">
					<?php wesponsive_post_cover( 'ws-article__media', '(max-width: 1384px) 100vw, 1320px', 'wipe' ); ?>
					<?php if ( has_excerpt() ) : ?>
						<p class="ws-article__lead"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $ws_caption ) : ?>
					<p class="ws-meta ws-article__caption"><?php echo esc_html( $ws_caption ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="ws-wrap ws-article__main">
			<div class="ws-article__rail">
				<dl>
					<div>
						<dt class="ws-meta"><?php esc_html_e( 'Published', 'wesponsive' ); ?></dt>
						<dd><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></dd>
					</div>
					<div>
						<dt class="ws-meta"><?php esc_html_e( 'By', 'wesponsive' ); ?></dt>
						<dd><?php echo esc_html( $ws_author ); ?></dd>
					</div>
					<div>
						<dt class="ws-meta"><?php esc_html_e( 'Length', 'wesponsive' ); ?></dt>
						<dd><?php echo esc_html( wesponsive_reading_time( $ws_post_id ) ); ?></dd>
					</div>
					<?php if ( $ws_tags ) : ?>
						<div>
							<dt class="ws-meta"><?php esc_html_e( 'Tags', 'wesponsive' ); ?></dt>
							<dd class="ws-article__tags">
								<?php foreach ( $ws_tags as $ws_tag ) : ?>
									<a href="<?php echo esc_url( get_tag_link( $ws_tag ) ); ?>" rel="tag"><?php echo esc_html( $ws_tag->name ); ?></a>
								<?php endforeach; ?>
							</dd>
						</div>
					<?php endif; ?>
				</dl>
			</div>

			<div class="ws-article__body">
				<div data-progress>
					<div class="ws-article__progress" aria-hidden="true"></div>
					<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
				</div>
				<?php
				if ( get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>
	</article>

	<?php
	$ws_related = wesponsive_related_posts( $ws_post_id, 3 );
	if ( $ws_related ) :
		?>
		<section class="ws-section ws-related" aria-labelledby="ws-related-title">
			<div class="ws-wrap">
				<div class="ws-head">
					<h2 id="ws-related-title" class="ws-h2"><?php esc_html_e( 'Read next', 'wesponsive' ); ?></h2>
					<a class="ws-link" href="<?php echo esc_url( wesponsive_insights_url() ); ?>"><?php esc_html_e( 'All insights', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				</div>
				<ul class="ws-rows" role="list" data-stagger>
					<?php
					global $post;
					foreach ( $ws_related as $post ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride
						setup_postdata( $post );
						get_template_part( 'template-parts/post-card' );
					endforeach;
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_template_part( 'template-parts/cta' );

get_footer();
