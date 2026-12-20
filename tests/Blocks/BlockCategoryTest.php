<?php
/**
 * Example test: the block category is added first.
 *
 * Copy this file's shape for new tests (docs/contributing/tests.md).
 *
 * @package Urbanfox
 */

use PHPUnit\Framework\TestCase;

/**
 * Tests Urbanfox_Blocks::register_category().
 */
final class BlockCategoryTest extends TestCase {

	/**
	 * The Urbanfox category comes before the existing ones.
	 */
	public function test_category_is_prepended(): void {
		$blocks     = new Urbanfox_Blocks();
		$categories = $blocks->register_category( [ [ 'slug' => 'text' ] ] );

		$this->assertSame( 'urbanfox', $categories[0]['slug'] );
		$this->assertSame( 'text', $categories[1]['slug'] );
	}

	/**
	 * The constructor registers both hooks.
	 */
	public function test_hooks_are_registered(): void {
		new Urbanfox_Blocks();

		$this->assertArrayHasKey( 'init', $GLOBALS['urbanfox_test_hooks'] );
		$this->assertArrayHasKey( 'block_categories_all', $GLOBALS['urbanfox_test_hooks'] );
	}
}
