<?php
/**
 * PSR-4 autoloader for the SwimClub namespace, used when Composer's vendor/autoload.php is not there.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

defined( 'ABSPATH' ) || exit;

final class Autoloader {

	private const PREFIX = __NAMESPACE__ . '\\';

	/**
	 * Registers the autoloader for classes in the given folder.
	 *
	 * @param string $base_dir Folder that holds the SwimClub namespace (app/).
	 */
	public static function register( string $base_dir ): void {
		spl_autoload_register(
			static function ( string $class ) use ( $base_dir ): void {
				if ( ! str_starts_with( $class, self::PREFIX ) ) {
					return;
				}
				$file = $base_dir . '/' . str_replace( '\\', '/', substr( $class, strlen( self::PREFIX ) ) ) . '.php';
				if ( is_readable( $file ) ) {
					require $file;
				}
			}
		);
	}
}
