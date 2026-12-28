<?php
/**
 * One-time removal of data that version 2.0.6 and earlier stored and nothing reads any more.
 *
 * @package RecentProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Version 2.0.6 and earlier loaded the Freemius Lite SDK, which stored:
 *
 * - option `recent-products-block-redirect`: whether the opt-in page had already been opened;
 * - this plugin's entries in option `fs_lite_accounts`: `fs_lite_accounts[ <section> ]['recent-products-block']`.
 *
 * `fs_lite_accounts` is shared by every plugin that uses that SDK: only this plugin's entries go. Other
 * plugins' entries, the shared `users` section, posts, blocks, ShortCodes and settings are never touched.
 */
class Recent_Products_Block_Cleanup {

	/**
	 * Option that records which cleanup ran. Raise VERSION to run a new cleanup once more.
	 */
	const OPTION = 'wrpb_cleanup_version';

	const VERSION = 1;

	/**
	 * This plugin's key in fs_lite_accounts.
	 */
	const SLUG = 'recent-products-block';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'admin_init', [ $this, 'maybe_clean_up' ] );
	}

	/**
	 * Whether version 2.0.6 or earlier left the data described above on this site.
	 *
	 * @return bool
	 */
	public static function has_old_data() {
		if ( false !== get_option( self::SLUG . '-redirect' ) ) {
			return true;
		}

		$accounts = get_option( 'fs_lite_accounts' );

		foreach ( is_array( $accounts ) ? $accounts : [] as $section => $entries ) {
			if ( 'users' !== $section && is_array( $entries ) && isset( $entries[ self::SLUG ] ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Runs once per site, for an administrator on a normal wp-admin page.
	 *
	 * @return void
	 */
	public function maybe_clean_up() {
		if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( (int) get_option( self::OPTION, 0 ) >= self::VERSION ) {
			return;
		}

		delete_option( self::SLUG . '-redirect' );

		$accounts = get_option( 'fs_lite_accounts' );

		if ( is_array( $accounts ) ) {
			$cleaned = $accounts;

			foreach ( $cleaned as $section => $entries ) {
				if ( 'users' !== $section && is_array( $entries ) ) {
					unset( $cleaned[ $section ][ self::SLUG ] );
				}
			}

			if ( $cleaned !== $accounts ) {
				update_option( 'fs_lite_accounts', $cleaned );
			}
		}

		update_option( self::OPTION, self::VERSION );
	}
}

new Recent_Products_Block_Cleanup();
