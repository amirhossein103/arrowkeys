<?php

declare(strict_types=1);

get_header();

$description = get_the_archive_description();

get_template_part(
	'template-parts/archive/listing',
	null,
	[
		'eyebrow' => __('کتابخانه ArrowKeys', 'arrowkeys'),

		'title' => post_type_archive_title('', false)
			?: __('تمام مطالب آموزشی', 'arrowkeys'),

		'description' => $description,

		'taxonomy' => 'subject',

		'show_children' => false,
	]
);

get_footer();