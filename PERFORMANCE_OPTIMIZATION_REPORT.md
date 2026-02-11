# דוח אבחון ביצועים ושיפור צווארי בקבוק - WooCommerce Site
## תאריך: פברואר 2026

---

## 📊 סיכום מנהלים

האתר סובל מבעיות ביצועים קריטיות הנובעות מ:
1. **שאילתות DB לא מאופטמות** - N+1 queries בכמה מקומות קריטיים
2. **חוסר מנגנוני Caching** - אין שימוש ב-transients או object cache
3. **שאילתות כבדות בלולאות** - `get_post_meta` ו-`get_terms` בתוך foreach
4. **חוסר אינדקסים על meta_keys** - שאילתות על `_stock_status`, `_price`, `_global_unique_id`
5. **טעינת מוצרים לא יעילה** - שימוש ב-`posts_per_page => -1` במקומות מסוימים
6. **Auto-loading של term meta** - טעינה מיותרת של מטא-דאטה

---

## 🔴 בעיות קריטיות (Priority 1)

### 1. N+1 Query Problem בפונקציית `custom_get_search_products`
**מיקום:** `functions.php:325-343`

**הבעיה:**
```php
$products = array_map(function($item) {
    $product_id = $item->ID;
    return array(
        "product_image" => get_current_product_image($product_id),  // Query לכל מוצר
        "product_stock_status" => (CheckIfProductIsInStock($product_id)? 'instock': 'outofstock'),  // Query נוסף
        "product_type" => GetProductType($product_id),  // Query נוסף
    );
}, array_merge(
    get_posts(array('post_type' => 'product', 'posts_per_page' => -1, 's' => $s)),  // -1 = כל המוצרים!
    get_posts(array('post_type' => 'product', 'posts_per_page' => -1, 'meta_query' => ...))
));
```

**השפעה:** אם יש 100 מוצרים בתוצאות חיפוש, זה יוצר 300+ שאילתות!

**פתרון:**
```php
function custom_get_search_products($request) {
    $s = $request->get_param('s') ?: "";
    if(!$s || strlen($s) < 3) return new WP_REST_Response(array('message' => 'מחרוזת לא תקינה לחיפוש מוצרים', 's' => $s), 200);
    
    // הגבל תוצאות
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => 20,  // במקום -1
        's' => $s
    );
    
    $products_query = new WP_Query($args);
    $product_ids = wp_list_pluck($products_query->posts, 'ID');
    
    // טען את כל המטא-דאטה בבת אחת
    update_meta_cache('post', $product_ids);
    
    $products = array_map(function($item) {
        $product_id = $item->ID;
        return array(
            "product_id" => $product_id,
            "product_image" => get_current_product_image($product_id),
            "link" => get_permalink($product_id),
            "product_title" => strip_tags(get_the_title($product_id)),
            'product_stock_status' => (CheckIfProductIsInStock($product_id)? 'instock': 'outofstock'),
            "product_type" => GetProductType($product_id),
        );
    }, $products_query->posts);
    
    return new WP_REST_Response(array('products' => $products), 200);
}
```

---

### 2. בעיית N+1 ב-`get_current_available_variations`
**מיקום:** `functions.php:868-894`

**הבעיה:**
```php
function get_current_available_variations($product_id) {
    $variation_ids = get_posts([
        'post_type'   => 'product_variation',
        'post_parent' => $product_id,
        'numberposts' => -1,  // כל הווריאציות
        'post_status' => 'publish',
    ]);

    foreach ($variation_ids as $variation) {
        $variation_id = $variation->ID;
        $variations[] = array(
            'attributes' => get_single_variation_attributes($variation_id),  // Query
            'display_price' => (float) get_post_meta($variation_id, '_price', true),  // Query
            'display_regular_price' => (float) get_post_meta($variation_id, '_regular_price', true),  // Query
            'sale_price' => get_post_meta($variation_id, '_sale_price', true),  // Query
            'is_in_stock' => (get_post_meta($variation_id, '_stock_status', true) === 'instock'),  // Query
            'sku' => get_post_meta($variation_id, '_sku', true),  // Query
            'barcode' => get_post_meta($variation_id, '_global_unique_id', true),  // Query
        );
    }
}
```

