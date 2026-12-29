<?php

declare(strict_types=1);

/**
 * ArrowKeys - Reusable Content Card
 *
 * Variants:
 * featured | standard | compact
 *
 * Args:
 * post     : WP_Post|int|null
 * variant  : string
 * taxonomy : string
 */

$card_post = isset($args['post'])
	? get_post($args['post'])
	: get_post();

if (!$card_post instanceof WP_Post) {
	return;
}

$post_id = $card_post->ID;

$variant = isset($args['variant'])
	? sanitize_key($args['variant'])
	: 'standard';

if (!in_array($variant, ['featured', 'standard', 'compact'], true)) {
	$variant = 'standard';
}

$title = get_the_title($card_post);
$permalink = get_permalink($card_post);

// Description
$subtitle = get_post_meta($post_id, '_ak_subtitle', true);

$description = is_string($subtitle) && $subtitle !== ''
	? $subtitle
	: get_the_excerpt($card_post);

$description = wp_strip_all_tags($description);

$word_limit = [
	'featured' => 28,
	'standard' => 18,
	'compact'  => 12,
][$variant];

$description = wp_trim_words(
	$description,
	$word_limit,
	'...'
);

// Reading Metadata
$reading_minutes = absint(
	get_post_meta($post_id, '_ak_reading_minutes', true)
);

$level = get_post_meta($post_id, '_ak_level', true);

$level = is_string($level)
	? sanitize_text_field($level)
	: '';

// Content Type
$post_type = get_post_type($card_post);

$type_label = match ($post_type) {
	'lesson' => __('درس آموزشی', 'arrowkeys'),
	'course' => __('دوره آموزشی', 'arrowkeys'),
	default  => __('مطلب آموزشی', 'arrowkeys'),
};

// Category / Subject
$taxonomy = isset($args['taxonomy'])
	? sanitize_key($args['taxonomy'])
	: 'subject';

if (!taxonomy_exists($taxonomy)) {
	$taxonomy = 'category';
}

$terms = get_the_terms($post_id, $taxonomy);

// Fallback taxonomy
if (
	(is_wp_error($terms) || empty($terms)) &&
	$taxonomy !== 'category' &&
	taxonomy_exists('category')
) {
	$terms = get_the_terms($post_id, 'category');
}

$term = (
	!is_wp_error($terms) &&
	!empty($terms)
) ? reset($terms) : null;

$term_url = '';

if ($term instanceof WP_Term) {

	$link = get_term_link($term);

	if (!is_wp_error($link)) {
		$term_url = $link;
	}

}

// Featured Image
$has_image = has_post_thumbnail($card_post);

$image_size = $variant === 'compact'
	? 'thumbnail'
	: 'large';

?>

