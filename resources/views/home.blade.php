@extends('layouts.app')

@section('title', 'Eventbrightos — Bespoke Event Planning & Design')

@section('content')
    @include('partials.home.hero')
    @include('partials.home.trust-strip', ['trustItems' => $trustItems])
    @include('partials.home.services', ['services' => $services])
    @include('partials.home.about')
    @include('partials.home.portfolio', ['portfolioItems' => $portfolioItems])
    @include('partials.home.features', ['features' => $features])
    @include('partials.home.testimonials', ['testimonials' => $testimonials])
    @include('partials.home.cta-banner')
@endsection
