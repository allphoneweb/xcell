<?php
require get_template_directory() . '/systems/CustomFields/Modules/Pages.php';
require get_template_directory() . '/systems/CustomFields/Modules/Product.php';

add_action('wp_ajax_get_new_custom_reapter_row', 'get_new_custom_reapter_row');
function get_new_custom_reapter_row() {
	$idx = $_POST['idx'];
	$functionName = $_POST['functionName'];
	if (function_exists($functionName)) echo $functionName($idx);
	die();
}

add_action('wp_ajax_get_new_custom_reapter_sub_row', 'get_new_custom_reapter_sub_row');
function get_new_custom_reapter_sub_row() {
	$idx = $_POST['idx'];
	$subidx = $_POST['subidx'];
	$functionName = $_POST['functionName'];
	if (function_exists($functionName)) echo $functionName($idx, $subidx);
	die();
}

add_action( 'admin_enqueue_scripts', 'custom_fields_scripts', 10 );
function custom_fields_scripts() {
	wp_enqueue_style( 'custom-fields-drag-and-drop-style', get_stylesheet_directory_uri() . '/systems/CustomFields/Assets/DragAndDrop/DragAndDrop.css', array(), '1.0.0' );
    wp_enqueue_script( 'custom-fields-drag-and-drop-scripts', get_stylesheet_directory_uri() . '/systems/CustomFields/Assets/DragAndDrop/DragAndDrop.js', array( 'jquery', 'jquery-ui-core' ), '1.0.0', true );
    wp_enqueue_style( 'custom_fields-style', get_stylesheet_directory_uri() . '/systems/CustomFields/CustomFields.css', array(), '1.0.1' );
    wp_enqueue_script( 'custom_fields-scripts', get_stylesheet_directory_uri() . '/systems/CustomFields/CustomFields.js', array( 'jquery', 'jquery-ui-core' ), '1.0.2', true );
}

add_action( 'do_meta_boxes', 'remove_default_custom_fields_meta_box', 1, 3 );
function remove_default_custom_fields_meta_box( $post_type, $context, $post ) {
    remove_meta_box( 'postcustom', $post_type, $context );
}

function GetImageUploaderCustomField($attachment_id, $name, $label_text) {
	$textHTML = '';
	$textHTML .= '<div><label for="' . $name . '">' . $label_text . '</label></div>';
	$textHTML .= '<div class="custom-field-image-uploader-container ' . (($attachment_id)? 'has-img-id': '' ). '">';
		$textHTML .= '<input type="hidden" name="' . $name .'" id="' . $name . '" value="' . $attachment_id . '">';
		$textHTML .= '<div class="show-if-img">';
			$textHTML .= '<img class="custom-field-image" src="' . GetAttachmentURL($attachment_id) . '">';
			$textHTML .= '<div class="actions-hover">';
				$textHTML .= '<a class="custom-field-image-uploader-cancel" href="#" title="הסר">X</a>';
			$textHTML .= '</div>';
		$textHTML .= '</div>';
		$textHTML .= '<div class="hide-if-img">';
			$textHTML .= '<a class="custom-field-image-uploader" href="#" title="הסר">הוסף תמונה</a>';
		$textHTML .= '</div>';
	$textHTML .= '</div>';

	return $textHTML;
}

function GetAttachmentURL($attachment_id) {
	if(!$attachment_id) return '';
	$attachment_type = get_post_mime_type($attachment_id);
	switch($attachment_type) {
		case 'video/mp4':
			return site_url() . '/wp-includes/images/media/video.png';
		case 'application/pdf':
			return site_url() . '/wp-includes/images/media/document.png';
		default:
			return wp_get_attachment_url($attachment_id);
	}

	return '';
}

function GetProductCategoriesList($name, $selected_categories = array()) {
	$textHTML = '';
	$class = 'category';
	$categories = get_categories(array('taxonomy' => 'product_cat', 'parent' => 0, 'orderby' => 'name', 'order' => 'ASC', 'hide_empty' => false));
	$textHTML .= '<ul class="product-categories">';
		foreach($categories as $term) {
			$textHTML .= GetSingleProductCategoryHTML($term, $name, $selected_categories, $class, 0);
		}
	$textHTML .= '</ul>';

	return $textHTML;
}

