<?php

declare(strict_types=1);

namespace ArrowKeys\Search;

use WP_Query;

final class Search
{
	public function register(): void
	{
		add_action(
			'pre_get_posts',
			[$this, 'configure']
		);
	}

	public function configure(WP_Query $query): void
	{
		if (is_admin()) {
			return;
		}

		if (!$query->is_main_query() || !$query->is_search()) {
			return;
		}

		$post_types = [];

		foreach (['lesson', 'course'] as $type) {
			if (post_type_exists($type)) {
				$post_types[] = $type;
			}
		}

		if (empty($post_types)) {
			return;
		}

		$query->set('post_type', $post_types);
		$query->set('post_status', 'publish');
	}
}