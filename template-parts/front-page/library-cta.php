<?php

$archiveUrl = $args['archive_url'] ?? home_url('/');

?>

<section class="bg-white pb-16 sm:pb-20">

	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

		<div class="
            relative overflow-hidden
            rounded-3xl border border-sky-100
            bg-[#EFF6FF] px-6 py-10
            text-center sm:px-10 sm:py-14
        ">

			<div
				aria-hidden="true"
				class="
                    pointer-events-none absolute
                    -right-20 -top-20 h-64 w-64
                    rounded-full bg-[#60B5FF]/15 blur-3xl
                "
			></div>

			<div class="
                relative mx-auto max-w-2xl
            ">
                <div class="inline-flex items-center gap-3 rounded-full border border-slate-200/80 bg-white px-4 py-2.5 shadow-sm shadow-slate-900/5">
    <span class="flex items-center gap-1" aria-hidden="true">
        <span class="h-1.5 w-1.5 rounded-full bg-[#FFE588]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#F79D65]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#F35252]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#5EF2D5]"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-[#60B5FF]"></span>
    </span>
                    <span class="text-[10px] font-extrabold tracking-[0.12em] text-slate-600 sm:text-xs">YOUR NEXT STEP STARTS HERE</span>
                </div>


                <h2 class="
                    mt-5 text-2xl font-black
                    leading-[1.7] text-[#18212F]
                    sm:text-3xl
                ">
					مسیر یادگیری خودت را پیدا کن.
				</h2>

				<p class="
                    mx-auto mt-3 max-w-xl
                    text-sm leading-8 text-slate-600
                ">
					همه درس‌ها و موضوعات آموزشی را ببین،
					موضوع موردعلاقه‌ات را انتخاب کن
					و یادگیری را شروع کن.
				</p>

				<a
					href="<?php echo esc_url($archiveUrl); ?>"
					class="
                        mt-7 inline-flex items-center
                        justify-center gap-3
                        rounded-xl bg-[#1976D2]
                        px-7 py-3.5 text-sm
                        font-bold text-white
                        shadow-lg shadow-sky-900/10
                        transition-all duration-200
                        hover:-translate-y-0.5
                        hover:bg-[#1565C0]
                        hover:shadow-xl
                        focus-visible:outline-none
                        focus-visible:ring-4
                        focus-visible:ring-sky-200
                    "
				>
					ورود به کتابخانه

					<span aria-hidden="true">←</span>
				</a>

			</div>

		</div>

	</div>

</section>