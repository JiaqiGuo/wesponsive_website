<?php
/**
 * Sub-page header — breadcrumbs, the page's one <h1> in a dashed frame, an
 * optional lead, and one live chrome panel.
 *
 * $args: 'title' (string, required), 'lead' (string), 'crumbs' (breadcrumb
 * items, see template-parts/breadcrumbs.php), 'chrome' (scene name from
 * assets/js/chrome.js; empty = no panel, the frame runs full width),
 * 'tone' and 'seed' (passed to the panel).
 *
 * @package Wesponsive
 */

$wesponsive_title  = isset( $args['title'] ) ? (string) $args['title'] : get_the_title();
$wesponsive_lead   = isset( $args['lead'] ) ? (string) $args['lead'] : '';
$wesponsive_crumbs = isset( $args['crumbs'] ) && is_array( $args['crumbs'] ) ? $args['crumbs'] : array();
$wesponsive_chrome = isset( $args['chrome'] ) ? (string) $args['chrome'] : '';
$wesponsive_tone   = isset( $args['tone'] ) ? (string) $args['tone'] : 'light';
$wesponsive_seed   = isset( $args['seed'] ) ? (float) $args['seed'] : 0;
?>
<header class="ws-pagehead<?php echo $wesponsive_chrome ? ' ws-pagehead--chrome' : ''; ?>">
	<div class="ws-wrap">
		<?php
		if ( $wesponsive_crumbs ) {
			get_template_part( 'template-parts/breadcrumbs', null, array( 'items' => $wesponsive_crumbs ) );
		}
		?>
		<div class="ws-pagehead__grid">
			<div class="ws-frame ws-pagehead__frame">
				<?php wesponsive_stars(); ?>
				<h1 class="ws-h1" data-reveal="lines"><?php echo esc_html( $wesponsive_title ); ?></h1>
			</div>
			<?php if ( '' !== $wesponsive_lead ) : ?>
				<p class="ws-lead ws-pagehead__lead" data-reveal="rise"><?php echo esc_html( $wesponsive_lead ); ?></p>
			<?php endif; ?>
			<?php if ( $wesponsive_chrome ) : ?>
				<div class="ws-media ws-pagehead__media" data-reveal="wipe"><canvas data-chrome="<?php echo esc_attr( $wesponsive_chrome ); ?>" data-tone="<?php echo esc_attr( $wesponsive_tone ); ?>" data-seed="<?php echo esc_attr( $wesponsive_seed ); ?>" aria-hidden="true"></canvas></div>
			<?php endif; ?>
		</div>
	</div>
</header>