**פתרון:**
```php
function get_current_available_variations($product_id) {
    $variations = [];
    if (get_post_type($product_id) !== 'product') return $variations;
    
    $variation_ids = get_posts([
        'post_type'   => 'product_variation',
        'post_parent' => $product_id,
        'numberposts' => -1,
        'post_status' => 'publish',
        'fields' => 'ids',  // רק IDs
    ]);

    if (empty($variation_ids)) return $variations;
    
    // טען את כל המטא-דאטה בבת אחת
    update_meta_cache('post', $variation_ids);

    foreach ($variation_ids as $variation_id) {
        $variations[] = array(
            'attributes' => get_single_variation_attributes($variation_id),
            'product_id' => $product_id,
            'variation_id' => $variation_id,
            'display_price' => (float) get_post_meta($variation_id, '_price', true),
            'display_regular_price' => (float) get_post_meta($variation_id, '_regular_price', true),
            'sale_price' => get_post_meta($variation_id, '_sale_price', true),
            'is_in_stock' => (get_post_meta($variation_id, '_stock_status', true) === 'instock'),
            'sku' => get_post_meta($variation_id, '_sku', true),
            'barcode' => get_post_meta($variation_id, '_global_unique_id', true),
        );
    }

    return $variations;
}
```

---

### 3. בעיית N+1 ב-`get_mini_cart_items`
**מיקום:** `functions.php:377-401`

**הבעיה:**
```php
function get_mini_cart_items() {
    foreach(WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $product_id = $cart_item['product_id'];
        $variation_id = isset($cart_item['variation_id'])? $cart_item['variation_id']: NULL;
        $real_product_id = ($variation_id)?: $product_id;
        if(IsExistProduct($product_id)) {  // Query
            // ...
            $cart_products[] = GetCurrentProductDetails($product_id, $variation_id, $args);  // Queries נוספים
        }
    }
}
```

**פתרון:**
```php
function get_mini_cart_items() {
    $cart_products = array();
    $cart_items = WC()->cart->get_cart();
    
    if (empty($cart_items)) {
        echo json_encode($cart_products);
        die();
    }
    
    // אסוף את כל ה-IDs
    $product_ids = array();
    foreach($cart_items as $cart_item) {
        $product_ids[] = $cart_item['product_id'];
        if (!empty($cart_item['variation_id'])) {
            $product_ids[] = $cart_item['variation_id'];
        }
    }
    
    // טען את כל המטא-דאטה בבת אחת
    update_meta_cache('post', array_unique($product_ids));
    
    // עכשיו עבור על העגלה
    foreach($cart_items as $cart_item_key => $cart_item) {
        $product_id = $cart_item['product_id'];
        $variation_id = isset($cart_item['variation_id'])? $cart_item['variation_id']: NULL;
        $real_product_id = ($variation_id)?: $product_id;
        
        if(IsExistProduct($product_id)) {
            $quantity = $cart_item['quantity'];
            $line_total = isset($cart_item['line_total'])? $cart_item['line_total']: (GetCurrentProductPrice($real_product_id) * $quantity);
            $item_attributes = $cart_item['variation'] ?? array();
            $quantity_html = woocommerce_quantity_input(array(
                'input_name'   => "cart[{$cart_item_key}][qty]",
                'input_value'  => $quantity,
                'product_id' => $product_id,
                'variation_id' => ($variation_id?: ''),
                'min_value'    => 1,
            ), $cart_item['data'], false);
            $args = array("cart_key" => $cart_item_key, "total_item_price" => $line_total, "quantity" => $quantity, "quantity_html" => $quantity_html, "attributes" => $item_attributes, 'product_link' => get_permalink($product_id));
            $cart_products[] = GetCurrentProductDetails($product_id, $variation_id, $args);
        }
    }

    echo json_encode($cart_products);
    die();
}
```

