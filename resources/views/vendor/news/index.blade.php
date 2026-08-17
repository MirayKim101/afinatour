@extends('layouts.other')
@section('content')

    @php
        $mainImage = \Modules\News\App\Models\News::getMainImageUrl();
        $mainImage = str_replace('storagepublic', 'storage/', $mainImage);
    @endphp

    <x-ui.banner
        title="{{settings('name', 'news', 'Виды отдыха')}}"
        :background="$mainImage"
        back="Вернуться назад"
    />

    <section class="recreation__list">
        <div class="recreation__list-wrapper container">
            <div class="content">
                <x-ui.tooltip
                    name="Виды отдыха"
                />

                <div class="content__list">
                    @foreach($news as $item)
                        @include('news::partial.news', ['news' => $item])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
