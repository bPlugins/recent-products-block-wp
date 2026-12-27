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
		$rowGap = GetCSS::sanitize_css_dimension( $attributes['rowGap'] ?? '' );
		$columnGap = GetCSS::sanitize_css_dimension( $attributes['columnGap'] ?? '' );
		$textAlign = GetCSS::sanitize_css_keyword( $attributes['textAlign'] ?? '', [ '', 'left', 'center', 'right', 'justify' ] );
		$productBG = $attributes['productBG'] ?? [];
		$productBorder = $attributes['productBorder'] ?? [];
		$productShadow = $attributes['productShadow'] ?? [];
		$titleColor = GetCSS::sanitize_css_color( $attributes['titleColor'] ?? '' );
		$ratingColor = GetCSS::sanitize_css_color( $attributes['ratingColor'] ?? '' );
		$priceColor = GetCSS::sanitize_css_color( $attributes['priceColor'] ?? '' );
		$addToCartColors = $attributes['addToCartColors'] ?? [];
		$onSaleColors = $attributes['onSaleColors'] ?? [];
		$titleTypo = $attributes['titleTypo'] ?? [];
		$priceTypo = $attributes['priceTypo'] ?? [];
		$addToCartTypo = $attributes['addToCartTypo'] ?? [];

		// Generate Styles
		$recent_products_block_styles = new Recent_Products_Block_Style_Generator();

		$mainSl = "#wrpRecentProducts-$recent_products_block_c_id";
		$wrpRecentProductsSl = "$mainSl .wrpRecentProducts";
		// wrpRecentProducts 
		$productSl = "$mainSl .wrpProduct";

		$recent_products_block_styles::addStyle( "$mainSl", [
			GetCSS::getBackgroundCSS( $styles['bg'] ?? [] ) => '',
			'border-radius' => GetCSS::getBoxCSS( $styles['radius'] ?? [] ),
			
			'margin' => GetCSS::getBoxCSS( $styles['margin'] ?? [] ),
			'box-shadow' => GetCSS::getMuiltShadowCSS( $styles['shadow'] ?? [] )
		] );
		$recent_products_block_styles::addStyle( "$wrpRecentProductsSl", [
			'padding' => GetCSS::getBoxCSS( $styles['padding'] ?? [] ),
		] );
		$recent_products_block_styles::addStyle( "$mainSl .wrpRecentProducts", [
			'grid-gap' => "$rowGap $columnGap"
		] );
		$recent_products_block_styles::addStyle( "$productSl", [
			'text-align' => $textAlign,
			GetCSS::getBackgroundCSS( $productBG ) => '',
			GetCSS::getBorderCSS( $productBorder ) => '',
			'box-shadow' => GetCSS::getShadowCSS( $productShadow )
		] );
		$recent_products_block_styles::addStyle( "$productSl .wrpProductImg", [
			'border-top-left-radius' => GetCSS::sanitize_css_dimension( $productBorder['radius'] ?? '0' ),
			'border-top-right-radius' => GetCSS::sanitize_css_dimension( $productBorder['radius'] ?? '0' )
		] );
		$recent_products_block_styles::addStyle( "$productSl .productTitle", [
			'color' => $titleColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .productRating .star-rating span", [
			'color' => $ratingColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .productPrice", [
			'color' => $priceColor
		] );
		$recent_products_block_styles::addStyle( "$productSl .productAddToCartArea", [
			'justify-content' => $textAlign
		] );
		$recent_products_block_styles::addStyle( "$productSl .productAddToCartArea .button", [
			GetCSS::getColorsCSS( $addToCartColors ) => ''
		] );
		$recent_products_block_styles::addStyle( "$productSl .productOnSale", [
			GetCSS::getColorsCSS( $onSaleColors ) => ''
		] );


		// Every value above went through the GetCSS sanitizers.
		$css = GetCSS::getTypoCSS( "$productSl .productTitle", $titleTypo )['styles']
			. GetCSS::getTypoCSS( "$productSl .productPrice", $priceTypo )['styles']
			. GetCSS::getTypoCSS( "$productSl .productAddToCartArea .button", $addToCartTypo )['styles']
			. $recent_products_block_styles::renderStyle();

		$recent_products_block_styles::$styles = []; // Empty styles

		return $css;
	}
}

