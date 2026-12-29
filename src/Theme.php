<?php
declare( strict_types=1 );

namespace ArrowKeys;
use ArrowKeys\Admin\LessonFeaturedMetaBox;
use ArrowKeys\Search\Search;
use ArrowKeys\Setup\Assets;
use ArrowKeys\Setup\ImageSizes;
use ArrowKeys\Setup\ThemeSetup;
use ArrowKeys\Content\LessonHtmlImporter;
use ArrowKeys\Admin\LessonHtmlMetaBox;
use ArrowKeys\Admin\LessonCodeMetaBoxes;
use ArrowKeys\Content\LessonCodeAssets;
use ArrowKeys\Admin\LessonInfoMetaBox;
final class Theme {

	public static function boot(): void {
		( new ThemeSetup() )->register();
		( new Assets() )->register();
		(new Search())->register();

		$importer = new LessonHtmlImporter();
		$importer->register();

		(new LessonHtmlMetaBox($importer))->register();
		(new LessonCodeMetaBoxes())->register();
		(new LessonCodeAssets())->register();
		(new LessonInfoMetaBox())->register();
		(new LessonFeaturedMetaBox())->register();
		(new ImageSizes())->register();
	}

}