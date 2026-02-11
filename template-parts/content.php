<?php
/**
 * Template used to display post content.
 *
 * @package xcell
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php
        if ( is_single() ) {
            the_title( '<h1 class="page-title">', '</h1>' );
        } else {
            the_title( sprintf( '<h2 class="alpha sub-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );
        }

        // do_action( 'storefront_post_content_before' );
        the_content(
            sprintf(
                __( 'Continue reading %s', 'xcell' ),
                '<span class="screen-reader-text">' . get_the_title() . '</span>'
            )
        );
    ?>
</article>
