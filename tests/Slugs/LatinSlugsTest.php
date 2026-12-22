<?php
/**
 * Bulgarian titles become addresses in Latin letters.
 *
 * @package Urbanfox
 */

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests Urbanfox_Latin_Slugs::transliterate().
 */
final class LatinSlugsTest extends TestCase {

	/**
	 * WordPress turns the spaces into dashes afterwards, so they are still here.
	 *
	 * @param string $title    What Polina types.
	 * @param string $expected The same in Latin letters.
	 */
	#[DataProvider( 'titles' )]
	public function test_title( string $title, string $expected ): void {
		$this->assertSame( $expected, ( new Urbanfox_Latin_Slugs() )->transliterate( $title ) );
	}

	/**
	 * Titles from the site plan, then one for each special rule.
	 *
	 * @return array<string, array{string, string}>
	 */
	public static function titles(): array {
		return [
			'tableware'               => [ 'Съдове', 'sadove' ],
			'questions'               => [ 'Въпроси', 'vaprosi' ],
			'tables and chairs'       => [ 'Маси и столове', 'masi i stolove' ],
			'wine glasses'            => [ 'Чаши за вино', 'chashi za vino' ],
			'rental terms'            => [ 'Общи условия', 'obshti uslovia' ],
			'ия before a comma'       => [ 'София, център', 'sofia, tsentar' ],
			'ия inside a word'        => [ 'Линията', 'liniyata' ],
			'upper case'              => [ 'ШАТРИ ЗА ФОТОСЕСИЯ', 'shatri za fotosesia' ],
			'every letter'            => [ 'абвгдежзийклмнопрстуфхцчшщъьюя', 'abvgdezhziyklmnoprstufhtschshshtayyuya' ],
			'Latin and numbers'       => [ 'Комплект Party 50', 'komplekt party 50' ],
			'only Latin is untouched' => [ 'Wine Glasses', 'Wine Glasses' ],
			'typed by hand'           => [ 'chashi-za-vino', 'chashi-za-vino' ],
			'empty'                   => [ '', '' ],
		];
	}

	/**
	 * It is hooked where WordPress makes addresses.
	 */
	public function test_hook_is_registered(): void {
		new Urbanfox_Latin_Slugs();

		$this->assertArrayHasKey( 'sanitize_title', $GLOBALS['urbanfox_test_hooks'] );
	}
}
