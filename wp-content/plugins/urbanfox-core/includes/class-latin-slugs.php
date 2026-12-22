<?php
/**
 * Addresses in Latin letters for Bulgarian titles.
 *
 * WordPress keeps Cyrillic letters in an address, and they turn into %D0%BA…
 * when the address is copied (docs/decisions/0021-latin-addresses.md).
 *
 * @package Urbanfox
 */

defined( 'ABSPATH' ) || exit;

/**
 * Transliterates Bulgarian titles when WordPress makes an address from them.
 */
class Urbanfox_Latin_Slugs {

	/**
	 * The official Bulgarian transliteration (Transliteration Act, 2009).
	 */
	private const LETTERS = [
		'а' => 'a',
		'б' => 'b',
		'в' => 'v',
		'г' => 'g',
		'д' => 'd',
		'е' => 'e',
		'ж' => 'zh',
		'з' => 'z',
		'и' => 'i',
		'й' => 'y',
		'к' => 'k',
		'л' => 'l',
		'м' => 'm',
		'н' => 'n',
		'о' => 'o',
		'п' => 'p',
		'р' => 'r',
		'с' => 's',
		'т' => 't',
		'у' => 'u',
		'ф' => 'f',
		'х' => 'h',
		'ц' => 'ts',
		'ч' => 'ch',
		'ш' => 'sh',
		'щ' => 'sht',
		'ъ' => 'a',
		'ь' => 'y',
		'ю' => 'yu',
		'я' => 'ya',
	];

	/**
	 * Hook registration.
	 *
	 * Priority 9: sanitize_title_with_dashes() runs at 10 and would encode the
	 * Cyrillic letters first. Pages, products, categories and tags all get
	 * their address through this filter.
	 */
	public function __construct() {
		add_filter( 'sanitize_title', [ $this, 'transliterate' ], 9 );
	}

	/**
	 * Write Bulgarian letters in Latin ones. Everything else stays as it is.
	 *
	 * @param string $title Title, or an address typed by hand.
	 * @return string
	 */
	public function transliterate( $title ): string {
		$title = (string) $title;

		if ( ! preg_match( '/\p{Cyrillic}/u', $title ) ) {
			return $title;
		}

		// Addresses are lower case anyway, so one set of letters is enough.
		$title = mb_strtolower( $title, 'UTF-8' );

		// "ия" at the end of a word is "ia" (София, Sofia), not "iya".
		$title = (string) preg_replace( '/ия(?!\p{L})/u', 'ia', $title );

		return strtr( $title, self::LETTERS );
	}
}
