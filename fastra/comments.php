<?php
/**
 * Comments template.
 *
 * @package Fastra
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$fastra_comment_count = get_comments_number();
			if ( 1 === $fastra_comment_count ) {
				printf(
					/* translators: %s: post title */
					esc_html__( 'One thought on &ldquo;%s&rdquo;', 'fastra' ),
					esc_html( get_the_title() )
				);
			} else {
				printf(
					/* translators: 1: comment count, 2: post title */
					esc_html__( '%1$s thoughts on &ldquo;%2$s&rdquo;', 'fastra' ),
					esc_html( number_format_i18n( $fastra_comment_count ) ),
					esc_html( get_the_title() )
				);
			}
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( array(
				'style'      => 'ol',
				'short_ping' => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php the_comments_pagination(); ?>

		<?php if ( ! comments_open() ) : ?>
			<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'fastra' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
