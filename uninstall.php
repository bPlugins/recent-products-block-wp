<?php
/**
 * Uninstall Recent Products Block.
 *
 * Runs when the plugin is deleted from the Plugins screen. ShortCode posts and settings are kept unless an administrator
 * turned on "Delete plugin data on uninstall" (Recent Products > Dashboard > Settings), which is off by default.
 *
 * Pages and posts that contain the block, and all WooCommerce data, are never touched.
 *
 * @package RecentProductsBlock
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// The Pro version uses the same ShortCodes and settings: keep them while it is still installed.
if ( is_dir( WP_PLUGIN_DIR . '/recent-products-block-pro' ) ) {
	return;
}

// Another copy of this plugin, in a folder with any name, uses the same data too. get_plugins() is in the same core file as uninstall_plugin(), which runs this file.
foreach ( get_plugins() as $recent_products_block_file => $recent_products_block_data ) {
	if ( 'recent-products-block' === $recent_products_block_data['TextDomain']
		&& dirname( $recent_products_block_file ) !== basename( __DIR__ )
		&& file_exists( WP_PLUGIN_DIR . '/' . $recent_products_block_file ) ) {
		return;
	}
}

// Closures, not functions: two copies deleted together run this file twice in one request.
/**
 * Deletes what the Freemius Lite SDK of version 2.0.6 and earlier stored for this plugin on the current site.
 *
 * It is not a setting or content, and nothing reads it any more, so it goes whatever the setting is. The plugin
 * also removes it while active (inc/class-wrp-cleanup.php), but that never ran if it was updated while inactive.
 *
 * @return void
 */
$recent_products_block_uninstall_sdk_data = static function () {
	// fs_lite_accounts is shared with other plugins: remove only this plugin's entries ("users" is common to all).
	$accounts = get_option( 'fs_lite_accounts' );

	if ( is_array( $accounts ) ) {
		$cleaned = $accounts;

		foreach ( $cleaned as $section => $entries ) {
			if ( 'users' !== $section && is_array( $entries ) ) {
				unset( $cleaned[ $section ]['recent-products-block'] );
			}
		}

		if ( $cleaned !== $accounts ) {
			update_option( 'fs_lite_accounts', $cleaned );
		}
	}

	delete_option( 'recent-products-block-redirect' );
};

/**
 * Deletes this plugin's data on the current site. Posts and settings only when that site turned the setting on.
 *
 * @return void
 */
$recent_products_block_uninstall_site = static function () use ( $recent_products_block_uninstall_sdk_data ) {
	$recent_products_block_uninstall_sdk_data();

	if ( ! get_option( 'wrpbDeleteDataOnUninstall', false ) ) {
		return;
	}

	global $wpdb;

	// The ShortCode posts, in any status. The post type is not registered while the plugin is inactive, so ask the database.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$post_ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'wrpb' ) );

	foreach ( $post_ids as $post_id ) {
		wp_delete_post( (int) $post_id, true );
	}

	delete_option( 'wrpb_cleanup_version' );
	delete_option( 'wrpb_legacy_classes' );
	delete_option( 'wrpb_settings' );
	delete_option( 'wrpbDeleteDataOnUninstall' );
};

if ( is_multisite() ) {
	$recent_products_block_site_ids = get_sites(
		[
			'fields' => 'ids',
			'number' => 0,
		]
	);

	foreach ( $recent_products_block_site_ids as $recent_products_block_site_id ) {
		switch_to_blog( $recent_products_block_site_id );
		$recent_products_block_uninstall_site();
		restore_current_blog();
	}
} else {
	$recent_products_block_uninstall_site();
}
