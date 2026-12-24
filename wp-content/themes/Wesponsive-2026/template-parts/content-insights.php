<?php
/**
 * Insights listing, shared by home.php (the posts page), archive.php and index.php:
 * page head, topics, optional feature, rows, numbered pagination.
 * Runs the main query.
 *
 * Optional $args:
 *   'crumbs'   — breadcrumb items after Home (default: Insights).
 *   'title'    — page title (default "Insights").
 *   'lead'     — lead sentence.
 *   'featured' — bool, show the newest post as the feature on page 1.
 *   'filter'   — bool, show the topics (default true).
 *
 * @package Wesponsive
 */

$ws_title    = isset( $args['title'] ) ? $args['title'] : __( 'Insights', 'wesponsive' );
$ws_lead     = isset( $args['lead'] ) ? $args['lead'] : __( 'Notes on building and running websites and apps.', 'wesponsive' );
$ws_crumbs   = isset( $args['crumbs'] ) ? $args['crumbs'] : array( array( __( 'Insights', 'wesponsive' ), '' ) );
$ws_featured = ! empty( $args['featured'] ) && ! is_paged();
$ws_filter   = isset( $args['filter'] ) ? (bool) $args['filter'] : true;

get_template_part( 'template-parts/pagehead', null, array(
	'title'  => $ws_title,
	'lead'   => $ws_lead,
	'crumbs' => $ws_crumbs,
	'chrome' => $ws_featured && have_posts() ? '' : 'wave2', // the feature brings its own
	'seed'   => is_category() || is_tag() ? get_queried_object_id() : 2,
) );

$ws_cats = $ws_filter ? get_categories( array( 'hide_empty' => true ) ) : array();
?>

<section class="ws-section ws-insights" aria-label="<?php esc_attr_e( 'Articles', 'wesponsive' ); ?>">
	<div class="ws-wrap">
		<?php if ( $ws_cats ) : ?>
			<nav class="ws-tabs" aria-label="<?php esc_attr_e( 'Insight categories', 'wesponsive' ); ?>">
				<ul>
					<li><a href="<?php echo esc_url( wesponsive_insights_url() ); ?>"<?php echo wesponsive_current( is_home() ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'All', 'wesponsive' ); ?> <span class="ws-meta"><?php echo esc_html( number_format_i18n( wp_count_posts()->publish ) ); ?></span></a></li>
					<?php foreach ( $ws_cats as $ws_cat ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $ws_cat ) ); ?>"<?php echo wesponsive_current( is_category( $ws_cat->term_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $ws_cat->name ); ?> <span class="ws-meta"><?php echo esc_html( number_format_i18n( $ws_cat->count ) ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php
		if ( have_posts() ) :
			if ( $ws_featured ) {
				the_post();
				get_template_part( 'template-parts/post-card', null, array(
					'level'    => 2,
					'featured' => true,
				) );
			}

			if ( have_posts() ) :
				?>
				<ul class="ws-rows" role="list">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/post-card', null, array( 'level' => 2 ) );
					endwhile;
					?>
				</ul>
				<?php
			endif;

			wesponsive_posts_pagination( __( 'Insights pages', 'wesponsive' ) );
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
		?>
	</div>
</section>
