@extends('layouts.app')
@section('title', 'Team - AURA')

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
    [data-reveal="zoom"]        { transform: scale(0.96); }
    [data-reveal="left"]        { transform: translate3d(-40px, 0, 0); }
    [data-reveal="right"]       { transform: translate3d(40px, 0, 0); }
    [data-reveal="line"]        { transform: scaleX(0); transform-origin: left; opacity: 1; }
    [data-reveal="line-center"] { transform: scaleX(0); transform-origin: center; opacity: 1; }
    [data-reveal].in            { opacity: 1; transform: none; }

    /* Scroll-linked zoom (driven by the script at the bottom) */
    [data-zoom] { will-change: transform; transform-origin: 50% 50%; }

    /* White background for the two team sections */
    .team-light { background-color: #F2FFF7; }

    /* Button hover (separate from the reveal wrapper) */
    .btn-lift {
        transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), background-color .3s ease;
    }
    .btn-lift:hover  { transform: translate3d(0, -4px, 0); box-shadow: 0 18px 36px -10px rgba(217,43,120,.55); }
    .btn-lift:active { transform: translate3d(0, -1px, 0) scale(.98); }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        .btn-lift { transition: none; }
        html { scroll-behavior: auto; }
    }
</style>
@endpush

@section('content')
<div class="w-full overflow-x-hidden">

    <!-- ============================================
    1. HERO / TITLE
    ============================================= -->
    <section class="aura-forest-pattern pt-14 pb-10 sm:pt-20 sm:pb-14 px-6 text-center">
        <div style="max-width: 900px; margin: 0 auto;">
            <h1 data-reveal class="font-serif-editorial text-3xl sm:text-4xl md:text-5xl font-semibold tracking-wide mb-3 text-white">
                Our Team
            </h1>
            <div data-reveal="line-center" style="--d:200ms" class="w-12 h-[2px] bg-[#D92B78] mx-auto mb-5"></div>
            <p data-reveal style="--d:300ms; text-wrap: balance;" class="text-sm sm:text-base md:text-lg text-white leading-relaxed antialiased">
                Meet the passionate professionals who bring Aura's culinary vision to life every day.
            </p>
        </div>
    </section>

    <div class="team-light">
    <!-- ============================================
    2. HEART OF THE HOUSE (THE CULINARY TEAM)
    ============================================= -->
    <section class="py-16 sm:py-24 px-6 lg:px-12 text-gray-900">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            <!-- Left: Image -->
            <div data-reveal="left" class="lg:col-span-6 relative w-full">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-[#D92B78]/30 bg-white">
                    <img data-zoom src="{{ asset('images/about/1.jpg') }}" alt="Heart of the House - Culinary Team" loading="lazy"
                         class="w-full h-[320px] md:h-[460px] object-cover">
                </div>
            </div>

            <!-- Right: Content -->
            <div class="lg:col-span-6 flex flex-col items-start text-left">
                <span data-reveal class="text-xs sm:text-sm font-bold uppercase tracking-[0.18em] text-[#D92B78] mb-3">The Culinary Team</span>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial text-3xl md:text-5xl font-semibold text-[#17352F] leading-tight mb-3">
                    Heart of the House
                </h2>
                <div data-reveal="line" style="--d:250ms" class="w-14 h-[2px] bg-[#D92B78] mb-6"></div>

                <p data-reveal style="--d:300ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed mb-4">
                    Every dish that leaves Aura's kitchen reflects a simple philosophy: Cambodian cuisine is a living heritage, not a relic of nostalgia. Our culinary team is led by chefs trained in both traditional Khmer kitchens and international fine dining, blending generations of technique with a contemporary perspective. Signature dishes such as amok, lok lak, and saraman are reimagined using methods that honor their origins while elevating them for the modern table.
                </p>
                <p data-reveal style="--d:400ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed">
                    Long before our guests arrive, this team is hard at work behind the scenes sourcing the freshest ingredients at dawn, refining every sauce and plate, and maintaining the same exacting standards whether serving an intimate table of two or a gala of two hundred. Precision, discipline, and craftsmanship define the kitchen at Aura.
                </p>
            </div>
        </div>
    </section>

    <!-- ============================================
    3. FRONT OF HOUSE (THE HOST, SERVICE, & BAR TEAM)
    ============================================= -->
    <section class="pb-16 sm:pb-24 px-6 lg:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">

            <!-- Left: Content -->
            <div class="lg:col-span-6 flex flex-col items-start text-left order-2 lg:order-1">
                <span data-reveal class="text-xs sm:text-sm font-bold uppercase tracking-[0.18em] text-[#D92B78] mb-3">The Host, Service, &amp; Bar Team</span>
                <h2 data-reveal style="--d:100ms" class="font-serif-editorial text-3xl md:text-5xl font-semibold text-[#17352F] leading-tight mb-3">
                    Front of House
                </h2>
                <div data-reveal="line" style="--d:250ms" class="w-14 h-[2px] bg-[#D92B78] mb-6"></div>

                <p data-reveal style="--d:300ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed mb-4">
                    If the kitchen is Aura's heart, our front-of-house team is its voice. From a warm welcome at the door to the final farewell, our servers, bartenders, and hosts are trained in both authentic Khmer hospitality and international service standards. The team is attentive without being intrusive, anticipating guest needs, reading the moment, and ensuring every visit feels considered, whether it is a guest's first time with us or a return to their favorite table.
                </p>
                <p data-reveal style="--d:400ms" class="text-[#4d5a54] text-base md:text-lg leading-relaxed">
                    From our mixologists crafting Aura's signature cocktails to the seamless coordination required to manage a full house on a Friday evening, the service team delivers hospitality that feels effortless, the result of meticulous care behind the scenes.
                </p>
            </div>

            <!-- Right: Image -->
            <div data-reveal="right" style="--d:200ms" class="lg:col-span-6 relative w-full order-1 lg:order-2">
                <div class="rounded-3xl overflow-hidden shadow-xl border border-[#D92B78]/30 bg-white">
                    <img data-zoom src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/3.webp" alt="Front of House - Service Team" loading="lazy"
                         class="w-full h-[320px] md:h-[460px] object-cover">
                </div>
            </div>
        </div>
    </section>

    </div>

    <!-- ============================================
    4. JOIN OUR TEAM
    ============================================= -->
    <section class="aura-forest-pattern py-14 sm:py-20 px-6 text-center">
        <div class="max-w-3xl mx-auto flex flex-col items-center">

            <div class="flex flex-col items-center text-white">
                <h2 data-reveal class="font-serif-editorial text-3xl md:text-5xl font-semibold mb-4">
                    Join Our Team
                </h2>
                <div data-reveal="line-center" style="--d:200ms" class="w-14 h-[2px] bg-[#D92B78] mb-6"></div>
                <p data-reveal style="--d:300ms" class="text-sm sm:text-base md:text-lg text-white leading-relaxed max-w-xl antialiased">
                    We're always looking for talented individuals who share our passion for culinary excellence. If you're interested in joining the Aura family, we'd love to hear from you.
                </p>
            </div>

            <div data-reveal style="--d:450ms" class="pt-8">
                <a href="mailto:gm@auracambodia.asia"
                   class="btn-lift inline-block py-4 px-8 rounded-xl font-semibold tracking-wide text-sm text-white shadow-lg bg-[#D92B78] hover:bg-[#b52062]">
                    View Career Opportunities
                </a>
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

    // ---- Smooth scroll + image zoom ----
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var lenis = null;
    if (window.Lenis) {
        lenis = new Lenis({
            duration: 1.15,
            easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
            smoothWheel: true
        });
        window.auraLenis = lenis;
        document.documentElement.classList.add('lenis');
    }

    var zooms = [].slice.call(document.querySelectorAll('[data-zoom]'));
    var vh = window.innerHeight;
    window.addEventListener('resize', function () { vh = window.innerHeight; });

    var EASE = 0.14, ZOOM_MIN = 1.06, ZOOM_RANGE = 0.12;
    function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

    function frame(time) {
        if (lenis) lenis.raf(time);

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