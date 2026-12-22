<?php
/**
 * The theme: creates its parts and registers them with WordPress.
 *
 * The theme is presentation only. Club data (members, groups, fees, results) belongs in a plugin
 * such as Swim Club Manager, so it stays when the theme changes.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Theme {

	public const TEXT_DOMAIN = 'swim-club';

	private static ?Theme $instance = null;

	/**
	 * Parts of the theme, in the order they are registered.
	 *
	 * @var Registrable[]
	 */
	private array $services;

	private function __construct() {
		$this->services = array(
			new Setup(),
			new Assets(),
			new BlockStyles(),
			new Slider(),
			new Patterns(),
			new PluginSupport(),
			new Languages(),
			new GettingStarted(),
		);
	}

	public static function instance(): Theme {
		return self::$instance ??= new self();
	}

	/**
	 * Hooks every part into WordPress. Called once, from functions.php.
	 */
	public function boot(): void {
		foreach ( $this->services as $service ) {
			$service->register();
		}
	}

	/**
	 * Version from style.css, for cache busting.
	 */
	public static function version(): string {
		return (string) wp_get_theme( get_template() )->get( 'Version' );
	}
}
