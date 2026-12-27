<?php

namespace ArrowKeys\Setup;

class Assets {

	public function register(): void {
		add_filter(
			'script_loader_tag',
			[$this, 'arrowkeysModuleScript'],
			10,
			3
		);

		add_action(
			'wp_enqueue_scripts',
			[$this, 'arrowkeysEnqueueAssets']
		);
	}
	function arrowkeysEnqueueAssets(): void {
		$theme_dir = THEME_PATH;
		$theme_uri = THEME_URL;

		$entry = 'assets/src/ts/main.ts';
		// Development
		if ( wp_get_environment_type() === 'local' ) {


			$vite_url = 'http://127.0.0.1:5173';

			wp_enqueue_script(
				'arrowkeys-vite-client',
				$vite_url . '/@vite/client',
				[],
				null,
				true
			);

			wp_enqueue_script(
				'arrowkeys-app',
				$vite_url . '/' . $entry,
				[],
				null,
				true
			);

			return;
		}

		// Production
		$manifest_path = $theme_dir . '/assets/dist/.vite/manifest.json';

		if ( ! is_readable( $manifest_path ) ) {
			return;
		}

		$manifest = json_decode(
			file_get_contents( $manifest_path ),
			true
		);

		if ( ! is_array( $manifest ) || ! isset( $manifest[ $entry ] ) ) {
			return;
		}

		$bundle = $manifest[ $entry ];

		// Compiled CSS
		foreach ( ( $bundle['css'] ?? [] ) as $index => $css_file ) {

			$asset_path = $theme_dir . '/assets/dist/' . $css_file;

			$version = is_file( $asset_path ) ? filemtime( $asset_path ) : null;

			wp_enqueue_style(
				'arrowkeys-style-' . $index,
				$theme_uri . '/assets/dist/' . $css_file,
				[],
				$version
			);
		}

		// Compiled JavaScript
		if ( ! empty( $bundle['file'] ) ) {

			$js_path = $theme_dir . '/assets/dist/' . $bundle['file'];

			$version = is_file( $js_path ) ? filemtime( $js_path ) : null;

			wp_enqueue_script(
				'arrowkeys-app',
				$theme_uri . '/assets/dist/' . $bundle['file'],
				[],
				$version,
				true
			);
		}
	}

// Vite scripts must be loaded as ES modules.
	function arrowkeysModuleScript(
		string $tag,
		string $handle,
		string $src
	): string {

		$module_handles = [
			'arrowkeys-vite-client',
			'arrowkeys-app',
		];

		if ( ! in_array( $handle, $module_handles, true ) ) {
			return $tag;
		}

		return sprintf(
			'<script type="module" src="%s" id="%s-js"></script>',
			esc_url( $src ),
			esc_attr( $handle )
		);
	}
}