<?php
/**
 * Insights — the posts page (Settings → Reading → Posts page).
 * Newest post as the feature on page 1, then rows.
 *
 * @package Wesponsive
 */

get_header();

get_template_part( 'template-parts/content', 'insights', array( 'featured' => true ) );

get_template_part( 'template-parts/cta' );

get_footer();
