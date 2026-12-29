<?php

declare(strict_types=1);

get_header();

global $wp_query;

$search_query = get_search_query();

$total_results = (int) $wp_query->found_posts;

$library_url = get_post_type_archive_link('lesson');

$library_url = $library_url ?: home_url('/');

?>

	<main
		id="main-content"
		class="mx-auto min-h-screen max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14"
	>

		<!-- Search Header -->
		<header class="mx-auto mb-10 max-w-3xl text-center">

        <span class="inline-flex items-center gap-2 text-sm font-semibold text-sky-700">

            <span class="h-2 w-2 rounded-full bg-brand-mint"></span>

            جستجو در ArrowKeys

        </span>


			<h1 class="mt-4 text-2xl font-extrabold leading-relaxed text-ink sm:text-3xl">

				<?php if ($search_query !== '') : ?>

					نتایج جستجو

				<?php else : ?>

					دنبال چه چیزی می‌گردی؟

				<?php endif; ?>

			</h1>


			<p class="mt-3 text-sm leading-8 text-slate-500">
				مفاهیم، آموزش‌ها و مسیرهای یادگیری موردنظرت را پیدا کن.
			</p>


			<!-- Search Form -->
			<form
				role="search"
				method="get"
				action="<?php echo esc_url(home_url('/')); ?>"
				class="mx-auto mt-7 flex max-w-2xl items-center gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm transition-colors focus-within:border-brand-blue focus-within:shadow-md"
			>

				<svg
					xmlns="http://www.w3.org/2000/svg"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1.8"
					class="mr-2 h-5 w-5 shrink-0 text-slate-400"
					aria-hidden="true"
				>
					<circle cx="11" cy="11" r="7"/>
					<path d="m20 20-4-4"/>
				</svg>


				<input
					type="search"
					name="s"
					value="<?php echo esc_attr($search_query); ?>"
					placeholder="<?php esc_attr_e('مثلاً: ریاضیات، Vim، مهندسی داده...', 'arrowkeys'); ?>"
					aria-label="<?php esc_attr_e('عبارت جستجو', 'arrowkeys'); ?>"
					class="min-w-0 flex-1 border-0 bg-transparent px-2 py-3 text-sm text-ink outline-none placeholder:text-slate-400"
				>


				<button
					type="submit"
					class="shrink-0 rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700"
				>
					جستجو
				</button>

			</form>

		</header>


		<?php if ($search_query !== '') : ?>


			<?php if (have_posts()) : ?>

				<!-- Results -->
				<section class="mx-auto max-w-4xl">

					<div class="mb-6 flex items-center justify-between gap-3">

						<div>

							<h2 class="text-lg font-bold text-ink">
								مطالب پیدا شده
							</h2>

							<p class="mt-1 text-xs text-slate-400">

								<?php
								printf(
									esc_html__('%s نتیجه برای «%s»', 'arrowkeys'),
									number_format_i18n($total_results),
									esc_html($search_query)
								);
								?>

							</p>

						</div>

					</div>


					<!-- Compact Cards -->
					<div class="flex flex-col gap-3">

						<?php while (have_posts()) : ?>

							<?php the_post(); ?>

							<?php
							get_template_part(
								'template-parts/cards/lesson-card',
								null,
								[
									'variant'  => 'compact',
									'taxonomy' => 'subject',
								]
							);
							?>

						<?php endwhile; ?>

					</div>


					<!-- Pagination -->
					<?php if ($wp_query->max_num_pages > 1) : ?>

						<div class="archive-pagination mt-10">

							<?php
							the_posts_pagination([
								'mid_size'           => 2,
								'end_size'           => 1,
								'prev_text'          => '← نتایج قبلی',
								'next_text'          => 'نتایج بعدی →',
								'screen_reader_text' => __('صفحه‌بندی نتایج جستجو', 'arrowkeys'),
							]);
							?>

						</div>

					<?php endif; ?>

				</section>


			<?php else : ?>

				<!-- No Results -->
				<section class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white px-5 py-14 text-center">

					<div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-yellow/30">

						<svg
							xmlns="http://www.w3.org/2000/svg"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="1.6"
							class="h-8 w-8 text-slate-600"
							aria-hidden="true"
						>
							<circle cx="11" cy="11" r="7"/>
							<path d="m20 20-4-4"/>
							<path d="M8 11h6"/>
						</svg>

					</div>


					<h2 class="mt-5 text-lg font-bold text-ink">
						مطلبی پیدا نشد!
					</h2>


					<p class="mx-auto mt-2 max-w-md text-sm leading-8 text-slate-500">
						برای عبارت
						<strong class="text-ink">
							«<?php echo esc_html($search_query); ?>»
						</strong>
						نتیجه‌ای پیدا نکردیم. عبارت دیگری را امتحان کن.
					</p>


					<div class="mt-6 flex flex-wrap items-center justify-center gap-3">

						<a
							href="<?php echo esc_url($library_url); ?>"
							class="rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700"
						>
							مشاهده کتابخانه
						</a>

						<a
							href="<?php echo esc_url(home_url('/')); ?>"
							class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition-colors hover:bg-slate-50"
						>
							صفحه اصلی
						</a>

					</div>

				</section>

			<?php endif; ?>


		<?php endif; ?>

	</main>

<?php get_footer(); ?>