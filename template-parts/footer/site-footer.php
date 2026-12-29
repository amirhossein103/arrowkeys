<?php

declare(strict_types=1);

$year = wp_date('Y');

$privacy_url = get_privacy_policy_url();

$library_url = post_type_exists('lesson')
	? get_post_type_archive_link('lesson')
	: home_url('/');

$has_library_menu = has_nav_menu('footer_library');
$has_about_menu = has_nav_menu('footer_about');

?>

<footer
	class="relative overflow-hidden bg-ink text-white"
	dir="rtl"
>

	<!-- Brand Color Strip -->
	<div class="flex h-1 w-full">
		<span class="flex-1 bg-brand-yellow"></span>
		<span class="flex-1 bg-brand-orange"></span>
		<span class="flex-1 bg-brand-coral"></span>
		<span class="flex-1 bg-brand-mint"></span>
		<span class="flex-1 bg-brand-blue"></span>
	</div>


	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

		<!-- Main Footer -->
		<div class="grid grid-cols-1 gap-10 py-12 md:grid-cols-12 md:gap-8 lg:py-16">

			<!-- Brand -->
			<div class="md:col-span-5">

				<?php
				get_template_part(
					'template-parts/header/brand',
					null,
					['variant' => 'inverse']
				);
				?>

				<h2 class="mt-7 max-w-sm text-xl font-bold leading-9 text-white sm:text-2xl">
					دانش، مسیرهای تازه می‌سازد.
				</h2>

				<p class="mt-3 max-w-md text-sm leading-8 text-slate-400">
					ArrowKeys کتابخانه‌ای برای مطالعه، یادگیری مفاهیم
					و توسعه مهارت‌هاست؛ جایی برای کشف مسیرهای تازه دانش.
				</p>

				<!-- Brand Color Indicators -->
				<div class="mt-6 flex items-center gap-2">
					<span class="h-1.5 w-7 rounded-full bg-brand-yellow"></span>
					<span class="h-1.5 w-7 rounded-full bg-brand-orange"></span>
					<span class="h-1.5 w-7 rounded-full bg-brand-coral"></span>
					<span class="h-1.5 w-7 rounded-full bg-brand-mint"></span>
					<span class="h-1.5 w-7 rounded-full bg-brand-blue"></span>
				</div>

			</div>


			<!-- Library Navigation -->
			<div class="md:col-span-3">

				<h3 class="mb-5 text-sm font-bold text-white">
					کتابخانه
				</h3>

				<?php if ($has_library_menu) : ?>

					<nav aria-label="<?php esc_attr_e('پیوندهای کتابخانه', 'arrowkeys'); ?>">

						<?php
						wp_nav_menu([
							'theme_location' => 'footer_library',
							'container'      => false,
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						]);
						?>

					</nav>

				<?php else : ?>

					<ul class="footer-menu">
						<li>
							<a href="<?php echo esc_url($library_url); ?>">
								همه مطالب آموزشی
							</a>
						</li>

						<li>
							<a href="<?php echo esc_url(home_url('/')); ?>">
								صفحه اصلی
							</a>
						</li>
					</ul>

				<?php endif; ?>

			</div>


			<!-- About Navigation -->
			<div class="md:col-span-3">

				<h3 class="mb-5 text-sm font-bold text-white">
					درباره ArrowKeys
				</h3>

				<?php if ($has_about_menu) : ?>

					<nav aria-label="<?php esc_attr_e('پیوندهای درباره سایت', 'arrowkeys'); ?>">

						<?php
						wp_nav_menu([
							'theme_location' => 'footer_about',
							'container'      => false,
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						]);
						?>

					</nav>

				<?php else : ?>

					<ul class="footer-menu">

						<?php if ($privacy_url) : ?>

							<li>
								<a href="<?php echo esc_url($privacy_url); ?>">
									حریم خصوصی
								</a>
							</li>

						<?php endif; ?>

					</ul>

				<?php endif; ?>

			</div>

		</div>


		<!-- Footer Bottom -->
		<div class="flex flex-col gap-4 border-t border-slate-700/70 py-6 sm:flex-row sm:items-center sm:justify-between">

			<p class="text-xs leading-6 text-slate-400">
				© <?php echo esc_html((string) $year); ?>
				ArrowKeys. تمامی حقوق محفوظ است.
			</p>


			<div class="flex items-center justify-between gap-5 sm:justify-end">

				<?php if ($privacy_url) : ?>

					<a
						href="<?php echo esc_url($privacy_url); ?>"
						class="text-xs text-slate-400 transition-colors hover:text-white"
					>
						حریم خصوصی
					</a>

				<?php endif; ?>


				<a
					href="#page-top"
					class="group inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-300 transition-colors hover:bg-white/5 hover:text-white"
				>
					بازگشت به بالا

					<svg
						xmlns="http://www.w3.org/2000/svg"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1.8"
						stroke-linecap="round"
						stroke-linejoin="round"
						class="h-4 w-4 transition-transform group-hover:-translate-y-1"
						aria-hidden="true"
					>
						<path d="M12 19V5"/>
						<path d="m5 12 7-7 7 7"/>
					</svg>
				</a>

			</div>

		</div>

	</div>

</footer>