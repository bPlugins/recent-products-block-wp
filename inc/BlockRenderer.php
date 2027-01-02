<?php
namespace RecentProductsBlock\Inc;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


class BlockRenderer {
    /**
     * HTML a product card may contain: post HTML and the data of the cart button. A new installation also gets the
     * image sizes the browser may choose from. Updated sites keep the image file they show now.
     *
     * @return array
     */
    public static function allowedHtml() {
        $allowed = array_merge( wp_kses_allowed_html( 'post' ), [
            'a' => [
                'href' => true,
                'class' => true,
                'data-quantity' => true,
                'data-product_id' => true,
                'data-product_sku' => true,
                'aria-label' => true,
                'rel' => true,
            ]
        ] );

        if ( ! \Recent_Products_Block_Legacy::is_legacy() ) {
            $allowed['img'] = array_merge( $allowed['img'] ?? [], [ 'srcset' => true, 'sizes' => true ] );
        }

        return $allowed;
    }

    public static function singlePostLayout( $attributes, $product ){
        $ID = $product->get_id();

        ob_start(); ?>
        <?php // Sites that used an earlier version also keep the old class names: inc/class-wrp-legacy.php. ?>
        <article class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'wrpProduct wrpProduct-' . $ID, 'wrpbProduct wrpbProduct-' . $ID ) ); ?>'>
            <?php echo wp_kses( self::productImage( $product, $attributes ), self::allowedHtml() ); ?>
            
            <div class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'wrpProductDetails', 'wrpbProductDetails' ) ); ?>'>
                <?php
                    echo wp_kses_post( self::productTitle( $product, $attributes ) );
                    echo wp_kses_post( self::productRating( $product, $attributes ) );
                    echo wp_kses_post( self::productPrice( $product, $attributes ) );
                    
                    echo wp_kses( self::productAddToCartArea( $product, $attributes ), self::allowedHtml() );
                ?>
            </div>

            <?php echo wp_kses_post( self::productOnSale( $product, $attributes ) ); ?>
        </article>
        <?php return ob_get_clean();
    }

    public static function productImage( $product, $attributes ){
        $ID = $product->get_id();
        $link = esc_url( $product->get_permalink() );
        $hasImage = has_post_thumbnail( $ID );
        // An image without an alternative text of its own gets the product name.
        $hasAlt = '' !== trim( (string) get_post_meta( get_post_thumbnail_id( $ID ), '_wp_attachment_image_alt', true ) );
        $imgHTML = get_the_post_thumbnail( $ID, 'post-thumbnail', $hasAlt ? '' : [ 'alt' => wp_strip_all_tags( $product->get_name() ) ] );
        $placeImg = wc_placeholder_img_src();

        if( !empty( $attributes['isImage'] ) ){
            ob_start(); ?>
            <a href='<?php echo esc_url( $link ); ?>'>
                <figure class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'wrpProductImg', 'wrpbProductImg' ) ); ?>'>
                    <?php if ( $hasImage ) {
                        echo wp_kses( $imgHTML, self::allowedHtml() );
                    } else {
                        ?>
                        <img src="<?php echo esc_url( $placeImg ); ?>" alt="<?php esc_attr_e( 'Placeholder', 'recent-products-block' ); ?>" />
                        <?php
                    } ?>
                </figure>
            </a>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }

    public static function productTitle( $product, $attributes ){
        $link = esc_url( $product->get_permalink() );

        if( !empty( $attributes['isTitle'] ) ){
            ob_start(); ?>
            <h3 class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'productTitle', 'wrpbTitle' ) ); ?>'>
                <a href='<?php echo esc_attr( $link ); ?>'>
                    <?php echo wp_kses_post( $product->get_title() ); ?>
                </a>
            </h3>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }

    public static function productRating( $product, $attributes ){
        $rating_count   = $product->get_rating_count();
        $average        = $product->get_average_rating();

        if( !empty( $attributes['isRating'] ) ){
            ob_start(); ?>
            <div class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'productRating', 'wrpbRating' ) ); ?>'>
                <?php echo wp_kses_post( wc_get_rating_html( $average, $rating_count ) ); ?>
            </div>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }

    public static function productPrice( $product, $attributes ){
        if( !empty( $attributes['isPrice'] ) ){
            ob_start(); ?>
            <div class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'productPrice', 'wrpbPrice' ) ); ?>'>
                <?php echo wp_kses_post( $product->get_price_html() ); ?>
            </div>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }

    public static function productAddToCartArea( $product, $attributes ) {
        $attr = [
            'aria-label'        => $product->add_to_cart_description(),
            'data-quantity'     => '1',
            'data-product_id'   => $product->get_id(),
            'data-product_sku'  => $product->get_sku(),
            'rel'               => 'nofollow',
            'class'             => 'button add_to_cart_button',
        ];

        if (
            $product->supports( 'ajax_add_to_cart' ) &&
            $product->is_purchasable() &&
            ( $product->is_in_stock() || $product->backorders_allowed() )
        ) {
            $attr['class'] .= ' ajax_add_to_cart';
        }

        if( !empty( $attributes['isAddToCartBtn'] ) ){
            ob_start(); ?>
            <div class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'productAddToCartArea', 'wrpbCart' ) ); ?>'>
                <a href='<?php echo esc_url( $product->add_to_cart_url() ); ?>'
                    aria-label='<?php echo esc_attr( $attr['aria-label'] ?? '' ); ?>'
                    data-quantity='<?php echo esc_attr( $attr['data-quantity'] ?? '' ); ?>'
                    data-product_id='<?php echo esc_attr( $attr['data-product_id'] ?? '' ); ?>'
                    data-product_sku='<?php echo esc_attr( $attr['data-product_sku'] ?? '' ); ?>'
                    rel='<?php echo esc_attr( $attr['rel'] ?? '' ); ?>'
                    class='<?php echo esc_attr( $attr['class'] ?? '' ); ?>'
                >
                    <?php echo esc_html( $product->add_to_cart_text() ); ?>
                </a>
            </div>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }

    public static function productOnSale( $product, $attributes ) {
        if( $product->is_on_sale() ){
            ob_start(); ?>
            <div class='<?php echo esc_attr( \Recent_Products_Block_Legacy::names( 'productOnSale', 'wrpbOnSale' ) ); ?>'>
                <span aria-hidden='true'>
                    <?php echo esc_html__( 'Sale', 'recent-products-block' ); ?>
                </span>

                <span class='screen-reader-text'>
                    <?php echo esc_html__( 'Product on sale', 'recent-products-block' ); ?>
                </span>
            </div>
        <?php return ob_get_clean();
        }else{
            return '';
        }
    }
    
}
