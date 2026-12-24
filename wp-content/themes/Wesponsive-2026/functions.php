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
		add_image_size( 'ws-phone', 1200 ); // A full-width picture on a phone; WordPress jumps from 1024 to 1536.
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
 * The stylesheets in assets/css/parts/ that the current page needs, in cascade order.
 * nav holds what many pages share: the header, breadcrumbs, filter tabs, the closing call to
 * action and the footer. insights also holds the pagination, rows and comments.
 */
function wesponsive_css_parts() {
	if ( is_front_page() ) {
		return array( 'nav', 'hero', 'home', 'work', 'insights' );
	}
	if ( is_404() || is_page( 'services' ) ) {
		return array( 'nav', 'pages' );
	}
	if ( is_page( 'about' ) ) {
		return array( 'nav', 'home', 'pages' );
	}
	if ( is_page( 'contact' ) ) {
		return array( 'nav', 'contact' );
	}
	if ( is_page( 'simple-mail' ) ) {
		return array( 'nav', 'mail' );
	}
	if ( is_singular( 'ws_case' ) ) {
		return array( 'nav', 'work' );
	}
	if ( is_page() ) {
		return array( 'nav', 'pages', 'insights' );
	}
	if ( is_post_type_archive( 'ws_case' ) || is_tax( 'ws_service' ) ) {
		return $GLOBALS['wp_query']->max_num_pages < 2 ? array( 'nav', 'work' ) : array( 'nav', 'work', 'insights' );
	}
	return array( 'nav', 'insights' );
}

