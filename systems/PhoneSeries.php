<?php

add_action('admin_enqueue_scripts', function($hook) {
    $screen = get_current_screen();
    if ($screen && $screen->taxonomy === 'phone_series') {
        wp_enqueue_style('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css');
        wp_enqueue_script('select2', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], null, true);
    }
});


add_action('init', 'register_phone_series_taxonomy');
function register_phone_series_taxonomy() {
    register_taxonomy(
        'phone_series',
        ['product'],
        array(
            'label' => 'סדרות מכשירי סלולר',
            'hierarchical' => true,
            'public' => true,
            'show_ui' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
            'query_var' => true,
            'rewrite' => array(
                'slug' => 'phone-series',
                'with_front' => false,
                'hierarchical' => true,
            ),
        )
    );
}


add_action('phone_series_edit_form_fields', 'add_phone_series_custom_field');
add_action('phone_series_add_form_fields', 'add_phone_series_custom_field');
function add_phone_series_custom_field($term) {
    $term_id = isset($term->term_id) ? $term->term_id : 0;
    $selected_ids = get_term_meta($term_id, 'related_product_tags_ids', true);
    $selected_ids = is_array($selected_ids) ? $selected_ids : [];

    $tags = get_terms(array(
        'taxonomy' => 'product_tag',
        'include' => $selected_ids,
        'hide_empty' => false,
    ));
    ?>
    <tr class="form-field">
        <th scope="row">
            <label for="related_product_tags">תגיות מוצר קשורות</label>
        </th>
        <td>
            <select id="related_product_tags" name="related_product_tags[]" multiple="multiple" style="width: 100%;">
                <?php foreach ($tags as $tag): ?>
                    <option value="<?php echo esc_attr($tag->term_id); ?>" <?php selected(in_array($tag->term_id, $selected_ids)); ?>>
                        <?php echo esc_html($tag->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="description">בחר תגיות מוצר (multiple)</p>
            <script>
                jQuery(document).ready(function($) {
                    $('#related_product_tags').select2({
                        ajax: {
                            url: ajaxurl,
                            dataType: 'json',
                            delay: 250,
                            data: function (params) {
                                return {
                                    action: 'get_product_tags_by_term_id',
                                    q: params.term
                                };
                            },
                            processResults: function (data) {
                                return { results: data };
                            },
                            cache: true
                        },
                        minimumInputLength: 1,
                        width: '100%',
                        placeholder: 'בחר תגיות מוצר'
                    });
                });
            </script>
        </td>
    </tr>
    <?php
}

add_action('edited_phone_series', 'save_phone_series_custom_field');
add_action('created_phone_series', 'save_phone_series_custom_field');
function save_phone_series_custom_field($term_id) {
    if (isset($_POST['related_product_tags'])) {
        $term_ids = array_map('intval', $_POST['related_product_tags']);
        update_term_meta($term_id, 'related_product_tags_ids', $term_ids);
    }
}

add_action('wp_ajax_get_product_tags_by_term_id', function () {
    $search = isset($_GET['q']) ? sanitize_text_field($_GET['q']) : '';
    $results = [];

    $terms = get_terms(array(
        'taxonomy' => 'product_tag',
        'hide_empty' => false,
        'name__like' => $search,
        'number' => 20,
    ));

    foreach ($terms as $term) {
        $results[] = array(
            'id' => $term->term_id,
            'text' => $term->name,
        );
    }

    wp_send_json($results);
});

add_action('template_redirect', function() {
    if (is_tax('phone_series')) {
        global $wp_query;

        // ננטרל כל הגדרה לא נכונה של taxonomy ו־term_id
        unset($wp_query->query_vars['taxonomy']);
        unset($wp_query->query_vars['term_id']);
    }
});

add_action('pre_get_posts', function ($query) {
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if (is_tax('phone_series')) {

        unset($query->query_vars['phone_series']);
        unset($query->query_vars['taxonomy']);
        unset($query->query_vars['term']);
        unset($query->query_vars['term_id']);

        $query->is_tax = false;
        $query->is_archive = true;
        $query->is_post_type_archive = true;

        $query->set('post_type', 'product');

        $term = get_queried_object();
        if (! $term instanceof WP_Term) {
            return;
        }

        $tag_ids = get_term_meta($term->term_id, 'related_product_tags_ids', true);
        if (!is_array($tag_ids) || empty($tag_ids)) {
            return;
        }

        $query->set('tax_query', [
            [
                'taxonomy' => 'product_tag',
                'field'    => 'term_id',
                'terms'    => $tag_ids,
                'operator' => 'IN',
            ],
        ]);
    }
}, 1);

