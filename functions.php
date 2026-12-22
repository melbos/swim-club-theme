<?php
/**
 * Swim Club: bootstraps the theme. The code lives in app/ (namespace SwimClub, PSR-4).
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/app/Autoloader.php';
\SwimClub\Autoloader::register( __DIR__ . '/app' );

\SwimClub\Theme::instance()->boot();
