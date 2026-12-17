<?php
/**
 * Generic page (Elementor / WooCommerce / plain pages). Full content is passed through untouched.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main id="content" class="page-generic">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="container section">
			<?php if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) || ! \Elementor\Plugin::$instance->documents->get( get_the_ID() ) || ! \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor() ) : ?>
				<h1 class="page-generic__title"><?php the_title(); ?></h1>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
