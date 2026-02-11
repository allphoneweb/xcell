<?php 

function ContactUsFields($post) {
    $contact_us_options = GetContactUsOptions($post->ID); ?>
    <div class="custom-reapeater">
        <div><label for="">דרכי יצירת קשר</label></div>
        <table class="custom-reapter-table contact-us-options-table">
            <tbody>
                <?php if($contact_us_options) {
                    foreach($contact_us_options as $idx => $item) {
                        echo GetSingleContactUsRow($idx, $item);
                    } 
                } ?>
            </tbody>
        </table>
        <div>
            <a class="add-contact-us-option-button button-primary" onclick="AddNewRepeaterRow(this, 'GetSingleContactUsRow')">הוספת שורה חדשה</a>
        </div>
    </div>
<?php }

function GetSingleContactUsRow($idx, $item = NULL) {
    $icon = ($item)? (int)$item->icon: NULL;
    $text = ($item)? $item->text: '';
    $url = ($item)? $item->url: '';
    $textHTML = '';
    $textHTML .= '<tr class="single-repeater-item">';
        $textHTML .= '<td class="row-id"x"><span>' . ($idx + 1) . '</span></td>';
        $textHTML .= '<td class="row-item">';
            $textHTML .= '<div>';
                $textHTML .= '<div><label for="contact_us_options[' . $idx . '][icon]">אייקון</label></div>';
                $textHTML .= '<div>';        
                    $textHTML .= '<input type="hidden" class="contact_us_options_icon" name="contact_us_options[' . $idx . '][icon]" id="contact_us_options[' . $idx . '][icon]" value="' . $icon . '">';
                    $textHTML .= '<span class="contact_us_options_icon_res">';
                        if($icon) $textHTML .= '<img class="true_pre_image" src="' . wp_get_attachment_url($icon) .'" />';
                    $textHTML .= '</span>';
                    if(!$icon) $textHTML .= '<a href="#" class="button insert-contact-us-icon">הוסף אייקון</a>';
                        
                $textHTML .= '</div>';
            $textHTML .= '</div>';
            $textHTML .= '<div>';
                $textHTML .= '<div><label for="contact_us_options[' . $idx . '][text]">טקסט</label></div>';
                $textHTML .= '<div><input type="text" id="contact_us_options[' . $idx . '][text]" name="contact_us_options[' . $idx . '][text]" value="' . $text . '"></div>';
            $textHTML .= '</div>';
            $textHTML .= '<div>';
                $textHTML .= '<div><label for="contact_us_options[' . $idx . '][url]">כתובת URL</label></div>';
                $textHTML .= '<div><input type="text" id="contact_us_options[' . $idx . '][url]" name="contact_us_options[' . $idx . '][url]" value="' . $url . '"></div>';
            $textHTML .= '</div>';
        $textHTML .= '</td>';
        $textHTML .= '<td class="row-action">' . GetRepeaterActionsBtns() . '</td>';
    $textHTML .= '</tr>';
    return $textHTML;
}

function SaveContactUsFields($post_id) {
    if(isset($_POST['contact_us_options'])) {
        update_post_meta($post_id, 'contact_us_options', json_encode($_POST['contact_us_options'], JSON_UNESCAPED_UNICODE));
    } else {
        delete_post_meta($post_id, 'contact_us_options');
    }
}

function GetContactUsOptions($page_id = NULL) {
	$page_id = ($page_id)? $page_id: 1409;
	$contact_us_options = get_post_meta($page_id, 'contact_us_options', true);
    return ($contact_us_options)? json_decode($contact_us_options): array();
}

function unicodeString($str, $encoding=null) {
    if (is_null($encoding)) $encoding = ini_get('mbstring.internal_encoding');
    return preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/u', create_function('$match', 'return mb_convert_encoding(pack("H*", $match[1]), '.var_export($encoding, true).', "UTF-16BE");'), $str);
}