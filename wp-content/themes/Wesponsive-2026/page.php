<?php
/**
 * Default page template (fallback for pages without their own template):
 * page header with breadcrumbs and a chrome cover, then the content in a reading
 * column on the hero's grid, with the date it was last updated beside it.
 *
 * @package Wesponsive
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Breadcrumbs: parent pages (outermost first), then this page.
	$crumbs = array();
	foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
		$crumbs[] = array( get_the_title( $ancestor_id ), get_permalink( $ancestor_id ) );
	}
	$crumbs[] = array( get_the_title(), '' );

	get_template_part(
		'template-parts/pagehead',
		null,
		array(
			'title'  => get_the_title(),
			'lead'   => has_excerpt() ? get_the_excerpt() : '',
			'crumbs' => $crumbs,
			'chrome' => 'wave2',
			'seed'   => get_the_ID(),
		)
	);
	?>

	<section class="ws-page">
		<div class="ws-wrap ws-page__grid">
			<p class="ws-meta ws-page__date"><?php
				/* translators: %s: date the page was last changed. */
				echo esc_html( sprintf( __( 'Updated %s', 'wesponsive' ), get_the_modified_date() ) );
			?></p>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'ws-prose ws-page__body' ); ?>>
				<?php
				if ( has_post_thumbnail() && ! post_password_required() ) {
					the_post_thumbnail( 'large' );
				}

				the_content();

				wp_link_pages(
					array(
						'before' => '<p class="ws-meta">' . esc_html__( 'Pages:', 'wesponsive' ) . ' ',
						'after'  => '</p>',
					)
				);
				?>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) :
				?>
				<div class="ws-page__comments">
					<?php comments_template(); ?>
				</div>
				<?php
			endif;
			?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/cta' );

get_footer();
