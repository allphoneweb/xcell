<?php

/**
 * עמוד אופציות: WooCommerce → טאבים קבועים
 * שומר:
 *  - olp_fixed_tabs_titles : טקסט רב שורות של כותרות טאב
 *  - olp_fixed_tabs_map    : מערך ['slug' => [product_ids]]
 */
// add_action('admin_menu', function(){
//     add_submenu_page(
//         'woocommerce',
//         'טאבים קבועים',
//         'טאבים קבועים',
//         'manage_options',
//         'olp-fixed-tabs',
//         'olp_fixed_tabs_page_html'
//     );
// });

add_action('admin_menu', function(){
    add_menu_page(
        'טאבים קבועים',              // Title של הדף
        'טאבים קבועים',              // מה שיופיע בתפריט
        'manage_options',             // הרשאה
        'olp-fixed-tabs',             // slug ייחודי
        'olp_fixed_tabs_page_html',   // הפונקציה שמרנדרת את התוכן
        'dashicons-index-card',       // אייקון בתפריט (אפשר להחליף ל־dashicons אחר)
        55                            // מיקום בתפריט (מספר קטן = למעלה יותר)
    );
});

/** עזר: slug עקבי לכותרת טאב */
if (!function_exists('olp_tab_slug')) {
    function olp_tab_slug($title){
        $slug = sanitize_title($title);
        return $slug ?: md5($title);
    }
}

