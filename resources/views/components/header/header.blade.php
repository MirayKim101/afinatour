@php
    use Galtsevt\LaravelStorage\App\Models\Image;
    use Modules\Services\App\Models\Service;
@endphp
<header
    @class([
       'header',
       'container',
       'header__other' => !(
           Route::is([
               'index',
               'news.index',
               'services.index',
               'services.show',
           ]) ||
           (Route::is('page.show') && request()->route('page')?->alias === 'o-kompanii' ||
            request()->route('page')?->alias === 'about-the-company' )
       )
   ])
>
    @php
        $firstImage = Image::getImageByPrefix('imagesFirstSettings');
        $firstImageUrl = ($firstImage && method_exists($firstImage, 'getFull') && $firstImage->getFull())
            ? $firstImage->getFull()
            : asset('images/no_image.png');
    @endphp
    <div class="header__wrapper">
        <a href="/" class="header__logo">
            <img src="{{ $firstImageUrl }}" alt="Логотип">
        </a>
        <div class="header__controls">
            <div class="header__controls-navigation">

                <div class="menu">
                    <button class="menu__btn">
                        <svg class="menu__icon menu__icon-burger" xmlns="http://www.w3.org/2000/svg" width="20"
                             height="20"
                             viewBox="0 0 20 20" fill="none">
                            <path d="M2.5 6.66669H17.5" stroke-width="2" stroke-linecap="round"/>
                            <path d="M2.5 13.3334H17.5" stroke-width="2" stroke-linecap="round"/>
                        </svg>

                        <svg class="menu__icon menu__icon-close" xmlns="http://www.w3.org/2000/svg" width="20"
                             height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5.25104 15L15.8576 4.3934" stroke-opacity="0.4" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M5.00006 4L15.6067 14.6066" stroke-opacity="0.4" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>

                        Меню
                    </button>

                    <nav class="menu__content ">
                        <x-menu::base-menu-component code="main"
                                                     parent-css="menu__content-list"/>
                    </nav>
                </div>

                <a href="{{settings('afinaLink')}}" class="link">
                    Afina Travel Club
                </a>


            </div>

            <div class="header__controls-info">
                @if(settings('phone'))
                    <a class="phone" href="tel:{{settings('phone')}}">
                        {{settings('phone')}}
                    </a>
                @endif

                <div class="about__menu">
                    <button class="about__menu-btn">
                        <nav class="toggle__nav">
                        </nav>
                        <span class="text">
                            <span class="title">About us</span>
                            <span
                                class="subtitle"> {{ request()->route('page')?->alias === 'about-the-company' ? 'in English' : 'in Russian' }}</span>

                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                            <g clip-path="url(#clip0_784_19020)">
                                <path d="M7.5 18H28.5" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 27L28.5 18" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 9L28.5 18" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_784_19020">
                                    <rect width="36" height="36" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </button>

                    <nav class="about__menu-nav ">
                        <x-menu::base-menu-component code="toggle-version"/>

                    </nav>
                </div>

                <div class="messengers">
                    @if(settings('max'))
                        <a href="{{settings('max')}}" class="messengers__item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                 fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M10.1719 17.9543C8.6017 17.9543 7.872 17.7241 6.60361 16.8032C5.80132 17.8392 3.26074 18.6488 3.14995 17.2637C3.14995 16.2238 2.92072 15.3452 2.66093 14.3859C2.35148 13.2041 2 11.888 2 9.98101C2 5.42646 5.7211 2 10.1299 2C14.5425 2 18 5.59529 18 10.0232C18.0148 14.3827 14.5125 17.9311 10.1719 17.9543ZM10.2368 5.93679C8.08976 5.82551 6.41641 7.31811 6.04583 9.6587C5.7402 11.5964 6.2827 13.9562 6.74497 14.0789C6.96656 14.1327 7.52434 13.6799 7.872 13.3307C8.44687 13.7296 9.1163 13.9691 9.81277 14.0252C12.0375 14.1327 13.9384 12.4317 14.0878 10.1997C14.1748 7.96306 12.4619 6.06862 10.2368 5.94062L10.2368 5.93679Z"
                                />
                            </svg>
                        </a>
                    @endif

                    @if(settings('telegram'))
                        <a href="{{settings('telegram')}}" class="messengers__item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                 fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M16.2391 3.09578C16.4481 3.01097 16.6769 2.98172 16.9016 3.01107C17.1263 3.04043 17.3388 3.12731 17.5169 3.26267C17.6949 3.39804 17.8321 3.57694 17.9141 3.78076C17.9961 3.98458 18.02 4.20587 17.9832 4.42158L16.0648 15.6387C15.8788 16.7207 14.6473 17.3412 13.6179 16.8023C12.7568 16.3514 11.478 15.6567 10.3276 14.9318C9.75248 14.5689 7.99063 13.407 8.20716 12.5802C8.39324 11.8733 11.3536 9.21681 13.0453 7.63743C13.7092 7.01693 13.4064 6.65898 12.6224 7.22974C10.6753 8.64686 7.54911 10.8019 6.51551 11.4085C5.60372 11.9434 5.12836 12.0348 4.55997 11.9434C3.52299 11.7771 2.56129 11.5194 1.77637 11.2055C0.715709 10.7815 0.767304 9.37581 1.77552 8.96649L16.2391 3.09578Z"
                                />
                            </svg>
                        </a>
                    @endif

                    @if(settings('emailPublic'))
                        <a href="mailto:{{settings('emailPublic')}}" class="messengers__item">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                 fill="none">
                                <path
                                    d="M16.4 3H3.6C2.72 3 2 3.73125 2 4.625V14.375C2 15.2688 2.72 16 3.6 16H16.4C17.28 16 18 15.2688 18 14.375V4.625C18 3.73125 17.28 3 16.4 3ZM16.08 6.45312L10.848 9.77625C10.328 10.1094 9.672 10.1094 9.152 9.77625L3.92 6.45312C3.83978 6.40739 3.76954 6.3456 3.71351 6.27149C3.65749 6.19739 3.61685 6.11251 3.59406 6.02199C3.57127 5.93147 3.5668 5.8372 3.58093 5.74487C3.59505 5.65255 3.62747 5.5641 3.67623 5.48487C3.72498 5.40564 3.78906 5.33728 3.86458 5.28393C3.9401 5.23058 4.0255 5.19335 4.1156 5.17449C4.2057 5.15563 4.29863 5.15554 4.38876 5.17421C4.4789 5.19288 4.56437 5.22993 4.64 5.28312L10 8.6875L15.36 5.28312C15.4356 5.22993 15.5211 5.19288 15.6112 5.17421C15.7014 5.15554 15.7943 5.15563 15.8844 5.17449C15.9745 5.19335 16.0599 5.23058 16.1354 5.28393C16.2109 5.33728 16.275 5.40564 16.3238 5.48487C16.3725 5.5641 16.405 5.65255 16.4191 5.74487C16.4332 5.8372 16.4287 5.93147 16.4059 6.02199C16.3832 6.11251 16.3425 6.19739 16.2865 6.27149C16.2305 6.3456 16.1602 6.40739 16.08 6.45312Z"
                                />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="header__mobile">

            <div class="header__mobile-burger">
                <span></span>
            </div>

            <div class="header__mobile-content">
                <nav class="mobile__nav">
                    <x-menu::base-menu-component code="main"
                                                 parent-css="mobile__nav-list"/>
                </nav>

