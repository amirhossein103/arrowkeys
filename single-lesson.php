<?php

declare(strict_types=1);

get_header();

if (have_posts()) :

	while (have_posts()) :

		the_post();

		$postId = (int) get_the_ID();

		/*
		 * --------------------------------------------------
		 * Lesson Content
		 * --------------------------------------------------
		 */

		$title = get_the_title($postId);

		// Raw imported HTML, without the_content filters.
		$content = get_post_field(
			'post_content',
			$postId,
			'raw'
		);

		$content = is_string($content)
			? $content
			: '';


		/*
		 * --------------------------------------------------
		 * Lesson Information
		 * --------------------------------------------------
		 */

		$subtitle = get_post_meta(
			$postId,
			'_ak_lesson_subtitle',
			true
		);

		$subtitle = is_string($subtitle)
			? trim($subtitle)
			: '';

		$readingMinutes = absint(
			get_post_meta(
				$postId,
				'_ak_lesson_reading_minutes',
				true
			)
		);

		$level = get_post_meta(
			$postId,
			'_ak_lesson_level',
			true
		);

		$level = is_string($level)
			? sanitize_key($level)
			: '';

		$levelLabels = [
			'beginner' => __('مبتدی', 'arrowkeys'),
			'beginner-intermediate' => __('مبتدی تا متوسط', 'arrowkeys'),
			'intermediate' => __('متوسط', 'arrowkeys'),
			'advanced' => __('پیشرفته', 'arrowkeys'),
		];

		$levelLabel = $levelLabels[$level] ?? '';

		$focus = get_post_meta(
			$postId,
			'_ak_lesson_focus',
			true
		);

		$focus = is_string($focus)
			? trim($focus)
			: '';


		/*
		 * --------------------------------------------------
		 * Subject Taxonomy
		 * --------------------------------------------------
		 */

		$subjectTerms = taxonomy_exists('subject')
			? get_the_terms($postId, 'subject')
			: false;

		if (
			is_wp_error($subjectTerms) ||
			!is_array($subjectTerms)
		) {
			$subjectTerms = [];
		}

		$primarySubject = $subjectTerms[0] ?? null;

		// Build hierarchical breadcrumb.
		$breadcrumbTerms = [];

		if ($primarySubject instanceof WP_Term) {

			$ancestorIds = array_reverse(
				get_ancestors(
					$primarySubject->term_id,
					'subject',
					'taxonomy'
				)
			);

			foreach ($ancestorIds as $ancestorId) {

				$ancestor = get_term(
					$ancestorId,
					'subject'
				);

				if ($ancestor instanceof WP_Term) {
					$breadcrumbTerms[] = $ancestor;
				}

			}

			$breadcrumbTerms[] = $primarySubject;

		}


		/*
		 * --------------------------------------------------
		 * Archive URL
		 * --------------------------------------------------
		 */

		$libraryUrl = get_post_type_archive_link('lesson');

		if (!$libraryUrl) {
			$libraryUrl = home_url('/');
		}


		/*
		 * --------------------------------------------------
		 * Content State
		 * --------------------------------------------------
		 */

		$hasContent = trim($content) !== '';

		?>

		<div
			id="main-content"
			class="min-h-screen bg-slate-50"
		>

			<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">


				<!-- ================================================
					 BREADCRUMB
				================================================= -->

				<nav
					aria-label="<?php esc_attr_e('مسیر صفحه', 'arrowkeys'); ?>"
					class="mb-8 flex flex-wrap items-center gap-2 text-xs leading-6 text-slate-400"
				>

					<a
						href="<?php echo esc_url(home_url('/')); ?>"
						class="transition-colors hover:text-sky-700"
					>
						<?php esc_html_e('خانه', 'arrowkeys'); ?>
					</a>


					<span aria-hidden="true">/</span>


					<a
						href="<?php echo esc_url($libraryUrl); ?>"
						class="transition-colors hover:text-sky-700"
					>
						<?php esc_html_e('کتابخانه', 'arrowkeys'); ?>
					</a>


					<?php foreach ($breadcrumbTerms as $term) : ?>

						<?php
						$termUrl = get_term_link($term);

						if (is_wp_error($termUrl)) {
							continue;
						}
						?>

						<span aria-hidden="true">/</span>

						<a
							href="<?php echo esc_url($termUrl); ?>"
							class="transition-colors hover:text-sky-700"
						>
							<?php echo esc_html($term->name); ?>
						</a>

					<?php endforeach; ?>


					<span aria-hidden="true">/</span>

					<span
						class="max-w-[220px] truncate font-medium text-slate-600 sm:max-w-sm"
						aria-current="page"
					>
                <?php echo esc_html($title); ?>
            </span>

				</nav>


				<!-- ================================================
					 LESSON ARTICLE
				================================================= -->

				<article class="min-w-0  overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 sm:p-7">


					<!-- ============================================
						 LESSON HEADER
					============================================= -->

                    <header class="relative mb-10 overflow-hidden rounded-3xl  bg-white p-6  sm:p-8 lg:p-10">

                        <!-- پس‌زمینه تزئینی و گرادیانت بسیار ملایم -->
                        <div
                                class="pointer-events-none absolute inset-0 bg-[radial-gradient(#e2e8f0_1px,transparent_1px)] [background-size:20px_20px] opacity-40"
                                aria-hidden="true"
                        ></div>
                        <div
                                class="pointer-events-none absolute -left-24 -top-24 h-64 w-64 rounded-full bg-sky-100/70 blur-3xl"
                                aria-hidden="true"
                        ></div>
                        <div
                                class="pointer-events-none absolute -bottom-24 -right-24 h-64 w-64 rounded-full bg-emerald-100/60 blur-3xl"
                                aria-hidden="true"
                        ></div>

                        <div class="relative z-10">

                            <?php if (!empty($subjectTerms) || $readingMinutes > 0 || $levelLabel !== '') : ?>
                                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                    <!-- Subject Labels -->
                                    <?php if (!empty($subjectTerms)) : ?>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <?php foreach ($subjectTerms as $term) : ?>
                                                <?php
                                                $termUrl = get_term_link($term);
                                                if (is_wp_error($termUrl)) {
                                                    continue;
                                                }
                                                ?>
                                                <a
                                                        href="<?php echo esc_url($termUrl); ?>"
                                                        class="inline-flex items-center gap-1.5 rounded-full border border-sky-200/70 bg-sky-50/90 px-3.5 py-1.5 text-xs font-bold text-sky-700 backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-300 hover:bg-sky-100"
                                                >
                                                    <span class="h-1.5 w-1.5 rounded-full bg-sky-500" aria-hidden="true"></span>
                                                    <?php echo esc_html($term->name); ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Lesson Metadata -->
                                    <?php if ($readingMinutes > 0 || $levelLabel !== '') : ?>
                                        <div class="flex flex-wrap items-center gap-2.5">

                                            <?php if ($readingMinutes > 0) : ?>
                                                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-slate-600 shadow-2xs backdrop-blur-sm">
                                                    <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="h-4 w-4 text-sky-600"
                                                            aria-hidden="true"
                                                    >
                                                        <circle cx="12" cy="12" r="9"/>
                                                        <path d="M12 7v5l3 2"/>
                                                    </svg>
                                                    <span>
									<?php
                                    printf(
                                            esc_html__('%s دقیقه مطالعه', 'arrowkeys'),
                                            number_format_i18n($readingMinutes)
                                    );
                                    ?>
								</span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ($levelLabel !== '') : ?>
                                                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-slate-600 shadow-2xs backdrop-blur-sm">
                                                    <svg
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="h-4 w-4 text-brand-orange"
                                                            aria-hidden="true"
                                                    >
                                                        <path d="M12 14l4-4"/>
                                                        <circle cx="12" cy="12" r="10"/>
                                                        <path d="M8.5 15.5a5 5 0 0 1 7 0"/>
                                                    </svg>
                                                    <span><?php echo esc_html($levelLabel); ?></span>
                                                </div>
                                            <?php endif; ?>

                                        </div>
                                    <?php endif; ?>

                                </div>
                            <?php endif; ?>

                            <div class="grid grid-cols-1 items-center gap-6 <?php echo $focus !== '' ? 'lg:grid-cols-12 lg:gap-10' : ''; ?>">

                                <div class="<?php echo $focus !== '' ? 'lg:col-span-8' : 'max-w-4xl'; ?>">
                                    <h1
                                            id="lesson-title"
                                            class="text-2xl font-black leading-relaxed tracking-tight text-ink sm:text-3xl lg:text-[2.25rem] lg:leading-[1.45]"
                                    >
                                        <?php echo esc_html($title); ?>
                                    </h1>

                                    <?php if ($subtitle !== '') : ?>
                                        <p class="mt-4 text-sm leading-8 text-slate-600 sm:text-base sm:leading-9">
                                            <?php echo esc_html($subtitle); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <?php if ($focus !== '') : ?>
                                    <div class="lg:col-span-4">
                                        <div class="relative overflow-hidden rounded-2xl border border-emerald-100/80 bg-gradient-to-br from-emerald-50/90 to-teal-50/50 p-5 shadow-2xs">
                                            <div
                                                    class="absolute inset-y-4 right-0 w-1 rounded-l-full bg-emerald-500"
                                                    aria-hidden="true"
                                            ></div>

                                            <div class="flex items-center gap-3.5 pr-1">
                                                <svg
                                                        xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="1.8"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="h-7 w-7"
                                                        aria-hidden="true"
                                                >
                                                    <circle cx="12" cy="12" r="9"/>
                                                    <circle cx="12" cy="12" r="4"/>
                                                    <path d="M12 2v3M22 12h-3M12 22v-3M2 12h3"/>
                                                </svg>

                                                <div class="min-w-0">
								<span class="block text-xs font-extrabold tracking-tight text-emerald-800">
									<?php esc_html_e('محور اصلی آموزش', 'arrowkeys'); ?>
								</span>
                                                    <p class="mt-1.5 text-sm font-medium leading-7 text-slate-700">
                                                        <?php echo esc_html($focus); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>

                        </div>

                    </header>


					<!-- ============================================
						 DOCUMENT CONTENT
					============================================= -->

					<?php if ($hasContent) : ?>

						<div
							class="ak-lesson-document min-w-0"
							dir="rtl"
							lang="fa"
							aria-labelledby="lesson-title"
						>

							<?php
							/*
							 * The importer has already sanitized this HTML.
							 *
							 * Do not apply wp_kses_post() here because
							 * it may remove approved inline SVG elements
							 * or their attributes.
							 *
							 * Do not use the_content() because we want
							 * to preserve the original HTML structure.
							 */

							echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>

						</div>


					<?php else : ?>


						<!-- ========================================
							 EMPTY CONTENT STATE
						========================================= -->

						<section class="rounded-2xl border border-slate-200 bg-white px-5 py-16 text-center">

							<div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-yellow/30">

								<svg
									xmlns="http://www.w3.org/2000/svg"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="1.5"
									stroke-linecap="round"
									stroke-linejoin="round"
									class="h-8 w-8 text-slate-600"
									aria-hidden="true"
								>
									<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>

									<path d="M14 2v6h6"/>

									<path d="M8 13h8M8 17h5"/>

								</svg>

							</div>


							<h2 class="mt-5 text-lg font-bold text-ink">
								<?php esc_html_e('محتوای این درس هنوز آماده نشده است.', 'arrowkeys'); ?>
							</h2>


							<p class="mt-2 text-sm leading-8 text-slate-500">
								<?php esc_html_e('محتوای آموزشی به‌زودی در این صفحه قرار می‌گیرد.', 'arrowkeys'); ?>
							</p>


							<?php if (current_user_can('edit_post', $postId)) : ?>

								<a
									href="<?php echo esc_url(get_edit_post_link($postId)); ?>"
									class="mt-6 inline-flex items-center justify-center rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-slate-700"
								>
									<?php esc_html_e('ویرایش و اتصال محتوای درس', 'arrowkeys'); ?>
								</a>

							<?php endif; ?>

						</section>

					<?php endif; ?>

				</article>

                <!-- Author Information -->
                <?php
                get_template_part(
                        'template-parts/lesson/author-box'
                );
                ?>


                <!-- Previous / Next Lessons -->
                <?php
                get_template_part(
                        'template-parts/lesson/adjacent-navigation'
                );
                ?>


                <!-- Related Lessons -->
                <?php
                get_template_part(
                        'template-parts/lesson/related-lessons'
                );
                ?>
                <?php comments_template(); ?>
			</div>

		</div>

	<?php

	endwhile;

endif;

get_footer();