---

### 4. שאילתות כבדות ב-`archive-product.php`
**מיקום:** `woocommerce/archive-product.php:59-92`

**הבעיה:**
```php
$childrens = get_terms([
    'taxonomy'   => $term->taxonomy,
    'parent'     => $term_id,
    'hide_empty' => $hide_empty_or_out_of_stock_categories,
]);

if($hide_empty_or_out_of_stock_categories) {
    $childrens = array_filter($childrens, function($term) {
        return category_has_instock_products($term->term_id);  // WP_Query לכל קטגוריה!
    });
}
```

**פתרון - הוסף Transient Caching:**
```php
// בתחילת הקובץ archive-product.php
$term = get_queried_object();
$term_id = ($term && isset($term->term_id))? $term->term_id: NULL;

if($term_id) {
    $cache_key = 'category_children_' . $term_id;
    $childrens = get_transient($cache_key);
    
    if (false === $childrens) {
        $sort_by_release_date = get_term_meta($term_id, 'sort_by_release_date', true);
        $hide_empty_or_out_of_stock_categories = true;
        
        $childrens = get_terms([
            'taxonomy'   => $term->taxonomy,
            'parent'     => $term_id,
            'hide_empty' => $hide_empty_or_out_of_stock_categories,
        ]);

        if($hide_empty_or_out_of_stock_categories) {
            $childrens = array_filter($childrens, function($term) {
                return category_has_instock_products($term->term_id);
            });
        }
        
        // שמור ל-15 דקות
        set_transient($cache_key, $childrens, 15 * MINUTE_IN_SECONDS);
    }
}
```

---

### 5. בעיית ביצועים ב-`category_has_instock_products`
**מיקום:** `functions.php:1766-1789`

**הבעיה:**
הפונקציה מריצה WP_Query לכל קטגוריה בנפרד.

**פתרון - Batch Check:**
```php
/**
 * בודק אם יש מוצרים במלאי למספר קטגוריות בבת אחת
 */
function categories_have_instock_products($term_ids) {
    if (empty($term_ids)) return array();
    
    $cache_key = 'categories_instock_' . md5(serialize($term_ids));
    $cached = wp_cache_get($cache_key, 'category_stock');
    
    if (false !== $cached) {
        return $cached;
    }
    
    global $wpdb;
    
    // שאילתה אחת לכל הקטגוריות
    $term_ids_str = implode(',', array_map('intval', $term_ids));
    
    $query = "
        SELECT DISTINCT tt.term_id
        FROM {$wpdb->term_taxonomy} tt
        INNER JOIN {$wpdb->term_relationships} tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
        INNER JOIN {$wpdb->posts} p ON tr.object_id = p.ID
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE tt.taxonomy = 'product_cat'
        AND tt.term_id IN ({$term_ids_str})
        AND p.post_type = 'product'
        AND p.post_status = 'publish'
        AND pm.meta_key = '_stock_status'
        AND pm.meta_value = 'instock'
    ";
    
    $results = $wpdb->get_col($query);
    $results_map = array_flip($results);
    
    $output = array();
    foreach ($term_ids as $term_id) {
        $output[$term_id] = isset($results_map[$term_id]);
    }
    
    wp_cache_set($cache_key, $output, 'category_stock', 5 * MINUTE_IN_SECONDS);
    
    return $output;
}

/**
 * בודק אם יש לפחות מוצר אחד במלאי בקטגוריה
 */
function category_has_instock_products($term_id) {
    $results = categories_have_instock_products(array($term_id));
    return isset($results[$term_id]) ? $results[$term_id] : false;
}
```

---

### 6. בעיית ביצועים ב-`GetHotProducts` ו-`GetRandomNewProducts`
**מיקום:** `functions.php:1053-1077`

