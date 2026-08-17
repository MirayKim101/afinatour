@extends('layouts.other')
@section('content')
    <section class="default__heading">
        <div class="default__heading-wrapper container">
            <div class="content">
                <div class="content__heading">
                    <a href="{{route('index') }}" class="back to-back">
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
                    {{ seo()->metaData()->getH1() ?? $page->title}}
                </h1>
            </div>
        </div>
    </section>

    <section class="default__show">
        <div class="default__show-wrapper container">
            <div class="content">
                <x-ui.tooltip
                    name="{{$page->title}}"
                />

                <div class="content__info">
                    <div class="text">
                        <h2>
                            {{$page->title}}
                        </h2>
                        <div class="description">
                            {!! $page->text !!}
                        </div>
                    </div>

                    <div class="image">
                        <img src="{{$page->image()?->getPreview() ?? asset('/img/new.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
