@extends('layouts.other')
@section('content')
    <section class="default__heading">
        <div class="default__heading-wrapper container">
            <div class="content">
                <div class="content__heading">
                    <a href="{{route('news.index') }}" class="back to-back">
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
                    <x-laravel-seo::breadcrumbs/>
                </div>
                <h1>
                    {{$news->title}}
                </h1>
            </div>
        </div>
    </section>

    <section class="recreation__show">
        <div class="recreation__show-wrapper container">
            <div class="content">
                <x-ui.tooltip
                    name="Услуга"
                />

                <div class="content__info">
                    <div class="text">
                        <h2>
                            {{$news->title}}
                        </h2>
                        <div class="description">
                            <div class="caption">

                                {!! $news->text !!}
                            </div>

                            <button class="more">
                                Читать далее
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                                     fill="none">
                                    <g clip-path="url(#clip0_784_20714)">
                                        <path d="M5 7.5L10 12.5L15 7.5" stroke="#7A817F" stroke-opacity="0.4"
                                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_784_20714">
                                            <rect width="20" height="20" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </div>
                    </div>

                    @foreach($news->images as $image)
                        <div class="image">
                            <img src="{{$image->getPreview()}}" alt="">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
