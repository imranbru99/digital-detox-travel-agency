@extends('layouts.app')

@section('title', 'Stillwire Detox Travel')
@section('meta_description', 'Asheville detox retreats with unplug boards, lodging windows, and screen-free holds on one chart - not a brochure that still pings every morning.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Stillwire<br>Detox Travel</h1>
        <p>Asheville detox retreats with unplug boards, lodging windows, and screen-free holds on one chart - not a brochure that still pings every morning.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a detox retreat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse detox services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Stillwire provides unplug briefs, lodging-match desks, retreat stacks, kit routing, transfer logistics, and trip-week support across Asheville digital detox corridors.</p>
        <div class="grid-3">
            @foreach([
                ['unplug-brief','Unplug Brief','Signal limits and dates first.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-match-desk','Lodging Match Desk','Signal notes before tickets.','https://images.unsplash.com/photo-1470071459601-9b1fc9afed56?auto=format&fit=crop&w=1600&q=80'],
                ['retreat-stack','Retreat Stack','Days through last screen-free evening.','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Asheville guests choose Stillwire</h2>
        <p class="lede">A digital detox travel agency that treats unplug briefs, lodging desks, and retreat logistics as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Unplug boards that stick</h3>
                <p>Signal limits and lodging notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Lodging windows that do not drift</h3>
                <p>Retreat holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run detox ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Stillwire ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>27</strong> Detox retreats in pipeline</div>
                    <div class="metric"><strong>$390k</strong> Booking pipeline</div>
                    <div class="metric"><strong>11</strong> Open brief slots</div>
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
