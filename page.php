<?php
/**
 * Default Page Template
 *
 * @package ArrowKeys
 */

get_header();
?>

	<main id="primary" class="ak-page">

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php get_template_part( 'template-parts/page/content' ); ?>

		<?php endwhile; ?>

	</main>

<?php
get_footer();