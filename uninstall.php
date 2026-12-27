<?php
/**
 * Uninstall Recent Products Block.
 *
 * Runs when the plugin is deleted from the Plugins screen. Nothing is removed unless an administrator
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

/**
 * Deletes this plugin's data on the current site, only when that site turned the setting on.
 *
 * @return void
 */
function recent_products_block_uninstall_site() {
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
	delete_option( 'recent-products-block-opt_in' );
	delete_option( 'recent-products-block-marketing-allowed' );
	delete_option( 'wrpb_cleanup_version' );
	delete_option( 'wrpb_settings' );
	delete_option( 'wrpbDeleteDataOnUninstall' );
}

if ( is_multisite() ) {
	$recent_products_block_site_ids = get_sites(
		[
			'fields' => 'ids',
			'number' => 0,
		]
	);

	foreach ( $recent_products_block_site_ids as $recent_products_block_site_id ) {
		switch_to_blog( $recent_products_block_site_id );
		recent_products_block_uninstall_site();
		restore_current_blog();
	}
} else {
	recent_products_block_uninstall_site();
}
