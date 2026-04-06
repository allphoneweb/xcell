<?php
/**
 * xcell functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package xcell
 */
date_default_timezone_set('Asia/Jerusalem');

add_theme_support('woocommerce');
add_theme_support('automatic-feed-links');
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
// add_theme_support('wc-product-gallery-zoom');
// add_theme_support('wc-product-gallery-lightbox');
remove_theme_support('wc-product-gallery-zoom');
remove_theme_support('wc-product-gallery-lightbox');
remove_theme_support('wc-product-gallery-slider');


add_filter('woocommerce_redirect_single_search_result', '__return_false');
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false' );
add_filter('woocommerce_product_add_to_cart_redirect', '__return_false');
add_filter( 'wc_product_has_unique_sku', '__return_false' ); 

remove_action('shutdown', 'wp_ob_end_flush_all', 1 );
add_filter('woocommerce_enqueue_styles', '__return_empty_array' );
add_filter('woocommerce_structured_data_product_offer', '__return_empty_array' );
remove_action('woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form');
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
add_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 15);
add_filter('woocommerce_admin_meta_boxes_variations_per_page', function() { return 50; } );
add_action( 'wp_print_scripts', function() { wp_dequeue_script( 'wc-password-strength-meter' ); }, 10 );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
// Disable Gutenberg editor.
add_filter('use_block_editor_for_post_type', '__return_false', 10);

add_action( 'widgets_init', 'my_theme_widgets_init' );
function my_theme_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'mytheme' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'אזור הווידג׳טים הראשי', 'mytheme' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}

