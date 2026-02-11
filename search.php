<?php
/**
 * The template for displaying search results pages.
 *
 * @package xcell
 */

get_header(); ?>
	<div id="primary" class="content-area search">
		<main id="main" class="site-main" role="main">
		<?php if ( have_posts() ) { ?>
			<h1 class="page-title"><?php printf( esc_attr__( 'Search Results for: %s', 'xcell' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
			<?php
			    get_template_part( 'template-parts/loop' );
        } else {
			    get_template_part( 'template-parts/content', 'none' );
        } ?>
		</main>
	</div>
<?php
get_footer();
