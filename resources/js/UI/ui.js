import * as isvek from "bvi";

// Пагинация списка хитов
$(document).ready(function () {
    let page = 1; // текущая страница
    let perPage = 5; // количество блоков на странице
    let totalPages = Math.ceil($('.hit-item').length / perPage); // общее количество страниц
    let totalItems = $('.hit-item').length; // общее количество блоков
    let shownItems = perPage; // количество показанных блоков

    // показать только первые 10 блоков
    $('.hit-item').slice(0, perPage).show();

    // добавить обработчик события click на кнопку "Показать еще"
    $('.hit-list__more').click(function () {
        if (page < totalPages) {
            $('.hit-item').slice(page * perPage, (page + 1) * perPage).hide();
            page++;
            $('.hit-item').slice(page * perPage - perPage, page * perPage).show();
            shownItems += perPage;
            if (shownItems >= totalItems) {
                $('.hit-list__more').hide();
            }
        }
    });
});

// Доступность (BVI)
$(function () {
    if (document.querySelector('.eye')) {
        new isvek.Bvi({
            target: '.eye',
            fontSize: 24,
            theme: 'brown',
        });
    }
});

// Cookie уведомление
document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector("#cookieee");
    if (!container) return;
    if (!document.cookie.includes("cookieee")) {
        container.classList.add("cookieee-show");
    }
    const applyButton = container.querySelector("#cookieee__apply");
    if (applyButton) {
        applyButton.addEventListener("click", function () {
            container.classList.remove("cookieee-show");
            document.cookie = "cookieee=true; max-age=2592000; path=/";
        });
    }
});

// Кнопка to Top

const scrollToTop = () => {
    const button = document.getElementById('scrollTop')

    button.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        })
    })
}

const initBackButtons = () => {

    const links = document.querySelectorAll('.to-back')

    links.forEach(link => {

        link.addEventListener('click', event => {

            event.preventDefault()

            if (window.history.length > 1) {
                window.history.back()
            } else {
                window.location.href = link.href
            }

        })

    })

}



const initReadMore = (selector) => {
    const blocks = document.querySelectorAll(selector);

    blocks.forEach((block) => {
        const caption = block.querySelector('.caption');
        const button = block.querySelector('.more');

        if (!caption || !button) return;

        const isOverflowing = caption.scrollHeight > caption.clientHeight;

        if (!isOverflowing) {
            button.style.display = 'none';
            return;
        }

        button.style.display = 'flex';

        button.addEventListener('click', () => {
            caption.classList.toggle('active');

            const isActive = caption.classList.contains('active');

            button.childNodes[0].textContent = isActive
                ? 'Скрыть'
                : 'Читать далее';
        });
    });
};

initReadMore('.recreation__show .description');
initReadMore('.service__about .info');
scrollToTop()
initBackButtons()
