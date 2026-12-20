<?php
/**
 * Stand-ins for the WordPress functions and classes the tested code calls.
 *
 * Each one does what WordPress does for the inputs the tests use, nothing
 * more. Keep them small: a stand-in that grows its own logic is a second
 * implementation to keep in step with WordPress.
 *
 * @package Urbanfox
 */

/**
 * Translation: returns the text untranslated.
 *
 * @param string $text   Text.
 * @param string $domain Text domain.
 * @return string
 */
function __( string $text, string $domain = 'default' ): string { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed -- same signature as WordPress.
	return $text;
}

/**
 * Records the hook instead of running it. A test reads $GLOBALS['urbanfox_test_hooks'].
 *
 * @param string   $hook     Hook name.
 * @param callable $callback Callback.
 * @return true
 */
function add_action( string $hook, $callback ): bool {
	$GLOBALS['urbanfox_test_hooks'][ $hook ][] = $callback;
	return true;
}

/**
 * Records the hook, same as add_action().
 *
 * @param string   $hook     Hook name.
 * @param callable $callback Callback.
 * @return true
 */
function add_filter( string $hook, $callback ): bool {
	return add_action( $hook, $callback );
}