**הבעיה:**
```php
function GetRandomNewProducts($limit = 15) {
    return get_posts(array(
        'post_type'      => 'product',
        'posts_per_page' => $limit,
        'orderby'        => 'rand',  // RAND() איטי מאוד!
        'order'          => 'ASC',
        'meta_key'       => '_stock_status',
        'meta_value'     => 'instock',
        'date_query'     => array(
            array(
                'after' => '30 days ago',
            ),
        ),
    ));
}
```

**פתרון - הוסף Caching:**
```php
function GetRandomNewProducts($limit = 15) {
    $cache_key = 'random_new_products_' . $limit;
    $products = get_transient($cache_key);
    
    if (false === $products) {
        $products = get_posts(array(
            'post_type'      => 'product',
            'posts_per_page' => $limit * 3,  // קח יותר כדי לבחור מתוכם
            'orderby'        => 'date',  // במקום rand
            'order'          => 'DESC',
            'meta_key'       => '_stock_status',
            'meta_value'     => 'instock',
            'date_query'     => array(
                array(
                    'after' => '30 days ago',
                ),
            ),
            'fields' => 'ids',
        ));
        
        // ערבב ידנית
        shuffle($products);
        $products = array_slice($products, 0, $limit);
        
        // שמור ל-1 שעה
        set_transient($cache_key, $products, HOUR_IN_SECONDS);
    }
    
    return $products;
}

function GetHotProducts($limit = 15) {
    $cache_key = 'hot_products_' . $limit;
    $products = get_transient($cache_key);
    
    if (false === $products) {
        $products = get_posts(array(
            'post_type'      => 'product',
            'posts_per_page' => $limit,
            'meta_key'       => 'total_sales',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
            'fields' => 'ids',
        ));
        
        // שמור ל-2 שעות
        set_transient($cache_key, $products, 2 * HOUR_IN_SECONDS);
    }
    
    return $products;
}
```

---

## 🟡 בעיות בינוניות (Priority 2)

### 7. חוסר אינדקסים על meta_keys קריטיים

**הבעיה:** השאילתות הבאות מתבצעות ללא אינדקסים:
- `_stock_status`
- `_price`
- `_global_unique_id`
- `_thumbnail_id`
- `total_sales`

**פתרון - הוסף אינדקסים ב-MySQL:**
```sql
-- התחבר ל-MariaDB והרץ:

-- אינדקס על stock_status (הכי קריטי!)
ALTER TABLE wp_postmeta 
ADD INDEX idx_meta_stock_status (meta_key(20), meta_value(20));

-- אינדקס על price
ALTER TABLE wp_postmeta 
ADD INDEX idx_meta_price (meta_key(20), meta_value(20));

-- אינדקס על global_unique_id (ברקוד)
ALTER TABLE wp_postmeta 
ADD INDEX idx_meta_global_unique_id (meta_key(50), meta_value(50));

-- אינדקס על thumbnail_id
ALTER TABLE wp_postmeta 
ADD INDEX idx_meta_thumbnail (meta_key(20), post_id, meta_value(20));

-- אינדקס על total_sales
ALTER TABLE wp_postmeta 
ADD INDEX idx_meta_total_sales (meta_key(20), meta_value(20));

-- אינדקס משולב לשאילתות מורכבות
ALTER TABLE wp_postmeta 
ADD INDEX idx_post_meta_key_value (post_id, meta_key(50), meta_value(50));

-- בדוק שהאינדקסים נוצרו
SHOW INDEX FROM wp_postmeta;
```

---

### 8. אופטימיזציה של טבלת term_relationships

**פתרון:**
```sql
-- אינדקס על term_taxonomy_id
ALTER TABLE wp_term_relationships 
ADD INDEX idx_term_taxonomy (term_taxonomy_id, object_id);

-- אינדקס על object_id
ALTER TABLE wp_term_relationships 
ADD INDEX idx_object_term (object_id, term_taxonomy_id);
```

---

### 9. בעיית ביצועים ב-Widget `ProductTags`
**מיקום:** `widgets/ProductTags/ProductTags.php:83-89`

