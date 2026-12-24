<?php
/**
 * Case study in the Work gallery. Use inside The Loop.
 * The whole card is clickable via the title's stretched link.
 *
 * $args: 'scene' and 'tone' (chrome cover when there is no featured image),
 * 'wide' (bool, a case with a row of its own: its text stands beside the cover),
 * 'eager' (bool, load the cover first).
 *
 * @package Wesponsive
 */

$ws_wide = ! empty( $args['wide'] );
?>
<article <?php post_class( $ws_wide ? 'ws-wcard ws-wcard--wide' : 'ws-wcard' ); ?>>
	<div class="ws-wcard__cover" data-reveal="wipe">
		<?php
		wesponsive_work_cover( array(
			'class' => 'ws-wcard__media',
			'scene' => isset( $args['scene'] ) ? $args['scene'] : 'wave',
			'tone'  => isset( $args['tone'] ) ? $args['tone'] : 'light',
			'sizes' => $ws_wide ? '(max-width: 1000px) 100vw, (max-width: 1384px) 72vw, 984px' : '(max-width: 720px) 100vw, 780px',
			'eager' => ! empty( $args['eager'] ),
		) );
		?>
	</div>
	<div class="ws-wcard__body">
		<h2 class="ws-wcard__title"><a class="ws-wcard__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="ws-wcard__kind"><?php echo esc_html( wesponsive_work_kind() ); ?></p>
		<?php if ( $ws_wide && has_excerpt() ) : ?>
			<p class="ws-wcard__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
		<?php echo wesponsive_work_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
	</div>
</article>
