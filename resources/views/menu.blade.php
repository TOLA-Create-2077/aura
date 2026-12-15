@extends('layouts.app')
@section('title', 'Menu - AURA')
@section('content')

    <style>
        :root { --ease-out: cubic-bezier(0.22, 1, 0.36, 1); }
        html.lenis { scroll-behavior: auto !important; }

        /* ---------- STICKY CATEGORY BAR (--menu-top = header height, set by JS) ---------- */
        .menu-tabs {
            position: -webkit-sticky;
            position: sticky;
            top: var(--menu-top, 80px);
            z-index: 40;
            overflow-x: auto;
            background: rgba(15, 66, 51, 0.94);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        }

        /* ---------- SCROLL REVEAL (same system as About page) ---------- */
        [data-reveal] {
            opacity: 0;
            transform: translate3d(0, 28px, 0);
            transition: opacity 0.9s var(--ease-out), transform 0.9s var(--ease-out);
            transition-delay: var(--d, 0ms);
        }
        [data-reveal="zoom"]        { transform: scale(0.96); }
        [data-reveal="left"]        { transform: translate3d(-40px, 0, 0); }
        [data-reveal="right"]       { transform: translate3d(40px, 0, 0); }
        [data-reveal="line"]        { transform: scaleX(0); transform-origin: left; opacity: 1; }
        [data-reveal="line-center"] { transform: scaleX(0); transform-origin: center; opacity: 1; }
        [data-reveal].in            { opacity: 1; transform: none; }

        /* ---------- CARD HOVER (separate from reveal wrapper) ---------- */
        .card-lift {
            transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), border-color .4s ease;
        }
        .card-lift:hover {
            transform: translate3d(0, -8px, 0);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,.45);
            border-color: rgba(217,43,120,.6);
        }
        .card-lift:active { transform: translate3d(0, -2px, 0) scale(.99); }

        /* ---------- IMAGE SKELETON (smooth loading) ---------- */
        .img-wrap {
            position: relative;
            width: 100%;
            height: 224px;
            background: #0f2b20;
            border-radius: 12px;
            overflow: hidden;
        }
        .img-wrap img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 0.35s ease, transform 0.6s var(--ease-out);
        }
        .img-wrap img.loaded { opacity: 1; }
        .img-wrap::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, #0f2b20 0%, #16382a 50%, #0f2b20 100%);
            background-size: 200% 100%;
            animation: shimmer 1.3s infinite linear;
            z-index: 1;
        }
        .img-wrap.loaded::before { display: none; }
        @keyframes shimmer {
            0%   { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Description clamp */
        .desc-text {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .desc-text.expanded {
            display: block;
            -webkit-line-clamp: unset;
            overflow: visible;
        }

        /* Lightbox */
        .aura-lightbox {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.88);
            display: none; align-items: center; justify-content: center;
            z-index: 9999; padding: 24px;
            backdrop-filter: blur(4px);
            animation: auraFadeIn 0.2s ease;
        }
        .aura-lightbox.open { display: flex; }
        .aura-lightbox img {
            max-width: 92vw; max-height: 88vh;
            border-radius: 12px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.6);
            object-fit: contain;
            animation: auraZoomIn 0.2s ease;
        }
        .aura-lightbox-close {
            position: absolute; top: 20px; right: 24px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff; font-size: 22px;
            width: 44px; height: 44px; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            transition: background 0.2s ease;
        }
        .aura-lightbox-close:hover { background: rgba(217, 43, 120, 0.85); }
        @keyframes auraFadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes auraZoomIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
            .card-lift { transition: none; }
            html { scroll-behavior: auto; }
        }
    </style>

    {{-- overflow-x: clip (NOT hidden), because "hidden" stops position: sticky from working --}}
    <div class="w-full" style="overflow-x: clip;">

        <!-- HERO / TITLE SECTION -->
        <section class="aura-forest-pattern pt-14 pb-10 sm:pt-20 sm:pb-14 px-6 text-center">
            <div style="max-width: 900px; margin: 0 auto;">
                <h1 data-reveal class="font-serif-editorial text-3xl sm:text-4xl md:text-5xl font-semibold tracking-wide mb-3 text-white">
                    Our Menu
                </h1>
                <div data-reveal="line-center" style="--d:200ms" class="w-12 h-[2px] bg-[#D92B78] mx-auto mb-5"></div>
                <p data-reveal style="--d:300ms; text-wrap: balance;" class="text-sm sm:text-base md:text-lg text-white leading-relaxed antialiased">
                    A carefully curated selection of dishes that celebrate seasonal ingredients and culinary artistry.
                </p>
            </div>
        </section>

        <div x-data="{ activeTab: '{{ Str::slug($categories->first()->name ?? '') }}' }" class="pb-24">

            <!-- MENU NAVIGATION TABS -->
            <section class="menu-tabs">
                <div class="px-6 flex items-center space-x-8 py-4 text-sm font-medium tracking-wider whitespace-nowrap" style="width: max-content; margin: 0 auto;">
                    @foreach($categories as $category)
                        @if($category->menuItems->count() > 0)
                            @php $slug = Str::slug($category->name); @endphp
                            <button @click="activeTab = '{{ $slug }}'; $nextTick(() => scrollToMenu())"
                                    :class="activeTab === '{{ $slug }}' ? 'font-semibold relative pb-3 after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-[85%] after:h-[2.5px] after:bg-gradient-to-r after:from-transparent after:via-[#D92B78] after:to-transparent after:rounded-full' : 'text-gray-400 hover:text-[#F2FFF7] pb-3'"
                                    :style="activeTab === '{{ $slug }}' ? 'color: #F2FFF7;' : ''"
                                    class="transition-all duration-200 cursor-pointer">
                                {{ $category->name }}
                            </button>
                        @endif
                    @endforeach
                </div>
            </section>

            <!-- MENU SECTIONS DISPLAY -->
            <div id="menuRoot" class="max-w-7xl mx-auto px-6 lg:px-12 pt-12">
                @foreach($categories as $category)
                    @if($category->menuItems->count() > 0)
                        @php $slug = Str::slug($category->name); @endphp

                        <!-- x-if: DOM is created only when the tab is opened (reveal re-plays each time) -->
                        <template x-if="activeTab === '{{ $slug }}'">
                            <section class="w-full">

                                <!-- CATEGORY TITLE -->
                                <div class="mb-10">
                                    <div class="flex items-center space-x-4">
                                        <h2 data-reveal class="text-3xl font-bold font-serif-editorial tracking-wide" style="color: #F2FFF7;">
                                            {{ $category->name }}
                                        </h2>
                                        <div data-reveal="line" style="--d:200ms" class="flex-grow h-[1px] bg-gradient-to-r from-[#D92B78]/50 to-transparent"></div>
                                    </div>
                                </div>

                                <!-- GRID OF ITEMS -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                    @foreach($category->menuItems as $item)
                                        @php
                                            $price = $item->price ?? '0.00';
                                            $imageUrl = $item->image_path ? $item->image_path : asset('images/menu/default.jpg');
                                            $descId = 'desc-' . $item->id;
                                            $imgId  = 'img-' . $item->id;
                                        @endphp

                                        {{-- Reveal wrapper (staggered per row of 4) --}}
                                        <div data-reveal style="--d:{{ ($loop->index % 4) * 90 }}ms" class="h-full">
                                            {{-- Hover lift lives on the inner card so it reacts instantly --}}
                                            <div class="card-lift h-full flex flex-col bg-white/5 border border-white/10 rounded-2xl p-4 shadow-xl">

                                                <!-- IMAGE WRAP WITH SKELETON -->
                                                <div class="img-wrap rounded-xl shadow-inner mb-4 cursor-zoom-in group"
                                                     id="{{ $imgId }}-wrap"
                                                     onclick="openAuraLightbox(@js($imageUrl), @js($item->name))">
                                                    <img id="{{ $imgId }}"
                                                         src="{{ $imageUrl }}"
                                                         alt="{{ $item->name }}"
                                                         width="400" height="224"
                                                         loading="lazy"
                                                         decoding="async"
                                                         class="transform-gpu group-hover:scale-110"
                                                         onload="this.classList.add('loaded'); document.getElementById('{{ $imgId }}-wrap').classList.add('loaded');">
                                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition-colors duration-200 flex items-center justify-center z-[2]">
                                                        <span class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 text-white text-xs font-semibold tracking-wide bg-black/50 px-3 py-1.5 rounded-full">
                                                            Click to view
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="flex justify-between items-baseline mb-2">
                                                    <h3 class="text-base font-bold font-serif-editorial" style="color: #F2FFF7;">{{ $item->name }}</h3>
                                                    <span class="font-bold text-sm" style="color: #FF0577;">${{ number_format($price, 2) }}</span>
                                                </div>

                                                @if(!empty($item->description))
                                                    @php
                                                        $isLong = \Illuminate\Support\Str::length($item->description) > 90;
                                                    @endphp
                                                    <p id="{{ $descId }}"
                                                       class="text-gray-400 text-xs font-light leading-relaxed {{ $isLong ? 'desc-text' : '' }}">
                                                        {{ $item->description }}
                                                    </p>
                                                    @if($isLong)
                                                        <button type="button"
                                                                class="mt-2 text-[11px] font-semibold tracking-wide self-start"
                                                                style="color:#D92B78;"
                                                                onclick="toggleDesc('{{ $descId }}', this)">
                                                            Show more
                                                        </button>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        </template>
                    @endif
                @endforeach
            </div>

        </div>
    </div>

    <!-- IMAGE LIGHTBOX -->
    <div id="auraLightbox" class="aura-lightbox" onclick="if(event.target===this) closeAuraLightbox()">
        <button type="button" class="aura-lightbox-close" onclick="closeAuraLightbox()" aria-label="Close">&times;</button>
        <img id="auraLightboxImg" src="" alt="">
    </div>

    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
    <script>
        /* ---------- Lightbox + description toggle ---------- */
        function openAuraLightbox(src, alt) {
            var lb = document.getElementById('auraLightbox');
            var img = document.getElementById('auraLightboxImg');
            img.src = src || '';
            img.alt = alt || '';
            lb.classList.add('open');
            document.body.style.overflow = 'hidden';
            if (window.auraLenis) window.auraLenis.stop();
        }
        function closeAuraLightbox() {
            var lb = document.getElementById('auraLightbox');
            lb.classList.remove('open');
            document.getElementById('auraLightboxImg').src = '';
            document.body.style.overflow = '';
            if (window.auraLenis) window.auraLenis.start();
        }
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAuraLightbox();
        });

        function toggleDesc(id, btn) {
            var el = document.getElementById(id);
            if (!el) return;
            var expanded = el.classList.toggle('expanded');
            btn.textContent = expanded ? 'Show less' : 'Show more';
        }

        /* ---------- Sticky category bar ---------- */
        var menuTop = 0;

        // Find how tall the fixed/sticky header is, so the bar sticks right under it
        function setMenuTop() {
            var h = 0;
            document.querySelectorAll('header, header *, nav').forEach(function (el) {
                var pos = getComputedStyle(el).position;
                if (pos !== 'fixed' && pos !== 'sticky') return;
                var r = el.getBoundingClientRect();
                if (r.top <= 1 && r.height < innerHeight / 2 && r.width > innerWidth * 0.8) {
                    h = Math.max(h, Math.round(r.bottom));
                }
            });
            menuTop = h;
            document.documentElement.style.setProperty('--menu-top', h + 'px');
        }

        // After switching category, go back to the first item of that category
        function scrollToMenu() {
            var root = document.getElementById('menuRoot');
            var bar = document.querySelector('.menu-tabs');
            if (!root || !bar) return;
            var y = root.getBoundingClientRect().top + window.scrollY - menuTop - bar.offsetHeight;
            if (window.scrollY <= y) return;
            if (window.auraLenis) window.auraLenis.scrollTo(y);
            else window.scrollTo({ top: y, behavior: 'smooth' });
        }

        window.addEventListener('load', setMenuTop);
        window.addEventListener('resize', setMenuTop);
        setMenuTop();

        /* ---------- Scroll reveal + smooth scroll ---------- */
        (function () {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // Reveal observer (also handles elements Alpine adds when switching tabs)
            var io = null;
            if ('IntersectionObserver' in window) {
                io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (e) {
                        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
            }

            function scan(root) {
                (root || document).querySelectorAll('[data-reveal]:not(.in):not([data-seen])').forEach(function (el) {
                    el.setAttribute('data-seen', '1');
                    if (io) io.observe(el); else el.classList.add('in');
                });
            }
            scan();

            var menuRoot = document.getElementById('menuRoot');
            if (menuRoot && 'MutationObserver' in window) {
                new MutationObserver(function () { scan(menuRoot); }).observe(menuRoot, { childList: true, subtree: true });
            }

            if (reduce || !window.Lenis) return;

            var lenis = new Lenis({
                duration: 1.15,
                easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
                smoothWheel: true
            });
            window.auraLenis = lenis;
            document.documentElement.classList.add('lenis');

            function frame(time) {
                lenis.raf(time);
                requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        })();
    </script>

@endsection