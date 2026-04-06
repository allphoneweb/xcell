'use strict';

document.addEventListener('DOMContentLoaded', function () {
    const menu = document.querySelector('header.main-header .header-bottom-blocks .categories ul.menu');
    const items = menu.querySelectorAll(':scope > li');

    let closeTimeout = null;

    items.forEach(li => {
        const submenu = li.querySelector('.sub-menu');
        if (!submenu) return;

        li.addEventListener('mouseenter', () => {
            clearTimeout(closeTimeout);
            closeAll();
            menu.classList.add('locked');   // 🔒 נועל מעבר
            li.classList.add('is-open');
        });

        li.addEventListener('mouseleave', () => {
            closeTimeout = setTimeout(() => {
                li.classList.remove('is-open');
                menu.classList.remove('locked');
            }, 200);
        });

        submenu.addEventListener('mouseenter', () => {
            clearTimeout(closeTimeout);
            li.classList.add('is-open');
        });

        submenu.addEventListener('mouseleave', () => {
            closeTimeout = setTimeout(() => {
                li.classList.remove('is-open');
                menu.classList.remove('locked');
            }, 200);
        });
    });

    function closeAll() {
        items.forEach(li => li.classList.remove('is-open'));
    }
});


// document.addEventListener('DOMContentLoaded', function () {
//     const menuItems = document.querySelectorAll('header.main-header .header-bottom-blocks .categories ul.menu > li');

//     let closeTimeout = null;

//     menuItems.forEach(li => {
//         const submenu = li.querySelector('.sub-menu');
//         if (!submenu) return;

//         li.addEventListener('mouseenter', () => {
//             clearTimeout(closeTimeout);
//             closeAll();
//             li.classList.add('is-open');
//         });

//         li.addEventListener('mouseleave', () => {
//             closeTimeout = setTimeout(() => {
//                 li.classList.remove('is-open');
//             }, 200);
//         });

//         submenu.addEventListener('mouseenter', () => {
//             clearTimeout(closeTimeout);
//             li.classList.add('is-open');
//         });

//         submenu.addEventListener('mouseleave', () => {
//             closeTimeout = setTimeout(() => {
//                 li.classList.remove('is-open');
//             }, 200);
//         });
//     });

//     function closeAll() {
//         menuItems.forEach(item => item.classList.remove('is-open'));
//     }
// });