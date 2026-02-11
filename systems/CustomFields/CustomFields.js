'use strict';
var ADMIN_AJAX_URL =  location.origin + '/wp-admin/admin-ajax.php';
var isProductsDropdownClicked = false;

(function() { InitCustomFields(); })();

function InitCustomFields() {
    console.log('Init Custom Field');
    InitContactUsOptions();
    InitCustomFieldImageUploader();
    InitSelectAndPreview();
    InitDragAndDrop();
    InitCustomFieldsTextAreas();
}

function openTab(evt, TabName) {
    evt.preventDefault(false);
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }

    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    document.getElementById(TabName).style.display = "block";
    evt.currentTarget.className += " active";
}

function openSubTab(evt, TabName) {
    evt.preventDefault(false);
    var i, subtabcontent, subtablinks;
    subtabcontent = document.getElementsByClassName("subtabcontent");
    for (i = 0; i < subtabcontent.length; i++) {
        subtabcontent[i].style.display = "none";
    }

    subtablinks = document.getElementsByClassName("subtablinks");
    for (i = 0; i < subtablinks.length; i++) {
        subtablinks[i].className = subtablinks[i].className.replace(" active", "");
    }

    document.getElementById(TabName).style.display = "block";
    evt.currentTarget.className += " active";
}

function AddSelectedProduct(option) {
    var elSelectAndPreview = GetCurrentSelectAndPreviewContainer(option);
    if(elSelectAndPreview) {
        var isMulltiSelect = elSelectAndPreview.classList.contains('multi');
        var product_id = +option.getAttribute('data-product-id');
        var elHiddenInputForValues = elSelectAndPreview.querySelector('input.hidden-input-for-values');
        var elSelectedProducts = elSelectAndPreview.querySelector('ul.selected-products');
        var elSearchProductsInDropDown = elSelectAndPreview.querySelector('input.search-products-in-dropdown');
        if(product_id && elHiddenInputForValues && elSelectedProducts && elSearchProductsInDropDown) {
            if(isMulltiSelect) {
                var currentSelectedProducts = JSON.parse(elHiddenInputForValues.value);
                currentSelectedProducts.push(product_id);
                elHiddenInputForValues.value = JSON.stringify(currentSelectedProducts);
                option.setAttribute('data-selected', 'true');
                elSelectedProducts.innerHTML += '<li data-product-id="' + product_id + '"><span onclick="RemoveSelectedProduct(this)">x</span>' + option.innerText + '</li>';
            } else {
                elHiddenInputForValues.value = product_id;
                option.setAttribute('data-selected', 'true');
                elSelectedProducts.innerHTML = '<li data-product-id="' + product_id + '"><span onclick="RemoveSelectedProduct(this)">x</span>' + option.innerText + '</li>';
            }
            setTimeout(function() {
                elSearchProductsInDropDown.value = '';
            }, 150);
        }
    }
}

function RemoveSelectedProduct(btn) {
    var li = btn.parentElement;
    var elSelectAndPreview = GetCurrentSelectAndPreviewContainer(li);
    if(elSelectAndPreview) {
        var product_id = +li.getAttribute('data-product-id');
        var elHiddenInputForValues = elSelectAndPreview.querySelector('input.hidden-input-for-values');
        var elSelectedProducts = elSelectAndPreview.querySelector('ul.selected-products');
        if(product_id && elHiddenInputForValues && elSelectedProducts) {
            var currentSelectedProducts = JSON.parse(elHiddenInputForValues.value);
            var idx = currentSelectedProducts.findIndex(function(id) { return id === product_id });
            if(idx !== -1) {
                delete currentSelectedProducts[idx];
                currentSelectedProducts = currentSelectedProducts.filter(function(item) { return item });
                elHiddenInputForValues.value = JSON.stringify(currentSelectedProducts);
                elSelectedProducts.removeChild(li);
            }
        }
    }
}

function GetCurrentSelectAndPreviewContainer(item) {
    var elItem = item;
    while(!elItem.classList.toString().includes('select-and-preview-container')) {
        elItem = elItem.parentNode;
    }

    return elItem;
}

function AddNewRepeaterRow(btn, functionName) {
    var elCustomReapterTable = btn.parentNode.parentNode.querySelector('table.custom-reapter-table');
    if(elCustomReapterTable) {
        var idx = elCustomReapterTable.querySelectorAll('tbody > tr').length;
        jQuery.ajax({
            url: ADMIN_AJAX_URL,
            type: 'POST',
            data: {
                'action': 'get_new_custom_reapter_row',
                'idx': idx,
                'functionName': functionName,
            },
            success: function(textHTML) {
                jQuery.parseHTML(textHTML).forEach(function(el) { elCustomReapterTable.querySelector('tbody').append(el); });
                InitCustomFields();
            }
        });
    }
}

