@extends('layouts.app')
@section('app.content')
    <x-hero.hero/>

    <x-services::homepage-services/>

    <x-about.about-index/>

    <x-sale::active-component/>

    <x-news::last-news-component/>

@endsection
