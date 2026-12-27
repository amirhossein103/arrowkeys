<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

$theme       = wp_get_theme();
$version     = $theme->get( 'Version' );
$theme_name  = $theme->get( 'Name' );
$text_domain = $theme->get( 'TextDomain' );

define( 'THEME_NAME', $theme_name );
define( 'THEME_VERSION', $version );
define( 'THEME_DOMAIN', $text_domain );
define( 'THEME_TEXT_DOMAIN', $text_domain );
define( 'THEME_PATH', get_template_directory() );
define( 'THEME_URL', get_template_directory_uri() );
define( 'ACTIVATED_WOO', class_exists( 'WooCommerce' ) );


$composerAutoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
	require_once $composerAutoload;
} else {
	require_once __DIR__ . '/autoload.php';
}

ArrowKeys\Theme::boot();

/**
 * @param string $option
 * @param mixed $default
 * @param string $db_key
 *
 * @return mixed
 */
function ak_get_option( string $option, mixed $default = false, string $db_key = 'ak_options' ): mixed {
	if ( $GLOBALS[ $db_key ][ $option ] ) {
		return $GLOBALS[ $db_key ][ $option ];
	} else {
		$options = get_option( $db_key );
		if ( $options[ $option ] ) {
			$GLOBALS[ $db_key ][ $option ] = $options[ $option ];

			return $options[ $option ];
		}
	}

	return $default;
}