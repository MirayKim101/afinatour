
<section class="ui__banner"
         style="background-image: url('{{ $background ?? asset('/img/new.png') }}')">
    <div class="ui__banner-wrapper container">
        <div class="content">
            <div class="content__info">
                <div class="content__info-links">
                    <a href="{{route('index') }}" class="back to-back">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"
                             fill="none">
                            <g clip-path="url(#clip0_466_6079)">
                                <path d="M15.8335 10H4.16683" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.1665 15L4.1665 10" stroke-opacity="0.6"
                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9.1665 5L4.1665 10" stroke-opacity="0.6" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_466_6079">
                                    <rect width="20" height="20" fill="white" transform="matrix(-1 0 0 1 20 0)"/>
                                </clipPath>
                            </defs>
                        </svg>
                        {{$back}}
                    </a>

                    <x-laravel-seo::breadcrumbs/>
                </div>
                <h1>{{ $title ?? seo()->metaData()->getH1() }}</h1>
            </div>
        </div>
    </div>
</section>


