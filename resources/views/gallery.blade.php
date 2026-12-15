@extends('layouts.app')
@section('title', 'Gallery - AURA')

@push('styles')
<style>
    :root { --ease-out: cubic-bezier(0.22, 1, 0.36, 1); }
    html.lenis { scroll-behavior: auto !important; }

    /* ---------- STICKY FILTER BAR (--gallery-top = header height, set by JS) ---------- */
    .gallery-bar {
        position: -webkit-sticky;
        position: sticky;
        top: var(--gallery-top, 80px);
        z-index: 40;
        overflow-x: auto;
        background: rgba(15, 66, 51, 0.94);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.10);
    }

    /* ---------- SCROLL REVEAL (same system as About / Menu) ---------- */
    [data-reveal] {
        opacity: 0;
        transform: translate3d(0, 28px, 0);
        transition: opacity 0.9s var(--ease-out), transform 0.9s var(--ease-out);
        transition-delay: var(--d, 0ms);
    }
    [data-reveal="zoom"]        { transform: scale(0.96); }
    [data-reveal="line"]        { transform: scaleX(0); transform-origin: left; opacity: 1; }
    [data-reveal="line-center"] { transform: scaleX(0); transform-origin: center; opacity: 1; }
    [data-reveal].in            { opacity: 1; transform: none; }

    /* ---------- CARD HOVER (separate from reveal wrapper) ---------- */
    .card-lift {
        transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), border-color .4s ease;
    }
    .card-lift:hover {
        transform: translate3d(0, -8px, 0);
        box-shadow: 0 25px 50px -12px rgba(0,0,0,.35);
        border-color: rgba(217,43,120,.6);
    }
    .card-lift:active { transform: translate3d(0, -2px, 0) scale(.99); }

    /* ---------- FILTER (fade/scale on the wrapper only) ---------- */
    .gallery-item {
        transition: opacity 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                    transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        will-change: opacity, transform;
        backface-visibility: hidden;
    }
    .gallery-item.is-hiding  { opacity: 0; transform: scale(0.9); }
    .gallery-item.is-hidden  { display: none !important; }
    .gallery-item.is-showing { opacity: 0; transform: scale(0.9); }
    .gallery-item.is-visible { opacity: 1; transform: scale(1); }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        .card-lift { transition: none; }
        html { scroll-behavior: auto; }
    }
</style>
@endpush

