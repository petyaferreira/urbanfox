<?php
/**
 * Block registration.
 *
 * Example of the class convention used in this plugin: one class per file,
 * named class-<slug>.php, instantiated from the plugin bootstrap.
 *
 * @package Urbanfox
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers every built block with WordPress.
 */
class Urbanfox_Blocks {

	/**
	 * Hook registration.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'register_blocks' ] );
		add_filter( 'block_categories_all', [ $this, 'register_category' ] );
	}

	/**
	 * Add this project's block category to the inserter.
	 *
	 * Prepended rather than appended so it sits at the top of the inserter,
	 * above Text, Media and Design. Every block.json in blocks/ sets
	 * "category": "urbanfox" to land here.
	 *
	 * @param array $categories Registered block categories.
	 * @return array Categories with this project's category first.
	 */
	public function register_category( array $categories ): array {
		return array_merge(
			[
				[
					'slug'  => 'urbanfox',
					'title' => __( 'Urbanfox', 'urbanfox-core' ),
					'icon'  => null,
				],
			],
			$categories
		);
	}

	/**
	 * Register blocks from the build directory.
	 *
	 * Reads build/blocks rather than blocks/, because block.json in the source
	 * directory points at unbuilt asset paths. Run `npm run build` first or no
	 * blocks appear.
	 *
	 * @return void
	 */
	public function register_blocks(): void {
		$blocks = glob( URBANFOX_CORE_DIR . 'build/blocks/*/block.json' );

		if ( ! $blocks ) {
			return;
		}

		foreach ( $blocks as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
}
