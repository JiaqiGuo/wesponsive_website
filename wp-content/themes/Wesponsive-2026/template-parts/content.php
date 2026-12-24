<?php
/**
 * Template part for a post.
 *
 * Singular views: the post body as prose (the template owns the page head).
 * Listings: the post as a row (see template-parts/post-card.php).
 *
 * @package Wesponsive
 */

if ( is_singular() ) : ?>
	<div class="ws-prose">
		<?php
		the_content();
		wp_link_pages( array(
			'before' => '<p class="ws-meta">' . esc_html__( 'Pages:', 'wesponsive' ),
			'after'  => '</p>',
		) );
		?>
	</div>
<?php else :
	get_template_part( 'template-parts/post-card', null, array( 'level' => 2 ) );
endif;
