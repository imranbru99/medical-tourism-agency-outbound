@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crosscare provides case briefs, hospital-match desks, travel itinerary stacks, records packet routing, companion logistics, and travel-week support for Houston patients going abroad for care.</p>
        <div class="grid-3">
            @foreach([
                ['case-brief','Case Brief','https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1600&q=80'],
                ['hospital-match-desk','Hospital Match Desk','https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80'],
                ['travel-itinerary-stack','Travel Itinerary Stack','https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=1600&q=80'],
                ['records-packet-routing','Records Packet Routing','https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1600&q=80'],
                ['companion-logistics','Companion Logistics','https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1600&q=80'],
                ['travel-week-support','Travel-Week Support','https://images.unsplash.com/photo-1515542622106-78bda8ba0e5d?auto=format&fit=crop&w=1600&q=80'],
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
