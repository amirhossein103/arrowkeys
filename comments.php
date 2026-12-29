<?php

if ( post_password_required() ) {
	return;
}

$comment_count = get_comments_number();


$required = (bool) get_option( 'require_name_email' );

$required_attr = $required
        ? ' required="required" aria-required="true"'
        : '';

$required_mark = $required
        ? ' <span class="text-rose-500" aria-hidden="true">*</span>'
        : '';

$input_classes = '
    block w-full rounded-xl border border-slate-200
    bg-white px-4 py-3 text-sm text-slate-800
    shadow-sm transition-colors duration-200
    placeholder:text-slate-400
    hover:border-slate-300
    focus:border-sky-400 focus:outline-none
    focus:ring-4 focus:ring-sky-100
';

$label_classes = '
    mb-2 block text-sm font-semibold text-slate-700
';

$fields = [
        'author' => sprintf(
                '
        <p class="comment-form-author m-0 min-w-0">
            <label for="author" class="%1$s">
                نام %2$s
            </label>

            <input
                id="author"
                name="author"
                type="text"
                maxlength="245"
                autocomplete="name"
                placeholder="نام و نام خانوادگی"
                class="%3$s"
                %4$s
            />
        </p>
        ',
                $label_classes,
                $required_mark,
                $input_classes,
                $required_attr
        ),

        'email' => sprintf(
                '
        <p class="comment-form-email m-0 min-w-0">
            <label for="email" class="%1$s">
                آدرس ایمیل %2$s
            </label>

            <input
                id="email"
                name="email"
                type="email"
                maxlength="100"
                autocomplete="email"
                inputmode="email"
                dir="ltr"
                placeholder="name@example.com"
                class="%3$s text-left"
                %4$s
            />
        </p>
        ',
                $label_classes,
                $required_mark,
                $input_classes,
                $required_attr
        ),
];

$comment_field = sprintf(
        '
    <p class="comment-form-comment m-0 min-w-0 md:col-span-2">

        <label for="comment" class="%1$s">
            دیدگاه شما
            <span class="text-rose-500" aria-hidden="true">*</span>
        </label>

        <textarea
            id="comment"
            name="comment"
            rows="6"
            required="required"
            aria-required="true"
            dir="auto"
            placeholder="نظرت درباره این درس چیه؟ سوال، تجربه یا نکته‌ای که می‌تونه به بقیه کمک کنه بنویس..."
            class="%2$s min-h-36 resize-y leading-7"
        ></textarea>

        <span class="mt-2 block text-xs leading-6 text-slate-400">
            لطفاً دیدگاه خود را مرتبط با محتوای درس و با رعایت احترام بنویسید.
        </span>

    </p>
    ',
        $label_classes,
        $input_classes
);
?>

<section
        id="comments"
        class="
        ak-comments mx-auto
        mt-14 mb-16 w-full max-w-7xl
        rounded-3xl border border-slate-200
        bg-white p-5 shadow-sm
        sm:p-7 lg:p-8
    "
