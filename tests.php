<?php /* Template Name: Tests-Page */ ?>

<?php get_header(); ?>
<main id="primary" class="site-main">
    <div class="woocommerce-page-header woocommerce-page-header-style1 woocommerce-page-header-alignment-center">
        <div class="container">
            <pre>
                <?php 
                    



                    // global $wpdb;
                    // $from = 1536;
                    // $to = 316;

                    // $sql = "
                    // SELECT t.name, tt.term_taxonomy_id, tt.taxonomy, tt.count
                    // FROM {$wpdb->terms} t
                    // JOIN {$wpdb->term_taxonomy} tt
                    // ON tt.term_id = t.term_id
                    // WHERE t.name = 'תכלת'
                    // ";

                    // $results = $wpdb->get_results($sql);

                    // echo '';
                    // print_r($results);
                    // echo '';

                    // $updated = $wpdb->query(
                    //     $wpdb->prepare(
                    //         "UPDATE {$wpdb->term_relationships}
                    //         SET term_taxonomy_id = %d
                    //         WHERE term_taxonomy_id = %d",
                    //         $to,
                    //         $from
                    //     )
                    // );
                    // echo 'Moved products: ' . $updated;

                    // $wpdb->query("
                    //     UPDATE {$wpdb->term_taxonomy} tt
                    //     SET count = (
                    //         SELECT COUNT(*)
                    //         FROM {$wpdb->term_relationships} tr
                    //         WHERE tr.term_taxonomy_id = tt.term_taxonomy_id
                    //     )
                    //     WHERE tt.taxonomy = 'pa_color'
                    // ");
                    // echo "Counts rebuilt";

                    // $products = wc_get_products(['limit' => -1]);
                    // foreach ($products as $product) {
                    //     $product_id = $product->get_id();
                    //     $terms = wp_get_post_terms($product_id, 'pa_color', ['fields'=>'ids']);
                    //     if (!$terms) continue;
                    //     $attributes = [];
                    //     $attributes['pa_color'] = [
                    //         'name' => 'pa_color',
                    //         'value' => '',
                    //         'position' => 0,
                    //         'is_visible' => 1,
                    //         'is_variation' => 0,
                    //         'is_taxonomy' => 1
                    //     ];
                    //     update_post_meta($product_id, '_product_attributes', $attributes);
                    // }
                    // echo "Attributes rebuilt";

                ?>
            </pre>
        </div>
    </div>
</main>
<?php get_footer(); ?>