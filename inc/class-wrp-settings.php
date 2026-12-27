<?php
/**
 * Plugin settings: "Load Google Fonts".
 *
 * @package RecentProductsBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stores the setting (option wrpb_settings), saves the dashboard toggle and loads the chosen fonts.
 *
 * Google Fonts are off until an administrator turns them on. That is also right for sites updated from
 * 2.0.6 and earlier: those versions never loaded a Google font, so off keeps their pages as they are.
 */
class Recent_Products_Block_Settings {

	const OPTION = 'wrpb_settings';

	const NONCE = 'wrpb_google_fonts';

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'init', [ $this, 'editor_data' ], 20 );
		add_action( 'wp_ajax_wrpb_save_google_fonts', [ $this, 'save_google_fonts' ] );
	}

	/**
	 * Whether an administrator allowed Google Fonts.
	 *
	 * @return bool
	 */
	public static function google_fonts() {
		$options = get_option( self::OPTION, [] );

		return is_array( $options ) && ! empty( $options['google_fonts'] );
	}

	/**
	 * Tells the editor script whether Google Fonts are on (read by src/utils/googleFonts.js).
	 *
	 * @return void
	 */
	public function editor_data() {
		wp_add_inline_script(
			'wrp-recent-products-editor-script',
			'window.wrpbGoogleFonts = ' . wp_json_encode(
				[
					'enabled'     => self::google_fonts(),
					'settingsUrl' => current_user_can( 'manage_options' ) ? admin_url( 'admin.php?page=recent-products-dashboard#/settings' ) : '',
				]
			) . ';',
			'before'
		);
	}

	/**
	 * Saves the dashboard toggle: reads $_POST['nonce'] and $_POST['enabled'].
	 *
	 * @return void
	 */
	public function save_google_fonts() {
		check_ajax_referer( self::NONCE, 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( [ 'message' => __( 'You do not have permission to perform this action.', 'recent-products-block' ) ], 403 );
		}

		$enabled = isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );
		$options = get_option( self::OPTION, [] );
		$options = is_array( $options ) ? $options : [];

		$options['google_fonts'] = $enabled;
		update_option( self::OPTION, $options );

		wp_send_json_success(
			[
				'enabled' => $enabled,
				'message' => $enabled
					? __( 'Google Fonts are on. Fonts chosen in a block now load from Google.', 'recent-products-block' )
					: __( 'Google Fonts are off. Nothing is loaded from Google.', 'recent-products-block' ),
			]
		);
	}

	/**
	 * Enqueues the Google fonts one block uses, only while the setting is on.
	 *
	 * @param array $attributes Block attributes.
	 * @return void
	 */
	public static function enqueue_fonts( $attributes ) {
		if ( ! self::google_fonts() ) {
			return;
		}

		// Typography => the attribute that shows the element it styles.
		$typographies = [
			'titleTypo'     => 'isTitle',
			'priceTypo'     => 'isPrice',
			'addToCartTypo' => 'isAddToCartBtn',
		];

		foreach ( $typographies as $typography => $is_shown ) {
			$url = empty( $attributes[ $is_shown ] ) ? '' : self::font_url( $attributes[ $typography ] ?? [] );

			if ( $url ) {
				// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URLs take no version.
				wp_enqueue_style( 'wrpb-google-font-' . md5( $url ), $url, [], null );
			}
		}
	}

	/**
	 * Google Fonts address of a saved typography, or '' when it has none to load.
	 * Same address as bpl-tools getTypoCSS(), which the editor uses.
	 *
	 * @param mixed $typo Saved typography.
	 * @return string
	 */
	private static function font_url( $typo ) {
		if ( ! is_array( $typo ) || ! ( $typo['isUploadFont'] ?? true ) ) {
			return '';
		}

		$family = $typo['fontFamily'] ?? '';

		if ( ! is_string( $family ) || 'Default' === $family || ! preg_match( '/^[A-Za-z0-9]+( [A-Za-z0-9]+)*$/', $family ) ) {
			return '';
		}

		$variant = $typo['fontVariant'] ?? 400;
		$axis    = '';

		if ( is_scalar( $variant ) && preg_match( '/^([1-9]00)(i?)$/', (string) $variant, $match ) && '400' !== (string) $variant ) {
			if ( 'i' !== $match[2] ) {
				$axis = ':wght@' . $match[1];
			} else {
				$axis = '400' === $match[1] ? ':ital@1' : ':ital,wght@1,' . $match[1];
			}
		}

		return 'https://fonts.googleapis.com/css2?family=' . str_replace( ' ', '+', $family ) . $axis . '&display=swap';
	}
}

new Recent_Products_Block_Settings();
