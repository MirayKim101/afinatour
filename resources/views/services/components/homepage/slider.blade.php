@if ($services->count() > 0)
    <section class="services">
        <div class="services__wrapper container">
            <div class="services__content">
                <div class="services__content-heading">
                    <a href="{{ route('services.index') }}" class="link">
                        Наши услуги
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_2038_11396)">
                                <path d="M5 12H19" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <path d="M13 18L19 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                                <path d="M13 6L19 12" stroke-width="2" stroke-linecap="round"
                                      stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_2038_11396">
                                    <rect width="24" height="24" fill="white"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </a>

                    <div class="heading__wrapper">
                        <h2>
                            {{ $title }}
                        </h2>

                        {!! $content !!}
                    </div>
                </div>

                <div class="services__slider">
                    <div class="services__slider-control">
                        <button class="prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2038_11406)">
                                    <path d="M5 12H19" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M5 12L11 18" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M5 12L11 6" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2038_11406">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                        <button class="next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none">
                                <g clip-path="url(#clip0_2038_8753)">
                                    <path d="M5 12H19" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13 18L19 12" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                    <path d="M13 6L19 12" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round"/>
                                </g>
                                <defs>
                                    <clipPath id="clip0_2038_8753">
                                        <rect width="24" height="24" fill="white"/>
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>

                    <div class="services__slider-wrapper">
                        <div class="swiper">
                            <div class="swiper-wrapper">
                                @foreach($services as $service)
                                    <div class="swiper-slide">
                                        <x-services::items.service-card :service="$service"/>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
