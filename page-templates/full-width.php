<?php
/**
 * Template Name: تمام‌عرض
 * Template Post Type: page
 *
 * @package ArrowKeys
 */

get_header();
?>

	<main id="primary" class="ak-page ak-page--full-width">

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php get_template_part( 'template-parts/page/content' ); ?>

		<?php endwhile; ?>

	</main>

<?php
get_footer();