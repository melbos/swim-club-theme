<?php
/**
 * Support for a site in several languages with the Polylang plugin.
 *
 * The theme does not need Polylang. When it is active:
 * - the header shows a language switcher next to the menu;
 * - the header menu is swapped for the one in the page's language: Polylang's
 *   translation of the menu, or else a menu with the same name followed by the
 *   language code in brackets, such as "Header (hr)";
 * - links in the header and footer lead to the translation of the linked page.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class Languages implements Registrable {

	/** True once the switcher has been added, so it shows once per page. */
	private bool $switcher_added = false;

	/** Address => translated address, for this request. */
	private array $links = array();

	public function register(): void {
		add_filter( 'render_block_data', array( $this, 'menu_in_language' ) );
		add_filter( 'render_block_core/navigation', array( $this, 'switcher' ), 10, 2 );
		add_filter( 'render_block_core/template-part', array( $this, 'translate_links' ) );
	}

	/** True on the front end of a site with Polylang and at least two languages. */
	public static function active(): bool {
		return ! is_admin() && function_exists( 'pll_current_language' ) && function_exists( 'pll_languages_list' )
			&& count( (array) pll_languages_list() ) > 1 && pll_current_language();
	}

	/**
	 * The header menu in the page's language.
	 *
	 * @param array $block Parsed block.
	 */
	public function menu_in_language( array $block ): array {
		if ( 'core/navigation' !== ( $block['blockName'] ?? '' ) || ! empty( $block['innerBlocks'] ) || ! self::active() ) {
			return $block;
		}
		$lang = (string) pll_current_language();
		$ref  = (int) ( $block['attrs']['ref'] ?? 0 );
		if ( ! $ref ) {
			// A menu without a saved navigation shows the newest one; keep that choice, but in this language.
			$ref = $this->newest_menu();
			if ( ! $ref ) {
				return $block;
			}
			$block['attrs']['ref'] = $ref;
		}

		$translated = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $ref, $lang ) : 0;
		if ( ! $translated && pll_default_language() !== $lang ) {
			$named = get_posts(
				array(
					'post_type'   => 'wp_navigation',
					'post_status' => 'publish',
					'title'       => get_the_title( $ref ) . " ($lang)",
					'numberposts' => 1,
					'fields'      => 'ids',
					'lang'        => '', // Polylang: search every language.
				)
			);
			$translated = $named ? (int) $named[0] : 0;
		}
		if ( $translated ) {
			$block['attrs']['ref'] = $translated;
		}
		return $block;
	}

	/** The newest menu whose name does not end in a language code such as "(hr)". */
	private function newest_menu(): int {
		$menus = get_posts(
			array(
				'post_type'   => 'wp_navigation',
				'post_status' => 'publish',
				'numberposts' => 20,
				'orderby'     => 'date',
				'order'       => 'DESC',
				'lang'        => '',
			)
		);
		foreach ( $menus as $menu ) {
			if ( ! preg_match( '/\([a-z]{2,3}(?:[-_][a-z]{2,4})?\)$/i', $menu->post_title ) ) {
				return (int) $menu->ID;
			}
		}
		return 0;
	}

	/**
	 * The language switcher after the header menu.
	 *
	 * @param string $html  Rendered navigation.
	 * @param array  $block Parsed block.
	 */
	public function switcher( string $html, array $block ): string {
		$header = ! empty( $block['attrs']['ref'] ) || str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'c-header__nav' );
		if ( $this->switcher_added || ! $header || ! self::active() || ! function_exists( 'pll_the_languages' ) ) {
			return $html;
		}
		$languages = pll_the_languages( array( 'raw' => 1, 'hide_if_empty' => 0 ) );
		if ( ! is_array( $languages ) || count( $languages ) < 2 ) {
			return $html;
		}
		$this->switcher_added = true;

		$items = '';
		foreach ( $languages as $language ) {
			$current = ! empty( $language['current_lang'] );
			$items  .= sprintf(
				'<li><a href="%1$s" hreflang="%2$s" lang="%2$s"%3$s><abbr title="%4$s">%5$s</abbr></a></li>',
				esc_url( $language['url'] ),
				esc_attr( $language['locale'] ? str_replace( '_', '-', $language['locale'] ) : $language['slug'] ),
				$current ? ' aria-current="true"' : '',
				esc_attr( $language['name'] ),
				esc_html( strtoupper( $language['slug'] ) )
			);
		}
		return $html . '<ul class="c-lang" aria-label="' . esc_attr__( 'Language', 'swim-club' ) . '">' . $items . '</ul>';
	}

	/**
	 * Links in the header and footer to a page that has a translation lead to the translation.
	 *
	 * @param string $html Rendered template part.
	 */
	public function translate_links( string $html ): string {
		if ( ! self::active() || pll_default_language() === pll_current_language() ) {
			return $html;
		}
		// The switcher's links already lead to each language; set them aside.
		$switcher = '';
		if ( preg_match( '#<ul class="c-lang".*?</ul>#s', $html, $found ) ) {
			$switcher = $found[0];
			$html     = str_replace( $switcher, '<!--swim-club-lang-->', $html );
		}
		$home = preg_quote( untrailingslashit( home_url() ), '#' );
		$html = (string) preg_replace_callback(
			'#href="(' . $home . '/[^"\#?]*)([^"]*)"#',
			function ( array $m ): string {
				return 'href="' . esc_url( $this->translated( $m[1] ) . $m[2] ) . '"';
			},
			$html
		);
		return $switcher ? str_replace( '<!--swim-club-lang-->', $switcher, $html ) : $html;
	}

	private function translated( string $url ): string {
		if ( ! isset( $this->links[ $url ] ) ) {
			$id                 = url_to_postid( $url );
			$translation        = $id && function_exists( 'pll_get_post' ) ? (int) pll_get_post( $id, (string) pll_current_language() ) : 0;
			$this->links[ $url ] = $translation ? (string) get_permalink( $translation ) : $url;
		}
		return $this->links[ $url ];
	}
}
