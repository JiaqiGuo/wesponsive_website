<?php
/**
 * Work archive (/work/) and service filter (/work/service/{slug}/).
 *
 * @package Wesponsive
 */

get_header();

$ws_current_term = is_tax( 'ws_service' ) ? get_queried_object() : null;

$ws_crumbs = $ws_current_term
	? array(
		array( __( 'Work', 'wesponsive' ), wesponsive_work_url() ),
		array( $ws_current_term->name, '' ),
	)
	: array(
		array( __( 'Work', 'wesponsive' ), '' ),
	);

$ws_services = array_column( wesponsive_services(), null, 'slug' );
$ws_service  = $ws_current_term && isset( $ws_services[ $ws_current_term->slug ] ) ? $ws_services[ $ws_current_term->slug ] : null;

get_template_part( 'template-parts/pagehead', null, array(
	'title'  => $ws_current_term
		/* translators: %s: service name, e.g. "Web development". */
		? sprintf( __( '%s work', 'wesponsive' ), $ws_current_term->name )
		: __( 'Selected work', 'wesponsive' ),
	'lead'   => $ws_service ? $ws_service['summary'] : __( 'Websites and apps we have built, some of them products of our own.', 'wesponsive' ),
	'crumbs' => $ws_crumbs,
) );

$ws_filter_terms = get_terms( array(
	'taxonomy'   => 'ws_service',
	'hide_empty' => true,
	'slug'       => array( 'web-development', 'app-development', 'web-hosting' ),
	'orderby'    => 'slug__in',
) );
?>

<section class="ws-work" aria-label="<?php esc_attr_e( 'Case studies', 'wesponsive' ); ?>">
	<div class="ws-wrap">
		<?php if ( $ws_filter_terms && ! is_wp_error( $ws_filter_terms ) ) : ?>
			<nav class="ws-tabs" aria-label="<?php esc_attr_e( 'Filter by service', 'wesponsive' ); ?>">
				<ul>
					<li><a href="<?php echo esc_url( wesponsive_work_url() ); ?>"<?php echo wesponsive_current( ! $ws_current_term ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php esc_html_e( 'All', 'wesponsive' ); ?> <span class="ws-meta"><?php echo esc_html( number_format_i18n( wp_count_posts( 'ws_case' )->publish ) ); ?></span></a></li>
					<?php foreach ( $ws_filter_terms as $ws_term ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $ws_term ) ); ?>"<?php echo wesponsive_current( $ws_current_term && (int) $ws_current_term->term_id === (int) $ws_term->term_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php echo esc_html( $ws_term->name ); ?> <span class="ws-meta"><?php echo esc_html( number_format_i18n( $ws_term->count ) ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="ws-work-grid">
				<?php
				// Chrome stands in for a missing cover.
				$ws_tones = array( 'night', 'light', 'cobalt' );
				while ( have_posts() ) :
					the_post();
					$ws_i = $wp_query->current_post;
					get_template_part( 'template-parts/work-card', null, array(
						'scene' => wesponsive_work_scene(),
						'tone'  => $ws_tones[ $ws_i % 3 ],
						'wide'  => in_array( $ws_i, array( 0, 5, 8 ), true ), // As in work.css.
						'eager' => 0 === $ws_i,
					) );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination( array(
				'mid_size'           => 1,
				'prev_text'          => wesponsive_icon( 'arrow', 16 ) . '<span>' . esc_html__( 'Previous', 'wesponsive' ) . '</span>',
				'next_text'          => '<span>' . esc_html__( 'Next', 'wesponsive' ) . '</span>' . wesponsive_icon( 'arrow', 16 ),
				'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'wesponsive' ) . ' </span>',
				'screen_reader_text' => __( 'Case study pagination', 'wesponsive' ),
				'aria_label'         => __( 'Case study pages', 'wesponsive' ),
				'class'              => 'ws-pages',
			) );
			?>
		<?php else : ?>
			<div class="ws-work-empty">
				<div class="ws-work-empty__copy">
					<h2 class="ws-h2"><?php esc_html_e( 'Nothing to show here yet. Yours could be the first.', 'wesponsive' ); ?></h2>
					<div class="ws-actions">
						<a class="ws-btn ws-btn--primary" href="<?php echo esc_url( home_url( '/contact/#quote' ) ); ?>"><?php esc_html_e( 'Start a project', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
						<a class="ws-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'See our services', 'wesponsive' ); ?></a>
					</div>
				</div>
				<div class="ws-media ws-work-empty__media" data-reveal="wipe"><canvas data-chrome="<?php echo esc_attr( $ws_service ? $ws_service['type'] : 'mark' ); ?>" data-tone="cobalt" aria-hidden="true"></canvas></div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/cta' );
get_footer();
