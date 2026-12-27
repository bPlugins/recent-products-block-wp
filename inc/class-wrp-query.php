<?php
/**
 * Checked block attributes: the product query and the grid classes.
 *
 * Attributes come from saved post content, so any value inside them can have an unexpected type.
 * Only the output is checked here; the saved content is never changed.
 *
 * @package RecentProductsBlock
 */

namespace RecentProductsBlock\Inc;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Product query arguments and grid values of a block.
 */
class Query {

	/**
	 * Most products one block shows (the highest value of the editor's slider).
	 */
	const MAX_PRODUCTS = 60;

	/**
	 * Arguments for wc_get_products(): only products that every visitor may see. That is published,
	 * not hidden from the catalog and not protected by a password.
	 *
	 * @param array $attributes Block attributes.
	 * @return array
	 */
	public static function args( $attributes ) {
		return [
			'status'       => 'publish',
			'visibility'   => 'catalog',
			'has_password' => false,
			'limit'        => self::limit( $attributes['productsPerPage'] ?? 9 ),
			'orderby'      => 'date',
			'order'        => 'DESC',
			'stock_status' => self::strings( $attributes['stockStatus'] ?? [] ),
			// Slugs stay as saved: sanitize_key() would break non-Latin slugs such as %e0%a6%9f. WordPress sanitizes them in the query.
			'category'     => self::strings( $attributes['selectedCategories'] ?? [] ),
		];
	}

	/**
	 * Number of products, 1 to MAX_PRODUCTS. A negative number means "all", so it gives the maximum.
	 *
	 * @param mixed $limit Saved value.
	 * @return int
	 */
	private static function limit( $limit ) {
		$limit = is_numeric( $limit ) ? (int) $limit : 0;

		if ( 0 === $limit ) {
			return 9;
		}

		return $limit < 0 ? self::MAX_PRODUCTS : min( self::MAX_PRODUCTS, $limit );
	}

	/**
	 * Keeps the text items of a list.
	 *
	 * @param mixed $items Saved list.
	 * @return string[]
	 */
	private static function strings( $items ) {
		return array_values( array_filter( (array) $items, 'is_string' ) );
	}

	/**
	 * Alignment for the "align…" class, or '' when it is not one that WordPress uses.
	 *
	 * @param mixed $align Saved value.
	 * @return string
	 */
	public static function align( $align ) {
		return in_array( $align, [ 'none', 'left', 'center', 'right', 'wide', 'full' ], true ) ? $align : '';
	}

	/**
	 * Columns for each device, 1 to 12 (the range the stylesheet has). A device without a valid
	 * number uses the next larger one, as the stylesheet does.
	 *
	 * @param mixed $columns Saved value.
	 * @return int[]
	 */
	public static function columns( $columns ) {
		$columns = is_array( $columns ) ? $columns : [];
		$checked = [];
		$current = 3;

		foreach ( [ 'desktop', 'tablet', 'mobile' ] as $device ) {
			$value = $columns[ $device ] ?? null;

			if ( is_numeric( $value ) ) {
				$current = max( 1, min( 12, (int) $value ) );
			}

			$checked[ $device ] = $current;
		}

		return $checked;
	}
}
