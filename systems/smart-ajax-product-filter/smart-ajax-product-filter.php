<?php

class SmartAjaxProductFilter {
    public function __construct() {

        add_shortcode('smart_filter',[$this,'render_filter']);

        add_action('wp_enqueue_scripts',[$this,'assets']);

        add_action('wp_ajax_smart_filter_products',[$this,'filter_products']);
        add_action('wp_ajax_nopriv_smart_filter_products',[$this,'filter_products']);
        
        add_action('wp_ajax_smart_update_filter',[$this,'update_filter_ajax']);
        add_action('wp_ajax_nopriv_smart_update_filter',[$this,'update_filter_ajax']);
        
        add_action('pre_get_posts',[$this,'apply_url_filters']);
    }
    
    public function apply_url_filters($query){
        
        if(is_admin() || !$query->is_main_query()) return;
        
        if(!is_post_type_archive('product') && !is_tax(get_object_taxonomies('product'))) return;
        
        $tax_query = $query->get('tax_query') ?: [];
        $meta_query = $query->get('meta_query') ?: [];
        $has_filters = false;
        
        foreach($_GET as $key => $value){
            if(strpos($key, 'pa_') === 0){
                $terms = is_array($value) ? $value : [$value];
                
                $tax_query[] = [
                    'taxonomy' => $key,
                    'field' => 'slug',
                    'terms' => $terms
                ];
                
                $has_filters = true;
            }
        }

        $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : null;
        $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : null;

        if($min_price !== null || $max_price !== null){
            $has_filters = true;
            $min = $min_price !== null ? $min_price : 0;
            $max = $max_price !== null ? $max_price : PHP_INT_MAX;
            
            $meta_query[] = [
                'key' => '_price',
                'value' => [$min, $max],
                'compare' => 'BETWEEN',
                'type' => 'DECIMAL(10,2)',
            ];
        }
        
        if($has_filters){
            $query->set('tax_query', $tax_query);
            if(!empty($meta_query)){
                $query->set('meta_query', $meta_query);
            }
            $query->set('posts_per_page', -1);
        }
    }


    public function assets(){

        global $wp_query;

        wp_enqueue_style('nouislider', get_stylesheet_directory_uri() . '/assets/lib/nouislider/nouislider.min.css', [], '15.8.1');
        wp_enqueue_script('nouislider', get_stylesheet_directory_uri() . '/assets/lib/nouislider/nouislider.min.js', [], '15.8.1', true);

        wp_enqueue_script(
            'smart-filter-js',
            get_stylesheet_directory_uri().'/systems/smart-ajax-product-filter/filter.js',
            ['jquery', 'nouislider'],
            time(),
            true
        );

        wp_localize_script('smart-filter-js','smartfilter',[
            'ajaxurl'=>admin_url('admin-ajax.php'),
            'query_vars'=>$wp_query->query_vars
        ]);

        wp_enqueue_style(
            'smart-filter-css',
            get_stylesheet_directory_uri().'/systems/smart-ajax-product-filter/filter.css',
            array(),
            time()
        );
    }

    public function filter_products(){
        $query_vars = $_POST['query_vars'];

        error_log('=== FILTER PRODUCTS DEBUG ===');
        error_log('query_vars: ' . print_r($query_vars, true));
        error_log('search_term: ' . ($_POST['search_term'] ?? 'none'));

        $tax_query = [];
        $meta_query = isset($query_vars['meta_query']) ? $query_vars['meta_query'] : [];
        $has_filters = false;

        if(!empty($query_vars['tax_query'])){
            foreach($query_vars['tax_query'] as $key => $tq){
                if($key === 'relation'){
                    $tax_query['relation'] = $tq;
                } elseif(isset($tq['taxonomy'])){
                    if($tq['taxonomy'] === 'product_cat' || $tq['taxonomy'] === 'product_visibility'){
                        $tax_query[] = $tq;
                    }
                }
            }
        }
        
        if(isset($query_vars['product_cat']) && !empty($query_vars['product_cat'])){
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $query_vars['product_cat']
            ];
        }

        // אם יש taxonomy נוכחי (product_brand, product_cat וכו'), נוסיף אותו
        if(isset($query_vars['taxonomy']) && isset($query_vars['term']) && !empty($query_vars['term'])){
            $current_taxonomy = $query_vars['taxonomy'];
            $current_term = $query_vars['term'];
            
            // בדיקה שלא הוספנו כבר את הטקסונומיה הזו
            $already_added = false;
            foreach($tax_query as $tq){
                if(isset($tq['taxonomy']) && $tq['taxonomy'] === $current_taxonomy){
                    $already_added = true;
                    break;
                }
            }
            
            if(!$already_added){
                $tax_query[] = [
                    'taxonomy' => $current_taxonomy,
                    'field' => 'slug',
                    'terms' => $current_term
                ];
            }
        }

