<?php
/**
 * Page Content
 *
 * @package ArrowKeys
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'ak-page__article' ); ?>>

	<header class="ak-page__header">

		<div class="ak-page__container">

			<nav class="ak-breadcrumb" aria-label="مسیر صفحه">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					خانه
				</a>

				<span aria-hidden="true">/</span>

				<span aria-current="page">
                    <?php the_title(); ?>
                </span>
			</nav>

			<h1 class="ak-page__title">
				<?php the_title(); ?>
			</h1>

			<?php if ( has_excerpt() ) : ?>
				<p class="ak-page__excerpt">
					<?php echo esc_html( get_the_excerpt() ); ?>
				</p>
			<?php endif; ?>

		</div>

	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="ak-page__featured-image">
			<?php
			the_post_thumbnail(
				'large',
				[
					'class'   => 'ak-page__image',
					'loading' => 'eager',
				]
			);
			?>
		</div>
	<?php endif; ?>

	<div class="ak-page__container">

		<div class="ak-page__content">
			<?php
			the_content();

			wp_link_pages([
				'before'      => '<nav class="ak-page__pagination"><span>صفحات:</span>',
				'after'       => '</nav>',
				'link_before' => '<span>',
				'link_after'  => '</span>',
			]);
			?>
		</div>

	</div>

</article>