function AddNewSubRepeaterRow(btn, functionName) {
    var elCustomReapterParent = btn.parentNode.parentNode.querySelector('.custom-subreapters-list');
    if(elCustomReapterParent) {
        var idx = btn.parentNode.parentNode.parentNode.parentNode.parentNode.querySelectorAll('tbody > tr').length - 1;
        var subidx = elCustomReapterParent.children.length - 1;
        jQuery.ajax({
            url: ADMIN_AJAX_URL,
            type: 'POST',
            data: {
                'action': 'get_new_custom_reapter_sub_row',
                'idx': idx,
                'subidx': subidx,
                'functionName': functionName,
            },
            success: function(textHTML) {
                jQuery.parseHTML(textHTML).forEach(function(el) { elCustomReapterParent.append(el); });
                InitCustomFields();
            }
        });
    }
}

function removeThisRow(btn) {
    var element = btn.parentElement.parentElement.parentElement;
    element.parentElement.removeChild(element);
}

function UpThisRow(btn, event) {
    event.preventDefault(false);
    var element = btn.parentElement.parentElement.parentElement;
    if(element.previousElementSibling) element.parentNode.insertBefore(element, element.previousElementSibling);
}

function DownThisRow(btn, event) {
    event.preventDefault(false);
    var element = btn.parentElement.parentElement.parentElement;
    if(element.nextElementSibling) element.parentNode.insertBefore(element.nextElementSibling, element);
}

function InitContactUsOptions() {
    jQuery(function($) {
        $('body').on('click', '.insert-contact-us-icon', function(e) {
            e.preventDefault();
            var button = $(this);
            var contact_us_icon_uploader = wp.media({
                title: 'אייקון',
                button: { text: 'הצמד אייקון' },
                multiple: false 
            }).on('select', function() {
                var attachments = contact_us_icon_uploader.state().get('selection');
                attachments.forEach(function(attachment) {
                    var attachment_id = attachment['id'];
                    console.log(attachment)
                    $(button).parent().find('.contact_us_options_icon_res').append('<img class="true_pre_image" src="' + attachment.attributes.url + '" />');
                    $(button).parent().find('.contact_us_options_icon').val(attachment_id);
                });
                $(button).hide();
            }).open();
        });
    });
}

function InitCustomFieldImageUploader() {
    document.querySelectorAll('.custom-field-image-uploader').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault(false);
            var custom_field_img_uploader = wp.media({
                title: 'העלאת תמונה',
                button: { text: 'הצמד תמונה' },
                multiple: false 
            }).on('select', function() {
                var attachments = custom_field_img_uploader.state().get('selection');
                attachments.forEach(function(attachment) {
                    var item = button.parentElement.parentElement;
                    item.querySelector('img.custom-field-image').setAttribute('src', attachment.attributes.url);
                    item.querySelector('input[type="hidden"]').value = attachment['id'];
                    item.classList.add('has-img-id');
                });
            }).open();
        })
    });

    document.querySelectorAll('.custom-field-image-uploader-cancel').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault(false);
            var item = button.parentElement.parentElement.parentElement;
            item.querySelector('img.custom-field-image').setAttribute('src', '');
            item.querySelector('input[type="hidden"]').value = '';
            item.classList.remove('has-img-id');
        })
    });
}

function InitSelectAndPreview() {
    var selectAndPreviewContainers = document.querySelectorAll('.select-and-preview-container');
    if(selectAndPreviewContainers) {
        selectAndPreviewContainers.forEach(function(elSelectAndPreview) {
            var elHiddenInputForValues = elSelectAndPreview.querySelector('input.hidden-input-for-values')
            var elSearchProductsInDropDown = elSelectAndPreview.querySelector('input.search-products-in-dropdown');
            var elSelectedProducts = elSelectAndPreview.querySelector('ul.selected-products');
            if(elSearchProductsInDropDown && elHiddenInputForValues && elSelectedProducts) {
                var elProductsDropdown = elSearchProductsInDropDown.parentElement.parentElement.querySelector('.products-dropdown');
                if(elProductsDropdown) {
                    var elProductsDropdownOptions = elProductsDropdown.querySelectorAll('.single-dropdown-option');
                    elSearchProductsInDropDown.addEventListener('input', function(e) {
                        if(elSearchProductsInDropDown.value.length > 2) {
                            elProductsDropdownOptions.forEach(function(item) {
                                item.style.display = (item.innerText.toLowerCase().includes(elSearchProductsInDropDown.value.toLowerCase()))? 'flex': 'none';
                            })
                            elProductsDropdown.style.display = 'block';
                        } else {
                            elProductsDropdown.style.display = 'none';
                        }
                    });

                    elSelectAndPreview.addEventListener("focusout", function(e) {
                        setTimeout(function() {
                            elProductsDropdown.style.display = 'none';
                        }, 250)
                    });

                    elProductsDropdown.addEventListener("focusout", function(e) {
                        elProductsDropdown.style.display = 'none';
                    });

                    elSearchProductsInDropDown.addEventListener("focus", function(e) {
                        if(elSearchProductsInDropDown.value.length > 2) {
                            elProductsDropdown.style.display = 'block';
                        }
                    });
                }
            }
        })
    }
}

function InitCustomFieldsTextAreas() {
    var elCustomFieldsTextAres = document.querySelectorAll('.custom-reapeater textarea');
    if(elCustomFieldsTextAres) {
        elCustomFieldsTextAres.forEach(function(textarea) {
            textarea.value = textarea.value.replace(/<br>/g, '\n');
        })
    }
}