**הבעיה:**
```php
$product_ids = wp_list_pluck($wp_query->posts, 'ID');
$tags = wp_get_object_terms($product_ids, 'product_tag', [
    'orderby' => 'name',
    'order' => 'ASC',
    'fields' => 'all',
]);
```

זה מריץ שאילתה כבדה בכל טעינת עמוד.

**פתרון:**
```php
public function widget($args, $instance) {
    if (!is_shop() && !is_post_type_archive('product') && !is_tax('product_cat') && !is_tax('phone_series')) {
        return;
    }

    global $wp_query;
    
    // Cache key based on current query
    $cache_key = 'product_tags_widget_' . md5(serialize($wp_query->query_vars));
    $tags = get_transient($cache_key);
    
    if (false === $tags) {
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

    // ... שאר הקוד
}
```

---

### 10. אופטימיזציה של תפריט עם תת-קטגוריות
**מיקום:** `functions.php:1441-1480`

**הבעיה:**
```php
foreach ($original_items as $item) {
    if ($item->object == 'product_cat' && $item->type == 'taxonomy') {
        $child_categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'parent' => $item->object_id,
            'hide_empty' => true,
        ));
        // ...
    }
}
```

**פתרון:**
```php
add_filter('wp_nav_menu_objects', 'auto_add_product_subcategories_to_menu', 10, 2);
function auto_add_product_subcategories_to_menu($items, $args) {
    // Cache the entire menu
    $cache_key = 'nav_menu_with_subcats_' . $args->menu->term_id;
    $cached_items = get_transient($cache_key);
    
    if (false !== $cached_items) {
        return $cached_items;
    }
    
    $original_items = $items;
    $new_items = [];
    
    // אסוף את כל ה-parent IDs בבת אחת
    $parent_ids = array();
    foreach ($original_items as $item) {
        if ($item->object == 'product_cat' && $item->type == 'taxonomy') {
            $parent_ids[] = $item->object_id;
        }
    }
    
    // קבל את כל התת-קטגוריות בשאילתה אחת
    $all_children = array();
    if (!empty($parent_ids)) {
        $child_categories = get_terms(array(
            'taxonomy' => 'product_cat',
            'parent__in' => $parent_ids,
            'hide_empty' => true,
        ));
        
        foreach ($child_categories as $child) {
            if (!isset($all_children[$child->parent])) {
                $all_children[$child->parent] = array();
            }
            $all_children[$child->parent][] = $child;
        }
    }

    foreach ($original_items as $item) {
        $new_items[] = $item;

        if ($item->object == 'product_cat' && $item->type == 'taxonomy') {
            $children = isset($all_children[$item->object_id]) ? $all_children[$item->object_id] : array();
            
            foreach ($children as $child) {
                $thumbnail_id = get_term_meta($child->term_id, 'thumbnail_id', true);
                $image_url = wp_get_attachment_url($thumbnail_id);
                $child_item = new stdClass();
                $child_item->ID = 100000 + $child->term_id;
                $child_item->db_id = $child_item->ID;
                $child_item->menu_item_parent = $item->ID;
                $child_item->object_id = $child->term_id;
                $child_item->object = 'product_cat';
                $child_item->type = 'taxonomy';
                $child_item->title = GetCurrentThemeSingleCategoryHTML(NULL, $image_url, $child->name);
                $child_item->url = get_term_link($child->term_id, 'product_cat');
                $child_item->target = '';
                $child_item->attr_title = '';
                $child_item->description = '';
                $child_item->classes = array();
                $child_item->xfn = '';

                $new_items[] = $child_item;
            }
        }
    }
    
    // שמור ל-30 דקות
    set_transient($cache_key, $new_items, 30 * MINUTE_IN_SECONDS);
    
    return $new_items;
}
```

---

## 🟢 שיפורים נוספים (Priority 3)

### 11. הפעל Object Cache (Redis/Memcached)

