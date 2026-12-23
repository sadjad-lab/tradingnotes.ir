<?php
/**
 * Archives (categories, tags), search results and the blog index.
 * The category's SEO description is printed at the END of the page, after the articles.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$is_term = is_category() || is_tag() || is_tax();
$desc    = ( $is_term && ! is_paged() ) ? term_description() : '';
global $wp_query;

// The stage shows the opening sentence of that description, and the matching learning page.
$lead = '';
if ( $desc && preg_match( '/<p[^>]*>((?:(?!<\/p>).){60,})<\/p>/isu', $desc, $m ) ) {
	$lead = wp_trim_words( trim( wp_strip_all_tags( $m[1] ) ), 26, '…' );
}
$guides = array(
	88  => array( '/bourse/', 'ورود به بورس' ),
	22  => array( '/آموزش-جامع-ارز-دیجیتال/', 'ارز دیجیتال' ),
	46  => array( '/forex/', 'فارکس' ),
	33  => array( '/آموزش-تحلیل-تکنیکال/', 'تحلیل تکنیکال' ),
	149 => array( '/funds/', 'صندوق سرمایه‌گذاری' ),
	61  => array( '/اقتصاد-به-زبان-ساده/', 'اقتصاد به زبان ساده' ),
	48  => array( '/روانشناسی-معامله-گری/', 'روانشناسی معامله‌گری' ),
);
$guide = ( is_category() && isset( $guides[ get_queried_object_id() ] ) ) ? $guides[ get_queried_object_id() ] : null;
?>
<main id="content" class="archive">
	<header class="stage">
		<div class="stage__in">
			<?php negaresh_breadcrumbs(); ?>
			<?php if ( is_search() ) : ?>
				<h1>نتایج جستجو برای «<span class="hl"><?php echo esc_html( get_search_query() ); ?></span>»</h1>
				<form class="search gl" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php echo negaresh_icon( 'search', 22, '#9DBDFF' ); // phpcs:ignore ?>
					<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="جستجو در مقاله‌ها" aria-label="جستجوی مقالات" required>
					<button type="submit" class="btn btn--primary">جستجو</button>
				</form>
			<?php elseif ( is_archive() ) : ?>
				<?php if ( is_category() ) : ?><span class="stage__icon"><?php echo negaresh_icon( negaresh_cat_icon( get_queried_object_id() ), 34, '#FFFFFF' ); // phpcs:ignore ?></span><?php endif; ?>
				<h1><?php the_archive_title(); ?></h1>
				<?php if ( $lead ) : ?><p class="stage__lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<?php else : ?>
				<h1>مقاله‌ها</h1>
			<?php endif; ?>
			<?php $found = have_posts() && ! empty( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0; ?>
			<?php if ( $found || $guide ) : ?>
				<div class="stage__row">
					<?php if ( $guide ) : ?><a class="pill-d pill-d--main" href="<?php echo esc_url( home_url( $guide[0] ) ); ?>">از اینجا شروع کن: <?php echo esc_html( $guide[1] ); ?></a><?php endif; ?>
					<?php if ( $found ) : ?><span class="stat"><b><?php echo esc_html( negaresh_num( $found ) ); ?></b> <?php echo is_search() ? 'نتیجه' : 'مقاله'; ?></span><?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</header>

	<div class="container section archive__wrap">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--cards<?php echo ( is_category() && ! is_paged() ) ? ' grid--lead' : ''; ?>">
				<?php while ( have_posts() ) : the_post(); negaresh_card(); endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '→', 'next_text' => '←', 'screen_reader_text' => 'صفحه‌بندی' ) ); ?>
		<?php else : ?>
			<div class="archive__empty cd"><b>چیزی پیدا نشد.</b><span>عبارت را کوتاه‌تر کن یا از مرکز آموزش بگرد.</span></div>
		<?php endif; ?>

		<?php if ( is_category() ) : ?>
			<section class="archive__topics" aria-label="موضوع‌های دیگر">
				<h2 class="section__title">موضوع‌های دیگر</h2>
				<div class="hub__chips">
					<?php foreach ( array( 88, 22, 46, 33, 149, 61, 48, 36 ) as $tid ) :
						if ( get_queried_object_id() === $tid ) { continue; }
						$t = get_term( $tid, 'category' );
						if ( $t && ! is_wp_error( $t ) ) : ?>
						<a class="chip chip--lg" href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( $t->name ); ?></a>
					<?php endif; endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $desc ) : ?>
			<section class="archive__seo cd prose" aria-label="درباره‌ی این موضوع"><?php echo wp_kses_post( $desc ); ?></section>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
