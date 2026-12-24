<?php
/**
 * Insights (blog) helpers: covers, pagination, reading time, related posts, excerpt length.
 *
 * @package Wesponsive
 */

/**
 * Estimated reading time for a post, e.g. "4 min read".
 *
 * @param int|WP_Post|null $post_id Post ID or object. Defaults to the current post.
 * @return string Translated label.
 */
function wesponsive_reading_time( $post_id = null ) {
	$post    = get_post( $post_id );
	$words   = $post ? str_word_count( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) ) : 0;
	$minutes = max( 1, (int) ceil( $words / 220 ) );

	/* translators: %d: number of minutes. */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'wesponsive' ), $minutes );
}

/**
 * Posts related to $post_id: same category first, then the latest posts to fill up.
 *
 * @param int $post_id Current post ID.
 * @param int $count   How many posts to return.
 * @return WP_Post[]
 */
function wesponsive_related_posts( $post_id, $count = 3 ) {
	$post_id = (int) $post_id;
	$count   = max( 1, (int) $count );
	$base    = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);

	$related = array();
	$cats    = wp_get_post_categories( $post_id );
	if ( $cats ) {
		$related = get_posts( array_merge( $base, array(
			'category__in'   => $cats,
			'post__not_in'   => array( $post_id ),
			'posts_per_page' => $count,
		) ) );
	}

	if ( count( $related ) < $count ) {
		$exclude = array_merge( array( $post_id ), wp_list_pluck( $related, 'ID' ) );
		$related = array_merge( $related, get_posts( array_merge( $base, array(
			'post__not_in'   => $exclude,
			'posts_per_page' => $count - count( $related ),
		) ) ) );
	}

	return $related;
}

/**
 * The post's primary category (the first one), or null.
 *
 * @param int|WP_Post|null $post_id Post ID or object.
 * @return WP_Term|null
 */
function wesponsive_primary_category( $post_id = null ) {
	$cats = get_the_category( $post_id );
	return $cats ? $cats[0] : null;
}

/**
 * A post's cover: its featured image, or live chrome that is always the same for that post.
 * Decorative: the title next to it carries the meaning. The first cover of a page loads
 * at once, except on the home page, where the covers come last.
 *
 * @param string $class  Extra class for the wrapper.
 * @param string $sizes  The image's sizes attribute.
 * @param string $reveal data-reveal value; empty for none.
 */
function wesponsive_post_cover( $class = '', $sizes = '100vw', $reveal = '' ) {
	static $first = true;
	$post_id = get_the_ID();
	$eager   = $first && ! is_front_page();
	$first   = false;
	?>
	<div class="ws-media <?php echo esc_attr( $class ); ?>"<?php echo $reveal ? ' data-reveal="' . esc_attr( $reveal ) . '"' : ''; ?>>
		<?php
		if ( has_post_thumbnail() && ! post_password_required() ) {
			the_post_thumbnail( 'full', array( 'alt' => '', 'sizes' => $sizes ) + ( $eager ? array( 'loading' => false, 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' ) ) );
		} else {
			printf( '<canvas data-chrome="%s" data-seed="%d" aria-hidden="true"></canvas>', $post_id % 2 ? 'wave2' : 'wave', (int) $post_id );
		}
		?>
	</div>
	<?php
}

/** Numbered pagination for the main query. */
function wesponsive_posts_pagination( $label ) {
	the_posts_pagination( array(
		'mid_size'           => 1,
		'prev_text'          => wesponsive_icon( 'arrow', 24 ) . '<span>' . esc_html__( 'Previous', 'wesponsive' ) . '</span>',
		'next_text'          => '<span>' . esc_html__( 'Next', 'wesponsive' ) . '</span>' . wesponsive_icon( 'arrow', 24 ),
		'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'wesponsive' ) . ' </span>',
		'screen_reader_text' => $label,
		'aria_label'         => $label,
		'class'              => 'ws-pages',
	) );
}

/** Excerpts: about 28 words, closed with an ellipsis. */
function wesponsive_excerpt_length( $length ) {
	return is_admin() ? $length : 28;
}
add_filter( 'excerpt_length', 'wesponsive_excerpt_length', 999 );

function wesponsive_excerpt_more( $more ) {
	return is_admin() ? $more : '&hellip;';
}
add_filter( 'excerpt_more', 'wesponsive_excerpt_more' );

/**
 * Hand-written excerpts are trimmed to the same length so cards line up.
 */
function wesponsive_trim_manual_excerpt( $excerpt, $post ) {
	if ( is_admin() || ! has_excerpt( $post ) ) {
		return $excerpt;
	}
	return wp_trim_words( $excerpt, 28, '&hellip;' );
}
add_filter( 'get_the_excerpt', 'wesponsive_trim_manual_excerpt', 10, 2 );

/**
 * Images inside an entry: WordPress assumes every picture fills the window, so tell the
 * browser how wide it really stands (insights.css, work.css). Upright pictures, such as
 * phone screens, get a class that keeps them narrow in articles.
 */
function wesponsive_content_image( $html, $block ) {
	$meta = empty( $block['attrs']['id'] ) ? false : wp_get_attachment_metadata( $block['attrs']['id'] );
	if ( ! $meta || empty( $meta['width'] ) || empty( $meta['height'] ) || ! is_singular( array( 'post', 'ws_case' ) ) ) {
		return $html;
	}
	$upright = $meta['height'] > $meta['width'];
	$sizes   = is_singular( 'ws_case' ) ? '(max-width: 1384px) 100vw, 1320px' : '(max-width: 860px) 100vw, (max-width: 1384px) 75vw, 984px';
	if ( $upright && is_singular( 'post' ) ) {
		$sizes = '(max-width: 480px) 100vw, 416px';
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $upright && $tags->next_tag( 'figure' ) ) {
		$tags->add_class( 'is-upright' );
	}
	if ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'sizes', $sizes );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', 'wesponsive_content_image', 10, 2 );

/** Pictures side by side: half the screen on phones, half the text's columns otherwise. */
function wesponsive_content_columns( $html ) {
	if ( ! is_singular( array( 'post', 'ws_case' ) ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'img' ) ) {
		$tags->set_attribute( 'sizes', '(max-width: 860px) 50vw, (max-width: 1384px) 33vw, 480px' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/columns', 'wesponsive_content_columns' );
