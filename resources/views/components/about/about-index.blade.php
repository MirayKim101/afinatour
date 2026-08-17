<section class="about__index">
    <div class="about__index-wrapper container">
        <div class="content">
            <div class="content__info">

                <div class="content__info-heading">
                    <a href="{{ route('page.show', ['page' => 'o-kompanii']) }}" class="about__link">
                        О компании
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_2038_10095)">
                                <path d="M5 12H19" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <path d="M13 18L19 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <path d="M13 6L19 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2038_10095">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </a>

                    <div class="text">
                        <h2>
                            {{iblock()->getById(15)?->title}}
                        </h2>

                        <div class="text__caption">
                            {!! iblock()->getById(15)?->description !!}
                        </div>

                    </div>
                </div>


                <div class="content__info-advantages">

                    @foreach(iblock()->getById(15)->elements as $el)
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

            <div class="content__overlay">
                <div class="content__overlay-image">
                    <div class="background">
                        <img src="{{iblock()->getById(15)->elements[0]->image()->getFull()}}" alt="">
                    </div>
                    <div class="bird">
                        <img src="{{iblock()->getById(15)->elements[1]->image()->getFull()}}" alt="">
                    </div>
                </div>


                <div class="content__overlay-info">
                    <div class="heading">
                        <h3>
                            About us
                        </h3>
                        <span>in English</span>
                    </div>

                    <a href="{{route('page.show', ['page' => 'about-the-company']) }}">
                        more details
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_2038_10564)">
                                <path d="M17 7L7 17" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 7H17V16" stroke="#E9EEEB" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2038_10564">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
