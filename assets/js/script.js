'use strict';
// console.log('Script.jd Losded!');
var MAX_MOBILE_SIZE = 768;
var IS_MOBILE = (window.innerWidth > MAX_MOBILE_SIZE)? false: true;
var IS_MINI_CART_NEED_UPDATE = true;
var ADMIN_AJAX_URL = location.origin + '/wp-admin/admin-ajax.php';
var timeout, search_timeout;

(function() {
    document.addEventListener("DOMContentLoaded", function () {
        const elLoginForm = document.getElementById("loginform");
        if (elLoginForm) {
            elLoginForm.addEventListener("submit", function (e) {
                e.preventDefault();
    
                const data = new FormData(elLoginForm);
                data.append("action", "ajax_login");
                data.append("login_nonce", LoginData.nonce);

                fetch(LoginData.ajax_url, {
                    method: "POST",
                    body: data
                })
                .then(res => res.json())
                .then(res => {
                    if (!res.success) {
                        document.getElementById("login-response").innerHTML =
                            `<div class="error">${res.data.message}</div>`;
                        return;
                    }

                    document.getElementById("login-response").innerHTML =
                        `<div class="success">${res.data.message}</div>`;

                    setTimeout(() => {
                        document.getElementById("login-response").innerHTML = '<div style="color: #4fff3f;">התחברת בהצלחה</div>';
                        window.location.href = res.data.redirect;
                    }, 800);
                })
                .catch(() => {
                    document.getElementById("login-response").innerHTML =
                        `<div class="error">שגיאה בלתי צפויה</div>`;
                });
    
                // fetch(LoginData.ajax_url, {
                //     method: "POST",
                //     body: data
                // })
                // // .then((res) => res.text())
                // .then((response) => {
                //     // console.log('Success');
                //     console.log(response);
                //     if(response.status === 400) {
                //         document.getElementById("login-response").innerHTML = '<div style="color: #ff3f3f;">לא ניתן לבצע התחברות כעת, בדוק אם המשתמש שלך מחובר, אם לא נסה שנית בעוד כמה רגעים ...</div>';
                //         return;
                //     }
    
                //     if (response.ok) {
                //         document.getElementById("login-response").innerHTML = '<div style="color: #4fff3f;">התחברת בהצלחה</div>';
                //         setTimeout(() => location.reload(), 1000);
                //     }
                // })
                // .catch((err) => {
                //     document.getElementById("login-response").innerHTML = '<div style="color: #ff3f3f;">שגיאה בלתי צפוייה, רענן את הדף ונסה שוב</div>';
                // });
            });
        }

        var elHeader = document.querySelector('header.main-header');
        if(elHeader) {
            document.documentElement.style.setProperty('--header-height', `${elHeader.offsetHeight}px`);
        }

        var elHasChildrenMenuItems = document.querySelectorAll('header.main-header .mobile-menu .categories ul.menu > li > a');
        if(elHasChildrenMenuItems) {
            elHasChildrenMenuItems.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if(!IS_MOBILE) return;
                    var parentItem = link.parentElement;
                    var subMenu = parentItem.querySelector('.sub-menu');
                    if (subMenu) {
                        e.preventDefault();
                        subMenu.setAttribute('data-title', link.innerText);
                        parentItem.classList.add('open');
                        console.log(parentItem);
                        subMenu.addEventListener('click', function(evt) {
                            // if(evt.srcElement.classList.contains('sub-menu')) {
                            if(evt.currentTarget === subMenu) {
                                subMenu.parentElement.classList.remove('open');
                            }
                        })
                    } else {
                        window.location.href = link.href;
                    }
                });
            });
        }

        var elFooterLinksItems = document.querySelectorAll('footer .footer-top .footer-links-container .item');
        if(elFooterLinksItems) {
            elFooterLinksItems.forEach(function(item) {
                var itemTitle = item.querySelector('h3.footer-item-title');
                if(itemTitle) {
                    itemTitle.addEventListener('click', function(e) {
                        e.preventDefault();
                        if(!IS_MOBILE) return;
                        item.classList.toggle('open');
                        var elItemLinksContainer = item.querySelector('.item-links-container');
                        if(elItemLinksContainer) {
                            if(!item.classList.contains('open')) {
                                elItemLinksContainer.style.height = '0px';
                            } else {
                                elItemLinksContainer.style.height = elItemLinksContainer.querySelector('ul.footer-links').offsetHeight + 'px';
                            }
                        }
                    })
                }
            });
        }
    });
})();

