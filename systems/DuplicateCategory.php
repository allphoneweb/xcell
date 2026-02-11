<?php

add_filter('product_cat_row_actions', 'add_duplicate_category_action', 10, 2);
function add_duplicate_category_action($actions, $tag) {
    if (current_user_can('manage_product_terms')) {
        $url = admin_url('edit-tags.php?taxonomy=product_cat&post_type=product&duplicate_cat=' . $tag->term_id);
        $actions['duplicate'] = '<a href="' . esc_url($url) . '" title="שכפל את הקטגוריה">שכפל</a>';
    }

    return $actions;
}

add_action('admin_footer-term.php', 'add_duplicate_button_to_edit_actions');
function add_duplicate_button_to_edit_actions() {
    if ($_GET['taxonomy'] !== 'product_cat') return;
    $term_id = intval($_GET['tag_ID']);
	$duplicate_url = admin_url('edit-tags.php?taxonomy=product_cat&post_type=product&duplicate_cat=' . $term_id); ?>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const actionsDiv = document.querySelector('.edit-tag-actions');
			if (actionsDiv) {
				const duplicateBtn = document.createElement('a');
				duplicateBtn.href = <?php echo json_encode($duplicate_url); ?>;
				duplicateBtn.className = 'button button-secondary';
				duplicateBtn.innerText = 'שכפל';
				duplicateBtn.style.marginRight = '10px';
				actionsDiv.appendChild(duplicateBtn);
			}
		});
	</script>
<?php }

add_action('admin_init', 'handle_duplicate_product_category');
function handle_duplicate_product_category() {
    if (isset($_GET['duplicate_cat']) && current_user_can('manage_product_terms')) {
        $term_id = intval($_GET['duplicate_cat']);
        $term = get_term($term_id, 'product_cat');
		$thumbnail_id = get_term_meta($term_id, 'thumbnail_id', true);

        if ($term && !is_wp_error($term)) {
            $new_name = $term->name . ' (העתק)';
            $new_slug = wp_unique_term_slug($term->slug . '-copy', 'product_cat');

            $new_term = wp_insert_term($new_name, 'product_cat', [
                'slug' => $new_slug,
                'parent' => $term->parent,
                'description' => $term->description,
            ]);

            if (!is_wp_error($new_term)) {
				$new_term_id = $new_term['term_id'];

                if (!empty($thumbnail_id)) {
                    update_term_meta($new_term_id, 'thumbnail_id', $thumbnail_id);
                }

                wp_redirect(admin_url('term.php?taxonomy=product_cat&tag_ID=' . $new_term_id . '&post_type=product'));
                exit;
            }
        }
    }
}
