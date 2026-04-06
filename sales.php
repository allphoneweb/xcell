<?php
/**
 * Template Name: Sale-Page
 */

defined('ABSPATH') || exit;

get_header('shop');

do_action('woocommerce_before_main_content');

?>

<header class="woocommerce-products-header">
    <h1 class="woocommerce-products-header__title page-title">מבצעים</h1>
</header>

<?php

$sale_product_ids = wc_get_product_ids_on_sale();;

// עכשיו נריץ שאילתא עם ה-IDs האלה
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$args = [
    'post_type' => 'product',
    'post_status' => 'publish',
    'posts_per_page' => 12,
    'paged' => $paged,
    'post__in' => $sale_product_ids,
    'orderby' => 'post__in',
];

// שימוש ב-wp_query הגלובלי כדי שהפילטר החכם יעבד
global $wp_query;
$wp_query = new WP_Query($args);

// שמירת ה-IDs ב-query וב-query_vars כדי שהפילטר AJAX ישתמש בהם
$wp_query->query['sale_product_ids'] = $sale_product_ids;
$wp_query->query_vars['sale_product_ids'] = $sale_product_ids;

// העברת ה-IDs ל-JavaScript
wp_localize_script('smart-filter-js', 'salesPageData', [
    'sale_product_ids' => $sale_product_ids
]);

if ($wp_query->have_posts()) {
    
    // הגדרת המשתנים הגלובליים של WooCommerce
    wc_set_loop_prop('total', $wp_query->found_posts);
    wc_set_loop_prop('total_pages', $wp_query->max_num_pages);
    wc_set_loop_prop('per_page', $args['posts_per_page']);
    wc_set_loop_prop('current_page', $paged);
    
    do_action('woocommerce_before_shop_loop');
    
    echo '<div class="shop-loop-wrapper">';
    get_sidebar();
    woocommerce_product_loop_start();

    while ($wp_query->have_posts()) {
        $wp_query->the_post();
        do_action('woocommerce_shop_loop');
        wc_get_template_part('content', 'product');
    }

    woocommerce_product_loop_end();
    echo '</div>';
    
    do_action('woocommerce_after_shop_loop');
    
    wp_reset_postdata();
    
} else {
    do_action('woocommerce_no_products_found');
}

do_action('woocommerce_after_main_content');

do_action('woocommerce_sidebar');

get_footer('shop');