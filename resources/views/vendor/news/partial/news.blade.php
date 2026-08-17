<article class="recreation__item">
    <a href="{{ route('news.show', $news->alias) }}"
       class="recreation__item-overlay"></a>

    <div class="recreation__item-image">
        <img
            src="{{asset($news->image()->getPreview()) ?? asset('img/new.png') }}"
            alt="">
    </div>

    <div class="recreation__item-info">

        <h3 class="title">
            {{ $news->title }}
        </h3>

        <div class="body">
            <div class="inner">
{{--                {!!  $news->text !!}--}}
                {!!  $news->shortdesc ?? '' !!}
                <a href="{{route('news.show', $news->alias)}}">
                    Подробнее
                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                         height="24"
                         viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_2038_8928)">
                            <path d="M17 7L7 17" stroke="#E9EEEB"
                                  stroke-opacity="0.6"
                                  stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                            <path d="M8 7H17V16" stroke="#E9EEEB"
                                  stroke-opacity="0.6"
                                  stroke-width="2" stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_2038_8928">
                                <rect width="24" height="24" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                </a>
            </div>

        </div>
    </div>

    <svg class="recreation__item-icon" xmlns="http://www.w3.org/2000/svg"
         width="40"
         height="40" viewBox="0 0 40 40" fill="none">
        <g clip-path="url(#clip0_799_13234)">
            <path d="M20 20V5" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>
            <path d="M20 20.0002L5 15.8335" stroke="#E9EEEB"
                  stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>
            <path d="M20 20.0002L35 15.8335" stroke="#E9EEEB"
                  stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>
            <path d="M20 20L30 34.1667" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>
            <path d="M20 20L10 34.1667" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round"
                  stroke-linejoin="round"/>
        </g>
        <defs>
            <clipPath id="clip0_799_13234">
                <rect width="40" height="40" fill="white"/>
            </clipPath>
        </defs>
    </svg>
</article>
