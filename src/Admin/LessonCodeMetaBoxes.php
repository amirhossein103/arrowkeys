<?php

declare(strict_types=1);

namespace ArrowKeys\Admin;

use WP_Post;

final class LessonCodeMetaBoxes
{
	private const CSS_META = '_ak_lesson_css';
	private const JS_META  = '_ak_lesson_js';

	public function register(): void
	{
		add_action(
			'add_meta_boxes_lesson',
			[$this, 'addMetaBoxes']
		);

		add_action(
			'admin_enqueue_scripts',
			[$this, 'enqueueCodeEditors']
		);

		add_action(
			'save_post_lesson',
			[$this, 'save'],
			20,
			2
		);
	}

	public function addMetaBoxes(): void
	{
		add_meta_box(
			'ak_lesson_css',
			__('استایل اختصاصی درس (CSS)', 'arrowkeys'),
			[$this, 'renderCss'],
			'lesson',
			'normal',
			'high'
		);

		add_meta_box(
			'ak_lesson_js',
			__('اسکریپت اختصاصی درس (JavaScript)', 'arrowkeys'),
			[$this, 'renderJs'],
			'lesson',
			'normal',
			'default'
		);
	}

	private function canEditCode(int $postId): bool
	{
		return current_user_can('edit_post', $postId)
		       && (
			       current_user_can('unfiltered_html')
			       || current_user_can('manage_options')
		       );
	}

	public function renderCss(WP_Post $post): void
	{
		wp_nonce_field(
			'ak_save_lesson_css',
			'ak_lesson_css_nonce'
		);

		$css = (string) get_post_meta(
			$post->ID,
			self::CSS_META,
			true
		);

		?>

		<p class="description">
			کد CSS اختصاصی این درس را بدون تگ style وارد کنید.
			تمام انتخابگرها باید به محدوده
			<code>.ak-lesson-document</code>
			محدود باشند.
		</p>

		<?php if (!$this->canEditCode($post->ID)) : ?>

		<p class="notice notice-warning">
			برای ویرایش کدها به دسترسی مدیریتی نیاز دارید.
		</p>

	<?php endif; ?>

		<textarea
			id="ak-lesson-css"
			name="ak_lesson_css"
			rows="20"
			class="widefat code"
			spellcheck="false"
			dir="ltr"
            <?php disabled(!$this->canEditCode($post->ID)); ?>
        ><?php echo esc_textarea($css); ?></textarea>

		<p class="description">
			این CSS فقط در صفحه همین درس بارگذاری خواهد شد.
		</p>

		<?php
	}

	public function renderJs(WP_Post $post): void
	{
		wp_nonce_field(
			'ak_save_lesson_js',
			'ak_lesson_js_nonce'
		);

		$js = (string) get_post_meta(
			$post->ID,
			self::JS_META,
			true
		);

		?>

		<p class="description">
			کد JavaScript اختصاصی این درس را بدون تگ script وارد کنید.
		</p>

		<?php if (!$this->canEditCode($post->ID)) : ?>

		<p class="description">
			برای ویرایش کدها به دسترسی مدیریتی نیاز دارید.
		</p>

	<?php endif; ?>

		<textarea
			id="ak-lesson-js"
			name="ak_lesson_js"
			rows="16"
			class="widefat code"
			spellcheck="false"
			dir="ltr"
            <?php disabled(!$this->canEditCode($post->ID)); ?>
        ><?php echo esc_textarea($js); ?></textarea>

		<p class="description">
			اسکریپت در Head صفحه درس بارگذاری می‌شود.
			برای دسترسی به عناصر HTML از DOMContentLoaded استفاده کنید.
		</p>

		<?php
	}

    public function enqueueCodeEditors(string $hook): void
    {
        if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
            return;
        }

        $screen = get_current_screen();

        if (
                !$screen ||
                $screen->post_type !== 'lesson' ||
                (
                        !current_user_can('unfiltered_html') &&
                        !current_user_can('manage_options')
                )
        ) {
            return;
        }

