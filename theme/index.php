<?php
/**
 * Fallback for archives, search and the blog index (not part of the first redesign phase,
 * but kept consistent with the design system).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="content" class="archive">
	<div class="container section">
		<header class="archive__head">
			<?php if ( is_search() ) : ?>
				<h1>نتایج جستجو برای «<span class="hl"><?php echo esc_html( get_search_query() ); ?></span>»</h1>
			<?php elseif ( is_archive() ) : ?>
				<h1><?php the_archive_title(); ?></h1>
				<?php the_archive_description( '<div class="archive__desc">', '</div>' ); ?>
			<?php else : ?>
				<h1>مقاله‌ها</h1>
			<?php endif; ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--cards">
				<?php while ( have_posts() ) : the_post(); negaresh_card(); endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '→', 'next_text' => '←' ) ); ?>
		<?php else : ?>
			<p>چیزی پیدا نشد.</p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
