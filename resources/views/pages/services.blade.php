@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stillwire provides unplug briefs, lodging-match desks, retreat stacks, kit routing, transfer logistics, and trip-week support across Asheville digital detox corridors.</p>
        <div class="grid-3">
            @foreach([
                ['unplug-brief','Unplug Brief','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-match-desk','Lodging Match Desk','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
                ['retreat-stack','Retreat Stack','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
                ['kit-routing','Kit Routing','https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1600&q=80'],
                ['transfer-logistics','Transfer Logistics','https://images.unsplash.com/photo-1513836279014-a523b8a59a2b?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1448375240586-654809631973?auto=format&fit=crop&w=1600&q=80'],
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
