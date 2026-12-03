@extends('layouts.app')

@section('title', 'Video Gallery — Eventbrightos')
@section('meta_description', 'Watch official Eventbrightos YouTube Shorts in our Video Gallery, or open each highlight directly on YouTube.')

@section('content')
    @include('partials.page-header', [
        'eyebrow' => 'VIDEO GALLERY',
        'title' => 'Eventbrightos highlights.',
        'subtitle' => 'Watch our playable official Eventbrightos YouTube Shorts below as you scroll.',
        'currentLabel' => 'Video Gallery',
    ])

    <section class="eb-section eb-bg-white">
        <div class="container">
            <div class="row g-4 justify-content-center">
                @foreach ($videos as $video)
                    <div class="col-sm-6 col-lg-3 eb-reveal eb-reveal-delay-{{ min($loop->iteration, 3) }}">
                        @include('partials.video-card', ['video' => $video, 'enableScrollAutoplay' => true])
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.home.cta-banner')
@endsection

@push('scripts')
    <script src="{{ asset('js/videos-autoplay.js') }}"></script>
@endpush
