<?php
/**
 * WP-CLI command that sets the site's languages.
 *
 * TranslatePress and WordPress keep these settings in the database, which a
 * deploy does not carry. The command gives local, the test site, staging and
 * production the same ones (docs/i18n.md).
 *
 * @package Urbanfox
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sets Bulgarian as the site's language and English at /en/.
 */
class Urbanfox_Language_Command {

	public const DEFAULT_LANGUAGE = 'bg_BG';

	/**
	 * American English, because that is what WordPress and the plugins are
	 * written in: nothing to install, and the switcher says "English", not
	 * "English (UK)".
	 */
	public const SECOND_LANGUAGE = 'en_US';

	/**
	 * Sets Bulgarian as the site's language and English at /en/, with TranslatePress.
	 *
	 * Safe to run again: it sets the same values and keeps every translation
	 * and every other TranslatePress setting.
	 *
	 * ## EXAMPLES
	 *
	 *     wp urbanfox setup-languages
	 *
	 * @return void
	 */
	public function __invoke(): void {
		if ( ! class_exists( 'TRP_Translate_Press' ) ) {
			WP_CLI::error( 'TranslatePress is not active. Run: wp plugin activate translatepress-multilingual' );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/translation-install.php';

		if ( ! wp_download_language_pack( self::DEFAULT_LANGUAGE ) ) {
			WP_CLI::error( 'Could not install the ' . self::DEFAULT_LANGUAGE . ' language pack. Is wp-content/languages writable, and wordpress.org reachable?' );
		}
		update_option( 'WPLANG', self::DEFAULT_LANGUAGE );

		// "22 декември 2026". Only when nobody has chosen a format yet.
		if ( 'F j, Y' === get_option( 'date_format' ) ) {
			update_option( 'date_format', 'j F Y' );
		}

		// TranslatePress's own save: it also makes its translation tables.
		$settings = TRP_Translate_Press::get_trp_instance()->get_component( 'settings' );
		update_option( 'trp_settings', $settings->sanitize_settings( self::settings( (array) get_option( 'trp_settings', [] ) ) ) );
		update_option( 'trp_language_switcher_settings', self::switcher( (array) get_option( 'trp_language_switcher_settings', [] ) ) );

		WP_CLI::success( 'The site is in Bulgarian, with English at /en/.' );
	}

	/**
	 * TranslatePress's settings with this site's languages in them.
	 *
	 * @param array $current The saved settings.
	 * @return array
	 */
	public static function settings( array $current ): array {
		$languages = [ self::DEFAULT_LANGUAGE, self::SECOND_LANGUAGE ];

		return array_merge(
			$current,
			[
				'default-language'                     => self::DEFAULT_LANGUAGE,
				'translation-languages'                => $languages,
				'publish-languages'                    => $languages,
				'url-slugs'                            => [
					self::DEFAULT_LANGUAGE => 'bg',
					self::SECOND_LANGUAGE  => 'en',
				],
				// The default language gets no prefix in its addresses.
				'add-subdirectory-to-default-language' => 'no',
				// Each language is called by its own name.
				'native_or_english_name'               => 'native_name',
			]
		);
	}

	/**
	 * The language switcher: one link to the other language, in the header only.
	 *
	 * @param array $current The saved switcher settings.
	 * @return array
	 */
	public static function switcher( array $current ): array {
		$layout = [
			'flagIconPosition' => 'hide',
			'languageNames'    => 'full',
		];

		return array_replace_recursive(
			$current,
			[
				// The button floating over every page.
				'floater'   => [ 'enabled' => false ],
				// The block in the header. It takes the header's own colours.
				'shortcode' => [
					'oppositeLanguage' => true,
					'bgColor'          => 'transparent',
					'bgHoverColor'     => 'transparent',
					'textColor'        => 'currentColor',
					'textHoverColor'   => 'currentColor',
					'borderWidth'      => 0,
					'size'             => 'large',
					'layoutCustomizer' => [
						'desktop' => $layout,
						'mobile'  => $layout,
					],
				],
			]
		);
	}
}
