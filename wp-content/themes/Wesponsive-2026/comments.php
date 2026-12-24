<?php
/**
 * Comments: a quiet list and the reply form, at the article's measure.
 *
 * @package Wesponsive
 */

/*
 * If the current post is protected by a password and the visitor has not yet
 * entered the password, return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="ws-comments comments-area">

	<?php if ( have_comments() ) : ?>
		<h2 class="ws-comments__title ws-h3">
			<?php
			$wesponsive_comment_count = (int) get_comments_number();
			printf(
				/* translators: %s: number of comments. */
				esc_html( _n( '%s comment', '%s comments', $wesponsive_comment_count, 'wesponsive' ) ),
				esc_html( number_format_i18n( $wesponsive_comment_count ) )
			);
			?>
		</h2>

		<ol class="ws-comments__list comment-list">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 40,
			) );
			?>
		</ol>

		<?php
		the_comments_navigation();

		if ( ! comments_open() ) :
			?>
			<p class="no-comments ws-meta"><?php esc_html_e( 'Comments are closed.', 'wesponsive' ); ?></p>
			<?php
		endif;
	endif;

	comment_form( array(
		'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title ws-h3">',
		'title_reply_after'  => '</h2>',
		'class_submit'       => 'submit ws-btn ws-btn--primary',
	) );
	?>

</section>