jQuery('section.categories .owl-carousel').owlCarousel({
    rtl: true,
    items: 3,
    loop: false,
    nav: true,
    dots: false,
    margin: 20,
    responsive : {
        768: {
            items: 6,
        }
    }
});

updateVH();
window.addEventListener('resize', updateVH);

jQuery(function($) {
    $(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
        var elCustomMiniCart = document.querySelector('.custom-mini-cart');
        if(elCustomMiniCart) {
            var isMiniCartOpen = (elCustomMiniCart.classList.contains('open'))? true: false;
            if(!isMiniCartOpen) {
                IS_MINI_CART_NEED_UPDATE = true;
                toggleCustomMiniCart();
            }
        }
    });
});

function toggleFixedMenu() {
    var elHeader = document.querySelector('header.main-header');
    if(elHeader) {
        var elMobileMenu = elHeader.querySelector('.mobile-menu');
        var elMenuHamburger = elHeader.querySelector('.hamburger');
        if(elMenuHamburger) elMenuHamburger.classList.toggle("is-active");
        if(elMobileMenu) elMobileMenu.classList.toggle("open");
        toggleWebsiteScrolling();
    }
}

function UpdateMyCartItem(item) {
    if (timeout !== undefined) clearTimeout(timeout);
    var customData = createDataToVariationProduct(item);
    // console.log(customData);
    var variationDataQty = item.getAttribute('data-qty-' + customData.variation_id);
    if(+customData.qty < 0) return;
    if(customData.variation_id && customData.qty === variationDataQty) return;
    timeout = setTimeout(function() {
        jQuery.ajax({
            type: 'POST',
            dataType: 'json',
            url: ADMIN_AJAX_URL,
            data: customData,
            beforeSend: function() {
                ChangeQtyBtnsStatus('dis');
            }, success: function(price) {
                ReadyMiniCartBeforeUpdate();
                var elCustomMiniCart = document.querySelector('.custom-mini-cart');
                if(elCustomMiniCart) {
                    var isMiniCartOpen = (elCustomMiniCart.classList.contains('open'))? true: false;
                    if(!isMiniCartOpen) {
                        toggleCustomMiniCart();
                    }
                }

                ChangeQtyBtnsStatus('act');
                if (customData.variation_id) item.setAttribute("data-qty-" + customData.variation_id, customData.qty);

                var elQuantity = item.closest('.quantity');
                if(elQuantity) {
                    var elSuccessCheckMark = elQuantity.querySelector('.success-checkmark');
                    if(elSuccessCheckMark) {
                        elQuantity.querySelectorAll('a[role="button"]').forEach(function(btn) {
                            btn.style.opacity = 0;
                        });

                        setTimeout(function() {
                            elSuccessCheckMark.style.display = 'block';
                        }, 0);

                        setTimeout(function() {
                            elQuantity.querySelectorAll('a[role="button"]').forEach(function(btn) {
                                btn.style.opacity = 1;
                            });
                        }, 1000);

                        setTimeout(function() {
                            elSuccessCheckMark.style.display = 'none';
                        }, 2000);
                    }
                }

                if(is_cart_page()) UpdateCartItems();
                else if(is_checkout_page()) jQuery('body').trigger('update_checkout');
            }, error: function(err) {
                ChangeQtyBtnsStatus('act');
                item.value = 0;
            }
        });
    }, 500);
}