>

    <!-- Header -->
    <header class="
        flex flex-wrap items-center justify-between
        gap-4 border-b border-slate-100
        pb-5
    ">

        <div class="flex items-center gap-3">

            <div class="
                flex h-11 w-11 shrink-0 items-center
                justify-center rounded-xl
                bg-sky-50 text-sky-600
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
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                </svg>
            </div>

            <div>
                <h2 class="text-lg font-extrabold text-slate-900 sm:text-xl">
                    دیدگاه‌ها
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    نظرات و تجربه‌های کاربران درباره این درس
                </p>
            </div>

        </div>

        <span class="
            inline-flex min-w-10 items-center
            justify-center rounded-full
            bg-sky-50 px-3 py-1.5
            text-sm font-bold tabular-nums text-sky-700
        ">
            <?php echo esc_html( number_format_i18n( $comment_count ) ); ?>
        </span>

    </header>


    <!-- Comments List -->
    <?php if ( have_comments() ) : ?>

        <div class="
            mt-6
            [&_ol.comment-list]:m-0
            [&_ol.comment-list]:list-none
            [&_ol.comment-list]:space-y-4
            [&_li.comment]:list-none
            [&_.comment-body]:rounded-2xl
            [&_.comment-body]:border
            [&_.comment-body]:border-slate-200
            [&_.comment-body]:bg-slate-50/50
            [&_.comment-body]:p-5
            [&_.comment-body]:transition-colors
            [&_.comment-body:hover]:border-slate-300
            [&_.comment-author]:flex
            [&_.comment-author]:items-center
            [&_.comment-author]:gap-3
            [&_.avatar]:rounded-full
            [&_.avatar]:ring-2
            [&_.avatar]:ring-white
            [&_.comment-author_.fn]:text-sm
            [&_.comment-author_.fn]:font-bold
            [&_.comment-author_.fn]:text-slate-800
            [&_.comment-metadata]:mt-1
            [&_.comment-metadata]:text-xs
            [&_.comment-metadata]:text-slate-400
            [&_.comment-content]:mt-4
            [&_.comment-content]:text-sm
            [&_.comment-content]:leading-8
            [&_.comment-content]:text-slate-600
            [&_.comment-content_p]:my-0
            [&_.reply]:mt-3
            [&_.comment-reply-link]:inline-flex
            [&_.comment-reply-link]:rounded-lg
            [&_.comment-reply-link]:bg-sky-50
            [&_.comment-reply-link]:px-3
            [&_.comment-reply-link]:py-1.5
            [&_.comment-reply-link]:text-xs
            [&_.comment-reply-link]:font-bold
            [&_.comment-reply-link]:text-sky-700
            [&_.comment-reply-link:hover]:bg-sky-100
            [&_ul.children]:mt-4
            [&_ul.children]:me-5
        ">

            <?php
            wp_list_comments([
                    'style'             => 'ol',
                    'type'              => 'comment',
                    'short_ping'        => true,
                    'avatar_size'       => 48,
                    'max_depth'         => 3,
                    'reverse_top_level' => false,
            ]);
            ?>

        </div>


        <!-- Pagination -->
        <?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>

            <nav class="
                mt-6 flex flex-wrap items-center
                justify-center gap-2 border-t
                border-slate-100 pt-5
                [&_.page-numbers]:rounded-lg
                [&_.page-numbers]:border
                [&_.page-numbers]:border-slate-200
                [&_.page-numbers]:px-3
                [&_.page-numbers]:py-2
                [&_.page-numbers]:text-sm
                [&_.page-numbers]:text-slate-600
                [&_.page-numbers.current]:border-sky-600
                [&_.page-numbers.current]:bg-sky-600
                [&_.page-numbers.current]:text-white
                [&_a.page-numbers:hover]:border-sky-200
                [&_a.page-numbers:hover]:bg-sky-50
            ">

                <?php
                paginate_comments_links([
                        'prev_text' => 'دیدگاه‌های جدیدتر',
                        'next_text' => 'دیدگاه‌های قدیمی‌تر',
                ]);
                ?>

            </nav>

        <?php endif; ?>


    <?php else : ?>

        <!-- Empty State -->
        <div class="
            mt-7 flex flex-col items-center
            justify-center rounded-2xl
            border border-dashed border-slate-200
            bg-slate-50/70 px-5 py-10
            text-center sm:py-14
        ">

            <div class="
                mb-4 flex h-14 w-14
                items-center justify-center
                rounded-2xl bg-white
                text-slate-400 shadow-sm
                ring-1 ring-slate-200
            ">

                <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-7 w-7"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                >
                    <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                </svg>

            </div>

            <h3 class="
                text-base font-bold text-slate-800
            ">
                هنوز دیدگاهی ثبت نشده!
            </h3>

            <p class="
                mt-2 max-w-md text-sm
                leading-7 text-slate-500
            ">
                این درس هنوز دیدگاهی ندارد.
                تجربه یا پرسشت را با دیگران به اشتراک بگذار
                و شروع‌کننده این گفتگو باش.
            </p>

        </div>

    <?php endif; ?>

    <?php if ( comments_open() ) : ?>

        <?php
        comment_form([
                'id_form'     => 'ak-comment-form',
                'id_submit'   => 'ak-comment-submit',

                'class_container' => '
            ak-comment-form-shell
            bg-white mt-7
            sm:pt-7
        ',

                'class_form' => '
            ak-comment-form
            grid grid-cols-1 gap-5 md:grid-cols-2
        ',

                'fields'        => $fields,
                'comment_field' => $comment_field,

                'title_reply'    => 'دیدگاه خود را بنویسید',
                'title_reply_to' => 'پاسخ به %s',

                'title_reply_before' => '
            <h3
                id="reply-title"
                class="mb-2 text-xl font-extrabold tracking-tight text-slate-900"
            >
        ',

                'title_reply_after' => '</h3>',

                'cancel_reply_before' => '
            <span class="ms-2 text-xs font-medium text-slate-500 [&_a]:text-sky-700">
        ',

                'cancel_reply_after' => '</span>',

                'cancel_reply_link' => 'لغو پاسخ',

                'comment_notes_before' => '
            <p class="md:col-span-2 rounded-xl bg-slate-50 px-4 py-3 text-xs leading-7 text-slate-500">
                ایمیل شما در سایت نمایش داده نمی‌شود.
                فیلدهای ستاره‌دار الزامی هستند.
            </p>
        ',

                'comment_notes_after' => '',

                'label_submit' => 'ارسال دیدگاه',

                'class_submit' => '
            inline-flex items-center justify-center gap-2
            rounded-xl bg-[#1976D2] px-6 py-3
            text-sm font-bold text-white
            shadow-sm transition-all duration-200
            hover:-translate-y-0.5 hover:bg-[#1565C0]
            hover:shadow-md
            focus-visible:outline-none
            focus-visible:ring-4 focus-visible:ring-sky-200
            cursor-pointer
        ',

                'submit_button' => '
            <button
                name="%1$s"
                type="submit"
                id="%2$s"
                class="%3$s"
                value="%4$s"
            >
                <span>%4$s</span>

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M19 12H5" />
                    <path d="m12 19-7-7 7-7" />
                </svg>
            </button>
        ',

                'submit_field' => '
            <div class="
                md:col-span-2 flex flex-col gap-4
                border-t border-slate-100 pt-5
                sm:flex-row sm:items-center sm:justify-between
            ">
                <p class="m-0 text-xs leading-6 text-slate-400">
                    از اشتراک‌گذاری اطلاعات شخصی در دیدگاه خودداری کنید.
                </p>

                %1$s
                %2$s
            </div>
        ',

                'format' => 'html5',
        ]);
        ?>

    <?php else : ?>

        <?php if ( $comment_count > 0 ) : ?>
            <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">
                امکان ثبت دیدگاه جدید برای این درس وجود ندارد.
            </p>
        <?php endif; ?>

    <?php endif; ?>

</section>