function GetProductBrandsList($name, $selected_categories = array()) {
	$textHTML = '';
	$class = 'brands';
	$categories = get_categories(array('taxonomy' => 'product_brand', 'parent' => 0, 'orderby' => 'name', 'order' => 'ASC', 'hide_empty' => false));
	$textHTML .= '<ul class="product-brands">';
		foreach($categories as $term) {
			$textHTML .= GetSingleProductCategoryHTML($term, $name, $selected_categories, $class, 0);
		}
	$textHTML .= '</ul>';

	return $textHTML;
}

function GetSingleProductCategoryHTML($term, $name, $selected_categories, $class, $margin) {
	$textHTML = '';
	$textHTML .= '<li class="' . $class . '" style="margin-right: ' . $margin . 'px">';
		$textHTML .= '<label>';
			$textHTML .= '<input type="checkbox" name="'.$name.'" value="'.$term->term_id.'" id="'.$name.'['.$term->term_id.']" '.((in_array($term->term_id, $selected_categories))? 'checked="checked"': '').'>';
			$textHTML .= '<span>' . $term->name . '</span>';
		$textHTML .= '</label>';
	$textHTML .= '</li>';
	$child_categories = get_categories(array('taxonomy' => 'product_cat', 'parent' => $term->term_id, 'orderby' => 'name', 'order' => 'ASC'));
	if($child_categories) {
		$class = 'sub-' . $class;
		$margin += 20;
		foreach($child_categories as $child_term) {
			$textHTML .= GetSingleProductCategoryHTML($child_term, $name, $selected_categories, $class, $margin);
		}
	}

	return $textHTML;
}

function GetProductsList($name, $selected_products = array(), $multi = true) {
	$textHTML = '';
	$selected_products_value = ($selected_products)? (is_array($selected_products)? json_encode($selected_products): $selected_products): '';
	$products = wc_get_products(array('limit' => -1, 'return' => 'ids'));
	$textHTML .= '<div class="select-and-preview-container' . (($multi)? ' multi': '') . '">';
		$textHTML .= '<input type="hidden" class="hidden-input-for-values" name="' . $name . '" id="' . $name . '" value="' . $selected_products_value . '">';
		$textHTML .= '<span class="preview-list">';
			$textHTML .= '<ul class="selected-products">';
				if($selected_products && is_array($selected_products)) {
					foreach($selected_products as $product_id) {
						$textHTML .= '<li data-product-id="' . $product_id . '"><span onclick="RemoveSelectedProduct(this)">x</span>' . get_the_title($product_id) . '</li>';
					}
				} else if($selected_products) {
					$textHTML .= '<li data-product-id="' . $selected_products . '"><span onclick="RemoveSelectedProduct(this)">x</span>' . get_the_title($selected_products) . '</li>';
				}
			$textHTML .= '</ul>';
			$textHTML .= '<input type="text" class="search-products-in-dropdown">';
		$textHTML .= '</span>';
		$textHTML .= '<div class="products-dropdown">';
			foreach($products as $product_id) {
				$textHTML .= '<div onclick="AddSelectedProduct(this)" class="single-dropdown-option" ' . ((in_array($product_id, $selected_products)? 'data-selected="true"': '')) . ' data-product-id="' . $product_id . '">';
					$textHTML .= '<p>' . get_the_title($product_id) . '</p>';
				$textHTML .= '</div>';
			}
		$textHTML .= '</div>';
	$textHTML .= '</div>';

	return $textHTML;
}

function GetRepeaterActionsBtns() {
	return '<div class="action-btns-container">
			<button onclick="UpThisRow(this, event)">↑</button>
			<button onclick="removeThisRow(this)">-</button>
			<button onclick="DownThisRow(this, event)">↓</button>
		</div>';
}