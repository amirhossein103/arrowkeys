<?php

$terms = $args['terms'] ?? [];
$archive_url = $args['archive_url'] ?? home_url('/');

if (empty($terms)) {
	return;
}

$themes = [
	[
		'card'   => 'bg-sky-50/70 hover:border-sky-200',
		'icon'   => 'bg-sky-100 text-sky-700',
		'number' => 'text-sky-700',
	],
	[
		'card'   => 'bg-emerald-50/70 hover:border-emerald-200',
		'icon'   => 'bg-emerald-100 text-emerald-700',
		'number' => 'text-emerald-700',
	],
	[
		'card'   => 'bg-orange-50/70 hover:border-orange-200',
		'icon'   => 'bg-orange-100 text-orange-700',
		'number' => 'text-orange-700',
	],
	[
		'card'   => 'bg-rose-50/70 hover:border-rose-200',
		'icon'   => 'bg-rose-100 text-rose-700',
		'number' => 'text-rose-700',
	],
	[
		'card'   => 'bg-violet-50/70 hover:border-violet-200',
		'icon'   => 'bg-violet-100 text-violet-700',
		'number' => 'text-violet-700',
	],
	[
		'card'   => 'bg-amber-50/70 hover:border-amber-200',
		'icon'   => 'bg-amber-100 text-amber-700',
		'number' => 'text-amber-700',
	],
];

?>

<section class="bg-white py-16 sm:py-20">

	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

		<div class="
            mb-8 flex flex-wrap items-end
            justify-between gap-4
        ">

			<div>

                <span class="
                    text-xs font-bold tracking-wide
                    text-[#1976D2]
                ">
                    EXPLORE TOPICS
                </span>

				<h2 class="
                    mt-2 text-2xl font-black
                    text-[#18212F] sm:text-3xl
                ">
					از چه موضوعی شروع می‌کنی؟
				</h2>

				<p class="
                    mt-3 max-w-2xl text-sm
                    leading-8 text-slate-500
                ">
					موضوع موردعلاقه‌ات را انتخاب کن و
					از میان درس‌های مرتبط، مسیر یادگیریت را بساز.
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
            grid grid-cols-1 gap-4
            sm:grid-cols-2 lg:grid-cols-3
        ">

			<?php foreach ($terms as $index => $term) : ?>

				<?php
				$term_link = get_term_link($term);

				if (is_wp_error($term_link)) {
					continue;
				}

				$theme = $themes[$index % count($themes)];

				$description = wp_trim_words(
					wp_strip_all_tags($term->description),
					12,
					'...'
				);

				if ($description === '') {
					$description = 'درس‌ها و مطالب آموزشی این موضوع را کاوش کن.';
				}
				?>

				<a
					href="<?php echo esc_url($term_link); ?>"
					class="
                        group flex min-h-44
                        flex-col justify-between
                        rounded-2xl border border-transparent
                        p-5 transition-all duration-300
                        hover:-translate-y-1 hover:shadow-lg
                        hover:shadow-slate-900/5
                        <?php echo esc_attr($theme['card']); ?>
                    "
				>

					<div class="
                        flex items-start
                        justify-between gap-3
                    ">

						<div class="
                            flex h-12 w-12
                            items-center justify-center
                            rounded-xl
                            <?php echo esc_attr($theme['icon']); ?>
                        ">

							<svg
								xmlns="http://www.w3.org/2000/svg"
								class="h-6 w-6"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1.7"
								stroke-linecap="round"
								stroke-linejoin="round"
								aria-hidden="true"
							>
								<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
								<path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
							</svg>

						</div>

						<span class="
                            text-xs font-bold
                            <?php echo esc_attr($theme['number']); ?>
                        ">
                            <?php
                            echo esc_html(
	                            sprintf('%02d', $index + 1)
                            );
                            ?>
                        </span>

					</div>


					<div class="mt-6">

						<h3 class="
                            text-base font-extrabold
                            text-slate-800 transition
                            group-hover:text-[#1976D2]
                        ">
							<?php echo esc_html($term->name); ?>
						</h3>

						<p class="
                            mt-2 text-sm leading-7
                            text-slate-500
                        ">
							<?php echo esc_html($description); ?>
						</p>

						<div class="
                            mt-4 flex items-center
                            justify-between gap-3
                        ">

                            <span class="
                                text-xs font-medium
                                text-slate-500
                            ">
                                <?php
                                echo esc_html(
	                                number_format_i18n((int) $term->count)
                                );
                                ?>
                                درس
                            </span>

							<span class="
                                text-sm font-bold
                                text-slate-400 transition
                                group-hover:translate-x-[-3px]
                                group-hover:text-[#1976D2]
                            " aria-hidden="true">
                                ←
                            </span>

						</div>

					</div>

				</a>

			<?php endforeach; ?>

		</div>

	</div>

</section>