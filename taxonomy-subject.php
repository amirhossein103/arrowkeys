<?php

declare(strict_types=1);

get_header();

$term = get_queried_object();

$description = '';

if ($term instanceof WP_Term) {
	$description = term_description(
		$term->term_id,
		$term->taxonomy
	);
}

get_template_part(
	'template-parts/archive/listing',
	null,
	[
		'eyebrow' => __('دسته‌بندی آموزشی', 'arrowkeys'),

		'title' => $term instanceof WP_Term
			? $term->name
			: __('موضوعات آموزشی', 'arrowkeys'),

		'description' => $description,

		'taxonomy' => 'subject',

		'show_children' => true,
	]
);

get_footer();