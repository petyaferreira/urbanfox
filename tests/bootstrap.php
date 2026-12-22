<?php
/**
 * Loads plugin classes without WordPress.
 *
 * The tests run in about a second with no database, Docker or network, so
 * ./validate.sh can run them on every change. WordPress functions the tested
 * code calls are replaced by the small stand-ins in wp-stubs.php; anything the
 * stand-ins do not cover fails with "Call to undefined function", which is the
 * signal to add one (or to test that code another way).
 *
 * @package Urbanfox
 */

require __DIR__ . '/../vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'URBANFOX_CORE_DIR', __DIR__ . '/../wp-content/plugins/urbanfox-core/' );

require __DIR__ . '/wp-stubs.php';

require URBANFOX_CORE_DIR . 'includes/class-language-command.php';
require URBANFOX_CORE_DIR . 'includes/class-blocks.php';
require URBANFOX_CORE_DIR . 'includes/class-latin-slugs.php';
