<?php

add_action('init', 'register_manufacturer_taxonomy');
function register_manufacturer_taxonomy() {
    register_taxonomy(
        'manufacturer',
        'product',
        array(
            'label' => 'יצרנים',
            'public' => true,
            'hierarchical' => false,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'manufacturer'),
            'meta_box_cb'       => false, // ❌ מבטל את תיבת הבחירה במסך מוצר
        )
    );
}

add_action('product_tag_edit_form_fields', 'add_manufacturer_select_to_tags');
function add_manufacturer_select_to_tags($term) {
    $value = get_term_meta($term->term_id, 'manufacturer', true);
    $manufacturers = get_terms([
        'taxonomy' => 'manufacturer',
        'hide_empty' => false,
    ]);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="manufacturer">יצרן</label></th>
        <td>
            <select name="manufacturer" id="manufacturer">
                <option value="">— בחר יצרן —</option>
                <?php foreach ($manufacturers as $m) : ?>
                    <option value="<?php echo esc_attr($m->term_id); ?>" <?php selected($value, $m->term_id); ?>>
                        <?php echo esc_html($m->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <?php
}


add_action('edited_product_tag', 'save_manufacturer_select_in_tags');
function save_manufacturer_select_in_tags($term_id) {
    if (isset($_POST['manufacturer'])) {
        update_term_meta($term_id, 'manufacturer', intval($_POST['manufacturer']));
    }
}

add_filter('manage_edit-manufacturer_columns', function($columns) {
    unset($columns['posts']);
    // $columns['count'] = 'כמות מוצרים';
    return $columns;
});

add_filter('manage_manufacturer_custom_column', function($content, $column_name, $term_id) {
    // if ($column_name !== 'count') return $content;

    // $tags = get_terms([
    //     'taxonomy' => 'product_tag',
    //     'hide_empty' => false,
    //     'meta_query' => [
    //         [
    //             'key'   => 'manufacturer',
    //             'value' => $term_id,
    //         ]
    //     ]
    // ]);

    // if (!$tags || is_wp_error($tags)) {
    //     return '0';
    // }

    // $tag_ids = wp_list_pluck($tags, 'term_id');

    // $query = new WP_Query([
    //     'post_type' => 'product',
    //     'posts_per_page' => -1,
    //     'tax_query' => [
    //         [
    //             'taxonomy' => 'product_tag',
    //             'field'    => 'term_id',
    //             'terms'    => $tag_ids,
    //         ]
    //     ]
    // ]);

    // $count = $query->found_posts;

    // $url = admin_url('edit.php?post_type=product&product_tag=' . implode(',', $tag_ids));

    // return '<a href="' . esc_url($url) . '">' . $count . '</a>';
}, 10, 3);
