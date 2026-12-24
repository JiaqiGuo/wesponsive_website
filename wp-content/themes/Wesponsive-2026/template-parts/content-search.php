<?php
/**
 * One search result: a row that names its content type and shows the excerpt.
 *
 * @package Wesponsive
 */

get_template_part( 'template-parts/post-card', null, array(
	'level'  => 2,
	'search' => true,
) );
