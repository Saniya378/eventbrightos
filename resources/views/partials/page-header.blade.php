<section class="eb-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb eb-breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @if (!empty($parentLabel) && !empty($parentUrl))
                    <li class="breadcrumb-item"><a href="{{ $parentUrl }}">{{ $parentLabel }}</a></li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $currentLabel ?? $title }}</li>
            </ol>
        </nav>

        <p class="eb-eyebrow mb-2">{{ $eyebrow }}</p>
        <h1 class="eb-page-title mb-3">{{ $title }}</h1>
        @if (!empty($subtitle))
            <p class="eb-page-subtitle mb-0">{{ $subtitle }}</p>
        @endif
    </div>
</section>