@section('content')
{{-- overflow-x: clip (NOT hidden), because "hidden" stops position: sticky from working --}}
<div class="w-full" style="overflow-x: clip;">

    <!-- ============================================
         HERO / TITLE SECTION
    ============================================= -->
    <section class="aura-forest-pattern pt-14 pb-10 sm:pt-20 sm:pb-14 px-6 text-center">
        <div style="max-width: 900px; margin: 0 auto;">
            <h1 data-reveal class="font-serif-editorial text-3xl sm:text-4xl md:text-5xl font-semibold tracking-wide mb-3 text-white">
                Gallery
            </h1>
            <div data-reveal="line-center" style="--d:200ms" class="w-12 h-[2px] bg-[#D92B78] mx-auto"></div>
        </div>
    </section>

    <!-- FILTER TABS (sticky) -->
    <div class="gallery-bar">
        <div id="gallery-tabs" class="flex items-center gap-6 md:gap-8 px-6 py-4 text-xs md:text-sm tracking-widest uppercase font-medium whitespace-nowrap"
             style="width: max-content; margin: 0 auto;">
            <button class="gallery-tab relative pb-2 transition-colors duration-300" style="color: #F2FFF7;" data-filter="all">
                ALL
                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#D92B78] active-line"></span>
            </button>
            <button class="gallery-tab text-gray-400 hover:text-[#F2FFF7] relative pb-2 transition-colors duration-300" data-filter="menu">
                MENU
                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#D92B78] active-line hidden"></span>
            </button>
            <button class="gallery-tab text-gray-400 hover:text-[#F2FFF7] relative pb-2 transition-colors duration-300" data-filter="venue">
                THE VENUE
                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#D92B78] active-line hidden"></span>
            </button>
            <button class="gallery-tab text-gray-400 hover:text-[#F2FFF7] relative pb-2 transition-colors duration-300" data-filter="events">
                MEETINGS &amp; EVENTS
                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#D92B78] active-line hidden"></span>
            </button>
        </div>
    </div>

    <!-- ============================================
         GALLERY MASONRY CONTAINER
    ============================================= -->
    <div id="gallery-root" class="py-10 sm:py-16 px-6 lg:px-16 min-h-screen bg-[#F2FFF7]"
         x-data="{ activeImage: null }"
         x-effect="
            document.body.style.overflow = activeImage ? 'hidden' : '';
            if (window.auraLenis) { activeImage ? window.auraLenis.stop() : window.auraLenis.start(); }
         ">

        <!-- EMPTY STATE -->
        <div id="gallery-empty" class="max-w-7xl mx-auto text-center py-12 text-gray-600 hidden">
            <i class="fa-solid fa-image text-4xl mb-4 opacity-30"></i>
            <p class="text-lg">No images in this category yet.</p>
        </div>

        <!-- MASONRY COLUMNS -->
        <div id="gallery-grid" class="max-w-7xl mx-auto columns-1 sm:columns-2 lg:columns-3 gap-6">

            @forelse($galleries as $item)
                {{-- 1) filter wrapper (fade/scale + display:none) --}}
                <div class="gallery-item break-inside-avoid mb-6"
                     data-category="{{ strtolower($item['category']) }}"
                     data-index="{{ $loop->index }}">

                    {{-- 2) scroll reveal wrapper (staggered per row of 3) --}}
                    <div data-reveal style="--d:{{ ($loop->index % 3) * 90 }}ms">

                        {{-- 3) hover lift on the card itself --}}
                        <div class="card-lift rounded-2xl overflow-hidden shadow-md border border-[#D92B78]/30 cursor-pointer group relative bg-white/50"
                             @click="activeImage = '{{ $item['image_url'] }}'">

                            <img src="{{ $item['image_url'] }}"
                                 alt="{{ $item['name'] ?? 'Gallery Image' }}"
                                 loading="lazy"
                                 class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-700">

                            <div class="absolute inset-0 bg-[#0C1D19]/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <i class="fa-solid fa-magnifying-glass-plus text-[#D92B78] text-xl opacity-90"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-600">
                    <p>No gallery images found.</p>
                </div>
            @endforelse

        </div>

        <!-- LIGHTBOX PREVIEW MODAL -->
        <div x-show="activeImage"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 flex items-center justify-center p-4"
             style="z-index: 9999; background-color: rgba(12, 29, 25, 0.96); display: none;"
             @keydown.escape.window="activeImage = null">

            <button @click="activeImage = null" class="absolute top-6 right-6 text-[#FCFAF6]/85 hover:text-[#D92B78] text-3xl z-50 focus:outline-none transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="relative max-w-5xl max-h-[90vh] overflow-hidden rounded-lg" @click.outside="activeImage = null">
                <img :src="activeImage" alt="Expanded Gallery Preview" class="max-w-full max-h-[85vh] object-contain mx-auto rounded shadow-2xl border border-[#D92B78]/20">
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
/* ============================================
   STICKY BAR POSITION
============================================ */
var galleryTop = 0;

// Find how tall the fixed/sticky header is, so the bar sticks right under it
function setGalleryTop() {
    var h = 0;
    document.querySelectorAll('header, header *, nav').forEach(function (el) {
        var pos = getComputedStyle(el).position;
        if (pos !== 'fixed' && pos !== 'sticky') return;
        var r = el.getBoundingClientRect();
        if (r.top <= 1 && r.height < innerHeight / 2 && r.width > innerWidth * 0.8) {
            h = Math.max(h, Math.round(r.bottom));
        }
    });
    galleryTop = h;
    document.documentElement.style.setProperty('--gallery-top', h + 'px');
}
window.addEventListener('load', setGalleryTop);
window.addEventListener('resize', setGalleryTop);
setGalleryTop();

/* ============================================
   SCROLL REVEAL + SMOOTH SCROLL (same as About)
============================================ */
(function () {
    var items = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !window.Lenis) return;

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

/* ============================================
   SMOOTH FILTER SCRIPT (FLIP-inspired)
============================================ */
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.gallery-tab');
    const items = document.querySelectorAll('.gallery-item');
    const emptyState = document.getElementById('gallery-empty');

    let isFiltering = false;

    function filterGallery(filter, immediate = false) {
        if (isFiltering && !immediate) return;
        isFiltering = true;

        const toShow = [];
        const toHide = [];

        items.forEach(item => {
            const itemCategory = item.getAttribute('data-category');
            const shouldShow = (filter === 'all' || itemCategory === filter);

            if (shouldShow) {
                toShow.push(item);
            } else if (item.offsetParent !== null) {
                toHide.push(item);
            }
        });

        // 1. Fade in new items
        toShow.forEach((item, i) => {
            if (item.offsetParent === null) {
                item.classList.remove('is-hidden');
                item.classList.add('is-showing');
                void item.offsetWidth; // force reflow
                setTimeout(() => {
                    item.classList.remove('is-showing');
                    item.classList.add('is-visible');
                }, i * 30);
            } else {
                item.classList.add('is-visible');
                item.classList.remove('is-showing', 'is-hiding');
            }
        });

        // 2. Fade out old items
        toHide.forEach(item => {
            item.classList.add('is-hiding');
            item.classList.remove('is-visible', 'is-showing');
        });

        // 3. After the animation → display:none for hidden items
        setTimeout(() => {
            toHide.forEach(item => {
                if (item.classList.contains('is-hiding')) {
                    item.classList.add('is-hidden');
                    item.classList.remove('is-hiding');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', toShow.length > 0);
            }

            isFiltering = false;
        }, immediate ? 0 : 350);
    }

    function activateTab(tab, updateHash = true) {
        if (!tab) return;

        tabs.forEach(t => {
            t.style.color = '';
            t.classList.remove('text-[#F2FFF7]');
            t.classList.add('text-gray-400');
            const line = t.querySelector('.active-line');
            if (line) line.classList.add('hidden');
        });

        tab.classList.remove('text-gray-400');
        tab.classList.add('text-[#F2FFF7]');
        tab.style.color = '#F2FFF7';
        const activeLine = tab.querySelector('.active-line');
        if (activeLine) activeLine.classList.remove('hidden');

        const filter = tab.getAttribute('data-filter');
        filterGallery(filter);

        if (updateHash && history.replaceState) {
            history.replaceState(null, '', '#' + filter);
        }
    }

    // Scroll so the first photo sits right under the sticky bar
    function scrollToGallery(onlyUp = false) {
        const root = document.getElementById('gallery-root');
        const bar = document.querySelector('.gallery-bar');
        if (!root || !bar) return;
        const y = root.getBoundingClientRect().top + window.scrollY - galleryTop - bar.offsetHeight;
        if (onlyUp && window.scrollY <= y) return;
        if (window.auraLenis) {
            window.auraLenis.scrollTo(y, { duration: 1.2 });
        } else {
            window.scrollTo({ top: y, behavior: 'smooth' });
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function (e) {
            e.preventDefault();
            if (this.classList.contains('text-[#F2FFF7]')) return;
            activateTab(this);
            scrollToGallery(true);
        });
    });

    function handleHash(shouldScroll = false) {
        const hash = window.location.hash.replace('#', '').toLowerCase();

        if (!hash || hash === 'all') {
            const allTab = document.querySelector('.gallery-tab[data-filter="all"]');
            if (allTab) activateTab(allTab, false);
            else filterGallery('all', true);
            return;
        }

        const targetTab = document.querySelector(`.gallery-tab[data-filter="${hash}"]`);
        if (targetTab) {
            activateTab(targetTab, false);
            if (shouldScroll) setTimeout(() => scrollToGallery(), 400);
        }
    }

    const initialHash = window.location.hash.replace('#', '').toLowerCase();
    const shouldScrollOnLoad = initialHash && initialHash !== 'all';

    setTimeout(() => { handleHash(shouldScrollOnLoad); }, 100);

    window.addEventListener('hashchange', () => { handleHash(true); });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) handleHash(false);
    });
});
</script>

@endsection