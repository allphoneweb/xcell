<?php
/**
 * The template used for displaying page content in page.php
 *
 * @package xcell
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php if ( is_front_page() ) return; ?>
    <?php
        if ( has_post_thumbnail() ) the_post_thumbnail( 'full' );
        // the_title( '<h1 class="page-title">', '</h1>' );
    ?>
    <div class="page-content">
        <?php the_content(); ?>
    </div>
</article>
