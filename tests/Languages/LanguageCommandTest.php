<?php
/**
 * The language settings the site is set up with.
 *
 * @package Urbanfox
 */

use PHPUnit\Framework\TestCase;

/**
 * Tests the settings Urbanfox_Language_Command writes.
 */
final class LanguageCommandTest extends TestCase {

	/**
	 * Bulgarian first and without a prefix, English at /en/.
	 */
	public function test_bulgarian_is_default_and_english_is_en(): void {
		$settings = Urbanfox_Language_Command::settings( [] );

		$this->assertSame( 'bg_BG', $settings['default-language'] );
		$this->assertSame( [ 'bg_BG', 'en_US' ], $settings['publish-languages'] );
		$this->assertSame( 'en', $settings['url-slugs']['en_US'] );
		$this->assertSame( 'no', $settings['add-subdirectory-to-default-language'] );
	}

	/**
	 * A setting changed by hand in wp-admin stays when the command runs again.
	 */
	public function test_other_settings_are_kept(): void {
		$settings = Urbanfox_Language_Command::settings( [ 'force-language-to-custom-links' => 'no' ] );
		$switcher = Urbanfox_Language_Command::switcher( [ 'shortcode' => [ 'borderRadius' => 9 ] ] );

		$this->assertSame( 'no', $settings['force-language-to-custom-links'] );
		$this->assertSame( 9, $switcher['shortcode']['borderRadius'] );
		$this->assertFalse( $switcher['floater']['enabled'] );
	}
}