        $cssSettings = wp_enqueue_code_editor([
                'type' => 'text/css',
                'codemirror' => [
                        'indentUnit'        => 2,
                        'tabSize'           => 2,
                        'lineNumbers'       => true,
                        'lineWrapping'      => true,
                        'matchBrackets'     => true,
                        'autoCloseBrackets' => true,
                        'mode'              => 'css',
                ],
        ]);

        $jsSettings = wp_enqueue_code_editor([
                'type' => 'application/javascript',
                'codemirror' => [
                        'indentUnit'        => 2,
                        'tabSize'           => 2,
                        'lineNumbers'       => true,
                        'lineWrapping'      => true,
                        'matchBrackets'     => true,
                        'autoCloseBrackets' => true,
                        'mode'              => 'javascript',
                ],
        ]);

        $initializers = [];

        if ($cssSettings !== false) {
            $initializers[] =
                    'initCodeEditor(
                "ak-lesson-css",
                ' . wp_json_encode($cssSettings) . '
            );';
        }

        if ($jsSettings !== false) {
            $initializers[] =
                    'initCodeEditor(
                "ak-lesson-js",
                ' . wp_json_encode($jsSettings) . '
            );';
        }

        if (empty($initializers)) {
            return;
        }

        $script = '
        jQuery(function () {

            if (!window.wp || !wp.codeEditor) {
                return;
            }

            function initCodeEditor(id, settings) {

                const textarea = document.getElementById(id);

                if (!textarea) {
                    return;
                }

                const editor = wp.codeEditor.initialize(
                    textarea,
                    settings
                );

                if (!editor || !editor.codemirror) {
                    return;
                }

                const cm = editor.codemirror;

                // Keep the original textarea synchronized.
                cm.on("change", function () {
                    cm.save();
                });

                // Initial synchronization.
                cm.save();

                // Extra safety for standard form submissions.
                const form = textarea.closest("form");

                if (form) {
                    form.addEventListener("submit", function () {
                        cm.save();
                    });
                }
            }

            ' . implode("\n", $initializers) . '

        });
    ';

        wp_add_inline_script(
                'code-editor',
                $script,
                'after'
        );
    }

	public function save(int $postId, WP_Post $post): void
	{
		if (
			(defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||
			wp_is_post_revision($postId) ||
			!current_user_can('edit_post', $postId) ||
			!$this->canEditCode($postId)
		) {
			return;
		}

		$this->saveField(
			$postId,
			'ak_lesson_css',
			'ak_lesson_css_nonce',
			'ak_save_lesson_css',
			self::CSS_META,
			'</style>',
			512 * 1024
		);

		$this->saveField(
			$postId,
			'ak_lesson_js',
			'ak_lesson_js_nonce',
			'ak_save_lesson_js',
			self::JS_META,
			'</script>',
			256 * 1024
		);
	}

	private function saveField(
		int $postId,
		string $inputName,
		string $nonceName,
		string $nonceAction,
		string $metaKey,
		string $forbiddenTag,
		int $maxBytes
	): void {

		if (
			!isset($_POST[$nonceName]) ||
			!isset($_POST[$inputName]) ||
			!is_string($_POST[$nonceName]) ||
			!is_string($_POST[$inputName])
		) {
			return;
		}

		$nonce = sanitize_text_field(
			wp_unslash($_POST[$nonceName])
		);

		if (!wp_verify_nonce($nonce, $nonceAction)) {
			return;
		}

		$code = trim(
			wp_unslash($_POST[$inputName])
		);

		if (strlen($code) > $maxBytes) {
			return;
		}

		// Store raw CSS/JS, never pass through KSES.
		if (
			$code !== '' &&
			stripos($code, $forbiddenTag) !== false
		) {
			return;
		}

		if ($code === '') {

			delete_post_meta($postId, $metaKey);

			return;
		}

		update_post_meta(
			$postId,
			$metaKey,
			wp_slash($code)
		);
	}
}