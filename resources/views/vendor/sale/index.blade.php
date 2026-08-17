@extends('layouts.other')
@section('content')

    <h1 style="display: none;">{{ seo()->metaData()->getH1() ?? settings('name', 'sale', 'Акции') }}-</h1>


    <section class="specials" id="sale">
        <div class="specials__wrapper container">
            <div class="content">
                <div class="content__info">
                    <div class="content__info-heading">
                        <a href="{{route('index')}}" class="back to-back" >
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <g clip-path="url(#clip0_784_20480)">
                                    <path d="M15.8335 10H4.16683" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.1665 15L4.1665 10" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.1665 5L4.1665 10" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_784_20480">
                                        <rect width="20" height="20" fill="white" transform="matrix(-1 0 0 1 20 0)"/>
                                    </clipPath>
                                </defs>
                            </svg>
                            Вернуться назад
                        </a>


                        <div class="text">
                            <h2>
                                {{iblock()->getById(28)->title}}
                            </h2>

                            <div class="text__caption">
                                {!! iblock()->getById(28)->description !!}
                            </div>


                        </div>
                    </div>

                    <div class="content__info-contacts">
                        <div class="top">
                            <p>
                                Если возникли вопросы или уже определились с направлением отдыха, можете связаться с
                                нами по телефону:
                            </p>

                            @if(settings('phone'))
                                <a href="tel:{{settings('phone')}}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                         fill="none">
                                        <path
                                            d="M9.502 4.257C9.35357 3.88606 9.09746 3.56808 8.76665 3.34404C8.43585 3.12 8.04553 3.00017 7.646 3H4.895C4.39241 3 3.91041 3.19965 3.55503 3.55503C3.19965 3.91041 3 4.39241 3 4.895C3 13.789 10.21 21 19.106 21C19.6084 20.9997 20.0902 20.8 20.4453 20.4446C20.8005 20.0893 21 19.6074 21 19.105V16.354C21 15.9543 20.8803 15.5638 20.6562 15.2328C20.4322 14.9018 20.1141 14.6455 19.743 14.497L17.107 13.443C16.7723 13.309 16.4075 13.2681 16.0514 13.3244C15.6953 13.3807 15.361 13.5323 15.084 13.763L14.404 14.331C14.0205 14.6509 13.5312 14.8158 13.0323 14.7933C12.5334 14.7707 12.061 14.5623 11.708 14.209L9.792 12.29C9.43914 11.9372 9.2309 11.4653 9.20814 10.9668C9.18538 10.4684 9.34976 9.97946 9.669 9.596L10.236 8.916C10.4672 8.63905 10.6193 8.3047 10.676 7.94838C10.7326 7.59206 10.6919 7.22704 10.558 6.892L9.502 4.257Z"
                                            fill="#E8F1EE" stroke="#E8F1EE" stroke-linecap="round"
                                            stroke-linejoin="round"/>
                                    </svg>
                                    {{settings('phone')}}
                                </a>
                            @endif
                        </div>

                        <div class="bottom">
                            <p>
                                Или удобным для вас способом:
                            </p>

                            <div class="socials">
                                @if(settings('max'))
                                    <a href="{{settings('max')}}" class="socials__item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                             viewBox="0 0 20 20"
                                             fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M10.1719 17.9543C8.6017 17.9543 7.872 17.7241 6.60361 16.8032C5.80132 17.8392 3.26074 18.6488 3.14995 17.2637C3.14995 16.2238 2.92072 15.3452 2.66093 14.3859C2.35148 13.2041 2 11.888 2 9.98101C2 5.42646 5.7211 2 10.1299 2C14.5425 2 18 5.59529 18 10.0232C18.0148 14.3827 14.5125 17.9311 10.1719 17.9543ZM10.2368 5.93679C8.08976 5.82551 6.41641 7.31811 6.04583 9.6587C5.7402 11.5964 6.2827 13.9562 6.74497 14.0789C6.96656 14.1327 7.52434 13.6799 7.872 13.3307C8.44687 13.7296 9.1163 13.9691 9.81277 14.0252C12.0375 14.1327 13.9384 12.4317 14.0878 10.1997C14.1748 7.96306 12.4619 6.06862 10.2368 5.94062L10.2368 5.93679Z"
                                                  fill="#009B77"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(settings('telegram'))
                                    <a href="{{settings('telegram')}}" class="socials__item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                             viewBox="0 0 20 20" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M16.2391 3.09578C16.4481 3.01097 16.6769 2.98172 16.9016 3.01107C17.1263 3.04043 17.3388 3.12731 17.5169 3.26267C17.6949 3.39804 17.8321 3.57694 17.9141 3.78076C17.9961 3.98458 18.02 4.20587 17.9832 4.42158L16.0648 15.6387C15.8788 16.7207 14.6473 17.3412 13.6179 16.8023C12.7568 16.3514 11.478 15.6567 10.3276 14.9318C9.75248 14.5689 7.99063 13.407 8.20716 12.5802C8.39324 11.8733 11.3536 9.21681 13.0453 7.63743C13.7092 7.01693 13.4064 6.65898 12.6224 7.22974C10.6753 8.64686 7.54911 10.8019 6.51551 11.4085C5.60372 11.9434 5.12836 12.0348 4.55997 11.9434C3.52299 11.7771 2.56129 11.5194 1.77637 11.2055C0.715709 10.7815 0.767304 9.37581 1.77552 8.96649L16.2391 3.09578Z"
                                                  fill="#009B77"/>
                                        </svg>
                                    </a>
                                @endif
                                @if(settings('emailPublic'))
                                    <a href="{{settings('emailPublic')}}" class="socials__item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                             viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M16.4 3H3.6C2.72 3 2 3.73125 2 4.625V14.375C2 15.2688 2.72 16 3.6 16H16.4C17.28 16 18 15.2688 18 14.375V4.625C18 3.73125 17.28 3 16.4 3ZM16.08 6.45312L10.848 9.77625C10.328 10.1094 9.672 10.1094 9.152 9.77625L3.92 6.45312C3.83978 6.40739 3.76954 6.3456 3.71351 6.27149C3.65749 6.19739 3.61685 6.11251 3.59406 6.02199C3.57127 5.93147 3.5668 5.8372 3.58093 5.74487C3.59505 5.65255 3.62747 5.5641 3.67623 5.48487C3.72498 5.40564 3.78906 5.33728 3.86458 5.28393C3.9401 5.23058 4.0255 5.19335 4.1156 5.17449C4.2057 5.15563 4.29863 5.15554 4.38876 5.17421C4.4789 5.19288 4.56437 5.22993 4.64 5.28312L10 8.6875L15.36 5.28312C15.4356 5.22993 15.5211 5.19288 15.6112 5.17421C15.7014 5.15554 15.7943 5.15563 15.8844 5.17449C15.9745 5.19335 16.0599 5.23058 16.1354 5.28393C16.2109 5.33728 16.275 5.40564 16.3238 5.48487C16.3725 5.5641 16.405 5.65255 16.4191 5.74487C16.4332 5.8372 16.4287 5.93147 16.4059 6.02199C16.3832 6.11251 16.3425 6.19739 16.2865 6.27149C16.2305 6.3456 16.1602 6.40739 16.08 6.45312Z"
                                                fill="#009B77"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="content__inner">
                    <div class="list">
                        @foreach($items as $item)
                            <article class="special__item">
                                <a href="{{ route('sale.show', $item->alias)}}" class="special__item-layout"></a>

                                <div class="special__item-content">

                                    <div class="image">
                                        <img src="{{asset($item->image()?->getPreview()) ?? asset('/img/new.png')}}"
                                             alt="">
                                    </div>

                                    <div class="text">
                                        <h3>
                                            {{$item->title }}
                                        </h3>

                                        <p>
                                            {{ $item->getShortText() }}
                                        </p>
                                    </div>

                                    <span class="status">Уточните у администратора</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <a href="{{ route('sale.index') }}" class="more">
                        Смотреть все предложения
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_2098_1156)">
                                <path d="M17 7L7 17" stroke="#B1BFBC" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <path d="M8 7H17V16" stroke="#B1BFBC" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2098_1156">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </a>

                </div>
            </div>
        </div>
    </section>
@endsection
