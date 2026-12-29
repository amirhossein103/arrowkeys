<?php

declare(strict_types=1);

namespace ArrowKeys\Content;

final class LessonCodeAssets
{
	private const CSS_META = '_ak_lesson_css';
	private const JS_META  = '_ak_lesson_js';

	public function register(): void
	{
		add_action(
			'wp_enqueue_scripts',
			[$this, 'enqueue'],
			99
		);
	}

	public function enqueue(): void
	{
		if (!is_singular('lesson')) {
			return;
		}

		$postId = get_queried_object_id();

		if (!$postId) {
			return;
		}

		$css = (string) get_post_meta(
			$postId,
			self::CSS_META,
			true
		);
		$js = (string) get_post_meta(
			$postId,
			self::JS_META,
			true
		);


		/*
		 * Lesson CSS
		 * Output: wp_head()
		 */

		if (trim($css) !== '') {

			$styleHandle = 'arrowkeys-lesson-inline-css';

			wp_register_style(
				$styleHandle,
				false,
				[],
				null
			);

			wp_enqueue_style($styleHandle);

			wp_add_inline_style(
				$styleHandle,
				$css
			);
		}


		/*
		 * Lesson JavaScript
		 * Output: wp_head()
		 */

		if (trim($js) !== '') {

			$scriptHandle = 'arrowkeys-lesson-inline-js';

			wp_register_script(
				$scriptHandle,
				false,
				[],
				null,
				false
			);

			wp_enqueue_script($scriptHandle);

			wp_add_inline_script(
				$scriptHandle,
				$js,
				'after'
			);
		}
	}
}