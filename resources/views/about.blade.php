@extends('layouts.app')

@section('title', 'About - AURA')

@push('styles')
<style>
    :root { --ease-out: cubic-bezier(0.22, 1, 0.36, 1); }
    html.lenis { scroll-behavior: auto !important; }

    /* Scroll reveal (stagger with style="--d:150ms") */
    [data-reveal] {
        opacity: 0;
        transform: translate3d(0, 28px, 0);
        transition: opacity 0.9s var(--ease-out), transform 0.9s var(--ease-out);
        transition-delay: var(--d, 0ms);
    }
    [data-reveal="zoom"]  { transform: scale(0.96); }
    [data-reveal="left"]  { transform: translate3d(-40px, 0, 0); }
    [data-reveal="right"] { transform: translate3d(40px, 0, 0); }
    [data-reveal="line"]  { transform: scaleX(0); transform-origin: left; opacity: 1; }
    [data-reveal="line-center"] { transform: scaleX(0); transform-origin: center; opacity: 1; }
    [data-reveal].in      { opacity: 1; transform: none; }

    /* Scroll-linked helpers (driven by the script at the bottom) */
    [data-zoom]     { will-change: transform; transform-origin: 50% 50%; }
    [data-fade-out] { will-change: opacity, transform; }

    /* Cards: hover is separate from the reveal, so it reacts instantly */
    .card-lift {
        transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), border-color .4s ease;
    }
    .card-lift:hover { transform: translate3d(0, -8px, 0); box-shadow: 0 25px 50px -12px rgba(0,0,0,.35); border-color: rgba(217,43,120,.6); }
    .card-lift:active { transform: translate3d(0, -2px, 0) scale(.99); }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        .card-lift { transition: none; }
        html { scroll-behavior: auto; }
    }
</style>
@endpush

