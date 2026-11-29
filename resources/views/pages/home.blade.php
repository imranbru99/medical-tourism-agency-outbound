@extends('layouts.app')

@section('title', 'Crosscare Outbound Medical Travel')
@section('meta_description', 'Houston outbound medical travel with case boards, hospital windows, and flight holds on one chart - not a shared inbox that loses the next clearance call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Crosscare<br>Outbound Medical Travel</h1>
        <p>Houston outbound medical travel with case boards, hospital windows, and flight holds on one chart - not a shared inbox that loses the next clearance call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan an outbound case</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse travel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crosscare provides case briefs, hospital-match desks, travel itinerary stacks, records packet routing, companion logistics, and travel-week support for Houston patients going abroad for care.</p>
        <div class="grid-3">
            @foreach([
                ['case-brief','Case Brief','Procedure and destination captured first.','https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1600&q=80'],
                ['hospital-match-desk','Hospital Match Desk','Clearance before tickets.','https://images.unsplash.com/photo-1513885535751-8b9238bd345a?auto=format&fit=crop&w=1600&q=80'],
                ['travel-itinerary-stack','Travel Itinerary Stack','Flights through recovery stay.','https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Houston patients choose Crosscare</h2>
        <p class="lede">An outbound medical tourism agency that treats case briefs, hospital matching, and travel logistics as one continuum patients can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Case boards that stick</h3>
                <p>Records and hospital notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Travel windows that do not drift</h3>
                <p>Flight holds sit beside clearance clocks.</p>
            </div>
            <div class="panel">
                <h3>ERP-run travel ops</h3>
                <p>Cases, document packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Crosscare ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>33</strong> Outbound cases in pipeline</div>
                    <div class="metric"><strong>$1.2M</strong> Case pipeline</div>
                    <div class="metric"><strong>14</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
