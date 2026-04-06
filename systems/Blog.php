<?php

add_action('init', 'my_blog_post_type');
function my_blog_post_type() {
    $labels = array(
        'name' => 'בלוג',
        'singular_name' => 'מאמר',
        'add_new' => 'הוסף מאמר',
        'add_new_item' => 'הוסף מאמר חדש',
        'edit_item' => 'ערוך מאמר',
        'new_item' => 'מאמר חדש',
        'view_item' => 'צפה במאמר',
        'search_items' => 'חפש מאמרים',
    );

    register_post_type('blog', array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'blog'),
        'menu_icon' => 'dashicons-welcome-write-blog',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true
    ));

    register_taxonomy('blog_category', 'blog', array(
        'label' => 'קטגוריות',
        'hierarchical' => true,
        'rewrite' => array('slug' => 'blog-category'),
        'show_in_rest' => true
    ));
}

add_action('add_meta_boxes', 'my_blog_background_meta_box');
function my_blog_background_meta_box() {
    add_meta_box('blog_bg_image', 'תמונת רקע', function($post) {
        $value = get_post_meta($post->ID, '_blog_bg_image', true); ?>
        <div>
            <input type="hidden" id="blog_bg_image" name="blog_bg_image" value="<?php echo esc_attr($value); ?>" />

            <img id="blog_bg_preview" src="<?php echo esc_url($value); ?>" style="max-width:100%; display:<?php echo $value ? 'block' : 'none'; ?>;" />

            <br>

            <button type="button" class="button" id="upload_bg_image">בחר תמונה</button>
            <button type="button" class="button" id="remove_bg_image">הסר</button>
        </div>
    <?php }, 'blog','side');

    add_meta_box('blog_reading_time', 'דקות קריאה', function($post) {
        $value = get_post_meta($post->ID, '_blog_reading_time', true); ?>
        <div>
            <label for="blog_reading_time">זמן קריאה משוער (בדקות):</label>
            <br>
            <input type="number" id="blog_reading_time" name="blog_reading_time" value="<?php echo esc_attr($value); ?>" min="1" step="1" style="width: 100px;" />
            <p class="description">הזן את מספר הדקות המשוער לקריאת המאמר</p>
        </div>
    <?php }, 'blog', 'side');

    add_meta_box('blog_views_display', 'סטטיסטיקת צפיות', function($post) {
        $views = get_blog_views($post->ID); ?>
        <div style="text-align: center; padding: 20px;">
            <div style="font-size: 48px; font-weight: bold; color: var(--color-3, #2196F3); margin-bottom: 10px;">
                <?php echo number_format($views); ?>
            </div>
            <div style="font-size: 16px; color: #666;">
                👁️ צפיות במאמר
            </div>
            <p class="description" style="margin-top: 15px; font-size: 12px;">
                מספר הצפיות לא כולל צפיות של מנהלים
            </p>
        </div>
    <?php }, 'blog', 'side', 'high');
}

add_action('save_post', 'my_blog_save_bg_image');
function my_blog_save_bg_image($post_id) {
    if (isset($_POST['blog_bg_image'])) {
        update_post_meta($post_id, '_blog_bg_image', esc_url($_POST['blog_bg_image']));
    }
    
    if (isset($_POST['blog_reading_time'])) {
        update_post_meta($post_id, '_blog_reading_time', intval($_POST['blog_reading_time']));
    }
}

add_action('admin_enqueue_scripts', 'my_blog_admin_scripts');
function my_blog_admin_scripts($hook) {
    global $post;

    if ($post && $post->post_type === 'blog') {
        wp_enqueue_media();
    }
}

add_action('admin_footer', 'my_blog_inline_js');
function my_blog_inline_js() {
    global $post;

    if (!$post || $post->post_type !== 'blog') return; ?>
    <script>
        jQuery(document).ready(function($){

            let frame;

            $('#upload_bg_image').on('click', function(e){
                e.preventDefault();

                if (frame) {
                    frame.open();
                    return;
                }

                frame = wp.media({
                    title: 'בחר תמונת רקע',
                    button: { text: 'בחר' },
                    multiple: false
                });

                frame.on('select', function(){
                    let attachment = frame.state().get('selection').first().toJSON();
                    console.log(attachment);
                    $('input[name="blog_bg_image"]').val(attachment.url);
                    $('#blog_bg_preview').attr('src', attachment.url).show();
                });

                frame.open();
            });

            $('#remove_bg_image').on('click', function(){
                $('input[name="blog_bg_image"]').val('');
                $('#blog_bg_preview').hide();
            });

        });
    </script>
<?php }

add_action('wp_head', 'my_blog_track_views');
function my_blog_track_views() {
    if (is_singular('blog')) {
        global $post;
        
        if (!current_user_can('administrator')) {
            $post_id = $post->ID;
            $views = get_post_meta($post_id, '_blog_views', true);
            $views = $views ? intval($views) : 0;
            $views++;
            update_post_meta($post_id, '_blog_views', $views);
        }
    }
}

function get_blog_views($post_id) {
    $views = get_post_meta($post_id, '_blog_views', true);
    return $views ? intval($views) : 0;
}