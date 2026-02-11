<?php

/**

 * The home template file

 *

 * This is the most generic template file in a WordPress theme

 * and one of the two required files for a theme (the other being style.css).

 * It is used to display a page when nothing more specific matches a query.

 * E.g., it puts together the home page when no home.php file exists.

 *

 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/

 *

 * @package allphone

 */

/* Template Name: Home-Page */
get_header(); ?>
<style>
    /* html {
        max-width: 100vw;
        overflow-x: hidden;
    } */

    main#homepage section {
        padding-bottom: 0;
        margin-bottom: 0;
        width: 1480px;
        max-width: 90%;
        margin: 50px auto;
    }

    ul.products.products-slider {
        padding: 0;
        position: relative;
        max-width: 100% !important;
        list-style: none;
    }

    ul.products.products-slider li.product {
        width: 100%;
        margin: 0;
        min-height: 430px;
        margin-top: 20px;
    }

    ul.products.products-slider li.product .bottom-loop-product {

    }

    ul.products.products-slider .owl-nav {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: calc(100% + 70px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 70px;
        pointer-events: none;
    }

    ul.products.products-slider .owl-nav button {
        pointer-events: all;
        transition: all .3s ease-out;
        width: max-content;
    }

    ul.products.products-slider .owl-stage {
        display: flex;
        align-items: stretch;
    }

    ul.products.products-slider .owl-stage .owl-item .item,
    ul.products.products-slider .owl-stage .owl-item .item li.product {
        height: 100%;
    }

    ul.products .owl-stage-outer {
        padding-bottom: 25px;
    }

    main#homepage section.hero {
        margin: 0 !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
        width: 100vw !important;
        max-width: 100vw !important;
        overflow-x: hidden !important;
        position: relative;
    }

    main#homepage section.hero .owl-dots {
        position: absolute;
        bottom: 5px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    main#homepage section.hero .owl-dots .owl-dot {
        width: 15px;
        height: 15px;
        border-radius: 50px;
        margin: 0 3px;
        background: #fff;
        border: 2px solid var(--color-3);
        transition: .3s ease-in-out;
    }

    main#homepage section.hero .owl-dots .owl-dot.active {
        background: var(--color-3);
    }

    main#homepage section h3 {
        font-size: 30px;
        text-align: center;
    }
    
    main#homepage section.products {
        /* width: 80%;
        margin: 0 auto; */
    }
    
    main#homepage section.products ul.products {
        width: 100% !important;
        max-width: 100% !important;
        margin-top: 20px;
    }

    section.our-brands a.brand img.brand-icon {
        height: 60px;
    }

    section.our-brands .brands-container {
        margin-top: 30px;
        padding: 20px 0;
        box-shadow: 0 0 10px 0px var(--border-color);
        border-radius: 10px;
        background: #fff;
        border: 2px solid var(--border-color);
    }

    /* section.our-brands .brands-container .owl-stage-outer {
        overflow: visible;
    } */

    section.our-brands .brands-container .owl-stage-outer {
        /* padding: 0 70px; */
        width: calc(100% - 140px);
        margin: 0 auto;
    }

    section.our-brands .owl-nav {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: calc(100% - 30px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 35px;
        pointer-events: none;
        max-width: 90vw;
    }

    section.our-brands .owl-nav button {
        pointer-events: all;
    }

    section.our-brands .owl-nav button > span {
        display: none;
    }

    section.our-brands .owl-nav button::after {
        font-family: sans-serif;
        font-size: 25px;
        color: var(--color-3);
        background: #dddddd;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: all .3s ease-in-out;
    }

    section.our-brands .owl-nav button:hover::after {
        color: #dddddd;
        background: var(--color-3);
    }

    section.our-brands .owl-nav button.owl-prev::after {
        content: "\276E" !important;
    }

    section.our-brands .owl-nav button.owl-next::after {
        content: "\276F" !important;
    }

    section.why-choose-countdown {
        text-align: center;
    }

    section.why-choose-countdown .section-title {
        font-size: 28px;
        font-weight: bold;
    }

    section.why-choose-countdown .reasons-countdown {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-top: 30px;
        gap: 1.5%;
    }

    section.why-choose-countdown .reason {
        /* display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-self: stretch; */
        position: relative;
        padding: 5px;
        width: 11%;
        transition: .2s ease-in-out;
        cursor: pointer;
    }

    section.why-choose-countdown .reason:hover {
        transform: translateY(-10px);
    }

    section.why-choose-countdown .reason .number-container {
        color: var(--color-3);
        border-bottom: 2px solid;
        margin-bottom: 15px;
        overflow: hidden;
    }

    section.why-choose-countdown .reason .number-container .number {
        /* font-size: 110px; */
        position: relative;
        top: 45px;
        transition: .2s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    section.why-choose-countdown .reason:hover .number-container .number {
        top: 0;
    }

    section.why-choose-countdown .reason .number-container .number img {
        /* height: 75px; */
        height: 95px;
        padding: 10px 0;
    }

    section.why-choose-countdown .reason h3 {
        font-size: 21px !important;
        margin-bottom: 8px !important;
        margin-top: 0px !important;
        white-space: nowrap;
    }

    section.why-choose-countdown .reason p {
        font-size: 14px;
        /* margin-bottom: 50px; */
    }

    section.why-choose-countdown .reason i {
        color: var(--color-3);
        font-size: 70px;
        /* font-size: 30px; */
        /* position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%); */
    }

    section.categories ul.the-categories {
        margin-top: 30px;
    }

    @media screen and (max-width: 768px) {
        main#homepage section {
            margin-bottom: 30px;
        }

        main#homepage section h3 {
            font-size: 25px;
            margin: 20px auto 10px;
        }

        main#homepage section.products {
            width: 70%;
        }

        ul.products.products-slider li.product {
            min-height: 330px;
        }

        section.why-choose-countdown .reasons-countdown {
            justify-content: center;
        }

        section.why-choose-countdown .reason {
            width: 32%;
        }

        section.why-choose-countdown .reason .number-container .number img {
            height: 75px;
        }

        section.why-choose-countdown .reason .number-container .number {
            top: 30px !important;
        }
    }