        error_log('tax_query after processing: ' . print_r($tax_query, true));

        if(!empty($_POST['attributes'])){
            $has_filters = true;

            if(!isset($tax_query['relation'])){
                $tax_query['relation'] = 'AND';
            }

            foreach($_POST['attributes'] as $tax=>$terms){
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

        if($min_price !== null || $max_price !== null){
            $has_filters = true;
            $min = $min_price !== null ? $min_price : 0;
            $max = $max_price !== null ? $max_price : PHP_INT_MAX;
            
            $meta_query[] = [
                'key' => '_price',
                'value' => [$min, $max],
                'compare' => 'BETWEEN',
                'type' => 'DECIMAL(10,2)',
            ];
        }

        if(count($meta_query) > 1 && !isset($meta_query['relation'])){
            $meta_query['relation'] = 'AND';
        }

        $args = [];
        
        $args['post_type'] = 'product';
        $args['post_status'] = ['publish', 'private'];
        $args['orderby'] = isset($query_vars['orderby']) ? $query_vars['orderby'] : 'date';
        $args['order'] = isset($query_vars['order']) ? $query_vars['order'] : 'DESC';
        $args['tax_query'] = $tax_query;
        $args['meta_query'] = $meta_query;
        $args['posts_per_page'] = $has_filters ? -1 : 12;
        
        // אם יש sale_product_ids (עמוד מבצעים), נגביל רק למוצרים האלה
        $base_product_ids = null;
        if(isset($query_vars['sale_product_ids']) && !empty($query_vars['sale_product_ids'])){
            $base_product_ids = $query_vars['sale_product_ids'];
        }

        // חיפוש לפי טקסט - קודם נקבל את כל המוצרים המסוננים, ואז נחפש בתוכם
        if(isset($_POST['search_term']) && !empty($_POST['search_term'])){
            $search_term = sanitize_text_field($_POST['search_term']);
            
            // שלב 1: קבלת כל המוצרים המסוננים (לפי קטגוריה, מבצעים וכו')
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
                $search_ids = $search_query->posts;
                wp_reset_postdata();
                
                // עכשיו נשתמש רק במוצרים שעברו גם את החיפוש
                $args['post__in'] = !empty($search_ids) ? $search_ids : [0]; // 0 = no results
                $args['orderby'] = 'post__in';
            } else {
                $args['post__in'] = [0]; // no results
            }
        } else if($base_product_ids) {
            $args['post__in'] = $base_product_ids;
            $args['orderby'] = 'post__in';
        }

        $query = new WP_Query($args);

        ob_start();

        if($query->have_posts()){

        woocommerce_product_loop_start();

        while($query->have_posts()){
        $query->the_post();
        wc_get_template_part('content','product');
        }

        woocommerce_product_loop_end();

        }

        wp_reset_postdata();

        echo ob_get_clean();

        wp_die();
    }


