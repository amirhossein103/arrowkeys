<?php

declare(strict_types=1);

// First try to find adjacent lessons in the same subject.
$previousLesson = get_adjacent_post(
	true,
	'',
	true,
	'subject'
);

$nextLesson = get_adjacent_post(
	true,
	'',
	false,
	'subject'
);


// Fall back to all published lessons if no same-subject lesson exists.
if (!$previousLesson) {
	$previousLesson = get_adjacent_post(
		false,
		'',
		true,
		'subject'
	);
}

if (!$nextLesson) {
	$nextLesson = get_adjacent_post(
		false,
		'',
		false,
		'subject'
	);
}

$previousLesson = $previousLesson instanceof WP_Post
	? $previousLesson
	: null;

$nextLesson = $nextLesson instanceof WP_Post
	? $nextLesson
	: null;

if (!$previousLesson && !$nextLesson) {
	return;
}

?>

<nav
	aria-label="<?php esc_attr_e('ناوبری بین درس‌ها', 'arrowkeys'); ?>"
	class="mt-10"
>

	<div class="mb-5">

        <span class="text-xs font-semibold text-sky-700">
            <?php esc_html_e('ادامه مسیر یادگیری', 'arrowkeys'); ?>
        </span>

		<h2 class="mt-1 text-lg font-bold text-ink">
			<?php esc_html_e('درس قبلی و بعدی', 'arrowkeys'); ?>
		</h2>

	</div>


	<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

		<!-- Previous Lesson -->
		<?php if ($previousLesson) : ?>

			<a
				href="<?php echo esc_url(get_permalink($previousLesson)); ?>"
				class="group flex min-h-28 items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition-all hover:-translate-y-0.5 hover:border-brand-blue hover:shadow-md sm:p-5"
			>

				<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-700 transition-colors group-hover:bg-brand-blue">

					<svg
						xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1.8"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="h-5 w-5"
						aria-hidden="true"
					>
						<path d="M19 12H5"/>
						<path d="m12 19-7-7 7-7"/>
					</svg>

				</div>


				<div class="min-w-0 flex-1">

                    <span class="text-xs text-slate-400">
                        <?php esc_html_e('درس قبلی', 'arrowkeys'); ?>
                    </span>

					<h3 class="mt-1 line-clamp-2 text-sm font-bold leading-7 text-ink transition-colors group-hover:text-sky-700">
						<?php echo esc_html(get_the_title($previousLesson)); ?>
					</h3>

				</div>

			</a>

		<?php else : ?>

			<div class="hidden sm:block"></div>

		<?php endif; ?>


		<!-- Next Lesson -->
		<?php if ($nextLesson) : ?>

			<a
				href="<?php echo esc_url(get_permalink($nextLesson)); ?>"
				class="group flex min-h-28 items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition-all hover:-translate-y-0.5 hover:border-brand-blue hover:shadow-md sm:p-5"
			>

				<div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-mint/20 text-emerald-700 transition-colors group-hover:bg-brand-mint">

					<svg
						xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1.8"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="h-5 w-5"
						aria-hidden="true"
					>
						<path d="M5 12h14"/>
						<path d="m12 5 7 7-7 7"/>
					</svg>

				</div>


				<div class="min-w-0 flex-1">

                    <span class="text-xs text-slate-400">
                        <?php esc_html_e('درس بعدی', 'arrowkeys'); ?>
                    </span>

					<h3 class="mt-1 line-clamp-2 text-sm font-bold leading-7 text-ink transition-colors group-hover:text-sky-700">
						<?php echo esc_html(get_the_title($nextLesson)); ?>
					</h3>

				</div>

			</a>

		<?php endif; ?>

	</div>

</nav>