function createDataToVariationProduct(item) {
    var myData = {};
    myData.action = 'custom_add_item_to_cart';
    if(is_cart_page() || document.querySelector('header.main-header .custom-mini-cart.open')) {
        var variation_id = item.getAttribute('data-vaiation-id');
        myData.product_id = item.getAttribute('data-product-id');
        if(variation_id) myData.variation_id = variation_id;
    } else {
        if (item.getAttribute('data-product-type') === 'simple') {
            myData.product_id = item.getAttribute('data-product-id');
        } else {
            var elAddToCartInput = item.parentNode.parentNode.parentNode.querySelector('input[name="add-to-cart"]');
            if(elAddToCartInput) {
                myData.product_id = elAddToCartInput.value;
                var elAddToCartVaritationID = item.parentNode.parentNode.parentNode.querySelector('input[name="variation_id"]');
                if (elAddToCartVaritationID) {
                    myData.variation_id = elAddToCartVaritationID.value;
                }
            }
        }
    }

    var max = +item.getAttribute('max');
    if (max && item.value > max) item.value = max;
    myData.qty = item.value;
    return myData;
}

function ChangeQtyBtnsStatus(event, elProductsQtyInputs = null) {
    var elProductsQtyInputs = (elProductsQtyInputs)? elProductsQtyInputs: document.querySelectorAll('.product .quantity input.qty');
    if (elProductsQtyInputs) {
        elProductsQtyInputs.forEach(function(item) {
            var elQtyBtns = item.parentNode.querySelectorAll('a[role="button"]');
            if(elQtyBtns) {
                elQtyBtns.forEach(function(btn) {
                    switch(event) {
                        case 'dis': 
                            btn.setAttribute('disable', true);
                            break;
                        default:
                            btn.setAttribute('disable', false);
                            break;
                    }
                })
            }
        })
    }
}

function changeProductQty(aBtn) {
    var elProductsQtyInput = aBtn.parentElement.querySelector('input.qty');
    if(elProductsQtyInput) {
        var currentQty = +elProductsQtyInput.value;
        var isPlusInput = aBtn.classList.contains('custom-quantity-plus')? true: false;
        var min = +elProductsQtyInput.getAttribute('min') || 0;
        var newValue = (isPlusInput)? currentQty + 1: ((currentQty > min)? currentQty - 1: currentQty);
        elProductsQtyInput.value = newValue;
        elProductsQtyInput.setAttribute('value', newValue);
        if(+elProductsQtyInput.value !== currentQty) {
            elProductsQtyInput.dispatchEvent(new Event('change'));
            if(is_cart_page()) UpdateCartItems();
            else if(is_checkout_page()) jQuery('body').trigger('update_checkout');

            if(+elProductsQtyInput.value === 0) {
                var elLoppAddToCartContainer = aBtn.closest('.loop-add-to-cart-container');
                if(elLoppAddToCartContainer && elLoppAddToCartContainer.classList.contains('in-cart')) {
                    var elAddToCartBtn =  elLoppAddToCartContainer.querySelector('a.ajax_add_to_cart');
                    if(elAddToCartBtn) {
                        elLoppAddToCartContainer.classList.remove('in-cart');
                        elAddToCartBtn.style.display = 'flex';
                    }
                }
            }
        }
    }
}

function toggleCustomMiniCart() {
    if(is_cart_page() || is_checkout_page()) return;
    var elCustomMiniCart = document.querySelector('.custom-mini-cart');
    if(elCustomMiniCart) {
        if(!elCustomMiniCart.classList.contains('open') && IS_MINI_CART_NEED_UPDATE) GetCartItems(elCustomMiniCart);
        elCustomMiniCart.classList.toggle('open');
        toggleWebsiteScrolling();
    }
}

function toggleHeaderSearchForm() {
    var elHeaderSearch = document.querySelector('.header-search');
    if(elHeaderSearch) {
        var isOpen = elHeaderSearch.classList.contains('open');
        if(isOpen) {
            // Close search
            elHeaderSearch.classList.remove('open');
            elHeaderSearch.style.height = '0';
        } else {
            // Open search
            elHeaderSearch.classList.add('open');
            var elSearchForm = elHeaderSearch.querySelector('.search_form');
            if(elSearchForm) {
                elSearchForm.focus();
                elHeaderSearch.style.height = elSearchForm.offsetHeight + 'px';
            } else {
                elHeaderSearch.style.height = 'auto';
            }
        }
    }
}

