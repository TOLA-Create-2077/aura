<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AURA - Escape The Ordinary')</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // font-sans = Miranda Sans (normal text), font-serif = Playfair Display (big headings)
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans:  ['"Miranda Sans"', '"Kantumruy Pro"', 'sans-serif'],
                        serif: ['"Playfair Display"', '"Kantumruy Pro"', 'serif'],
                    },
                    colors: {
                        aura:   '#0c3a2b',   // main page background
                        jungle: '#04201a',
                        forest: '#083b2c',
                        cream:  '#f2fff7',
                        ink:    '#10231e',
                        glaze:  '#efeee2',
                        rim:    '#226f39',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Miranda+Sans:ital,wght@0,400..700;1,400..700&family=Kantumruy+Pro:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">

    <style>
        /* AURA Handoff Standard Variables */
        :root {
            --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
            --transition-duration: 500ms;

            /* Single source of truth for the page background */
            --aura-bg: #0c3a2b;
            --aura-bg-top: #0f4634;
            --aura-bg-bottom: #082e22;

            --color-jungle: #04201a;
            --color-forest: #083b2c;
            --color-cream: #f2fff7;
            --color-ink: #10231e;
            --color-glaze: #efeee2;
            --color-rim: #226f39;
        }

        html {
            background-color: var(--aura-bg);
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Miranda Sans', 'Kantumruy Pro', sans-serif;
            color: var(--color-cream);
            background-color: transparent;
        }

        h1, h2, h3, h4,
        .font-serif-editorial {
            font-family: 'Playfair Display', 'Kantumruy Pro', serif;
        }
        .font-khmer {
            font-family: 'Kantumruy Pro', sans-serif;
        }

        /* =========================================
           BACKGROUND PATTERNS (AURA BOTANICAL THEME WITH NOISE)
           ========================================= */
        .aura-forest-pattern {
            background-color: var(--aura-bg);
            /* Smooth emerald gradient with soft light pools, no grain */
            background-image:
                radial-gradient(1100px 650px at 12% 0%, rgba(34, 111, 57, 0.32), transparent 65%),
                radial-gradient(1000px 700px at 100% 100%, rgba(20, 95, 68, 0.38), transparent 65%),
                linear-gradient(180deg, var(--aura-bg-top) 0%, var(--aura-bg) 50%, var(--aura-bg-bottom) 100%);
            position: relative;
            overflow: hidden;
        }

        /* Leaf pattern: very soft, blended into the green */
        .aura-forest-pattern::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp");
            background-repeat: repeat;
            background-size: 320px 320px;
            background-position: center;
            mix-blend-mode: soft-light;
            opacity: 0.12;
            z-index: 0;
        }

        /* Soft vignette for depth */
        .aura-forest-pattern::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 40%, transparent 55%, rgba(2, 18, 12, 0.38) 100%);
            z-index: 1;
        }

        .aura-home {
            overflow-x: clip;
            position: relative;
        }
        .aura-content-layer {
            position: relative;
            z-index: 1;
            isolation: isolate;
        }

        /* =========================================
           FIXED BACKGROUND LAYER
           ========================================= */
        .aura-bg-fixed {
            position: fixed;
            inset: 0;
            z-index: -10;
            pointer-events: none;
        }
        main .aura-forest-pattern {
            background: none;
        }

        /* =========================================
           SCROLL ANIMATION CLASSES
           ========================================= */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s var(--ease-out-expo), transform 0.8s var(--ease-out-expo);
            will-change: opacity, transform;
        }
        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        .animate-zoom-in {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.9s var(--ease-out-expo), transform 0.9s var(--ease-out-expo);
            will-change: opacity, transform;
        }
        .animate-zoom-in.is-visible {
            opacity: 1;
            transform: scale(1);
        }

        /* Footer Specific */
        .aura-footer-pattern {
            background-color: var(--color-glaze);
            color: var(--color-ink);
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            .animate-on-scroll, .animate-zoom-in {
                transition: none !important;
                transform: none !important;
                opacity: 1 !important;
            }
        }
    </style>

    @if(config('services.google.analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google.analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('services.google.analytics_id') }}', {
                'page_title': '{{ trim($__env->yieldContent('title', 'AURA - Escape The Ordinary')) }}',
                'page_path': '{{ request()->path() }}'
            });
        </script>
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="text-cream min-h-screen flex flex-col antialiased selection:bg-rim selection:text-white">

    {{-- Fixed botanical leaf background, shared by every page --}}
    <div class="aura-bg-fixed aura-forest-pattern" aria-hidden="true"></div>

    @include('components.header')

    <main class="flex-grow">
        @yield('content')
    </main>

    @unless(request()->routeIs('events*', 'private-events*') || request()->is('*/events*', '*/private-events*', 'events*', 'private-events*'))
        @include('components.footer')
    @endunless

    @stack('scripts')
</body>
</html>