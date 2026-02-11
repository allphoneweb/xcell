<?php
/**
 * Loop Add to Cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/add-to-cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;
global $cart_product_quantities;

$aria_describedby = isset( $args['aria-describedby_text'] ) ? sprintf( 'aria-describedby="woocommerce_loop_add_to_cart_link_describedby_%s"', esc_attr( $product->get_id() ) ) : '';

if($product->is_type('variable')) { ?>
    <div class="woocommerce">
        <div class="single-product">
            <?php woocommerce_template_single_add_to_cart(); ?>
        </div>
    </div>
<?php } else {
    $product_id = $product->get_id();
    $in_cart_qty = isset( $cart_product_quantities[ $product_id ] ) ? $cart_product_quantities[ $product_id ] : 0; ?>
    <div class="loop-add-to-cart-container<?php if($in_cart_qty > 0) { ?> in-cart<?php } ?>">
        <?php
            echo apply_filters(
                'woocommerce_loop_add_to_cart_link', // WPCS: XSS ok.
                sprintf(
                    '<a href="%s" %s data-quantity="%s" class="%s" %s>%s</a>',
                    esc_url( $product->add_to_cart_url() ),
                    $aria_describedby,
                    esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
                    esc_attr( isset( $args['class'] ) ? $args['class'] : 'button' ),
                    isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
                    esc_html( $product->add_to_cart_text() )
                ),
                $product,
                $args
            );
            do_action( 'woocommerce_before_add_to_cart_form' );
        ?>
        <form class="cart" id="add-to-cart-form-product-<?php echo $product->get_id(); ?>" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
            <?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>
            <?php
                do_action( 'woocommerce_before_add_to_cart_quantity' );
                woocommerce_quantity_input(array(
                    'product_id' => $product->get_id(),
                    'product' => $product
                ));
                do_action( 'woocommerce_after_add_to_cart_quantity' );
            ?>
            <button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></button>
            <?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
        </form>
        <?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
    </div>
<?php } ?>
<?php if ( isset( $args['aria-describedby_text'] ) ) : ?>
	<span id="woocommerce_loop_add_to_cart_link_describedby_<?php echo esc_attr( $product->get_id() ); ?>" class="screen-reader-text">
		<?php echo esc_html( $args['aria-describedby_text'] ); ?>
	</span>
<?php endif; ?>