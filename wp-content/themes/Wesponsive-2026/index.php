<?php
/**
 * Fallback template: any listing no more specific template handles
 * renders as an Insights listing.
 *
 * @package Wesponsive
 */

get_header();

get_template_part( 'template-parts/content', 'insights', array(
	'featured' => is_home(),
	'filter'   => is_home() || is_archive(),
) );

get_template_part( 'template-parts/cta' );

get_footer();
