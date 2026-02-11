<?php
require get_template_directory() . '/systems/ExtraProductAddons/FixedTabs.php';

add_action('product_cat_add_form_fields', function() {
    ?><div class="form-field">
        <label for="olp_tab_titles"><?php echo esc_html__('טאבים משלימים', 'olp'); ?></label>
        <textarea name="olp_tab_titles" id="olp_tab_titles" rows="6" placeholder="כיסויים<?php echo PHP_EOL; ?>מגני מסך<?php echo PHP_EOL; ?>ציוד נלווה"></textarea>
        <p class="description">כל שורה היא כותרת טאב. לדוגמה: כיסויים, מגני מסך, ציוד נלווה.</p>
    </div><?php
});

add_action('product_cat_edit_form_fields', function($term) {
    $val = get_term_meta($term->term_id, '_olp_tab_titles', true); ?>
    <tr class="form-field">
        <th scope="row"><label for="olp_tab_titles"><?php echo esc_html__('טאבים משלימים', 'olp'); ?></label></th>
        <td>
            <textarea name="olp_tab_titles" id="olp_tab_titles" rows="8" style="width:100%;" placeholder="כיסויים&#10;מגני מסך&#10;ציוד נלווה"><?php echo esc_textarea($val); ?></textarea>
            <p class="description">כל שורה היא כותרת טאב. מוצגים בכל מוצר ששייך לקטגוריה זו (את הפריטים בפועל בוחרים בעמוד המוצר).</p>
        </td>
    </tr><?php
});

add_action('created_product_cat', 'olp_save_tab_titles_meta');
add_action('edited_product_cat',  'olp_save_tab_titles_meta');
function olp_save_tab_titles_meta($term_id) {
    if (!isset($_POST['olp_tab_titles'])) return;

    $raw = wp_unslash($_POST['olp_tab_titles']);
    $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$raw)));
    $lines = array_values(array_unique($lines));
    update_term_meta($term_id, '_olp_tab_titles', implode("\n", $lines));
}

function olp_get_tabs_from_product_categories($product_id) {
    $term_ids = wc_get_product_term_ids($product_id, 'product_cat');
    $titles = [];
    foreach($term_ids as $tid){
        $raw = get_term_meta($tid, '_olp_tab_titles', true);
        if(!$raw) continue;
        $lines = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$raw)));
        foreach($lines as $t) {
            if($t !== '') $titles[$t] = true;
        }
    }

    return array_keys($titles);
}

function olp_tab_slug($title) {
    $slug = sanitize_title($title);
    if(!$slug) $slug = md5($title);
    return $slug;
}


add_action('add_meta_boxes', function() {
    add_meta_box('olp_product_tabs_box', 'מוצרים משלימים לפי טאבים (מהקטגוריה)', 'olp_product_tabs_box_html', 'product', 'normal', 'default');
});

