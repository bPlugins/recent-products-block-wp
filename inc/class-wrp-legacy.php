<?php
/**
 * Which class names, element id and stylesheet the block prints on this site.
 *
 * @package RecentProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Up to version 2.0.6 the block printed names without this plugin's prefix (`productTitle`, `columns-3`,
 * `wrpProduct`, id `wrpRecentProducts-…`). Sites use them in their own CSS, and pages kept by a page cache
 * contain them. So a site that used an earlier version keeps them; a new installation gets `wrpb` names only.
 *
 * The old names are the default. An update runs no activation hook, so an updated site always keeps them.
 * Only an activation that finds no trace of earlier use turns them off.
 */
class Recent_Products_Block_Legacy {

	/**
	 * Option: 'no' on a new installation, 'yes' (or missing) on a site that may use the old names.
	 */
	const OPTION = 'wrpb_legacy_classes';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_filter( 'block_type_metadata', [ __CLASS__, 'use_legacy_stylesheet' ] );
		add_action( 'admin_init', [ __CLASS__, 'store_default' ] );
	}

	/**
	 * Whether this site keeps the old names.
	 *
	 * @return bool
	 */
	public static function is_legacy() {
		return 'no' !== get_option( self::OPTION, 'yes' );
	}

	/**
	 * A class attribute value: the old names in front of the prefixed ones where the site needs them.
	 *
	 * @param string $old      Names of version 2.0.6 and earlier.
	 * @param string $prefixed Names with this plugin's prefix.
	 * @return string
	 */
	public static function names( $old, $prefixed ) {
		return self::is_legacy() ? $old . ' ' . $prefixed : $prefixed;
	}

	/**
	 * Whether a corrected style of one control may be printed for this block.
	 *
	 * Up to 2.0.6 some saved settings never reached the page (a shadow, four corner radii, a rem size). Printing them
	 * now would change pages nobody touched. So the editor notes each control an author changes in the block's
	 * `appliedControls`, and only those print the corrected style. A new installation has no such pages: always.
	 *
	 * @param array  $attributes Block attributes.
	 * @param string $control    Name of the control, as in src/Components/Backend/Settings/Settings.js.
	 * @return bool
	 */
	public static function is_applied( $attributes, $control ) {
		return ! self::is_legacy() || in_array( $control, (array) ( $attributes['appliedControls'] ?? [] ), true );
	}

	/**
	 * Start of the block wrapper's id. The block's cId follows it.
	 *
	 * @return string
	 */
	public static function id_prefix() {
		return self::is_legacy() ? 'wrpRecentProducts-' : 'wrpbRecentProducts-';
	}

	/**
	 * Loads build/view.css, which has the rules for both sets of names, instead of build/front.css.
	 *
	 * @param array $metadata Content of a block.json file.
	 * @return array
	 */
	public static function use_legacy_stylesheet( $metadata ) {
		if ( isset( $metadata['name'] ) && 'wrp/recent-products' === $metadata['name'] && self::is_legacy() ) {
			$metadata['style'] = 'file:./view.css';
		}

		return $metadata;
	}

	/**
	 * Activation: decides once whether this is a new installation.
	 *
	 * @return void
	 */
	public static function on_activation() {
		if ( false === get_option( self::OPTION ) ) {
			add_option( self::OPTION, self::was_used_before() ? 'yes' : 'no' );
		}
	}

	/**
	 * Stores the default on updated sites, so that reading it costs no extra database query.
	 *
	 * @return void
	 */
	public static function store_default() {
		if ( false === get_option( self::OPTION ) ) {
			add_option( self::OPTION, 'yes' );
		}
	}

	/**
	 * Whether an earlier version (free or Pro) left settings or content on this site.
	 *
	 * @return bool
	 */
	private static function was_used_before() {
		foreach ( [ 'wrpbDeleteDataOnUninstall', 'wrpb_settings', 'wrpb_cleanup_version' ] as $option ) {
			if ( false !== get_option( $option ) ) {
				return true;
			}
		}

		if ( Recent_Products_Block_Cleanup::has_old_data() ) {
			return true;
		}

		// The block in a widget area.
		if ( false !== strpos( (string) wp_json_encode( get_option( 'widget_block' ), JSON_UNESCAPED_SLASHES ), 'wrp/recent-products' ) ) {
			return true;
		}

		global $wpdb;

		// ShortCode posts, and the block, the ShortCode or the old class names in any content: posts, templates, patterns, Customizer CSS.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Once, on activation; no function searches every post type and status.
		$found = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s OR post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s OR post_content LIKE %s LIMIT 1",
				'wrpb',
				'%' . $wpdb->esc_like( 'wrp/recent-products' ) . '%',
				'%' . $wpdb->esc_like( '[wrpb' ) . '%',
				'%' . $wpdb->esc_like( 'wrpRecentProducts' ) . '%',
				'%' . $wpdb->esc_like( 'wrpProduct' ) . '%'
			)
		);

		return null !== $found;
	}
}

new Recent_Products_Block_Legacy();
