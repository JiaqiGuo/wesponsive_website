<?php
/**
 * One post in a listing. Uses the current post in the loop.
 *
 * Optional $args:
 *   'level'    — heading level for the title, 2 or 3 (default 3).
 *   'featured' — bool, the newest post: a wide cover with the title set into its corner.
 *                Otherwise an <li> row for a .ws-rows list.
 *   'cover'    — bool, show the row's cover at the right edge (default true).
 *   'search'   — bool, a search result: name the content type and show the excerpt.
 *
 * The whole block is one link (the title's link is stretched over it).
 *
 * @package Wesponsive
 */

$ws_level    = ( isset( $args['level'] ) && 2 === (int) $args['level'] ) ? 2 : 3;
$ws_featured = ! empty( $args['featured'] );
$ws_search   = ! empty( $args['search'] );
$ws_cover    = ! isset( $args['cover'] ) || $args['cover'];
$ws_is_post  = 'post' === get_post_type();
$ws_cat      = $ws_is_post ? wesponsive_primary_category() : null;
$ws_label    = $ws_cat ? $ws_cat->name : '';

if ( $ws_search ) {
	$ws_type_obj = get_post_type_object( get_post_type() );
	$ws_label    = $ws_is_post ? __( 'Insight', 'wesponsive' ) : ( $ws_type_obj ? $ws_type_obj->labels->singular_name : '' );
}

// Untitled posts still need a name to click on.
$ws_title = get_the_title() ? get_the_title() : get_the_date();
$ws_link  = sprintf(
	'<h%1$d class="%2$s__title"><a href="%3$s" rel="bookmark">%4$s</a></h%1$d>',
	$ws_level,
	$ws_featured ? 'ws-feature' : 'ws-row',
	esc_url( get_permalink() ),
	wp_kses_post( preg_replace( '/\b\w{1,8}-\w{1,8}\b/u', '<span class="ws-nobr">$0</span>', $ws_title ) ) // Short compounds stay on one line.
);

$ws_excerpt = $ws_featured || $ws_search ? wp_strip_all_tags( get_the_excerpt() ) : '';

if ( $ws_featured ) :
	?>
	<article id="post-<?php the_ID(); ?>" class="ws-feature">
		<div class="ws-feature__stage">
			<?php wesponsive_post_cover( 'ws-feature__media', '(max-width: 1384px) 100vw, 1320px', 'wipe' ); ?>
			<div class="ws-feature__notch"><?php echo $ws_link; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?></div>
		</div>
		<div class="ws-feature__foot">
			<p class="ws-meta ws-feature__meta">
				<?php if ( $ws_label ) : ?>
					<span><?php echo esc_html( $ws_label ); ?></span>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span><?php echo esc_html( wesponsive_reading_time() ); ?></span>
			</p>
			<?php if ( $ws_excerpt ) : ?>
				<p class="ws-lead ws-feature__excerpt"><?php echo esc_html( $ws_excerpt ); ?></p>
			<?php endif; ?>
			<svg class="ws-feature__arrow" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 42 42 6M12 6h30v30"/></svg>
		</div>
	</article>
<?php else : ?>
	<li id="post-<?php the_ID(); ?>" class="ws-row<?php echo $ws_cover ? ' ws-row--cover' : ''; ?>" data-reveal="rise">
		<p class="ws-meta ws-row__meta">
			<?php if ( $ws_label ) : ?>
				<span><?php echo esc_html( $ws_label ); ?></span>
			<?php endif; ?>
			<?php if ( $ws_is_post ) : ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php endif; ?>
		</p>
		<div class="ws-row__body">
			<?php echo $ws_link; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>
			<?php if ( $ws_excerpt ) : ?>
				<p class="ws-row__excerpt"><?php echo esc_html( $ws_excerpt ); ?></p>
			<?php endif; ?>
		</div>
		<?php
		if ( $ws_cover ) {
			wesponsive_post_cover( 'ws-row__media', '(max-width: 860px) 96px, 312px' );
		}
		?>
	</li>
	<?php
endif;
