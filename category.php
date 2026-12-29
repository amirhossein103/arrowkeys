<?php

declare(strict_types=1);

get_header();

$description = category_description();

get_template_part(
	'template-parts/archive/listing',
	null,
	[
		'eyebrow' => __('دسته‌بندی مطالب', 'arrowkeys'),

		'title' => single_cat_title('', false)
			?: __('مطالب آموزشی', 'arrowkeys'),

		'description' => $description,

		'taxonomy' => 'category',

		'show_children' => true,
	]
);

get_footer();