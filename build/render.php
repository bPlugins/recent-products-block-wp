<?php
use RecentProductsBlock\Inc\Query;
use RecentProductsBlock\Inc\Style;
use RecentProductsBlock\Inc\BlockRenderer;


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
// Without WooCommerce there are no products to show, and calling its functions would crash the page.
if ( ! function_exists( 'wc_get_products' ) ) {
	// Editor preview only: tell the author why the block is empty. Visitors see nothing.
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST && current_user_can( 'edit_posts' ) ) {
		echo '<h3 class="wrpNoProductFound wrpbNoProductFound">' . esc_html__( 'Please activate WooCommerce to show the products.', 'recent-products-block' ) . '</h3>';
	}
	return;
}

require_once RECENT_PRODUCTS_BLOCK_DIR_PATH . 'inc/style.php';




// Attributes
$recent_products_block_c_id                = $attributes['cId'] ?? '';
$recent_products_block_align               = Query::align( $attributes['align'] ?? '' );
$recent_products_block_columns             = Query::columns( $attributes['columns'] ?? [] );


wp_enqueue_style( 'wrp-recent-products-style' );
Recent_Products_Block_Settings::enqueue_fonts( $attributes );

// Block classes
$recent_products_block_class_name       = $attributes['className'] ?? '';
$recent_products_block_block_class_name = trim( 'wp-block-wrp-recent-products ' . $recent_products_block_class_name . ( $recent_products_block_align ? ' align' . $recent_products_block_align : '' ) );

// Fetch products
$recent_products_block_products = wc_get_products( Query::args( $attributes ) );

// No product message (non-advanced)
if ( empty( $recent_products_block_products ) ) {
    echo wp_kses_post( '<h3 class="wrpNoProductFound wrpbNoProductFound">' .
        esc_html__( 'No product found! Please add some or change query...', 'recent-products-block' ) .
    '</h3>' );
    return;
}
?>

<div
    class="<?php echo esc_attr( $recent_products_block_block_class_name ); ?>"
    id="wrpRecentProducts-<?php echo esc_attr( $recent_products_block_c_id ); ?>"

    
>

    <style>
        <?php
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS output inside <style> tag; all values are sanitized via GetCSS sanitization helpers.
		echo wp_strip_all_tags( Style::generatedStyle( $attributes ) );
		?>

    
    </style>

    

    <!-- PRODUCTS GRID -->
    <?php // The old class names stay next to the prefixed ones: sites use them in their own CSS. ?>
    <div class="wrpRecentProducts
        columns-<?php echo esc_attr( $recent_products_block_columns['desktop'] ); ?>
        columns-tablet-<?php echo esc_attr( $recent_products_block_columns['tablet'] ); ?>
        columns-mobile-<?php echo esc_attr( $recent_products_block_columns['mobile'] ); ?>
        wrpbRecentProducts
        wrpb-columns-<?php echo esc_attr( $recent_products_block_columns['desktop'] ); ?>
        wrpb-columns-tablet-<?php echo esc_attr( $recent_products_block_columns['tablet'] ); ?>
        wrpb-columns-mobile-<?php echo esc_attr( $recent_products_block_columns['mobile'] ); ?>">

        <?php
        $recent_products_block_allowed_html = array_merge( wp_kses_allowed_html( 'post' ), [
            'a' => [
                'href'            => true,
                'class'           => true,
                'data-quantity'   => true,
                'data-product_id' => true,
                'data-product_sku'=> true,
                'aria-label'      => true,
                'rel'             => true,
            ]
        ] );

        foreach ( $recent_products_block_products as $recent_products_block_product ) {

            
                echo wp_kses( BlockRenderer::singlePostLayout( $attributes, $recent_products_block_product ), $recent_products_block_allowed_html );
          


        }
        ?>
    </div>
</div>
