<?php get_header(); ?>
<style>
    .blog-hero {
        padding: 10vw;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .blog-content {
        max-width: 90%;
        width: 1024px;
        margin: 0 auto;
        background: #fff;
        padding: 15px;
        border: 1px solid var(--border-color);
        box-shadow: 0 0 10px 0px var(--border-color);
        margin-top: -7vw;
        margin-bottom: 7vw;
    }

    .blog-content h1 {
        margin-bottom: 20px;
    }

    .blog-content p {
        margin-bottom: 5px;
    }

    .blog-content hr {
        margin: 20px 0;
    }

    .blog-content h2,
    .blog-content h3,
    .blog-content h4,
    .blog-content h5,
    .blog-content h6 {
        margin: 10px 0;
    }

    .blog-meta {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-color);
        font-size: 14px;
        color: #7d7d7d;
    }

    .blog-meta span {
        font-weight: bold;
    }
</style>
<?php while (have_posts()): the_post(); ?>
    <?php 
        $bg = get_post_meta(get_the_ID(), '_blog_bg_image', true);
        $blog_reading_time = get_post_meta(get_the_ID(), '_blog_reading_time', true);
        // $blog_views = get_blog_views(get_the_ID());
    ?>
    <div class="blog-hero" style="background-image:url('<?php echo esc_url($bg); ?>');"></div>
    <div class="blog-content">
        <!-- <h1><?php #the_title(); ?></h1> -->
        <div class="blog-meta">
            <span>📅 פורסם: <?php echo get_the_date('d/m/Y H:i'); ?></span>
            <!-- <span>👁️ <?php #echo $blog_views; ?> צפיות</span> -->
            <?php if($blog_reading_time): ?>
                <span>⏱️ כ- <?php echo $blog_reading_time; ?> דקות קריאה</span>
            <?php endif; ?>
        </div>
        <div class="content"><?php the_content(); ?></div>
    </div>
<?php endwhile; ?>
<?php get_footer(); ?>