@php
    use Galtsevt\LaravelStorage\App\Models\Image;
    use Modules\Services\App\Models\Service;
@endphp
<footer class="footer" style="background-image: url('{{ iblock()->getById(27)->elements[0]?->image()?->getFull() ?? asset('/images/no_image.png') }}')">
    <div class="footer__wrapper container">
        <div class="content">
            <div class="top vue_app">
                <feedback-form-component
                        personal-policy-link="{{ route('page.show', settings('personal_page', default: 1)) }}"
                        phone="{{settings('phone')}}"
                        max="{{settings('max')}}"
                        telegram="{{settings('telegram')}}"
                        email-public="{{settings('emailPublic')}}"
                >

                </feedback-form-component>
            </div>


            <div class="middle">
                <div class="middle__left">
                    <a href="{{ route('page.show', ['page' => 'about-the-company']) }}" class="middle__left-link">
                    <span class="text">
                        <span class="text__title">About us</span>
                        <span class="text__caption">in English </span>
                    </span>

                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                            <g clip-path="url(#clip0_784_19318)">
                                <path d="M7.5 18H28.5" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 27L28.5 18" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 9L28.5 18" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_784_19318">
                                    <rect width="36" height="36" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                    @php
                        $secondImage = Image::getImageByPrefix('imagesSecondSettings');
                        $secondImageUrl = ($secondImage && method_exists($secondImage, 'getFull') && $secondImage->getFull())
                            ? $secondImage->getFull()
                            : asset('images/no_image.png');
                    @endphp
                    <a href="/" class="footer__logo">
                        <img src="{{ $secondImageUrl }}" alt="Логотип">

                    </a>
                </div>

                <div class="middle__right">
                    <nav class="middle__right-nav">
                        <h3 class="title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                 fill="none">
                                <g clip-path="url(#clip0_784_19362)">
                                    <path d="M10 10V2.5" stroke="#F1F6F5" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M10 9.99984L2.5 7.9165" stroke="#F1F6F5" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 9.99984L17.5 7.9165" stroke="#F1F6F5" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M10 10L15 17.0833" stroke="#F1F6F5" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M10 10L5 17.0833" stroke="#F1F6F5" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_784_19362">
                                        <rect width="20" height="20" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                            Навигация
                        </h3>
                        <x-menu::base-menu-component code="footer" view="base-menu-component-footer" parent-css="list"/>
                    </nav>

                    <div class="middle__right-wrapper">
                        <nav class="middle__right-nav">
                            <h3 class="title">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                     fill="none">
                                    <g clip-path="url(#clip0_784_19362)">
                                        <path d="M10 10V2.5" stroke="#F1F6F5" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M10 9.99984L2.5 7.9165" stroke="#F1F6F5" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 9.99984L17.5 7.9165" stroke="#F1F6F5" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M10 10L15 17.0833" stroke="#F1F6F5" stroke-width="2"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M10 10L5 17.0833" stroke="#F1F6F5" stroke-width="2"
                                              stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_784_19362">
                                            <rect width="20" height="20" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                                Документы
                            </h3>
                            <x-menu::base-menu-component code="footer_policy" view="base-menu-component-policy"
                                                         parent-css="list"/>
                        </nav>

                        <button class="to__top" id="scrollTop">
                            <img src="{{asset('/img/to__top.png')}}" alt="">
                        </button>
                    </div>


                </div>
            </div>

            <div class="bottom">
                @if(settings('copyright'))
                    <span class="bottom__copy">
                      {{settings('copyright')}}
                </span>
                @endif

                <div class="site">
                    <div class="site__link">
                        <a title="Разработка сайтов в Новосибирске" href="https://kontur-lite.ru/uslugi/webdev/ ">Создание
                            сайтов</a>
                        <a title="Продвижение сайтов" href="http://kontur-promo.ru/prodvizhenie-sajjtov">Продвижение
                            сайтов</a>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg" width="70" height="47" viewBox="0 0 70 47" fill="none">
                        <path
                                d="M64.049 20.71V22.8205H64.816C65.6252 22.8205 66.2592 22.5197 66.2592 21.7174C66.2592 21.1864 65.9976 20.7078 64.9778 20.7078C64.6586 20.7078 64.4857 20.6964 64.049 20.71ZM61.9297 28.1652V18.6406C62.4462 18.6406 64.816 18.6406 65.082 18.6406C67.6114 18.6406 68.5115 19.9328 68.5115 21.6901C68.5115 23.4587 67.4518 24.1812 66.9486 24.441L69.6288 28.1652H67.0594L64.8293 24.8627H64.049V28.1652H61.9297Z"
                                fill="#E2E5E4"/>
                        <path
                                d="M59.3802 24.0672C59.3802 26.98 57.5801 28.1652 55.5938 28.1652C53.2107 28.1652 51.5547 26.7635 51.5547 23.9715V18.6406H53.674V23.5088C53.674 24.9926 54.1107 26.123 55.5938 26.123C56.8773 26.123 57.2609 25.1567 57.2609 23.6319V18.6406H59.3802V24.0672Z"
                                fill="#E2E5E4"/>
                        <path
                                d="M46.2843 46.9034H0.664062V0H46.2843V16.0478H44.1694V2.17434H2.7767V44.7291H44.1694V30.7508H46.2843V46.9034Z"
                                fill="#E2E5E4"/>
                        <path
                                d="M37.1737 28.1661L32.7777 22.4476V28.1661H30.7891V18.6367H32.485L36.8833 24.3803L36.8788 18.6367H38.8651L38.8696 28.1661H37.1737Z"
                                fill="#E2E5E4"/>
                        <path d="M41.4219 18.6328H49.1033V20.6749H46.3211V28.1642H44.2018V20.6749H41.4219V18.6328Z"
                              fill="#E2E5E4"/>
                        <path
                                d="M9.98438 18.6328H12.1037V22.7854L15.1364 18.6328H17.6791L14.1964 23.0316L17.9562 28.1642H15.2694L12.1037 23.6287V28.1642H9.98438V18.6328Z"
                                fill="#E2E5E4"/>
                        <path
                                d="M23.4827 26.2001C25.1919 26.2001 26.0787 24.9579 26.0787 23.399C26.0787 21.7078 24.9348 20.5978 23.4827 20.5978C21.993 20.5978 20.8889 21.7078 20.8889 23.399C20.8889 24.983 22.0439 26.2001 23.4827 26.2001ZM23.4827 18.6172C26.2205 18.6172 28.2645 20.4519 28.2645 23.399C28.2645 26.2001 26.2205 28.1808 23.4827 28.1808C20.7471 28.1808 18.7031 26.3437 18.7031 23.399C18.7031 20.7163 20.6185 18.6172 23.4827 18.6172Z"
                                fill="#E2E5E4"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</footer>
