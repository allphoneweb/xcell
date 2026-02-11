<?php

function HomePageFields($post) { ?>
    <div class="tab-container">
        <div class="tab">
            <button class="tablinks active" onclick="openTab(event, 'hero')">סליידר הירו</button>
            <button class="tablinks" onclick="openTab(event, 'top_categories')" >קטגוריות מובילות</button>
            <button class="tablinks" onclick="openTab(event, 'brands_categories')" >מותגים</button>
        </div>
        <div class="tabs-content-container">
            <div id="hero" class="tabcontent" style="display: block;">
                <div class="custom-reapeater">
                    <?php $slider_hero_items = GetSliderHeroItems(); ?>
                    <div><label for="">סליידר הירו</label></div>
                    <table class="custom-reapter-table slider-hero-table">
                        <tbody class="drag-and-drop-container">
                        <?php if($slider_hero_items) {
                                $i = 0;
                                foreach($slider_hero_items as $idx => $item) {
                                    echo GetHeroSliderRow($i, $item);
                                    $i++;
                                } 
                            } ?>
                        </tbody>
                    </table>
                    <div><a class="add-slider-hero-button button-primary" onclick="AddNewRepeaterRow(this, 'GetHeroSliderRow')">הוספת שורה חדשה</a></div>
                </div>
            </div>
            <div id="top_categories" class="tabcontent">
                <?php $top_categories = json_decode(get_post_meta($post->ID, 'top_categories', true)); ?>
                <?php echo GetProductCategoriesList('top_categories[]', $top_categories); ?>
            </div>
            <div id="brands_categories" class="tabcontent">
                <?php $brands_categories = json_decode(get_post_meta($post->ID, 'brands_categories', true)); ?>
                <?php echo GetProductBrandsList('brands_categories[]', $brands_categories); ?>
            </div>
        </div>
    </div>
<?php }

function SaveHomePageFields($post_id) {
    if(isset($_POST['slider_hero'])) {
        update_post_meta($post_id, 'slider_hero', json_encode($_POST['slider_hero']));
    } else {
        delete_post_meta($post_id, 'slider_hero');
    }

    if(isset($_POST['top_categories'])) {
        update_post_meta($post_id, 'top_categories', json_encode($_POST['top_categories']));
    } else {
        delete_post_meta($post_id, 'top_categories');
    }

    if(isset($_POST['brands_categories'])) {
        update_post_meta($post_id, 'brands_categories', json_encode($_POST['brands_categories']));
    } else {
        delete_post_meta($post_id, 'brands_categories');
    }
}

function GetHeroSliderRow($idx, $item = NULL) {
    $textHTML = '';
    $desktop_image = ($item)? (int)$item->desktop_image: NULL;
    $mobile_image = ($item)? (int)$item->mobile_image: NULL;
    $url = ($item)? $item->url: '';
    $textHTML .= '<tr class="single-repeater-item" draggable="true">';
        $textHTML .= '<td class="row-id"><span>' . ($idx + 1) . '</span></td>';
        $textHTML .= '<td class="row-item">';
            $textHTML .= GetImageUploaderCustomField($desktop_image, ('slider_hero[' . $idx . '][desktop_image]'), 'תמונה לדסקטופ');
            $textHTML .= GetImageUploaderCustomField($mobile_image, ('slider_hero[' . $idx . '][mobile_image]'), 'תמונה למובייל');
            $textHTML .= '<div>';
                $textHTML .= '<div><label for="slider_hero[' . $idx . '][url]">כתובת URL</label></div>';
                $textHTML .= '<div><input type="text" id="slider_hero[' . $idx . '][url]" name="slider_hero[' . $idx . '][url]" value="' . $url . '"></div>';
            $textHTML .= '</div>';
        $textHTML .= '</td>';
        $textHTML .= '<td class="row-action">' . GetRepeaterActionsBtns() . '</td>';
    $textHTML .= '</tr>';
    return $textHTML;
}

function GetSliderHeroItems($page_id = NULL) {
	$page_id = ($page_id)? $page_id: 65;
	$slider_hero = get_post_meta($page_id, 'slider_hero', true);
    return ($slider_hero)? json_decode($slider_hero): array();
}