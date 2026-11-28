@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Bloomwright designs wedding installations, daily arrangements, corporate subscriptions, funeral tributes, event rentals, and same-day delivery across the Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['wedding-florals','Wedding Florals','https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1600&q=80'],
                ['daily-arrangements','Daily Arrangements','https://images.unsplash.com/photo-1487530811176-3780da1762ab?auto=format&fit=crop&w=1600&q=80'],
                ['bloom-subscriptions','Bloom Subscriptions','https://images.unsplash.com/photo-1563241527-3004b7be0ffd?auto=format&fit=crop&w=1600&q=80'],
                ['sympathy-tributes','Sympathy Tributes','https://images.unsplash.com/photo-1455659817273-f96807726540?auto=format&fit=crop&w=1600&q=80'],
                ['event-installs','Event Installs','https://images.unsplash.com/photo-1526047932273-341f2a7631f9?auto=format&fit=crop&w=1600&q=80'],
                ['same-day-delivery','Same-Day Delivery','https://images.unsplash.com/photo-1468327768560-75b6307e5747?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
