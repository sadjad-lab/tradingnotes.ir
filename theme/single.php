<?php
/**
 * Single article.
 * Title, meta and cover open on the dark stage; body and comments follow on the light reading surface.
 * The sidebar holds the table of contents and the advertising / referral boxes.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$cat = negaresh_primary_category();
	list( $content, $toc ) = negaresh_prepare_content( apply_filters( 'the_content', get_the_content() ) );
	$content           = str_replace( ']]>', ']]&gt;', $content );
	$published         = negaresh_post_date();
	$modified          = negaresh_post_date( null, true );
	$has_related_block = false !== mb_strpos( $content, 'مطالب مرتبط' );
	$has_toc           = count( $toc ) > 1;
	$has_ads           = negaresh_ads_allowed() && ! empty( negaresh_ads()['sidebar'] );
	$has_aside         = true; // three columns: [contents + ads] [article] [latest + channel]
	$post_id           = get_the_ID();
	$author            = get_the_author();
	$initial           = $author ? mb_substr( $author, 0, 1 ) : 'ن';
	?>
	<main id="content" class="article-page">
		<div class="stage stage--article<?php echo has_post_thumbnail() ? '' : ' no-cover'; ?>">
			<header class="article-head">
				<?php negaresh_breadcrumbs(); ?>
				<?php if ( $cat ) : ?><a class="tag tag--soft" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?>
				<h1 class="article-head__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="article-head__lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				<div class="article-meta">
					<span class="meta-pill meta-pill--author"><span class="avatar" aria-hidden="true"><?php echo esc_html( $initial ); ?></span><b><?php echo esc_html( $author ); ?></b></span>
					<span class="meta-pill"><?php echo negaresh_icon( 'calendar', 16, 'currentColor' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( $published ); ?></time></span>
					<?php if ( $modified !== $published ) : ?><span class="meta-pill"><?php echo negaresh_icon( 'refresh', 16, 'currentColor' ); // phpcs:ignore ?>به‌روزرسانی: <?php echo esc_html( $modified ); ?></span><?php endif; ?>
					<span class="meta-pill"><?php echo negaresh_icon( 'clock', 16, 'currentColor' ); // phpcs:ignore ?><?php echo esc_html( negaresh_num( negaresh_reading_minutes() ) ); ?> دقیقه مطالعه</span>
					<?php if ( function_exists( 'negaresh_acc_save_button' ) ) { negaresh_acc_save_button( $post_id ); } ?>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-cover">
					<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
				</figure>
			<?php endif; ?>
		</div>

		<div class="article-layout container<?php echo $has_aside ? ' has-toc' : ''; ?>">
			<?php if ( $has_aside ) : ?>
				<aside class="article-aside" aria-label="کنار مقاله">
					<?php if ( $has_toc ) : ?>
						<nav class="toc gl" aria-label="فهرست مطالب">
							<b>فهرست مطالب</b>
							<?php foreach ( $toc as $i => $t ) : ?>
								<a href="#<?php echo esc_attr( $t['id'] ); ?>"<?php echo 0 === $i ? ' class="is-active"' : ''; ?>><?php echo esc_html( $t['label'] ); ?></a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
					<?php negaresh_sidebar_ads( 'ads--aside', $post_id, $cat ? (int) $cat->term_id : 0 ); ?>
				</aside>
			<?php endif; ?>

			<div class="article-main">
				<article <?php post_class( 'prose' ); ?>>
					<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- core the_content output. ?>
					<?php wp_link_pages(); ?>
				</article>

				<?php echo negaresh_article_banner( $post_id, $cat ? (int) $cat->term_id : 0 ); // phpcs:ignore ?>

				<?php negaresh_sidebar_ads( 'ads--inline', $post_id, $cat ? (int) $cat->term_id : 0 ); ?>

				<?php if ( comments_open() || get_comments_number() ) : ?>
					<section class="comments-area"><?php comments_template(); ?></section>
				<?php endif; ?>
			</div>

			<?php negaresh_aside_end( $post_id ); ?>
		</div>

		<?php
		$related = new WP_Query( array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'post__not_in'        => array( get_the_ID() ),
			'category__in'        => $cat ? array( $cat->term_id ) : array(),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );
		$prev = get_previous_post();
		$next = get_next_post();
		?>
		<section class="container section">
			<?php if ( ! $has_related_block && $related->have_posts() ) : ?>
				<h2 class="section__title">مقاله‌های مرتبط</h2>
				<div class="grid grid--cards">
					<?php while ( $related->have_posts() ) : $related->the_post(); negaresh_card(); endwhile; wp_reset_postdata(); ?>
				</div>
			<?php endif; ?>
			<?php if ( $prev || $next ) : ?>
				<nav class="prevnext" aria-label="مقاله‌ی قبلی و بعدی">
					<?php if ( $prev ) : ?><a class="cd hv" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><small>← مقاله‌ی قبلی</small><span><?php echo esc_html( get_the_title( $prev ) ); ?></span></a><?php endif; ?>
					<?php if ( $next ) : ?><a class="cd hv prevnext__next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><small>مقاله‌ی بعدی →</small><span><?php echo esc_html( get_the_title( $next ) ); ?></span></a><?php endif; ?>
				</nav>
			<?php endif; ?>
		</section>
	</main>
<?php endwhile;

get_footer();
