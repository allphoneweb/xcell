<?php

add_action('admin_menu', 'my_custom_options_page');
function my_custom_options_page() {
    add_menu_page(
        'הגדרות מותאמות',
        'הגדרות מותאמות',
        'manage_options',
        'my-custom-settings',
        'my_custom_options_page_html',
        'dashicons-admin-generic',
        0
    );
}

function my_custom_options_page_html() {
    if (!current_user_can('manage_options')) return; ?>
    <div class="wrap">
        <h1>הגדרות מותאמות אישית</h1>
        <form method="post" action="options.php"><?php
            settings_fields('my_custom_settings_group'); // שם הקבוצה
            do_settings_sections('my-custom-settings'); // שם העמוד
            submit_button();
        ?></form>
    </div>
<?php }

add_action('admin_init', 'my_custom_settings_init');
function my_custom_settings_init() {
    register_setting('my_custom_settings_group', 'footer_text');
    register_setting('my_custom_settings_group', 'main_phone');
    register_setting('my_custom_settings_group', 'opening_hours');

    add_settings_section(
        'my_custom_settings_section',
        'הגדרות כלליות',
        '__return_false',
        'my-custom-settings'
    );

    add_settings_field(
        'footer_text',
        'טקסט ל- Fotter',
        'footer_text_option_callback',
        'my-custom-settings',
        'my_custom_settings_section'
    );

    add_settings_field(
        'main_phone',
        'פלאפון',
        'main_phone_option_callback',
        'my-custom-settings',
        'my_custom_settings_section'
    );

    add_settings_field(
        'opening_hours',
        'שעות פתיחה',
        'opening_hours_option_callback',
        'my-custom-settings',
        'my_custom_settings_section'
    );
}

function footer_text_option_callback() {
    $footer_text = get_option('footer_text', '');
    echo '<textarea name="footer_text" >' . esc_attr($footer_text) . '</textarea>';
}

function main_phone_option_callback() {
    $main_phone = get_option('main_phone', '');
    echo '<input type="text" name="main_phone" value="' . esc_attr($main_phone) . '" />';
}

function opening_hours_option_callback() {
    $opening_hours = get_option('opening_hours', '');
    echo '<input type="text" name="opening_hours" value="' . esc_attr($opening_hours) . '" />';
}