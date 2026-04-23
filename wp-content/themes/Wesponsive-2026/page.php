<?php
/**
 * Default page template (fallback for pages without a Template Name).
 *
 * @package Wesponsive
 */

get_header();
?>

<article class="ws-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_title( '<h1>', '</h1>' );
		the_content();
	endwhile;
	?>
</article>

<?php get_footer();
