<?php
/**
 * ArrowKeys Front Page
 *
 * @package ArrowKeys
 */

get_header();

/**
 * ---------------------------------------------------------
 * Subjects
 * ---------------------------------------------------------
 */

$subject_terms = [];

if (taxonomy_exists('subject')) {
	$terms = get_terms([
		'taxonomy'   => 'subject',
		'hide_empty' => true,
		'number'     => 6,
		'orderby'    => 'count',
		'order'      => 'DESC',
	]);

	if (!is_wp_error($terms)) {
		$subject_terms = $terms;
	}
}

/**
 * ---------------------------------------------------------
 * Featured Lesson
 * ---------------------------------------------------------
 *
 * First priority: manually selected lesson.
 * Fallback: latest published lesson.
 */

$featured_posts = get_posts([
	'post_type'           => 'lesson',
	'post_status'         => 'publish',
	'posts_per_page'      => 1,
	'meta_key'            => '_ak_lesson_featured',
	'meta_value'          => '1',
	'orderby'             => [
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	],
	'ignore_sticky_posts' => true,
]);

$is_curated_featured = !empty($featured_posts);

if (!$is_curated_featured) {
	$featured_posts = get_posts([
		'post_type'           => 'lesson',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	]);
}

$featured_lesson = $featured_posts[0] ?? null;

$featured_id = $featured_lesson instanceof WP_Post
	? $featured_lesson->ID
	: 0;

/**
 * ---------------------------------------------------------
 * Supporting Lessons
 * ---------------------------------------------------------
 */

$supporting_lessons = [];

if ($featured_id) {
	$supporting_lessons = get_posts([
		'post_type'           => 'lesson',
		'post_status'         => 'publish',
		'posts_per_page'      => 2,
		'post__not_in'        => [$featured_id],
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
	]);
}

/**
 * ---------------------------------------------------------
 * Latest Lessons
 * ---------------------------------------------------------
 */

$exclude_ids = [];

if ($featured_id) {
	$exclude_ids[] = $featured_id;
}

foreach ($supporting_lessons as $lesson) {
	$exclude_ids[] = $lesson->ID;
}

$latest_lessons = get_posts([
	'post_type'           => 'lesson',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'post__not_in'        => $exclude_ids,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'ignore_sticky_posts' => true,
]);

/**
 * ---------------------------------------------------------
 * Global Data
 * ---------------------------------------------------------
 */

$archive_url = get_post_type_archive_link('lesson');

if (!$archive_url) {
	$archive_url = home_url('/');
}

$about_page = get_page_by_path('about');

$about_url = $about_page
	? get_permalink($about_page)
	: '';

$count_object = wp_count_posts('lesson');

$published_lesson_count = (
	$count_object &&
	isset($count_object->publish)
)
	? (int) $count_object->publish
	: 0;

?>

	<main id="primary" class="ak-front-page overflow-hidden">

		<?php
		get_template_part(
			'template-parts/front-page/hero',
			null,
			[
				'archive_url' => $archive_url,
				'lesson_count' => $published_lesson_count,
			]
		);

		get_template_part(
			'template-parts/front-page/subjects',
			null,
			[
				'terms'       => $subject_terms,
				'archive_url' => $archive_url,
			]
		);

		get_template_part(
			'template-parts/front-page/featured-lessons',
			null,
			[
				'featured_lesson'    => $featured_lesson,
				'is_curated_featured' => $is_curated_featured,
				'supporting_lessons' => $supporting_lessons,
				'archive_url'        => $archive_url,
			]
		);

		get_template_part(
			'template-parts/front-page/latest-lessons',
			null,
			[
				'lessons'     => $latest_lessons,
				'archive_url' => $archive_url,
			]
		);

		get_template_part(
			'template-parts/front-page/about',
			null,
			[
				'about_url' => $about_url,
			]
		);

		/*get_template_part(
			'template-parts/front-page/library-cta',
			null,
			[
				'archive_url' => $archive_url,
			]
		);*/
		?>

	</main>

<?php get_footer(); ?>