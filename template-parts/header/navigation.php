<?php

declare(strict_types=1);

$variant = isset($args['variant'])
	? sanitize_key($args['variant'])
	: 'desktop';

$is_mobile = $variant === 'mobile';

$menu_class = $is_mobile
	? 'primary-menu primary-menu--mobile'
	: 'primary-menu primary-menu--desktop';

$menu_id = 'arrowkeys-primary-' . $variant;

if (has_nav_menu('primary')) {

	wp_nav_menu([
		'theme_location' => 'primary',
		'container'      => false,
		'menu_class'     => $menu_class,
		'menu_id'        => $menu_id,
		'depth'          => 1,
		'fallback_cb'    => false,
	]);

} else {

	$lesson_url = get_post_type_archive_link('lesson');

	$items = [
		__('کتابخانه', 'arrowkeys') => $lesson_url
			?: home_url('/library/'),

		__('موضوعات', 'arrowkeys') => home_url('/subjects/'),

		__('مسیرهای یادگیری', 'arrowkeys') => home_url('/learning-paths/'),
	];

	?>

	<ul
		id="<?php echo esc_attr($menu_id); ?>"
		class="<?php echo esc_attr($menu_class); ?>"
	>
		<?php foreach ($items as $label => $url) : ?>

			<li>
				<a href="<?php echo esc_url($url); ?>">
					<?php echo esc_html($label); ?>
				</a>
			</li>

		<?php endforeach; ?>
	</ul>

	<?php
}