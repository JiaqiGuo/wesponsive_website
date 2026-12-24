<?php
/**
 * The studio's numbers, cut out of live chrome (home and about).
 * The visible digits are decorative; each <dd> carries the real text.
 * Needs a flat paper background behind it. Styles: assets/css/parts/home.css.
 *
 * @package Wesponsive
 */

$figures = array(
	array( '100+',  __( 'Projects delivered', 'wesponsive' ) ),
	array( '50+',   __( 'Clients', 'wesponsive' ) ),
	array( '99.9%', __( 'Hosting uptime', 'wesponsive' ) ),
	array( '5+',    __( 'Years in business', 'wesponsive' ) ),
);
?>
<section class="ws-nums" aria-label="<?php esc_attr_e( 'Wesponsive in numbers', 'wesponsive' ); ?>">
	<dl class="ws-wrap ws-nums__grid">
		<?php foreach ( $figures as $i => $f ) : ?>
			<div>
				<dt><?php echo esc_html( $f[1] ); ?></dt>
				<dd data-reveal="cut">
					<span class="screen-reader-text"><?php echo esc_html( $f[0] ); ?></span>
					<div class="ws-cut" aria-hidden="true"><canvas data-chrome="wave" data-tone="deep" data-seed="<?php echo (int) $i; ?>"></canvas><span><?php echo esc_html( $f[0] ); ?></span></div>
				</dd>
			</div>
		<?php endforeach; ?>
	</dl>
</section>
