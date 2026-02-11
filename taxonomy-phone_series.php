<?php
defined('ABSPATH') || exit;

// global $wp_query;
// echo "<pre>";
// var_dump('FINAL QUERY ARGS: ' . print_r($wp_query->query_vars, true));
// echo "</pre>";

get_header('shop');

woocommerce_content();

// do_action('woocommerce_before_main_content');

// if ( have_posts() ) {
//     echo '<ul class="products columns-4">';
//     while ( have_posts() ) {
//         the_post();
//         wc_get_template_part( 'content', 'product' );
//     }
//     echo '</ul>';
// } else {
//     echo '<div style="background:#fee;border:1px solid red;padding:10px;">⚠️ אין מוצרים</div>';
// }

// // סוף content wrapper
// do_action('woocommerce_after_main_content');

get_footer('shop');