function toggleCustomLoginPopup() {
    var elCustomLoginPopup = document.querySelector('.custom-login-popup');
    if(elCustomLoginPopup) {        
        elCustomLoginPopup.classList.toggle('open');
        toggleWebsiteScrolling();
    }
}

function toggleWebsiteScrolling() {
    if(document.documentElement.classList.contains('lock-scrolling')) {
        document.documentElement.style.removeProperty('overflow');
        document.documentElement.style.removeProperty('padding-right');
        document.documentElement.classList.remove('lock-scrolling');
    } else {
        document.documentElement.style.setProperty('overflow', 'hidden');
        document.documentElement.style.setProperty('padding-right', getScrollbarWidth() + 'px');
        document.documentElement.classList.add('lock-scrolling');
    }
}

function getScrollbarWidth() {
    var div = document.createElement('div');
    div.style.visibility = 'hidden';
    div.style.width = '100px';
    div.style.height = '100px';
    div.style.overflow = 'scroll';
    document.body.appendChild(div);
    var scrollbarWidth = div.offsetWidth - div.clientWidth;
    document.body.removeChild(div);
    return scrollbarWidth;
}

function updateVH() {
    var vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`); // שמור כמשתנה CSS

    var elHeaderBottomBlocks = document.querySelector('header.main-header .header-bottom-blocks');
    if(elHeaderBottomBlocks) {
        elHeaderBottomBlocks.setAttribute('data-height', innerHeight + 'px');
    }

    var elCustomMiniCart = document.querySelector('.custom-mini-cart');
    if(elCustomMiniCart) {
        elCustomMiniCart.style.height = innerHeight + 'px';
    }
}

function is_cart_page() {
    return ((location.pathname.replaceAll('/', '') === 'cart') && document.body.classList.contains('woocommerce-cart'));
}

function is_checkout_page() {
    return ((location.pathname.replaceAll('/', '') === 'checkout') && document.body.classList.contains('woocommerce-checkout'));
}

function UpdateCartItems() {
    var elUpdateCartBtn = document.querySelector('button[name="update_cart"]');
    if(elUpdateCartBtn) {
        elUpdateCartBtn.disabled = false;
        elUpdateCartBtn.click();
    }
}

function DeleteCartItems(btn, event = NULL) {
    if(event) event.preventDefault();
    var cart_item_key = btn.getAttribute('data-cart-key');
    if (!cart_item_key && !confirm('האם ברצונך למחוק את כל המוצרים מהעגלה ?')) return;
    jQuery.ajax({
        type: 'POST',
        dataType: 'json',
        url: ADMIN_AJAX_URL,
        data: {
            action: 'clear_cart',
            'cart_item_key': ((cart_item_key)? cart_item_key: null),
        },
        success: function(price) {
            if(is_checkout_page()) {
                jQuery('body').trigger('update_checkout');
            } else {
                if(cart_item_key) {
                    var elMiniCartItem = btn.closest('.cart_item');
                    if(elMiniCartItem) {
                        elMiniCartItem.classList.add('deleted');
                        setTimeout(function() {
                            elMiniCartItem.parentElement.removeChild(elMiniCartItem);
                        }, 300);
                    }
                } else {
                    toggleCustomMiniCart();
                    setTimeout(function() {
                        ReadyMiniCartBeforeUpdate();
                    }, 500);
                }
            }
        }, error: function(err) {
            console.log(err);
        }
    });
}

function ReadyMiniCartBeforeUpdate() {
    var elCustomMiniCart = document.querySelector('.custom-mini-cart');
    if(elCustomMiniCart) {
        if(elCustomMiniCart.classList.contains('open')) return;
        IS_MINI_CART_NEED_UPDATE = true;
        var elCustomMiniCartLoader = elCustomMiniCart.querySelector('.mini-cart-body .mini-cart-body-loader');
        var elCustomMiniCartItems = elCustomMiniCart.querySelector('.mini-cart-body .mini-cart-body-items');
        if(elCustomMiniCartLoader) elCustomMiniCartLoader.style.display = 'block';
        if(elCustomMiniCartItems) elCustomMiniCartItems.innerHTML = '';
    }
}

function GetCartItems(elCustomMiniCart) {
    console.log('Get Cart Items')
    jQuery.ajax({
        type: 'POST',
        dataType: 'json',
        url: ADMIN_AJAX_URL,
        data: {
            'action': 'get_mini_cart_items'
        },
        success: function(data) {
            console.log(data);
            IS_MINI_CART_NEED_UPDATE = false;
            setTimeout(function() {
                var elCustomMiniCartLoader = elCustomMiniCart.querySelector('.mini-cart-body .mini-cart-body-loader');
                var elCustomMiniCartItems = elCustomMiniCart.querySelector('.mini-cart-body .mini-cart-body-items');
                if(elCustomMiniCartLoader) elCustomMiniCartLoader.style.display = 'none';
                if(elCustomMiniCartItems) elCustomMiniCartItems.innerHTML = GetCartItemsHTML(data);
            }, 700);
        }, error: function(err) {
            console.log(err)
        }
    });
}

function GetCartItemsHTML(cart_items) {
    var textHTML = '';
    if(!cart_items) return '<p class="cart-empty">סל הקניות שלך ריק כרגע.</p>';

    textHTML += '<div class="mini-cart-labels"><span>מוצר</span><span>כמות</span><span>מחיר ליחידה</span></div>';
    textHTML += '<ul class="cart-items-list">';
        cart_items.reverse().forEach(function(product) {
            textHTML += '<li class="cart_item">';
                textHTML += '<div class="cart-item-product-container">';
                    textHTML += '<div class="product-image"><a href="' + product.product_link + '">' + product.img + '</a></div>';
                    textHTML += '<div class="product-quantity">' + product.quantity_html + '</div>';
                    textHTML += '<div class="product-total">' + GetIsraeliCurrencyFormat(product.total_item_price / product.quantity) + '</div>';
                    textHTML += '<div class="product-name"><a href="' + product.product_link + '">' + product.name + '</a></div>';
                    textHTML += '<button class="remove-this-cart-item" data-cart-key="' + product.cart_key + '" onclick="DeleteCartItems(this, event)">הסרה</button>';
                textHTML += '</div>';
            textHTML += '</li>';
        });
    textHTML += '</ul>';

    
    return textHTML;
}

function GetIsraeliCurrencyFormat(price) {
    return new Intl.NumberFormat('he-IL', {style: 'currency', currency: 'ILS'}).format(price);
}

function OpenArchiveCartForm(btn) {
    var item = btn.closest('li.product');
    if(item) {
        var elLoppAddToCartContainer = item.querySelector('.loop-add-to-cart-container');
        if(elLoppAddToCartContainer) {
            btn.style.display = 'none';
            elLoppAddToCartContainer.classList.add('in-cart');
        }
    }
}

// פתיחה וסגירה של מסנן במובייל
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.querySelector('.mobile-filter-toggle');
    const sidebar = document.querySelector('aside#secondary');
    
    if (filterToggle && sidebar) {
        // פתיחת המסנן
        filterToggle.addEventListener('click', function() {
            sidebar.classList.add('filter-open');
            document.body.classList.add('filter-overlay');
            filterToggle.classList.add('active');
        });
        
        // סגירת המסנן בלחיצה על X
        sidebar.addEventListener('click', function(e) {
            const rect = sidebar.getBoundingClientRect();
            const closeButtonArea = {
                left: rect.left,
                right: rect.left + 50,
                top: rect.top,
                bottom: rect.top + 50
            };
            
            if (e.clientX >= closeButtonArea.left && 
                e.clientX <= closeButtonArea.right && 
                e.clientY >= closeButtonArea.top && 
                e.clientY <= closeButtonArea.bottom) {
                sidebar.classList.remove('filter-open');
                document.body.classList.remove('filter-overlay');
                filterToggle.classList.remove('active');
            }
        });
        
        // סגירת המסנן בלחיצה על ה-overlay
        document.body.addEventListener('click', function(e) {
            if (document.body.classList.contains('filter-overlay') && 
                !sidebar.contains(e.target) && 
                !filterToggle.contains(e.target)) {
                sidebar.classList.remove('filter-open');
                document.body.classList.remove('filter-overlay');
                filterToggle.classList.remove('active');
            }
        });
    }
});