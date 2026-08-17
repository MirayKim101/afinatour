<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="canonical" href="{{ url()->current() }}"/>
    <link rel="icon" type="image/x-icon" href="{{ asset('/' . settings('favicon', default: 'default-favicon.ico')) }}">
    @if(seo()->metaData()->getDescription())
        <meta name="description" content="{{ seo()->metaData()->getDescription() }}">
    @endif
    @if(seo()->metaData()->getKeywords())
        <meta name="keywords" content="{{ seo()->metaData()->getKeywords() }}">
    @endif
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <title>{{ seo()->metaData()->getTitle() ?? config('app.name') }}</title>
    {!! settings('counters') !!}
    <script type="text/javascript" src="//tourvisor.ru/module/init.js"></script>

</head>
<body>
{{--@if(current_account() == null)--}}
{{--    <div id="auth-modal" class="vue_app hidden rounded-[12px]">--}}
{{--        <auth-component privacy-policy-link="{{ route('page.show', settings('policy_page', default: 1)) }}"/>--}}
{{--        <auth-mobile-component privacy-policy-link="{{ route('page.show', settings('policy_page', default: 1)) }}"/>--}}
{{--    </div>--}}
{{--@endif--}}


<div class="wrapper{{ !Route::is('index') ? ' page-content':'' }}" id="wrapper">
    <x-header.header/>

    <main class="content">
        @yield('app.content')
    </main>

    <x-footer.footer/>


    <div id="cookieee" class="cookie">
        <div class="cookie__wrapper container">
            <form method="POST" action="{{ route('cookie.accept') }}" class="cookie__form">
                @csrf
                @method('POST')

                <div class="cookie__form-text">
                    <h2>
                        Мы используем cookie-файлы
                    </h2>

                    <p>
                        Мы используем файлы cookie для персонализации контента и рекламы, а также для анализа трафика и
                        работы социальных функций. Мы можем передавать данные о вашем использовании сайта нашим
                        партнёрам в области аналитики, рекламы и социальных сетей. Продолжая пользоваться сайтом, вы
                        соглашаетесь на использование файлов cookie.

                        Нажимая, вы соглашаетесь с
                        <a href="{{ route('page.show', settings('policy_page', default: 1)) }}">"Политикой обработки
                            персональных данных"
                        </a> и
                        <a href="{{ route('page.show', settings('policy_page', default: 1)) }}">"Политикой
                            конфиденциальности"
                        </a>

                    </p>
                </div>

                <div class="cookie__form-control">
                    <input type="hidden" name="accepted_all" value="1">
                    <button class="submit" type="submit" id="cookieee__apply">Принять</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