<?php if ($variant === 'featured') : ?>

	<!-- FEATURED CARD -->

	<article
		class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white transition-all duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-xl"
	>

		<div class="grid grid-cols-1 md:grid-cols-5">

			<!-- Image -->
			<a
				href="<?php echo esc_url($permalink); ?>"
				class="relative block min-h-56 overflow-hidden md:col-span-2 md:min-h-[300px]"
				tabindex="-1"
				aria-hidden="true"
			>

				<?php if ($has_image) : ?>

					<?php
					echo get_the_post_thumbnail(
						$card_post,
						$image_size,
						[
							'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105',
							'alt'   => esc_attr($title),
						]
					);
					?>

				<?php else : ?>

					<div class="absolute inset-0 flex items-center justify-center overflow-hidden bg-gradient-to-br from-brand-blue/30 via-brand-mint/20 to-brand-yellow/50">

						<div class="absolute -left-12 -top-12 h-48 w-48 rounded-full bg-brand-blue/30 blur-3xl"></div>

						<div class="absolute -bottom-16 -right-12 h-48 w-48 rounded-full bg-brand-orange/30 blur-3xl"></div>

						<svg
							viewBox="0 0 64 64"
							class="relative h-24 w-24 opacity-80 transition-transform duration-500 group-hover:scale-110"
							fill="none"
							aria-hidden="true"
						>
							<path d="M32 4 L46 18 H38 V28 H26 V18 H18 Z" fill="#60B5FF"/>
							<path d="M60 32 L46 46 V38 H36 V26 H46 V18 Z" fill="#F79D65"/>
							<path d="M32 60 L18 46 H26 V36 H38 V46 H46 Z" fill="#F35252"/>
							<path d="M4 32 L18 18 V26 H28 V38 H18 V46 Z" fill="#5EF2D5"/>
						</svg>

					</div>

				<?php endif; ?>

			</a>


			<!-- Content -->
			<div class="flex flex-col justify-center p-5 sm:p-7 md:col-span-3 lg:p-9">

				<div class="mb-4 flex flex-wrap items-center gap-2">

					<?php if ($term instanceof WP_Term && $term_url) : ?>

						<a
							href="<?php echo esc_url($term_url); ?>"
							class="rounded-full bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 transition-colors hover:bg-sky-100"
						>
							<?php echo esc_html($term->name); ?>
						</a>

					<?php endif; ?>

					<span class="text-xs text-slate-400">
                        <?php echo esc_html($type_label); ?>
                    </span>

				</div>


				<h3 class="text-xl font-bold leading-9 text-ink transition-colors group-hover:text-sky-700 sm:text-2xl">

					<a href="<?php echo esc_url($permalink); ?>">
						<?php echo esc_html($title); ?>
					</a>

				</h3>


				<?php if ($description !== '') : ?>

					<p class="mt-3 line-clamp-3 text-sm leading-8 text-slate-500">
						<?php echo esc_html($description); ?>
					</p>

				<?php endif; ?>


				<div class="mt-6 flex flex-wrap items-center justify-between gap-4">

					<div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">

						<?php if ($reading_minutes) : ?>

							<span class="inline-flex items-center gap-1.5">

                                <svg
	                                viewBox="0 0 24 24"
	                                fill="none"
	                                stroke="currentColor"
	                                stroke-width="1.7"
	                                class="h-4 w-4"
	                                aria-hidden="true"
                                >
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>

                                <?php
                                printf(
	                                esc_html__('%d دقیقه مطالعه', 'arrowkeys'),
	                                $reading_minutes
                                );
                                ?>

                            </span>

						<?php endif; ?>


						<?php if ($level !== '') : ?>

							<span class="rounded-md bg-slate-100 px-2.5 py-1.5">
                                <?php echo esc_html($level); ?>
                            </span>

						<?php endif; ?>

					</div>


					<a
						href="<?php echo esc_url($permalink); ?>"
						class="inline-flex items-center gap-2 text-sm font-bold text-sky-700 transition-colors hover:text-sky-800"
					>
						مطالعه مطلب

						<span aria-hidden="true">←</span>
					</a>

				</div>

			</div>

		</div>

	</article>


<?php elseif ($variant === 'compact') : ?>

	<!-- COMPACT CARD -->

	<article
		class="group flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-3 transition-all duration-200 hover:border-slate-300 hover:shadow-md sm:p-4"
	>

		<!-- Image -->
		<a
			href="<?php echo esc_url($permalink); ?>"
			class="relative h-20 w-20 shrink-0 overflow-hidden rounded-xl sm:h-24 sm:w-28"
			tabindex="-1"
			aria-hidden="true"
		>

			<?php if ($has_image) : ?>

				<?php
				echo get_the_post_thumbnail(
					$card_post,
					'thumbnail',
					[
						'class' => 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-105',
						'alt'   => esc_attr($title),
					]
				);
				?>

			<?php else : ?>

				<div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-mint/40 to-brand-blue/40">

                    <span class="text-2xl font-black text-ink/60" dir="ltr">
                        AK
                    </span>

				</div>

			<?php endif; ?>

		</a>


		<!-- Content -->
		<div class="min-w-0 flex-1">

			<div class="mb-1.5 flex flex-wrap items-center gap-2">

				<?php if ($term instanceof WP_Term && $term_url) : ?>

					<a
						href="<?php echo esc_url($term_url); ?>"
						class="text-[11px] font-semibold text-sky-700 hover:text-sky-900"
					>
						<?php echo esc_html($term->name); ?>
					</a>

				<?php endif; ?>

				<span class="text-[11px] text-slate-400">
                    <?php echo esc_html($type_label); ?>
                </span>

			</div>


			<h3 class="line-clamp-2 text-sm font-bold leading-7 text-ink transition-colors group-hover:text-sky-700">

				<a href="<?php echo esc_url($permalink); ?>">
					<?php echo esc_html($title); ?>
				</a>

			</h3>


			<div class="mt-2 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">

				<?php if ($reading_minutes) : ?>

					<span>
                        <?php
                        printf(
	                        esc_html__('%d دقیقه', 'arrowkeys'),
	                        $reading_minutes
                        );
                        ?>
                    </span>

				<?php endif; ?>

				<?php if ($level !== '') : ?>

					<span>·</span>
					<span><?php echo esc_html($level); ?></span>

				<?php endif; ?>

			</div>

		</div>


		<a
			href="<?php echo esc_url($permalink); ?>"
			aria-label="<?php echo esc_attr(sprintf(__('مطالعه %s', 'arrowkeys'), $title)); ?>"
			class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-full text-slate-400 transition-all hover:bg-slate-100 hover:text-sky-700 sm:flex"
		>
			<span aria-hidden="true">←</span>
		</a>

	</article>


