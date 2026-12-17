<?php
/**
 * Comments: styled list and form.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( post_password_required() ) {
	return;
}

if ( ! function_exists( 'negaresh_comment' ) ) {
	function negaresh_comment( $comment, $args, $depth ) {
		$name = get_comment_author( $comment );
		$ts   = strtotime( $comment->comment_date_gmt . ' UTC' );
		?>
		<li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-item' ); ?>>
			<article class="comment-body cd">
				<header class="comment-body__head">
					<span class="avatar" aria-hidden="true"><?php echo esc_html( mb_substr( $name, 0, 1 ) ); ?></span>
					<b><?php echo esc_html( $name ); ?></b>
					<time datetime="<?php echo esc_attr( gmdate( 'c', $ts ) ); ?>"><?php echo esc_html( negaresh_jdate( $ts ) ); ?></time>
				</header>
				<?php if ( '0' === $comment->comment_approved ) : ?>
					<p class="comment-pending">دیدگاه شما پس از تأیید مدیر نمایش داده می‌شود.</p>
				<?php endif; ?>
				<div class="comment-body__text"><?php comment_text(); ?></div>
				<?php
				comment_reply_link( array_merge( $args, array(
					'depth'      => $depth,
					'max_depth'  => $args['max_depth'],
					'before'     => '<div class="comment-reply">',
					'after'      => '</div>',
					'reply_text' => 'پاسخ',
				) ) );
				?>
			</article>
		<?php
		// The walker closes the <li>.
	}
}
?>
<div id="comments" class="comments">
	<h2 class="comments__title">دیدگاه‌ها<?php if ( have_comments() ) : ?> <span>(<?php echo esc_html( number_format_i18n( get_comments_number() ) ); ?>)</span><?php endif; ?></h2>

	<?php if ( have_comments() ) : ?>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 0, 'callback' => 'negaresh_comment' ) ); ?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="comment-note">دیدگاه‌ها برای این مقاله بسته شده است.</p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'          => 'دیدگاه خود را بنویسید',
		'title_reply_before'   => '<h3 id="reply-title" class="comment-reply-title">',
		'title_reply_after'    => '</h3>',
		'label_submit'         => 'ارسال دیدگاه',
		'comment_notes_before' => '<p class="comment-note">نشانی ایمیل شما منتشر نخواهد شد.</p>',
		'comment_field'        => '<p class="comment-form-comment"><label for="comment">دیدگاه شما</label><textarea id="comment" name="comment" rows="6" maxlength="65525" required></textarea></p>',
		'submit_button'        => '<button name="%1$s" type="submit" id="%2$s" class="%3$s btn btn--primary">%4$s</button>',
		'submit_field'         => '<p class="form-submit">%1$s %2$s</p>',
	) );
	?>
</div>
