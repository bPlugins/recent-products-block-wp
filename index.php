<?php
/**
 * Plugin Name: Recent Products Block
 * Description: Display WooCommerce Recent Products
 * Version: 2.0.7
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * Plugin URI: https://github.com/bPlugins/recent-products-block-wp.git
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: recent-products-block
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Requires Plugins:  woocommerce
 *
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

/*
 * Whether Recent Products Block Pro is active on this site (single site or network-wide).
 * Pro registers the same block, post type and shortcode, so while it is active the free code does not load.
 * A closure, so no global function is declared just for this check.
 */
$recent_products_block_pro_active = ( static function () {
	if ( function_exists( 'wrp_fs' ) ) {
		return true;
	}

	$active = (array) get_option( 'active_plugins', [] );

	if ( is_multisite() ) {
		$active = array_merge( $active, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
	}

	foreach ( $active as $plugin ) {
		if ( is_string( $plugin ) && 0 === strpos( $plugin, 'recent-products-block-pro/' ) ) {
			return true;
		}
	}

	return false;
} )();

if ( ! $recent_products_block_pro_active ) {

		// Constant
         define( 'RECENT_PRODUCTS_BLOCK_VERSION', '2.0.7' );
         define( 'RECENT_PRODUCTS_BLOCK_DIR_URL', plugin_dir_url( __FILE__ ) );
         define( 'RECENT_PRODUCTS_BLOCK_DIR_PATH', plugin_dir_path( __FILE__ ) );

		/*
		 * Not an SDK: this object does nothing and sends nothing. The Pro plugin and versions up to 2.0.6 look for this
		 * function, and when it exists they do not load their copy of the same classes. Without it, activating Pro while
		 * the free plugin is active ends in a fatal error. The check at the top of this file uses it for a second copy too.
		 */
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Public name since version 1; Pro looks for it.
		function wrp_fs() {
			static $sign = null;

			if ( null === $sign ) {
				$sign = new class() {
					public function __call( $name, $args ) {
						return false;
					}
				};
			}

			return $sign;
		}

		require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/class-wrp-legacy.php';
		require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/BlockRenderer.php';
        require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/class-wrp-query.php';
        require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/adminMenu.php';
        require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/class-wrp-cleanup.php';
        require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/class-wrp-settings.php';

		register_activation_hook( __FILE__, [ 'Recent_Products_Block_Legacy', 'on_activation' ] );
       


        // ... Your plugin's main file logic ...
	class Recent_Products_Block_Plugin{
	     function __construct(){
		add_action('init', [$this, 'init']);
		add_action( 'plugins_loaded', [$this, 'pluginsLoaded'] );
		add_action( 'before_woocommerce_init', [$this, 'declareCompatibility'] );
	}

	function init() {
		register_block_type(__DIR__ . '/build');
        wp_set_script_translations('wrp-recent-products-editor-script', 'recent-products-block', plugin_dir_path(__FILE__) . 'languages');

      }

	function pluginsLoaded(){
		if ( !did_action( 'woocommerce_loaded' ) ) {
			add_action( 'admin_notices', [$this, 'wooCommerceNotLoaded'] );
			return;
		}
	}

	/**
	 * Tells WooCommerce that the plugin works with its order storage (HPOS): it only reads products.
	 */
	function declareCompatibility(){
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}

	function wooCommerceNotLoaded(){
		if ( !current_user_can( 'activate_plugins' ) ) {
			return;
		}

		/* translators: 1: Strong opening tag, 2: Strong closing tag */
		$message = sprintf( esc_html__( '%1$sRecent Products Block%2$s needs the %1$sWooCommerce%2$s plugin. Please install and activate WooCommerce to show your products.', 'recent-products-block' ), '<strong>', '</strong>' );

		printf( '<div class="notice notice-error is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
	}
}

new Recent_Products_Block_Plugin();

    function recent_products_block_action_links( $links, $file ) {
        if ( plugin_basename( __FILE__ ) === $file ) {
            $goProLink = 'https://bplugins.com/products/recent-products-block/pricing/?utm_source=admin&utm_medium=plugins';

            $links['help-and-demos'] = sprintf(
                '<a href="%s" target="_blank" rel="noopener noreferrer" style="%s">%s</a>',
                esc_url( $goProLink ),
                'color:#d63638;font-weight:bold;',
                esc_html__( 'Upgrade to Pro', 'recent-products-block' )
            );
        }

        return $links;
    }

    add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'recent_products_block_action_links', 10, 2 );

    }