<?php else : ?>

	<!-- STANDARD CARD -->

	<article
		class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white transition-all duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-lg"
	>

		<!-- Image -->
		<a
			href="<?php echo esc_url($permalink); ?>"
			class="relative block aspect-[16/9] overflow-hidden bg-slate-100"
			tabindex="-1"
			aria-hidden="true"
		>

			<?php if ($has_image) : ?>

				<?php
				echo get_the_post_thumbnail(
					$card_post,
					'large',
					[
						'class' => 'h-full w-full object-cover transition-transform duration-500 group-hover:scale-105',
						'alt'   => esc_attr($title),
					]
				);
				?>

			<?php else : ?>

				<div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-brand-yellow/45 via-brand-orange/20 to-brand-blue/35">

					<svg
						viewBox="0 0 64 64"
						class="h-16 w-16 opacity-70 transition-transform duration-500 group-hover:scale-110"
						fill="none"
						aria-hidden="true"
					>
						<path d="M32 4 L46 18 H38 V28 H26 V18 H18 Z" fill="#60B5FF"/>
						<path d="M60 32 L46 46 V38 H36 V26 H46 V18 Z" fill="#F79D65"/>
						<path d="M32 60 L18 46 H26 V36 H38 V46 H46 Z" fill="#F35252"/>
						<path d="M4 32 L18 18 V26 H28 V38 H18 V46 Z" fill="#5EF2D5"/>
					</svg>

				</div>

			<?php endif; ?>

		</a>


		<!-- Content -->
		<div class="flex flex-1 flex-col p-4 sm:p-5">

			<div class="mb-3 flex flex-wrap items-center gap-2">

				<?php if ($term instanceof WP_Term && $term_url) : ?>

					<a
						href="<?php echo esc_url($term_url); ?>"
						class="rounded-lg bg-sky-50 px-2.5 py-1 text-[11px] font-semibold text-sky-700 transition-colors hover:bg-sky-100"
					>
						<?php echo esc_html($term->name); ?>
					</a>

				<?php endif; ?>

			</div>


			<h3 class="line-clamp-2 text-base font-bold leading-8 text-ink transition-colors group-hover:text-sky-700">

				<a href="<?php echo esc_url($permalink); ?>">
					<?php echo esc_html($title); ?>
				</a>

			</h3>


			<?php if ($description !== '') : ?>

				<p class="mt-2 line-clamp-2 text-sm leading-7 text-slate-500">
					<?php echo esc_html($description); ?>
				</p>

			<?php endif; ?>


			<div class="mt-auto flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 mt-5 text-xs text-slate-400">

				<?php if ($reading_minutes) : ?>

					<span>
                        <?php
                        printf(
	                        esc_html__('%d دقیقه مطالعه', 'arrowkeys'),
	                        $reading_minutes
                        );
                        ?>
                    </span>

				<?php endif; ?>

				<?php if ($level !== '') : ?>

					<span>·</span>
					<span><?php echo esc_html($level); ?></span>

				<?php endif; ?>

				<span class="mr-auto text-slate-300" aria-hidden="true">
                    ←
                </span>

			</div>

		</div>

	</article>

<?php endif; ?>