</style>

<main id="homepage" class="site-main">
    <section class="hero">
        <div id="slider-container">
            <div class="owl-carousel">
                <?php foreach(GetSliderHeroItems() as $item) { ?>
                    <?php $desktop_img_url = wp_get_attachment_url($item->desktop_image); ?>
                    <?php $mobile_img_url = wp_get_attachment_url($item->mobile_image); ?>
                    <div class="single-owl-item">
                        <a class="owl-link" href="<?php echo $item->url; ?>">
                            <img class="hero-img" src="<?php echo $desktop_img_url; ?>" data-desktop-src="<?php echo $desktop_img_url; ?>" data-mobile-src="<?php echo $mobile_img_url; ?>">
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <section class="products hot-products">
        <h3>מוצרים חמים</h3>
        <ul class="products owl-carousel products-slider">
            <?php
                $hot_products = GetHotProducts();
                foreach($hot_products as $item) {
                    if( CheckIfProductIsInStock($item->ID) ) {
                        echo '<div class="item">';
                            echo GetCartSliderProductHTML($item->ID);
                        echo '</div>';
                    }
                } 
            ?>
        </ul> 
    </section>
    <section class="categories">
        <h3>קטגוריות</h3>
            <ul class="the-categories">
                <?php $top_categories = json_decode(get_post_meta(get_the_id(), 'top_categories', true)); ?>
                <?php foreach($top_categories as $term_id) { ?>
                    <?php $term = get_term_by('term_id', $term_id, 'product_cat'); ?>
                    <?php if($term && !is_wp_error($term)) { ?>
                        <?php $image = wp_get_attachment_url(  get_term_meta( $term_id, 'thumbnail_id', true ) ); ?>
                        <?php $term_link = get_category_link( $term_id ); ?>
                        <?php $title = $term->name; ?>
                        <?php if($term_link && $title) { ?>
                            <li class="single-cat"><?php echo GetCurrentThemeSingleCategoryHTML($term_link, $image, $title); ?></li>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
            </ul>
    </section>
    <section class="our-brands">
        <h3>מותגים מובילים</h3>
        <div class="brands-container">
            <?php $brands_categories = json_decode(get_post_meta(get_the_id(), 'brands_categories', true));
            if (!empty($brands_categories) && is_array($brands_categories)) { ?>
                <div id="slider-container">
                    <div class="owl-carousel">
                        <?php foreach ($brands_categories as $term_id) {
                            if ($term_id && !is_wp_error($term_id)) {
                                $term_link = get_term_link((int)$term_id, 'product_brand');
                                $thumbnail_id = get_term_meta((int)$term_id, 'thumbnail_id', true);
                                $thumbnail_url = wp_get_attachment_url($thumbnail_id);
                                if (!is_wp_error($term_link) && $thumbnail_url) { ?>
                                    <div class="single-owl-item">
                                        <a href="<?php echo esc_url($term_link); ?>" class="brand">
                                            <img src="<?php echo esc_url($thumbnail_url); ?>" class="brand-icon">
                                        </a>
                                    </div>
                                <?php }
                            }
                        } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
    <section class="why-choose-countdown">
        <div class="container">
            <h2 class="section-title">ההיתרונות שלנו</h2>
            <div class="reasons-countdown">
                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">1</span> -->
                            <!-- <span class="number"><i class="fas fa-box-open"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/bag.gif" alt="">
                            </span>
                        </div>
                        <h3>מגוון</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>כל מה שצריך במקום אחד, בלי לחפש שעות באתרים שונים.</p>
                    </div>
                    <!-- <i class="fas fa-box-open"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">2</span> -->
                            <!-- <span class="number"><i class="fas fa-shield-alt"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/check.gif" alt="">
                            </span> 
                        </div>
                        <h3>אמינות</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>הלקוחות שלנו יודעים שכל מוצר שמופיע אצלנו באתר נבחר בקפידה מירבית</p>
                    </div>
                    <!-- <i class="fas fa-shield-alt"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">3</span> -->
                            <!-- <span class="number"><i class="fas fa-award"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/warranty.gif" alt="">
                            </span> 
                        </div>
                        <h3>אחריות</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>כל המוצרים שלנו איכותיים ומגיעים עם אחריות מלאה</p>
                    </div>
                    <!-- <i class="fas fa-award"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">4</span> -->
                            <!-- <span class="number"><i class="fas fa-wallet"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/wallet.gif" alt="">
                            </span> 
                        </div>
                        <h3>מחיר</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>קונים ישירות מהיבואן/הספק, בלי פערי תיווך מיותרים</p>
                    </div>
                    <!-- <i class="fas fa-tags"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">5</span> -->
                            <!-- <span class="number"><i class="fas fa-truck"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/clock.gif" alt="">
                            </span> 
                        </div>
                        <h3>משלוח</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>זמן משלוח ממוצע אצלנו עומד על יומיים בלבד</p>
                    </div>
                    <!-- <i class="fas fa-truck"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">6</span> -->
                            <!-- <span class="number"><i class="fas fa-user-friends"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/accesibility.gif" alt="">
                            </span> 
                        </div>
                        <h3>יחס</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>לא בוטים, אלא בני אדם שמטפלים בכם במסירות</p>
                    </div>
                    <!-- <i class="fas fa-user-friends"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">7</span> -->
                            <!-- <span class="number"><i class="fas fa-headset"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/phone.gif" alt="">
                            </span> 
                        </div>
                        <h3>שירות</h3>
                    </div>
                    <div class="reason-bottom">
                        <!-- <p>אנחנו מלווים אותך גם אחרי הרכישה עם מענה מהיר ופתרון לכל בעיה כולל אופציה להחלפות עם שליח עד אלייך.</p> -->
                        <p>אנחנו מלווים אותך גם אחרי הרכישה עם מענה מהיר ופתרון לכל בעיה.</p>
                    </div>
                    <!-- <i class="fas fa-headset"></i> -->
                </div>

                <div class="reason">
                    <div class="reason-top">
                        <div class="number-container">
                            <!-- <span class="number">8</span> -->
                            <!-- <span class="number"><i class="fas fa-money-check"></i></span> -->
                            <span class="number">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/img/gifs/card.gif" alt="">
                            </span> 
                        </div>
                        <h3>בטיחות</h3>
                    </div>
                    <div class="reason-bottom">
                        <p>כל ההזמנות מאובטחות בתקן PCI המחמיר ביותר</p>
                    </div>
                    <!-- <i class="fas fa-shield-alt"></i> -->
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
<script>
    var elHeroSliderContainer = document.querySelector('section.hero #slider-container');
    if(elHeroSliderContainer) {

        jQuery('section.hero #slider-container .owl-carousel').owlCarousel({
            rtl: true,
            items: 1,
            loop: true,
            nav: false,
            dots: true,
            margin: 0,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            // responsive : {
            //     1180: {
            //         items: 3,
            //         margin: 40,
            //     }
            // }
        });

        jQuery('section.our-brands #slider-container .owl-carousel').owlCarousel({
            rtl: true,
            center: true,
            items: 3,
            loop: true,
            nav: true,
            dots: false,
            margin: 15,
            autoplay: false,
            responsive : {
            768: {
                    items: 6,
                    margin: 35,
                }
            }
            // autoplayTimeout: 5000,
            // autoplayHoverPause: true,
        });
    

        var IS_DESKTOP = IS_MOBILE? false: true;
        if(!IS_DESKTOP) changeHeroSliderImg(elHeroSliderContainer, 'mobile');
        
        addEventListener("resize", function(e) {
            if(window.innerWidth > MAX_MOBILE_SIZE && !IS_DESKTOP) {
                changeHeroSliderImg(elHeroSliderContainer, 'desktop');
                IS_DESKTOP = true;
            } else if(window.innerWidth <= MAX_MOBILE_SIZE && IS_DESKTOP) {
                changeHeroSliderImg(elHeroSliderContainer, 'mobile');
                IS_DESKTOP = false;
            }
        });
    }

    jQuery('section.products .owl-carousel').owlCarousel({
        rtl: true,
        items: 1,
        loop: true,
        nav: true,
        dots: false,
        margin: 20,
        responsive : {
            768: {
                items: 4,
            }
        }
    });

    function changeHeroSliderImg(elHeroSliderContainer, mode) {
        var heroImages = elHeroSliderContainer.querySelectorAll('img.hero-img');
        if(heroImages) {
            heroImages.forEach(function(img) {
                var mobileImage = img.getAttribute('data-mobile-src');
                var desktopImage = img.getAttribute('data-desktop-src');
                var newHeroImgSrc = (mode === 'mobile' && mobileImage)? mobileImage: desktopImage;
                if(img.src !== newHeroImgSrc) img.src = newHeroImgSrc;
            })
        }
    }
</script>