<?php
/**
 * Archives. Category, tag, author and date archives are Insights views:
 * the same topics and rows as the posts page, under their own title.
 * Anything else (e.g. a custom taxonomy without its own template) gets its own title.
 *
 * @package Wesponsive
 */

get_header();

$ws_insights_url = wesponsive_insights_url();

if ( is_category() || is_tag() || is_author() || is_date() ) {
	add_filter( 'get_the_archive_title_prefix', '__return_empty_string' ); // "December 2026", not "Month: December 2026".
	$ws_label = trim( wp_strip_all_tags( get_the_archive_title() ) );
	$ws_label = $ws_label ? $ws_label : get_bloginfo( 'name' ); // authors without a display name
	$ws_desc  = is_category() || is_tag() ? wp_strip_all_tags( term_description() ) : '';

	get_template_part( 'template-parts/content', 'insights', array(
		'title'  => $ws_label,
		'crumbs' => array(
			array( __( 'Insights', 'wesponsive' ), $ws_insights_url ),
			array( $ws_label, '' ),
		),
		'lead'   => $ws_desc ? $ws_desc : __( 'Notes on building and running websites and apps.', 'wesponsive' ),
	) );
} else {
	$ws_label = wp_strip_all_tags( get_the_archive_title() );

	get_template_part( 'template-parts/content', 'insights', array(
		'title'  => $ws_label,
		'lead'   => wp_strip_all_tags( get_the_archive_description() ),
		'crumbs' => array( array( $ws_label, '' ) ),
		'filter' => false,
	) );
}

get_template_part( 'template-parts/cta' );

get_footer();
