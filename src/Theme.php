<?php
declare( strict_types=1 );

namespace ArrowKeys;
use ArrowKeys\Setup\Assets;
use ArrowKeys\Setup\ThemeSetup;

final class Theme {

	public static function boot(): void {
		( new ThemeSetup() )->register();
		( new Assets() )->register();
	}

}