/** UI + לוגיקת שמירה */
function olp_fixed_tabs_page_html(){
    if (!current_user_can('manage_options')) return;

    // שמירה
    if (isset($_POST['olp_fixed_tabs_nonce']) && wp_verify_nonce($_POST['olp_fixed_tabs_nonce'], 'save_olp_fixed_tabs')) {
        // כותרות
        $raw_titles = isset($_POST['olp_fixed_tabs_titles']) ? wp_unslash($_POST['olp_fixed_tabs_titles']) : '';
        $titles = array_values(array_unique(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$raw_titles)))));
        update_option('olp_fixed_tabs_titles', implode("\n", $titles));

        // מיפוי מוצרים לכל טאב
        $incoming = isset($_POST['olp_fixed_tabs_map']) ? (array) $_POST['olp_fixed_tabs_map'] : [];
        $map = [];
        foreach ($incoming as $slug => $csv) {
            $ids = array_filter(array_map('absint', array_map('trim', explode(',', (string)$csv))));
            if ($ids) $map[$slug] = array_values(array_unique($ids));
        }
        update_option('olp_fixed_tabs_map', $map);

        echo '<div class="updated"><p>נשמר בהצלחה.</p></div>';
    }

    // קריאה
    $titles_raw = get_option('olp_fixed_tabs_titles', '');
    $titles     = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$titles_raw)));
    $map        = get_option('olp_fixed_tabs_map', []);
    if (!is_array($map)) $map = [];

    ?>
    <div class="wrap">
      <h1>טאבים קבועים לכל המוצרים</h1>

      <form method="post">
        <?php wp_nonce_field('save_olp_fixed_tabs', 'olp_fixed_tabs_nonce'); ?>

        <h2>כותרות טאבים</h2>
        <p class="description">כל שורה היא כותרת טאב. לאחר שמירה יופיע לכל טאב חיפוש מוצרים (Simple) בחלק התחתון.</p>
        <textarea name="olp_fixed_tabs_titles" rows="8" style="width:100%;" placeholder="כיסויים&#10;מגני מסך&#10;ציוד נלווה"><?php echo esc_textarea($titles_raw); ?></textarea>

        <hr />

        <h2>מוצרים לכל טאב</h2>
        <?php if (empty($titles)) : ?>
          <p>אין כותרות טאבים עדיין. שמור כותרות ולאחר מכן תוכל לבחור מוצרים לכל טאב.</p>
        <?php else: ?>
          <style>
            .olp-fixed-tabs-wrap { margin-top:10px; }
            .olp-fixed-tab-buttons { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px; }
            .olp-fixed-tab-buttons .button { border-radius:20px; }
            .olp-fixed-tab-buttons .is-active { background:#f3f3f3; }
            .olp-fixed-panel { display:none; border:1px solid #e5e5e5; border-radius:8px; padding:10px; }
            .olp-fixed-panel.is-active { display:block; }

            .olp-search-row { display:flex; gap:8px; align-items:center; position:relative; margin-bottom:8px; }
            .olp-search-input { flex:1; }
            .olp-results { position:absolute; top:100%; left:0; right:0; z-index:100; border:1px solid #ddd; border-radius:6px; max-height:240px; overflow:auto; display:none; background:#fff; }
            .olp-results div { padding:6px 8px; cursor:pointer; }
            .olp-results div:hover { background:#f3f3f3; }

            .olp-chips { display:flex; gap:6px; flex-wrap:wrap; }
            .olp-chip { background:#f3f3f3; border-radius:20px; padding:4px 8px; display:inline-flex; align-items:center; gap:6px; }
            .olp-chip button { border:none; background:transparent; cursor:pointer; font-weight:700; }
          </style>

          <div class="olp-fixed-tabs-wrap">
            <div class="olp-fixed-tab-buttons">
              <?php
              $first = true; $i = 0;
              foreach ($titles as $title) {
                  $id = 'olp-fixed-panel-'.(++$i);
                  echo '<button type="button" class="button '.($first?'is-active':'').'" data-target="'.esc_attr($id).'">'.esc_html($title).'</button>';
                  $first = false;
              }
              ?>
            </div>

            <?php
            $first = true; $i = 0;
            foreach ($titles as $title) {
                $slug = olp_tab_slug($title);
                $ids  = isset($map[$slug]) && is_array($map[$slug]) ? array_map('absint', $map[$slug]) : [];

                // טען שמות לפריטים קיימים כדי להציג כ"צ'יפים"
                $chips = [];
                foreach ($ids as $pid) {
                    $p = wc_get_product($pid);
                    if ($p && $p->is_type('simple')) {
                        $chips[] = ['id'=>$pid, 'text'=>$p->get_name()];
                    }
                }

                $id = 'olp-fixed-panel-'.(++$i);
                echo '<div class="olp-fixed-panel '.($first?'is-active':'').'" id="'.esc_attr($id).'">';
                echo '<h3>'.esc_html($title).'</h3>';

                echo '<div class="olp-search-row">';
                echo '<input type="text" class="olp-search-input" placeholder="חפש מוצר Simple לפי שם...">';
                echo '<div class="olp-results"></div>';
                echo '</div>';

                echo '<div class="olp-chips">';
                foreach ($chips as $c) {
                    echo '<span class="olp-chip" data-id="'.esc_attr($c['id']).'"><span>'.esc_html($c['text']).'</span><button type="button" title="הסר">&times;</button></span>';
                }
                echo '</div>';

                echo '<input type="hidden" class="olp-hidden-ids" name="olp_fixed_tabs_map['.esc_attr($slug).']" value="'.esc_attr(implode(',', $ids)).'">';

                echo '</div>';
                $first = false;
            }
            ?>
          </div>

          <script>
          (function($){
            function debounce(fn, ms){ var t; return function(){ clearTimeout(t); var self=this,args=arguments; t=setTimeout(function(){ fn.apply(self,args); }, ms||250); }; }
            $(function(){

              // ניווט טאבים בעמוד האופציות
              $(document).on('click', '.olp-fixed-tab-buttons .button', function(){
                var $b = $(this), t = $b.data('target'), $wrap = $b.closest('.olp-fixed-tabs-wrap');
                $wrap.find('.olp-fixed-tab-buttons .button').removeClass('is-active');
                $b.addClass('is-active');
                $wrap.find('.olp-fixed-panel').removeClass('is-active');
                $wrap.find('#'+t).addClass('is-active');
              });

              // חיפוש מוצרים Simple בלבד
              $(document).on('input', '.olp-search-input', debounce(function(){
                var $in = $(this), q = $in.val().trim(), $panel = $in.closest('.olp-fixed-panel');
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

              // בחירת תוצאה => הוספת צ'יפ + עדכון ה-hidden
              $(document).on('click', '.olp-results div', function(){
                var $d = $(this), id = parseInt($d.data('id'),10), name = $d.text();
                var $panel = $d.closest('.olp-fixed-panel');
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
                var $panel = $chip.closest('.olp-fixed-panel');
                var $hidden = $panel.find('.olp-hidden-ids');
                var ids = $hidden.val() ? $hidden.val().split(',').filter(Boolean).map(function(x){return parseInt(x,10);}) : [];
                ids = ids.filter(function(x){ return x!==id; });
                $hidden.val(ids.join(','));
                $chip.remove();
              });

              // קליק בחוץ סוגר את תיבת התוצאות
              $(document).on('click', function(e){
                var $open = $('.olp-results:visible');
                if(!$open.length) return;
                if($(e.target).closest('.olp-search-row').length===0){
                  $open.hide().empty();
                }
              });

            });
          })(jQuery);
          </script>

        <?php endif; ?>

        <p><button type="submit" class="button button-primary">שמור</button></p>
      </form>
    </div>
    <?php
}

/** עזר: שליפת מפת הטאבים הקבועים ['Title' => [ids...]] */
function olp_get_fixed_tabs_map(){
    $titles_raw = get_option('olp_fixed_tabs_titles', '');
    $titles     = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$titles_raw)));
    $map_saved  = get_option('olp_fixed_tabs_map', []);
    if (!is_array($map_saved)) $map_saved = [];

    $out = [];
    foreach ($titles as $title) {
        $slug = olp_tab_slug($title);
        $ids  = isset($map_saved[$slug]) && is_array($map_saved[$slug]) ? array_map('absint', $map_saved[$slug]) : [];
        $out[$title] = $ids;
    }
    return $out;
}
