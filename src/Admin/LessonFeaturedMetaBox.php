<?php

declare(strict_types=1);

namespace ArrowKeys\Admin;

use WP_Post;

final class LessonFeaturedMetaBox
{
	private const META_KEY = '_ak_lesson_featured';

	public function register(): void
	{
		add_action(
			'add_meta_boxes_lesson',
			[$this, 'addMetaBox']
		);

		add_action(
			'save_post_lesson',
			[$this, 'save'],
			10,
			2
		);
	}

	public function addMetaBox(): void
	{
		if (!current_user_can('edit_others_posts')) {
			return;
		}

		add_meta_box(
			'ak_lesson_featured',
			__('درس منتخب صفحه اصلی', 'arrowkeys'),
			[$this, 'render'],
			'lesson',
			'side',
			'high'
		);
	}

	public function render(WP_Post $post): void
	{
		if (!current_user_can('edit_others_posts')) {
			return;
		}

		wp_nonce_field(
			'ak_save_lesson_featured',
			'ak_lesson_featured_nonce'
		);

		$isFeatured = get_post_meta(
			              $post->ID,
			              self::META_KEY,
			              true
		              ) === '1';
		?>

		<label style="display:flex;align-items:flex-start;gap:8px;">
			<input
				type="checkbox"
				name="ak_lesson_featured"
				value="1"
				<?php checked($isFeatured); ?>
			>

			<span>
                نمایش این درس به‌عنوان درس منتخب صفحه اصلی
            </span>
		</label>

		<p class="description">
			در هر زمان فقط یک درس می‌تواند منتخب صفحه اصلی باشد.
		</p>

		<?php
	}

	public function save(int $postId, WP_Post $post): void
	{
		if (
			$post->post_type !== 'lesson' ||
			wp_is_post_autosave($postId) ||
			wp_is_post_revision($postId)
		) {
			return;
		}

		if (
			!isset($_POST['ak_lesson_featured_nonce']) ||
			!is_string($_POST['ak_lesson_featured_nonce'])
		) {
			return;
		}

		$nonce = sanitize_text_field(
			wp_unslash($_POST['ak_lesson_featured_nonce'])
		);

		if (
			!wp_verify_nonce(
				$nonce,
				'ak_save_lesson_featured'
			) ||
			!current_user_can('edit_others_posts')
		) {
			return;
		}

		$isFeatured = (
			isset($_POST['ak_lesson_featured']) &&
			(string) wp_unslash($_POST['ak_lesson_featured']) === '1'
		);

		if (!$isFeatured) {
			delete_post_meta($postId, self::META_KEY);
			return;
		}

		// Remove the featured flag from all other lessons.
		$otherFeaturedIds = get_posts([
			'post_type'      => 'lesson',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'post__not_in'   => [$postId],
			'meta_key'       => self::META_KEY,
			'meta_value'     => '1',
		]);

		foreach ($otherFeaturedIds as $otherId) {
			delete_post_meta(
				(int) $otherId,
				self::META_KEY
			);
		}

		update_post_meta(
			$postId,
			self::META_KEY,
			'1'
		);
	}
}