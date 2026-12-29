<?php

declare(strict_types=1);

/**
 * ArrowKeys - Archive Listing
 *
 * Args:
 * title        : Archive title
 * description  : Archive description
 * eyebrow      : Small label
 * taxonomy     : Taxonomy slug
 * show_children: Show child terms
 */

$title = isset($args['title'])
	? sanitize_text_field($args['title'])
	: __('کتابخانه آموزشی', 'arrowkeys');

$eyebrow = isset($args['eyebrow'])
	? sanitize_text_field($args['eyebrow'])
	: __('کتابخانه ArrowKeys', 'arrowkeys');

$description = isset($args['description'])
	? (string) $args['description']
	: '';

$taxonomy = isset($args['taxonomy'])
	? sanitize_key($args['taxonomy'])
	: 'subject';

$show_children = !empty($args['show_children']);

$queried_object = get_queried_object();

global $wp_query;

$total_posts = $wp_query instanceof WP_Query
	? (int) $wp_query->found_posts
	: 0;


// Child Terms
$child_terms = [];

$taxonomy_object = taxonomy_exists($taxonomy)
	? get_taxonomy($taxonomy)
	: false;

if (
	$show_children &&
	$queried_object instanceof WP_Term &&
	$taxonomy_object &&
	$taxonomy_object->hierarchical
) {

	$terms = get_terms([
		'taxonomy'   => $taxonomy,
		'parent'     => $queried_object->term_id,
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	]);

	if (!is_wp_error($terms) && is_array($terms)) {
		$child_terms = $terms;
	}
}

?>

<main
	id="main-content"
	class="mx-auto min-h-screen max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14"
>

	<!-- Archive Header -->
	<header class="mb-9 max-w-3xl">

        <span class="inline-flex items-center gap-2 text-sm font-semibold text-sky-700">

            <span class="h-2 w-2 rounded-full bg-brand-mint"></span>

            <?php echo esc_html($eyebrow); ?>

        </span>


		<h1 class="mt-3 text-2xl font-extrabold leading-relaxed tracking-tight text-ink sm:text-3xl">

			<?php echo esc_html($title); ?>

		</h1>


		<?php if ($description !== '') : ?>

			<div class="archive-description mt-3 max-w-2xl text-sm leading-8 text-slate-500">
				<?php echo wp_kses_post($description); ?>
			</div>

		<?php endif; ?>


		<div class="mt-5 flex flex-wrap items-center gap-3 text-xs text-slate-400">

            <span>
                <?php
                printf(
	                esc_html__('%s مطلب', 'arrowkeys'),
	                number_format_i18n($total_posts)
                );
                ?>
            </span>

			<span class="h-1 w-1 rounded-full bg-slate-300"></span>

			<span>
                <?php esc_html_e('مرتب‌شده بر اساس جدیدترین مطالب', 'arrowkeys'); ?>
            </span>

		</div>

	</header>


	<!-- Child Categories -->
	<?php if (!empty($child_terms)) : ?>

		<section class="mb-10" aria-label="<?php esc_attr_e('زیردسته‌ها', 'arrowkeys'); ?>">

			<h2 class="mb-4 text-sm font-bold text-ink">
				موضوعات این بخش
			</h2>

			<div class="flex flex-wrap gap-2">

				<?php foreach ($child_terms as $child_term) : ?>

					<?php
					$term_url = get_term_link($child_term);

					if (is_wp_error($term_url)) {
						continue;
					}
					?>

					<a
						href="<?php echo esc_url($term_url); ?>"
						class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition-all hover:border-brand-blue hover:bg-sky-50 hover:text-sky-700"
					>

						<?php echo esc_html($child_term->name); ?>

						<span class="text-xs text-slate-400">
                            <?php echo esc_html(number_format_i18n($child_term->count)); ?>
                        </span>

					</a>

				<?php endforeach; ?>

			</div>

		</section>

	<?php endif; ?>


	<!-- Archive Content -->
	<?php if (have_posts()) : ?>

		<section aria-label="<?php esc_attr_e('فهرست مطالب', 'arrowkeys'); ?>">

			<div class="mb-5 flex items-center justify-between">

				<h2 class="text-lg font-bold text-ink">
					<?php esc_html_e('مطالب آموزشی', 'arrowkeys'); ?>
				</h2>

				<span class="text-xs text-slate-400">
                    <?php
                    printf(
	                    esc_html__('%s نتیجه', 'arrowkeys'),
	                    number_format_i18n($total_posts)
                    );
                    ?>
                </span>

			</div>


			<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

				<?php while (have_posts()) : ?>

					<?php the_post(); ?>

					<?php
					get_template_part(
						'template-parts/cards/lesson-card',
						null,
						[
							'variant'  => 'standard',
							'taxonomy' => $taxonomy,
						]
					);
					?>

				<?php endwhile; ?>

			</div>


			<!-- Pagination -->
			<?php if ($wp_query instanceof WP_Query && $wp_query->max_num_pages > 1) : ?>

				<div class="archive-pagination mt-12">

					<?php
					the_posts_pagination([
						'mid_size'           => 2,
						'end_size'           => 1,
						'prev_text'          => '← مطالب جدیدتر',
						'next_text'          => 'مطالب قدیمی‌تر →',
						'screen_reader_text' => __('صفحه‌بندی مطالب', 'arrowkeys'),
					]);
					?>

				</div>

			<?php endif; ?>

		</section>


	<?php else : ?>

		<!-- Empty State -->
		<section class="rounded-3xl border border-slate-200 bg-white px-5 py-16 text-center">

			<div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-sky-50">

				<svg
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1.5"
					class="h-8 w-8 text-sky-600"
					aria-hidden="true"
				>
					<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22z"/>
					<path d="M4 5.5v13A2.5 2.5 0 0 1 6.5 16H20"/>
				</svg>

			</div>


			<h2 class="mt-5 text-lg font-bold text-ink">
				هنوز محتوایی در این بخش منتشر نشده است.
			</h2>

			<p class="mt-2 text-sm leading-7 text-slate-500">
				مطالب آموزشی این قسمت به‌زودی اضافه خواهند شد.
			</p>

			<a
				href="<?php echo esc_url(home_url('/')); ?>"
				class="mt-6 inline-flex items-center justify-center rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700"
			>
				بازگشت به صفحه اصلی
			</a>

		</section>

	<?php endif; ?>

</main>