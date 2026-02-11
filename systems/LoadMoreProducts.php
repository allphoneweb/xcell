<?php

add_action('wp_footer', 'custom_infinite_scroll_script');
function custom_infinite_scroll_script() {
    if(!is_shop() && !is_product_category()) return;
    $term = get_queried_object();
    $term_id = is_tax('product_cat') && isset($term->term_id) ? $term->term_id : 0; ?>
    <script>
        let page = 2;
        let loading = false;
        let finished = false;
        const currentCategoryID = '<?php echo esc_js($term_id); ?>';
        console.log(currentCategoryID)

        window.addEventListener('scroll', () => {
            if(finished || loading) return;

            const loader = document.getElementById('more-products-loader');
            if (!loader) return;

            const scrollPosition = window.innerHeight + window.scrollY;
            const triggerPoint = document.body.offsetHeight - 300;

            if (scrollPosition >= triggerPoint) {
                loading = true;
                loader.style.display = 'block';
                const url = `${location.origin}/wp-admin/admin-ajax.php?action=load_more_products&page=${page}&term_id=${currentCategoryID}`;

                fetch(url)
                    .then(res => res.text())
                    .then(html => {
                        setTimeout(function(e) {
                            loading = false;
                            if(html) {
                                loader.style.display = 'none';
                                document.querySelector('.products').insertAdjacentHTML('beforeend', html);
                                page++;
                            } else {
                                finished = true;
                                loader.remove();
                            }
                        }, 1500);
                    });
            }
        });
    </script>

    <style>
        #more-products-loader {
            width: 20px;
            aspect-ratio: 1;
            border-radius: 50%;
            background: #163040;
            box-shadow: 0 0 0 0 #16304066;
            animation: l2 1.5s infinite linear;
            position: relative;
            margin: 30px auto;
            display: none;
        }

        #more-products-loader:before,
        #more-products-loader:after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            box-shadow: 0 0 0 0 #16304066;
            animation: inherit;
            animation-delay: -0.5s;
        }

        #more-products-loader:after {
            animation-delay: -1s;
        }

        @keyframes l2 {
            100% {box-shadow: 0 0 0 40px #16304000} /* שקיפות מלאה */
        }
    </style>
<?php }

add_action('woocommerce_after_shop_loop', function() {
    echo '<div id="more-products-loader"></div>';
});

add_action('wp_ajax_load_more_products', 'load_more_products_ajax');
add_action('wp_ajax_nopriv_load_more_products', 'load_more_products_ajax');
function load_more_products_ajax() {
    $paged = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $term_id = isset($_GET['term_id']) ? intval($_GET['term_id']) : 0;

    $posts_per_page = apply_filters( 'loop_shop_per_page', get_option( 'posts_per_page' ) );

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $posts_per_page,
        'paged'          => $paged,
        'no_found_rows'  => true,
    );

    if ($term_id > 0) {
        $args['tax_query'] = array(
            array(
                'taxonomy'         => 'product_cat',
                'field'            => 'term_id',
                'terms'            => $term_id,
                'include_children' => true,
            ),
        );
    }

    $loop = new WP_Query($args);

    if ($loop->have_posts()) {
        while ($loop->have_posts()) {
            $loop->the_post();
            wc_get_template_part('content', 'product');
        }
        wp_reset_postdata();
    }

    wp_die();
}