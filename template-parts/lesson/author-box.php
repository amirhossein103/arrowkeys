<?php

declare(strict_types=1);

$postId = get_the_ID();

$authorId = (int) get_post_field(
	'post_author',
	$postId
);

$author = get_userdata($authorId);

if (!$author) {
	return;
}

$authorName = $author->display_name;

$authorBio = get_the_author_meta(
	'description',
	$authorId
);

$authorWebsite = get_the_author_meta(
	'user_url',
	$authorId
);

$avatar = get_avatar(
	$authorId,
	80,
	'',
	$authorName,
	[
		'class' => 'h-16 w-16 rounded-full object-cover',
	]
);

?>

<section
	class="mt-12 overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 sm:p-7"
	aria-label="<?php esc_attr_e('درباره نویسنده', 'arrowkeys'); ?>"
>

	<div class="flex flex-col gap-5 sm:flex-row sm:items-center">

		<!-- Avatar -->
		<div class="h-16 w-16 shrink-0 overflow-hidden rounded-full bg-slate-100">

			<?php
			if ($avatar) {
				echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>

		</div>


		<!-- Author Information -->
		<div class="min-w-0 flex-1">

            <span class="text-xs font-semibold text-sky-700">
                <?php esc_html_e('درباره نویسنده محتوا', 'arrowkeys'); ?>
            </span>


			<h2 class="mt-1 text-base font-bold text-ink">
				<?php echo esc_html($authorName); ?>
			</h2>


			<?php if ($authorBio !== '') : ?>

				<p class="mt-2 text-sm leading-8 text-slate-500">
					<?php echo esc_html($authorBio); ?>
				</p>

			<?php else : ?>

				<p class="mt-2 text-sm leading-7 text-slate-500">
					<?php esc_html_e('نویسنده این مطلب آموزشی در ArrowKeys.', 'arrowkeys'); ?>
				</p>

			<?php endif; ?>


			<?php if ($authorWebsite !== '') : ?>

				<a
					href="<?php echo esc_url($authorWebsite); ?>"
					target="_blank"
					rel="noopener noreferrer"
					class="mt-3 inline-flex items-center gap-2 text-xs font-semibold text-sky-700 hover:text-sky-900"
				>
					وب‌سایت نویسنده

					<span aria-hidden="true">↗</span>
				</a>

			<?php endif; ?>

		</div>

	</div>

</section>