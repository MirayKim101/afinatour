<section class="hero"
         style="background-image: url('{{ iblock()->getById(14)->images->first()?->getFull() ?? asset('/images/no_image.png') }}')"
>
    <div class="hero__wrapper container">
        <div class="content">
            <div class="content__heading">
                <h1>
                    {{iblock()->getById(14)->title}}
                </h1>
            </div>

            <div class="content__body">
                <div class="info">
                    <div class="info__recreation">
                        {!! iblock()->getById(14)->description !!}
                        <a href="{{route('news.index')}}">
                            Виды отдыха
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2295_2067)">
                                    <path d="M17 7L7 17" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M8 7H17V16" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                          stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2295_2067">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </a>
                    </div>

                    <div class="info__advantages">

                        @foreach(iblock()->getById(14)->elements as $el)
                            <div class="item">
                                <div class="image">
                                    <img src="{{$el->image()?->getPreview() ?? asset('/img/new.png')}}" alt="">
                                </div>
                                {!! $el->description !!}
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="widget">
                    <div class="tv-search-form tv-moduleid-9976284"></div>
                </div>
            </div>
        </div>
    </div>
</section>




