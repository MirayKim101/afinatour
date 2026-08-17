@extends('layouts.other')
@section('content')
    <x-ui.banner
        title="{{ $page->title}}"
        background="{{$page->image()->getFull()}}"
        back="Вернуться назад"
    />

    <section class="about">
        <div class="about__wrapper container">
            <div class="content">
                <div class="content__info">
                    <div class="content__info-heading">
                        <x-ui.tooltip
                            name="О компании"
                        />

                        <div class="text">
                            <h2>
                                {{iblock()->getById(18)->title}}
                            </h2>

                            <div class="text__caption">
                                {!! iblock()->getById(18)->description !!}

                                <button class="text__more">
                                    Читать далее
                                    <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 1L6 6L11 1" stroke="#7A817F" stroke-opacity="0.4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="content__info-body">

                        @foreach(iblock()->getById(18)->elements as $el)
                            <div class="item">

                                <div class="item__content">
                                    <h3>
                                        {{$el->title}}
                                    </h3>
                                    {!! $el->description !!}
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>

                <div class="content__image"
                     style="background-image: url('{{ iblock()->getById(18)->elements[0]->image()?->getFull() ?? asset('/img/new.png') }}')"
                >

                    <div class="content__image-img">
                        <img src="{{iblock()->getById(18)->elements[1]?->image()?->getFull() ?? asset('/img/new.png')}}"
                             alt="">
                    </div>

                    <div class="content__image-info">
                        <h3>
                            История
                        </h3>
                        <div class="more__info">
                            Узнать подробнее
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2132_8913)">
                                    <path d="M5 12H19" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13 18L19 12" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13 6L19 12" stroke="#E9EEEB" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2132_8913">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </div>

                    <div class="content__image-text">
                        <h2>
                            {{iblock()->getById(19)->title}}
                        </h2>

                        <div class="text__wrapper">
                            {!! iblock()->getById(19)->description !!}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about__slider">
        <div class="about__slider-wrapper container">
            <div class="content">
                <div class="content__heading">
                    <x-ui.tooltip
                        name="Документы"
                    />
                    <div class="content__heading-text">
                        <h2>
                            {{iblock()->getById(20)->title}}
                        </h2>
                        {!! iblock()->getById(20)->description !!}
                    </div>
                </div>


                <div class="content__body">
                    <div class="picker">
                        <button id="up" class="picker__up picker__button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2295_1397)">
                                    <path d="M12 5V19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M12 5L6 11" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M12 5L18 11" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2295_1397">
                                        <rect width="24" height="24" fill="white" transform="matrix(0 1 -1 0 24 0)"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>

                        <div class="picker__viewport">
                            <div class="picker__list" id="list"></div>
                        </div>

                        <button id="down" class="picker__down picker__button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2295_3381)">
                                    <path d="M12 5V19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M6 13L12 19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M18 13L12 19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2295_3381">
                                        <rect width="24" height="24" fill="white" transform="matrix(0 1 -1 0 24 0)"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>

                    <div class="info">
                        <div class="info__more">
                            {!! iblock()->getById(20)->description !!}

                            <a href="{{route('page.show', ['page' => 'dokumenty']) }}">
                                Смотреть все
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none">
                                    <g clip-path="url(#clip0_2316_243)">
                                        <path d="M17 7L7 17" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M8 7H17V16" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2316_243">
                                            <rect width="24" height="24" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>

                        </div>

                        <div class="info__images">
                            @foreach(iblock()->getById(20)->elements as $el)
                                <a
                                    href="{{ $el->image()->getFull() }}"
                                    class="image"
                                    data-year="{{ $el->title }}"
                                    data-fancybox="item-{{ $loop->index }}"
                                >
                                    <img src="{{ $el->image()->getPreview() }}" alt="">
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

