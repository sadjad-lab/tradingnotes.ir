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
?>
<main id="content" class="archive">
	<div class="container section archive__wrap">
		<header class="archive__head">
			<?php negaresh_breadcrumbs(); ?>
			<?php if ( is_search() ) : ?>
				<h1>نتایج جستجو برای «<span class="hl"><?php echo esc_html( get_search_query() ); ?></span>»</h1>
			<?php elseif ( is_archive() ) : ?>
				<span class="tag tag--warm"><?php echo is_category() ? 'دسته‌بندی' : 'آرشیو'; ?></span>
				<h1><?php the_archive_title(); ?></h1>
			<?php else : ?>
				<h1>مقاله‌ها</h1>
			<?php endif; ?>
			<?php if ( have_posts() && ! empty( $wp_query->found_posts ) ) : ?>
				<p class="archive__count"><?php echo esc_html( number_format_i18n( (int) $wp_query->found_posts ) ); ?> مقاله</p>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid--cards">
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
