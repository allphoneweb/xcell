<?php

add_action('widgets_init', function () {
    register_widget('Filtered_Product_Tag_Widget');
});

class Filtered_Product_Tag_Widget extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'filtered_product_tag_widget',
            __('מכשירי סלולר', 'woocommerce'),
            ['description' => __('מציג תגיות מוצר רלוונטיות לעמוד בלבד עם סינון פנימי.', 'woocommerce')]
        );
    }

    // public function widget($args, $instance) {
    //     if (!is_shop() && !is_post_type_archive('product') && !is_tax() && !is_search()) {
    //         return;
    //     }

    //     global $wp_query;
    //     $product_ids = wp_list_pluck($wp_query->posts, 'ID');

    //     if (empty($product_ids)) return;

    //     $tags = wp_get_object_terms($product_ids, 'product_tag', [
    //         'orderby' => 'name',
    //         'order' => 'ASC',
    //         'fields' => 'all',
    //     ]);

    //     if (empty($tags) || is_wp_error($tags)) return;

    //     echo $args['before_widget'];
    //     echo $args['before_title'] . 'מכשיר' . $args['after_title'];

    //     echo '<ul class="product-tag-filter">';
    //         foreach ($tags as $tag) {
    //             $current_url = home_url(add_query_arg(null, null));
    //             $filtered_url = add_query_arg('filter_tag', $tag->slug, $current_url);

    //             $class = (isset($_GET['filter_tag']) && $_GET['filter_tag'] === $tag->slug) ? ' class="active"' : '';

    //             echo '<li' . $class . '><a href="' . esc_url($filtered_url) . '">' . esc_html($tag->name) . '</a></li>';
    //         }
    //     echo '</ul>';

    //     if (!empty($_GET['filter_tag'])) {
    //         $base_url = remove_query_arg('filter_tag');
    //         echo '<a href="' . esc_url($base_url) . '">✕ נקה סינון לפי מכשיר</a>';
    //     }

    //     echo $args['after_widget'];
    // }

    public function widget($args, $instance) {
        if (!is_shop() && !is_post_type_archive('product') && !is_tax('product_cat') && !is_tax('phone_series')) {
            return;
        }

        global $wp_query;

        // יצירת cache key ייחודי לפי העמוד הנוכחי
        $cache_key = 'product_tags_widget_';
        if (is_tax('phone_series')) {
            $term = get_queried_object();
            $cache_key .= 'phone_series_' . ($term ? $term->term_id : '0');
        } elseif (is_tax('product_cat')) {
            $term = get_queried_object();
            $cache_key .= 'product_cat_' . ($term ? $term->term_id : '0');
        } else {
            $cache_key .= 'shop';
        }
        
        // נסה לקבל מ-cache
        $tags = get_transient($cache_key);
        
        if (false === $tags) {
            $tags = [];

            if (is_tax('phone_series')) {
                $term = get_queried_object();
                if ($term instanceof WP_Term) {
                    $tag_ids = get_term_meta($term->term_id, 'related_product_tags_ids', true);
                    $tag_ids = is_array($tag_ids) ? array_filter($tag_ids) : [];

                    if (!empty($tag_ids)) {
                        $tags = get_terms([
                            'taxonomy' => 'product_tag',
                            'include' => $tag_ids,
                            'hide_empty' => true,
                            'orderby' => 'name',
                        ]);
                    }
                }
            }

            if (empty($tags)) {
                $product_ids = wp_list_pluck($wp_query->posts, 'ID');
                $tags = wp_get_object_terms($product_ids, 'product_tag', [
                    'orderby' => 'name',
                    'order' => 'ASC',
                    'fields' => 'all',
                ]);
            }
            
            // שמור ל-10 דקות
            set_transient($cache_key, $tags, 10 * MINUTE_IN_SECONDS);
        }

        if (empty($tags) || is_wp_error($tags)) return;

        echo $args['before_widget'];
        echo $args['before_title'] . 'מכשיר סלולר' . $args['after_title'];

            echo '<ul class="product-tag-filter">';
            foreach ($tags as $tag) {
                $current_url = home_url(add_query_arg(null, null));
                $filtered_url = add_query_arg('filter_tag', $tag->slug, $current_url);

                $class = (isset($_GET['filter_tag']) && $_GET['filter_tag'] === $tag->slug) ? ' class="active"' : '';

                echo '<li' . $class . '><a href="' . esc_url($filtered_url) . '">' . esc_html($tag->name) . '</a></li>';
            }
            echo '</ul>';

        if (!empty($_GET['filter_tag'])) {
            $base_url = remove_query_arg('filter_tag');
            echo '<a href="' . esc_url($base_url) . '">✕ נקה סינון לפי מכשיר סלולר</a>';
        }

        echo $args['after_widget'];
    }


    public function form($instance) {
        echo '<p>לא נדרשות הגדרות לווידג\'ט זה.</p>';
    }
}

add_action('pre_get_posts', function($query) {
    if (is_admin() || !$query->is_main_query()) return;

    if (
        is_post_type_archive('product') ||
        is_tax() ||
        is_search()
    ) {
        if (!empty($_GET['filter_tag'])) {
            $specific_tag = sanitize_text_field($_GET['filter_tag']);

            $existing_tax_query = $query->get('tax_query') ?: [];

            $existing_tax_query[] = [
                'taxonomy' => 'product_tag',
                'field'    => 'slug',
                'terms'    => [$specific_tag],
                'operator' => 'IN',
            ];

            $query->set('tax_query', $existing_tax_query);
        }
    }
});

// class Filtered_Product_Tag_Widget extends WP_Widget {
//     public function __construct() {
//         parent::__construct(
//             'filtered_product_tag_widget',
//             __('מכשירי סלולר', 'woocommerce'),
//             ['description' => __('סינון לפי תגיות רלוונטיות לעמוד הנוכחי בלבד.', 'woocommerce')]
//         );
//     }

//     public function widget($args, $instance) {
//         if (!is_shop() && !is_tax() && !is_post_type_archive('product')) {
//             return;
//         }

//         global $wp_query;

//         $product_ids = wp_list_pluck($wp_query->posts, 'ID');

//         if (empty($product_ids)) return;

//         // קבל תגיות שמקושרות למוצרים שמופיעים עכשיו בעמוד
//         $tags = wp_get_object_terms($product_ids, 'product_tag', [
//             'orderby' => 'name',
//             'order' => 'ASC',
//             'fields' => 'all',
//         ]);

//         if (empty($tags) || is_wp_error($tags)) return;

//         echo $args['before_widget'];
//         echo $args['before_title'] . 'מכשיר' . $args['after_title'];
//         echo '<ul class="product-tag-filter">';

//         foreach ($tags as $tag) {
//             $tag_link = get_term_link($tag);
//             if (is_wp_error($tag_link)) continue;

//             echo '<li><a href="' . esc_url($tag_link) . '">' . esc_html($tag->name) . '</a></li>';
//         }

//         echo '</ul>';
//         echo $args['after_widget'];
//     }

//     public function form($instance) {
//         echo '<p>לא נדרשים הגדרות לווידג\'ט זה.</p>';
//     }
// }
