@php
    $hasHero = request()->is('/') || request()->is('events') || request()->is('private-events');

    // path => label
    $links = [
        'about'   => 'Our Story',
        'menu'    => 'Menu',
        'events'  => 'Private Events',
        'gallery' => 'Gallery',
        'team'    => 'Team',
        'contact' => 'Contact Us',
    ];
    $isActive = fn ($path) => $path === 'events' ? request()->is('events', 'private-events') : request()->is($path);
@endphp

<!-- HEADER / NAVIGATION -->
<header x-data="{
            open: false,
            scrolled: false,
            check() {
                const h = this.$el.offsetHeight;
                const hero = document.querySelector('.stick-hero');
                if (hero) {
                    this.scrolled = hero.getBoundingClientRect().bottom <= h + 2;
                } else {
                    this.scrolled = window.pageYOffset > 30;
                }
            }
        }"
        x-init="check()"
        @scroll.window.passive="check()"
        @resize.window="check()"
        class="{{ $hasHero ? 'fixed' : 'sticky' }} top-0 left-0 w-full z-[100] px-4 sm:px-6 lg:px-8 xl:px-12 pt-4 pb-4 lg:pt-5 lg:pb-5 transition-colors duration-500">

    {{-- Background layers --}}
    <div class="absolute inset-0 -z-10 pointer-events-none" aria-hidden="true">
        @if($hasHero)
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/25 to-transparent transition-opacity duration-500 ease-out"
                 :class="scrolled ? 'opacity-0' : 'opacity-100'"></div>
        @else
            <div class="absolute inset-0 bg-[#0f261e] border-b border-white/10"></div>
        @endif

        {{-- Glass effect on scroll --}}
        <div class="absolute inset-0 bg-[#0f261e]/70 backdrop-blur-xl border-b border-white/10 shadow-[0_4px_30px_rgba(0,0,0,0.1)] transition-all duration-500 ease-out"
             :class="scrolled ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-2'"></div>
    </div>

    <div class="max-w-[96rem] mx-auto grid grid-cols-2 md:grid-cols-12 items-center gap-4">
        
        <!-- Left: Logo -->
        <div class="md:col-span-3 flex items-center justify-start shrink-0">
            <a href="{{ url('/') }}" class="flex items-center group">
                <img src="{{ asset('images/logo.png') }}"
                     alt="AURA Logo"
                     :class="scrolled ? 'scale-95' : 'scale-100'"
                     class="h-7 sm:h-8 lg:h-9 w-auto object-contain origin-left transition-transform duration-500 ease-out group-hover:scale-105">
            </a>
        </div>

        <!-- Center: Desktop Navigation Menu -->
        <nav class="hidden md:flex md:col-span-6 items-center justify-center space-x-5 lg:space-x-7 xl:space-x-9 text-[14px] lg:text-[15px] font-normal tracking-wide whitespace-nowrap leading-none">
            @foreach($links as $path => $label)
                <a href="{{ url($path) }}"
                   class="relative flex items-center py-1.5 transition-all duration-300 leading-none {{ $isActive($path) ? 'text-white font-semibold scale-105' : 'text-[#f4f1ea]/80 hover:text-white hover:scale-105' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <!-- Right: Reservations Pill Button + Mobile Hamburger (ថែមកម្ពស់លើក្រោម) -->
        <div class="md:col-span-3 flex items-center justify-end gap-3 shrink-0">
            <a href="{{ url('/reservation') }}"
               class="hidden md:inline-flex items-center justify-center px-4 lg:px-5 py-3 rounded-full text-[13px] lg:text-[14px] font-medium tracking-tight whitespace-nowrap leading-none transition-all duration-300 shadow-sm {{ request()->is('reservation') ? 'bg-white text-[#0f261e] ring-2 ring-white/40' : 'bg-[#f4f1ea] hover:bg-white text-[#14241e] hover:-translate-y-0.5 hover:shadow-md' }}">
                Reservations
            </a>

            <!-- Mobile Menu Button -->
            <button @click="open = true"
                    aria-label="Open menu"
                    class="md:hidden group flex flex-col justify-center items-end gap-[5px] p-2 -mr-2 focus:outline-none">
                <span class="block w-6 h-[1px] bg-white/90 rounded-full transition-all duration-300 group-hover:w-7"></span>
                <span class="block w-5 h-[1px] bg-white/90 rounded-full transition-all duration-300 group-hover:w-7"></span>
                <span class="block w-7 h-[1px] bg-white/90 rounded-full transition-all duration-300 group-hover:w-5"></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer Overlay / Panel -->
    <div x-show="open"
         x-transition:enter="transition ease-[cubic-bezier(0.22,1,0.36,1)] duration-500"
         x-transition:enter-start="opacity-0 -translate-y-full"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-full"
         class="fixed inset-0 z-[999] flex flex-col justify-between md:hidden bg-[#0f261e]/95 backdrop-blur-2xl"
         style="height: 100dvh; width: 100vw; display: none;"
         x-cloak>

        <!-- Mobile Menu Header (Close Button) -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <a href="{{ url('/') }}" @click="open = false" class="flex items-center">
                <img src="{{ asset('images/logo.png') }}" alt="AURA Logo" class="h-8 w-auto object-contain">
            </a>
            <button @click="open = false"
                    aria-label="Close menu"
                    class="relative z-[1000] flex items-center justify-center w-10 h-10 rounded-full bg-white/5 border border-white/10 text-white focus:outline-none transition-all duration-300 hover:bg-white/10 hover:rotate-90 active:scale-90">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Mobile Menu Links -->
        <div class="flex flex-col items-stretch justify-start text-[18px] font-normal px-6 overflow-y-auto flex-1 py-4"
             x-effect="if (open) { $nextTick(() => { $el.querySelectorAll('a').forEach((a, i) => { a.style.transition = 'none'; a.style.opacity = '0'; a.style.transform = 'translateY(10px)'; setTimeout(() => { a.style.transition = 'all 0.5s cubic-bezier(0.22,1,0.36,1)'; a.style.opacity = '1'; a.style.transform = 'translateY(0)'; }, 100 + i * 50); }); }); }">
            @foreach($links as $path => $label)
                <a href="{{ url($path) }}" @click="open = false"
                   class="flex items-center justify-between w-full py-4 transition-colors border-b border-white/5 last:border-0 {{ $isActive($path) ? 'text-white font-semibold' : 'text-[#f4f1ea]/70 hover:text-white' }}">
                    <span>{{ $label }}</span>
                    <i class="fa-solid fa-arrow-right text-xs opacity-30"></i>
                </a>
            @endforeach
        </div>

        <!-- Mobile CTA & Footer -->
        <div class="px-6 py-6 border-t border-white/10 space-y-5 bg-black/20">
            <a href="{{ url('/reservation') }}" @click="open = false"
               class="block w-full text-center py-3.5 rounded-full bg-[#f4f1ea] hover:bg-white text-[#14241e] text-[15px] font-semibold tracking-tight transition-all duration-300 hover:-translate-y-0.5 shadow-md hover:shadow-lg">
                Reservations
            </a>
            <p class="text-center text-xs tracking-wider text-[#f4f1ea]/40 uppercase">&copy; 2026 AURA Phnom Penh. All rights reserved.</p>
        </div>
    </div>
</header>

@include('components.reservation-modal')