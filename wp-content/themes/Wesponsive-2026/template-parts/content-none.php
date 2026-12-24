<?php
/**
 * Empty state for listings and search (the template owns the page head).
 * The chrome ring is the zero.
 *
 * @package Wesponsive
 */

?>
<div class="ws-empty">
	<div class="ws-media ws-empty__media" data-reveal="wipe"><canvas data-chrome="ring" aria-hidden="true"></canvas></div>
	<div class="ws-empty__copy">
		<?php if ( is_search() ) : ?>
			<h2 class="ws-h2"><?php esc_html_e( 'Nothing here by that name.', 'wesponsive' ); ?></h2>
			<p class="ws-lead"><?php esc_html_e( 'Check the spelling or try a broader word.', 'wesponsive' ); ?></p>
		<?php else : ?>
			<h2 class="ws-h2"><?php esc_html_e( 'No insights yet.', 'wesponsive' ); ?></h2>
			<p class="ws-lead"><?php esc_html_e( 'New articles will appear here when they are published.', 'wesponsive' ); ?></p>
		<?php endif; ?>
		<p class="ws-actions">
			<?php if ( ! is_search() && current_user_can( 'publish_posts' ) ) : ?>
				<a class="ws-link" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write the first post', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<?php if ( is_search() ) : ?>
				<a class="ws-link" href="<?php echo esc_url( wesponsive_insights_url() ); ?>"><?php esc_html_e( 'All insights', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<?php endif; ?>
			<a class="ws-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'wesponsive' ); ?> <?php echo wesponsive_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</p>
	</div>
</div>
