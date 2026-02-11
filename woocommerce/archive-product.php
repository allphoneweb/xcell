<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

$term = get_queried_object();
$term_id = ($term && isset($term->term_id))? $term->term_id: NULL;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

/**
 * Hook: woocommerce_shop_loop_header.
 *
 * @since 8.6.0
 *
 * @hooked woocommerce_product_taxonomy_archive_header - 10
 */
do_action( 'woocommerce_shop_loop_header' );

if ( woocommerce_product_loop() ) {
    if(is_product_category()) {
		if($term_id) {
			// $childrens = $term_id? get_terms($term->taxonomy, array('parent' => $term_id, 'hide_empty' => false)): array();
			$sort_by_release_date = get_term_meta($term_id, 'sort_by_release_date', true);
			$hide_empty_or_out_of_stock_categories = true;
			if($sort_by_release_date) {
				// $childrens = get_terms([
				// 	'taxonomy'   => $term->taxonomy,
				// 	'parent'     => $term_id,
				// 	'hide_empty' => false,
				// 	'meta_key'   => 'release_date',
				// 	'orderby'    => 'meta_value',
				// 	'order'      => 'DESC', // מהחדש לישן
				// ]);

				$childrens = get_terms([
					'taxonomy'   => $term->taxonomy,
					'parent'     => $term_id,
					'hide_empty' => $hide_empty_or_out_of_stock_categories,
				]);

				if($hide_empty_or_out_of_stock_categories) {
					$childrens = array_filter($childrens, function($term) {
						return category_has_instock_products($term->term_id);
					});
				}

				$dates = [];
				foreach ($childrens as $t) {
					$d = (string) get_term_meta($t->term_id, 'release_date', true);
					$dates[$t->term_id] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : '0000-00-00';
				}

				usort($childrens, function($a, $b) use ($dates) {
					$da = $dates[$a->term_id] ?? '0000-00-00';
					$db = $dates[$b->term_id] ?? '0000-00-00';

					if ($da !== $db) return strcmp($db, $da); // DESC
					return (int)$b->term_id <=> (int)$a->term_id; // DESC
				});

			} else {
				$childrens = get_terms($term->taxonomy, array('parent' => $term_id, 'hide_empty' => $hide_empty_or_out_of_stock_categories));
				if($hide_empty_or_out_of_stock_categories) {
					$childrens = array_filter($childrens, function($term) {
						return category_has_instock_products($term->term_id);
					});
				}
			}

			if(count($childrens) > 0) {
				echo '<section class="categories">';
					echo '<ul class="the-categories owl-carousel">';
						foreach($childrens as $subcat) {
							$sub_cat_link = get_term_link($subcat, $subcat->taxonomy);
							$sub_cat_img = wp_get_attachment_url( get_term_meta( $subcat->term_id, 'thumbnail_id', true ) );
							// $thumbnail_id = get_term_meta( $subcat->term_id, 'thumbnail_id', true );
							// $sub_cat_img  = $thumbnail_id ? wp_get_attachment_url( $thumbnail_id ) : wc_placeholder_img_src();
							$sub_cat_name = $subcat->name;
							if($sub_cat_link && $sub_cat_name) {
								echo '<li class="single-cat">' . GetCurrentThemeSingleCategoryHTML($sub_cat_link, $sub_cat_img, $sub_cat_name) . '</li>';
							}
						}
					echo '</ul>';
				echo '</section>';
			}
		}
    }

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */
	do_action( 'woocommerce_before_shop_loop' );
	echo '<div class="shop-loop-wrapper">';
	get_sidebar();
	woocommerce_product_loop_start();

		if ( wc_get_loop_prop( 'total' ) ) {
			while ( have_posts() ) {
				the_post();

				/**
				 * Hook: woocommerce_shop_loop.
				 */
				do_action( 'woocommerce_shop_loop' );

				wc_get_template_part( 'content', 'product' );
			}
		}

		woocommerce_product_loop_end();

		/**
		 * Hook: woocommerce_after_shop_loop.
		 *
		 * @hooked woocommerce_pagination - 10
		 */
	echo '</div>';
	do_action( 'woocommerce_after_shop_loop' );
} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
do_action( 'woocommerce_sidebar' );

get_footer( 'shop' );