add_action('admin_bar_menu', 'add_toolbar_items', 100);
function add_toolbar_items($admin_bar) {
    $admin_bar->add_menu( array(
        'id'    => 'pages',
        'title' => 'עמודים',
        'href'  => site_url(). "/wp-admin/edit.php?post_type=page",
        'meta'  => array(
            'title' => __('עמודים'),            
        ),
    ));

    $admin_bar->add_menu( array(
        'id'    => 'woocommerce',
        'title' => 'Woocommerce',
        'href'  => site_url(). "/wp-admin/admin.php?page=wc-settings",
        'meta'  => array(
            'title' => __('Woocommerce'),            
        ),
    ));
	
    $admin_bar->add_menu( array(
		'id'    => 'woocommerce-products',
        'parent' => 'woocommerce',
        'title' => 'מוצרים',
        'href'  => site_url() . "/wp-admin/edit.php?post_type=product",
        'meta'  => array(
			'title' => __('מוצרים'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

	$admin_bar->add_menu( array(
		'id'    => 'woocommerce-categories',
        'parent' => 'woocommerce-products',
        'title' => 'קטגוריות',
        'href'  => site_url() . "/wp-admin/edit-tags.php?taxonomy=product_cat&post_type=product",
        'meta'  => array(
			'title' => __('קטגוריות'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

	$admin_bar->add_menu( array(
		'id'    => 'product-brands',
        'parent' => 'woocommerce-products',
        'title' => 'מותגים',
        'href'  => site_url() . "/wp-admin/edit-tags.php?taxonomy=product_brand&post_type=product",
        'meta'  => array(
			'title' => __('מותגים'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

	$admin_bar->add_menu( array(
		'id'    => 'product-tags',
        'parent' => 'woocommerce-products',
        'title' => 'תגיות',
        'href'  => site_url() . "/wp-admin/edit-tags.php?taxonomy=product_tag&post_type=product",
        'meta'  => array(
			'title' => __('תגיות'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

	$admin_bar->add_menu( array(
		'id'    => 'product-attributes',
        'parent' => 'woocommerce-products',
        'title' => 'תכונות',
        'href'  => site_url() . "/wp-admin/edit.php?post_type=product&page=product_attributes",
        'meta'  => array(
			'title' => __('תכונות'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

    $admin_bar->add_menu( array(
		'id'    => 'woocommerce-orders',
        'parent' => 'woocommerce',
        'title' => 'הזמנות',
        'href'  => site_url() . "/wp-admin/edit.php?post_type=shop_order",
        'meta'  => array(
			'title' => __('הזמנות'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

	$admin_bar->add_menu( array(
		'id'    => 'woocommerce-settings',
        'parent' => 'woocommerce',
        'title' => 'הגדרות',
        'href'  => site_url() . "/wp-admin/admin.php?page=wc-settings",
        'meta'  => array(
			'title' => __('הגדרות'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

    $admin_bar->add_menu( array(
		'id'    => 'woocommerce-shipping',
        'parent' => 'woocommerce-settings',
        'title' => 'משלוחים',
        'href'  => site_url() . "/wp-admin/admin.php?page=wc-settings&tab=shipping",
        'meta'  => array(
			'title' => __('משלוחים'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

    $admin_bar->add_menu( array(
		'id'    => 'woocommerce-payment',
        'parent' => 'woocommerce-settings',
        'title' => 'תשלומים',
        'href'  => site_url() . "/wp-admin/admin.php?page=wc-settings&tab=checkout",
        'meta'  => array(
			'title' => __('תשלומים'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));

    $admin_bar->add_menu( array(
		'id'    => 'woocommerce-taxs',
        'parent' => 'woocommerce-settings',
        'title' => 'מיסים',
        'href'  => site_url() . "/wp-admin/admin.php?page=wc-settings&tab=tax&section=standard",
        'meta'  => array(
			'title' => __('מיסים'),
            'target' => '_blank',
            'class' => 'my_menu_item_class'
        ),
    ));
	
	$admin_bar->add_menu( array(
		'id'    => 'website-users',
		'title' => 'משתמשים',
		'href'  => site_url(). "/wp-admin/users.php",
		'meta'  => array(
			'title' => __('משתמשים'),
			'target' => '_blank',       
		),
	));
}

add_filter('woocommerce_default_catalog_orderby', 'misha_default_catalog_orderby');
function misha_default_catalog_orderby( $sort_by ) {
	return 'date';
}

add_action('admin_footer', function() {
	echo "<style>
		input#publish {
			position: fixed;
			bottom: 0;
			left: 0;
			z-index: 9999;
			width: 200px;
			height: 50px;
			font-size: 20px;
			border: 2px solid #000;
		}

		.categorydiv div.tabs-panel {
			height: auto;
			max-height: max-content;
		}

		.categorydiv div.tabs-panel label {
			white-space: nowrap;
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const checkboxes = document.querySelectorAll('.categorydiv div.tabs-panel ul[data-wp-lists=\"list:product_cat\"] input[type=\"checkbox\"]');
			checkboxes.forEach(cb => {
				if(cb.id === 'in-product_cat-15-2') {
					cb.checked = false;
				}
				
				cb.addEventListener('change', function() {
					if (this.checked) {
						let li = this.closest('li');
						if (li) {
							let parentUl = li.parentElement;
							while (parentUl && parentUl.classList.contains('children')) {
								let parentLi = parentUl.closest('li');
								if (parentLi) {
									let parentCheckbox = parentLi.querySelector('input[type=\"checkbox\"]');
									if (parentCheckbox && !parentCheckbox.checked) {
										parentCheckbox.checked = true;
										parentCheckbox.dispatchEvent(new Event('change', { bubbles: true }));
									}
								}
								parentUl = parentUl.parentElement.closest('ul.children');
							}
						}
					}
				});
			});
		});
	</script>";
});

add_action('admin_footer', function() {
	echo "<style>
		.woobe-section {
			direction: ltr !important;
		}

		.woobe-section #advanced-table td {
		    text-align: right !important;
    		direction: rtl !important;
		}
	</style>
	<script>
		document.addEventListener('DOMContentLoaded', () => {
			document.querySelectorAll('select[name=advanced-table_length] option').forEach(option => {
				option.value = option.value * 100;
				option.innerText = Number(option.innerText) * 100;
			})
		});
	</script>";
});

add_filter( 'default_checkout_billing_country', 'set_default_country' );
add_filter( 'default_checkout_shipping_country', 'set_default_country' );
function set_default_country( $country ) {
    return 'IL';
}

function is_site_admin($user_id = NULL) {
	$user = ($user_id)? get_userdata($user_id): wp_get_current_user();
	if($user) return (in_array( 'administrator', (array) $user->roles))? true: false;
	return false;
}

add_action('admin_head', 'add_refresh_tag_to_orders_page');
function add_refresh_tag_to_orders_page() {
    global $pagenow;
    if($pagenow != 'edit.php') return;
    if(!isset($_GET['post_type'])) return;
    if($_GET['post_type'] != 'shop_order') return;
    echo '<meta http-equiv="refresh" content="180" />';
}


// Don't load Gutenberg-related stylesheets.
add_action( 'wp_enqueue_scripts', 'remove_block_css', 100 );
function remove_block_css() {
    wp_dequeue_style( 'wp-block-library' ); // Wordpress core
    wp_dequeue_style( 'wp-block-library-theme' ); // Wordpress core
    wp_dequeue_style( 'wc-block-style' ); // WooCommerce
    wp_dequeue_style( 'storefront-gutenberg-blocks' ); // Storefront theme
}

add_action('rest_api_init', function () {
    register_rest_route('orema10/v1', '/search-products/get-products/', array(
        'methods' => 'POST',
        'callback' => 'custom_get_search_products',
        'permission_callback' => '__return_true',
    ));
});

function custom_get_search_products($request) {
    $s = $request->get_param('s') ?: "";
    if(!$s || strlen($s) < 3) return new WP_REST_Response(array('message' => 'מחרוזת לא תקינה לחיפוש מוצרים', 's' => $s), 200);
    
    // חיפוש לפי כותרת
    $title_search = new WP_Query(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 20,
        's' => $s,
        'fields' => 'ids'
    ));
    
    // חיפוש לפי ברקוד
    $barcode_search = new WP_Query(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 20,
        'meta_query' => array(
            array(
                'key' => '_global_unique_id',
                'value' => $s,
                'compare' => 'LIKE'
            )
        ),
        'fields' => 'ids'
    ));
    
    // איחוד תוצאות ייחודיות
    $product_ids = array_unique(array_merge($title_search->posts, $barcode_search->posts));
    
    if (empty($product_ids)) {
        return new WP_REST_Response(array('products' => array()), 200);
    }
    
    // טען את כל המטא-דאטה בבת אחת (מונע N+1)
    update_meta_cache('post', $product_ids);
    
    // קבל את המוצרים המלאים
    $products_query = new WP_Query(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'post__in' => $product_ids,
        'posts_per_page' => 20,
        'orderby' => 'post__in'
    ));
    
    $products = array_map(function($item) {
        $product_id = $item->ID;
        return array(
            "product_id" => $product_id,
            "product_image" => get_current_product_image($product_id),
            "link" => get_permalink($product_id),
            "product_title" => strip_tags(get_the_title($product_id)),
            'product_stock_status' => (CheckIfProductIsInStock($product_id)? 'instock': 'outofstock'),
            "product_type" => GetProductType($product_id),
        );
    }, $products_query->posts);
    
    wp_reset_postdata();
    
    return new WP_REST_Response(array('products' => $products), 200);
}



add_filter( 'woocommerce_product_tabs', 'my_remove_description_tab', 11 );
function my_remove_description_tab( $tabs ) {
	unset( $tabs['description'] );
	unset( $tabs['additional_information'] );
	return $tabs;
}

add_filter('woocommerce_available_variation', 'customize_min_qty', 10, 3);
function customize_min_qty($variation_data, $product, $variation) {
    if (isset($variation_data['min_qty'])) {
        $variation_data['min_qty'] = 0;
    }

    return $variation_data;
}

add_action('wp_ajax_nopriv_custom_add_item_to_cart', 'custom_add_item_to_cart');
add_action('wp_ajax_custom_add_item_to_cart', 'custom_add_item_to_cart');
function custom_add_item_to_cart() {
    $product_id = isset($_POST['product_id'])? intval($_POST['product_id']) : 0;
    $variation_id = isset($_POST['variation_id'])? intval($_POST['variation_id']) : 0;
	$quantity = isset($_POST['qty'])? $_POST['qty'] : 0;
	$currVariations = ($variation_id)? get_current_variation_attributes($variation_id): array();
	$cart_item_data = array();
	echo AddProductToCart($product_id, $variation_id, $quantity, $currVariations, $cart_item_data);
	die();
}

add_action('wp_ajax_nopriv_get_mini_cart_items', 'get_mini_cart_items');
add_action('wp_ajax_get_mini_cart_items', 'get_mini_cart_items');
function get_mini_cart_items() {
    $cart_products = array();
    $cart_items = WC()->cart->get_cart();
    
    if (empty($cart_items)) {
        echo json_encode($cart_products);
        die();
    }
    
    // אסוף את כל ה-IDs מראש
    $product_ids = array();
    foreach($cart_items as $cart_item) {
        $product_ids[] = $cart_item['product_id'];
        if (!empty($cart_item['variation_id'])) {
            $product_ids[] = $cart_item['variation_id'];
        }
    }
    
    // טען את כל המטא-דאטה בבת אחת (מונע N+1 queries)
    if (!empty($product_ids)) {
        update_meta_cache('post', array_unique($product_ids));
    }
    
    // עכשיו עבור על העגלה
    foreach($cart_items as $cart_item_key => $cart_item) {
        $product_id = $cart_item['product_id'];
        $variation_id = isset($cart_item['variation_id'])? $cart_item['variation_id']: NULL;
        $real_product_id = ($variation_id)?: $product_id;
        
        if(IsExistProduct($product_id)) {
            $quantity = $cart_item['quantity'];
            $line_total = isset($cart_item['line_total'])? $cart_item['line_total']: (GetCurrentProductPrice($real_product_id) * $quantity);
            $item_attributes = $cart_item['variation'] ?? array();
			$quantity_html = woocommerce_quantity_input(array(
				'input_name'   => "cart[{$cart_item_key}][qty]",
				'input_value'  => $quantity,
				'product_id' => $product_id,
				'variation_id' => ($variation_id?: ''),
				'min_value'    => 1,
			), $cart_item['data'], false);
            $args = array("cart_key" => $cart_item_key, "total_item_price" => $line_total, "quantity" => $quantity, "quantity_html" => $quantity_html, "attributes" => $item_attributes, 'product_link' => get_permalink($product_id));
            $cart_products[] = GetCurrentProductDetails($product_id, $variation_id, $args);
        }
    }

    echo json_encode($cart_products);
    die();
}

add_action('wp_ajax_nopriv_clear_cart', 'clear_cart');
add_action('wp_ajax_clear_cart', 'clear_cart');
function clear_cart() {
    $cart_item_key = $_POST['cart_item_key'];
    if($cart_item_key) WC()->cart->remove_cart_item($cart_item_key);
    else WC()->cart->empty_cart();
    echo WC()->cart->get_subtotal();
    die();
}

function GetCurrentProductDetails($product_id, $variation_id = NULL, $args = array()) {
    $item = array();
    if($product_id) {
        $real_product_id = ($variation_id)? $variation_id: $product_id;
        $product_type = GetProductType($real_product_id);
        $product_sku = get_post_meta($real_product_id, '_sku', true);
        $item = array(
            "img" => get_current_product_image($real_product_id),
            "name" => get_the_title($real_product_id),
            "price" => wc_price(get_post_meta($real_product_id, '_price', true)),
            "barcode" => get_post_meta($real_product_id, '_global_unique_id', true),
            "product_id" => $product_id,
            "variation_id" => $variation_id,
            "real_product_id" => $real_product_id,
            "sku" => $product_sku,
            "type" => $product_type,
            "link" => get_permalink($real_product_id),
            "model_code" => get_post_meta($product_id, 'supplier_sku', true),
            'product_stock_status' => (CheckIfProductIsInStock($real_product_id)? 'instock': 'outofstock'),
            "product_variations" => (($product_type == 'variable')? GetSearchVariableProducts($real_product_id): array()),
        );
    }

    if($args && is_array($args)) {
        foreach($args as $key => $value) {
            $item[$key] = $value;
        }
    }

    return $item;
}

function GetSearchVariableProducts($product_id) {
    $products = array();
    $variations = get_current_available_variations($product_id);
    foreach($variations as $variation) {
        $variation_id = $variation['variation_id'];
        $products[] = array(
			"img" => get_current_product_image($variation_id),
			"name" => get_the_title($variation_id),
			"price" => $variation['display_price'],
			"barcode" => $variation['barcode'],
			"product_id" => $variation_id,
			"sku" => $variation['sku'],
			"type" => "variation",
        );
    }

    return $products;
}

add_action('wp_ajax_nopriv_get_cart_total_items', 'get_cart_total_items');
add_action('wp_ajax_get_cart_total_items', 'get_cart_total_items');
function get_cart_total_items() {
	echo WC()->cart->get_subtotal();
	die();
}


// add_action('admin_init', 'catch_all_ajax_requests');
// function catch_all_ajax_requests() {
//     if (defined('DOING_AJAX') && DOING_AJAX) {
//         $action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : 'no_action';
// 		$user_id = get_current_user_id();
//         error_log("[{$user_id}] AJAX request detected. Action: {$action}");
//     }
// }

add_action('wp_login', 'orel_login_action');
function orel_login_action( $user_login, $user = 0 ) {
    if ( !$user ) return;
	$saved_cart = get_user_meta( $user->ID, '_woocommerce_persistent_cart', true );
	if ( $saved_cart ) {
		if ( empty( WC()->session->cart ) || ! is_array( WC()->session->cart ) || sizeof( WC()->session->cart ) == 0 ) {
			WC()->session->cart = $saved_cart['cart'];
		}
	}
}

add_action('after_setup_theme', 'xcell_register_menus');
function xcell_register_menus() {
	register_nav_menus(array(
			'primary'	=> esc_html__( 'Primary', 'xcell' ),
			'secondary' => esc_html__( 'Top bar menu', 'xcell' ),
		)
	);
}

add_filter( 'woo_variation_swatches_variable_item_custom_attributes', 'add_onclick_to_single_variable_item', 10, 4);
function add_onclick_to_single_variable_item($html_attributes, $data, $attribute_type, $variation_data) {
	$html_attributes['onclick'] = 'CurrentSelectedVariation(this)';
	if(isset($data['product'])) {
		$product = $data['product'];
		$variation = get_variation_by_attribute_and_value($product->get_available_variations(), $data['attribute'],  $data['slug']);
		if($variation) {
			$html_attributes['data-variation-id'] = $variation->get_id();
			$html_attributes['data-stock-status'] = ($variation->is_in_stock())? 'true': 'false';
		}
		$html_attributes['data-product-id'] = $product->get_id();
	}
	return $html_attributes;
}

function get_variation_by_attribute_and_value($variations, $attribute, $value) {
    foreach ($variations as $variation) {
        $variation_attributes = $variation['attributes'];
        foreach ($variation_attributes as $key => $attr_value) {
            if (sanitize_title($attribute) === sanitize_title(str_replace('attribute_', '', $key)) &&
                sanitize_title($value) === sanitize_title($attr_value)) {
                return wc_get_product($variation['variation_id']);
            }
        }
    }

    return null;
}

add_action( 'wp', 'add_default_woocommerce_items' );
function add_default_woocommerce_items() {
	// remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );
}

add_action('woocommerce_before_shop_loop', function() {
	echo '<div class="custom-sorting">';
}, 0);

add_action('woocommerce_before_shop_loop', function() {
	echo '</div>';
	// כפתור סינון למובייל
	echo '<button class="mobile-filter-toggle" aria-label="פתח סינון">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
			<line x1="4" y1="6" x2="20" y2="6"></line>
			<line x1="4" y1="12" x2="20" y2="12"></line>
			<line x1="4" y1="18" x2="20" y2="18"></line>
		</svg>
		<span>סינון מוצרים</span>
	</button>';
}, 99);

add_action( 'init', 'stop_heartbeat', 1 );
function stop_heartbeat() {
	wp_deregister_script('heartbeat');
}

// הוצאת קטגוריות
// add_action('init', function() {
//     if (!isset($_GET['export_product_cats'])) return;

//     $cats = get_terms([
//         'taxonomy'   => 'product_cat',
//         'hide_empty' => false,
//     ]);

//     header('Content-Type: text/csv; charset=utf-8');
//     header('Content-Disposition: attachment; filename=product_categories.csv');

//     echo "\xEF\xBB\xBF";

//     $output = fopen('php://output', 'w');
//     fputcsv($output, ['ID', 'Name', 'Slug', 'Parent', 'Description', 'Count']);

//     foreach ($cats as $cat) {
//         fputcsv($output, [
//             $cat->term_id,
//             $cat->name,
//             $cat->slug,
//             $cat->parent,
//             $cat->description,
//             $cat->count
//         ]);
//     }
//     fclose($output);
//     exit;
// });

// הכנסת קטגוריות
// add_action('init', function () {
//     if (!isset($_GET['import_cats'])) return;

//     $path = get_template_directory() . '/assets/cats.csv';
//     if (!file_exists($path)) exit('CSV not found');

//     $file = fopen($path, 'r');
//     if (!$file) exit('Cannot open CSV');

//     $header = fgetcsv($file);

//     while (($row = fgetcsv($file)) !== false) {
//         list($name, $parent_id) = $row;

//         $existing = term_exists($name, 'product_cat');

//         if ($existing) {
//             wp_update_term($existing['term_id'], 'product_cat', ['parent' => intval($parent_id)]);
//         } else {
//             wp_insert_term($name, 'product_cat', ['parent' => intval($parent_id)]);
//         }
//     }

//     fclose($file);

//     echo "Import done";
//     exit;
// });


// https://xcell.co.il/wp-content/themes/xcell/assets/cats.csv



add_filter( 'woocommerce_single_product_image_thumbnail_html', 'custom_remove_product_link' );
function custom_remove_product_link( $html ) {
	return strip_tags( $html, '<div><img>' );
}

add_action( 'wp_enqueue_scripts', 'xcell_scripts', 10 );
function xcell_scripts() {
	if(!is_shop() || (is_shop() && isset($_GET['s']))) {
		wp_dequeue_style('berocket_lmp_style');
	}

	wp_dequeue_style('block-library');
	wp_dequeue_style('block-library-rtl');
	wp_enqueue_style('xcell-fontawesome-style', get_stylesheet_directory_uri() . '/assets/lib/font-awesome/css/all.min.css', array(), '1.0.0');
	wp_enqueue_style('xcell-site-style', get_stylesheet_directory_uri() . '/assets/css/style.min.css', array(), time());
	wp_enqueue_style('xcell-cookies-notice-style', get_stylesheet_directory_uri() . '/assets/css/cookies-notice.css', array(), time());
	wp_enqueue_style('xcell-accessibility-style', get_stylesheet_directory_uri() . '/assets/css/accessibility.css', array(), time());
	wp_enqueue_style('xcell-template-default-style', get_stylesheet_directory_uri() . '/assets/css/template-default.css', array(), time());
	wp_enqueue_style('xcell-header-style', get_stylesheet_directory_uri() . '/assets/css/header.css', array(), time());
	wp_enqueue_style('xcell-mini-cart-style', get_stylesheet_directory_uri() . '/assets/css/mini-cart.css', array(), time());
	wp_enqueue_style('xcell-footer-style', get_stylesheet_directory_uri() . '/assets/css/footer.css', array(), time());
	wp_enqueue_script('header-menu', get_stylesheet_directory_uri() . '/assets/js/header-menu.js', array( 'jquery', 'jquery-ui-core' ), '1.0.2', true);
	
	wp_enqueue_style('hamburgers-style', get_stylesheet_directory_uri() . '/assets/lib/hamburgers/hamburgers.min.css', array(), '1.0.0');
	wp_enqueue_script('owl-carousel', get_stylesheet_directory_uri() . '/assets/lib/Owl/owl.carousel.min.js', array( 'jquery', 'jquery-ui-core' ), '1.0.0', true);
	wp_enqueue_script('owl-carousel', get_stylesheet_directory_uri() . '/assets/lib/Owl/owl.animate.js', array( 'jquery', 'jquery-ui-core' ), '1.0.0', true);
	wp_enqueue_style('owl-carousel', get_stylesheet_directory_uri() . '/assets/lib/Owl/owl.carousel.min.css', array(), '1.0.0');
	wp_enqueue_style('owl-carousel-animate', get_stylesheet_directory_uri() . '/assets/lib/Owl/animate.min.css', array(), '1.0.0');

	wp_enqueue_style('xcell-woocommerce-style', get_stylesheet_directory_uri() . '/assets/css/woocommerce.css', array(), time());
	wp_enqueue_style('xcell-woocommerce-widget-area-style', get_stylesheet_directory_uri() . '/assets/css/widget-area.css', array(), time());
	

	if(!is_user_logged_in()) {
		wp_enqueue_style('xcell-login-popup-style', get_stylesheet_directory_uri() . '/assets/css/login-popup.css', array(), time());
	}

	if(is_account_page()) {
		wp_enqueue_style('xcell-myaccount', get_stylesheet_directory_uri() . '/assets/css/my-account.css', array(), time());
	}

	if(is_checkout()) {
		wp_enqueue_style('xcell-checkout', get_stylesheet_directory_uri() . '/assets/css/checkout.css', array(), time());
	}

    if ( is_order_received_page() ) {
        wp_enqueue_style('xcell-thankyou', get_stylesheet_directory_uri() . '/assets/css/thankyou.css', array(), time());
    }


	// if (is_product()) {
	// 	// Slick CSS
	// 	// wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
	// 	// wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
	// 	// wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
	// 	wp_enqueue_style('slick-css', get_stylesheet_directory_uri() . '/assets/lib/slick/slick.css', array(), '1.0.0');
	// 	wp_enqueue_style('slick-theme-css', get_stylesheet_directory_uri() . '/assets/lib/slick/slick-theme.css', array(), '1.0.0');
	// 	wp_enqueue_script('slick-js', get_stylesheet_directory_uri() . '/assets/lib/slick/slick.min.js', array('jquery'), null, true);
	// }
}

add_filter( 'woocommerce_get_image_size_thumbnail', function( $size ) {
	return array('width' => '', 'height' => '', 'crop' => 0);
} );

add_action('woocommerce_before_quantity_input_field', function() {
	// echo '<a class="custom-quantity-minus show" role="button" onclick="changeProductQty(this)">-</a>';
	echo '<div class="success-checkmark">';
		echo '<span class="icon-line line-tip"></span>';
		echo '<span class="icon-line line-long"></span>';
	echo '</div>';
}, 10);

add_action('woocommerce_after_quantity_input_field', function() {
	echo '<a class="custom-quantity-minus show" role="button" onclick="changeProductQty(this)">-</a>';
	echo '<a class="custom-quantity-plus show" role="button" onclick="changeProductQty(this)">+</a>';
}, 10);

function AddProductToCart($product_id, $variation_id, $quantity, $currVariations, $cart_item_data) {
	$is_cart_empty = WC()->cart->is_empty();
	$found = false;
	if(!$is_cart_empty) {
		foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
			if ($cart_item['product_id'] == $product_id && $cart_item['variation_id'] == $variation_id) {
				WC()->cart->set_quantity($cart_item_key, $quantity);
				$found = true;
				break;
			}
		}
	}
	
	if (!$found) WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $currVariations, $cart_item_data);
	
	WC()->cart->calculate_totals();
	WC()->cart->set_session();
	WC()->cart->maybe_set_cart_cookies();
	return WC()->cart->get_subtotal();
}

add_action( 'wp_enqueue_scripts', function () {
	if(is_front_page() || is_single() ) wp_dequeue_script('wc-cart-fragments');
}, 11);

// add_action( 'wp_enqueue_scripts', 'dequeue_woocommerce_styles_scripts', 99 );
// function dequeue_woocommerce_styles_scripts() {
// 	if ( function_exists( 'is_woocommerce' ) ) {
// 		if ( ! is_woocommerce() && ! is_cart() && ! is_checkout() ) {
// 			wp_dequeue_style( 'woocommerce-general' );
// 			wp_dequeue_style( 'woocommerce-layout' );
// 			wp_dequeue_style( 'woocommerce-smallscreen' );
// 			wp_dequeue_style( 'woocommerce_frontend_styles' );
// 			wp_dequeue_style( 'woocommerce_fancybox_styles' );
// 			wp_dequeue_style( 'woocommerce_chosen_styles' );
// 			wp_dequeue_style( 'woocommerce_prettyPhoto_css' );
// 			wp_dequeue_script( 'wc_price_slider' );
// 			wp_dequeue_script( 'wc-single-product' );
// 			wp_dequeue_script( 'wc-add-to-cart' );
// 			wp_dequeue_script( 'wc-cart-fragments' );
// 			wp_dequeue_script( 'wc-checkout' );
// 			wp_dequeue_script( 'wc-add-to-cart-variation' );
// 			wp_dequeue_script( 'wc-single-product' );
// 			wp_dequeue_script( 'wc-cart' );
// 			wp_dequeue_script( 'wc-chosen' );
// 			wp_dequeue_script( 'woocommerce' );
// 			wp_dequeue_script( 'prettyPhoto' );
// 			wp_dequeue_script( 'prettyPhoto-init' );
// 			wp_dequeue_script( 'jquery-blockui' );
// 			wp_dequeue_script( 'jquery-placeholder' );
// 			wp_dequeue_script( 'fancybox' );
// 			wp_dequeue_script( 'jqueryui' );
// 		}
// 	}
// }


function GetProductType($product_id) {
    $post_type = get_post_type($product_id);
    if ($post_type === 'product_variation') {
        $parent_id = wp_get_post_parent_id($product_id);
        if ($parent_id) return 'variation';
    }

    $product_type_terms = wp_get_post_terms($product_id, 'product_type');
    if (!empty($product_type_terms)) {
        return $product_type_terms[0]->name;
    }

    return false;
}

function GetProductCategoriesIDS($product_id) {
	if($product_id) {
		$parent_id = GetProductIDByVariationID($product_id);
		$check_id = ($parent_id)? $parent_id: $product_id;
		return array_map(fn($term) => $term->term_id, get_the_terms($check_id, 'product_cat'));
	}
}

add_filter( 'woocommerce_available_payment_gateways', 'bbloomer_paypal_disable_manager' );
function bbloomer_paypal_disable_manager($available_gateways) {
	if( is_admin() ) return $available_gateways;
	if(WC()->cart) {
		if((WC()->cart->get_subtotal() + WC()->cart->get_total_tax()) > 6000) unset($available_gateways['cod']);
	}

	return $available_gateways;
}

add_filter( 'intermediate_image_sizes_advanced', 'wpse_240765_image_sizes' );
function wpse_240765_image_sizes( $sizes ){
    return array();
}

add_filter('max_srcset_image_width', 'disable_wp_responsive_images');
function disable_wp_responsive_images() {
	return 1;
}

add_action( 'after_switch_theme', 'yourtheme_woocommerce_image_dimensions', 1 );
function yourtheme_woocommerce_image_dimensions() {
    global $pagenow;
    if ( ! isset( $_GET['activated'] ) || $pagenow != 'themes.php' ) return;
    update_option( 'shop_catalog_image_size', array('width' => '0', 'height' => '0', 'crop' => 0));
    update_option( 'shop_single_image_size', array('width' => '0', 'height' => '0', 'crop' => 0));
    update_option( 'shop_thumbnail_image_size', array('width' => '0', 'height' => '0', 'crop' => 0));
}

// /public_html/wp-content/plugins/woo-variation-swatches/includes/class-woo-variation-swatches-product-page.php : 376
add_action('woo_variation_swatches_variable_item_custom_attributes', 'add_attr_to_variation', 10, 4);
function add_attr_to_variation($html_attributes, $data, $attribute_type, $variation_data ) {
	if(isset($data['stock'])) {
		$html_attributes['data-stock'] = $data['stock']? 'true': 'false';
	} else {
		foreach($data['product']->get_children() as $variation_id) {
			$variation = $product = new WC_Product_Variation($variation_id);
			if(urldecode(array_values($variation->get_attributes())[0]) == $data['option_slug']) {
				$html_attributes['data-stock'] = ($variation->is_in_stock())? 'true': 'false';
				break;
			}
		}
	}
	
	return $html_attributes;
}


add_action( 'woocommerce_product_duplicate', 'remove_data_from_duplicate_product', 10, 2 );
function remove_data_from_duplicate_product($duplicate, $product ) {
	$duplicate_id = $duplicate->get_id();
	if($duplicate->is_type('variable')) {
		$variations = $duplicate->get_available_variations();
		foreach($variations as $variation) {
			$variation_id =  $variation['variation_id'];
			$product_variation = new WC_Product_Variation($variation_id);
			$product_variation->set_global_unique_id('');
			$product_variation->save();
		}
	}

	$duplicate->set_global_unique_id('');
	$duplicate->save();
}

add_filter('woocommerce_get_availability_text', 'themeprefix_change_soldout', 10, 2 );
function themeprefix_change_soldout ( $text, $product) {
	$product_id = $product->get_id();
	if ( !CheckIfProductIsInStock($product_id) ) {
		$text = (is_user_logged_in())? '<p class="stock out-of-stock right">אזל זמנית מהמלאי</p>': '';
	}
	return $text;
}

function IsExistProduct($product_id) {
	return (get_post_status($product_id) === 'publish')? true: false;
}

function CheckIfProductIsInStock($product_id) {
    if ($product_id && IsExistProduct($product_id)) {
		if (GetProductType($product_id) !== 'variable') {
			return get_post_meta($product_id, '_stock_status', true) === 'instock';
		} else {
			foreach (get_current_available_variations($product_id) as $variation) {
				if ($variation['is_in_stock']) return true;
			}
		}
    }
	
    return false;
}

function get_single_variation_attributes($variation_id, $decode_value = false) {
    $attributes = [];
    $meta_data = get_post_meta($variation_id);
    foreach ($meta_data as $meta_key => $meta_value) {
		if (strpos($meta_key, 'attribute_') === 0) {
			$attributes[$meta_key] = ($decode_value)? urldecode($meta_value[0]): $meta_value[0];
		}
	}

    return $attributes;
}

function get_current_available_variations($product_id) {
    $variations = [];
    if (get_post_type($product_id) !== 'product') return $variations;
    
    $variation_ids = get_posts([
        'post_type'   => 'product_variation',
        'post_parent' => $product_id,
        'numberposts' => -1,
        'post_status' => 'publish',
        'fields' => 'ids', // רק IDs לביצועים טובים יותר
    ]);

    if (empty($variation_ids)) return $variations;
    
    // טען את כל המטא-דאטה בבת אחת (מונע N+1 queries)
    update_meta_cache('post', $variation_ids);

    foreach ($variation_ids as $variation_id) {
        $variations[] = array(
            'attributes' => get_single_variation_attributes($variation_id),
            'product_id' => $product_id,
            'variation_id' => $variation_id,
            'display_price' => (float) get_post_meta($variation_id, '_price', true),
            'display_regular_price' => (float) get_post_meta($variation_id, '_regular_price', true),
            'sale_price' => get_post_meta($variation_id, '_sale_price', true),
            'is_in_stock' => (get_post_meta($variation_id, '_stock_status', true) === 'instock'),
            'sku' => get_post_meta($variation_id, '_sku', true),
			'barcode' => get_post_meta($variation_id, '_global_unique_id', true),
		);
    }

    return $variations;
}

function get_current_variation_attributes($variation_id) {
	return ($variation_id && is_numeric($variation_id) && (GetProductType($variation_id) === 'variation'))? get_single_variation_attributes($variation_id): array();
}

add_filter( 'woocommerce_calculated_total', 'custom_calculated_total' );
function custom_calculated_total( $total ) {
	$total = round( $total, 1 );
	return ceil($total);
}

function GetProductIDByVariationID($variation_id) {
	return wp_get_post_parent_id($variation_id);
}

add_filter( 'woocommerce_account_menu_items', 'custom_my_account_menu_items' );
function custom_my_account_menu_items( $items ) {
    unset($items['downloads']);
	$items['edit-address'] = 'כתובות';
    return $items;
}

// add_filter( 'woocommerce_my_account_my_orders_actions', 'add_my_account_my_orders_custom_action', 10, 2 );
// function add_my_account_my_orders_custom_action( $actions, $order ) {
// 	unset($actions['invoice']);
//     return $actions;
// }

function SetCurrentVariations($item) {
	$currVariations = null;
	if(isset($item['variation_id'])) {
		$currVariations = array();
		foreach($item['variation'] as $key => $value) {
			$currVariations[$key] = $value;
		}
	}

	return $currVariations;
}

function SetCartItemData($item) {
	$cart_item_data = array();
	return $cart_item_data;
}


add_action( 'init', 'wpb_remove_schedule_delete' );
function wpb_remove_schedule_delete() {
	remove_action( 'wp_scheduled_delete', 'wp_scheduled_delete' );
}


/*Example Usage [add_to_cart_form id=147]*/
add_shortcode( 'add_to_cart_form', 'add_to_cart_form_shortcode' );
function add_to_cart_form_shortcode( $atts ) {
	if ( empty( $atts ) || !isset( $atts['id'] ) ) return '';
	$single_product = new WP_Query( array(
		'posts_per_page' => 1,
		'post_type' => 'product',
		'post_status' => 'publish',
		'ignore_sticky_posts' => 1,
		'no_found_rows' => 1,
		'p' => absint( $atts['id'] )
	));
	$single_product->is_single = true;
	ob_start();
	global $wp_query;

	$previous_wp_query = $wp_query;

	$wp_query = $single_product;
	while ( $single_product->have_posts() ) {
		$single_product->the_post(); ?>
		<div class="single-product">
			<?php woocommerce_template_single_add_to_cart(); ?>
		</div> <?php
	}

	$wp_query = $previous_wp_query;

	wp_reset_postdata();
	return '<div class="woocommerce">' . ob_get_clean() . '</div>';
}


add_filter( 'body_class', function( $classes ) {
	$add_classes = array();
	if(is_user_logged_in()) {
		array_push($add_classes, 'logged-in');
	}

	if(is_product()) {
		global $post;
		$post_id = $post->ID;
		array_push($add_classes, 'product');
		array_push($add_classes, 'single-product');
		array_push($add_classes, "post-$post_id");
	}

    return array_merge( $classes, $add_classes );
} );


add_filter( 'woocommerce_page_title', 'njengah_woocommerce_page_title');
function njengah_woocommerce_page_title( $page_title ) {
	if( $page_title == 'חנות' ) {
    	return "כל המוצרים";
  	}
}

add_action('admin_head', 'my_custom_fonts');
function my_custom_fonts() {
	$packing_slip_img = get_stylesheet_directory_uri() . '/assets/img/packing-slip-icon.png'; ?>
	<style>
		a.shop-order-action {
			background-size: contain !important;
			background-position: center !important;
			background-repeat: no-repeat !important;
		}
		a.shop-order-action.packing-slip {
			background-image: url("<?= $packing_slip_img; ?>") !important;
		}
	</style>
<?php }

add_filter( 'wc_cart_pdf_destination', 'child_theme_wc_cart_pdf_destination' );
function child_theme_wc_cart_pdf_destination( $dest ) {
    if ( class_exists( '\Mpdf\Output\Destination' ) ) {
        $dest = \Mpdf\Output\Destination::INLINE;
    }

    return $dest;
}

function GetCurrentProductPrice($product_id) {
	$regular_price = get_post_meta($product_id, '_regular_price', true);
	$sale_price = get_post_meta($product_id, '_sale_price', true);
	return $sale_price?: $regular_price;
}

function is_product_on_sale($product_id, $regular_price = NULL, $sale_price = NULL) {
	if($product_id && IsExistProduct($product_id)) {
		$regular_price = $regular_price ?: get_post_meta($product_id, '_regular_price', true);
		$sale_price = $sale_price ?: get_post_meta($product_id, '_sale_price', true);

		$sale_start = get_post_meta($product_id, '_sale_price_dates_from', true);
		$sale_end = get_post_meta($product_id, '_sale_price_dates_to', true);
		$current_time = current_time('timestamp');

		$is_on_sale = $sale_price && $sale_price < $regular_price;
		if ($is_on_sale) {
			if ((!$sale_start || $current_time >= $sale_start) && (!$sale_end || $current_time <= $sale_end)) return true;
		}
	}

    return false;
}

function GetRandomNewProducts($limit = 15) {
    $cache_key = 'random_new_products_' . $limit;
    $products = get_transient($cache_key);
    
    if (false === $products) {
        // קח יותר מוצרים ואז ערבב ידנית (מהיר יותר מ-RAND())
        $products = get_posts(array(
            'post_type'      => 'product',
            'posts_per_page' => $limit * 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_key'       => '_stock_status',
            'meta_value'     => 'instock',
            'date_query'     => array(
                array(
                    'after' => '30 days ago',
                ),
            ),
            'fields' => 'ids',
        ));
        
        // ערבב ידנית
        shuffle($products);
        $products = array_slice($products, 0, $limit);
        
        // קבל את המוצרים המלאים
        if (!empty($products)) {
            $products = get_posts(array(
                'post_type' => 'product',
                'post__in' => $products,
                'posts_per_page' => $limit,
                'orderby' => 'post__in'
            ));
        }
        
        // שמור ל-1 שעה
        set_transient($cache_key, $products, HOUR_IN_SECONDS);
    }
    
    return $products;
}

function GetHotProducts($limit = 15) {
    $cache_key = 'hot_products_' . $limit;
    $products = get_transient($cache_key);
    
    if (false === $products) {
        $products = get_posts(array(
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'meta_key'       => 'total_sales',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
        ));
        
        // שמור ל-2 שעות
        set_transient($cache_key, $products, 2 * HOUR_IN_SECONDS);
    }
    
    return $products;
}

function GetCartSliderProductHTML($id) {
	$TextHTML = "";
	$product = wc_get_product($id);
    $product_subtitle = get_post_meta($id, 'subtitle_text', true);
	$TextHTML .= "<li class='product type-product post-{$id}'>";
		$TextHTML .= "<a class='woocommerce-LoopProduct-link woocommerce-loop-product__link' href='" . $product->get_permalink() . "'>";
			$TextHTML .= $product->get_image();
			$TextHTML .= "<h2 class='woocommerce-loop-product__title'>" . $product->get_name() . "</h2>";
            $TextHTML .= "<span class='product-subtitle'>" . $product_subtitle . "</span>";
		$TextHTML .= "</a>";
		$TextHTML .= "<span class='price'>" . wc_price($product->get_price()) . "</span>";
		$TextHTML .= woocommerce_quantity_input(array('product_id' => $id), $product, false);
	$TextHTML .= "</li>";

	return $TextHTML;
} 

add_filter( 'woocommerce_quantity_input_args', 'jk_woocommerce_quantity_input_args', 10, 2 );
function jk_woocommerce_quantity_input_args( $args, $product ) {
	// if($args['input_value']) return $args;
    if (is_admin() && !wp_doing_ajax()) {
        return $args;
    }

    $args['min_value'] = 0;
	$is_variable_product = $product->is_type('variable');
	$is_variation_product = $product->is_type('variation');
	$product_id = $product->get_id();
	if($is_variation_product) {
		$args['product_id'] = $product->get_parent_id();
		$args['variation_id'] = $product_id;
	} else {
		$args['product_id'] = $product_id;
	}

	$args['input_value'] = 0;
	$args['quantity_variations'] = array();
	$product_variations_ids = ($is_variable_product)? $product->get_children(): array();
	foreach ( WC()->cart->get_cart() as $cart_key => $cart_item ) {
		$cart_item_product_id = $cart_item['product_id'];
		$cart_item_variation_id = $cart_item['variation_id'];
		$cart_item_quantity = $cart_item['quantity'];
		if(!$is_variable_product) {
			$cart_product_id = $is_variation_product? $cart_item_variation_id: $cart_item_product_id;
			if($product_id == $cart_product_id) {
				$args['input_value'] = $cart_item_quantity;
				break;
			}
		} else if($cart_item_variation_id) {
			if(in_array($cart_item_variation_id, $product_variations_ids)) {
				$args['quantity_variations'][$cart_item_variation_id] = $cart_item_quantity;
			}
		}
	}
    

	return $args;
}


add_action( 'woocommerce_init', 'custom_post_type', 2);
function custom_post_type() {
	// register_post_type( 'mag_post', array(
	// 	'labels' => array(
	// 		'name' => __( 'כתבות' ),
	// 	),
	// 	'public' => true,
    //     'has_archive' => true,
    //     'taxonomies' => array('magazine_type','magazine_tags'),
	// 	'supports' => array( 'title', 'editor', 'custom-fields','thumbnail' ),
    // ));

	removeAllImagesSize();
    flush_rewrite_rules();
}

function removeAllImagesSize() {
	$sizes = get_intermediate_image_sizes();
	foreach($sizes as $size) {
		remove_image_size($size);
	}

	remove_image_size( 'woocommerce_thumbnail' );
    remove_image_size( 'woocommerce_single' );
    remove_image_size( 'woocommerce_gallery_thumbnail' );
    remove_image_size( 'shop_catalog' );
    remove_image_size( 'shop_single' );
    remove_image_size( 'shop_thumbnail' );
    remove_image_size( 'variation_swatches_image_size' );
    remove_image_size( 'variation_swatches_tooltip_size' );
    remove_image_size( 'medium_large' );
    remove_image_size( 'large' );
    remove_image_size( 'medium' );
    remove_image_size( 'thumbnail' );
}

add_filter( 'woocommerce_output_related_products_args', 'bbloomer_change_number_related_products', 9999 );
function bbloomer_change_number_related_products( $args ) {
	$args['posts_per_page'] = wp_is_mobile()? 4: 3;
	$args['columns'] = 1;
	return $args;
}

// add_action( 'template_redirect', 'redirect_cart_to_checkout' );
// function redirect_cart_to_checkout() {
//     if ( is_cart() && ! is_admin() && ! is_ajax() ) {
//         wp_redirect( wc_get_checkout_url() );
//         exit;
//     }
// }

add_action( 'template_redirect', 'redirect_cart_to_checkout' );
function redirect_cart_to_checkout() {

    if ( is_admin() || is_ajax() ) {
        return;
    }

    if ( is_cart() && ! WC()->cart->is_empty() ) {
        wp_redirect( wc_get_checkout_url() );
        exit;
    }
}


add_filter('woocommerce_checkout_fields', 'override_checkout_fields');
function override_checkout_fields($fields) {
	unset( $fields['order']['order_comments'] );

	$fields['billing']['billing_email']['placeholder'] = 'דואר אלקטרוני';
	$fields['billing']['billing_company']['placeholder'] = 'שם העסק';
	$fields['billing']['billing_first_name']['placeholder'] = 'שם פרטי';
	$fields['billing']['billing_last_name']['placeholder'] = 'שם משפחה';
	$fields['billing']['billing_phone']['placeholder'] = 'פלאפון';
	$fields['billing']['billing_city']['placeholder'] = 'עיר';
	$fields['billing']['billing_postcode']['placeholder'] = 'מיקוד';

    $fields['billing']['billing_email']['priority'] = 10;
    $fields['billing']['billing_phone']['priority'] = 20;
	$fields['billing']['billing_first_name']['priority'] = 30;
    $fields['billing']['billing_last_name']['priority'] = 40;
    $fields['billing']['billing_city']['priority'] = 50;
    $fields['billing']['billing_address_1']['priority'] = 60;
    $fields['billing']['billing_address_2']['priority'] = 70;
    $fields['billing']['billing_postcode']['priority'] = 80;
    $fields['billing']['billing_company']['priority'] = 90;
    $fields['billing']['billing_country']['priority'] = 100;

	$fields['billing']['billing_phone']['required'] = true;
	$fields['billing']['billing_postcode']['required'] = false;

	foreach ($fields as $category => $value) {
        foreach ($fields[$category] as $field => $property) {
			if(!$fields[$category][$field]['required']) {
				$fields[$category][$field]['placeholder'] .= ' (אופציונלי)';
			} else {
				$fields[$category][$field]['placeholder'] .= ' (שדה חובה)';
			}
            // unset($fields[$category][$field]['label']);
        }
    }

    return $fields;
}

// add_filter('woocommerce_checkout_required_field_notice', function($notice, $field_label) {
//     // הודעה מותאמת אישית
//     return sprintf('אנא מלא את שדה %s (שדה חובה)', $field_label);
// }, 10, 2);

add_filter( 'woocommerce_billing_fields', 'remove_billing_fields_from_edit_address_page', 20, 1 );
function remove_billing_fields_from_edit_address_page( $billing_fields ) {
    if( is_wc_endpoint_url( 'edit-address' ) ) {
        // unset($billing_fields['billing_postcode']);
        // unset($billing_fields['billing_address_2']);
		unset($billing_fields['billing_country']);
    }
    return $billing_fields;
}

add_filter( 'woocommerce_shipping_fields', 'remove_shipping_fields_from_edit_address_page', 20, 1 );
function remove_shipping_fields_from_edit_address_page( $shipping_fields ) {
    if( is_wc_endpoint_url( 'edit-address' ) ) {
        unset($shipping_fields['shipping_postcode']);
        unset($shipping_fields['shipping_address_2']);
		unset($shipping_fields['shipping_country']);
    }
    return $shipping_fields;
}

add_filter( 'loop_shop_per_page', 'new_loop_shop_per_page', 99999999999999999 );
function new_loop_shop_per_page( $cols ) {
	// $cols = (is_shop() && !isset($_GET['s']))? 24: 999;
	$cols = 36;
	return $cols;
}

add_filter( 'woocommerce_get_image_size_thumbnail', 'fix_thumbnail_crop' );
add_filter( 'woocommerce_get_image_size_archive_thumbnail', 'fix_thumbnail_crop' );
function fix_thumbnail_crop($size) {
	return array('width' => '', 'height' => '', 'crop' => 0);
}

add_filter( 'gettext', 'woocommerce_translate_texts', 20, 3 );
function woocommerce_translate_texts( $translated_text, $text, $domain ) {
	switch ( $translated_text ) {
		case 'Subtotal' :
			$translated_text = __( 'סה"כ לתשלום', 'woocommerce' );
            break;
	}
	return $translated_text;
}

add_action('wp_logout','go_home');
function go_home(){
	wp_redirect( home_url() );
  	exit();
}

function GetArgsToVariableProduct($product_id, $variation_id, $extra_args = array()) {
	$args = array();
	if($product_id && IsExistProduct($product_id)) {
		if(GetProductType($product_id) === 'variable') {
			$variations = get_current_available_variations($product_id);
			$idx = $variation_id ? array_search($variation_id, array_map(fn($var) => $var['variation_id'], $variations)): rand(0, count($variations) - 1);
			$idx = ($idx)? $idx: rand(0, count($variations) - 1);
			$args['variation'] = $variations[$idx]['attributes'];
		}

		if($extra_args) {
			$args['meta_data'] = array();
			foreach($extra_args as $key => $value) {
				$args['meta_data'][$key] = $value; 
			}
		}
	}

	return $args;
}

function AddProductToOrder($order, $product_id, $price, $quantity, $args = array()) {
	$item_id = 0;
	if($product_id) {
		$product = GetProductIDByVariationID($product_id)? new WC_Product_Variation($product_id): wc_get_product($product_id);
		$product->set_price($price);
		$item_id = $order->add_product($product, $quantity, $args);
		$order->calculate_totals();
		$order->save();
	}

	return $item_id;
}

function getMonth($month) {
    switch($month) {
        case 1: return "ינואר";
        case 2: return "פברואר";
        case 3: return "מרץ";
        case 4: return "אפריל";
        case 5: return "מאי";
        case 6: return "יוני";
        case 7: return "יולי";
        case 8: return "אוגוסט";
        case 9: return "ספטמבר";
        case 10: return "אוקטובר";
        case 11: return "נובמבר";
        case 12: return "דצמבר";
        default: return "-";
    }
}

add_action('woocommerce_single_product_summary', 'close_href_before_product_title', 5);
add_action('woocommerce_before_shop_loop_item_title', 'close_href_before_product_title');
function close_href_before_product_title() {
	global $product;
	$product_id = $product->get_id();
	$subtitle = get_post_meta( $product_id, 'subtitle_text', true );
	$brand_img_src = GetCurrentBrandImg($product_id);
	if($brand_img_src) echo '<img class="brand-logo" src="' . $brand_img_src . '" />';

	if(!is_product()) {
		woocommerce_template_loop_product_title();
		echo "<span class='product-subtitle'>$subtitle</span>";
		echo "</a>";
		remove_action('woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title');
	} else {
		echo "<span class='product-subtitle'>$subtitle</span>";
	}
}

function GetCurrentBrandImg($product_id) {
	$terms = wp_get_post_terms($product_id, 'product_brand');
	if (!empty($terms)) {
		$brand_term = $terms[0];
		$brand_image_id = get_term_meta($brand_term->term_id, 'thumbnail_id', true);
		return wp_get_attachment_url($brand_image_id);
	}
}

function get_current_product_image($product_id, $size = 'woocommerce_thumbnail') {
    $thumbnail_id = get_post_meta($product_id, '_thumbnail_id', true);
    return ($thumbnail_id) ? wp_get_attachment_image($thumbnail_id, $size): wc_placeholder_img($size);
}

add_filter( 'manage_edit-product_columns', 'change_product_columns_filter',10, 1 );
function change_product_columns_filter( $columns ) {
	$columns['product_barcode'] = 'ברקוד';
	unset($columns['featured']);
	return $columns;
}

add_action( 'manage_product_posts_custom_column', 'add_product_columns_data', 10, 2 );
function add_product_columns_data( $column, $postid ) {
    if ( $column == 'product_barcode' ) {
        echo get_post_meta( $postid, '_global_unique_id', true );
    }
}

function getUserFullName($user_id) {
	if($user_id) {
		$user = get_user_by('id', $user_id);
		return ($user)? $user->first_name . " " . $user->last_name: "";
	}

	return 'אורח/ת';
}

function array_reverse_with_keys($a) {
	$rk = array_reverse(array_keys($a));
	$rv = array_reverse(array_values($a));
	return array_combine($rk, $rv);
}

function getCopunsOfOrder($order_id) {
	$order = wc_get_order( $order_id );
	$coupons = array();
	foreach( $order->get_items('coupon') as $item_id => $item ) {
		$data = $item->get_data();
		$coupons[$data['code']] = (int) $data['discount'];
	}

	return $coupons;
}

add_action( 'woocommerce_checkout_order_processed', 'action_woocommerce_resume_order', 10, 3  );
function action_woocommerce_resume_order($order_id, $posted_data, $order) {
	// $order->update_status('wc-on-hold');
}



add_filter('woocommerce_loop_add_to_cart_link', 'custom_loop_add_to_cart_button', 10, 3);
function custom_loop_add_to_cart_button($button, $product, $args) {
	if ($product && $product->is_type('simple')) {
		$product_id =  esc_attr($product->get_id());
		// $button_html = '<a href="%s" data-quantity="1" data-product_id="%s" data-product_sku="%s" class="button product_type_simple add_to_cart_button ajax_add_to_cart" aria-label="%s" rel="nofollow"><i class="fas fa-cart-plus"></i></a>';
		$button_html = '<a onclick="OpenArchiveCartForm(this)" href="%s" data-quantity="1" data-product_id="%s" data-product_sku="%s" class="button product_type_simple add_to_cart_button ajax_add_to_cart" aria-label="%s" rel="nofollow"><i class="fas fa-plus"></i></a>';
        $button = sprintf($button_html, esc_url($product->add_to_cart_url()), $product_id, esc_attr($product->get_sku()), esc_attr($product->get_title()));
    }

    return $button;
}

add_action('wp', 'load_cart_product_quantities_global');
function load_cart_product_quantities_global() {
	if (is_shop() || is_product_category() || is_product_tag()) {
		global $cart_product_quantities;
		$cart_product_quantities = [];

		if ( WC()->cart && ! WC()->cart->is_empty() ) {
			foreach ( WC()->cart->get_cart() as $item ) {
				$cart_product_quantities[ $item['product_id'] ] = $item['quantity'];
			}
		}
	}
}


function format_israeli_phone($phone) {
    $phone = preg_replace('/\D/', '', $phone);
    if (strpos($phone, '0') === 0) $phone = substr($phone, 1);
    return '+972' . $phone;
}

add_filter( 'wp_setup_nav_menu_item', 'add_category_thumbnail_to_menu_title' );
function add_category_thumbnail_to_menu_title( $item ) {
	if ( $item->type === 'taxonomy' && $item->object === 'product_cat' && $item->menu_item_parent != "0" ) {
		$cat_id = $item->object_id;
		$thumbnail_id = get_term_meta( $cat_id, 'thumbnail_id', true );
		$image = wp_get_attachment_url( $thumbnail_id );

		if ( $image ) {
			$item->title = '<img src="' . esc_url($image) . '" /><span>' . esc_html($item->title) . '</span>';
		}
	}
	return $item;
}

add_filter('wp_nav_menu_objects', 'auto_add_product_subcategories_to_menu', 10, 2);
function auto_add_product_subcategories_to_menu($items, $args) {
    // Cache the entire menu
    $menu_id = (isset($args->menu) && is_object($args->menu) && isset($args->menu->term_id)) ? $args->menu->term_id : 0;
    $cache_key = 'nav_menu_with_subcats_' . $menu_id;
    $cached_items = get_transient($cache_key);
    
    // if (false !== $cached_items) {
    //     return $cached_items;
    // }
    
    $original_items = $items;
    $new_items = [];
    
    // אסוף את כל ה-parent IDs בבת אחת
    $parent_ids = array();
    foreach ($original_items as $item) {
        if ($item->object == 'product_cat' && $item->type == 'taxonomy') {
            $parent_ids[] = $item->object_id;
        }
    }
    
    // קבל את כל התת-קטגוריות - שאילתה נפרדת לכל parent
    $all_children = array();
    if (!empty($parent_ids)) {
        foreach ($parent_ids as $parent_id) {
            $child_categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'parent' => $parent_id,
                'hide_empty' => true,
            ));
            
            if (!empty($child_categories) && !is_wp_error($child_categories)) {
                $all_children[$parent_id] = $child_categories;
            }
        }
        
        // טען את כל המטא-דאטה של התמונות בבת אחת
        $all_term_ids = array();
        foreach ($all_children as $children) {
            $all_term_ids = array_merge($all_term_ids, wp_list_pluck($children, 'term_id'));
        }
        if (!empty($all_term_ids)) {
            update_meta_cache('term', $all_term_ids);
        }
    }

    foreach ($original_items as $item) {
        $new_items[] = $item;

        if ($item->object == 'product_cat' && $item->type == 'taxonomy') {
            $children = isset($all_children[$item->object_id]) ? $all_children[$item->object_id] : array();
            
            foreach ($children as $child) {
				$thumbnail_id = get_term_meta($child->term_id, 'thumbnail_id', true);
                $image_url = wp_get_attachment_url($thumbnail_id);
                $child_item = new stdClass();
                $child_item->ID = 100000 + $child->term_id;
                $child_item->db_id = $child_item->ID;
                $child_item->menu_item_parent = $item->ID;
                $child_item->object_id = $child->term_id;
                $child_item->object = 'product_cat';
                $child_item->type = 'taxonomy';
                $child_item->title = GetCurrentThemeSingleCategoryHTML(NULL, $image_url, $child->name);
                $child_item->url = get_term_link($child->term_id, 'product_cat');
                $child_item->target = '';
                $child_item->attr_title = '';
                $child_item->description = '';
                $child_item->classes = array();
                $child_item->xfn = '';
                $child_item->current = false;
                $child_item->current_item_ancestor = false;
                $child_item->current_item_parent = false;

                $new_items[] = $child_item;
            }
        }
    }
    
    // שמור ל-30 דקות
    set_transient($cache_key, $new_items, 30 * MINUTE_IN_SECONDS);
    
    return $new_items;
}

function GetCurrentThemeSingleCategoryHTML($term_link, $image_url, $name) {
	$image_url = esc_url($image_url ? $image_url : wc_placeholder_img_src());
	$TextHTML = '';
	$TextHTML .= $term_link ? '<a class="single-cat-container" href="' . $term_link . '">': '<div class="single-cat-container">';
		$TextHTML .= '<div class="single-cat-img-container"><img src="' . $image_url  . '" class="cat-img" alt="' . esc_html($name) . '" loading="lazy"></div>';
		$TextHTML .= '<span>' . esc_html($name) . '</span>';
	$TextHTML .= $term_link ? '</a>': '</div>';

	return $TextHTML;
}

add_filter('login_form_middle', 'custom_login_placeholders');
function custom_login_placeholders($content) {
    ob_start(); ?>
    <style>
        #loginform label {
			display: none;
		}

        #loginform p.login-remember label {
            display: flex;
            align-items: center;
        }

        #loginform p.login-remember label input[type="checkbox"] {
            min-height: 20px;
            max-height: 20px;
            width: 20px;
            min-width: 20px;
            max-width: 20px;
        }

        #loginform p.login-remember label input[type="checkbox"]:checked:before {
            width: 13px;
            height: 13px;
        }

		#loginform .password-wrapper {
			position: relative;
			margin-bottom: 10px;
		}

		#loginform .password-wrapper input {
			margin-bottom: 0 !important;
			padding-left: 35px;
		}

        #loginform .toggle-password {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 16px;
            user-select: none;
        }
    </style>
    <script>
		document.addEventListener('DOMContentLoaded', function () {
			const user = document.getElementById('user_login');
			const pass = document.getElementById('user_pass');

			if (user && pass) {
				user.setAttribute('placeholder', 'אימייל');
				pass.setAttribute('placeholder', 'סיסמה');

				const wrapper = document.createElement('div');
            	wrapper.className = 'password-wrapper';

				const toggle = document.createElement('span');
				toggle.className = 'toggle-password';
				toggle.innerHTML = '<i class="fas fa-eye"></i>';
				toggle.addEventListener('click', function () {
					const type = pass.getAttribute('type') === 'password' ? 'text' : 'password';
					toggle.innerHTML = (type === 'password') ? '<i class="fas fa-eye"></i>': '<i class="fas fa-eye-slash"></i>';
					pass.setAttribute('type', type);
				});

				pass.parentNode.insertBefore(wrapper, pass);
				wrapper.appendChild(pass);
				wrapper.appendChild(toggle);
			}
		});
    </script>
    <?php return ob_get_clean();
}

add_action('wp_ajax_nopriv_ajax_login', 'handle_ajax_login');
add_action('wp_ajax_ajax_login', 'handle_ajax_login'); // גם למחוברים
function handle_ajax_login() {

    if (
        ! isset($_POST['login_nonce']) ||
        ! wp_verify_nonce($_POST['login_nonce'], 'ajax_login_nonce')
    ) {
        wp_send_json_error([
            'message' => 'בקשה לא חוקית'
        ], 403);
    }

    $username = sanitize_text_field($_POST['log'] ?? '');
    $password = $_POST['pwd'] ?? '';
    $remember = ! empty($_POST['rememberme']);
    $redirect_to = $_POST['redirect_to'] ?? home_url();

    if ($username === '' || $password === '') {
        wp_send_json_error([
            'message' => 'יש למלא שם משתמש וסיסמה'
        ], 400);
    }

    $user = wp_signon([
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => $remember,
    ], is_ssl());

    if (is_wp_error($user)) {
        wp_send_json_error([
            'message' => $user->get_error_message(),
            'code'    => $user->get_error_code()
        ], 401);
    }

    wp_send_json_success([
        'message' => 'התחברת בהצלחה',
        'user_id' => $user->ID,
        'redirect' => apply_filters('ajax_login_redirect', $redirect_to)
    ]);
}


// add_action('wp_ajax_nopriv_ajax_login', 'handle_ajax_login');
// function handle_ajax_login() {
//     if (!isset($_POST['login_nonce']) || !wp_verify_nonce($_POST['login_nonce'], 'ajax_login_nonce')) {
//         echo '<div style="color:red;">בקשה לא חוקית</div>';
//         wp_die();
//     }


//     $username = sanitize_text_field($_POST['log'] ?? '');
//     $password = $_POST['pwd'] ?? '';
//     $remember = isset($_POST['rememberme']);

//     $creds = array(
//         'user_login'    => $username,
//         'user_password' => $password,
//         'remember'      => $remember,
//     );

//     $user = wp_signon($creds, is_ssl());

//     if (is_wp_error($user)) {
//         echo '<div style="color:red;">' . $user->get_error_message() . '</div>';
//     } else {
//         echo '<div style="color:green;">התחברת בהצלחה</div>';
//     }

//     wp_die();
// }

// add_action('wp_enqueue_scripts', function () {
//     wp_localize_script('login-popup', 'LoginData', array(
//         'ajax_url' => admin_url('admin-ajax.php'),
//         'nonce'    => wp_create_nonce('ajax_login_nonce'),
//     ));
// });

add_action('wp_footer', function () { ?>
    <script>
        window.LoginData = {
            ajax_url: "<?php echo esc_url(admin_url('admin-ajax.php')); ?>",
            nonce: "<?php echo wp_create_nonce('ajax_login_nonce'); ?>"
        };
    </script>
<?php }, 1);

function GetQauntityInputCurrentProduct($product, $args) {
	if ($product && $product->get_id() == $args['product_id']) return $product;
	elseif (isset($args['product'])) return $args['product'];
	elseif (isset($args['product_id'])) return wc_get_product($args['product_id']);
	else return NULL;
}

add_filter( 'get_terms_args', function( $args, $taxonomies ) {
    // נרצה להפעיל רק במסך nav-menus.php
    global $pagenow;
    if ( is_admin() && $pagenow === 'nav-menus.php' && in_array('product_cat', (array)$taxonomies, true) ) {
        // להחזיר רק קטגוריות ללא אב
        $args['parent'] = 0;
    }
    return $args;
}, 10, 2 );

add_filter( 'manage_edit-product_tag_columns', 'add_term_cat_and_tag_term_column');
add_filter( 'manage_edit-product_cat_columns', 'add_term_cat_and_tag_term_column');
add_filter( 'manage_edit-product_brand_columns', 'add_term_cat_and_tag_term_column');
function add_term_cat_and_tag_term_column( $columns ) {
    $columns['term_id'] = 'Term ID';
    $columns['release_date'] = 'Release Date';
    return $columns;
}

// ממלא את הערכים של העמודה החדשה
add_filter( 'manage_product_tag_custom_column', 'add_term_cat_and_tag_term_column_content', 10, 3);
add_filter( 'manage_product_cat_custom_column', 'add_term_cat_and_tag_term_column_content', 10, 3);
add_filter( 'manage_product_brand_custom_column', 'add_term_cat_and_tag_term_column_content', 10, 3);
function add_term_cat_and_tag_term_column_content( $out, $column_name, $term_id ) {
    if ( $column_name === 'term_id' ) {
        $out = $term_id;
    }

    if ( $column_name === 'release_date' ) {
        $out = get_term_meta($term_id, 'release_date', true);
    }

    return $out;
}

add_action('product_cat_edit_form_fields', 'add_release_date_to_product_cat', 10, 2);
function add_release_date_to_product_cat($term, $taxonomy) {
	
	$is_term_need_sort_by_release_date = is_term_need_sort_by_release_date($term->term_id, $taxonomy);
	$sort_by_release_date = get_term_meta($term->term_id, 'sort_by_release_date', true);

	if(!$is_term_need_sort_by_release_date) { ?>
		<tr class="form-field">
			<th scope="row">
				<label for="is_featured">מיין את הילדים בקטגוריה לפי תאריך השקה</label>
			</th>
			<td>
				<label>
					<input
						type="checkbox"
						name="sort_by_release_date"
						id="sort_by_release_date"
						value="1"
						<?php checked($sort_by_release_date, '1'); ?>
					/>
				</label>
			</td>
		</tr>
	<?php } else {
		$release_date = get_term_meta($term->term_id, 'release_date', true); ?>
		<tr class="form-field">
			<th scope="row">
				<label for="release_date">תאריך השקה של הדגם</label>
			</th>
			<td>
				<input
					type="date"
					name="release_date"
					id="release_date"
					value="<?php echo esc_attr($release_date); ?>"
				/>
				<p class="description">תאריך השקה של הדגם (לצורך מיון)</p>
			</td>
		</tr>
	<?php }
}

add_action('edited_product_cat', function($term_id, $tt_id) {
    if (isset($_POST['release_date'])) {
        update_term_meta((int)$term_id, 'release_date', sanitize_text_field($_POST['release_date']));
    }

	if (isset($_POST['sort_by_release_date'])) {
        update_term_meta($term_id, 'sort_by_release_date', '1');
    } else {
        delete_term_meta($term_id, 'sort_by_release_date');
    }

}, 10, 2);

function is_term_in_tree($term_id, $root_parent_id, $taxonomy = 'product_cat') {
    $term_id = (int) $term_id;
    $root_parent_id = (int) $root_parent_id;

    if ($term_id === $root_parent_id) {
        return true;
    }

    $ancestors = get_ancestors($term_id, $taxonomy); // מחזיר מערך של כל ההורים עד השורש
    return in_array($root_parent_id, array_map('intval', $ancestors), true);
}

function is_term_need_sort_by_release_date($term_id, $taxonomy = 'product_cat') {
    $term_id = (int) $term_id;
    $ancestors = get_ancestors($term_id, $taxonomy);
	foreach ($ancestors as $ancestor_id) {
        if (get_term_meta($ancestor_id, 'sort_by_release_date', true) === '1') {
            return true;
        }
    }

	return false;
}

/**
 * בודק אם יש לפחות מוצר אחד במלאי בקטגוריה
 */
function category_has_instock_products($term_id) {
    // נסה לקבל מ-cache
    $cache_key = 'category_has_stock_' . $term_id;
    $cached = get_transient($cache_key);
    
    if (false !== $cached) {
        return (bool) $cached;
    }
    
    $args = [
        'post_type'      => 'product',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => true, // אופטימיזציה
        'meta_query'     => [
            [
                'key'   => '_stock_status',
                'value' => 'instock',
            ],
        ],
        'tax_query'      => [
            [
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => [$term_id],
                'include_children' => true,
            ],
        ],
    ];

    $q = new WP_Query($args);
    $has_products = !empty($q->posts);
    
    // שמור ל-15 דקות
    set_transient($cache_key, $has_products ? 1 : 0, 15 * MINUTE_IN_SECONDS);
    
    return $has_products;
}

add_filter('bulk_actions-edit-product', 'register_bulk_publish_products');
function register_bulk_publish_products($bulk_actions) {
    $bulk_actions['bulk_publish_products'] = __('פרסם מוצרים נבחרים', 'textdomain');
    return $bulk_actions;
}

add_filter('handle_bulk_actions-edit-product', 'handle_bulk_publish_products', 10, 3);
function handle_bulk_publish_products($redirect_to, $doaction, $post_ids) {
    if ($doaction !== 'bulk_publish_products') {
        return $redirect_to;
    }

    foreach ($post_ids as $post_id) {
        if (get_post_type($post_id) === 'product') {
            wp_update_post([
                'ID' => $post_id,
                'post_status' => 'publish',
            ]);
        }
    }

    $redirect_to = add_query_arg('bulk_published_products', count($post_ids), $redirect_to);
    return $redirect_to;
}

add_action('admin_notices', 'bulk_publish_products_admin_notice');
function bulk_publish_products_admin_notice() {
    if (!empty($_REQUEST['bulk_published_products'])) {
        $count = intval($_REQUEST['bulk_published_products']);
        printf('<div id="message" class="updated notice is-dismissible"><p>%s</p></div>',
            sprintf(__('פורסמו %s מוצרים.', 'textdomain'), $count)
        );
    }
}

/**
 * WhatsApp button on product page with prefilled message + product link
 */
// add_action('woocommerce_single_product_summary', 'allphone_whatsapp_product_button', 35);
// add_action('woocommerce_before_single_product_summary', 'allphone_whatsapp_product_button', 30);
add_action('woocommerce_product_thumbnails', 'allphone_whatsapp_product_button', 99999999);
function allphone_whatsapp_product_button() {
    if ( ! is_product() ) return;

    $phone = '972559494371';

    $product_id = get_the_ID();
    $product_url = get_permalink($product_id);

    // $product_title = get_the_title($product_id);

    $message = "היי, אשמח לקבל מידע על המוצר הזה:\n\n" . $product_url;

    $whatsapp_url = 'https://wa.me/972559494371?text=' . rawurlencode($message);

    $whatsapp_logo = get_stylesheet_directory_uri() . '/assets/img/WhatsApp_icon.webp';

    echo '<div class="product_whatsapp_button">';
        echo '<img src="' . esc_url($whatsapp_logo) . '" alt="Whatsapp Logo" />'; 
        echo '<a href="' . esc_url($whatsapp_url) . '" target="_blank" rel="noopener noreferrer">אני רוצה לקבל עוד פרטים על המוצר</a>';
    echo '</div>';
}

add_action('wp_footer', function() {
    if (!is_product()) return;
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const gallery = document.querySelector('.woo-product-gallery-slider.images');
            const button  = document.querySelector('.product_whatsapp_button');
            if (gallery && button) {
                gallery.appendChild(button);
            }
        });
    </script>
    <?php
});

/**
 * Custom Open Graph Tags
 */
add_action('wp_head', 'allphone_custom_og_tags', 5);
function allphone_custom_og_tags() {

    if (is_admin()) return;

    global $post;

    $url   = get_permalink();
    $title = get_the_title();
    $desc  = get_bloginfo('description');
    $image = '';

    if (is_product()) {
        $product = wc_get_product(get_the_ID());

        $title = $product->get_name();
        $desc  = wp_strip_all_tags($product->get_short_description());

        if (!$desc) {
            $desc = wp_strip_all_tags($product->get_description());
        }

        if (has_post_thumbnail()) {
            $image_data = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            $image = $image_data[0];
        }
    } elseif (is_singular()) {
        $desc = wp_strip_all_tags(get_the_excerpt());

        if (has_post_thumbnail()) {
            $image_data = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
            $image = $image_data[0];
        }
    }

    if (!$image) {
        $image = get_stylesheet_directory_uri() . '/assets/img/XcellShop.jpeg';
    }

    if(!$desc) {
        $desc = "אצלנו תמצאו מגוון רחב של מוצרי סלולר ומחשוב במחירים המשתלמים בישראל, עם אחריות מלאה, שירות מקצועי וליווי מלא - כדי שתקנו נכון ובראש שקט.";
    }

    ?>

    <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo esc_url($url); ?>" />
    <meta property="og:title" content="<?php echo esc_attr($title); ?>" />
    <meta property="og:description" content="<?php echo esc_attr($desc); ?>" />
    <meta property="og:image" content="<?php echo esc_url($image); ?>" />
    <meta property="og:site_name" content="<?php echo esc_attr(get_bloginfo('name')); ?>" />

    <!-- WhatsApp Specific -->
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />

<?php }

add_filter('the_title', function($title, $post_id){

    if (get_post_type($post_id) !== 'product') {
        return $title;
    }

    $title = str_replace('-', '&#8209;', $title);

    return $title;

}, 10, 2);

add_filter('woocommerce_is_shop', function($is_shop) {
    if (is_page('sales')) {
        return true;
    }

    return $is_shop;
});

add_action('woocommerce_product_query', function($q) {
    if (is_page('sales')) {
        $sale_ids = wc_get_product_ids_on_sale();
        $q->set('post__in', !empty($sale_ids) ? $sale_ids : array(0));
        $q->set('posts_per_page', 20);
    }
});

add_filter('excerpt_length', 'custom_excerpt_length');
function custom_excerpt_length($length) {
    return 30; // מספר מילים
}


add_filter('woocommerce_order_get_formatted_billing_address', 'custom_formatted_billing_address', 10, 3);
function custom_formatted_billing_address($address, $raw_address, $order) {
    $output  = '<p>';
    $output .= '<strong>שם פרטי:</strong> ' . $order->get_billing_first_name() . '<br>';
    $output .= '<strong>שם משפחה:</strong> ' . $order->get_billing_last_name() . '<br>';
    $output .= '<strong>טלפון:</strong> ' . $order->get_billing_phone() . '<br>';
    $output .= '<strong>עיר:</strong> ' . $order->get_billing_city() . '<br>';
    $output .= '<strong>כתובת:</strong> ' . $order->get_billing_address_1() . '<br>';

    if($order->get_billing_address_2()) {
        $output .= '<strong>דירה:</strong> ' . $order->get_billing_address_2() . '<br>';
    }

    if($order->get_billing_postcode()) {
        $output .= '<strong>מיקוד:</strong> ' . $order->get_billing_postcode() . '<br>';
    }

    if($order->get_billing_company()) {
        $output .= '<strong>שם העסק:</strong> ' . $order->get_billing_company() . '<br>';
    }

    $output .= '</p>';

    return $output;
}

require get_template_directory() . '/systems/CustomFields/CustomFields.php';
require get_template_directory() . '/systems/CustomTaxonomy/CustomTaxonomy.php';
require get_template_directory() . '/systems/ExtraProductAddons/ExtraProductAddons.php';
require get_template_directory() . '/systems/OptionPage/OptionPage.php';
require get_template_directory() . '/systems/smart-ajax-product-filter/smart-ajax-product-filter.php';
require get_template_directory() . '/systems/Blog.php';
require get_template_directory() . '/systems/DuplicateCategory.php';
require get_template_directory() . '/widgets/Widgets.php';
// require get_template_directory() . '/systems/LoadMoreProducts.php';
require get_template_directory() . '/systems/PhoneSeries.php';