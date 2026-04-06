<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package xcell
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( !(is_post_type_archive( 'product' ) || is_tax( get_object_taxonomies( 'product' ) ) || is_page('sales')) ) {
    return;
}
?>

<aside id="secondary" class="widget-area shop-sidebar">
	<?php echo do_shortcode('[smart_filter]'); ?>
</aside>




<?php
// if ( ! is_active_sidebar( 'sidebar-1' ) || !(is_post_type_archive( 'product' ) || is_tax( get_object_taxonomies( 'product' ) )) ) {
//     return;
// }

// ob_start();
// dynamic_sidebar( 'sidebar-1' );
// $sidebar_content = trim( ob_get_clean() );

// if ( ! empty( $sidebar_content ) ) : ?>
    <!-- <aside id="secondary" class="widget-area"> -->
        <?php //echo $sidebar_content; ?>
    <!-- </aside> -->
<?php //endif; ?>

<?php do_action( 'woocommerce_after_sidebar' ); ?>