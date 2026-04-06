<?php
// פונקציה נפרדת לעדכון ספירות הפילטר
function smart_update_filter_ajax() {
    $query_vars = $_POST['query_vars'];
    
    $tax_query = [];
    $meta_query = isset($query_vars['meta_query']) ? $query_vars['meta_query'] : [];
    
    if(!empty($query_vars['tax_query'])) {
        foreach($query_vars['tax_query'] as $key => $tq) {
            if($key === 'relation') {
                $tax_query['relation'] = $tq;
            } elseif(isset($tq['taxonomy'])) {
                if($tq['taxonomy'] === 'product_cat' || $tq['taxonomy'] === 'product_visibility') {
                    $tax_query[] = $tq;
                }
            }
        }
    }
    
    if(isset($query_vars['product_cat']) && !empty($query_vars['product_cat'])) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => $query_vars['product_cat']
        ];
    }
    
    if(!empty($_POST['attributes'])) {
        if(!isset($tax_query['relation'])) {
            $tax_query['relation'] = 'AND';
        }
        
        foreach($_POST['attributes'] as $tax=>$terms) {
            $decoded_terms = array_map('urldecode', $terms);
            
            $tax_query[] = [
                'taxonomy'=>$tax,
                'field'=>'slug',
                'terms'=>$decoded_terms
            ];
        }
    }
    
    $min_price = isset($_POST['min_price']) ? floatval($_POST['min_price']) : null;
    $max_price = isset($_POST['max_price']) ? floatval($_POST['max_price']) : null;
    
    if($min_price !== null || $max_price !== null) {
        $min = $min_price !== null ? $min_price : 0;
        $max = $max_price !== null ? $max_price : PHP_INT_MAX;
        
        $meta_query[] = [
            'key' => '_price',
            'value' => [$min, $max],
            'compare' => 'BETWEEN',
            'type' => 'DECIMAL(10,2)',
        ];
    }
    
    if(count($meta_query) > 1 && !isset($meta_query['relation'])) {
        $meta_query['relation'] = 'AND';
    }
    
    $args = [];
    $args['post_type'] = 'product';
    $args['post_status'] = ['publish', 'private'];
    $args['tax_query'] = $tax_query;
    $args['meta_query'] = $meta_query;
    $args['posts_per_page'] = -1;
    $args['fields'] = 'ids';
    
    // אם יש sale_product_ids (עמוד מבצעים), נגביל רק למוצרים האלה
    $base_product_ids = null;
    if(isset($query_vars['sale_product_ids']) && !empty($query_vars['sale_product_ids'])){
        $base_product_ids = $query_vars['sale_product_ids'];
    }
    
    // חיפוש לפי טקסט - קודם נקבל את כל המוצרים המסוננים, ואז נחפש בתוכם
    if(isset($_POST['search_term']) && !empty($_POST['search_term'])){
        $search_term = sanitize_text_field($_POST['search_term']);
        
        // שלב 1: קבלת כל המוצרים המסוננים
        $temp_args = [
            'post_type' => 'product',
            'post_status' => ['publish', 'private'],
            'tax_query' => $tax_query,
            'meta_query' => $meta_query,
            'fields' => 'ids',
            'posts_per_page' => -1
        ];
        if($base_product_ids){
            $temp_args['post__in'] = $base_product_ids;
        }
        $temp_query = new WP_Query($temp_args);
        $filtered_ids = $temp_query->posts;
        wp_reset_postdata();
        
        // שלב 2: חיפוש רק בתוך המוצרים המסוננים
        if(!empty($filtered_ids)){
            $search_args = [
                'post_type' => 'product',
                'post_status' => ['publish', 'private'],
                's' => $search_term,
                'fields' => 'ids',
                'posts_per_page' => -1,
                'post__in' => $filtered_ids
            ];
            $search_query = new WP_Query($search_args);
            $filtered_product_ids = $search_query->posts;
            wp_reset_postdata();
        } else {
            $filtered_product_ids = [];
        }
    } else {
        if($base_product_ids){
            $args['post__in'] = $base_product_ids;
        }
        $filter_query = new WP_Query($args);
        $filtered_product_ids = $filter_query->posts;
        wp_reset_postdata();
    }
    wp_reset_postdata();
    
    $response = [];
    
    $attributes = wc_get_attribute_taxonomies();
    foreach($attributes as $attribute) {
        $taxonomy = 'pa_'.$attribute->attribute_name;
        $terms = get_terms([
            'taxonomy' => $taxonomy,
            'hide_empty' => false
        ]);
        
        if(empty($terms) || is_wp_error($terms)) continue;
        
        foreach($terms as $term) {
            $term_product_ids = get_objects_in_term($term->term_id, $taxonomy);
            $count = count(array_intersect($filtered_product_ids, $term_product_ids));
            
            $response[$taxonomy][$term->slug] = $count;
        }
    }
    
    $product_tags = get_terms([
        'taxonomy' => 'product_tag',
        'hide_empty' => false
    ]);
    
    if(!empty($product_tags) && !is_wp_error($product_tags)) {
        foreach($product_tags as $tag) {
            $tag_product_ids = get_objects_in_term($tag->term_id, 'product_tag');
            $count = count(array_intersect($filtered_product_ids, $tag_product_ids));
            
            $response['product_tag'][$tag->slug] = $count;
        }
    }
    
    $product_brands = get_terms([
        'taxonomy' => 'product_brand',
        'hide_empty' => false
    ]);
    
    if(!empty($product_brands) && !is_wp_error($product_brands)) {
        foreach($product_brands as $brand) {
            $brand_product_ids = get_objects_in_term($brand->term_id, 'product_brand');
            $count = count(array_intersect($filtered_product_ids, $brand_product_ids));
            
            $response['product_brand'][$brand->slug] = $count;
        }
    }
    
    wp_send_json($response);
}

add_action('wp_ajax_smart_update_filter', 'smart_update_filter_ajax');
add_action('wp_ajax_nopriv_smart_update_filter', 'smart_update_filter_ajax');
