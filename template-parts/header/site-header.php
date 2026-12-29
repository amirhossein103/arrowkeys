<?php

declare(strict_types=1);

?>

<header
        id="page-top"
        data-site-header
        class="sticky top-0 z-50 border-b border-slate-100 bg-white/95 backdrop-blur-md"
>
	<div
		class="mx-auto flex h-[74px] max-w-7xl items-center justify-between gap-5 px-4 sm:px-6 lg:px-8"
	>

		<!-- Brand -->
		<?php get_template_part('template-parts/header/brand'); ?>


		<!-- Desktop Navigation -->
		<nav
			class="hidden flex-1 items-center justify-center lg:flex"
			aria-label="<?php esc_attr_e('منوی اصلی', 'arrowkeys'); ?>"
		>
			<?php
			get_template_part(
				'template-parts/header/navigation',
				null,
				['variant' => 'desktop']
			);
			?>
		</nav>


		<!-- Header Actions -->
		<div class="flex shrink-0 items-center gap-2">

			<!-- Desktop Search -->
			<form
				role="search"
				method="get"
				action="<?php echo esc_url(home_url('/')); ?>"
				class="hidden h-10 w-56 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 transition-colors focus-within:border-brand-blue xl:flex"
			>

				<svg
					xmlns="http://www.w3.org/2000/svg"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1.8"
					class="h-4 w-4 shrink-0 text-slate-400"
					aria-hidden="true"
				>
					<circle cx="11" cy="11" r="7"/>
					<path d="m20 20-4-4"/>
				</svg>

				<input
					type="search"
					name="s"
					value="<?php echo esc_attr(get_search_query()); ?>"
					placeholder="<?php esc_attr_e('جستجو در مطالب...', 'arrowkeys'); ?>"
					class="min-w-0 flex-1 border-0 bg-transparent text-xs text-slate-700 outline-none placeholder:text-slate-400"
				>

			</form>


			<!-- Mobile / Tablet Search Toggle -->
			<button
				type="button"
				data-search-toggle
				aria-label="<?php esc_attr_e('باز کردن جستجو', 'arrowkeys'); ?>"
				aria-controls="header-search-panel"
				aria-expanded="false"
				class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-600 transition-colors hover:bg-slate-100 hover:text-brand-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue xl:hidden"
			>
				<svg
					xmlns="http://www.w3.org/2000/svg"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1.8"
					class="h-5 w-5"
					aria-hidden="true"
				>
					<circle cx="11" cy="11" r="7"/>
					<path d="m20 20-4-4"/>
				</svg>
			</button>


			<!-- Mobile Menu Toggle -->
			<button
				type="button"
				data-menu-toggle
				aria-label="<?php esc_attr_e('باز کردن منو', 'arrowkeys'); ?>"
				aria-controls="mobile-navigation"
				aria-expanded="false"
				class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition-colors hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue lg:hidden"
			>
				<svg
					xmlns="http://www.w3.org/2000/svg"
					viewBox="0 0 24 24"
					fill="none"
					stroke="currentColor"
					stroke-width="1.8"
					stroke-linecap="round"
					class="h-5 w-5"
					aria-hidden="true"
				>
					<path d="M4 7h16M4 12h16M4 17h16"/>
				</svg>
			</button>

		</div>

	</div>


	<!-- Search Panel -->
	<div
		id="header-search-panel"
		data-search-panel
		hidden
		class="absolute inset-x-0 top-full z-40 border-b border-slate-100 bg-white px-4 py-4 shadow-lg lg:px-8 xl:hidden"
	>

		<form
			role="search"
			method="get"
			action="<?php echo esc_url(home_url('/')); ?>"
			class="mx-auto flex max-w-3xl items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 p-2 focus-within:border-brand-blue"
		>

			<input
				type="search"
				name="s"
				value="<?php echo esc_attr(get_search_query()); ?>"
				placeholder="<?php esc_attr_e('چه چیزی می‌خواهید یاد بگیرید؟', 'arrowkeys'); ?>"
				aria-label="<?php esc_attr_e('جستجو در مطالب', 'arrowkeys'); ?>"
				data-search-input
				class="min-w-0 flex-1 bg-transparent px-3 py-2 text-sm text-slate-700 outline-none placeholder:text-slate-400"
			>

			<button
				type="submit"
				class="rounded-lg bg-brand-blue px-4 py-2 text-sm font-semibold text-slate-900 transition-colors hover:brightness-95"
			>
				جستجو
			</button>

		</form>

	</div>

</header>


<!-- Mobile Menu Overlay -->
<button
	type="button"
	data-menu-overlay
	aria-label="<?php esc_attr_e('بستن منو', 'arrowkeys'); ?>"
	aria-hidden="true"
	tabindex="-1"
	inert
	class="pointer-events-none fixed inset-0 z-[60] bg-slate-950/35 opacity-0 transition-opacity duration-300 lg:hidden"
></button>


<!-- Mobile Navigation Drawer -->
<aside
	id="mobile-navigation"
	data-mobile-menu
	aria-label="<?php esc_attr_e('منوی موبایل', 'arrowkeys'); ?>"
	aria-hidden="true"
	inert
	class="fixed inset-y-0 right-0 z-[70] flex h-dvh w-[min(88vw,360px)] translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300 ease-out lg:hidden"
>

	<!-- Drawer Header -->
	<div class="flex h-[74px] shrink-0 items-center justify-between border-b border-slate-100 px-5">

		<?php get_template_part('template-parts/header/brand'); ?>

		<button
			type="button"
			data-menu-close
			aria-label="<?php esc_attr_e('بستن منو', 'arrowkeys'); ?>"
			class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-blue"
		>
			<svg
				xmlns="http://www.w3.org/2000/svg"
				viewBox="0 0 24 24"
				fill="none"
				stroke="currentColor"
				stroke-width="1.8"
				stroke-linecap="round"
				class="h-5 w-5"
				aria-hidden="true"
			>
				<path d="m18 6-12 12M6 6l12 12"/>
			</svg>
		</button>

	</div>


	<!-- Drawer Navigation -->
	<nav class="flex-1 overflow-y-auto px-4 py-6">

		<p class="mb-4 px-4 text-xs font-semibold text-slate-400">
			<?php esc_html_e('دسترسی سریع', 'arrowkeys'); ?>
		</p>

		<?php
		get_template_part(
			'template-parts/header/navigation',
			null,
			['variant' => 'mobile']
		);
		?>

	</nav>


	<!-- Drawer Footer -->
	<div class="border-t border-slate-100 px-5 py-5">

		<p class="text-sm font-bold text-ink" dir="ltr">
			ArrowKeys.
		</p>

		<p class="mt-1 text-xs text-slate-400">
			هر مسیر، یک فرصت یادگیری.
		</p>

		<div class="mt-4 flex gap-1.5">
			<span class="h-1.5 w-7 rounded-full bg-brand-yellow"></span>
			<span class="h-1.5 w-7 rounded-full bg-brand-orange"></span>
			<span class="h-1.5 w-7 rounded-full bg-brand-coral"></span>
			<span class="h-1.5 w-7 rounded-full bg-brand-mint"></span>
			<span class="h-1.5 w-7 rounded-full bg-brand-blue"></span>
		</div>

	</div>

</aside>