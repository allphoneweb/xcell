<?php

require get_template_directory() . '/widgets/CustomRangePrice/CustomRangePrice.php';
require get_template_directory() . '/widgets/ProductTags/ProductTags.php';

add_filter('dynamic_sidebar_params', function ($params) {
    $id = $params[0]['widget_id'] ?? '';
    $disable_widgets = ["wc_price_range_widget_cleanui-2", "search-2", "media_image-2", "woocommerce_layered_nav_filters-2"];
    if(!in_array($id, $disable_widgets)) {
        $params[0]['before_widget'] = preg_replace('/class="/', 'class="accordion-widget ',$params[0]['before_widget'], 1);
        $params[0]['after_title'] .= '<div data-widget-id="' . $id . '" class="wc-acc-body"><div class="wc-acc-body-container">';
        $params[0]['after_widget'] = '</div></div>' . $params[0]['after_widget'];
    }

    return $params;
}, 10, 1);

add_action('wp_footer', function () { ?>
    <script>
        var elWidgetArea = document.querySelector('aside#secondary[class="widget-area"]');
        if(elWidgetArea) {
            elWidgetArea.querySelectorAll('.widget-title').forEach(function(elTitle) {
                elTitle.addEventListener('click', function(e) {
                    var elAccordionBody = elTitle.closest('.widget')?.querySelector('.wc-acc-body');
                    if(elAccordionBody) {
                        var isOpen = elAccordionBody.offsetHeight ? true: false;
                        if(isOpen) {
                            elAccordionBody.style.height = '0px';
                            elTitle.class.remove('open-acc');
                        } else {
                            elAccordionBody.style.height = (elAccordionBody.querySelector('.wc-acc-body-container')?.offsetHeight || 0) + 'px';
                            elTitle.class.add('open-acc');
                        }
                    }
                })
            })
        }
    </script>
<?php });