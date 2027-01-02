<?php
namespace RecentProductsBlock\Inc;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/getCSS.php';

// Generate Styles
class Recent_Products_Block_Style_Generator {
	public static $styles = [];
	public static function addStyle( $selector, $styles ){
		if( array_key_exists( $selector, self::$styles ) ){
			self::$styles[$selector] = wp_parse_args( self::$styles[$selector], $styles );
		}else { self::$styles[$selector] = $styles; }
	}
	public static function renderStyle(){
		$output = '';
		foreach( self::$styles as $selector => $style ){
			$new = '';
			foreach( $style as $property => $value ){
				if( $value === '' ){ $new .= $property; }else { $new .= " $property: $value;"; }
			}
			$output .= "$selector { $new }";
		}
		return $output;
	}
}

class Style{
	static function generatedStyle( $attributes ) {
		$raw_c_id = is_string( $attributes['cId'] ?? '' ) ? ( $attributes['cId'] ?? '' ) : '';
		$recent_products_block_c_id = preg_match('/^[A-Za-z0-9_-]{1,32}$/', $raw_c_id)
			? $raw_c_id
			: '';
		$styles = is_array( $attributes['styles'] ?? [] ) ? ( $attributes['styles'] ?? [] ) : [];

		// Whether a control prints its corrected style: see Recent_Products_Block_Legacy::is_applied().
		$applied = function ( $control ) use ( $attributes ) {
			return \Recent_Products_Block_Legacy::is_applied( $attributes, $control );
		};

		$rowGap = GetCSS::sanitize_css_dimension( $attributes['rowGap'] ?? '' );
		$columnGap = GetCSS::sanitize_css_dimension( $attributes['columnGap'] ?? '' );
		// An emptied gap gets the default, as in the editor preview.
		$rowGap = '' === $rowGap && $applied( 'rowGap' ) ? '40px' : $rowGap;
		$columnGap = '' === $columnGap && $applied( 'columnGap' ) ? '30px' : $columnGap;
		$textAlign = GetCSS::sanitize_css_keyword( $attributes['textAlign'] ?? '', [ '', 'left', 'center', 'right', 'justify' ] );
		$productBG = $attributes['productBG'] ?? [];
		$productBorder = $attributes['productBorder'] ?? [];
		$productShadow = $attributes['productShadow'] ?? [];
		$titleColor = GetCSS::sanitize_css_color( $attributes['titleColor'] ?? '', $applied( 'titleColor' ) );
		$ratingColor = GetCSS::sanitize_css_color( $attributes['ratingColor'] ?? '', $applied( 'ratingColor' ) );
		$priceColor = GetCSS::sanitize_css_color( $attributes['priceColor'] ?? '', $applied( 'priceColor' ) );
		$addToCartColors = $attributes['addToCartColors'] ?? [];
		$onSaleColors = $attributes['onSaleColors'] ?? [];
		$titleTypo = $attributes['titleTypo'] ?? [];
		$priceTypo = $attributes['priceTypo'] ?? [];
		$addToCartTypo = $attributes['addToCartTypo'] ?? [];

		// Generate Styles
		$recent_products_block_styles = new Recent_Products_Block_Style_Generator();

		$mainSl = '#' . \Recent_Products_Block_Legacy::id_prefix() . $recent_products_block_c_id;
		$wrpRecentProductsSl = "$mainSl .wrpbRecentProducts";
		// wrpRecentProducts 
		$productSl = "$mainSl .wrpbProduct";

		$mainStyles = [
			GetCSS::getBackgroundCSS( $styles['bg'] ?? [], true, true, true, $applied( 'bg' ) ) => '',
			'border-radius' => GetCSS::getBoxCSS( $styles['radius'] ?? [], $applied( 'radius' ) ),
			
			'margin' => GetCSS::getBoxCSS( $styles['margin'] ?? [], $applied( 'margin' ) ),
			'box-shadow' => GetCSS::getMuiltShadowCSS( $styles['shadow'] ?? [], $applied( 'shadow' ) )
		];
		// A margin of 0 with the id selector would stop the theme's full width.
		if ( 'full' === ( $attributes['align'] ?? '' ) && $applied( 'align' ) && ! preg_match( '/[1-9ai]/', $mainStyles['margin'] ) ) {
			unset( $mainStyles['margin'] );
		}

		$recent_products_block_styles::addStyle( "$mainSl", $mainStyles );
		$recent_products_block_styles::addStyle( "$wrpRecentProductsSl", [
			'padding' => GetCSS::getBoxCSS( $styles['padding'] ?? [], $applied( 'padding' ) ),
		] );
		$recent_products_block_styles::addStyle( "$mainSl .wrpbRecentProducts", [
			'grid-gap' => "$rowGap $columnGap"
		] );
		$productStyles = [
			'text-align' => $textAlign,
			GetCSS::getBackgroundCSS( $productBG, true, true, true, $applied( 'productBG' ) ) => '',
			GetCSS::getBorderCSS( $productBorder, $applied( 'productBorder' ) ) => '',
			'box-shadow' => GetCSS::getShadowCSS( $productShadow, $applied( 'productShadow' ) )
		];
		// Without a value only the property name is printed, which makes the browser skip the next rule.
		if ( '' === $textAlign && ( $applied( 'textAlign' ) || $applied( 'productBG' ) || $applied( 'productBorder' ) ) ) {
			unset( $productStyles['text-align'] );
		}
		$recent_products_block_styles::addStyle( "$productSl", $productStyles );

		$imageRadius = GetCSS::sanitize_css_dimension( $productBorder['radius'] ?? '0' );
		$imageRadius = [ $imageRadius, $imageRadius ];
		if ( $applied( 'productBorder' ) ) {
			$corners     = GetCSS::sanitize_css_radius( $productBorder['radius'] ?? '0' );
			$imageRadius = [ $corners[0] ?? '0', $corners[1] ?? $corners[0] ?? '0' ];
		}
		$recent_products_block_styles::addStyle( "$productSl .wrpbProductImg", [
			'border-top-left-radius' => $imageRadius[0],
			'border-top-right-radius' => $imageRadius[1]
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbTitle", [
			'color' => $titleColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbRating .star-rating span", [
			'color' => $ratingColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbPrice", [
			'color' => $priceColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbCart", [
			'justify-content' => $textAlign
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbCart .button", [
			GetCSS::getColorsCSS( $addToCartColors, $applied( 'addToCartColors' ) ) => ''
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpbOnSale", [
			GetCSS::getColorsCSS( $onSaleColors, $applied( 'onSaleColors' ) ) => ''
		] );


		// Every value above went through the GetCSS sanitizers.
		$css = GetCSS::getTypoCSS( "$productSl .wrpbTitle", $titleTypo, true, $applied( 'titleTypo' ) )['styles']
			. GetCSS::getTypoCSS( "$productSl .wrpbPrice", $priceTypo, true, $applied( 'priceTypo' ) )['styles']
			. GetCSS::getTypoCSS( "$productSl .wrpbCart .button", $addToCartTypo, true, $applied( 'addToCartTypo' ) )['styles']
			. $recent_products_block_styles::renderStyle();

		$recent_products_block_styles::$styles = []; // Empty styles

		return $css;
	}
}

