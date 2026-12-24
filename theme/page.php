<?php
/**
 * Generic page (plain pages, Elementor pages on the default template, WooCommerce cart/checkout/account).
 * The page title is printed as H1 unless the content already has its own H1, so every page keeps exactly one.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="content" class="page-generic">
	<?php
	while ( have_posts() ) :
		the_post();
		$content = apply_filters( 'the_content', get_the_content() );
		$content = str_replace( ']]>', ']]&gt;', $content );
		?>
		<div class="container section">
			<?php if ( false === stripos( $content, '<h1' ) ) : ?>
				<h1 class="page-generic__title"><?php the_title(); ?></h1>
			<?php endif; ?>
			<div class="prose"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- core the_content output. ?></div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
