<?php

$aboutUrl = $args['about_url'] ?? '';
$archiveUrl = get_post_type_archive_link('lesson');

?>

<section class="relative overflow-hidden border-y border-slate-100 bg-[#F8FAFC]">

    <!-- Brand Color Accent -->
    <div class="flex h-1 w-full" aria-hidden="true">
        <span class="flex-1 bg-[#FFE588]"></span>
        <span class="flex-1 bg-[#F79D65]"></span>
        <span class="flex-1 bg-[#F35252]"></span>
        <span class="flex-1 bg-[#5EF2D5]"></span>
        <span class="flex-1 bg-[#60B5FF]"></span>
    </div>

    <div class="
        relative mx-auto grid max-w-7xl
        grid-cols-1 items-center gap-12
        px-4 py-16 sm:px-6 sm:py-20
        lg:grid-cols-[1.1fr_0.9fr]
        lg:gap-16 lg:py-24
    ">

        <!-- About Content -->

        <div class="relative z-10">

            <div class="
                mb-7 inline-flex items-center gap-3
                rounded-full border border-slate-200
                bg-white px-4 py-2.5
                shadow-sm shadow-slate-900/5
            ">

                <span class="flex items-center gap-1" aria-hidden="true">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#FFE588]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#F79D65]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#F35252]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#5EF2D5]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-[#60B5FF]"></span>
                </span>

                <span class="
                    text-[10px] font-extrabold
                    tracking-[0.12em] text-slate-600
                    sm:text-xs
                ">
                    ABOUT ARROWKEYS
                </span>

            </div>


            <h2 class="
                max-w-2xl text-3xl font-black
                leading-[1.8] tracking-tight
                text-[#18212F]
                sm:text-4xl lg:text-[2.8rem]
            ">
                یادگیری از یک
                <span class="relative inline-block text-[#1976D2]">
                    سؤال خوب
                </span>
                شروع می‌شود.
            </h2>


            <p class="
                mt-6 max-w-2xl
                text-sm leading-9 text-slate-600
                sm:text-base
            ">
                ArrowKeys یک کتابخانه آموزشی برای کشف و یادگیری
                موضوعات فنی و مهارتی است. اینجا می‌توانی به‌جای
                پراکنده‌خوانی، مفاهیم را در قالب درس‌هایی منظم،
                همراه با مثال‌ها و توضیحات کاربردی دنبال کنی.
            </p>

            <p class="
                mt-3 max-w-2xl
                text-sm leading-9 text-slate-500
            ">
                از یک مفهوم ساده تا موضوعات پیچیده‌تر؛
                هر درس فرصتی است برای فهمیدن چیزی که قبلاً
                شاید فقط نامش را شنیده بودی.
            </p>


            <div class="
                mt-8 flex flex-wrap
                items-center gap-5
            ">

                <?php if ($aboutUrl) : ?>

                    <a
                            href="<?php echo esc_url($aboutUrl); ?>"
                            class="
                            inline-flex items-center
                            gap-3 rounded-xl
                            bg-[#18212F] px-5 py-3.5
                            text-sm font-bold text-white
                            transition-colors duration-200
                            hover:bg-[#26364A]
                            focus-visible:outline-none
                            focus-visible:ring-4
                            focus-visible:ring-slate-300
                        "
                    >
                        بیشتر درباره ArrowKeys

                        <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 transition-transform group-hover:translate-x-[-3px]"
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
                    </a>

                <?php endif; ?>


                <?php if ($archiveUrl) : ?>

                    <a
                            href="<?php echo esc_url($archiveUrl); ?>"
                            class="
                            inline-flex items-center gap-2
                            text-sm font-bold
                            text-slate-600 transition
                            hover:text-[#1976D2]
                        "
                    >
                        گشت‌وگذار در درس‌ها

                        <span aria-hidden="true">←</span>
                    </a>

                <?php endif; ?>

            </div>

        </div>


        <!-- ArrowKeys Brand Visual -->

        <div class="
            relative mx-auto flex w-full
            max-w-lg items-center justify-center
            py-8 lg:py-0
        ">

            <!-- Decorative Grid -->

            <div
                    aria-hidden="true"
                    class="
                    absolute inset-0
                    bg-[radial-gradient(#CBD5E1_1px,transparent_1px)]
                    bg-[size:22px_22px]
                    opacity-40
                    [mask-image:radial-gradient(ellipse_at_center,black,transparent_72%)]
                "
            ></div>


            <!-- Main Brand Mark -->

            <div class="
                relative flex aspect-square
                w-full max-w-[330px]
                items-center justify-center
            ">

                <div
                        aria-hidden="true"
                        class="
                        absolute inset-[12%]
                        rounded-full border border-dashed
                        border-slate-300/80
                    "
                ></div>

                <div
                        aria-hidden="true"
                        class="
                        absolute inset-[24%]
                        rounded-full border border-slate-200
                    "
                ></div>


                <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 160 160"
                        class="relative h-[70%] w-[70%] overflow-visible"
                        fill="none"
                        aria-label="نشان چهارجهته ArrowKeys"
                        role="img"
                >

                    <!-- Up Arrow -->

                    <path
                            d="M80 61V24"
                            stroke="#FFE588"
                            stroke-width="9"
                            stroke-linecap="round"
                    />

                    <path
                            d="M64 40L80 24L96 40"
                            stroke="#FFE588"
                            stroke-width="9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    />


                    <!-- Right Arrow -->

                    <path
                            d="M99 80H136"
                            stroke="#F79D65"
                            stroke-width="9"
                            stroke-linecap="round"
                    />

                    <path
                            d="M120 64L136 80L120 96"
                            stroke="#F79D65"
                            stroke-width="9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    />


                    <!-- Down Arrow -->

                    <path
                            d="M80 99V136"
                            stroke="#F35252"
                            stroke-width="9"
                            stroke-linecap="round"
                    />

                    <path
                            d="M64 120L80 136L96 120"
                            stroke="#F35252"
                            stroke-width="9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    />


                    <!-- Left Arrow -->

                    <path
                            d="M61 80H24"
                            stroke="#5EF2D5"
                            stroke-width="9"
                            stroke-linecap="round"
                    />

                    <path
                            d="M40 64L24 80L40 96"
                            stroke="#5EF2D5"
                            stroke-width="9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                    />


                    <!-- Center Accent -->

                    <rect
                            x="72"
                            y="72"
                            width="16"
                            height="16"
                            rx="4"
                            fill="#60B5FF"
                            transform="rotate(45 80 80)"
                    />

                </svg>


                <!-- Floating Brand Labels -->

                <div class="
                    absolute -right-2 top-[16%]
                    rotate-3 border border-slate-200
                    bg-white px-3 py-2
                    shadow-sm
                ">
                    <span class="
                        text-[10px] font-extrabold
                        tracking-widest text-slate-500
                    ">
                        EXPLORE
                    </span>
                </div>


                <div class="
                    absolute -bottom-1 left-[5%]
                    -rotate-3 border border-slate-200
                    bg-white px-3 py-2
                    shadow-sm
                ">
                    <span class="
                        text-[10px] font-extrabold
                        tracking-widest text-slate-500
                    ">
                        DISCOVER
                    </span>
                </div>

            </div>

        </div>

    </div>

</section>