<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        @isset($eyebrow)
            <div class="pill">{{ $eyebrow }}</div>
        @endisset
        <h1 class="section-title mt-2 mb-0">{{ $title }}</h1>
        @isset($description)
            <p class="text-secondary mb-0 mt-2">{{ $description }}</p>
        @endisset
    </div>
    @isset($actions)
        <div>{!! $actions !!}</div>
    @endisset
</div>
