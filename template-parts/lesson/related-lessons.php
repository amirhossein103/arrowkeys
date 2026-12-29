<?php

declare(strict_types=1);

$currentPostId = get_the_ID();

$terms = get_the_terms(
	$currentPostId,
	'subject'
);

if (
	is_wp_error($terms) ||
	empty($terms)
) {
	return;
}

$termIds = array_map(
	static fn (WP_Term $term): int => (int) $term->term_id,
	$terms
);


$relatedQuery = new WP_Query([

	'post_type'           => 'lesson',

	'post_status'         => 'publish',

	'posts_per_page'      => 3,

	'post__not_in'        => [$currentPostId],

	'ignore_sticky_posts' => true,

	'no_found_rows'       => true,

	'orderby'             => 'date',

	'order'               => 'DESC',

	'update_post_meta_cache' => true,

	'update_post_term_cache' => true,

	'tax_query' => [

		[
			'taxonomy' => 'subject',

			'field'    => 'term_id',

			'terms'    => $termIds,

			'operator' => 'IN',
		],

	],

]);

if (!$relatedQuery->have_posts()) {

	wp_reset_postdata();

	return;
}

?>

	<section
		class="mt-14 border-t border-slate-200 pt-10"
		aria-label="<?php esc_attr_e('مطالب مرتبط', 'arrowkeys'); ?>"
	>

		<!-- Section Header -->
		<div class="mb-7 flex flex-wrap items-end justify-between gap-3">

			<div>

            <span class="text-xs font-semibold text-sky-700">
                <?php esc_html_e('بیشتر یاد بگیر', 'arrowkeys'); ?>
            </span>

				<h2 class="mt-2 text-xl font-extrabold text-ink">
					<?php esc_html_e('مطالب مرتبط', 'arrowkeys'); ?>
				</h2>

				<p class="mt-2 text-sm leading-7 text-slate-500">
					<?php esc_html_e('مطالب دیگری که ممکن است برایت مفید باشند.', 'arrowkeys'); ?>
				</p>

			</div>


			<?php

			// Use the first assigned subject as the archive destination.
			$primaryTerm = $terms[0];

			$termUrl = get_term_link($primaryTerm);

			?>

			<?php if (!is_wp_error($termUrl)) : ?>

				<a
					href="<?php echo esc_url($termUrl); ?>"
					class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition-colors hover:text-sky-700"
				>

					مشاهده همه مطالب

					<span aria-hidden="true">←</span>

				</a>

			<?php endif; ?>

		</div>


		<!-- Related Cards -->
		<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

			<?php while ($relatedQuery->have_posts()) : ?>

				<?php $relatedQuery->the_post(); ?>

				<?php
				get_template_part(
					'template-parts/cards/lesson-card',
					null,
					[
						'variant'  => 'standard',
						'taxonomy' => 'subject',
					]
				);
				?>

			<?php endwhile; ?>

		</div>

	</section>

<?php

wp_reset_postdata();