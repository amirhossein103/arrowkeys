<?php

$lesson = $args['lesson'] ?? null;
$variant = $args['variant'] ?? 'standard';

if (!$lesson instanceof WP_Post) {
	return;
}

$lessonId = $lesson->ID;

$title = get_the_title($lesson);

$permalink = get_permalink($lesson);

$subtitle = get_post_meta(
	$lessonId,
	'_ak_lesson_subtitle',
	true
);

$readingMinutes = (int) get_post_meta(
	$lessonId,
	'_ak_lesson_reading_minutes',
	true
);

$level = get_post_meta(
	$lessonId,
	'_ak_lesson_level',
	true
);

$levelLabels = [
	'beginner'              => 'مقدماتی',
	'beginner-intermediate' => 'مقدماتی تا متوسط',
	'intermediate'          => 'متوسط',
	'advanced'              => 'پیشرفته',
];

$levelLabel = $levelLabels[$level] ?? '';

$excerpt = $subtitle ?: get_the_excerpt($lesson);

$excerpt = wp_trim_words(
	wp_strip_all_tags($excerpt),
	$variant === 'compact' ? 12 : 20,
	'...'
);

$terms = get_the_terms($lessonId, 'subject');

$subject = (
	$terms &&
	!is_wp_error($terms)
)
	? $terms[0]
	: null;

$thumbnailSize = $variant === 'compact'
	? 'thumbnail'
	: 'medium_large';

?>

<?php if ($variant === 'compact') : ?>

	<article class="
        group overflow-hidden rounded-2xl
        border border-slate-200 bg-white
        transition-all duration-300
        hover:border-sky-200 hover:shadow-lg
        hover:shadow-slate-900/5
    ">

		<a
			href="<?php echo esc_url($permalink); ?>"
			class="flex items-center gap-4 p-3 sm:p-4"
		>

			<div class="
                relative h-20 w-20 shrink-0
                overflow-hidden rounded-xl
                bg-sky-50
            ">

				<?php if (has_post_thumbnail($lessonId)) : ?>

					<?php
					echo get_the_post_thumbnail(
						$lessonId,
						$thumbnailSize,
						[
							'class'   => 'h-full w-full object-cover transition duration-500 group-hover:scale-110',
							'loading' => 'lazy',
						]
					);
					?>

				<?php else : ?>

					<div class="
                        flex h-full w-full
                        items-center justify-center
                        text-sky-600
                    ">
						<svg
							xmlns="http://www.w3.org/2000/svg"
							class="h-8 w-8"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="1.6"
							stroke-linecap="round"
							stroke-linejoin="round"
							aria-hidden="true"
						>
							<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
							<path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
						</svg>
					</div>

				<?php endif; ?>

			</div>


			<div class="min-w-0 flex-1">

				<?php if ($subject) : ?>
					<span class="
                        text-[11px] font-bold
                        text-[#1976D2]
                    ">
                        <?php echo esc_html($subject->name); ?>
                    </span>
				<?php endif; ?>

				<h3 class="
                    mt-1 line-clamp-2 text-sm
                    font-extrabold leading-7
                    text-slate-800 transition
                    group-hover:text-[#1976D2]
                ">
					<?php echo esc_html($title); ?>
				</h3>

				<?php if ($readingMinutes > 0) : ?>

					<span class="
                        mt-2 inline-flex items-center
                        gap-1 text-xs text-slate-400
                    ">
                        <span aria-hidden="true">◷</span>

                        <?php
                        echo esc_html(
	                        number_format_i18n($readingMinutes)
                        );
                        ?>
                        دقیقه مطالعه
                    </span>

				<?php endif; ?>

			</div>

			<span class="
                hidden text-slate-300 transition
                group-hover:text-[#1976D2] sm:block
            " aria-hidden="true">
                ←
            </span>

		</a>

	</article>


<?php else : ?>

	<article class="
        group overflow-hidden rounded-2xl
        border border-slate-200 bg-white
        transition-all duration-300
        hover:-translate-y-1 hover:border-sky-200
        hover:shadow-xl hover:shadow-slate-900/5
    ">

		<a
			href="<?php echo esc_url($permalink); ?>"
			class="block h-full"
		>

			<div class="
                relative aspect-[16/9]
                overflow-hidden bg-sky-50
            ">

				<?php if (has_post_thumbnail($lessonId)) : ?>

					<?php
					echo get_the_post_thumbnail(
						$lessonId,
						$thumbnailSize,
						[
							'class'   => 'h-full w-full object-cover transition duration-500 group-hover:scale-105',
							'loading' => 'lazy',
						]
					);
					?>

				<?php else : ?>

					<div class="
                        flex h-full w-full
                        items-center justify-center
                        bg-gradient-to-br from-sky-50
                        via-white to-emerald-50
                        text-sky-600
                    ">
						<svg
							xmlns="http://www.w3.org/2000/svg"
							class="h-14 w-14"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="1.5"
							stroke-linecap="round"
							stroke-linejoin="round"
							aria-hidden="true"
						>
							<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
							<path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
						</svg>
					</div>

				<?php endif; ?>

				<?php if ($subject) : ?>

					<span class="
                        absolute right-3 top-3
                        rounded-full bg-white/95
                        px-3 py-1.5 text-[11px]
                        font-bold text-slate-700
                        shadow-sm backdrop-blur
                    ">
                        <?php echo esc_html($subject->name); ?>
                    </span>

				<?php endif; ?>

			</div>


			<div class="flex h-full flex-col p-5">

				<h3 class="
                    line-clamp-2 text-base
                    font-extrabold leading-8
                    text-slate-800 transition
                    group-hover:text-[#1976D2]
                ">
					<?php echo esc_html($title); ?>
				</h3>

				<?php if ($excerpt) : ?>

					<p class="
                        mt-2 line-clamp-2 text-sm
                        leading-7 text-slate-500
                    ">
						<?php echo esc_html($excerpt); ?>
					</p>

				<?php endif; ?>


				<div class="
                    mt-auto flex flex-wrap
                    items-center gap-x-4 gap-y-2
                    border-t border-slate-100
                    pt-4 mt-5
                ">

					<?php if ($readingMinutes > 0) : ?>

						<span class="
                            text-xs text-slate-400
                        ">
                            ◷
                            <?php
                            echo esc_html(
	                            number_format_i18n($readingMinutes)
                            );
                            ?>
                            دقیقه
                        </span>

					<?php endif; ?>

					<?php if ($levelLabel) : ?>

						<span class="
                            text-xs text-slate-400
                        ">
                            <?php echo esc_html($levelLabel); ?>
                        </span>

					<?php endif; ?>

					<span class="
                        ms-auto text-sm font-bold
                        text-[#1976D2]
                    ">
                        مطالعه درس ←
                    </span>

				</div>

			</div>

		</a>

	</article>

<?php endif; ?>