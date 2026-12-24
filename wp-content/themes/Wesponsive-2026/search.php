<?php
/**
 * Search: the query itself, set huge in the frame and editable, then the results.
 *
 * @package Wesponsive
 */

get_header();

global $wp_query;

$ws_query = trim( get_search_query( false ) );
$ws_found = (int) $wp_query->found_posts;
?>

<header class="ws-pagehead ws-find">
	<div class="ws-wrap">
		<?php get_template_part( 'template-parts/breadcrumbs', null, array( 'items' => array( array( __( 'Search', 'wesponsive' ), '' ) ) ) ); ?>
		<form class="ws-find__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="ws-frame ws-find__frame">
				<?php wesponsive_stars(); ?>
				<label class="screen-reader-text" for="ws-find-field"><?php esc_html_e( 'Search this site', 'wesponsive' ); ?></label>
				<input id="ws-find-field" class="ws-find__field" type="search" name="s" value="<?php echo esc_attr( $ws_query ); ?>" placeholder="<?php esc_attr_e( 'Search', 'wesponsive' ); ?>" autocomplete="off" enterkeyhint="search">
			</div>
			<button class="ws-find__submit" type="submit">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 24h44M25 3l21 21-21 21"/></svg>
				<span><?php esc_html_e( 'Search', 'wesponsive' ); ?></span>
			</button>
		</form>
		<h1 class="ws-find__count">
			<?php
			if ( '' === $ws_query ) {
				esc_html_e( 'Search insights, work and pages', 'wesponsive' );
			} else {
				printf(
					/* translators: 1: number of results, 2: search query. */
					esc_html( _n( '%1$s result for “%2$s”', '%1$s results for “%2$s”', $ws_found, 'wesponsive' ) ),
					esc_html( number_format_i18n( $ws_found ) ),
					esc_html( $ws_query )
				);
			}
			?>
		</h1>
	</div>
</header>

<section class="ws-section ws-insights" aria-label="<?php esc_attr_e( 'Search results', 'wesponsive' ); ?>">
	<div class="ws-wrap">
		<?php if ( have_posts() ) : ?>
			<ol class="ws-rows" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>
			</ol>
			<?php wesponsive_posts_pagination( __( 'Search results pages', 'wesponsive' ) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );

get_footer();