function olp_product_tabs_box_html($post) {
    wp_nonce_field('olp_product_tabs_save', 'olp_product_tabs_nonce');

    $tabs = olp_get_tabs_from_product_categories($post->ID);
    $map  = get_post_meta($post->ID, '_olp_tab_map', true);
    if(!is_array($map)) $map = [];
     ?><style>
        .olp-admin-tabs { margin-top:6px; }
        .olp-admin-tab-buttons { display:flex; gap:8px; margin-bottom:10px; flex-wrap:wrap; }
        .olp-admin-tab-buttons .button { border-radius:20px; }
        .olp-admin-tab-buttons .is-active { background:#f3f3f3; }
        .olp-admin-panel { display:none; border:1px solid #e5e5e5; border-radius:8px; padding:10px; }
        .olp-admin-panel.is-active { display:block; }

        .olp-admin-head { font-weight:600; margin-bottom:8px; }
        .olp-search-row { display:flex; gap:8px; align-items:center; margin-bottom:8px; position:relative; }
        .olp-search-input { flex:1; }
        .olp-results { position:absolute; top:100%; left:0; right:0; z-index:100; border:1px solid #ddd; border-radius:6px; max-height:220px; overflow:auto; display:none; background:#fff; }
        .olp-results div { padding:6px 8px; cursor:pointer; }
        .olp-results div:hover { background:#f3f3f3; }
        .olp-chips { display:flex; gap:6px; flex-wrap:wrap; margin-top:6px; }
        .olp-chip { background:#f3f3f3; border-radius:20px; padding:4px 8px; display:inline-flex; align-items:center; gap:6px; }
        .olp-chip button { border:none; background:transparent; cursor:pointer; font-weight:700; }
    </style><?php
    if(empty($tabs)){
        echo '<p>אין טאבים מוגדרים לקטגוריות של המוצר. עבור ל<strong>מוצרים → קטגוריות</strong> והוסף כותרות טאבים.</p>';
        return;
    }

    echo '<div class="olp-admin-tabs">';
        echo '<div class="olp-admin-tab-buttons">';
            $first = true; $i = 0;
            foreach($tabs as $title){
                $id = 'olp-admin-tab-'.(++$i);
                echo '<button type="button" class="button '.($first?'is-active':'').'" data-target="'.esc_attr($id).'">'.esc_html($title).'</button>';
                $first = false;
            }
        echo '</div>';

        // פאנלים
        $first = true; $i = 0;
        foreach($tabs as $title){
            $slug = olp_tab_slug($title);
            $ids  = isset($map[$slug]) && is_array($map[$slug]) ? array_map('absint', $map[$slug]) : [];

            // טען שמות לפריטים קיימים להצגת "צ'יפים"
            $chips = [];
            foreach($ids as $pid){
                $p = wc_get_product($pid);
                if($p && $p->is_type('simple')){
                    $chips[] = ['id'=>$pid, 'text'=>$p->get_name()];
                }
            }

            $id = 'olp-admin-tab-'.(++$i);
            echo '<div class="olp-admin-panel '.($first?'is-active':'').'" id="'.esc_attr($id).'">';
                echo '<div class="olp-admin-head">';
                    echo esc_html($title);
                echo '</div>';

                echo '<div class="olp-search-row">';
                    echo '<input type="text" class="olp-search-input" placeholder="חפש מוצר Simple לפי שם...">';
                    echo '<div class="olp-results"></div>';
                echo '</div>';

                echo '<div class="olp-chips">';
                    foreach($chips as $c){
                        echo '<span class="olp-chip" data-id="'.esc_attr($c['id']).'"><span>'.esc_html($c['text']).'</span><button type="button" title="הסר">&times;</button></span>';
                    }
                echo '</div>';

                echo '<input type="hidden" class="olp-hidden-ids" name="olp_tab_map['.esc_attr($slug).']" value="'.esc_attr(implode(',', $ids)).'">';
            echo '</div>';
            $first = false;
        }
    echo '</div>';

    ?><script>
        (function($){
        function debounce(fn, ms){ var t; return function(){ clearTimeout(t); var self=this,args=arguments; t=setTimeout(function(){ fn.apply(self,args); }, ms||250); }; }

        $(function(){

            // מעבר בין טאבים באדמין
            $(document).on('click', '.olp-admin-tab-buttons .button', function(){
            var $b = $(this), t = $b.data('target'), $wrap = $b.closest('.olp-admin-tabs');
            $wrap.find('.olp-admin-tab-buttons .button').removeClass('is-active');
            $b.addClass('is-active');
            $wrap.find('.olp-admin-panel').removeClass('is-active');
            $wrap.find('#'+t).addClass('is-active');
            });

            // חיפוש מוצרים Simple בלבד
            $(document).on('input', '.olp-search-input', debounce(function(){
            var $in = $(this), q = $in.val().trim(), $panel = $in.closest('.olp-admin-panel');
            var $res = $panel.find('.olp-results');
            if(q.length < 2){ $res.hide().empty(); return; }
            $res.show().html('<div>מחפש...</div>');
            $.post(ajaxurl, {
                action: 'olp_admin_search_simple_products',
                nonce: '<?php echo wp_create_nonce('olp_admin_search'); ?>',
                q: q
            }, function(data){
                $res.empty();
                if(!data || !data.results || !data.results.length){
                $res.append('<div>לא נמצאו תוצאות</div>');
                return;
                }
                data.results.forEach(function(item){
                var row = $('<div/>').text(item.text).attr('data-id', item.id);
                $res.append(row);
                });
            }, 'json');
            }, 300));

            // בחירת תוצאה -> הוספה כצ'יפ + עדכון ה-hidden
            $(document).on('click', '.olp-results div', function(){
            var $d = $(this), id = parseInt($d.data('id'), 10), name = $d.text();
            var $panel = $d.closest('.olp-admin-panel');
            var $chips = $panel.find('.olp-chips');
            var $hidden = $panel.find('.olp-hidden-ids');
            var ids = $hidden.val() ? $hidden.val().split(',').filter(Boolean).map(function(x){return parseInt(x,10);}) : [];
            if(ids.indexOf(id) === -1){
                ids.push(id);
                $hidden.val(ids.join(','));
                var chip = $('<span class="olp-chip"/>').attr('data-id', id).append(
                $('<span/>').text(name),
                $('<button type="button" title="הסר">&times;</button>')
                );
                $chips.append(chip);
            }
            $panel.find('.olp-results').hide().empty();
            $panel.find('.olp-search-input').val('');
            });

            // הסרת צ'יפ
            $(document).on('click', '.olp-chip button', function(){
            var $chip = $(this).closest('.olp-chip'), id = parseInt($chip.data('id'),10);
            var $panel = $chip.closest('.olp-admin-panel');
            var $hidden = $panel.find('.olp-hidden-ids');
            var ids = $hidden.val() ? $hidden.val().split(',').filter(Boolean).map(function(x){return parseInt(x,10);}) : [];
            ids = ids.filter(function(x){ return x!==id; });
            $hidden.val(ids.join(','));
            $chip.remove();
            });

            // קליק מחוץ לחלון תוצאות סוגר
            $(document).on('click', function(e){
            var $open = $('.olp-results:visible');
            if(!$open.length) return;
            if($(e.target).closest('.olp-search-row').length===0){
                $open.hide().empty();
            }
            });

        });
        })(jQuery);
    </script><?php 
}

add_action('save_post_product', function($post_id) {
    if (!isset($_POST['olp_product_tabs_nonce']) || !wp_verify_nonce($_POST['olp_product_tabs_nonce'], 'olp_product_tabs_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $incoming = isset($_POST['olp_tab_map']) ? (array) $_POST['olp_tab_map'] : [];
    $map = [];

    foreach($incoming as $slug => $csv) {
        $ids = array_filter(array_map('absint', array_map('trim', explode(',', (string)$csv))));
        if($ids) $map[$slug] = array_values(array_unique($ids));
    }

    update_post_meta($post_id, '_olp_tab_map', $map);
}, 10, 1);

add_action('wp_ajax_olp_admin_search_simple_products', function() {
    check_ajax_referer('olp_admin_search', 'nonce');
    $q = isset($_POST['q']) ? sanitize_text_field(wp_unslash($_POST['q'])) : '';
    $results = [];
    if(strlen($q) >= 2) {
        $args = [
            'post_type'      => 'product',
            'post_status'    => 'publish',
            's'              => $q,
            'posts_per_page' => 20,
            'fields'         => 'ids',
        ];

        $ids = get_posts($args);
        foreach($ids as $pid) {
            $p = wc_get_product($pid);
            if(!$p || !$p->is_type('simple')) continue;
            $results[] = ['id' => $pid, 'text' => $p->get_name()];
        }
    }
    wp_send_json(['results' => $results]);
});

add_action('wp_enqueue_scripts', function () {
    if (!is_product()) return;
   
    wp_enqueue_style('olp-tabs-style', get_stylesheet_directory_uri() . '/systems/ExtraProductAddons/olp-tabs.css', [], time());
    wp_enqueue_script('olp-tabs-script', get_stylesheet_directory_uri() . '/systems/ExtraProductAddons/olp-tabs.js', array( 'jquery', 'jquery-ui-core' ), '1.0.0', true);
});

add_action('woocommerce_single_product_summary', function () {
    // add_action('woocommerce_before_single_product_summary', function() {
        global $product;
        if (!$product instanceof WC_Product) return;
        if (!function_exists('olp_tab_slug')) return;

        $fixed_map = function_exists('olp_get_fixed_tabs_map') ? olp_get_fixed_tabs_map(): [];
        $cat_titles = function_exists('olp_get_tabs_from_product_categories') ? olp_get_tabs_from_product_categories($product->get_id()): [];

        $per_product_map = get_post_meta($product->get_id(), '_olp_tab_map', true);
        if (!is_array($per_product_map)) $per_product_map = [];

        $all_titles = array_unique(array_merge($cat_titles, array_keys($fixed_map)));
        if (empty($all_titles)) return;

        $render = [];
        foreach ($all_titles as $title) {
            $slug = olp_tab_slug($title);

            $ids_fixed = isset($fixed_map[$title]) ? (array) $fixed_map[$title] : [];
            $ids_prod  = isset($per_product_map[$slug]) ? (array) $per_product_map[$slug] : [];
            $ids = array_values(array_unique(array_merge(
                array_map('absint', $ids_fixed),
                array_map('absint', $ids_prod)
            )));

            if (!$ids) continue;

            $items = [];
            foreach ($ids as $pid) {
                $p = wc_get_product($pid);
                if (!$p) continue;
                if (!$p->is_type('simple')) continue;
                if (!$p->is_purchasable() || !$p->is_in_stock()) continue;
                $items[] = $p;
            }
            
            if ($items) $render[$title] = $items;
        }

        if (empty($render)) return;

        echo '<div class="olp-tabs" dir="' . (is_rtl() ? 'rtl' : 'ltr') . '">';
            echo '<h3 class="olp-title">מוצרים משלימים</h3>';
            echo '<div class="olp-tab-buttons">';
            $first = true; $i = 0;
            foreach ($render as $title => $_) {
                $id = 'olp-tab-' . (++$i);
                echo '<button type="button" class="' . ($first ? 'is-active' : '') . '" data-target="' . esc_attr($id) . '">' . esc_html($title) . '</button>';
                $first = false;
            }
            echo '</div>';

            $first = true; $i = 0;
            $button_icon = '<i class="fas fa-plus"></i>'; // '<i class="fas fa-cart-plus"></i>';
            $button_html = '<a href="%s" data-quantity="1" data-product_id="%s" data-product_sku="%s" class="button product_type_simple add_to_cart_button ajax_add_to_cart" aria-label="%s" rel="nofollow">' . $button_icon . '</a>';
            foreach ($render as $title => $items) {
                $id = 'olp-tab-' . (++$i);
                echo '<div class="olp-tab-panel ' . ($first ? 'is-active' : '') . '" id="' . esc_attr($id) . '">';
                    echo '<div class="olp-grid">';
                        foreach ($items as $p) {
                            $pid   = $p->get_id();
                            $name  = $p->get_name();
                            $price = $p->get_price_html();
                            $thumb = get_the_post_thumbnail($pid, 'thumbnail', ['style' => 'width:48px; height:48px;']);

                            echo '<div class="olp-item">';
                                echo $thumb ?: '<div style="width:48px; height:48px;"></div>';
                                echo '<div style="flex:1;min-width:0;">';
                                    echo '<div class="olp-item-name">' . esc_html($name) . '</div>';
                                    echo '<div class="price">' . $price . '</div>';
                                echo '</div>';
                                echo '<div>';
                                    // echo '<button type="button" class="button olp-add" data-product_id="' . esc_attr($pid) . '">' . esc_html__('הוסף לסל', 'olp') . '</button>';
                                    echo sprintf($button_html, esc_url($p->add_to_cart_url()), $pid, esc_attr($p->get_sku()), esc_attr($p->get_title()));
                                echo '</div>';
                            echo '</div>';
                        }
                    echo '</div>';
                echo '</div>';
                $first = false;
            }

        echo '</div>';
    // }, 25);
}, 45);