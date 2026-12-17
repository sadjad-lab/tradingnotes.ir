<?php
/**
 * Fallback template. Real templates are added as the redesign progresses.
 */
get_header();
?>
<main id="content">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
			<div><?php the_content(); ?></div>
		</article>
	<?php endwhile; endif; ?>
</main>
<?php
get_footer();