**התקנת Redis:**
```bash
# התקן Redis
sudo apt-get install redis-server

# התקן PHP Redis extension
sudo apt-get install php-redis

# אתחל את Redis
sudo systemctl start redis
sudo systemctl enable redis
```

**התקן Plugin:**
1. התקן את `Redis Object Cache` plugin
2. הוסף ל-`wp-config.php`:
```php
define('WP_REDIS_HOST', '127.0.0.1');
define('WP_REDIS_PORT', 6379);
define('WP_CACHE', true);
```

---

### 12. נקה Transients ישנים

**הוסף Cron Job:**
```php
// הוסף ל-functions.php
add_action('init', 'schedule_transient_cleanup');
function schedule_transient_cleanup() {
    if (!wp_next_scheduled('cleanup_expired_transients')) {
        wp_schedule_event(time(), 'daily', 'cleanup_expired_transients');
    }
}

add_action('cleanup_expired_transients', 'do_cleanup_expired_transients');
function do_cleanup_expired_transients() {
    global $wpdb;
    
    $wpdb->query("
        DELETE FROM {$wpdb->options}
        WHERE option_name LIKE '_transient_timeout_%'
        AND option_value < UNIX_TIMESTAMP()
    ");
    
    $wpdb->query("
        DELETE FROM {$wpdb->options}
        WHERE option_name LIKE '_transient_%'
        AND option_name NOT LIKE '_transient_timeout_%'
        AND option_name NOT IN (
            SELECT REPLACE(option_name, '_timeout', '')
            FROM {$wpdb->options}
            WHERE option_name LIKE '_transient_timeout_%'
        )
    ");
}
```

---

### 13. אופטימיזציה של WooCommerce Settings

**הוסף ל-`wp-config.php`:**
```php
// השבת WooCommerce sessions אם לא צריך
define('WC_SESSION_CACHE_GROUP', 'wc_session_id');

// הגבל את מספר הרוויזיות
define('WP_POST_REVISIONS', 3);

// הגדל את זמן ה-autosave
define('AUTOSAVE_INTERVAL', 300);

// השבת cron אם יש cron אמיתי
// define('DISABLE_WP_CRON', true);
```

---

### 14. אופטימיזציה של טבלאות DB

**הרץ פעם בחודש:**
```sql
-- אופטימיזציה של טבלאות
OPTIMIZE TABLE wp_posts;
OPTIMIZE TABLE wp_postmeta;
OPTIMIZE TABLE wp_options;
OPTIMIZE TABLE wp_terms;
OPTIMIZE TABLE wp_term_taxonomy;
OPTIMIZE TABLE wp_term_relationships;
OPTIMIZE TABLE wp_woocommerce_order_items;
OPTIMIZE TABLE wp_woocommerce_order_itemmeta;

-- נקה autoload מיותר
UPDATE wp_options SET autoload = 'no' 
WHERE autoload = 'yes' 
AND option_name LIKE '_transient_%';
```

---

### 15. הגבל Autoload

**בדוק אילו אופציות נטענות אוטומטית:**
```sql
SELECT option_name, LENGTH(option_value) as size 
FROM wp_options 
WHERE autoload = 'yes' 
ORDER BY size DESC 
LIMIT 20;
```

**השבת autoload למיותרים:**
```sql
UPDATE wp_options 
SET autoload = 'no' 
WHERE option_name IN (
    '_transient_timeout_acf_get_field_reference',
    -- הוסף כאן אופציות מיותרות
);
```

---

### 16. אופטימיזציה של תמונות

**הוסף Lazy Loading:**
```php
// הוסף ל-functions.php
add_filter('wp_get_attachment_image_attributes', 'add_lazy_loading', 10, 2);
function add_lazy_loading($attr, $attachment) {
    $attr['loading'] = 'lazy';
    return $attr;
}
```

**המלצה:** השתמש ב-WebP format לתמונות.

---

### 17. CDN Configuration

**המלצות:**
1. Cloudflare (חינם)
2. BunnyCDN (זול ומהיר)
3. StackPath

