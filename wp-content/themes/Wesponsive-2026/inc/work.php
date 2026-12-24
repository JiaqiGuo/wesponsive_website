<?php
/**
 * Work — case studies (CPT `ws_case`) and services taxonomy (`ws_service`).
 *
 * @package Wesponsive
 */

/**
 * Default service terms: slug => label. Slugs match wesponsive_services().
 */
function wesponsive_work_default_terms() {
	return array(
		'web-development' => __( 'Web development', 'wesponsive' ),
		'app-development' => __( 'App development', 'wesponsive' ),
		'web-hosting'     => __( 'Web hosting', 'wesponsive' ),
	);
}

/**
 * Case study meta fields: key => array( label, input type ).
 * Fields of type "lines" hold one entry per line.
 */
function wesponsive_work_meta_fields() {
	return array(
		'ws_case_kind'      => array( __( 'What it is, e.g. “Restaurant website”', 'wesponsive' ), 'text' ),
		'ws_case_client'    => array( __( 'Client name (“Wesponsive product” for our own)', 'wesponsive' ), 'text' ),
		'ws_case_year'      => array( __( 'Year', 'wesponsive' ), 'number' ),
		'ws_case_url'       => array( __( 'Project URL', 'wesponsive' ), 'url' ),
		'ws_case_app_store' => array( __( 'App Store URL', 'wesponsive' ), 'url' ),
		'ws_case_platform'  => array( __( 'Platform (one per line)', 'wesponsive' ), 'lines' ),
		'ws_case_credits'   => array( __( 'Credits (one per line)', 'wesponsive' ), 'lines' ),
		'ws_case_color'     => array( __( 'Cover background colour', 'wesponsive' ), 'color' ),
	);
}

/**
 * Clean one meta value according to its field type.
 */
function wesponsive_work_sanitize_meta( $value, $type ) {
	$value = trim( (string) $value );
	switch ( $type ) {
		case 'url':
			return esc_url_raw( $value );
		case 'number':
			return preg_match( '/^\d{4}$/', $value ) ? $value : '';
		case 'lines':
			return sanitize_textarea_field( $value );
		case 'color':
			return (string) sanitize_hex_color( $value );
	}
	return sanitize_text_field( $value );
}

/**
 * Register the post type, taxonomy and meta.
 */
