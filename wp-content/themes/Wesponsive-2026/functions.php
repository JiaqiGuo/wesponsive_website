<?php
/**
 * Wesponsive 2026 — functions & definitions
 *
 * @package Wesponsive
 */

if ( ! function_exists( 'wesponsive_setup' ) ) :
	function wesponsive_setup() {
		load_theme_textdomain( 'wesponsive', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array(
			'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
		) );
		add_theme_support( 'custom-logo', array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		) );

		register_nav_menus( array(
			'primary' => esc_html__( 'Primary', 'wesponsive' ),
			'footer'  => esc_html__( 'Footer', 'wesponsive' ),
		) );
	}
endif;
add_action( 'after_setup_theme', 'wesponsive_setup' );

/**
 * Enqueue the single merged stylesheet + Inter webfont (non-blocking).
 * Cache-busts via the file's mtime in development.
 */
function wesponsive_scripts() {
	$css_path = get_template_directory()     . '/assets/css/wesponsive.css';
	$css_uri  = get_template_directory_uri() . '/assets/css/wesponsive.css';
	$ver      = file_exists( $css_path ) ? filemtime( $css_path ) : '2.0.0';

	// Inter loads as its own stylesheet so it doesn't block parsing of ours.
	wp_enqueue_style(
		'wesponsive-inter',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'wesponsive', $css_uri, array( 'wesponsive-inter' ), $ver );

	wp_enqueue_script(
		'wesponsive-nav',
		get_template_directory_uri() . '/assets/js/nav.js',
		array(),
		$ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'wesponsive_scripts' );

/**
 * Preconnect to Google Fonts so DNS/TLS finishes before we need the font.
 */
function wesponsive_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.googleapis.com' );
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'wesponsive_resource_hints', 10, 2 );

/**
 * Small helper — inline SVG from the Lucide-style set used across templates.
 * Keeps icon definitions in one place (mirrors Icon.jsx from the design kit).
 */
function wesponsive_icon( $name, $size = 24 ) {
	$common = sprintf(
		'width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"',
		(int) $size
	);
	switch ( $name ) {
		case 'monitor':
			return '<svg ' . $common . '><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>';
		case 'smartphone':
			return '<svg ' . $common . '><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>';
		case 'server':
			return '<svg ' . $common . '><rect x="2" y="2" width="20" height="8" rx="2"/><rect x="2" y="14" width="20" height="8" rx="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>';
		case 'zap':
			return '<svg ' . $common . '><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
		case 'shield':
			return '<svg ' . $common . '><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>';
		case 'life':
			return '<svg ' . $common . '><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="4.93" y1="4.93" x2="9.17" y2="9.17"/><line x1="14.83" y1="14.83" x2="19.07" y2="19.07"/><line x1="14.83" y1="9.17" x2="19.07" y2="4.93"/><line x1="4.93" y1="19.07" x2="9.17" y2="14.83"/></svg>';
		case 'dollar':
			return '<svg ' . $common . '><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>';
		case 'phone':
			return '<svg ' . $common . '><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
		case 'mail':
			return '<svg ' . $common . '><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>';
		case 'pin':
			return '<svg ' . $common . '><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
		case 'users':
			return '<svg ' . $common . '><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
		case 'menu':
			return '<svg ' . $common . '><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>';
		case 'close':
			return '<svg ' . $common . '><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';
	}
	return '';
}
