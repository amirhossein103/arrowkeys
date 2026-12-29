<?php

$lessons = $args['lessons'] ?? [];
$archive_url = $args['archive_url'] ?? home_url('/');

if (empty($lessons)) {
	return;
}

?>

<section class="bg-white py-16 sm:py-20">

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
                    FRESHLY PUBLISHED
                </span>

				<h2 class="
                    mt-2 text-2xl font-black
                    text-[#18212F] sm:text-3xl
                ">
					تازه‌ترین درس‌ها
				</h2>

				<p class="
                    mt-3 text-sm leading-8
                    text-slate-500
                ">
					آخرین مطالب آموزشی منتشرشده در ArrowKeys.
				</p>

			</div>


			<a
				href="<?php echo esc_url($archive_url); ?>"
				class="
                    inline-flex items-center gap-2
                    text-sm font-bold text-[#1976D2]
                    transition hover:text-[#1565C0]
                "
			>
				مشاهده همه درس‌ها
				<span aria-hidden="true">←</span>
			</a>

		</div>


		<div class="
            grid grid-cols-1 gap-5
            sm:grid-cols-2 lg:grid-cols-4
        ">

			<?php foreach ($lessons as $lesson) : ?>

				<?php
				get_template_part(
					'template-parts/front-page/lesson-card',
					null,
					[
						'lesson'  => $lesson,
						'variant' => 'standard',
					]
				);
				?>

			<?php endforeach; ?>

		</div>

	</div>

</section>