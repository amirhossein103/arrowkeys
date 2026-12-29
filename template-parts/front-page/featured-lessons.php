<?php

$lesson = $args['featured_lesson'] ?? null;

$isCurated = (bool) ($args['is_curated_featured'] ?? false);

$supportingLessons = $args['supporting_lessons'] ?? [];

if (!$lesson instanceof WP_Post) {
	return;
}

$lessonId = $lesson->ID;

$title = get_the_title($lesson);

$subtitle = get_post_meta(
	$lessonId,
	'_ak_lesson_subtitle',
	true
);

$excerpt = $subtitle ?: get_the_excerpt($lesson);

$excerpt = wp_trim_words(
	wp_strip_all_tags($excerpt),
	35,
	'...'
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

$terms = get_the_terms($lessonId, 'subject');

$subject = (
	$terms &&
	!is_wp_error($terms)
)
	? $terms[0]
	: null;

?>

<section class="bg-[#F8FAFC] py-16 sm:py-20">

	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

		<div class="
            mb-8 flex flex-wrap
            items-end justify-between gap-4
        ">

			<div>

                <span class="
                    text-xs font-bold
                    tracking-wide text-[#1976D2]
                ">
                    EDITORIAL PICK
                </span>

				<h2 class="
                    mt-2 text-2xl font-black
                    text-[#18212F] sm:text-3xl
                ">
					یک درس برای شروع
				</h2>

				<p class="
                    mt-3 text-sm leading-8
                    text-slate-500
                ">
					<?php if ($isCurated) : ?>

						انتخاب سردبیر از میان درس‌های ArrowKeys.

					<?php else : ?>

						برای شروع، نگاهی به آخرین درس منتشرشده بینداز.

					<?php endif; ?>
				</p>

			</div>

		</div>


		<div class="
            grid grid-cols-1 items-stretch
            gap-5 lg:grid-cols-[1.35fr_0.85fr]
        ">

			<!-- Main Featured Lesson -->

			<article class="
                group overflow-hidden rounded-3xl
                border border-slate-200 bg-white
                shadow-sm transition-all duration-300
                hover:shadow-xl hover:shadow-slate-900/5
            ">

				<a
					href="<?php echo esc_url(get_permalink($lesson)); ?>"
					class="
                        grid h-full grid-cols-1
                        md:grid-cols-2
                    "
				>

					<!-- Featured Image -->

					<div class="
                        relative min-h-64 overflow-hidden
                        bg-gradient-to-br from-sky-50
                        via-white to-emerald-50
                        md:min-h-full
                    ">

						<?php if (has_post_thumbnail($lessonId)) : ?>

							<?php
							echo get_the_post_thumbnail(
								$lessonId,
								'large',
								[
									'class'   => 'absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105',
									'loading' => 'lazy',
								]
							);
							?>

						<?php else : ?>

							<div class="
                                flex h-full min-h-64
                                items-center justify-center
                                overflow-hidden
                            ">

								<div
									aria-hidden="true"
									class="
                                        absolute h-64 w-64
                                        rounded-full bg-sky-100/80
                                        blur-3xl
                                    "
								></div>

								<div class="
                                    relative flex h-32 w-32
                                    items-center justify-center
                                    rounded-[2rem] bg-white
                                    text-[#1976D2] shadow-xl
                                    shadow-sky-900/10
                                    ring-1 ring-slate-100
                                ">
									<svg
										xmlns="http://www.w3.org/2000/svg"
										class="h-16 w-16"
										viewBox="0 0 24 24"
										fill="none"
										stroke="currentColor"
										stroke-width="1.4"
										stroke-linecap="round"
										stroke-linejoin="round"
										aria-hidden="true"
									>
										<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
										<path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
									</svg>
								</div>

							</div>

						<?php endif; ?>

						<span class="
                            absolute right-4 top-4
                            rounded-full bg-white/95
                            px-3 py-1.5 text-xs
                            font-bold text-[#1976D2]
                            shadow-sm backdrop-blur
                        ">
                            <?php
                            echo $isCurated
	                            ? 'انتخاب سردبیر'
	                            : 'پیشنهاد برای شروع';
                            ?>
                        </span>

					</div>


					<!-- Featured Content -->

					<div class="
                        flex flex-col justify-center
                        p-6 sm:p-8 lg:p-10
                    ">

						<?php if ($subject) : ?>

							<span class="
                                mb-4 text-xs font-bold
                                text-[#1976D2]
                            ">
                                <?php echo esc_html($subject->name); ?>
                            </span>

						<?php endif; ?>


						<h3 class="
                            text-2xl font-black
                            leading-[1.7] text-[#18212F]
                            transition group-hover:text-[#1976D2]
                            sm:text-3xl
                        ">
							<?php echo esc_html($title); ?>
						</h3>


						<?php if ($excerpt) : ?>

							<p class="
                                mt-4 text-sm leading-8
                                text-slate-500
                            ">
								<?php echo esc_html($excerpt); ?>
							</p>

						<?php endif; ?>


						<div class="
                            mt-6 flex flex-wrap
                            items-center gap-3
                        ">

							<?php if ($readingMinutes > 0) : ?>

								<span class="
                                    rounded-lg bg-slate-100
                                    px-3 py-2 text-xs
                                    font-medium text-slate-600
                                ">
                                    ◷
                                    <?php
                                    echo esc_html(
	                                    number_format_i18n($readingMinutes)
                                    );
                                    ?>
                                    دقیقه مطالعه
                                </span>

							<?php endif; ?>


							<?php if ($levelLabel) : ?>

								<span class="
                                    rounded-lg bg-slate-100
                                    px-3 py-2 text-xs
                                    font-medium text-slate-600
                                ">
                                    <?php echo esc_html($levelLabel); ?>
                                </span>

							<?php endif; ?>

						</div>


						<div class="
                            mt-8 inline-flex items-center
                            gap-2 text-sm font-bold
                            text-[#1976D2]
                        ">

							مطالعه این درس

							<span
								aria-hidden="true"
								class="transition group-hover:translate-x-[-4px]"
							>
                                ←
                            </span>

						</div>

					</div>

				</a>

			</article>


			<!-- Supporting Lessons -->

			<div class="flex flex-col gap-4">

				<?php if (!empty($supportingLessons)) : ?>

					<div class="
                        mb-1 flex items-center
                        justify-between
                    ">
						<h3 class="
                            text-sm font-extrabold
                            text-slate-800
                        ">
							درس‌های بیشتر برای کاوش
						</h3>
					</div>

					<?php foreach ($supportingLessons as $supportLesson) : ?>

						<?php
						get_template_part(
							'template-parts/front-page/lesson-card',
							null,
							[
								'lesson'  => $supportLesson,
								'variant' => 'compact',
							]
						);
						?>

					<?php endforeach; ?>

				<?php else : ?>

					<div class="
                        flex h-full min-h-48
                        flex-col items-center
                        justify-center rounded-2xl
                        border border-dashed
                        border-slate-200 bg-white p-6
                        text-center
                    ">
                        <span class="
                            mb-3 flex h-12 w-12
                            items-center justify-center
                            rounded-xl bg-sky-50
                            text-[#1976D2]
                        ">
                            <span class="text-xl">+</span>
                        </span>

						<p class="
                            text-sm font-bold text-slate-700
                        ">
							درس‌های بیشتری در راه‌اند
						</p>

						<p class="
                            mt-2 text-xs leading-6
                            text-slate-400
                        ">
							با انتشار درس‌های جدید،
							این قسمت به‌روزرسانی می‌شود.
						</p>
					</div>

				<?php endif; ?>

			</div>

		</div>

	</div>

</section>