@section('content')
<div class="w-full overflow-x-hidden">

     <!-- ============================================
    1. OUR MISSION
    ============================================= -->
    <section class="aura-forest-pattern pt-14 pb-10 sm:pt-20 sm:pb-14 px-6 text-center">
        <div style="max-width:900px; margin:0 auto;">
            <h1 data-reveal class="font-serif-editorial text-3xl sm:text-4xl md:text-5xl font-semibold tracking-wide mb-3 text-white">
                Our Mission
            </h1>
            <div data-reveal="line-center" style="--d:200ms" class="w-12 h-[2px] bg-[#D92B78] mx-auto mb-5"></div>
            <div data-reveal style="--d:300ms" class="text-sm sm:text-base md:text-lg text-white leading-relaxed antialiased">
                <p style="text-wrap:balance;">Aura's mission is to provide you with an unforgettable experience, second to none.</p>
                <p style="text-wrap:balance; margin-top:4px;">Connecting families and friends so you can celebrate and enjoy life's moments.</p>
            </div>
        </div>
    </section>
    <!-- ============================================
    2. WHERE IT ALL BEGAN
    ============================================= -->
    <section class="py-16 sm:py-24 px-6 lg:px-12 text-gray-900 bg-[#F2FFF7]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            <div data-fade-out class="lg:col-span-6 flex flex-col items-start text-left">
                <span data-reveal class="text-xs sm:text-sm font-bold uppercase tracking-[0.18em] text-[#D92B78] mb-3">Our History</span>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial text-4xl md:text-6xl font-semibold text-[#17352F] leading-tight mb-3">
                    Where it all began
                </h2>
                <div data-reveal="line" style="--d:250ms" class="w-14 h-[2px] bg-[#D92B78] mb-6"></div>

                <p data-reveal style="--d:300ms" class="text-[#17352F] font-medium text-lg md:text-xl mb-4">
                    AURA - Phnom Penh first opened its doors in December 2023.
                </p>
                <p data-reveal style="--d:400ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed">
                    Located in the vibrant Bassac Lane neighborhood, the multi-level rooftop venue established itself as a premier restaurant and lounge experience known for its refined atmosphere, international charcoal-grilled cuisine, and curated signature cocktails.
                </p>
            </div>

            <div data-reveal="right" style="--d:200ms" class="lg:col-span-6 relative w-full">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-[#D92B78]/30 bg-white">
                    <img data-zoom src="{{ asset('images/about/2.jpg') }}" alt="Where it all began" loading="lazy"
                         class="w-full h-[320px] md:h-[460px] object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
    3. OUR PHILOSOPHY
    ============================================= -->
    <section class="pb-16 sm:pb-24 px-6 lg:px-12 bg-[#F2FFF7]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            <div data-reveal="left" class="lg:col-span-6 relative w-full order-2 lg:order-1">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-[#D92B78]/30 bg-white">
                    <img data-zoom src="{{ asset('images/about/1.jpg') }}" alt="Our Philosophy" loading="lazy"
                         class="w-full h-[320px] md:h-[460px] object-cover">
                </div>
            </div>

            <div data-fade-out class="lg:col-span-6 flex flex-col items-start text-left order-1 lg:order-2">
                <span data-reveal class="text-xs sm:text-sm font-bold uppercase tracking-[0.18em] text-[#D92B78] mb-3">Our Standards</span>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial text-4xl md:text-6xl font-semibold text-[#17352F] leading-tight mb-3">
                    Our Philosophy
                </h2>
                <div data-reveal="line" style="--d:250ms" class="w-14 h-[2px] bg-[#D92B78] mb-6"></div>

                <p data-reveal style="--d:300ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed mb-4">
                    We believe that exceptional cuisine begins with exceptional ingredients. Our relationships with local farms, artisan producers, and sustainable fisheries ensure that every plate showcases the finest seasonal offerings.
                </p>
                <p data-reveal style="--d:400ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed">
                    But ingredients are only the beginning. Our culinary team approaches each dish as a canvas, balancing flavors, textures, and visual appeal to create compositions that engage all the senses.
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================
    4. WHAT SETS US APART
    ============================================= -->
    <section class="aura-forest-pattern py-16 sm:py-24 px-6">
        <div class="max-w-7xl mx-auto flex flex-col items-center">

            <div data-fade-out class="text-center mb-10 sm:mb-14 text-[#F2FFF7]">
                <h2 data-reveal class="font-serif-editorial text-4xl md:text-6xl font-semibold mb-4">
                    What Sets Us Apart
                </h2>
                <div data-reveal="line-center" style="--d:200ms" class="w-14 h-[2px] bg-[#D92B78] mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 w-full">

                <!-- Card 1 -->
                <div data-reveal style="--d:100ms">
                    <div class="card-lift h-full bg-[#F2FFF7] text-gray-900 rounded-3xl p-8 sm:p-10 shadow-xl flex flex-col items-center text-center border border-[#D92B78]/30">
                        <div class="w-14 h-14 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 flex items-center justify-center mb-6 text-2xl text-[#D92B78]">
                            <i class="fa-solid fa-leaf"></i>
                        </div>
                        <h3 class="font-serif-editorial text-2xl md:text-3xl font-semibold mb-3 text-[#17352F]">Sustainable Sourcing</h3>
                        <div class="w-8 h-[1px] bg-[#D92B78] mb-4"></div>
                        <p class="text-[#4d5a54] text-sm sm:text-base leading-relaxed">
                            We partner with local farms and sustainable suppliers, ensuring our ingredients are fresh, ethical, and environmentally responsible.
                        </p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div data-reveal style="--d:250ms">
                    <div class="card-lift h-full bg-[#F2FFF7] text-gray-900 rounded-3xl p-8 sm:p-10 shadow-xl flex flex-col items-center text-center border border-[#D92B78]/30">
                        <div class="w-14 h-14 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 flex items-center justify-center mb-6 text-2xl text-[#D92B78]">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h3 class="font-serif-editorial text-2xl md:text-3xl font-semibold mb-3 text-[#17352F]">Expert Team</h3>
                        <div class="w-8 h-[1px] bg-[#D92B78] mb-4"></div>
                        <p class="text-[#4d5a54] text-sm sm:text-base leading-relaxed">
                            Our culinary and service teams bring decades of combined experience, trained in some of the world's most prestigious kitchens.
                        </p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div data-reveal style="--d:400ms">
                    <a href="https://www.tripadvisor.com/Restaurant_Review-g293940-d27106416-Reviews-AURA_Phnom_Penh-Phnom_Penh.html"
                       target="_blank" rel="noopener noreferrer"
                       class="card-lift block h-full bg-[#F2FFF7] text-gray-900 rounded-3xl p-8 sm:p-10 shadow-xl flex flex-col items-center text-center border border-[#D92B78]/30 cursor-pointer">
                        <div class="w-14 h-14 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 flex items-center justify-center mb-6 overflow-hidden p-2">
                            <img src="{{ asset('images/about/Gemini_Generated_Image_t8e6nnt8e6nnt8e6-removebg-preview.png') }}" alt="Tripadvisor Logo" loading="lazy" class="w-full h-full object-contain">
                        </div>
                        <h3 class="font-serif-editorial text-2xl md:text-3xl font-semibold mb-3 text-[#17352F]">Tripadvisor Travelers' Choice Awards</h3>
                        <div class="w-8 h-[1px] bg-[#D92B78] mb-4"></div>
                        <span class="inline-block text-2xl font-bold text-[#D92B78] tracking-wider">2025 &amp; 2026</span>
                    </a>
                </div>

            </div>
        </div>
    </section>

</div>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
(function () {
    // ---- Scroll reveal ----
    var items = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -8% 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    // ---- Smooth scroll-linked motion ----
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var lenis = null;
    if (window.Lenis) {
        lenis = new Lenis({
            duration: 1.15,
            easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
            smoothWheel: true
        });
        document.documentElement.classList.add('lenis');
    }

    var fades = [].slice.call(document.querySelectorAll('[data-fade-out]'));
    var zooms = [].slice.call(document.querySelectorAll('[data-zoom]'));
    var vh = window.innerHeight;
    window.addEventListener('resize', function () { vh = window.innerHeight; });

    var FADE_START = 0.42, EASE = 0.14, ZOOM_MIN = 1.06, ZOOM_RANGE = 0.12;
    function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

    function frame(time) {
        if (lenis) lenis.raf(time);

        for (var i = 0; i < fades.length; i++) {
            var el = fades[i], r = el.getBoundingClientRect();
            if (r.bottom < -80 || r.top > vh) continue;
            var target = clamp((r.top + r.height / 2) / (vh * FADE_START), 0, 1);
            if (el._o === undefined) el._o = target;
            el._o += (target - el._o) * EASE;
            if (el._o > 0.995) { el.style.opacity = ''; el.style.transform = ''; }
            else {
                el.style.opacity = el._o.toFixed(3);
                el.style.transform = 'translate3d(0,' + ((el._o - 1) * 40).toFixed(1) + 'px,0)';
            }
        }

        for (var j = 0; j < zooms.length; j++) {
            var img = zooms[j], box = img.parentElement.getBoundingClientRect();
            if (box.bottom < -80 || box.top > vh + 80) continue;
            var tp = clamp((vh - box.top) / (vh + box.height), 0, 1);
            if (img._p === undefined) img._p = tp;
            img._p += (tp - img._p) * EASE;
            img.style.transform = 'translate3d(0,' + ((0.5 - img._p) * 30).toFixed(1) + 'px,0) scale(' + (ZOOM_MIN + ZOOM_RANGE * img._p).toFixed(4) + ')';
        }
        requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);
})();
</script>
@endsection