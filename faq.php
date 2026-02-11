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

 * @package xcell

 */

/* Template Name: FAQ-Page */

get_header();
$FAQItems = GetFAQItems();
?>
<style>
    .tab {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

    .tab button {
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        width: 25%;
        background: #fff;
        color: #000;
        border: 1px solid #927858;
        margin: 0 5px;
        border-radius: 10px;
        box-shadow: 0 0 12px 6px rgb(146 120 88 / 30%);
    }

    .tab button.active {
        background-color: #927858;
        color: #fff;
    }

    .tabcontent {
        display: none;
        animation: fadeEffect 1s;
    }

    @keyframes fadeEffect {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    .tabs-content-container {
        margin-bottom: 50px;
        border: 1px solid #927858;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 0 12px 6px rgb(146 120 88 / 30%);
    }
    
    .faq-item {
        padding: 10px 50px;
        position: relative;
        cursor: pointer;
    }

    .faq-item::before {
        content: "+";
        position: absolute;
        top: 20px;
        right: 15px;
        transform: translateY(-50%);
        font-weight: bold;
        font-size: 20px;
    }

    .faq-item.active::before {
        content: "-";
    }

    .faq-item .question {
        font-size: 14px;
        font-weight: bold;
        letter-spacing: 0.5px;
    }

    .faq-item .answer {
        height: 0px;
        overflow: hidden;
        transition: height ease .6s;
    }

    .faq-item .answer p {
        margin-bottom: 0;
        padding: 15px 20px;
    }

    .tabcontent:nth-child(even) .faq-item:nth-child(odd),
    .tabcontent:nth-child(odd) .faq-item:nth-child(even) {
        background: #927858;
        color: #fff;
    }
    
    .tabcontent:nth-child(even) .faq-item:nth-child(even),
    .tabcontent:nth-child(odd) .faq-item:nth-child(odd) {
        background: #fff;
        color: #000;
    }
</style>

<main id="main" class="site-main">
    <h1 class="page-title">שאלות תשובות</h1>
    <?php $i = 0; ?>
    <div class="tab">
        <?php foreach($FAQItems as $idx => $item) { ?>
            <button class="tablinks" onclick="openTab(event, '<?php echo $idx; ?>')" <?php if($i === 0) { ?>id="defaultOpen"<?php } ?>><?php echo $item->title; ?></button>
            <?php $i++; ?>
        <?php } ?>
    </div>

    <!-- Tab content -->
    <div class="tabs-content-container new-faq">
        <?php foreach($FAQItems as $idx => $item) { ?>
            <div id="<?php echo $idx; ?>" class="tabcontent">
                <?php $answers = $item->answers ?? array(); ?>
                <?php foreach($answers as $subidx => $faq) { ?>
                    <div class="faq-item">
                        <div class="faq-container">
                            <div class="question"><span><?php echo $faq->question; ?></span></div>
                            <div class="answer"><div class="answer-container"><p><?php echo $faq->answer; ?></p></div></div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</main>


<script>
    function openTab(evt, TabName) {
        // Declare all variables
        var i, tabcontent, tablinks;

        // Get all elements with class="tabcontent" and hide them
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }

        // Get all elements with class="tablinks" and remove the class "active"
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }

        // Show the current tab, and add an "active" class to the button that opened the tab
        document.getElementById(TabName).style.display = "block";
        evt.currentTarget.className += " active";
    }

    document.getElementById("defaultOpen").click();

    var elFaqItems = document.querySelectorAll('.faq-item');
    if(elFaqItems) {
        elFaqItems.forEach(function(item) {
            item.addEventListener('click', function(e) {
                var elActive = document.querySelector('.faq-item.active');
                if(elActive) {
                    elActive.classList.remove('active');
                    elActive.querySelector('.answer').style.height = '0px';
                }

                if(elActive === item) return;
                
                item.classList.add('active');
                var elAnswerHeight = item.querySelector('.answer .answer-container').offsetHeight;
                item.querySelector('.answer').style.height = elAnswerHeight+ 'px';
            });
        });
    }
</script>
<?php get_footer(); ?>