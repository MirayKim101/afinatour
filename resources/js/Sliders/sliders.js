import Swiper from 'swiper';
import {Navigation, Pagination, Controller, EffectFade, Autoplay, Thumbs, EffectCoverflow} from 'swiper/modules';

Swiper.use([Navigation, Pagination, Controller, EffectFade, Autoplay, Thumbs, EffectCoverflow]);

import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';


// Слайдер для услуг
const servicesSlider = () => {
    const servicesSlider = document.querySelector('.services__slider-wrapper .swiper')
    if (!servicesSlider) return

    const servicesSlides = servicesSlider.querySelector('.swiper-slide')
    if (!servicesSlides) return

    const loopSlider = servicesSlides.length >= 4

    const swiper = new Swiper(servicesSlider, {
        slidesPerView: 3,
        loop: loopSlider,
        watchOverflow: true,
        spaceBetween: 20,
        navigation: {
            prevEl: '.services__slider-control .prev',
            nextEl: '.services__slider-control .next',
        },
        breakpoints: {
            360: {
                slidesPerView: 1
            },
            767: {
                slidesPerView: 2
            },
            1400: {
                slidesPerView: 3
            }
        }
    })


}

//Слайдер "Видов отдыха"
const recreationSlider = () => {
    const recreationSlider = document.querySelector('.recreation__slider-wrapper .swiper')
    if (!recreationSlider) return

    const recreationSlides = recreationSlider.querySelector('.swiper-slide')
    if (!recreationSlides) return

    const loopSlider = recreationSlides.length >= 4

    const swiper = new Swiper(recreationSlider, {
        slidesPerView: 4,
        loop: loopSlider,
        watchOverflow: true,
        spaceBetween: 20,
        navigation: {
            prevEl: '.recreation__slider-control .prev',
            nextEl: '.recreation__slider-control .next',
        },
        breakpoints: {
            360: {
                slidesPerView: 1
            },
            767: {
                slidesPerView: 2
            },
            992: {
                slidesPerView: 3
            },

            1400: {
                slidesPerView: 4
            }
        }
    })


}

//Слайдер в карточке услуги
const serviceSlider = () => {
    const serviceSlider = document.querySelector('.service__images .content__slider .swiper')
    if (!serviceSlider) return

    const serviceSlides = serviceSlider.querySelector('.swiper-slide')
    if (!serviceSlides) return

    const loopSlider = serviceSlides.length >= 4

    const swiper = new Swiper(serviceSlider, {
        slidesPerView: 4,
        loop: loopSlider,
        watchOverflow: true,
        spaceBetween: 20,
        navigation: {
            prevEl: '.service__images .controls__prev',
            nextEl: '.service__images .controls__next',
        },
        breakpoints: {
            360: {
                slidesPerView: 1
            },
            767: {
                slidesPerView: 2
            },
            992: {
                slidesPerView: 3
            },

            1400: {
                slidesPerView: 4
            }
        }
    })


}

servicesSlider()
recreationSlider()
serviceSlider()

