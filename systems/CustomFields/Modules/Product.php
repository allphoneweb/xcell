<?php

add_action( 'add_meta_boxes', 'add_product_custom_fields' );
function add_product_custom_fields() {	
    add_meta_box('ProductCustomFields', 'מוצר' ,'ProductFields', 'product', 'normal', 'default');
}

function ProductFields($post) { ?>
    <?php $product_id = $post->ID; ?>
    <div class="tab-container">
        <div class="tab">
            <button class="tablinks active" onclick="openTab(event, 'product-details')">פרטים נוספים למוצר</button>
            <button class="tablinks" onclick="openTab(event, 'product-purchase-limitation')">הגבלות רכישה</button>
            <button class="tablinks" onclick="openTab(event, 'product-sells')" >מבצעים</button>
            <button class="tablinks" onclick="openTab(event, 'product-puslishes')" >פרסום ודפי מוצר</button>
        </div>
        <div class="tabs-content-container">
            <div id="product-details" class="tabcontent" style="display: block;">
                <div class="custom-fields">
                    <p class="form-field subtitle_field">
                        <label for="subtitle_text">תת כותרת</label>
                        <input type="text" name="subtitle_text" id="subtitle_text" value="<?php echo get_post_meta( $product_id, 'subtitle_text', true ); ?>">
                    </p>
                </div>
            </div>
            <div id="product-purchase-limitation" class="tabcontent">
                <div class="custom-fields">
                    <p class="form-field max_qty_per_order">
                        <label for="max_qty_per_order">הגבלת מקסימום כמות להזמנה</label>
                        <input type="text" name="max_qty_per_order" id="max_qty_per_order" value="<?php echo get_post_meta($product_id, 'max_qty_per_order', true); ?>">
                    </p>
                </div>
            </div>
            <div id="product-sells" class="tabcontent">
                <div class="custom-fields">
                    <div class="tab">
                        <button class="subtablinks active" onclick="openSubTab(event, 'price-by-cart')">מחיר לפי סל</button>
                    </div>
                    <div class="subtabs-content-container">
                        <div id="price-by-cart" class="subtabcontent" style="display: block;">
                            <?php $price_by_cart = GetPriceByCart($product_id);  ?>
                            <div class="custom-fields">
                                <p class="form-field">
                                    <label for="price_by_cart[min_order]">סכום הסל</label>
                                    <input type="text" name="price_by_cart[min_order]" id="price_by_cart[min_order]" value="<?php echo (isset($price_by_cart->min_order)? $price_by_cart->min_order: ''); ?>">
                                </p>
                                <p class="form-field">
                                    <label for="price_by_cart[sale_price]">מחיר מבצע</label>
                                    <input type="text" name="price_by_cart[sale_price]" id="price_by_cart[sale_price]" value="<?php echo (isset($price_by_cart->sale_price)? $price_by_cart->sale_price: ''); ?>">
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="product-puslishes" class="tabcontent">
                <div class="custom-fields">
                    <p class="form-field youtube_code">
                        <label for="youtube_code">מזהה סרטון ביוטיוב</label>
                        <input type="text" name="youtube_code" id="youtube_code" value="<?php echo get_post_meta($product_id, 'youtube_code', true); ?>">
                    </p>
                    <p class="form-field product_pdf_file">
                        <?php $custom_product_pdf = get_post_meta($product_id, 'custom_product_pdf', true); ?>
                        <?php echo GetImageUploaderCustomField($custom_product_pdf, 'custom_product_pdf', 'דף מוצר'); ?>
                    </p>
                    <p class="form-field product_video_file">
                        <?php $custom_product_video = get_post_meta($product_id, 'custom_product_video', true); ?>
                        <?php echo GetImageUploaderCustomField($custom_product_video, 'custom_product_video', 'סרטון מוצר'); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
<?php }

add_action( 'woocommerce_process_product_meta', 'woo_add_custom_general_fields_save' );
function woo_add_custom_general_fields_save( $post_id ) {
    
    $subtitle_text = isset( $_POST['subtitle_text'] )? $_POST['subtitle_text']: '';
	update_post_meta( $post_id, 'subtitle_text', htmlspecialchars($subtitle_text, ENT_QUOTES) );
    
    $max_qty_per_order = isset( $_POST['max_qty_per_order'] )? $_POST['max_qty_per_order']: '';
    update_post_meta( $post_id, 'max_qty_per_order', $max_qty_per_order );

    $custom_product_pdf = isset( $_POST['custom_product_pdf'] )? $_POST['custom_product_pdf']: '';
    update_post_meta( $post_id, 'custom_product_pdf', $custom_product_pdf );

    $custom_product_video = isset( $_POST['custom_product_video'] )? $_POST['custom_product_video']: '';
    update_post_meta( $post_id, 'custom_product_video', $custom_product_video );

    $youtube_code = isset( $_POST['youtube_code'] )? $_POST['youtube_code']: '';
    update_post_meta( $post_id, 'youtube_code', $youtube_code );

    $price_by_cart = isset( $_POST['price_by_cart'] )? json_encode($_POST['price_by_cart']): '';
    update_post_meta( $post_id, 'price_by_cart', $price_by_cart );
}

function GetPriceByCart($product_id) {
    if($product_id) {
        $price_by_cart = get_post_meta($product_id, 'price_by_cart', true);
        return $price_by_cart? json_decode($price_by_cart): array();
    }
}

function GetPriceByCartTotal($product_id) {
    $product_new_sale_price = false;
    $parent_id = wp_get_post_parent_id($product_id);
    $variation_id = ($parent_id)? $product_id: NULL;
    $product_id = ($variation_id)? $parent_id: $product_id;
    if($product_id) {
        $price_by_cart = GetPriceByCart($product_id);
        if($price_by_cart && ($price_by_cart->min_order && $price_by_cart->sale_price)) {
            $cart_total = WC()->cart->get_subtotal();
            if($cart_total >= (float)$price_by_cart->min_order) {
                $product_new_sale_price = $price_by_cart->sale_price;
            }
            
        }
    }

	return $product_new_sale_price;
}