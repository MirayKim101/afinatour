@extends('layouts.other')
@section('content')
    <x-ui.banner
        :title="$service->name"
        :background="$service->previewByGroup('preview_2')->getFull()"
        back="Вернуться назад"
    />
    @php
        $serviceId = $service->id;
        $ImageService = \Galtsevt\LaravelStorage\App\Models\Image::query()->where('imageable_id', $serviceId)->get();
    @endphp

    {{--@dd($service->previewByGroup('preview_3')->getFull())--}}
    <section class="service__about">
        <div class="service__about-wrapper container">
            <div class="content">
                <x-ui.tooltip
                    name="Услуга"
                />

                <div class="info">
                    <div class="info__text">

                        {!! $service->content !!}
                        <div class="info__text-caption">

                            <div class="caption">
                                {!! $service->description !!}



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
                    {{--                    @foreach($service->images as $img)--}}
                    {{--                        {{$img->count()}}--}}
                    {{--                        <img src="{{$img->getFull()}}" alt="{{$service->name}}">--}}
                    {{--                    @endforeach--}}
                    <div class="info__image">
                        <img src="{{$service->previewByGroup('preview_1')->getFull()}}" alt="{{$service->name}}">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="service__parallax"
             style="background-image: url('{{ $service->previewByGroup('preview_3')?->getFull() ?? asset('/images/no_image.png') }}')"
    >
    </section>


    <section class="service__images">
        <div class="service__images-wrapper container">
            <div class="content">
                <div class="content__heading">
                    <x-ui.tooltip
                        name="Фотогалерея"
                    />

                    <div class="info">
                        <div class="info__heading">
                            <h2>
                                {{$service->title_q}}
                            </h2>
                            {!! $service->description_q !!}
                        </div>

                        <div class="info__content">
                            <div class="info__content-caption">
                                {!! $service->description_w !!}
                            </div>
                            <div class="info__content-caption">
                                {!! $service->description_e !!}


                            </div>
                        </div>
                    </div>

                    <div class="content__inner">
                        <div class="controls">
                            <button class="controls__prev">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none">
                                    <g clip-path="url(#clip0_2156_1099)">
                                        <path d="M5 12H19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M5 12L11 18" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M5 12L11 6" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2156_1099">
                                            <rect width="24" height="24" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                            <button class="controls__next">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                     fill="none">
                                    <g clip-path="url(#clip0_2156_1053)">
                                        <path d="M5 12H19" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M13 18L19 12" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                        <path d="M13 6L19 12" stroke="#0F724E" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_2156_1053">
                                            <rect width="24" height="24" fill="white"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                            </button>
                        </div>
                        <div class="content__slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    @foreach( $service->images() as $img)
                                        <div class="swiper-slide">
                                            <a data-fancybox="gallery" href="{{$img->getFull()}}" class="image">
                                                <img src="{{$img->getPreview()}}" alt="фотография место для отдыха">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section class="service__cta">
        <div class="service__cta-wrapper container">
            <div class="content">
                <h3>
                    {{$service->title_w}}
                </h3>
                {!! $service->description_r !!}
            </div>
        </div>
    </section>
@endsection


