<?php 
require get_template_directory() . '/systems/CustomFields/Modules/Pages/ContactUs.php';
require get_template_directory() . '/systems/CustomFields/Modules/Pages/FAQ.php';
require get_template_directory() . '/systems/CustomFields/Modules/Pages/HomePage.php';

add_action('add_meta_boxes', 'add_custom_fiedls_to_templates');
function add_custom_fiedls_to_templates() {
    switch(GetCurrentThemeKey(get_page_template_slug())) {
        case 'Home-Page':
            add_meta_box('HomePage', 'עמוד הבית', 'HomePageFields', 'page', 'normal','default');
            break;
        case 'Contact-Page':
            add_meta_box('ContactUs', 'צור קשר', 'ContactUsFields', 'page', 'normal','default');
            break;
        case 'FAQ-Page':
            add_meta_box('FAQ', 'שאלות תשובות', 'FAQFields', 'page', 'normal','default');
            break;
    }
}

add_action('save_post', 'save_templates_custom_fieds');
function save_templates_custom_fieds($post_id) {
    SaveHomePageFields($post_id);
    SaveContactUsFields($post_id);
    SaveFAQFields($post_id);
}

function GetCurrentThemeKey($slug) {
    return array_search($slug, get_page_templates());
}