{{--                <a href="{{ route('page.show', ['page' => 'about-the-company']) }}" class="about__mobile">--}}
{{--                    <span class="text">--}}
{{--                        <span class="text__title">--}}
{{--                             About us--}}
{{--                        </span>--}}
{{--                        <span class="text__subtitle">--}}
{{--                            in Russian--}}
{{--                        </span>--}}
{{--                    </span>--}}

{{--                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">--}}
{{--                        <g clip-path="url(#clip0_789_14901)">--}}
{{--                            <path d="M18 28.5V7.5" stroke-opacity="0.6" stroke-width="2"--}}
{{--                                  stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                            <path d="M27 16.5L18 7.5" stroke-opacity="0.6" stroke-width="2"--}}
{{--                                  stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                            <path d="M9 16.5L18 7.5" stroke-opacity="0.6" stroke-width="2"--}}
{{--                                  stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                        </g>--}}
{{--                        <defs>--}}
{{--                            <clipPath id="clip0_789_14901">--}}
{{--                                <rect width="36" height="36" fill="white" transform="matrix(0 -1 1 0 0 36)"/>--}}
{{--                            </clipPath>--}}
{{--                        </defs>--}}
{{--                    </svg>--}}
{{--                </a>--}}

                <div class="about__menu">
                    <button class="about__menu-btn mobile">
                        <nav class="toggle__nav">
                        </nav>
                        <span class="text">
                            <span class="title">About us</span>
                            <span
                                class="subtitle"> {{ request()->route('page')?->alias === 'about-the-company' ? 'in English' : 'in Russian' }}</span>

                        </span>

                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 36 36" fill="none">
                            <g clip-path="url(#clip0_784_19020)">
                                <path d="M7.5 18H28.5" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 27L28.5 18" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M19.5 9L28.5 18" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_784_19020">
                                    <rect width="36" height="36" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </button>

                    <nav class="about__menu-nav mobile">
                        <x-menu::base-menu-component code="toggle-version"/>
                    </nav>
                </div>


                <div class="mobile__contacts">
                    @if(settings('phone'))
                        <a class="mobile__contacts-phone" href="tel:{{settings('phone')}}">
                            {{settings('phone')}}
                        </a>
                    @endif

                    <div class="socials">
                        @if(settings('max'))
                            <a href="{{settings('max')}}" class="socials__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                     fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M10.1719 17.9543C8.6017 17.9543 7.872 17.7241 6.60361 16.8032C5.80132 17.8392 3.26074 18.6488 3.14995 17.2637C3.14995 16.2238 2.92072 15.3452 2.66093 14.3859C2.35148 13.2041 2 11.888 2 9.98101C2 5.42646 5.7211 2 10.1299 2C14.5425 2 18 5.59529 18 10.0232C18.0148 14.3827 14.5125 17.9311 10.1719 17.9543ZM10.2368 5.93679C8.08976 5.82551 6.41641 7.31811 6.04583 9.6587C5.7402 11.5964 6.2827 13.9562 6.74497 14.0789C6.96656 14.1327 7.52434 13.6799 7.872 13.3307C8.44687 13.7296 9.1163 13.9691 9.81277 14.0252C12.0375 14.1327 13.9384 12.4317 14.0878 10.1997C14.1748 7.96306 12.4619 6.06862 10.2368 5.94062L10.2368 5.93679Z"
                                         />
                                </svg>
                            </a>
                        @endif
                        @if(settings('telegram'))
                            <a href="{{settings('telegram')}}" class="socials__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                     fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M16.2391 3.09578C16.4481 3.01097 16.6769 2.98172 16.9016 3.01107C17.1263 3.04043 17.3388 3.12731 17.5169 3.26267C17.6949 3.39804 17.8321 3.57694 17.9141 3.78076C17.9961 3.98458 18.02 4.20587 17.9832 4.42158L16.0648 15.6387C15.8788 16.7207 14.6473 17.3412 13.6179 16.8023C12.7568 16.3514 11.478 15.6567 10.3276 14.9318C9.75248 14.5689 7.99063 13.407 8.20716 12.5802C8.39324 11.8733 11.3536 9.21681 13.0453 7.63743C13.7092 7.01693 13.4064 6.65898 12.6224 7.22974C10.6753 8.64686 7.54911 10.8019 6.51551 11.4085C5.60372 11.9434 5.12836 12.0348 4.55997 11.9434C3.52299 11.7771 2.56129 11.5194 1.77637 11.2055C0.715709 10.7815 0.767304 9.37581 1.77552 8.96649L16.2391 3.09578Z"
                                         />
                                </svg>
                            </a>
                        @endif
                        @if(settings('emailPublic'))
                            <a href="{{settings('emailPublic')}}" class="socials__item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                     fill="none">
                                    <path
                                        d="M16.4 3H3.6C2.72 3 2 3.73125 2 4.625V14.375C2 15.2688 2.72 16 3.6 16H16.4C17.28 16 18 15.2688 18 14.375V4.625C18 3.73125 17.28 3 16.4 3ZM16.08 6.45312L10.848 9.77625C10.328 10.1094 9.672 10.1094 9.152 9.77625L3.92 6.45312C3.83978 6.40739 3.76954 6.3456 3.71351 6.27149C3.65749 6.19739 3.61685 6.11251 3.59406 6.02199C3.57127 5.93147 3.5668 5.8372 3.58093 5.74487C3.59505 5.65255 3.62747 5.5641 3.67623 5.48487C3.72498 5.40564 3.78906 5.33728 3.86458 5.28393C3.9401 5.23058 4.0255 5.19335 4.1156 5.17449C4.2057 5.15563 4.29863 5.15554 4.38876 5.17421C4.4789 5.19288 4.56437 5.22993 4.64 5.28312L10 8.6875L15.36 5.28312C15.4356 5.22993 15.5211 5.19288 15.6112 5.17421C15.7014 5.15554 15.7943 5.15563 15.8844 5.17449C15.9745 5.19335 16.0599 5.23058 16.1354 5.28393C16.2109 5.33728 16.275 5.40564 16.3238 5.48487C16.3725 5.5641 16.405 5.65255 16.4191 5.74487C16.4332 5.8372 16.4287 5.93147 16.4059 6.02199C16.3832 6.11251 16.3425 6.19739 16.2865 6.27149C16.2305 6.3456 16.1602 6.40739 16.08 6.45312Z"
                                        />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>
</header>


