<?php

declare(strict_types=1);

namespace ArrowKeys\Admin;

use WP_Post;

final class LessonInfoMetaBox
{
	private const PREFIX = '_ak_lesson_';

	private const LEVELS = [
		'beginner' => 'مبتدی',
		'beginner-intermediate' => 'مبتدی تا متوسط',
		'intermediate' => 'متوسط',
		'advanced' => 'پیشرفته',
	];

	public function register(): void
	{
		add_action(
			'add_meta_boxes_lesson',
			[$this, 'add']
		);

		add_action(
			'save_post_lesson',
			[$this, 'save'],
			20,
			2
		);
	}

	public function add(): void
	{
		add_meta_box(
			'ak_lesson_information',
			__('اطلاعات و مشخصات درس', 'arrowkeys'),
			[$this, 'render'],
			'lesson',
			'normal',
			'high'
		);
	}

	public function render(WP_Post $post): void
	{
		wp_nonce_field(
			'ak_save_lesson_information',
			'ak_lesson_information_nonce'
		);

		$subtitle = get_post_meta(
			$post->ID,
			self::PREFIX . 'subtitle',
			true
		);

		$readingMinutes = get_post_meta(
			$post->ID,
			self::PREFIX . 'reading_minutes',
			true
		);

		$level = get_post_meta(
			$post->ID,
			self::PREFIX . 'level',
			true
		);

		$focus = get_post_meta(
			$post->ID,
			self::PREFIX . 'focus',
			true
		);

		?>

		<div style="max-width: 760px;">

			<!-- Subtitle -->
			<div style="margin-bottom: 20px;">

				<label
					for="ak-lesson-subtitle"
					style="display:block; font-weight:600; margin-bottom:8px;"
				>
					<?php esc_html_e('زیرعنوان درس', 'arrowkeys'); ?>
				</label>

				<input
					type="text"
					id="ak-lesson-subtitle"
					name="ak_lesson_subtitle"
					value="<?php echo esc_attr($subtitle); ?>"
					class="widefat"
					placeholder="مثلاً: از نقطه صفر تا ساخت یک Lakehouse واقعی"
				>

				<p class="description">
					توضیح کوتاهی که زیر عنوان اصلی درس نمایش داده می‌شود.
				</p>

			</div>


			<!-- Reading Time -->
			<div style="margin-bottom: 20px;">

				<label
					for="ak-lesson-reading-minutes"
					style="display:block; font-weight:600; margin-bottom:8px;"
				>
					<?php esc_html_e('زمان مطالعه (دقیقه)', 'arrowkeys'); ?>
				</label>

				<input
					type="number"
					id="ak-lesson-reading-minutes"
					name="ak_lesson_reading_minutes"
					value="<?php echo esc_attr($readingMinutes); ?>"
					min="1"
					max="999"
					step="1"
					class="small-text"
					placeholder="مثلاً 55"
					dir="ltr"
				>

			</div>


			<!-- Level -->
			<div style="margin-bottom: 20px;">

				<label
					for="ak-lesson-level"
					style="display:block; font-weight:600; margin-bottom:8px;"
				>
					<?php esc_html_e('سطح آموزش', 'arrowkeys'); ?>
				</label>

				<select
					id="ak-lesson-level"
					name="ak_lesson_level"
					class="widefat"
				>

					<option value="">
						انتخاب سطح آموزش
					</option>

					<?php foreach (self::LEVELS as $value => $label) : ?>

						<option
							value="<?php echo esc_attr($value); ?>"
							<?php selected($level, $value); ?>
						>
							<?php echo esc_html($label); ?>
						</option>

					<?php endforeach; ?>

				</select>

			</div>


			<!-- Focus -->
			<div style="margin-bottom: 10px;">

				<label
					for="ak-lesson-focus"
					style="display:block; font-weight:600; margin-bottom:8px;"
				>
					<?php esc_html_e('محور اصلی آموزش', 'arrowkeys'); ?>
				</label>

				<input
					type="text"
					id="ak-lesson-focus"
					name="ak_lesson_focus"
					value="<?php echo esc_attr($focus); ?>"
					class="widefat"
					placeholder="مثلاً: مثال‌های Spark و Trino"
				>

				<p class="description">
					یک توضیح کوتاه درباره تمرکز اصلی این آموزش.
				</p>

			</div>

		</div>

		<?php
	}

	public function save(int $postId, WP_Post $post): void
	{
		if (
			!isset($_POST['ak_lesson_information_nonce']) ||
			!is_string($_POST['ak_lesson_information_nonce'])
		) {
			return;
		}

		$nonce = sanitize_text_field(
			wp_unslash($_POST['ak_lesson_information_nonce'])
		);

		if (!wp_verify_nonce(
			$nonce,
			'ak_save_lesson_information'
		)) {
			return;
		}

		if (
			(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||
			wp_is_post_revision($postId) ||
			$post->post_type !== 'lesson' ||
			!current_user_can('edit_post', $postId)
		) {
			return;
		}


		// Subtitle
		$subtitle = isset($_POST['ak_lesson_subtitle'])
		            && is_string($_POST['ak_lesson_subtitle'])
			? sanitize_text_field(
				wp_unslash($_POST['ak_lesson_subtitle'])
			)
			: '';

		$this->saveMeta(
			$postId,
			self::PREFIX . 'subtitle',
			$subtitle
		);


		// Reading Minutes
		$readingMinutes = isset($_POST['ak_lesson_reading_minutes'])
		                  && is_scalar($_POST['ak_lesson_reading_minutes'])
			? absint($_POST['ak_lesson_reading_minutes'])
			: 0;

		$this->saveMeta(
			$postId,
			self::PREFIX . 'reading_minutes',
			$readingMinutes > 0 ? $readingMinutes : ''
		);


		// Level
		$level = isset($_POST['ak_lesson_level'])
		         && is_string($_POST['ak_lesson_level'])
			? sanitize_key(
				wp_unslash($_POST['ak_lesson_level'])
			)
			: '';

		if (!array_key_exists($level, self::LEVELS)) {
			$level = '';
		}

		$this->saveMeta(
			$postId,
			self::PREFIX . 'level',
			$level
		);


		// Focus
		$focus = isset($_POST['ak_lesson_focus'])
		         && is_string($_POST['ak_lesson_focus'])
			? sanitize_text_field(
				wp_unslash($_POST['ak_lesson_focus'])
			)
			: '';

		$this->saveMeta(
			$postId,
			self::PREFIX . 'focus',
			$focus
		);
	}

	private function saveMeta(
		int $postId,
		string $key,
		string|int $value
	): void {

		if ($value === '') {
			delete_post_meta($postId, $key);
			return;
		}

		update_post_meta(
			$postId,
			$key,
			$value
		);
	}
}