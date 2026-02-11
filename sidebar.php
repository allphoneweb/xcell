<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package xcell
 */
if ( ! is_active_sidebar( 'sidebar-1' ) || !(is_post_type_archive( 'product' ) || is_tax( get_object_taxonomies( 'product' ) )) ) {
    return;
}

ob_start();
dynamic_sidebar( 'sidebar-1' );
$sidebar_content = trim( ob_get_clean() );

if ( ! empty( $sidebar_content ) ) : ?>
    <aside id="secondary" class="widget-area">
        <?php echo $sidebar_content; ?>
    </aside>
<?php endif; ?>

<!-- <aside id="secondary" class="widget-area">
    <?php #dynamic_sidebar( 'sidebar-1' ); ?>
</aside> -->

<?php do_action( 'woocommerce_after_sidebar' ); ?>