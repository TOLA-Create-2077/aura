@extends('layouts.app')

@section('title', 'Private Events - AURA')

@push('styles')
<style>
    :root {
        --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        --aura-bg: #0c3a2b;
    }
    html.lenis, html.lenis body { height: auto; }
    html.lenis { scroll-behavior: auto !important; }
    .lenis.lenis-stopped { overflow: hidden; }

    /* ---------- Type ---------- */
    .hero-title { font-size: clamp(2rem, 3.6vw, 3.2rem); line-height: 1.06; letter-spacing: -0.015em; }
    .sec-title  { font-size: clamp(2rem, 4vw, 3.2rem);  line-height: 1.15; letter-spacing: -0.01em; }
    .body-copy  { line-height: 1.7; letter-spacing: 0.005em; }
    .intro-lead { font-size: 1rem; line-height: 1.5; }
    @media (min-width: 640px)  { .intro-lead { font-size: 1.05rem; text-align: justify; text-justify: inter-word; } }
    @media (min-width: 1024px) { .intro-lead { font-size: clamp(.9rem, 1.15vw, 1.2rem); line-height: 1.5; } }

    @media (min-width: 1024px) {
        html:not(.hdr-solid) header {
            background: transparent !important; background-color: transparent !important;
            -webkit-backdrop-filter: none !important; backdrop-filter: none !important;
            box-shadow: none !important; border-color: transparent !important;
        }
    }

    .aura-dark { position: relative; background-color: var(--aura-bg); }

    .aura-dark::before,
    .space-sec::before,
    .pe-hero-band::before {
        content: ""; position: absolute; inset: 0; z-index: 0; pointer-events: none;
        background: url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp") 0 0 / 320px 320px repeat;
        mix-blend-mode: soft-light;
        opacity: .12;
    }

    /* ---------- Reveal / entrance ---------- */
    [data-reveal] {
        opacity: 0;
        transform: translate3d(0, 14px, 0);
        transition: opacity .85s var(--ease-out), transform .85s var(--ease-out);
        transition-delay: var(--d, 0ms);
    }
    [data-reveal="fade"] { transform: none; }
    [data-reveal="line"] { transform: scaleX(.4); transform-origin: center; }
    [data-reveal].in { opacity: 1; transform: none; }

    @keyframes hero-in { from { opacity: 0; transform: translate3d(0, 14px, 0); } to { opacity: 1; transform: none; } }
    .hero-in { opacity: 0; animation: hero-in .85s var(--ease-out) forwards; animation-delay: var(--d, 0ms); }

    @keyframes kb { from { transform: scale(1); } to { transform: scale(1.12); } }
    .kb-breathe { animation: kb 6s ease-in-out infinite alternate; will-change: transform; }
    .space-sec:not(.vis) .kb-breathe { animation-play-state: paused; }

    @keyframes nudge { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(6px); } }
    .nudge { animation: nudge 2.2s ease-in-out infinite; }

    /* ---------- Shared UI ---------- */
    .btn {
        display: inline-flex; align-items: center; justify-content: center;
        padding: .75rem 1.75rem; border-radius: 9999px;
        font-size: .875rem; letter-spacing: .025em;
        transition: all .3s;
    }
    @media (min-width: 640px) { .btn { font-size: 1rem; } }
    .btn:hover  { transform: translateY(-2px); }
    .btn:active { transform: scale(.95); }
    .btn-cream { background: #f4f1ea; color: #14241e; font-weight: 600; box-shadow: 0 4px 8px -2px rgba(0,0,0,.25); }
    .btn-cream:hover { background: #fff; box-shadow: 0 10px 18px -6px rgba(0,0,0,.35); }
    .btn-ghost { border: 1px solid rgba(255,255,255,.4); background: rgba(255,255,255,.05); color: #fff; font-weight: 500; }
    .btn-ghost:hover { border-color: #fff; background: rgba(255,255,255,.1); }
    .btn-green { background: #0b3b2d; color: #fff; font-weight: 500; }
    .btn-green:hover { background: #10503c; box-shadow: 0 10px 18px -6px rgba(0,0,0,.35); }

    .ic {
        width: 2.5rem; height: 2.5rem; flex-shrink: 0; border-radius: 9999px;
        display: flex; align-items: center; justify-content: center;
        background: #f4f1ea; color: #0b2a20; font-size: .875rem;
    }
    
    /* បានដកចេញនូវ .arrow ទាំងអស់ */

    /* ---------- Space sections ---------- */
    .space-sec { position: relative; background-color: var(--aura-bg); }
    .space-sec .sec-text-col { position: relative; z-index: 2; }

    /* Photo card — fills the box, minimal crop */
    .space-img {
        --m: 0px;
        position: relative;
        margin: var(--m);
        border-radius: 0;
        isolation: isolate;
        overflow: hidden;
        background: #0c3a2b;
    }
    .fx-par {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }
    .fx-par img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;              /* fills the box */
        object-position: center;        /* keep subject centred → minimal perceived crop */
    }
    [data-hero-layer], [data-sec-text], [data-card] { will-change: transform, opacity; }

    @media (min-width: 1024px) {
        .space-sec { z-index: var(--z, 2); padding: 0; }
        .space-sec .space-img {
            align-self: center; min-height: 0;
            height: calc(100svh - var(--header-h, 0px) - 2 * var(--m));
        }
        .space-sec .sec-text-col { align-self: center; }
        .space-sec [data-reveal] { transform: translate3d(var(--sx, 28px), 0, 0); }
        .space-sec [data-reveal].in { transform: none; }
    }

    /* ---------- HERO ---------- */
    .pe-sticky-hero {
        position: sticky; top: 0; z-index: 1;
        width: 100%; height: 100vh; height: 100svh; min-height: 580px;
        overflow: hidden; background-color: var(--aura-bg);
        display: flex; flex-direction: column;
    }
    .pe-hero-band { position: relative; z-index: 10; background-color: var(--aura-bg); }
    .pe-hero-band::before {
        -webkit-mask-image: linear-gradient(to bottom, transparent 0, #000 110px);
        mask-image: linear-gradient(to bottom, transparent 0, #000 110px);
    }
    .space-sec { z-index: var(--z, 2); }

    @media (min-width: 1024px) and (max-height: 800px) {
        .space-sec [data-sec-text] { padding-top: 1.5rem; padding-bottom: 1.5rem; }
        .space-sec .sec-title { font-size: clamp(1.8rem, 3.2vw, 2.6rem); margin-bottom: 1rem; }
        .space-sec [data-sec-text] .body-copy { font-size: 15px; margin-bottom: .75rem; }
    }

    /* ---------- Marquee ---------- */
    .marquee-container { position: relative; width: 100%; overflow: hidden; cursor: grab; user-select: none; -webkit-user-select: none; touch-action: pan-y pinch-zoom; }
    .marquee-container.is-dragging { cursor: grabbing; }
    .aura-marquee-track { display: flex; align-items: stretch; width: max-content; will-change: transform; }
    .aura-marquee-set { display: flex; flex-shrink: 0; gap: 8px; padding-right: 8px; }
    @media (min-width: 640px) { .aura-marquee-set { gap: 12px; padding-right: 12px; } }
    .occ img { transition: transform .8s var(--ease-out); pointer-events: none; -webkit-user-drag: none; }
    .occ:hover img { transform: scale(1.04); }

    /* ---------- Cream enquiry ---------- */
    .aura-cream-pattern { position: relative; overflow: hidden; background-color: #efeee2; }
    .aura-cream-pattern::before {
        content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 0;
        background: url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp") top left / 360px 360px repeat;
        -webkit-mask-image: radial-gradient(ellipse at center, transparent 15%, black 65%);
        mask-image: radial-gradient(ellipse at center, transparent 15%, black 65%);
        opacity: .5; filter: brightness(.8) contrast(1.2);
    }
    .aura-cream-pattern > .cream-inner, .aura-cream-pattern > svg { position: relative; z-index: 1; }
    .aura-cream-pattern > svg { position: absolute; }

    .fld-label { display: block; font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: #55605a; font-weight: 600; }
    .fld {
        width: 100%; background: transparent; border: 0; border-bottom: 1px solid #b8bdb0; border-radius: 0;
        padding: .8rem 0; font-size: 16px; line-height: 1.5; color: #14241e; outline: none;
        transition: border-color .25s ease;
    }
    .fld::placeholder { color: #82897f; font-size: 15px; }
    .fld:focus { border-bottom-color: #0b3b2d; }
    select.fld {
        appearance: none; -webkit-appearance: none; padding-right: 1.6rem;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%2355605a' stroke-width='1.5'/%3E%3C/svg%3E") no-repeat right .2rem center;
    }
    .form-h { font-size: .75rem; letter-spacing: .22em; text-transform: uppercase; font-weight: 600; color: #10231e; margin-bottom: 2rem; }
    @media (min-width: 640px) { .form-h { font-size: .875rem; } }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal], .hero-in { opacity: 1 !important; transform: none !important; animation: none !important; transition: none !important; }
        .kb-breathe, .nudge { animation: none !important; transform: none !important; }
        .occ img { transition: none !important; }
        html { scroll-behavior: auto; }
    }
</style>
@endpush

@section('content')
@php
    $r2 = 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura';
    $g  = fn ($f) => $r2 . '/gallery/' . $f . '.webp';
    $hero = $r2 . '/Hero/private-event-garden-party-1280.webp';

    $occasions = [
        ['Promotional Events',    'Product launches and brand activations and announcements.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/private-event-grab-sangkran-night-1280.webp'],
        ['Team Celebrations',     'Welcome and farewell parties, onboarding and recruitment days.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/private-event-team-dinner-table-1280.webp'],
        ['Networking Nights',     'Cocktails in hand, city views all around.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/gallery/6%20(1).webp'],
        ['Birthday Nights',       'Karaoke, custom menus and a night that runs late.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/32-meeting-and-event-1280.webp'],
        ['Large Corporate Events','Year-end and Christmas parties, festivals and company milestones.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/private-event-year-end-party-toast-1280.webp'],
        ['Business & Networking', 'Client dinners, nights and industry mixers.', 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/private-event-bubbles-networking-800.webp'],
    ];

    $spaces = [
    ['id' => 'venue', 'title' => 'The whole venue',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/hero-slide-3-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/Screenshot%202026-12-10%20141313.webp'
     ],
     'chips' => [['fa-user-group','160 Seated'], ['fa-people-group','250 - 300 Standing']],
     'paras' => ['Two levels, five spaces, from intimate private dining functions to large scale corporate parties.',
                 'Every space on both levels, with the stage, the bar and the kitchen, reserved for your guests alone. Your logo at the door, and no other guests but yours.'],
     'highlight' => 'Planning a large company party or celebration? Make the whole venue yours for a special night.',
     'best' => null, 'cta' => 'Enquire on Venue Buyout'],

    ['id' => 'pavilion', 'title' => 'AURA Pavilion',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/19-venue-image-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/pavilion-private-celebration-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/pavilion-chef-carving-1920.webp'
     ],
     'chips' => [['fa-user-group','Up to 25 Seated'], ['fa-snowflake','Air-conditioned'], ['fa-microphone','KTV'], ['fa-tv','Large LED TV (75")'], ['fa-lightbulb','Custom Lighting']],
     'paras' => ['Our principal indoor private room, tucked away from the bustle. Set it as one long table or in cabaret-style clusters, with a 75" LED TV for presentations and karaoke for later in the night.'],
     'best' => 'Private dining, VIP groups, business dinners, intimate celebrations, karaoke nights, banquets'],

    ['id' => 'terrasse', 'title' => 'The Terrasse',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/25-venue-image-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/terrasse-long-tables-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/22-venue-image-1280.webp'
     ],
     'chips' => [['fa-user-group','20 Seated'], ['fa-umbrella','Covered'], ['fa-lock','Semi-private']],
     'paras' => ['Long tables under a Khmer-timber pergola, just off the main dining floor, with a direct view of the event stage. Private enough for intimate conversations, and it combines seamlessly with the Main Deck for bigger nights.'],
     'best' => 'Client dinners, team gatherings, happy hours'],

    ['id' => 'deck', 'title' => 'The Main Deck',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/main-deck-open-air-floor-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/main-deck-band-corner-toast-1280.webp'
     ],
     'chips' => [['fa-user-group','60 Seated'], ['fa-umbrella','Semi-covered'], ['fa-fan','Fan-cooled'], ['fa-music','Band Stage']],
     'paras' => ['The heart of AURA: our central dining floor, wrapped around the bar and the live band stage. It is built for bigger nights, with speeches, awards and music on one floor. Table setups are fully customizable to suit your event.'],
     'best' => 'Company parties, product launches, networking events, concerts, buffet dining, happy hours & live music'],

    ['id' => 'rooftop', 'title' => 'Upper Rooftop',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/upper-rooftop-wing-day-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/20-venue-image-1280.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/upper-rooftop-wing-louvres-1280.webp'
     ],
     'chips' => [['fa-user-group','41 Seated'], ['fa-umbrella','Covered'], ['fa-fan','Fan-cooled']],
     'paras' => ['One floor up, two covered wings sit apart from the main floor. Take one for an intimate business function, or both for a team party. If the weather turns, they become the rain plan.'],
     'best' => 'Private groups, intimate business dinners, team parties, banquets, flexible table set-ups'],

    ['id' => 'bar', 'title' => 'Bar Area',
     'images' => [
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/main-deck-bar-night-960.webp',
        'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/main-deck-bar-day-960.webp'
     ],
     'chips' => [['fa-user-group','Up to 10 Seated'], ['fa-people-group','50 Standing']],
     'paras' => ['The Main Deck bar, wrapped in greenery and city views. A relaxed, sociable setting built for drinks in hand and easy conversation, with a mix of bar seating, standing tables and customizable free space to mingle.'],
     'best' => 'Happy hours, networking nights, cocktail receptions'],
];
    $services = [
        ['fa-wifi','Free WiFi'], ['fa-car-side','Free Valet Parking'], ['fa-tv','Large LED TV (75")'], ['fa-clipboard-check','Dedicated Event Planner'],
        ['fa-volume-high','Hi-Fi Sound System'], ['fa-table-cells-large','Customizable Layout'], ['fa-camera','Event Photography'], ['fa-microphone','In-House Karaoke (KTV)'],
        ['fa-seedling','Elegant Table Styling'], ['fa-book-open','Custom Menu & Place Cards'], ['fa-music','Live Music / MC Stage'], ['fa-lightbulb','Bespoke LED Venue Lighting'],
    ];
    $times = ['11:30 AM','12:00 PM','01:00 PM','02:00 PM','03:00 PM','04:00 PM','05:00 PM','06:00 PM','07:00 PM','08:00 PM','09:00 PM','10:00 PM'];
@endphp

<div class="w-full overflow-x-clip">

    <div class="aura-dark">

        <div id="spacesWrap" class="relative">

            <!-- 1. HERO -->
            <section class="pe-sticky-hero">
                <div class="relative flex-1 min-h-0 w-full overflow-hidden">
                    <img src="{{ $hero }}" alt="Private events at AURA" fetchpriority="high" draggable="false" class="kb-breathe absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-black/10 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 h-[60%] bg-gradient-to-t from-[#0c3a2b] via-[#0c3a2b]/70 to-transparent"></div>

                    <div class="relative z-10 h-full flex flex-col justify-end px-6 sm:px-12 lg:px-[4%] pt-28 pb-12 sm:pb-16 lg:pb-20">
                        <h1 class="hero-in font-serif-editorial hero-title text-white drop-shadow-lg" style="--d:180ms">Private Events</h1>
                    </div>
                </div>

                <div class="pe-hero-band w-full px-6 sm:px-12 lg:px-[4%] pt-4 pb-9 sm:pb-10">
                    <div class="relative z-[1] lg:max-w-[1400px]">
                        <p class="hero-in font-serif-editorial intro-lead leading-[1.45] text-[#f4f1ea]" style="--d:320ms">
                            At AURA, we craft private events that leave a lasting mark on every guest. From cocktail receptions and corporate parties to milestone celebrations to networking events, our indoor &amp; open-air spaces and dedicated events team adapt to every occasion — Discover a night of warm, Khmer-rooted hospitality in the heart of Phnom Penh's CBD.
                        </p>
                        <p class="hero-in mt-3 text-[13px] sm:text-sm body-copy text-[#dce4df]/80" style="--d:450ms">
                            Full venue buyouts available. Check out our unique spaces below.
                        </p>
                        <div class="hero-in mt-5 flex flex-wrap items-center gap-3" style="--d:580ms">
                            <a href="#enquire" class="btn btn-cream !py-2.5 !px-6 !text-sm">Enquire</a>
                            <a href="tel:+85592663389" class="btn btn-ghost !py-2.5 !px-6 !text-sm">Call Now</a>
                            <a href="{{ asset('files/aura-events-brochure.pdf') }}" target="_blank" rel="noopener" class="ml-1 text-white text-sm font-medium border-b border-white/70 pb-0.5 hover:border-white transition">View Brochure</a>
                        </div>
                    </div>

                    <a href="#venue" aria-label="Scroll down" class="hero-in absolute bottom-3.5 left-1/2 -translate-x-1/2 z-10 text-white/80 hover:text-white" style="--d:900ms">
                        <i class="fa-solid fa-chevron-down nudge"></i>
                    </a>
                </div>
            </section>

            <!-- 2. VENUE SPACES -->
            <div id="spaces">
            @foreach ($spaces as $k => $s)
                @php $imgLeft = $k % 2 === 0; $n = count($s['images']); @endphp
                <section id="{{ $s['id'] }}" data-space @if($k === 0) data-space-first @endif
                         style="--sx: {{ $imgLeft ? '28px' : '-28px' }}; --z: {{ $k + 2 }}; --cols: 1fr 1fr"
                         class="space-sec {{ $k === 0 ? 'space-first' : '' }} {{ $k === count($spaces) - 1 ? 'space-last' : '' }} grid grid-cols-1 lg:grid-cols-[var(--cols)] lg:grid-rows-1">
                    <div data-card data-side="{{ $imgLeft ? -1 : 1 }}"
                         x-data="{ i: 0, n: {{ $n }}, go(k) { this.i = (k + this.n) % this.n } }"
                         class="space-img group min-h-[60svh] lg:min-h-0 {{ $imgLeft ? '' : 'lg:order-2' }}">
                        <div data-par class="fx-par">
                            @foreach ($s['images'] as $j => $src)
                                <img src="{{ $src }}"
                                     alt="{{ $s['title'] }} {{ $j + 1 }}"
                                     loading="{{ $j === 0 ? 'eager' : 'lazy' }}"
                                     decoding="async"
                                     draggable="false"
                                     x-show="i === {{ $j }}"
                                     x-transition.opacity.duration.700ms
                                     class="absolute inset-0 w-full h-full object-cover object-center"
                                     @if($j > 0) style="display:none" @endif>
                            @endforeach
                        </div>
                        {{-- ប៊ូតុងព្រួញ < និង > ត្រូវបានដកចេញនៅទីនេះ --}}
                        @if ($n > 1)
                            <div class="absolute z-10 bottom-5 left-1/2 -translate-x-1/2 flex gap-2.5">
                                @for ($d = 0; $d < $n; $d++)
                                    <button @click="go({{ $d }})" aria-label="Photo {{ $d + 1 }}" class="w-2 h-2 rounded-full transition-all duration-300"
                                            :class="i === {{ $d }} ? 'bg-white scale-125' : 'bg-white/45 hover:bg-white/75'"></button>
                                @endfor
                            </div>
                        @endif
                    </div>

                    <div class="sec-text-col flex items-center {{ $imgLeft ? '' : 'lg:order-1' }}">
                        <div data-sec-text class="w-full max-w-2xl px-6 sm:px-12 lg:px-16 xl:px-24 py-12 sm:py-16 mx-auto">
                            <h2 data-reveal class="font-serif-editorial sec-title text-[#f4f1ea] mb-6">{{ $s['title'] }}</h2>

                            <div class="flex flex-wrap gap-x-8 gap-y-4 mb-7">
                                @foreach ($s['chips'] as $c)
                                    <span data-reveal style="--d:{{ 100 + $loop->index * 70 }}ms" class="inline-flex items-center gap-3">
                                        <span class="ic"><i class="fa-solid {{ $c[0] }}"></i></span>
                                        <span class="text-xs sm:text-sm tracking-[0.18em] uppercase font-medium text-white">{{ $c[1] }}</span>
                                    </span>
                                @endforeach
                            </div>

                            @foreach ($s['paras'] as $p)
                                <p data-reveal style="--d:{{ 250 + $loop->index * 90 }}ms" class="text-base sm:text-[17px] body-copy text-[#dce4df]/90 mb-5">{{ $p }}</p>
                            @endforeach

                            @if (!empty($s['highlight']))
                                <p data-reveal style="--d:380ms" class="text-base sm:text-[17px] body-copy text-white font-medium mb-7">{{ $s['highlight'] }}</p>
                            @endif

                            @if (!empty($s['best']))
                                <p data-reveal style="--d:380ms" class="text-sm sm:text-base body-copy text-[#dce4df]/90">
                                    <span class="text-white text-xs tracking-[0.2em] uppercase font-semibold mr-2">Best for</span>{{ $s['best'] }}
                                </p>
                            @endif

                            @if (!empty($s['cta']))
                                <div data-reveal style="--d:480ms">
                                    <a href="#enquire" class="btn btn-cream mt-3 !px-8 !py-3.5">{{ $s['cta'] }}</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>
            @endforeach
            </div>
        </div>

        <!-- 3. OCCASIONS -->
        <section class="relative py-16 sm:py-24 overflow-hidden">
            <div data-fade-out class="text-center mb-10 sm:mb-14">
                <p data-reveal class="text-xs sm:text-sm tracking-[0.3em] uppercase text-[#dce4df]/90">Occasions</p>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial sec-title text-[#f4f1ea] mt-4">Whatever the occasion</h2>
                <div data-reveal="line" style="--d:250ms" class="w-12 h-[1.5px] bg-[#3b7a62] mx-auto mt-6"></div>
            </div>

            <div data-reveal="fade" class="marquee-container px-1.5 sm:px-2" id="marqueeContainer">
                <div class="aura-marquee-track" id="marqueeTrack">
                    @for ($copy = 0; $copy < 3; $copy++)
                        <div class="aura-marquee-set" @if($copy > 0) aria-hidden="true" @endif>
                            @foreach ($occasions as $o)
                                <article class="occ relative w-[320px] sm:w-[450px] lg:w-[560px] h-[220px] sm:h-[300px] lg:h-[380px] shrink-0 overflow-hidden bg-[#0c3a2b] rounded-xl">
                                    <img src="{{ $o[2] }}" alt="{{ $o[0] }}" loading="{{ $copy === 0 ? 'eager' : 'lazy' }}" decoding="async" draggable="false" class="absolute inset-0 w-full h-full object-cover object-center">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0c3a2b] via-[#0c3a2b]/30 to-transparent pointer-events-none"></div>
                                    <div class="absolute bottom-0 left-0 right-0 p-5 sm:p-7 pointer-events-none">
                                        <h3 class="font-serif-editorial text-xl sm:text-2xl text-white">{{ $o[0] }}</h3>
                                        <p class="mt-1.5 text-xs sm:text-sm body-copy text-[#dce4df]/95">{{ $o[1] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </section>

        <!-- 4. EVENT SERVICES -->
        <section class="relative px-6 sm:px-12 py-16 sm:py-24">
            <div class="max-w-6xl mx-auto">
                <div data-fade-out class="text-center mb-12 sm:mb-16">
                    <p data-reveal class="text-xs sm:text-sm tracking-[0.3em] uppercase text-[#dce4df]/90">Event Services</p>
                    <h2 data-reveal style="--d:100ms" class="font-serif-editorial sec-title text-[#f4f1ea] mt-4">Well-equipped to host<br class="hidden sm:block"> different event types</h2>
                    <p data-reveal style="--d:200ms" class="mt-5 text-base sm:text-lg body-copy text-[#dce4df]/90 max-w-2xl mx-auto">
                        AURA is set up as a flexible venue with modern infrastructure. Want to go further? Just let us know, we'll gladly arrange it.
                    </p>
                    <div data-reveal="line" style="--d:350ms" class="w-12 h-[1.5px] bg-[#3b7a62] mx-auto mt-7"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-8">
                    @foreach ($services as $sv)
                        <div data-reveal style="--d:{{ (($loop->index % 4) * 80) + (intdiv($loop->index, 4) * 60) }}ms" class="flex items-center gap-4 border-t border-white/15 py-7 sm:py-9">
                            <span class="ic"><i class="fa-solid {{ $sv[0] }}"></i></span>
                            <span class="font-serif-editorial text-lg sm:text-xl text-[#f4f1ea] leading-snug">{{ $sv[1] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <!-- 5. ENQUIRY FORM -->
    <section id="enquire" class="aura-cream-pattern px-6 sm:px-12 py-16 sm:py-24 scroll-mt-20">
        <svg class="hidden md:block top-8 right-8 lg:right-16 w-28 lg:w-40 rotate-[28deg]" viewBox="0 0 100 100" aria-hidden="true">
            <path d="M50 96C20 86 4 56 14 30 24 8 44 8 50 22 56 8 76 8 86 30c10 26-6 56-36 66Z" fill="#93b5a0"/>
            <path d="M50 22C56 8 76 8 86 30c10 26-6 56-36 66 10-20 12-48 0-74Z" fill="#c3c76f" fill-opacity=".55"/>
            <g fill="#efeee2"><ellipse cx="34" cy="38" rx="4" ry="6"/><ellipse cx="66" cy="38" rx="4" ry="6"/><ellipse cx="30" cy="60" rx="3.5" ry="5"/><ellipse cx="70" cy="60" rx="3.5" ry="5"/><path d="M14 46l20 6-19 4Z"/><path d="M86 46L66 52l19 4Z"/></g>
            <path d="M50 94V24" stroke="#efeee2" stroke-width="2" fill="none"/>
        </svg>

        <div class="cream-inner max-w-6xl mx-auto">
            <div data-fade-out class="text-center">
                <p data-reveal class="text-xs sm:text-sm tracking-[0.3em] uppercase text-[#55605a]">Event Enquiries</p>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial sec-title text-[#10231e] mt-3">Plan your event at AURA</h2>
            </div>
            <div class="h-px bg-[#cfcfc2] mt-10 mb-12"></div>

            <form onsubmit="auraEnquiry(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-x-12 gap-y-12">
                <div data-reveal class="lg:col-span-4">
                    <h3 class="form-h">Event Details</h3>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-7">
                        <div><label class="fld-label" for="f-date">Date</label><input class="fld" type="date" id="f-date" name="date"></div>
                        <div>
                            <label class="fld-label" for="f-time">Start time</label>
                            <select class="fld" id="f-time" name="time">
                                <option value="">Select</option>
                                @foreach ($times as $t)<option>{{ $t }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-span-2"><label class="fld-label" for="f-size">Group size (# of guests)</label><input class="fld" type="number" min="1" id="f-size" name="size" value="10"></div>
                        <div class="col-span-2"><label class="fld-label" for="f-type">Type of event</label><input class="fld" type="text" id="f-type" name="type" placeholder="e.g. year-end party, client dinner"></div>
                    </div>
                </div>

                <div data-reveal style="--d:120ms" class="lg:col-span-5">
                    <h3 class="form-h">Your Details</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-7">
                        <div><label class="fld-label" for="f-first">First name</label><input class="fld" type="text" id="f-first" name="first" placeholder="First name" required></div>
                        <div><label class="fld-label" for="f-last">Last name</label><input class="fld" type="text" id="f-last" name="last" placeholder="Last name"></div>
                        <div>
                            <label class="fld-label" for="f-phone">Phone number (optional)</label>
                            <div class="flex items-center gap-2 border-b border-[#b8bdb0] focus-within:border-[#0b3b2d] transition-colors">
                                <img src="https://flagcdn.com/kh.svg" alt="Cambodia" width="22" height="16" class="h-4 w-auto rounded-[2px]">
                                <span class="text-[16px] text-[#14241e]">+855</span>
                                <input class="fld !border-0" type="tel" id="f-phone" name="phone" placeholder="12 345678">
                            </div>
                        </div>
                        <div><label class="fld-label" for="f-email">Email address</label><input class="fld" type="email" id="f-email" name="email" placeholder="Your email"></div>
                        <div><label class="fld-label" for="f-company">Company (optional)</label><input class="fld" type="text" id="f-company" name="company" placeholder="Company name"></div>
                        <div>
                            <label class="fld-label" for="f-via">Contact via</label>
                            <select class="fld" id="f-via" name="via"><option value="">Select</option><option>Email</option><option>Mobile</option><option>WhatsApp</option><option>Telegram</option></select>
                        </div>
                    </div>
                </div>

                <div data-reveal style="--d:240ms" class="lg:col-span-3">
                    <h3 class="form-h">Message</h3>
                    <textarea name="message" rows="8" placeholder="Let us know what you have in mind — occasion, agenda, food &amp; drinks, special requests…"
                              class="w-full h-[220px] rounded-lg bg-black/[0.04] border border-[#d3d3c6] p-5 text-[15px] leading-relaxed text-[#14241e] placeholder-[#82897f] outline-none focus:border-[#0b3b2d] transition resize-none"></textarea>
                    <button type="submit" class="btn btn-green mt-6 w-full !py-4">Send Enquiry</button>
                </div>
            </form>

            <p class="mt-12 text-center text-sm body-copy text-[#4d5a54]">
                Or call us directly via
                <a href="tel:+85592663389" class="border-b border-[#4d5a54]/50 hover:border-[#0b3b2d]">+855 92 663 389</a>
                &middot;
                <a href="mailto:sales@auracambodia.asia" class="border-b border-[#4d5a54]/50 hover:border-[#0b3b2d]">sales@auracambodia.asia</a>
            </p>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
function auraEnquiry(e) {
    e.preventDefault();
    var f = new FormData(e.target), g = function (k) { return (f.get(k) || '').toString().trim(); };
    var lines = [
        'Event enquiry – AURA',
        'Date: ' + (g('date') || '-') + ' ' + g('time'),
        'Guests: ' + (g('size') || '-'),
        'Type of event: ' + (g('type') || '-'),
        'Name: ' + (g('first') + ' ' + g('last')).trim(),
        'Phone: ' + (g('phone') ? '+855 ' + g('phone') : '-'),
        'Email: ' + (g('email') || '-'),
        'Company: ' + (g('company') || '-'),
        'Contact via: ' + (g('via') || '-'),
        'Message: ' + (g('message') || '-')
    ];
    window.open('https://wa.me/85592663389?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
}

(function () {
    'use strict';
    var $ = function (sel) { return [].slice.call(document.querySelectorAll(sel)); };
    var reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var clamp = function (v, a, b) { return Math.max(a, Math.min(b, v)); };
    var root = document.documentElement;

    var dateEl = document.getElementById('f-date');
    if (dateEl) dateEl.min = new Date().toISOString().slice(0, 10);

    var HH = 0, vh = innerHeight || 800, wide = innerWidth >= 1024;
    function fitLead() {
        var el = document.querySelector('.intro-lead');
        if (!el) return;
        el.style.width = ''; el.style.textAlignLast = '';
        if (innerWidth < 1024) return;
        var B = el.clientWidth;
        function lines(w) {
            el.style.width = w + 'px';
            var lh = parseFloat(getComputedStyle(el).lineHeight) || parseFloat(getComputedStyle(el).fontSize) * 1.5;
            return Math.round(el.scrollHeight / lh);
        }
        if (!B || lines(B) > 3) { el.style.width = ''; return; }
        var lo = B * 0.3, hi = B;
        for (var k = 0; k < 14; k++) {
            var mid = (lo + hi) / 2;
            if (lines(mid) <= 3) hi = mid; else lo = mid;
        }
        el.style.width = Math.min(B, hi * 1.015).toFixed(1) + 'px';
        el.style.textAlignLast = 'justify';
    }

    function measure() {
        var h = 0;
        $('header, header *, nav').forEach(function (el) {
            var pos = getComputedStyle(el).position;
            if (pos !== 'fixed' && pos !== 'sticky') return;
            var r = el.getBoundingClientRect();
            if (r.top <= 1 && r.height < innerHeight / 2 && r.width > innerWidth * 0.8) h = Math.max(h, Math.round(r.bottom));
        });
        HH = h; vh = innerHeight || 800; wide = innerWidth >= 1024;
        root.style.setProperty('--header-h', h + 'px');
        fitLead();
        schedule();
    }

    var reveals = $('[data-reveal]');
    if ('IntersectionObserver' in window && !reduced) {
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        reveals.forEach(function (el) { io.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add('in'); });
    }

    var spaceEls = $('[data-space]');
    if ('IntersectionObserver' in window) {
        var vio = new IntersectionObserver(function (es) {
            es.forEach(function (en) { en.target.classList.toggle('vis', en.isIntersecting); });
        }, { rootMargin: '10% 0px' });
        spaceEls.forEach(function (el) { vio.observe(el); });
    } else {
        spaceEls.forEach(function (el) { el.classList.add('vis'); });
    }

    var lenis = null;
    if (!reduced && window.Lenis) {
        lenis = new Lenis({
            duration: 1.15,
            easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
            smoothWheel: true
        });
        $('a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (ev) {
                var sel = a.getAttribute('href');
                if (!sel || sel === '#') return;
                var t = document.querySelector(sel);
                if (t) { ev.preventDefault(); lenis.scrollTo(t, { offset: -(HH + 8) }); }
            });
        });
    }

    var enquireEl  = document.getElementById('enquire'), hdrSolid = false;
    var fades  = $('[data-fade-out]');
    var cards  = $('[data-card]');
    var EASE = 0.12, rafPending = false;

    function ease(el, key, target, k, eps) {
        var v = el[key];
        if (v === undefined) { el[key] = target; return false; }
        var d = target - v;
        if (Math.abs(d) > eps) { el[key] = v + d * k; return true; }
        el[key] = target; return false;
    }
    function readRects(list) { for (var i = 0; i < list.length; i++) list[i]._r = list[i].getBoundingClientRect(); }

    function frame() {
        rafPending = false;
        if (document.hidden || reduced) return;
        var i, el, r, moving = false;

        readRects(fades); readRects(cards);

        if (enquireEl) {
            var solid = enquireEl.getBoundingClientRect().top <= HH + 1;
            if (solid !== hdrSolid) { hdrSolid = solid; root.classList.toggle('hdr-solid', solid); }
        }

        for (i = 0; i < fades.length; i++) {
            el = fades[i]; r = el._r;
            if (r.bottom < -80 || r.top > vh) continue;
            var tgt = clamp((r.top + r.height / 2) / (vh * 0.4), 0, 1);
            if (ease(el, '_o', tgt, EASE, 0.001)) moving = true;
            if (el._o > 0.995) { el.style.opacity = ''; el.style.transform = ''; }
            else { el.style.opacity = el._o.toFixed(3); el.style.transform = 'translate3d(0,' + ((el._o - 1) * 32).toFixed(1) + 'px,0)'; }
        }

        for (i = 0; i < cards.length; i++) {
            el = cards[i]; r = el._r;
            if (r.bottom < -120 || r.top > vh + 200) continue;
            var ei = 1 - Math.pow(1 - clamp((vh - r.top) / (vh * 0.65), 0, 1), 3);
            if (ease(el, '_e', ei, 0.14, 0.001)) moving = true;
            var inv = 1 - clamp(el._e, 0, 1);
            var side = parseFloat(el.getAttribute('data-side')) || 1;
            el.style.transform = 'translate3d(' + (wide ? side * inv * 80 : 0).toFixed(1) + 'px,' + (inv * 44).toFixed(1) + 'px,0) scale(' + (0.92 + 0.08 * clamp(el._e, 0, 1)).toFixed(4) + ')';
            el.style.opacity = clamp(0.25 + ei * 0.75, 0, 1).toFixed(3);
        }

        if (moving) schedule();
    }
    function schedule() { if (!rafPending) { rafPending = true; requestAnimationFrame(frame); } }

    addEventListener('resize', measure, { passive: true });
    addEventListener('load', measure);
    addEventListener('scroll', schedule, { passive: true });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);
    measure();

    var marqueeStep = null;
    var box = document.getElementById('marqueeContainer');
    var track = document.getElementById('marqueeTrack');
    var firstSet = track && track.querySelector('.aura-marquee-set');

    if (box && track && firstSet) {
        var loopW = 0, pos = 0, dragging = false, hovered = false, inView = true, startX = 0, startPos = 0;
        var SPEED = 95;
        var norm  = function () { if (loopW) pos = ((pos % loopW) - loopW) % loopW; };
        var apply = function () { track.style.transform = 'translate3d(' + pos.toFixed(2) + 'px,0,0)'; };
        var remeasure = function () { loopW = firstSet.getBoundingClientRect().width || firstSet.offsetWidth || 1; norm(); apply(); };

        if ('ResizeObserver' in window) new ResizeObserver(remeasure).observe(firstSet);
        addEventListener('load', remeasure);
        remeasure();

        if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (es) { inView = es[0].isIntersecting; }, { threshold: 0.01 }).observe(box);
        }
        var endDrag = function (e) {
            if (!dragging) return;
            dragging = false; box.classList.remove('is-dragging');
            if (e && e.pointerId !== undefined && box.releasePointerCapture) { try { box.releasePointerCapture(e.pointerId); } catch (_) {} }
        };
        box.addEventListener('mouseenter', function () { hovered = true; });
        box.addEventListener('mouseleave', function () { hovered = false; endDrag(); });
        box.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            dragging = true; startX = e.clientX; startPos = pos; box.classList.add('is-dragging');
            if (box.setPointerCapture) { try { box.setPointerCapture(e.pointerId); } catch (_) {} }
        });
        box.addEventListener('pointermove', function (e) {
            if (!dragging) return;
            pos = startPos + (e.clientX - startX) * 1.4; norm(); apply();
        });
        box.addEventListener('pointerup', endDrag);
        box.addEventListener('pointercancel', endDrag);
        box.addEventListener('dragstart', function (e) { e.preventDefault(); });

        marqueeStep = function (dt) {
            if (document.hidden || reduced || !inView || dragging || hovered || loopW <= 0) return;
            pos -= SPEED * dt; norm(); apply();
        };
    }

    var last = null;
    function tick(now) {
        if (lenis) lenis.raf(now);
        if (last === null) last = now;
        var dt = Math.min((now - last) / 1000, 0.05);
        last = now;
        if (marqueeStep) marqueeStep(dt);
        requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
})();
</script>
@endpush