/** Styles and scripts. The styles, with their @font-face rules, are printed into the page. */
function wesponsive_scripts() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	$styles = array( 'wesponsive' => '/assets/css/wesponsive.css', 'wesponsive-loading' => '/assets/css/loading.css' );
	foreach ( wesponsive_css_parts() as $part ) {
		$styles[ 'wesponsive-' . $part ] = '/assets/css/parts/' . $part . '.css';
	}
	foreach ( $styles as $handle => $path ) {
		wp_enqueue_style( $handle, $uri . $path, array(), filemtime( $dir . $path ) );
		wp_style_add_data( $handle, 'path', $dir . $path ); // Lets WordPress inline it.
	}

	foreach ( array( 'nav', 'motion', 'chrome' ) as $name ) {
		$path = '/assets/js/' . $name . '.js';
		wp_enqueue_script( 'wesponsive-' . $name, $uri . $path, array(), filemtime( $dir . $path ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	// Asks before a visit is recorded. The privacy policy names the pages that do; on the policy itself it only serves the "change my choice" button.
	if ( wesponsive_tracks_visits() || is_page( 'privacy-policy' ) ) {
		$path = '/assets/js/consent.js';
		wp_enqueue_script( 'wesponsive-consent', $uri . $path, array(), filemtime( $dir . $path ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'wesponsive_scripts' );

function wesponsive_tracks_visits() {
	return is_front_page() || is_page( array( 'about', 'services', 'contact' ) );
}

function wesponsive_tracker( $attributes ) {
	if ( 'wesponsive-consent-js' === ( $attributes['id'] ?? '' ) && wesponsive_tracks_visits() ) {
		$attributes['data-tracker'] = 'https://id.wesponsive.com/p/vid_rpzlVj5_xkd_MwpzQTE_IKlYj0FH43RX.js';
	}
	return $attributes;
}
add_filter( 'wp_script_attributes', 'wesponsive_tracker' );

/** The page in a sentence and a picture, for search results and shared links. */
function wesponsive_meta() {
	$text  = is_singular() && ! is_front_page() ? wp_strip_all_tags( get_the_excerpt() ) : '';
	$text  = $text ? $text : __( 'Websites, apps and hosting from one team in Toronto.', 'wesponsive' );
	$image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'ws-phone' ) : get_template_directory_uri() . '/assets/images/hero-site-1600.webp';
	printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( $text ) );
	foreach ( array( 'og:title' => wp_get_document_title(), 'og:description' => $text, 'og:image' => $image ) as $name => $value ) {
		printf( "<meta property=\"%s\" content=\"%s\">\n", esc_attr( $name ), esc_attr( $value ) );
	}
}
add_action( 'wp_head', 'wesponsive_meta', 2 );

/** Room to inline every stylesheet a page needs, so none of them blocks the first paint. */
function wesponsive_inline_limit() {
	return 150000;
}
add_filter( 'styles_inline_size_limit', 'wesponsive_inline_limit' );

/** Block styles, only where a page prints editor content. The emoji fallback, nowhere: browsers draw emoji themselves. */
function wesponsive_drop_unused_styles() {
	if ( ! is_singular() || is_front_page() || is_page( array( 'services', 'about', 'contact', 'simple-mail' ) ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 ); // Classic themes get them a second time here.
	}
}
add_action( 'wp_enqueue_scripts', 'wesponsive_drop_unused_styles', 100 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/** Internal links are rendered ahead on hover or touch. WordPress leaves out wp-admin, files and query strings. */
function wesponsive_speculation( $config ) {
	return is_array( $config ) ? array( 'mode' => 'prerender', 'eagerness' => 'moderate' ) : $config;
}
add_filter( 'wp_speculation_rules_configuration', 'wesponsive_speculation' );

/** New JPEG uploads are stored as WebP (the original stays on disk), if this server can write it. */
function wesponsive_webp( $formats ) {
	if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		$formats['image/jpeg'] = 'image/webp';
	}
	return $formats;
}
add_filter( 'image_editor_output_format', 'wesponsive_webp' );

function wesponsive_webp_quality( $quality, $mime ) {
	return 'image/webp' === $mime ? 80 : $quality;
}
add_filter( 'wp_editor_set_quality', 'wesponsive_webp_quality', 10, 2 );

/** Only the first picture of a page loads at once (WordPress assumes three). */
function wesponsive_eager_images() {
	return 1;
}
add_filter( 'wp_omit_loading_attr_threshold', 'wesponsive_eager_images' );

/**
 * Last touches to the finished page. The first picture (the one marked fetchpriority="high")
 * is preloaded: after the base styles, so the text still paints first. Reading it from the page
 * keeps both asking for the same file. The inlined styles lose their comments and indentation.
 */
function wesponsive_finish_page( $html ) {
	$slim = preg_replace_callback( "#(<style id='wesponsive[^>]*>)(.*?)(</style>)#s", static function ( $m ) {
		return $m[1] . preg_replace( array( '#/\*.*?\*/#s', '#\s*\n\s*#' ), array( '', "\n" ), $m[2] ) . $m[3];
	}, $html );
	$html = $slim ? $slim : $html;

	$at   = strpos( $html, "<style id='wesponsive-nav" );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $at && $tags->next_tag( 'img' ) ) {
		if ( 'high' !== $tags->get_attribute( 'fetchpriority' ) ) {
			continue;
		}
		$link = sprintf(
			'<link rel="preload" as="image" fetchpriority="high" href="%s" imagesrcset="%s" imagesizes="%s">' . "\n",
			esc_url( $tags->get_attribute( 'src' ) ),
			esc_attr( (string) $tags->get_attribute( 'srcset' ) ),
			esc_attr( (string) $tags->get_attribute( 'sizes' ) )
		);
		return substr_replace( $html, $link, $at, 0 );
	}
	return $html;
}
add_filter( 'wp_template_enhancement_output_buffer', 'wesponsive_finish_page' );

/**
 * Mark the page as scripted before first paint, so reveals start hidden without a flash.
 * If motion.js has not arrived after 3 s the class goes away and everything shows;
 * the scripts put it back when they do arrive.
 */
function wesponsive_js_flag() {
	echo "<script>document.documentElement.classList.add('ws-js');setTimeout(function(){if(!window.wsMotion)document.documentElement.classList.remove('ws-js')},3000)</script>\n";
}
add_action( 'wp_head', 'wesponsive_js_flag', 1 );

/**
 * Page-to-page transitions; the moves themselves are in wesponsive.css. The opt-in must be the first
 * style in <head>, and the script must run before the first paint, so both are printed here.
 * The page being left decides what kind of move it is and tells the next page through sessionStorage:
 *   cover   a cover grows into the page it opens (or shrinks back on Back) and the page opens from behind
 *           it. The project's name goes with it; an article's cover keeps the panel set into its corner.
 *   filter  a tab above the work: covers travel to their new places, the tab line slides, the title rolls
 *   menu    a page chosen in the open mobile menu: the bar changes colour as the wipe passes it
 *   back    Back; the wipe runs the other way
 */
function wesponsive_page_transitions() {
	?>
<style>@media (prefers-reduced-motion:no-preference){@view-transition{navigation:auto}}</style>
<script>
(function () {
	var root = document.documentElement, live = null;
	function all(sel) { return Array.from(document.querySelectorAll(sel)); }
	function seen(el) {
		var b = el.getBoundingClientRect();
		return b.width && b.bottom > 0 && b.top < innerHeight && getComputedStyle(el).visibility !== 'hidden';
	}
	// The first element on screen that belongs to the page at this path: "own" on that page, "inCard" beside a link to it.
	function part(path, own, inCard) {
		return (path === location.pathname ? all(own) : all('a[href]').filter(function (a) {
			return a.pathname === path;
		}).map(function (a) {
			return (a.closest('.ws-wcard, .ws-feature, .ws-row') || a).querySelector(inCard);
		})).find(function (el) { return el && seen(el); });
	}
	function cover(path) { return part(path, '.ws-case__cover, .ws-article__media', '.ws-media'); }
	// A name can only travel if it stands on one line at both ends.
	function title(path) {
		var el = part(path, '.ws-case__title', '.ws-wcard__title, .ws-windex__title, .ws-case-next__title');
		return el && el.offsetHeight < 1.6 * parseFloat(getComputedStyle(el).fontSize) ? el : null;
	}
	function run(vt, move) {
		var named = [];
		function name(el, as, group) {
			if (!el) return;
			el.style.viewTransitionName = as;
			el.style.viewTransitionClass = group;
			named.push(el);
		}
		if (move.kind === 'cover') {
			name(cover(move.path), 'ws-cover', 'ws-cover');
			name(part(move.path, '.ws-article__lead', '.ws-feature__notch'), 'ws-notch', 'ws-notch');
			if (move.name) name(title(move.path), 'ws-name', 'ws-name');
		}
		if (move.kind === 'filter') all('.ws-wcard__media').filter(seen).forEach(function (el) { name(el, el.style.getPropertyValue('--vt'), 'ws-cover'); });
		var util = document.getElementById('ws-util');
		if (util && !seen(util)) name(util, 'none', ''); // Scrolled away: it comes in from the edge, not from far above.
		if (vt.types && move.kind) vt.types.add(move.kind);
		live = vt;
		function done() {
			live = null;
			named.forEach(function (el) { el.style.viewTransitionName = el.style.viewTransitionClass = ''; });
		}
		vt.finished.then(done, done);
	}
	addEventListener('pageswap', function (e) {
		var to = e.activation, here = location.pathname, move = { kind: '' };
		if (!e.viewTransition || !to || !to.entry) return;
		var path = move.path = new URL(to.entry.url).pathname;
		var back = to.navigationType === 'traverse';
		move.back = back && to.entry.index < navigation.currentEntry.index;
		if (document.querySelector('.ws-mnav.is-open')) move.kind = 'menu';
		else if (all('.ws-work .ws-tabs a').some(function (a) { return a.pathname === path; })) move.kind = 'filter';
		else if (cover(path)) move.kind = 'cover';
		else if (back && cover(here)) { move.kind = 'cover'; move.path = here; }
		else if (move.back) move.kind = 'back';
		if (move.kind === 'cover') {
			var el = cover(move.path), img = el.querySelector('img'), b = el.getBoundingClientRect();
			move.zoom = img ? getComputedStyle(img).scale.replace('none', '1') : '';
			move.from = 'inset(' + [b.top, innerWidth - b.right, innerHeight - b.bottom, b.left].map(function (n) { return Math.max(0, n) + 'px'; }).join(' ') + ')';
			move.name = !!title(move.path);
		}
		sessionStorage.setItem('ws-move', JSON.stringify(move));
		run(e.viewTransition, move);
	});
	addEventListener('pagereveal', function (e) {
		if (!e.viewTransition) return;
		var move = JSON.parse(sessionStorage.getItem('ws-move') || '{}');
		if (move.kind === 'cover') {
			var el = cover(move.path), img = el && el.querySelector('img'), h1 = move.name && title(move.path);
			root.style.setProperty('--from', move.from);
			// The arriving picture starts at the scale the old one had, and settles once it has landed.
			if (img && move.zoom && img.animate) img.animate([{ scale: move.zoom }, {}], { duration: 480, delay: 320, fill: 'backwards', easing: 'cubic-bezier(.2,.7,.2,1)' });
			if (h1) h1.style.animation = 'none'; // It arrives by travelling.
			if (!el) move.kind = move.back ? 'back' : ''; // Nothing on screen to grow into: an ordinary page change.
		}
		if (move.kind === 'filter') root.classList.add('ws-same'); // The header is already there: no second entrance.
		run(e.viewTransition, move);
	});
	// While a transition runs, clicks land on <html>. End it and hand the click to what is under the pointer.
	addEventListener('click', function (e) {
		if (!live || e.target !== root) return;
		live.skipTransition();
		requestAnimationFrame(function () {
			var el = document.elementFromPoint(e.clientX, e.clientY);
			if (el && el !== root) el.dispatchEvent(new MouseEvent('click', e));
		});
	}, true);
})();
</script>
	<?php
}
add_action( 'wp_head', 'wesponsive_page_transitions', 1 );

/** The four-point cobalt star; wesponsive_stars() prints the four a .ws-frame needs. */
function wesponsive_star( $class = 'ws-star' ) {
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 0 9.8 6.2 16 8 9.8 9.8 8 16 6.2 9.8 0 8 6.2 6.2Z" fill="currentColor"/></svg>';
}
function wesponsive_stars() {
	echo str_repeat( wesponsive_star(), 4 ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
}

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
		case 'arrow':
			return '<svg ' . $common . '><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
		case 'chevron-down':
			return '<svg ' . $common . '><polyline points="6 9 12 15 18 9"/></svg>';
		case 'external':
			return '<svg ' . $common . '><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>';
	}
	return '';
}

/**
 * aria-current for the primary nav.
 */
function wesponsive_current( $is_current ) {
	return $is_current ? ' aria-current="page"' : '';
}

/**
 * The three services — one source for nav, home, services page, footer and forms.
 */
function wesponsive_services() {
	return array(
		array(
			'slug'    => 'web-development',
			'type'    => 'web',
			'title'   => __( 'Web development', 'wesponsive' ),
			'summary' => __( 'Custom websites that are fast, responsive and easy to find in search.', 'wesponsive' ),
			'body'    => __( 'Custom websites built with modern technology — responsive, fast and optimized for search.', 'wesponsive' ),
			'points'  => array( __( 'Responsive design', 'wesponsive' ), __( 'SEO optimization', 'wesponsive' ), __( 'CMS integration', 'wesponsive' ) ),
		),
		array(
			'slug'    => 'app-development',
			'type'    => 'app',
			'title'   => __( 'App development', 'wesponsive' ),
			'summary' => __( 'Native and cross-platform mobile apps people actually enjoy using.', 'wesponsive' ),
			'body'    => __( 'Native and cross-platform mobile apps that people enjoy using.', 'wesponsive' ),
			'points'  => array( __( 'iOS & Android', 'wesponsive' ), __( 'React Native', 'wesponsive' ), __( 'App Store deployment', 'wesponsive' ) ),
		),
		array(
			'slug'    => 'web-hosting',
			'type'    => 'host',
			'title'   => __( 'Web hosting', 'wesponsive' ),
			'summary' => __( 'Secure hosting with a 99.9% uptime guarantee.', 'wesponsive' ),
			'body'    => __( 'Secure, reliable hosting for your site or app.', 'wesponsive' ),
			'points'  => array( __( '99.9% uptime SLA', 'wesponsive' ), __( 'Daily backups', 'wesponsive' ), __( '24/7 monitoring', 'wesponsive' ) ),
		),
	);
}

/** URL of one service on the services page. */
function wesponsive_service_url( $slug ) {
	return home_url( '/services/#' . sanitize_title( $slug ) );
}

/** Work (case studies) archive URL. */
function wesponsive_work_url() {
	$url = post_type_exists( 'ws_case' ) ? get_post_type_archive_link( 'ws_case' ) : false;
	return $url ? $url : home_url( '/work/' );
}

/** Insights (blog) URL: the posts page if one is set, otherwise /insights/. */
function wesponsive_insights_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	return $page_id ? get_permalink( $page_id ) : home_url( '/insights/' );
}

// Modules.
foreach ( array( 'work', 'insights' ) as $wesponsive_module ) {
	$wesponsive_module_path = get_template_directory() . '/inc/' . $wesponsive_module . '.php';
	if ( file_exists( $wesponsive_module_path ) ) {
		require_once $wesponsive_module_path;
	}
}