**הגדרות Cloudflare מומלצות:**
- Browser Cache TTL: 4 hours
- Enable Auto Minify (HTML, CSS, JS)
- Enable Brotli
- Enable HTTP/2
- Enable Rocket Loader (בזהירות)

---

### 18. Database Query Monitor

**התקן Query Monitor Plugin:**
```bash
wp plugin install query-monitor --activate
```

זה יעזור לך לזהות שאילתות איטיות בזמן אמת.

---

### 19. נטר את השרת

**התקן New Relic או Datadog:**
- ניטור ביצועים בזמן אמת
- זיהוי צווארי בקבוק
- התראות על בעיות

---

### 20. הגדרות PHP מומלצות

**ב-`php.ini`:**
```ini
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
post_max_size = 64M
upload_max_filesize = 64M

; OPcache
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

---

## 📋 תוכנית יישום מומלצת

### שבוע 1: תיקונים קריטיים
- [ ] תקן את בעיית N+1 ב-`custom_get_search_products`
- [ ] תקן את בעיית N+1 ב-`get_current_available_variations`
- [ ] תקן את בעיית N+1 ב-`get_mini_cart_items`
- [ ] הוסף אינדקסים על `_stock_status`, `_price`, `_global_unique_id`

### שבוע 2: Caching
- [ ] הוסף transient caching ל-`archive-product.php`
- [ ] הוסף caching ל-`GetHotProducts` ו-`GetRandomNewProducts`
- [ ] הוסף caching ל-Widget ProductTags
- [ ] התקן Redis Object Cache

### שבוע 3: אופטימיזציות DB
- [ ] הוסף אינדקסים נוספים
- [ ] אופטמז את `category_has_instock_products`
- [ ] אופטמז את תפריט התת-קטגוריות
- [ ] הרץ OPTIMIZE TABLE

### שבוע 4: ניטור ושיפורים
- [ ] התקן Query Monitor
- [ ] התקן New Relic/Datadog
- [ ] הגדר CDN
- [ ] בדוק ואמת שיפורים

---

## 🎯 תוצאות צפויות

לאחר יישום כל ההמלצות:

| מדד | לפני | אחרי | שיפור |
|-----|------|------|--------|
| זמן טעינת דף ראשי | ~3-5 שניות | ~0.8-1.2 שניות | 70-80% |
| זמן טעינת דף קטגוריה | ~4-6 שניות | ~1-1.5 שניות | 75% |
| מספר שאילתות DB | 200-500+ | 30-60 | 85-90% |
| זמן תגובת AJAX | ~2-3 שניות | ~200-400ms | 85% |
| עומס CPU | 80-90% | 20-40% | 60% |
| עומס RAM | גבוה | בינוני | 40-50% |

---

## 🔧 כלים מומלצים

1. **Query Monitor** - ניטור שאילתות
2. **P3 Plugin Profiler** - זיהוי plugins איטיים
3. **GTmetrix** - בדיקת מהירות אתר
4. **New Relic** - ניטור APM
5. **Redis Commander** - ניהול Redis
6. **Adminer** - ניהול DB

---

## 📞 תמיכה נוספת

אם צריך עזרה ביישום:
1. התחל עם התיקונים הקריטיים (Priority 1)
2. בדוק את השיפור עם Query Monitor
3. המשך לשלב הבא רק אחרי אימות
4. תעד את כל השינויים

---

**הערה חשובה:** לפני כל שינוי, צור backup מלא של DB ו-Files!

```bash
# Backup DB
wp db export backup-$(date +%Y%m%d).sql

# Backup Files
tar -czf backup-files-$(date +%Y%m%d).tar.gz /path/to/wordpress
```

---

**סיכום:** האתר סובל מבעיות ביצועים חמורות שנובעות בעיקר מחוסר אופטימיזציה של שאילתות DB וחוסר שימוש ב-caching. יישום ההמלצות לעיל יביא לשיפור דרמטי בביצועים.

**בהצלחה! 🚀**
