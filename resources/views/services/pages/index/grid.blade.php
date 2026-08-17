@extends('layouts.other')
@section('content')
    <?php

    use Galtsevt\AppConf\app\Models\Setting;
    use Modules\Services\App\Models\Service;
    use Galtsevt\LaravelStorage\App\Models\Image;

    ?>
    <x-ui.banner
        title="{{settings('name', 'services', 'Услуги')}}"
        :background="asset('storage/images/service/'.Image::getImageByPrefix('mainImageServiceTable')?->name ?? ' ')"
        back="Вернуться назад"
    />
    <section class="services__grid">
        <div class="services__grid-wrapper container">
            <div class="content">

                <x-ui.tooltip
                    name="Услуги"
                />

                <div class="content__list">
                    @foreach($services as $service)
                        <x-services::items.service-card :service="$service"/>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="services__advantages" style="background-image: url('{{ iblock()->getById(24)->images->first()?->getFull() ?? asset('/images/no_image.png') }}')">
        <div class="services__advantages-wrapper container">
            <div class="content">
                <h2>{{iblock()->getById(24)?->title}}</h2>
                <div class="content__list">
                    @foreach(iblock()->getById(24)?->elements as $el)
                        <div class="item">
                            <div class="item__content">
                                <div class="image">
                                    <img src="{{$el->image()?->getFull() ?? asset('/img/new.png')}}" alt="{{$el->title}}">
                                </div>

                                <h3>
                                    {{$el->title}}
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="services__information">
        <div class="services__information-wrapper container">
            <div class="content">
                <div class="content__heading">
                    <x-ui.tooltip
                        name="Актуальные вопросы"
                    />
                    <h2>
                        {{iblock()->getById(25)?->title}}
                    </h2>
                </div>
                <div class="content__list">
                    @foreach (iblock()->getById(25)?->elements->chunk(5) as $column)
                        <div class="content__list-column">
                            @foreach ($column as $el)
                                <div class="item">
                                    <button class="item__header">
                                        {{ $el->title }}
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none">
                                            <g clip-path="url(#clip0_784_18446)">
                                                <path d="M12 12L12 3" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 12L3 9.5" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 12L21 9.5" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 12L18 20.5" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M12 12L6 20.5" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_784_18446">
                                                    <rect width="24" height="24" fill="white"/>
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </button>

                                    <div class="item__content">
                                        {!! $el->description !!}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

@endsection
