<?php

declare(strict_types=1);

namespace ArrowKeys\Admin;

use ArrowKeys\Content\LessonHtmlImporter;
use WP_Post;
use WP_Error;

final class LessonHtmlMetaBox
{
	private const META_KEY = '_ak_lesson_html_file';

	private const NONCE_NAME = '_ak_lesson_html_nonce';

	private const NONCE_ACTION = 'ak_save_lesson_html';

	private static bool $syncing = false;

	private LessonHtmlImporter $importer;

	public function __construct(LessonHtmlImporter $importer)
	{
		$this->importer = $importer;
	}

	public function register(): void
	{
		add_action(
			'add_meta_boxes_lesson',
			[$this, 'add']
		);

		add_action(
			'save_post_lesson',
			[$this, 'save'],
			10,
			2
		);

		add_action(
			'admin_notices',
			[$this, 'adminNotice']
		);
        add_action('admin_footer-post.php', [$this, 'reloadAfterImport']);
        add_action('admin_footer-post-new.php', [$this, 'reloadAfterImport']);
	}


	public function add(): void
	{
		add_meta_box(
			'ak_lesson_html',
			__('محتوای HTML درس', 'arrowkeys'),
			[$this, 'render'],
			'lesson',
			'normal',
			'high'
		);
	}

	public function render(WP_Post $post): void
	{
		wp_nonce_field(
			self::NONCE_ACTION,
			self::NONCE_NAME
		);

		$filename = (string) get_post_meta(
			$post->ID,
			self::META_KEY,
			true
		);

		$uploads = wp_upload_dir();

		$file = trailingslashit($uploads['basedir'])
		        . 'arrowkeys-lessons/'
		        . sanitize_file_name($filename);

		$exists = (
			$filename !== '' &&
			is_file($file) &&
			is_readable($file)
		);

		$synced_at = (string) get_post_meta(
			$post->ID,
			'_ak_lesson_html_synced_at',
			true
		);

		?>

		<div style="padding: 8px 0;">

			<p>
				<label for="ak-lesson-html-file">
					<strong>
						نام فایل آموزشی
					</strong>
				</label>
			</p>

			<input
				type="text"
				id="ak-lesson-html-file"
				name="<?php echo esc_attr(self::META_KEY); ?>"
				value="<?php echo esc_attr($filename); ?>"
				placeholder="vim.html"
				class="widefat"
				dir="ltr"
			>

			<p class="description">

				محل ذخیره فایل:

				<code>
					wp-content/uploads/arrowkeys-lessons/
				</code>

			</p>


			<div style="margin-top: 16px;">

				<?php if ($exists) : ?>

					<span style="color: #16803c;">
                        ✓ فایل آموزشی موجود است.
                    </span>

				<?php elseif ($filename !== '') : ?>

					<span style="color: #dc2626;">
                        ✕ فایل پیدا نشد.
                    </span>

				<?php endif; ?>

			</div>


			<div style="margin-top: 16px; padding: 14px; background: #f6f7f7; border-radius: 6px;">

				<label>

					<input
						type="checkbox"
						name="ak_import_html"
						value="1"
					>

					<strong>
						Import / به‌روزرسانی محتوای HTML
					</strong>

				</label>

				<p class="description">
					با فعال کردن این گزینه، محتوای فعلی
					نوشته با فایل HTML جایگزین می‌شود
					و CSS اختصاصی آن نیز به‌روزرسانی خواهد شد.
				</p>

			</div>


			<?php if ($synced_at !== '') : ?>

				<p class="description">
					آخرین همگام‌سازی:
					<?php echo esc_html($synced_at); ?>
				</p>

			<?php endif; ?>

		</div>

		<?php
	}

	public function save(int $postId, WP_Post $post): void
	{
		if (self::$syncing) {
			return;
		}

		if (
			(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||
			wp_is_post_revision($postId)
		) {
			return;
		}

		if (!current_user_can('edit_post', $postId)) {
			return;
		}

		if (!isset($_POST[self::NONCE_NAME])) {
			return;
		}

		$nonce = $_POST[self::NONCE_NAME];

		if (
			!is_string($nonce) ||
			!wp_verify_nonce(
				sanitize_text_field(wp_unslash($nonce)),
				self::NONCE_ACTION
			)
		) {
			return;
		}


		// Save source filename.
		$rawFilename = $_POST[self::META_KEY] ?? '';

		$filename = is_string($rawFilename)
			? sanitize_file_name(wp_unslash($rawFilename))
			: '';

		if ($filename === '') {

			delete_post_meta($postId, self::META_KEY);

		} else {

			update_post_meta(
				$postId,
				self::META_KEY,
				$filename
			);

		}


		// Import only when explicitly requested.
		if (!isset($_POST['ak_import_html'])) {
			return;
		}


		self::$syncing = true;

		try {

			$result = $this->importer->import(
				$postId,
				$filename
			);

		} finally {

			self::$syncing = false;

		}


		$success = !is_wp_error($result);

		$message = $success
			? 'محتوای HTML با موفقیت وارد و همگام‌سازی شد.'
			: $result->get_error_message();

		set_transient(
			'ak_lesson_import_notice_' . get_current_user_id(),
			[
				'post_id' => $postId,
				'success' => $success,
				'message' => $message,
			],
			60
		);
	}

	public function adminNotice(): void
	{
		$key = 'ak_lesson_import_notice_' . get_current_user_id();

		$notice = get_transient($key);

		if (!is_array($notice)) {
			return;
		}

		delete_transient($key);

		$postId = absint($notice['post_id'] ?? 0);

		if (!$postId || !current_user_can('edit_post', $postId)) {
			return;
		}

		$success = !empty($notice['success']);

		?>

		<div class="notice <?php echo $success ? 'notice-success' : 'notice-error'; ?> is-dismissible">

			<p>
				<?php echo esc_html((string) $notice['message']); ?>
			</p>

		</div>

		<?php
	}

    public function reloadAfterImport(): void
    {
        if (get_current_screen()?->post_type !== 'lesson') {
            return;
        }
        ?>
        <script>
            window.addEventListener('load', function () {
                if (!window.wp?.data?.select('core/edit-post')) return;

                let wasSaving = false;
                let importing = false;

                wp.data.subscribe(function () {
                    const saving = wp.data.select('core/edit-post').isSavingMetaBoxes();

                    if (saving && !wasSaving) {
                        importing = !!document.querySelector('[name="ak_import_html"]:checked');
                    }

                    if (!saving && wasSaving && importing) {
                        importing = false;
                        window.location.reload();
                    }

                    wasSaving = saving;
                });
            });
        </script>
        <?php
    }
}