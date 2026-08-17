<article class="service__item">
    <a href="{{ $service->getUrl() }}" class="service__item-overlay"></a>
    <div class="service__item-image">
        <x-ui.image :image="$service->previewByGroup('preview_1')" :alt="$service->name"/>
    </div>
    <div class="service__item-info">

        <h3 class="title">
            {{ $service->name }}
        </h3>

        <div class="body">
            <div class="inner">
                {!!  $service->content  !!}


                {!!  $service->dop_description ?? 'не заполнено' !!}
                <a href="{{ $service->getUrl() }}">
                    Подробнее
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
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

    <svg class="service__item-icon" xmlns="http://www.w3.org/2000/svg" width="40"
         height="40" viewBox="0 0 40 40" fill="none">
        <g clip-path="url(#clip0_799_13234)">
            <path d="M20 20V5" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 20.0002L5 15.8335" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 20.0002L35 15.8335" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 20L30 34.1667" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M20 20L10 34.1667" stroke="#E9EEEB" stroke-opacity="0.6"
                  stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
        <defs>
            <clipPath id="clip0_799_13234">
                <rect width="40" height="40" fill="white"/>
            </clipPath>
        </defs>
    </svg>
</article>
