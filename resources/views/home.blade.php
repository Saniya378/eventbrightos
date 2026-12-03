@extends('layouts.app')

@section('title', 'Eventbrightos — Bespoke Event Planning & Design')
@section('meta_description', 'Eventbrightos crafts tailored weddings, corporate conferences, galas, and private celebrations with thoughtful design and seamless execution.')

@section('content')
    @include('partials.home.hero')
    @include('partials.home.trust-strip', ['trustItems' => $trustItems])
    @include('partials.home.services', ['services' => $services])
    @include('partials.home.about')
    @include('partials.home.portfolio', ['portfolioItems' => $portfolioItems])
    @include('partials.home.transformation')
    @include('partials.home.moodboard-switcher')
    @include('partials.home.experience')
    @include('partials.home.budget-estimator')
    @include('partials.home.features', ['features' => $features])
    @if (!empty($testimonials))
        @include('partials.home.testimonials', ['testimonials' => $testimonials])
    @endif
    @include('partials.home.video-gallery', ['featuredVideos' => $featuredVideos])
    @include('partials.home.cta-banner')
@endsection
