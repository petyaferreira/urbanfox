<?php
/**
 * Plugin Name: Urbanfox Core
 * Plugin URI:  https://example.com
 * Description: Site specific blocks and functionality.
 * Version:     1.0.0
 * Author:      Petya Ferreira
 * Text Domain: urbanfox-core
 * Domain Path: /languages
 *
 * @package Urbanfox
 */

defined( 'ABSPATH' ) || exit;

define( 'URBANFOX_CORE_VERSION', '1.0.0' );
define( 'URBANFOX_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'URBANFOX_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once URBANFOX_CORE_DIR . 'includes/class-blocks.php';
require_once URBANFOX_CORE_DIR . 'includes/class-latin-slugs.php';

new Urbanfox_Blocks();
new Urbanfox_Latin_Slugs();

/**
 * Fall back to the admin address when WordPress's default From is invalid.
 *
 * The default From is `wordpress@` + the site host (minus a leading `www.`). On
 * a real domain that is already a valid address and this filter is a no-op.
 * Locally the host is `localhost`, so the default becomes `wordpress@localhost`:
 * no TLD, which PHPMailer rejects outright, and every core email (password
 * reset, new-user notification) fails before it can reach Mailpit. Swapping in
 * the admin address makes those mails deliverable in local dev without altering
 * production behaviour.
 *
 * Runs at priority 1 so a mail-transport plugin (FluentSMTP) setting its own
 * From at the default priority still wins.
 *
 * @param string $from The From address WordPress computed.
 * @return string A valid From address.
 */
add_filter(
	'wp_mail_from',
	function ( $from ) {
		return is_email( $from ) ? $from : get_option( 'admin_email' );
	},
	1
);

/**
 * Flush rewrite rules automatically when any custom rewrite slug changes.
 *
 * WordPress only regenerates permalink rewrite rules when flush_rewrite_rules()
 * runs, normally a manual "Save" on Settings > Permalinks. A file-sync deploy
 * flushes nothing, so a changed CPT or taxonomy slug 404s until someone flushes
 * by hand. This builds a signature from every non-core post type and taxonomy's
 * rewrite config (plus the plugin version) and flushes once whenever it changes.
 * It costs nothing on normal requests, self-heals after any deploy that alters a
 * slug, and needs no edits when new post types or taxonomies are added.
 *
 * Runs on init at priority 99, after all post types and taxonomies register.
 *
 * @return void
 */
function urbanfox_maybe_flush_rewrite_rules() {
	$signature = [ 'version' => URBANFOX_CORE_VERSION ];

	foreach ( get_post_types( [ '_builtin' => false ], 'objects' ) as $post_type ) {
		$signature['cpt'][ $post_type->name ] = [ $post_type->rewrite, $post_type->has_archive ];
	}

	foreach ( get_taxonomies( [ '_builtin' => false ], 'objects' ) as $taxonomy ) {
		$signature['tax'][ $taxonomy->name ] = $taxonomy->rewrite;
	}

	$hash = md5( (string) wp_json_encode( $signature ) );

	if ( get_option( 'urbanfox_rewrite_signature' ) !== $hash ) {
		flush_rewrite_rules();
		update_option( 'urbanfox_rewrite_signature', $hash );
	}
}
add_action( 'init', 'urbanfox_maybe_flush_rewrite_rules', 99 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once URBANFOX_CORE_DIR . 'includes/class-language-command.php';
	WP_CLI::add_command( 'urbanfox setup-languages', 'Urbanfox_Language_Command' );
}
