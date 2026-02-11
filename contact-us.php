<?php /* Template Name: Contact-Page */ ?>

<style>

    form.wpcf7-form {
        width: 90%;
        margin: 0 auto;
    }
    
    form.wpcf7-form textarea,
    form.wpcf7-form input {
        margin-bottom: 15px;
    }

    .links-container img {
        width: 35px;
        height: 50px;
        object-fit: contain;
        margin-bottom: 5px;
    }

    .links-container {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .links-container a {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-align: center;
        width: 14%;
        margin: 0 10px;
    }

    @media screen and (max-width: 768px) {
        .links-container {
            margin-bottom: 0;
        }

        .links-container a {
            width: 26%;
            margin-bottom: 20px;
            font-size: 10px;
        }
    }

</style>

<?php get_header(); ?>
<main id="main" class="site-main">
    <h1 class="page-title">יצירת קשר</h1>
    <div class="links-container">
        <?php $links = GetContactUsOptions(); ?>
        <?php foreach($links as $item) { ?>
            <a href="<?php echo $item->url; ?>" target="_blank">
                <img src="<?php echo wp_get_attachment_url($item->icon); ?>" />
                <span><?php echo $item->text; ?></span>
            </a>
        <?php } ?>
        <?php  ?>
    </div>
    <?php #echo do_shortcode('[contact-form-7 id="5a67831" title="יצירת קשר"]'); ?>
</main>
<?php get_footer(); ?>