@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Askmere provides secrecy briefs, overlook-match desks, moment stacks, kit routing, lodging logistics, and proposal-day support across Sedona proposal corridors.</p>
        <div class="grid-3">
            @foreach([
                ['secrecy-brief','Secrecy Brief','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['overlook-match-desk','Overlook Match Desk','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['moment-stack','Moment Stack','https://images.unsplash.com/photo-1454497403536-31047c4ead11?auto=format&fit=crop&w=1600&q=80'],
                ['kit-routing','Kit Routing','https://images.unsplash.com/photo-1483921029232-fee224664db7?auto=format&fit=crop&w=1600&q=80'],
                ['lodging-logistics','Lodging Logistics','https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80'],
                ['proposal-day-support','Proposal-Day Support','https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1600&q=80'],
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
