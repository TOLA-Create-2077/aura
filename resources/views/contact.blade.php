@extends('layouts.app')
@section('title', 'Contact - AURA')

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

    /* Hover effects live on inner elements, separate from the reveal wrapper */
    .card-lift {
        transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), border-color .4s ease;
    }
    .card-lift:hover { transform: translate3d(0, -8px, 0); box-shadow: 0 25px 50px -12px rgba(0,0,0,.35); border-color: rgba(217,43,120,.6); }
    .card-lift:active { transform: translate3d(0, -2px, 0) scale(.99); }

    .btn-lift {
        transition: transform .5s var(--ease-out), box-shadow .5s var(--ease-out), background-color .3s ease;
    }
    .btn-lift:hover:not(:disabled)  { transform: translate3d(0, -4px, 0); box-shadow: 0 18px 36px -10px rgba(217,43,120,.55); }
    .btn-lift:active:not(:disabled) { transform: translate3d(0, -1px, 0) scale(.98); }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        .card-lift, .btn-lift { transition: none; }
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
                Get in Touch
            </h1>
            <div data-reveal="line-center" style="--d:200ms" class="w-12 h-[2px] bg-[#D92B78] mx-auto mb-5"></div>
            <p data-reveal style="--d:300ms; text-wrap: balance;" class="text-sm sm:text-base md:text-lg text-white leading-relaxed antialiased">
                We'd love to hear from you. Whether you have questions, feedback, or special requests, our team is here to help.
            </p>
        </div>
    </section>

    <!-- ============================================
    2. CONTACT MAIN SECTION
    ============================================= -->
    <section class="py-14 sm:py-20 px-6 lg:px-12 text-gray-900 bg-[#F2FFF7]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

            <!-- LEFT COLUMN: CONTACT INFORMATION & MAP -->
            <div class="lg:col-span-6 flex flex-col items-start text-left">

                <div class="mb-8">
                    <h2 data-reveal class="font-serif-editorial text-3xl md:text-4xl font-semibold text-[#17352F] leading-tight mb-3">
                        Contact Information
                    </h2>
                    <div data-reveal="line" style="--d:200ms" class="w-14 h-[2px] bg-[#D92B78]"></div>
                </div>

                <div class="space-y-6 w-full">

                    <!-- Address -->
                    <div data-reveal style="--d:100ms" class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 text-[#D92B78] shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-serif-editorial font-semibold text-[#17352F] text-xl mb-1">Address</h3>
                            <p class="text-[#4d5a54] text-base leading-relaxed">14 St 308, Tonle Bassac</p>
                            <p class="text-[#4d5a54] text-base leading-relaxed">Chamkar Mon</p>
                            <p class="text-[#4d5a54] text-base leading-relaxed">Phnom Penh 120101, Cambodia</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div data-reveal style="--d:200ms" class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 text-[#D92B78] shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-serif-editorial font-semibold text-[#17352F] text-xl mb-1">Phone</h3>
                            <p class="text-[#4d5a54] text-base leading-relaxed">
                                <a href="tel:+85592663389" class="hover:text-[#D92B78]">+855 (0)92 663 389</a> /
                                <a href="tel:+85598663389" class="hover:text-[#D92B78]">(0)98 663 389</a>
                            </p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div data-reveal style="--d:300ms" class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 text-[#D92B78] shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-serif-editorial font-semibold text-[#17352F] text-xl mb-1">Email</h3>
                            <p class="text-[#4d5a54] text-base leading-relaxed">
                                <a href="mailto:sales@auracambodia.asia" class="hover:text-[#D92B78]">sales@auracambodia.asia</a>
                            </p>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div data-reveal style="--d:400ms" class="flex items-start space-x-4">
                        <div class="w-12 h-12 rounded-full bg-[#FCFAF6] shadow-sm border border-[#D92B78]/30 text-[#D92B78] shrink-0 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-serif-editorial font-semibold text-[#17352F] text-xl mb-1">Hours</h3>
                            <p class="text-[#4d5a54] text-base leading-relaxed">Monday – Sunday: 11:30 AM – 01:00 AM</p>
                        </div>
                    </div>
                </div>

                <!-- Clickable Location Map -->
                <div data-reveal="zoom" style="--d:200ms" class="w-full mt-8">
                    <div
                        class="card-lift group relative overflow-hidden rounded-3xl border border-[#D92B78]/30 bg-white shadow-lg"
                        ondblclick="window.open('https://maps.app.goo.gl/AzTXNeWvV8ETcJpg6', '_blank')"
                        title="Double-click to open Google Maps"
                        style="cursor: pointer;"
                    >
                        <iframe
                            src="https://www.openstreetmap.org/export/embed.html?bbox=104.923%2C11.549%2C104.935%2C11.557&amp;layer=mapnik&amp;marker=11.55278%2C104.92977"
                            width="100%"
                            height="300"
                            style="border:0; pointer-events:none;"
                            loading="lazy"
                            title="Location Map">
                        </iframe>

                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center bg-black/0 opacity-0 transition-all duration-300 group-hover:bg-black/20 group-hover:opacity-100">
                            <div class="flex items-center gap-2 rounded-full bg-white px-5 py-3 text-xs font-semibold text-gray-900 shadow-xl">
                                <svg class="w-4 h-4 text-[#D92B78]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                Double-click to open Google Maps
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: SEND US A MESSAGE FORM -->
            <div data-reveal="right" style="--d:200ms" class="lg:col-span-6">
                {{-- Solid color (not .aura-forest-pattern): inside <main> that class is transparent, which would show the cream background --}}
                <div class="p-8 sm:p-10 md:p-12 rounded-3xl shadow-xl text-white bg-[#0f261e] border border-[#D92B78]/30"
                     x-data="{ loading: false }">
                    <h2 class="font-serif-editorial text-3xl md:text-4xl font-semibold mb-3 text-[#F2FFF7]">Send Us a Message</h2>
                    <div class="w-14 h-[2px] bg-[#D92B78] mb-8"></div>

                    <!-- Success Message Alert -->
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-xl text-sm" style="background-color: rgba(217,43,120,0.12); border: 1px solid rgba(217,43,120,0.35); color: #F3EBDD;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" @submit="loading = true" class="space-y-5">
                        @csrf

                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs uppercase tracking-[0.18em] text-emerald-100 mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" class="w-full bg-white/[0.06] border border-white/15 rounded-xl px-4 py-3 text-white placeholder-emerald-200/50 text-sm focus:outline-none focus:border-[#D92B78] focus:ring-1 focus:ring-[#D92B78]/30 transition-colors" required>
                            @error('name') <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block text-xs uppercase tracking-[0.18em] text-emerald-100 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" class="w-full bg-white/[0.06] border border-white/15 rounded-xl px-4 py-3 text-white placeholder-emerald-200/50 text-sm focus:outline-none focus:border-[#D92B78] focus:ring-1 focus:ring-[#D92B78]/30 transition-colors" required>
                            @error('email') <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Subject -->
                        <div>
                            <label class="block text-xs uppercase tracking-[0.18em] text-emerald-100 mb-2">Subject</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="What is this regarding?" class="w-full bg-white/[0.06] border border-white/15 rounded-xl px-4 py-3 text-white placeholder-emerald-200/50 text-sm focus:outline-none focus:border-[#D92B78] focus:ring-1 focus:ring-[#D92B78]/30 transition-colors" required>
                            @error('subject') <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-xs uppercase tracking-[0.18em] text-emerald-100 mb-2">Message</label>
                            <textarea name="message" rows="5" placeholder="Your message..." class="w-full bg-white/[0.06] border border-white/15 rounded-xl px-4 py-3 text-white placeholder-emerald-200/50 text-sm focus:outline-none focus:border-[#D92B78] focus:ring-1 focus:ring-[#D92B78]/30 transition-colors" required>{{ old('message') }}</textarea>
                            @error('message') <span class="text-red-300 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Submit Button with Loading State -->
                        <button type="submit" :disabled="loading" class="btn-lift w-full py-4 px-4 rounded-xl font-semibold tracking-wide text-sm text-white shadow-lg bg-[#D92B78] hover:bg-[#b52062] flex items-center justify-center space-x-2 disabled:opacity-75 disabled:cursor-not-allowed">
                            <span x-show="loading" x-cloak style="display:none" class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            <span x-text="loading ? 'Sending...' : 'Send Message'">Send Message</span>
                        </button>
                    </form>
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
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        items.forEach(function (el) { io.observe(el); });
    } else {
        items.forEach(function (el) { el.classList.add('in'); });
    }

    // ---- Smooth scroll ----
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
</script>
@endsection