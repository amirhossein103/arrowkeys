<?php

declare(strict_types=1);

namespace ArrowKeys\Setup;

final class ImageSizes
{
	/**
	 * ArrowKeys image size definitions.
	 */
	private const SIZES = [
		'ak-card' => [
			'width'  => 640,
			'height' => 360,
			'crop'   => true,
			'label'  => 'کارت درس (640 × 360)',
		],

		'ak-card-compact' => [
			'width'  => 240,
			'height' => 240,
			'crop'   => true,
			'label'  => 'کارت فشرده (240 × 240)',
		],

		'ak-featured' => [
			'width'  => 1000,
			'height' => 1000,
			'crop'   => true,
			'label'  => 'درس منتخب (1000 × 1000)',
		],

		'ak-content' => [
			'width'  => 1600,
			'height' => 1600,
			'crop'   => false,
			'label'  => 'محتوای عمومی (حداکثر 1600)',
		],
	];

	public function register(): void
	{
		add_action(
			'after_setup_theme',
			[$this, 'registerSizes'],
			20
		);

		add_action(
			'init',
			[$this, 'removeAdditionalCoreSizes'],
			100
		);

		add_filter(
			'intermediate_image_sizes_advanced',
			[$this, 'filterGeneratedSizes'],
			10,
			3
		);

		add_filter(
			'image_size_names_choose',
			[$this, 'filterAvailableSizes']
		);
	}

	/**
	 * Register custom image sizes.
	 */
	public function registerSizes(): void
	{
		foreach (self::SIZES as $name => $settings) {
			add_image_size(
				$name,
				$settings['width'],
				$settings['height'],
				$settings['crop']
			);
		}
	}

	/**
	 * Remove additional WordPress core sizes.
	 *
	 * Reserved sizes such as thumbnail, medium and large
	 * are handled by the upload generation filter below.
	 */
	public function removeAdditionalCoreSizes(): void
	{
		remove_image_size('1536x1536');
		remove_image_size('2048x2048');
	}

	/**
	 * Generate only ArrowKeys image sizes.
	 *
	 * This prevents WordPress from generating unused
	 * default sizes during new uploads.
	 */
	public function filterGeneratedSizes(
		array $newSizes,
		array $imageMeta,
		int $attachmentId
	): array {
		$allowedSizes = array_keys(self::SIZES);

		return array_intersect_key(
			$newSizes,
			array_flip($allowedSizes)
		);
	}

	/**
	 * Limit image sizes available in the media editor.
	 */
	public function filterAvailableSizes(array $sizes): array
	{
		$availableSizes = [];

		foreach (self::SIZES as $name => $settings) {
			$availableSizes[$name] = __(
				$settings['label'],
				'arrowkeys'
			);
		}

		// Keep original image available.
		if (isset($sizes['full'])) {
			$availableSizes['full'] = $sizes['full'];
		}

		return $availableSizes;
	}
}