function wesponsive_work_register() {
	// Taxonomy first: its /work/service/ rules must precede the CPT's /work/{slug}/ attachment rules.
	register_taxonomy( 'ws_service', array( 'ws_case' ), array(
		'labels'            => array(
			'name'          => __( 'Services', 'wesponsive' ),
			'singular_name' => __( 'Service', 'wesponsive' ),
			'menu_name'     => __( 'Services', 'wesponsive' ),
			'all_items'     => __( 'All services', 'wesponsive' ),
			'edit_item'     => __( 'Edit service', 'wesponsive' ),
			'add_new_item'  => __( 'Add service', 'wesponsive' ),
			'search_items'  => __( 'Search services', 'wesponsive' ),
			'not_found'     => __( 'No services found.', 'wesponsive' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'rewrite'           => array( 'slug' => 'work/service', 'with_front' => false ),
		'show_admin_column' => true,
		'show_in_rest'      => true,
	) );

	register_post_type( 'ws_case', array(
		'labels'        => array(
			'name'               => __( 'Work', 'wesponsive' ),
			'singular_name'      => __( 'Case study', 'wesponsive' ),
			'menu_name'          => __( 'Work', 'wesponsive' ),
			'all_items'          => __( 'All case studies', 'wesponsive' ),
			'add_new'            => __( 'Add case study', 'wesponsive' ),
			'add_new_item'       => __( 'Add case study', 'wesponsive' ),
			'edit_item'          => __( 'Edit case study', 'wesponsive' ),
			'new_item'           => __( 'New case study', 'wesponsive' ),
			'view_item'          => __( 'View case study', 'wesponsive' ),
			'view_items'         => __( 'View work', 'wesponsive' ),
			'search_items'       => __( 'Search case studies', 'wesponsive' ),
			'not_found'          => __( 'No case studies found.', 'wesponsive' ),
			'not_found_in_trash' => __( 'No case studies found in Trash.', 'wesponsive' ),
			'archives'           => __( 'Work', 'wesponsive' ),
		),
		'public'        => true,
		'has_archive'   => 'work',
		'rewrite'       => array( 'slug' => 'work', 'with_front' => false ),
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ), // Attributes: the Order field sorts the work.
		'menu_icon'     => 'dashicons-portfolio',
		'menu_position' => 20,
		'show_in_rest'  => true,
	) );

	foreach ( wesponsive_work_meta_fields() as $key => $field ) {
		register_post_meta( 'ws_case', $key, array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => static function ( $value ) use ( $field ) {
				return wesponsive_work_sanitize_meta( $value, $field[1] );
			},
			'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		) );
	}
}
add_action( 'init', 'wesponsive_work_register' );

/**
 * Make sure the default service terms exist. Cheap: one cached option check per request.
 */
function wesponsive_work_ensure_terms() {
	if ( '1' === get_option( 'wesponsive_work_terms_v1' ) ) {
		return;
	}
	foreach ( wesponsive_work_default_terms() as $slug => $label ) {
		if ( ! term_exists( $slug, 'ws_service' ) ) {
			wp_insert_term( $label, 'ws_service', array( 'slug' => $slug ) );
		}
	}
	update_option( 'wesponsive_work_terms_v1', '1' );
}
add_action( 'init', 'wesponsive_work_ensure_terms', 20 );

/**
 * Flush rewrites once so /work/ resolves without a manual Permalinks save.
 * Runs on theme switch, and once more via an option flag (late on init, after registration).
 */
function wesponsive_work_maybe_flush() {
	if ( '1' !== get_option( 'wesponsive_work_rewrite_v2' ) ) {
		flush_rewrite_rules( false );
		update_option( 'wesponsive_work_rewrite_v2', '1' );
	}
}
add_action( 'init', 'wesponsive_work_maybe_flush', 99 );

function wesponsive_work_activate() {
	wesponsive_work_register();
	delete_option( 'wesponsive_work_terms_v1' );
	wesponsive_work_ensure_terms();
	flush_rewrite_rules( false );
	update_option( 'wesponsive_work_rewrite_v2', '1' );
}
add_action( 'after_switch_theme', 'wesponsive_work_activate' );

/**
 * Classic meta box (also shown in the block editor's "Meta boxes" area).
 */
function wesponsive_work_add_meta_box() {
	add_meta_box(
		'ws_case_details',
		__( 'Project details', 'wesponsive' ),
		'wesponsive_work_render_meta_box',
		'ws_case',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'wesponsive_work_add_meta_box' );

function wesponsive_work_render_meta_box( $post ) {
	wp_nonce_field( 'ws_case_details', 'ws_case_details_nonce' );
	foreach ( wesponsive_work_meta_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		printf( '<p><label for="%s"><strong>%s</strong></label><br>', esc_attr( $key ), esc_html( $field[0] ) );
		if ( 'lines' === $field[1] ) {
			printf( '<textarea id="%1$s" name="%1$s" rows="4" class="widefat">%2$s</textarea></p>', esc_attr( $key ), esc_textarea( $value ) );
		} else {
			// A colour input cannot be empty, so colours are typed as #rrggbb.
			printf(
				'<input type="%2$s" id="%1$s" name="%1$s" value="%3$s" class="widefat"%4$s></p>',
				esc_attr( $key ),
				esc_attr( 'color' === $field[1] ? 'text' : $field[1] ),
				esc_attr( $value ),
				'number' === $field[1] ? ' min="1990" max="2100" step="1"' : ( 'color' === $field[1] ? ' placeholder="#a8d8f8"' : '' )
			);
		}
	}
}

function wesponsive_work_save_meta( $post_id ) {
	if ( ! isset( $_POST['ws_case_details_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ws_case_details_nonce'] ) ), 'ws_case_details' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( wesponsive_work_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = wesponsive_work_sanitize_meta( wp_unslash( $_POST[ $key ] ), $field[1] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by the helper.
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_ws_case', 'wesponsive_work_save_meta' );

/**
 * Chrome scene (web|app|host) for a case, from its first service term.
 */
function wesponsive_work_scene( $post_id = 0 ) {
	$map   = array(
		'web-development' => 'web',
		'app-development' => 'app',
		'web-hosting'     => 'host',
	);
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), 'ws_service' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( isset( $map[ $term->slug ] ) ) {
				return $map[ $term->slug ];
			}
		}
	}
	return 'web';
}

/**
 * Service terms of a case, in the canonical order (web, app, hosting).
 *
 * @return WP_Term[]
 */
function wesponsive_work_terms( $post_id = 0 ) {
	$terms = get_the_terms( $post_id ? $post_id : get_the_ID(), 'ws_service' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	$order = array_keys( wesponsive_work_default_terms() );
	usort( $terms, static function ( $a, $b ) use ( $order ) {
		$ia = array_search( $a->slug, $order, true );
		$ib = array_search( $b->slug, $order, true );
		$ia = false === $ia ? 99 : $ia;
		$ib = false === $ib ? 99 : $ib;
		return $ia - $ib;
	} );
	return $terms;
}

/** The order of the work: the Order field first, then the newest. */
function wesponsive_work_orderby() {
	return array( 'menu_order' => 'ASC', 'date' => 'DESC' );
}

/**
 * Nine cases per archive page: the grid's rhythm repeats after nine (work.css).
 */
function wesponsive_work_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'ws_case' ) || $query->is_tax( 'ws_service' ) ) {
		$query->set( 'posts_per_page', 9 );
		$query->set( 'orderby', wesponsive_work_orderby() );
	}
}
add_action( 'pre_get_posts', 'wesponsive_work_query' );

/**
 * Published cases in display order, optionally narrowed with extra get_posts() arguments.
 *
 * @return WP_Post[]
 */
function wesponsive_work_cases( $args = array() ) {
	return get_posts( array_merge( array(
		'post_type'   => 'ws_case',
		'numberposts' => -1,
		'orderby'     => wesponsive_work_orderby(),
	), $args ) );
}

/** Cases of one service (term slug). */
function wesponsive_work_of_service( $slug ) {
	return wesponsive_work_cases( array(
		'tax_query' => array( array( 'taxonomy' => 'ws_service', 'field' => 'slug', 'terms' => $slug ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
}

/** The products we make and run ourselves. */
function wesponsive_work_own() {
	return wesponsive_work_cases( array( 'meta_key' => 'ws_case_client', 'meta_value' => 'Wesponsive product' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

/** The case after this one in display order; after the last comes the first. Null when it is the only one. */
function wesponsive_work_next( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$cases   = wesponsive_work_cases();
	$at      = array_search( (int) $post_id, wp_list_pluck( $cases, 'ID' ), true );
	return false === $at || count( $cases ) < 2 ? null : $cases[ ( $at + 1 ) % count( $cases ) ];
}

/** What a case is, in a few words; its services when that is not filled in. */
function wesponsive_work_kind( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$kind    = get_post_meta( $post_id, 'ws_case_kind', true );
	return $kind ? $kind : wesponsive_work_services( $post_id );
}

/** The services of a case, as text. */
function wesponsive_work_services( $post_id = 0 ) {
	return implode( ', ', wp_list_pluck( wesponsive_work_terms( $post_id ), 'name' ) );
}

/**
 * Print a case's cover: its featured image, or a live chrome panel.
 * Every cover of the same case shares one view-transition name, so opening a
 * case grows the cover into the page (see work.css).
 *
 * $args: 'class', 'scene' (default wave), 'tone', 'sizes' (img), 'eager' (bool),
 * 'alt' (default empty: next to the project's name the picture is decoration).
 */
function wesponsive_work_cover( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'class' => '',
		'scene' => 'wave',
		'tone'  => 'light',
		'sizes' => '100vw',
		'eager' => false,
		'alt'   => '',
	) );
	$id   = get_the_ID();

	$color = get_post_meta( $id, 'ws_case_color', true );

	printf(
		'<div class="ws-media %s" style="--vt:ws-case-%d%s">',
		esc_attr( $args['class'] ),
		(int) $id,
		$color && has_post_thumbnail() ? esc_attr( ';background:' . $color ) : ''
	);
	if ( has_post_thumbnail() ) {
		$attr = array(
			'alt'     => $args['alt'],
			'sizes'   => $args['sizes'],
			'loading' => $args['eager'] ? false : 'lazy',
		);
		if ( $args['eager'] ) {
			$attr['fetchpriority'] = 'high';
		}
		the_post_thumbnail( 'full', $attr );
	} else {
		printf(
			'<canvas data-chrome="%s" data-tone="%s" data-seed="%d" aria-hidden="true"></canvas>',
			esc_attr( $args['scene'] ),
			esc_attr( $args['tone'] ),
			(int) $id
		);
	}
	echo '</div>';
}

/**
 * Big thin arrow in a clipped box. On hover it leaves through the corner and
 * a second one arrives behind it.
 */
function wesponsive_work_arrow() {
	$svg = '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 42 42 6M12 6h30v30"/></svg>';
	return '<span class="ws-go" aria-hidden="true">' . $svg . $svg . '</span>';
}
