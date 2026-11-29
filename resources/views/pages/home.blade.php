@extends('layouts.app')

@section('title', 'Askmere Proposal Journeys')
@section('meta_description', 'Sedona proposal trips with secrecy boards, overlook windows, and ring holds on one chart - not a text thread that spoils the moment.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Askmere<br>Proposal Journeys</h1>
        <p>Sedona proposal trips with secrecy boards, overlook windows, and ring holds on one chart - not a text thread that spoils the moment.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a proposal trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse proposal services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Askmere provides secrecy briefs, overlook-match desks, moment stacks, kit routing, lodging logistics, and proposal-day support across Sedona proposal corridors.</p>
        <div class="grid-3">
            @foreach([
                ['secrecy-brief','Secrecy Brief','Dates and cover story first.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['overlook-match-desk','Overlook Match Desk','Lighting notes before tickets.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['moment-stack','Moment Stack','Timeline through the ask.','https://images.unsplash.com/photo-1454497403536-31047c4ead11?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Sedona proposers choose Askmere</h2>
        <p class="lede">A proposal trip planner that treats secrecy briefs, overlook desks, and ring logistics as one continuum proposers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Secrecy boards that stick</h3>
                <p>Overlooks and timing notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Overlook windows that do not drift</h3>
                <p>Ring holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run proposal ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Askmere ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>29</strong> Proposal trips in pipeline</div>
                    <div class="metric"><strong>$495k</strong> Booking pipeline</div>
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
