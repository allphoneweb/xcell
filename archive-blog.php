<?php get_header(); ?>
<style>
    .blog-tabs ul.tabs {
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
    }

    .blog-tabs ul.tabs > li {
        cursor: pointer;
        position: relative;
        transition: all 0.3s ease;
    }

    .blog-tabs ul.tabs > li::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        width: 0%;
        height: 2px;
        background: var(--color-3);
        transition: width 0.3s ease;
    }

    .blog-tabs ul.tabs > li.active::after {
        width: 100%;
    }

    .blog-tabs .tab-content:not(.active) {
        display: none;
    }

    .blog-tabs .tab-content.active {
        display: flex;
    }

    .blog-tabs .tab-content {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
        gap: 2%;
        padding: 10px;
        position: relative;
    }

    .blog-tabs .tab-content .blog-item {
        width: 32%;
        border: 1px solid var(--border-color);
        box-shadow: 0 0 10px 8px var(--border-color);
        padding: 10px;
        position: relative;
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.3s ease, transform 0.3s ease;
        margin-bottom: 2%;
    }

    .blog-tabs .tab-content .blog-item::after {
        content: "←";
        content: "עבור לקריאה";
        position: absolute;
        left: 25px;
        top: 5px;
        width: 100px;
        height: 30px;
        border-radius: 10px;
        background: var(--color-3);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        opacity: 0;
        transition: .3s ease-in-out;
    }

    .blog-tabs .tab-content .blog-item:hover::after {
        opacity: 1;
        left: 5px;
    }

    .blog-tabs .tab-content .blog-item img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
    }

    .blog-tabs .tab-content .blog-item h2 {
        font-size: 20px;
        margin-bottom: 5px;
    }

    .blog-tabs .tab-content .blog-item .excerpt {
        font-size: 14px;
    }
    .blog-tabs .tab-content .blog-item .blog-details {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .blog-tabs .tab-content .blog-item .blog-details span {
        font-size: 12px;
        margin-top: 10px;
        color: #7d7d7d;
        font-weight: bold;
    }
</style>
<div id="primary" class="content-area 01 archive">
    <main id="main" class="site-main" role="main">
        <div class="blog-tabs">
            <?php $terms = get_terms(array(
                'taxonomy' => 'blog_category',
                'hide_empty' => true,
            )); ?>

            <ul class="tabs">
                <li data-tab="tab-all" class="tab-btn active">כל הסוגים</li>
                <?php foreach ($terms as $idx => $term): ?>
                    <li data-tab="tab-<?php echo $term->term_id; ?>" class="tab-btn">
                        <?php echo $term->name; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- כל הבלוגים נטענים פעם אחת -->
            <div class="tab-content active">
                <?php $all_query = new WP_Query(array(
                        'post_type' => 'blog',
                        'posts_per_page' => -1,
                    )); ?>

                <?php if ($all_query->have_posts()): ?>
                    <?php while ($all_query->have_posts()): $all_query->the_post(); 
                        $post_terms = get_the_terms(get_the_ID(), 'blog_category');
                        $blog_reading_time = get_post_meta(get_the_ID(), '_blog_reading_time', true);
                        $term_ids = $post_terms ? array_map(function($t) { return $t->term_id; }, $post_terms) : [];
                        $categories_data = !empty($term_ids) ? implode(',', $term_ids) : ''; ?>
                        <a class="blog-item" href="<?php the_permalink(); ?>" data-categories="<?php echo $categories_data; ?>">
                            <?php the_post_thumbnail('medium'); ?>
                            <h2><?php the_title(); ?></h2>
                            <div class="excerpt"><?php the_excerpt(); ?></div>
                            <div class="blog-details">
                                <span class="blog_publish_date">פורסם בתאריך: <?php echo get_the_date('d/m/Y H:i'); ?></span>
                                <?php if($blog_reading_time): ?>
                                    <span class="blog_reading_time">כ- <?php echo $blog_reading_time; ?> דקות קריאה</span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>
<script>
    document.querySelectorAll('.tabs li').forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // עדכון הטאבים
            document.querySelectorAll('.tabs li').forEach(btn => btn.classList.remove('active')); 
            tab.classList.add('active');
            
            const allItems = document.querySelectorAll('.blog-item');
            
            // הסתרת כל הפריטים עם אפקט
            allItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
            });
            
            setTimeout(() => {
                allItems.forEach(item => {
                    const itemCategories = item.dataset.categories ? item.dataset.categories.split(',') : [];
                    
                    // אם זה "כל הסוגים" או הפריט שייך לקטגוריה הנבחרת
                    if (targetTab === 'tab-all' || itemCategories.includes(targetTab.replace('tab-', ''))) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        item.style.display = 'none';
                    }
                });
            }, 300);
        });
    });
</script>

<?php get_footer(); ?>