    public function render_filter(){

        global $wp_query;

        if(empty($wp_query->posts)) return;

        $query_args = $wp_query->query;
        $query_args['post_type'] = 'product';
        $query_args['posts_per_page'] = -1;
        $query_args['fields'] = 'ids';
        
        $all_products_query = new WP_Query($query_args);
        $product_ids = $all_products_query->posts;
        wp_reset_postdata();

        $attributes = wc_get_attribute_taxonomies();

        $current_cat = '';

        if(is_product_category()){
            $term = get_queried_object();
            $current_cat = $term->slug;
        }

        global $wpdb;
        
        $tax_query_sql = '';
        if (!empty($product_ids)) {
            $ids_string = implode(',', array_map('intval', $product_ids));
            $tax_query_sql = "AND {$wpdb->posts}.ID IN ($ids_string)";
        }
        
        $sql = "
            SELECT MIN(CAST(meta_value AS DECIMAL(10,2))) as min_price, 
                   MAX(CAST(meta_value AS DECIMAL(10,2))) as max_price
            FROM {$wpdb->postmeta}
            INNER JOIN {$wpdb->posts} ON {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id
            WHERE meta_key = '_price'
            AND {$wpdb->posts}.post_type = 'product'
            AND {$wpdb->posts}.post_status = 'publish'
            AND CAST(meta_value AS DECIMAL(10,2)) > 0
            $tax_query_sql
        ";
        
        $prices = $wpdb->get_row($sql);
        $min = $prices->min_price ? (float) $prices->min_price : 0;
        $max = $prices->max_price ? (float) $prices->max_price : 0;

        $cur_min = isset($_GET['min_price']) ? (float) $_GET['min_price'] : $min;
        $cur_max = isset($_GET['max_price']) ? (float) $_GET['max_price'] : $max;

        ob_start();
        ?>

        <div class="smart-filter">

            <input type="hidden" id="current_cat" value="<?php echo esc_attr($current_cat); ?>">

            <div class="filter-group search-group">
                <strong class="filter-title">חיפוש מוצר</strong>
                <div class="filter-options">
                    <input 
                        type="text" 
                        id="product_search" 
                        class="product-search-input" 
                        placeholder="הקלד שם מוצר..."
                    >
                </div>
            </div>

            <div class="filter-group">
                <strong class="filter-title">מחיר</strong>
                
                <div class="filter-options price-range-box">
                    <div class="prw-grid">
                        <div class="prw-field">
                            <label>החל מ-</label>
                            <input class="prw-input" type="number" id="min_price" value="<?php echo esc_attr((int)$cur_min); ?>" min="<?php echo esc_attr((int)$min); ?>" max="<?php echo esc_attr((int)$max); ?>">
                        </div>
                        <div class="prw-dash">-</div>
                        <div class="prw-field">
                            <label>עד</label>
                            <input class="prw-input" type="number" id="max_price" value="<?php echo esc_attr((int)$cur_max); ?>" min="<?php echo esc_attr((int)$min); ?>" max="<?php echo esc_attr((int)$max); ?>">
                        </div>
                    </div>

                    <div class="prw-slider-wrap">
                        <div class="prw-slider"
                             data-min="<?php echo esc_attr($min); ?>"
                             data-max="<?php echo esc_attr($max); ?>"
                             data-cur-min="<?php echo esc_attr($cur_min); ?>"
                             data-cur-max="<?php echo esc_attr($cur_max); ?>"></div>
                    </div>
                </div>
            </div>

            <?php $seen_labels = [];
            foreach($attributes as $attribute){
                $taxonomy = 'pa_'.$attribute->attribute_name;
                $terms = wp_get_object_terms($product_ids, $taxonomy, ['orderby'=>'name']);

                if(empty($terms) || is_wp_error($terms)) continue;
                if(in_array($attribute->attribute_label, $seen_labels)) continue;
                $seen_labels[] = $attribute->attribute_label; ?>

                <div class="filter-group accordion">

                    <strong class="filter-title accordion-title"><?php echo esc_html($attribute->attribute_label); ?></strong>
                    
                    <ul class="filter-options accordion-content">
                        <?php foreach($terms as $term){ 
                            // ספירת מוצרים לתכונה הזו
                            $term_product_ids = get_objects_in_term($term->term_id, $taxonomy);
                            // $count = count(array_intersect($product_ids, $term_product_ids));
                            $filtered_ids = array_intersect($product_ids, $term_product_ids);
                            $instock_ids = array_filter($filtered_ids, function($product_id) {
                                return get_post_meta($product_id, '_stock_status', true) === 'instock';
                            });

                            $count = count($instock_ids);
                            
                            // דילוג על תכונות עם 0 מוצרים
                            if($count == 0) continue;
                        ?>

                            <li>
                                <label>

                                    <input
                                        type="checkbox"
                                        class="smart-filter-input"
                                        data-tax="<?php echo esc_attr($taxonomy); ?>"
                                        value="<?php echo esc_attr($term->slug); ?>"
                                    >

                                    <?php echo esc_html($term->name); ?>
                                    <span class="filter-count">(<?php echo $count; ?>)</span>

                                </label>
                            </li>

                        <?php } ?>
                    </ul>

                </div>
            <?php } ?>

            <?php
            $product_tags = wp_get_object_terms($product_ids, 'product_tag');
            if(!empty($product_tags) && !is_wp_error($product_tags) && count($product_tags) > 1) {
                usort($product_tags, function($a, $b) {
                    return $b->term_id <=> $a->term_id;
                }); ?>
                <div class="filter-group accordion">
                    <strong class="filter-title accordion-title">מכשיר</strong>
                    
                    <ul class="filter-options accordion-content">
                        <?php foreach($product_tags as $tag){ 
                            // ספירת מוצרים לתגית הזו
                            $tag_product_ids = get_objects_in_term($tag->term_id, 'product_tag');
                            // $count = count(array_intersect($product_ids, $tag_product_ids));
                            $filtered_ids = array_intersect($product_ids, $tag_product_ids);
                            $instock_ids = array_filter($filtered_ids, function($product_id) {
                                return get_post_meta($product_id, '_stock_status', true) === 'instock';
                            });

                            $count = count($instock_ids);
                            
                            
                            // דילוג על תגיות עם 0 מוצרים
                            if($count == 0) continue;
                        ?>
                            <li>
                                <label>
                                    <input
                                        type="checkbox"
                                        class="smart-filter-input"
                                        data-tax="product_tag"
                                        data-term-id="<?php echo esc_attr($tag->term_id); ?>"
                                        value="<?php echo esc_attr($tag->slug); ?>"
                                    >
                                    <?php echo esc_html($tag->name); ?>
                                    <span class="filter-count">(<?php echo $count; ?>)</span>
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <?php
            $product_brands = wp_get_object_terms($product_ids, 'product_brand');
            if(!empty($product_brands) && !is_wp_error($product_brands) && count($product_brands) > 1) {
                usort($product_brands, function($a, $b) {
                    return $b->term_id <=> $a->term_id;
                }); ?>

                <div class="filter-group accordion">
                    <strong class="filter-title accordion-title">מותג</strong>
                    
                    <ul class="filter-options accordion-content">
                        <?php foreach($product_brands as $brand){ 
                            $brand_product_ids = get_objects_in_term($brand->term_id, 'product_brand');
                            // $count = count(array_intersect($product_ids, $brand_product_ids));
                            $filtered_ids = array_intersect($product_ids, $brand_product_ids);
                            $instock_ids = array_filter($filtered_ids, function($product_id) {
                                return get_post_meta($product_id, '_stock_status', true) === 'instock';
                            });

                            $count = count($instock_ids);
                            
                            if($count == 0) continue;
                        ?>
                            <li>
                                <label>
                                    <input
                                        type="checkbox"
                                        class="smart-filter-input"
                                        data-tax="product_brand"
                                        data-term-id="<?php echo esc_attr($brand->term_id); ?>"
                                        value="<?php echo esc_attr($brand->slug); ?>"
                                    >
                                    <?php echo esc_html($brand->name); ?>
                                    <span class="filter-count">(<?php echo $count; ?>)</span>
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <?php
            $is_category = is_product_category();
            if ($is_category) {
                $current_term = get_queried_object();
                $product_categories = wp_get_object_terms($product_ids,'product_cat',['parent' => $current_term->term_id]);
            } else {
                $product_categories = wp_get_object_terms($product_ids, 'product_cat',['parent' => 0]);
            }
            
            if(!empty($product_categories) && !is_wp_error($product_categories) && count($product_categories) > 1) {
                usort($product_categories, function($a, $b) {
                    return $b->term_id <=> $a->term_id;
                }); ?>

                <div class="filter-group accordion">
                    <?php if ($is_category) { ?>
                        <strong class="filter-title accordion-title">קטלוג משני</strong>
                    <?php } else { ?>
                        <strong class="filter-title accordion-title">קטלוג ראשי</strong>
                    <?php } ?>
                    
                    <ul class="filter-options accordion-content">
                        <?php foreach($product_categories as $category){ 
                            $category_product_ids = get_objects_in_term($category->term_id, 'product_cat');
                            // $count = count(array_intersect($product_ids, $brand_product_ids));
                            $filtered_ids = array_intersect($product_ids, $category_product_ids);
                            $instock_ids = array_filter($filtered_ids, function($product_id) {
                                return get_post_meta($product_id, '_stock_status', true) === 'instock';
                            });

                            $count = count($instock_ids);
                            
                            if($count == 0) continue;
                        ?>
                            <li>
                                <label>
                                    <input
                                        type="checkbox"
                                        class="smart-filter-input"
                                        data-tax="product_cat"
                                        data-term-id="<?php echo esc_attr($category->term_id); ?>"
                                        value="<?php echo esc_attr($category->slug); ?>"
                                    >
                                    <?php echo esc_html($category->name); ?>
                                    <span class="filter-count">(<?php echo $count; ?>)</span>
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <button type="button" class="clear-filters-btn" style="display:none;">נקה סינון</button>
        </div>

        <?php

        return ob_get_clean();
    }
}

new SmartAjaxProductFilter();