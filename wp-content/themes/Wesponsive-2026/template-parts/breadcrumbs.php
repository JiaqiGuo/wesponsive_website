<?php
/**
 * Breadcrumbs — a quiet mono trail above a sub-page title, plus the
 * matching schema.org BreadcrumbList.
 *
 * $args['items']: array of array( 'Label', $url_or_empty ). Home is prepended;
 * the last item is the current page (never linked, aria-current="page").
 *
 * @package Wesponsive
 */

$wesponsive_crumbs = array(
	array( __( 'Home', 'wesponsive' ), home_url( '/' ) ),
);

if ( ! empty( $args['items'] ) && is_array( $args['items'] ) ) {
	foreach ( $args['items'] as $wesponsive_item ) {
		$wesponsive_item = array_values( (array) $wesponsive_item );
		if ( ! isset( $wesponsive_item[0] ) || '' === trim( (string) $wesponsive_item[0] ) ) {
			continue;
		}
		$wesponsive_crumbs[] = array(
			(string) $wesponsive_item[0],
			isset( $wesponsive_item[1] ) ? (string) $wesponsive_item[1] : '',
		);
	}
}

// A trail of one (Home alone) says nothing.
if ( count( $wesponsive_crumbs ) < 2 ) {
	return;
}

$wesponsive_last = count( $wesponsive_crumbs ) - 1;
$wesponsive_ld   = array();
?>
<nav class="ws-crumbs ws-meta" aria-label="<?php esc_attr_e( 'Breadcrumb', 'wesponsive' ); ?>">
	<ol>
		<?php
		foreach ( $wesponsive_crumbs as $wesponsive_i => $wesponsive_crumb ) :
			list( $wesponsive_label, $wesponsive_url ) = $wesponsive_crumb;

			$wesponsive_entry = array(
				'@type'    => 'ListItem',
				'position' => $wesponsive_i + 1,
				'name'     => wp_strip_all_tags( $wesponsive_label ),
			);
			if ( '' !== $wesponsive_url ) {
				$wesponsive_entry['item'] = esc_url_raw( $wesponsive_url );
			}
			$wesponsive_ld[] = $wesponsive_entry;
			?>
			<li>
				<?php if ( $wesponsive_i === $wesponsive_last ) : ?>
					<span aria-current="page"><?php echo esc_html( $wesponsive_label ); ?></span>
				<?php elseif ( '' !== $wesponsive_url ) : ?>
					<a href="<?php echo esc_url( $wesponsive_url ); ?>"><?php echo esc_html( $wesponsive_label ); ?></a>
				<?php else : ?>
					<span><?php echo esc_html( $wesponsive_label ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
<script type="application/ld+json"><?php
echo wp_json_encode(
	array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $wesponsive_ld,
	),
	JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
);
?></script>
