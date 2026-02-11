<?php
/**
 * The template for displaying archive pages.
 *
 * Learn more: https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package xcell
 */

get_header(); ?>
	<div id="primary" class="content-area 01 archive">
		<main id="main" class="site-main" role="main">
            <?php if ( have_posts() ) {
                the_archive_title( '<h1 class="page-title">', '</h1>' );
                the_archive_description( '<div class="taxonomy-description">', '</div>' );
                get_template_part( 'template-parts/loop' );
            } else {
                get_template_part( 'template-parts/content', 'none' );
            } ?>
		</main>
	</div>
<?php
get_footer();
