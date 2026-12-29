<?php

declare(strict_types=1);

get_header();

$library_url = get_post_type_archive_link('lesson');

$library_url = $library_url ?: home_url('/');

?>

	<main
		id="main-content"
		class="flex min-h-[65vh] items-center justify-center px-4 py-16 sm:px-6"
	>

		<section class="w-full max-w-2xl text-center">

			<!-- Brand Mark -->
			<div class="relative mx-auto flex h-24 w-24 items-center justify-center">

				<div class="absolute inset-0 rounded-[2rem] bg-brand-blue/10 rotate-12"></div>

				<svg
					viewBox="0 0 64 64"
					class="relative h-16 w-16"
					fill="none"
					aria-hidden="true"
				>
					<path d="M32 4 L46 18 H38 V28 H26 V18 H18 Z" fill="#60B5FF"/>
					<path d="M60 32 L46 46 V38 H36 V26 H46 V18 Z" fill="#F79D65"/>
					<path d="M32 60 L18 46 H26 V36 H38 V46 H46 Z" fill="#F35252"/>
					<path d="M4 32 L18 18 V26 H28 V38 H18 V46 Z" fill="#5EF2D5"/>
				</svg>

			</div>


			<!-- Error Number -->
			<div class="mt-7">

            <span
	            class="text-7xl font-black tracking-tighter text-ink sm:text-8xl"
	            dir="ltr"
            >
                404<span class="text-brand-coral">.</span>
            </span>

			</div>


			<!-- Heading -->
			<h1 class="mt-5 text-xl font-extrabold leading-relaxed text-ink sm:text-2xl">

				این مسیر به مقصد نرسید!

			</h1>


			<p class="mx-auto mt-3 max-w-md text-sm leading-8 text-slate-500">

				صفحه‌ای که دنبالش هستی پیدا نشد.
				شاید آدرس تغییر کرده یا این مسیر دیگر وجود ندارد.
				بیا مسیر دیگری را امتحان کنیم.

			</p>


			<!-- Search -->
			<form
				role="search"
				method="get"
				action="<?php echo esc_url(home_url('/')); ?>"
				class="mx-auto mt-8 flex max-w-lg items-center gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-sm transition-colors focus-within:border-brand-blue"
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
					placeholder="<?php esc_attr_e('دنبال چه چیزی می‌گردی؟', 'arrowkeys'); ?>"
					aria-label="<?php esc_attr_e('جستجو در مطالب', 'arrowkeys'); ?>"
					class="min-w-0 flex-1 border-0 bg-transparent px-2 py-3 text-sm text-ink outline-none placeholder:text-slate-400"
				>


				<button
					type="submit"
					class="shrink-0 rounded-xl bg-brand-blue px-5 py-3 text-sm font-semibold text-ink transition-colors hover:brightness-95"
				>
					جستجو
				</button>

			</form>


			<!-- Navigation Actions -->
			<div class="mt-7 flex flex-wrap items-center justify-center gap-3">

				<a
					href="<?php echo esc_url(home_url('/')); ?>"
					class="inline-flex items-center gap-2 rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700"
				>
					<svg
						xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1.8"
						class="h-4 w-4"
						aria-hidden="true"
					>
						<path d="m3 10 9-7 9 7"/>
						<path d="M5 9v12h14V9"/>
						<path d="M9 21v-7h6v7"/>
					</svg>

					صفحه اصلی
				</a>


				<a
					href="<?php echo esc_url($library_url); ?>"
					class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition-colors hover:border-brand-blue hover:bg-sky-50 hover:text-sky-700"
				>

					مشاهده کتابخانه

					<span aria-hidden="true">←</span>

				</a>

			</div>


			<!-- Brand Signature -->
			<div class="mt-12 flex items-center justify-center gap-2">

				<span class="h-1.5 w-5 rounded-full bg-brand-yellow"></span>
				<span class="h-1.5 w-5 rounded-full bg-brand-orange"></span>
				<span class="h-1.5 w-5 rounded-full bg-brand-coral"></span>
				<span class="h-1.5 w-5 rounded-full bg-brand-mint"></span>
				<span class="h-1.5 w-5 rounded-full bg-brand-blue"></span>

			</div>

		</section>

	</main>

<?php get_footer(); ?>