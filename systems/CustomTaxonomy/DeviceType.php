<?php

add_action('init', 'register_device_type_taxonomy');
function register_device_type_taxonomy() {
    register_taxonomy(
        'device_type',
        'product',
        array(
            'label' => 'סוג מכשיר',
            'public' => true,
            'hierarchical' => false,
            'show_admin_column' => true,
            'rewrite' => array('slug' => 'device_type'),
            'meta_box_cb'       => false, // ❌ מבטל את תיבת הבחירה במסך מוצר
        )
    );
}

add_action('product_tag_edit_form_fields', 'add_device_type_select_to_tags');
function add_device_type_select_to_tags($term) {
    $value = get_term_meta($term->term_id, 'device_type', true);
    $device_types = get_terms([
        'taxonomy' => 'device_type',
        'hide_empty' => false,
    ]);
    ?>
    <tr class="form-field">
        <th scope="row"><label for="device_type">סוג מכשיר</label></th>
        <td>
            <select name="device_type" id="device_type">
                <option value="">— בחר סוג מכשיר —</option>
                <?php foreach ($device_types as $m) : ?>
                    <option value="<?php echo esc_attr($m->term_id); ?>" <?php selected($value, $m->term_id); ?>>
                        <?php echo esc_html($m->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
    </tr>
    <?php
}


add_action('edited_product_tag', 'save_device_type_select_in_tags');
function save_device_type_select_in_tags($term_id) {
    if (isset($_POST['device_type'])) {
        update_term_meta($term_id, 'device_type', intval($_POST['device_type']));
    }
}