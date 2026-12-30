<div class="bike-card h-100">
    <a href="{{ route('bikes.show', $bike) }}" class="bike-photo">
        @if($bike->primaryImage)
            <img src="{{ Storage::url($bike->primaryImage->image_path) }}" alt="{{ $bike->title }}">
        @else
            <div class="no-image">🏍</div>
        @endif

        @if($bike->featured)
            <span class="featured-tag">Featured</span>
        @endif
    </a>

    <div class="p-3">
        <div class="text-muted small">{{ $bike->brand?->name }} • {{ $bike->year }}</div>
        <h5 class="mt-1">
            <a class="bike-title" href="{{ route('bikes.show', $bike) }}">{{ $bike->title }}</a>
        </h5>
        <div class="spec-line">
            {{ $bike->engine_cc }} CC · {{ number_format($bike->mileage ?? 0) }} km · {{ ucfirst($bike->condition) }}
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <strong class="price">৳{{ number_format($bike->price) }}</strong>
            <a class="btn btn-sm btn-outline-dark" href="{{ route('bikes.show', $bike) }}">Details</a>
        </div>
    </div>
</div>