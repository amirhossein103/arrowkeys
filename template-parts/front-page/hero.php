<?php

$archive_url = $args['archive_url'] ?? home_url('/');
$lesson_count = (int) ($args['lesson_count'] ?? 0);

?>

<section class="
    relative isolate overflow-hidden
    bg-[#F8FAFC]
">

	<div
		aria-hidden="true"
		class="
            pointer-events-none absolute -left-40 -top-32
            h-96 w-96 rounded-full bg-sky-100/70 blur-3xl
        "
	></div>

	<div
		aria-hidden="true"
		class="
            pointer-events-none absolute -bottom-48 right-0
            h-96 w-96 rounded-full bg-[#5EF2D5]/15 blur-3xl
        "
	></div>


	<div class="
        relative mx-auto grid max-w-7xl
        grid-cols-1 items-center gap-12
        px-4 py-16 sm:px-6 sm:py-20
        lg:grid-cols-2 lg:gap-16 lg:py-28
    ">

		<!-- Hero Content -->

		<div class="max-w-2xl">
            <div class="inline-flex items-center gap-3 rounded-full border border-slate-200/80 bg-white px-4 py-2.5 shadow-sm shadow-slate-900/5">
    <span class="flex items-center gap-1" aria-hidden="true">
        <span class="h-1.5 w-1.5 rounded-full bg-[#FFE588]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#F79D65]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#F35252]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#5EF2D5]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#60B5FF]"></span>
    </span>
                <span class="text-[10px] font-extrabold tracking-[0.12em] text-slate-600 sm:text-xs">ARROWKEYS LEARNING LIBRARY</span>
            </div>


			<h1 class="
                text-4xl font-black leading-[1.55]
                tracking-tight text-[#18212F]
                sm:text-5xl lg:text-[3.5rem]
            ">
				مسیر یادگیریت رو

				<span class="
                    relative inline-block
                    text-[#1976D2]
                ">
                    پیدا کن.
                </span>
			</h1>


			<p class="
                mt-6 max-w-xl text-base
                leading-9 text-slate-600 sm:text-lg
            ">
				مفاهیم، ابزارها و مهارت‌های کاربردی را
				با درس‌های ساختارمند و قابل‌فهم یاد بگیر.
				هر موضوع می‌تواند شروع یک مسیر تازه باشد.
			</p>


			<!-- Search -->

			<form
				role="search"
				method="get"
				action="<?php echo esc_url(home_url('/')); ?>"
				class="
                    mt-8 flex flex-col gap-2
                    rounded-2xl border border-slate-200
                    bg-white p-2 shadow-lg shadow-slate-900/5
                    sm:flex-row sm:items-center
                "
			>

				<label for="ak-home-search" class="sr-only">
					جستجو در درس‌ها
				</label>

				<div class="
                    flex min-w-0 flex-1 items-center gap-3
                    px-3
                ">

					<svg
						xmlns="http://www.w3.org/2000/svg"
						class="h-5 w-5 shrink-0 text-slate-400"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="1.8"
						stroke-linecap="round"
						stroke-linejoin="round"
						aria-hidden="true"
					>
						<circle cx="11" cy="11" r="8"/>
						<path d="m21 21-4.35-4.35"/>
					</svg>

					<input
						id="ak-home-search"
						type="search"
						name="s"
						placeholder="دنبال چه چیزی می‌گردی؟"
						class="
                            min-w-0 w-full border-0
                            bg-transparent py-3 text-sm
                            text-slate-800 outline-none
                            placeholder:text-slate-400
                            focus:ring-0
                        "
					>

				</div>

				<input
					type="hidden"
					name="post_type"
					value="lesson"
				>

				<button
					type="submit"
					class="
                        inline-flex items-center justify-center
                        gap-2 rounded-xl bg-[#1976D2]
                        px-6 py-3.5 text-sm font-bold
                        text-white transition
                        hover:bg-[#1565C0]
                        focus-visible:outline-none
                        focus-visible:ring-4
                        focus-visible:ring-sky-200
                    "
				>
					جستجوی درس‌ها

					<svg
						xmlns="http://www.w3.org/2000/svg"
						class="h-4 w-4 scale-[-1]"
						viewBox="0 0 24 24"
						fill="none"
						stroke="currentColor"
						stroke-width="2"
						stroke-linecap="round"
						stroke-linejoin="round"
						aria-hidden="true"
					>
						<path d="M5 12h14"/>
						<path d="m12 5 7 7-7 7"/>
					</svg>
				</button>

			</form>


			<div class="
                mt-5 flex flex-wrap items-center
                gap-x-6 gap-y-3
            ">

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

				<?php if ($lesson_count > 0) : ?>

					<span class="
                        text-sm text-slate-400
                    ">
                        <?php
                        echo esc_html(
	                        number_format_i18n($lesson_count)
                        );
                        ?>
                        درس منتشرشده
                    </span>

				<?php endif; ?>

			</div>

		</div>


		<!-- Hero Visual -->

		<div class="relative mx-auto w-full max-w-xl">

			<div
				aria-hidden="true"
				class="
                    absolute inset-8 rounded-full
                    bg-sky-100/80 blur-3xl
                "
			></div>

			<div class="
                relative rounded-[2rem]
                border border-slate-200/80
                bg-white p-5 shadow-2xl
                shadow-slate-900/10 sm:p-7
            ">

				<div class="
                    flex items-center justify-between
                    border-b border-slate-100
                    pb-5
                ">

					<div class="flex items-center gap-2">

						<div class="flex gap-1">
							<span class="h-2.5 w-2.5 rounded-full bg-[#F35252]"></span>
							<span class="h-2.5 w-2.5 rounded-full bg-[#F79D65]"></span>
							<span class="h-2.5 w-2.5 rounded-full bg-[#FFE588]"></span>
						</div>

						<span class="
                            text-[10px] font-bold
                            tracking-[0.16em]
                            text-slate-400
                        ">
                            LEARNING PATH
                        </span>

					</div>

					<span class="
                        rounded-full bg-slate-100
                        px-3 py-1 text-[10px]
                        font-bold text-slate-500
                    ">
                        EXPLORE
                    </span>

				</div>


				<div class="
                    mt-5 grid grid-cols-2 gap-3
                ">

					<div class="
                        rounded-2xl bg-[#EAF5FF]
                        p-4 sm:p-5
                    ">
						<div class="
                            mb-5 flex h-10 w-10
                            items-center justify-center
                            rounded-xl bg-white text-[#1976D2]
                        ">
							<svg
								xmlns="http://www.w3.org/2000/svg"
								class="h-5 w-5"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1.8"
								stroke-linecap="round"
								stroke-linejoin="round"
								aria-hidden="true"
							>
								<path d="m16 18 6-6-6-6"/>
								<path d="m8 6-6 6 6 6"/>
								<path d="m14 4-4 16"/>
							</svg>
						</div>

						<p class="text-sm font-extrabold text-slate-800">
							ابزارها و فناوری‌ها
						</p>

						<p class="mt-1 text-xs text-slate-500">
							یادگیری مهارت‌های فنی
						</p>
					</div>


					<div class="
                        rounded-2xl bg-[#E9FBF7]
                        p-4 sm:p-5
                    ">
						<div class="
                            mb-5 flex h-10 w-10
                            items-center justify-center
                            rounded-xl bg-white text-[#149C83]
                        ">
							<svg
								xmlns="http://www.w3.org/2000/svg"
								class="h-5 w-5"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1.8"
								stroke-linecap="round"
								stroke-linejoin="round"
								aria-hidden="true"
							>
								<ellipse cx="12" cy="5" rx="9" ry="3"/>
								<path d="M3 5v14c0 1.66 4.03 3 9 3s9-1.34 9-3V5"/>
								<path d="M3 12c0 1.66 4.03 3 9 3s9-1.34 9-3"/>
							</svg>
						</div>

						<p class="text-sm font-extrabold text-slate-800">
							مفاهیم عمیق
						</p>

						<p class="mt-1 text-xs text-slate-500">
							درک بهتر دنیای فناوری
						</p>
					</div>


					<div class="
                        rounded-2xl bg-[#FFF5E9]
                        p-4 sm:p-5
                    ">
						<div class="
                            mb-5 flex h-10 w-10
                            items-center justify-center
                            rounded-xl bg-white text-[#D97736]
                        ">
							<svg
								xmlns="http://www.w3.org/2000/svg"
								class="h-5 w-5"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1.8"
								stroke-linecap="round"
								stroke-linejoin="round"
								aria-hidden="true"
							>
								<path d="M12 3v3"/>
								<path d="M12 18v3"/>
								<path d="m4.22 4.22 2.12 2.12"/>
								<path d="m17.66 17.66 2.12 2.12"/>
								<path d="M3 12h3"/>
								<path d="M18 12h3"/>
								<path d="m4.22 19.78 2.12-2.12"/>
								<path d="m17.66 6.34 2.12-2.12"/>
								<circle cx="12" cy="12" r="5"/>
							</svg>
						</div>

						<p class="text-sm font-extrabold text-slate-800">
							ایده‌های تازه
						</p>

						<p class="mt-1 text-xs text-slate-500">
							کشف مسیرهای جدید
						</p>
					</div>


					<div class="
                        rounded-2xl bg-[#FFF0F0]
                        p-4 sm:p-5
                    ">
						<div class="
                            mb-5 flex h-10 w-10
                            items-center justify-center
                            rounded-xl bg-white text-[#F35252]
                        ">
							<svg
								xmlns="http://www.w3.org/2000/svg"
								class="h-5 w-5"
								viewBox="0 0 24 24"
								fill="none"
								stroke="currentColor"
								stroke-width="1.8"
								stroke-linecap="round"
								stroke-linejoin="round"
								aria-hidden="true"
							>
								<path d="M12 3v18"/>
								<path d="m5 10 7-7 7 7"/>
								<path d="M5 14h14"/>
							</svg>
						</div>

						<p class="text-sm font-extrabold text-slate-800">
							پیشرفت مستمر
						</p>

						<p class="mt-1 text-xs text-slate-500">
							قدم‌به‌قدم جلو برو
						</p>
					</div>

				</div>


				<div class="
                    mt-4 flex items-center gap-3
                    rounded-2xl bg-[#18212F]
                    px-4 py-4
                ">

					<div class="
                        flex h-10 w-10 shrink-0
                        items-center justify-center
                        rounded-xl bg-white/10
                        text-[#5EF2D5]
                    ">
						<svg
							xmlns="http://www.w3.org/2000/svg"
							class="h-5 w-5"
							viewBox="0 0 24 24"
							fill="none"
							stroke="currentColor"
							stroke-width="1.8"
							stroke-linecap="round"
							stroke-linejoin="round"
							aria-hidden="true"
						>
							<path d="M12 3v18"/>
							<path d="m5 10 7-7 7 7"/>
							<path d="m5 14 7 7 7-7"/>
						</svg>
					</div>

					<div>
						<p class="
                            text-sm font-bold text-white
                        ">
							هر مسیر، یک فرصت یادگیری
						</p>

						<p class="
                            mt-1 text-xs text-slate-400
                        ">
							از یک موضوع شروع کن و جلو برو.
						</p>
					</div>

				</div>

			</div>

		</div>

	</div>

</section>