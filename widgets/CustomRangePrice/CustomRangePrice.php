<?php

add_action('wp_enqueue_scripts', function () {
    if (!function_exists('is_woocommerce') || !is_woocommerce()) return;

    wp_enqueue_style('nouislider', get_stylesheet_directory_uri() . '/assets/lib/nouislider/nouislider.min.css', [], '15.8.1');
    wp_enqueue_script('nouislider', get_stylesheet_directory_uri() . '/assets/lib/nouislider/nouislider.min.js', [], '15.8.1', true);
    wp_enqueue_style('CustomRangePrice-nouislider-css', get_stylesheet_directory_uri() . '/widgets/CustomRangePrice/CustomRangePrice.css', array(), time());
    wp_enqueue_script('CustomRangePrice-nouislider-js', get_stylesheet_directory_uri() . '/widgets/CustomRangePrice/CustomRangePrice.js', array( 'jquery', 'jquery-ui-core' ), '1.0.0', true);
});

class WC_Price_Range_Widget_CleanUI extends WP_Widget {
    public function __construct() {
        parent::__construct(
            'wc_price_range_widget_cleanui',
            __('Price Range (Clean UI)', 'your-textdomain'),
            ['description' => __('טווח מחיר דינאמי עם שני שדות וקו כחול, כמו בדוגמה.', 'your-textdomain')]
        );
    }

    public function widget($args, $instance) {
        if (!function_exists('is_woocommerce') || !is_woocommerce()) return;

        global $wp_query;

        // חישוב מינימום/מקסימום מהמוצרים שמוצגים בלופ הנוכחי
        $min = null; $max = null;
        if ($wp_query && !empty($wp_query->posts)) {
            foreach ($wp_query->posts as $p) {
                $product = wc_get_product($p->ID);
                if (!$product) continue;

                if ($product->is_type('variable')) {
                    $vmin = (float) $product->get_variation_price('min', true);
                    $vmax = (float) $product->get_variation_price('max', true);
                    if ($vmin > 0) $min = is_null($min) ? $vmin : min($min, $vmin);
                    if ($vmax > 0) $max = is_null($max) ? $vmax : max($max, $vmax);
                } else {
                    $price = (float) $product->get_price();
                    if ($price > 0) {
                        $min = is_null($min) ? $price : min($min, $price);
                        $max = is_null($max) ? $price : max($max, $price);
                    }
                }
            }
        }
        if (is_null($min) || is_null($max)) { $min = 0; $max = 0; }

        $cur_min = isset($_GET['min_price']) ? (float) $_GET['min_price'] : $min;
        $cur_max = isset($_GET['max_price']) ? (float) $_GET['max_price'] : $max;

        $title = !empty($instance['title']) ? $instance['title'] : __('מחיר', 'your-textdomain');
        $base_url = remove_query_arg(['paged','min_price','max_price']);

        echo $args['before_widget'];
        if ($title) echo $args['before_title'] . esc_html($title) . $args['after_title'];

        ?>
        <form class="prw-box" action="<?php echo esc_url($base_url); ?>" method="get">
          <div class="prw-grid">
            <div class="prw-field">
              <label>החל מ-</label>
              <input class="prw-input" type="number" name="min_price" value="<?php echo esc_attr((int)$cur_min); ?>" min="<?php echo esc_attr((int)$min); ?>" max="<?php echo esc_attr((int)$max); ?>">
            </div>
            <div class="prw-dash">-</div>
            <div class="prw-field">
              <label>עד</label>
              <input class="prw-input" type="number" name="max_price" value="<?php echo esc_attr((int)$cur_max); ?>" min="<?php echo esc_attr((int)$min); ?>" max="<?php echo esc_attr((int)$max); ?>">
            </div>
          </div>

          <div class="prw-slider-wrap">
            <div class="prw-slider"
                 data-min="<?php echo esc_attr($min); ?>"
                 data-max="<?php echo esc_attr($max); ?>"
                 data-cur-min="<?php echo esc_attr($cur_min); ?>"
                 data-cur-max="<?php echo esc_attr($cur_max); ?>"></div>
          </div>

          <?php
          // שימור פרמטרים אחרים ב-GET
          foreach ($_GET as $key => $val) {
              if (in_array($key, ['min_price','max_price','paged'])) continue;
              if (is_array($val)) {
                  foreach ($val as $v) {
                      echo '<input type="hidden" name="'.esc_attr($key).'[]" value="'.esc_attr(wp_unslash($v)).'">';
                  }
              } else {
                  echo '<input type="hidden" name="'.esc_attr($key).'" value="'.esc_attr(wp_unslash($val)).'">';
              }
          }
          ?>

          <div class="prw-actions">
            <button class="prw-btn" type="submit">סינון לפי מחיר</button>
          </div>
        </form>
        <?php

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = isset($instance['title']) ? $instance['title'] : __('מחיר', 'your-textdomain'); ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">Title:</label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }

    public function update($new, $old) {
        $inst = $old;
        $inst['title'] = sanitize_text_field($new['title'] ?? '');
        return $inst;
    }
}

add_action('widgets_init', function () {
    register_widget('WC_Price_Range_Widget_CleanUI');
});

add_action('woocommerce_product_query', function($q){
    $min = isset($_GET['min_price']) ? (float) $_GET['min_price'] : null;
    $max = isset($_GET['max_price']) ? (float) $_GET['max_price'] : null;
    if ($min !== null || $max !== null) {
        $min = $min !== null ? $min : 0;
        $max = $max !== null ? $max : PHP_INT_MAX;
        $meta = (array) $q->get('meta_query');
        $meta[] = [
            'key'     => '_price',
            'value'   => [$min, $max],
            'compare' => 'BETWEEN',
            'type'    => 'DECIMAL(10,2)',
        ];
        $q->set('meta_query', $meta);
    }
}, 20);
