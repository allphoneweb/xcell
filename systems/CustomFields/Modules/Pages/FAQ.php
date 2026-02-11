<?php

function FAQFields($post) { ?>
    <div class="tab">
        <button class="tablinks active" onclick="openTab(event, 'faq')">שאלות תשובות</button>
    </div>
    <div class="tabs-content-container">
        <div id="faq" class="tabcontent" style="display: block;">
            <div class="custom-reapeater">
                <div><label for="">שאלות תשובות</label></div>
                <table class="custom-reapter-table faq-table">
                    <tbody>
                        <?php $faq_items = GetFAQItems($post->ID); ?>
                        <?php if($faq_items) {
                            foreach($faq_items as $idx => $item) {
                                echo GetSingleFAQRow($idx, $item);
                            } 
                        } ?>
                    </tbody>
                </table>
                <div>
                    <a class="add-gift-button button-primary" onclick="AddNewRepeaterRow(this, 'GetSingleFAQRow')">הוספת שורה חדשה</a>
                </div>
            </div>
        </div>
    </div>
<?php }

function SaveFAQFields($post_id) {
    if(isset($_POST['faq_items'])) {
        foreach ($_POST['faq_items'] as $idx => $faq_item) {
            foreach ($faq_item['answers'] as $subidx => $answer) {
                $_POST['faq_items'][$idx]['answers'][$subidx]['answer'] = str_replace(array("\r\n", "\r", "\n"), "<br>", $answer['answer']);
            }
        }
        update_post_meta($post_id, 'faq_items', json_encode($_POST['faq_items'], JSON_UNESCAPED_UNICODE));
    } else {
        delete_post_meta($post_id, 'faq_items');
    }
}

function GetFAQItems($sale_page_id = NULL) {
	$sale_page_id = ($sale_page_id)? $sale_page_id: 1414;
	$gifts = get_post_meta($sale_page_id, 'faq_items', true);
    return ($gifts)? json_decode($gifts): array();
}

function GetSingleFAQRow($idx, $item = NULL) {
    $textHTML = '';
    $title = ($item)? $item->title: '';
    $answers = ($item)? $item->answers: array();
    $title_name = "faq_items[{$idx}][title]";
    $textHTML .= '<tr class="single-repeater-item" data-idx="' . $idx . '">';
        $textHTML .= '<td class="row-id"x"><span>' . ($idx + 1) . '</span></td>';
        $textHTML .= '<td class="row-item">';
            $textHTML .= '<div>';
                $textHTML .= '<div><label for="' . $title_name . '">כותרת</label></div>';
                $textHTML .= '<div><input type="text" id="' . $title_name . '" name="' . $title_name . '" value="' . $title . '"></div>';
            $textHTML .= '</div>';
            $textHTML .= '<div class="choosing_products_container custom-subreapters-list">';
                foreach($answers as $subidx => $choosen) {
                    $textHTML .= GetSingleFAQItemRow($idx, $subidx, $choosen);
                }
            $textHTML .= '</div>';
            $textHTML .= '<div><a class="add-category-reward-button button-primary" onclick="AddNewSubRepeaterRow(this, `GetSingleFAQItemRow`)">הוסף שאלה/תשובה</a></div>';
        $textHTML .= '</td>';
        $textHTML .= '<td class="row-action">' . GetRepeaterActionsBtns() . '</td>';
    $textHTML .= '</tr>';
    return $textHTML;
}

function GetSingleFAQItemRow($idx, $subidx, $item = NULL) {
    $textHTML = '';
    $question = ($item)? $item->question: '';
    $answer = ($item)? $item->answer: '';
    $question_name = "faq_items[{$idx}][answers][{$subidx}][question]";
    $answer_name = "faq_items[{$idx}][answers][{$subidx}][answer]";
    $textHTML .= '<div class="option_choosing_product single-subrepeater-item" data-idx="' . $idx . '" data-subidx="' . $subidx . '">';
        $textHTML .= '<div>';
            $textHTML .= '<div><label for="' . $question_name . '">שאלה</label></div>';
            $textHTML .= '<div><input type="text" id="' . $question_name . '" name="' . $question_name . '" value="' . $question . '"></div>';
        $textHTML .= '</div>';
        $textHTML .= '<div>';
            $textHTML .= '<div><label for="' . $answer_name . '">תשובה</label></div>';
            $textHTML .= '<div><textarea wrap="soft" style="min-height: 150px;" id="' . $answer_name . '" name="' . $answer_name . '">' . $answer . '</textarea></div>';
        $textHTML .= '</div>';
    $textHTML .= '</div>';
    return $textHTML;
}