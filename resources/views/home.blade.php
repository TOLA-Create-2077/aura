@extends('layouts.app')

@section('title', 'Home - AURA')

@push('styles')
<style>
    :root {
        --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        --aura-pink: #ec2f7c;
        --aura-green: #1f6b4f;
        --aura-green-soft: #4fa07f;
    }
    html.lenis, html.lenis body { height: auto; }
    html.lenis { scroll-behavior: auto !important; }
    .lenis.lenis-stopped { overflow: hidden; }
    .aura-forest-pattern { background-attachment: scroll !important; }

    .aura-home { position: relative; background: transparent; }

    .aura-content-layer {
        position: relative; z-index: 2; background: transparent;
        isolation: isolate; overflow-x: clip;
    }
    @supports not (overflow: clip) { .aura-content-layer { overflow-x: hidden; } }

    .aura-home img {
        -webkit-user-drag: none; -webkit-user-select: none;
        user-select: none; -webkit-touch-callout: none;
    }

    /* ===== HERO ===== */
    .stick-hero {
        position: relative; z-index: 1; width: 100%;
        height: calc(100vh - var(--hero-top, 0px));
        height: calc(100svh - var(--hero-top, 0px));
        min-height: 480px; overflow: hidden; background-color: #0f261e;
    }

    /* ===== SHARED MOTION ===== */
    [data-hero-bg] { will-change: transform; }
    [data-hero-layer] { will-change: transform, opacity; }
    .fx-mask { overflow: hidden; padding: .35rem 0; margin: -.35rem 0; }

    .fx-par {
        position: absolute; left: 0; top: -4%; width: 100%; height: 108%;
        overflow: hidden; will-change: transform; backface-visibility: hidden;
    }

    @keyframes hero-in {
        from { opacity: 0; transform: translate3d(0, 14px, 0); }
        to   { opacity: 1; transform: none; }
    }
    .hero-in { opacity: 0; animation: hero-in 0.85s var(--ease-out) forwards; animation-delay: var(--d, 0ms); }

    @keyframes kb { from { transform: scale(1); } to { transform: scale(1.12); } }
    .kb-breathe { animation: kb 6s ease-in-out infinite alternate; will-change: transform; }

    .aura-home.rv-ready [data-rv] {
        transition: opacity .85s var(--ease-out), transform .85s var(--ease-out);
        will-change: opacity, transform;
    }
    .aura-home.rv-ready [data-rv]:not(.is-in) { opacity: 0; transform: translate3d(0, 14px, 0); }
    .aura-home.rv-ready [data-rv="line"]:not(.is-in) { opacity: 0; transform: scaleX(.4); }

    /* ===== RUN SCENES ===== */
    .run-scene {
        position: relative; display: flex; flex-direction: column; justify-content: flex-end;
        min-height: clamp(620px, 118vh, 960px);
        border-radius: 0; background: #0f261e;
    }
    @supports (height: 100svh) { .run-scene { min-height: clamp(620px, 118svh, 960px); } }
    @media (min-width: 1024px) {
        .run-scene.run-scene--lunch { min-height: clamp(620px, 100vh, 860px); }
    }

    .run-text { position: sticky; bottom: 0; z-index: 10; width: 100%; border-radius: 0; }
    .run-scrim {
        position: absolute; inset: -7rem 0 0 0; pointer-events: none; border-radius: inherit;
        background: linear-gradient(to top, rgba(8,24,18,.55), rgba(8,24,18,.28) 55%, rgba(8,24,18,0));
    }

    .aura-link {
        display: inline-block; margin-top: 1.25rem; padding: .25rem 0;
        font-size: .9rem; font-weight: 500; letter-spacing: .04em;
        color: rgba(244,241,234,.9); border-bottom: 1px solid rgba(244,241,234,.45);
        transition: color .25s ease, border-color .25s ease;
    }
    .aura-link:hover { color: #fff; border-color: #fff; }

    /* Gallery strip */
    .aura-marquee-scroller { overflow: hidden; cursor: grab; touch-action: pan-y pinch-zoom; -webkit-user-select: none; user-select: none; }
    .aura-marquee-scroller.is-dragging { cursor: grabbing; }
    .aura-marquee-scroller img { pointer-events: none; }
    .aura-marquee-track { display: flex; width: max-content; will-change: transform; }
    .tile { -webkit-tap-highlight-color: transparent; }
    .tile img { transition: transform .8s var(--ease-out); }
    .tile:hover img { transform: scale(1.04); }

    /* Photo blocks */
    .fx-section { position: relative; }
    .fx-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center; }
    .fx-card { width: auto !important; margin: 0 6px 24px; border-radius: 0; isolation: isolate; }
    @media (min-width: 640px) { .fx-card { margin: 0 12px 40px; } }
    @media (min-width: 1280px) { .fx-card { margin: 0 16px 48px; } }

    .celebrate-full { width: 100%; margin: 0 0 24px; border-radius: 0; isolation: isolate; }
    @media (min-width: 640px)  { .celebrate-full { margin-bottom: 40px; } }
    @media (min-width: 1280px) { .celebrate-full { margin-bottom: 48px; } }

    /* "Celebrate at AURA" title: same space above and below. */
    .cel-head-wrap { padding-top: 8px; padding-bottom: 32px; }
    @media (min-width: 640px)  { .cel-head-wrap { padding-bottom: 48px; } }
    @media (min-width: 1280px) { .cel-head-wrap { padding-bottom: 56px; } }

    /* =====================================================
       LOCATION: sticky image stays put for the WHOLE section.
       Info card, then the CTA, slide UP over the image.
       ===================================================== */
    .aura-location-section {
        --loc-tuck: 1rem;
        --loc-h: calc((100dvh - var(--header-h, 80px) + var(--loc-tuck)) * 0.9);
        position: relative;
        display: block;
        width: 100%;
        margin: 0;
        padding: 0;
        overflow: visible;
        isolation: isolate;
        background: #0b2a20;
    }
    .aura-location-section::after { content: ""; display: block; height: var(--footer-h, 0px); }

    .aura-location-image-sticky {
        position: sticky;
        top: calc(var(--header-h, 80px) - var(--loc-tuck));
        z-index: 1;
        width: 100%;
        height: var(--loc-h);
        overflow: hidden;
        background: #0b2a20;
        transform: translateZ(0);
        backface-visibility: hidden;
    }

    .aura-location-bg {
        position: absolute; inset: 0; z-index: 0; display: block;
        width: 100%; height: 100%;
        object-fit: cover; object-position: center 20%;
    }

    .aura-location-overlay {
        position: absolute; inset: 0; z-index: 1; pointer-events: none;
        background:
            linear-gradient(rgba(4,20,14,.08), rgba(4,20,14,.08)),
            radial-gradient(100% 80% at 0% 0%,     rgba(5,30,22,.38) 0%, rgba(5,30,22,.14) 40%, rgba(5,30,22,0) 70%),
            radial-gradient(100% 80% at 100% 100%, rgba(5,30,22,.42) 0%, rgba(5,30,22,.16) 40%, rgba(5,30,22,0) 70%),
            linear-gradient(180deg, rgba(31,107,79,.10) 0%, rgba(31,107,79,.06) 100%);
    }

    .aura-location-content {
        position: relative; z-index: 2;
        width: 100%; max-width: 1800px; margin: 0 auto;
        margin-top: calc(-1 * var(--loc-h));
        padding: calc(var(--loc-h) - var(--loc-tuck) - 6rem) clamp(.75rem, 2vw, 2.5rem) clamp(.75rem, 2vw, 2.5rem);
        display: flex; flex-direction: column; align-items: center;
        background: transparent;
    }
    .aura-location-info-card {
        width: 100%; position: relative; z-index: 3;
        box-shadow: 0 10px 30px rgba(0,0,0,.22);
    }
    .aura-home.rv-ready .aura-location-info-card[data-rv]:not(.is-in) {
        opacity: 0; transform: translate3d(0, 70px, 0) scale(.98);
    }
    .aura-home.rv-ready .aura-location-info-card[data-rv] { transition-duration: 1.1s; }

    .aura-footer-cta {
        position: relative; z-index: 5;
        width: 100%; margin: 0; border-radius: 0;
        overflow: hidden;
        min-height: 0;
        padding: clamp(1.5rem, 3.5vh, 2.5rem) 1.25rem;
        display: flex; flex-direction: column; justify-content: center; align-items: center;
        scroll-margin-top: calc(var(--header-h, 80px) + 16px);
        background-color: #0e4533;
        background-image:
            radial-gradient(700px 320px at 18% 0%, rgba(52,140,98,.35), transparent 65%),
            radial-gradient(600px 300px at 90% 100%, rgba(34,111,57,.30), transparent 65%),
            linear-gradient(180deg, #11513b 0%, #0b3b2b 100%);
        box-shadow: 0 -24px 60px rgba(0,0,0,.35);
    }
    .aura-footer-cta::before {
        content: ""; position: absolute; inset: 0;
        background-image: url("https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/leaf-pattern.webp");
        background-repeat: repeat; background-size: 320px 320px; background-position: center;
        mix-blend-mode: soft-light; opacity: .16; pointer-events: none; z-index: 0;
    }
    .aura-footer-cta > * { position: relative; z-index: 1; }
    .aura-footer-cta h2 { margin: 0; }

    .cta-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: .85rem;
        width: 100%; max-width: 22rem; margin: 1.1rem auto 0;
    }
    .cta-grid > .cta-main { grid-column: 1 / -1; }
    @media (min-width: 640px) {
        .cta-grid { display: flex; flex-direction: row; justify-content: center; align-items: center; max-width: none; width: auto; gap: 1rem; }
        .cta-grid > .cta-main { grid-column: auto; }
    }
    @media (max-width: 639px) {
        .aura-location-section { --loc-tuck: .75rem; --loc-h: calc(100dvh - var(--header-h, 70px) + var(--loc-tuck)); }
        .aura-location-content { min-height: var(--loc-h); justify-content: flex-end; padding: 6rem 1rem 1rem; }
        .aura-location-info-card { padding: 1.25rem; gap: 1.25rem; }
        .aura-location-info-card .loc-rating { flex-wrap: nowrap; column-gap: .75rem; }
        .aura-location-info-card .loc-badge { width: 64px; }
        .aura-location-info-card .loc-scores { flex-wrap: nowrap; column-gap: .875rem; min-width: 0; white-space: nowrap; }
        .aura-location-info-card .loc-scores a > div:first-child { font-size: 10px; letter-spacing: .08em; }
        .aura-location-info-card .loc-scores a > div:last-child { font-size: .75rem; }
        .aura-location-info-card .loc-details { row-gap: .85rem; }
        .aura-location-info-card .loc-details > [data-rv] { border-top: 0; padding-top: 0; }
        .aura-location-info-card .loc-details p { margin-top: .25rem; }
        .aura-footer-cta { min-height: 0; padding: 1.75rem 1rem; }
        .cta-grid { max-width: 22rem; margin-top: 1.2rem; gap: .7rem; }
    }

    /* Celebrate slider spacing */
    @media (min-width: 640px) {
        .celebrate-full .cel-body { padding-bottom: 3.5rem; }
        .celebrate-full .cel-title { margin-top: .75rem; }
        .celebrate-full .cel-text { margin-top: .75rem; }
        .celebrate-full .cel-actions { margin-top: 1.5rem; gap: 1rem; }
    }
    @media (max-width: 639px) {
        .celebrate-full .cel-body { padding: 10rem 1.5rem 3.25rem; }
        .celebrate-full .cel-body p:first-child { font-size: 10px; }
        .celebrate-full .cel-title { margin-top: .5rem; }
        .celebrate-full .cel-text { margin-top: .6rem; line-height: 1.55; }
        .celebrate-full .cel-actions { flex-direction: row; flex-wrap: nowrap; align-items: center; gap: 1rem; margin-top: 1.1rem; }
        .celebrate-full .cel-actions a { white-space: nowrap; }
    }
    @media (max-height: 700px) and (min-width: 640px) {
        .aura-footer-cta { padding-top: 1.25rem; padding-bottom: 1.25rem; }
    }

    /* Footer: preserve the supplied AURA botanical 3-column layout. */
    body footer {
        position: relative; z-index: 3;
        margin-top: calc(-1 * var(--footer-h, 0px)) !important; box-sizing: border-box; width: 100%;
        min-height: max(0px, calc(100dvh - var(--header-h, 0px) - var(--cta-h, 0px)));
        display: block; text-align: left;
    }
    body footer > div { width: 100%; max-width: none; margin-left: auto; margin-right: auto; }
    body footer p, body footer h2, body footer h3, body footer h4,
    body footer li, body footer a, body footer address { text-align: inherit; }
    body footer .grid { justify-items: stretch; text-align: inherit; }
    body footer nav { justify-content: flex-end; }
    @media (max-width: 767px) {
        body footer { text-align: center; }
        body footer .grid { justify-items: center; text-align: center; }
        body footer nav { justify-content: center; }
        body footer .flex { justify-content: center; }
    }

    /* =====================================================
       TYPOGRAPHY SCALE  (one place to tune every size)
       Page title > Section title > Card title > Body > Small
       ===================================================== */
    .aura-home .hero-title {
        font-size: clamp(2.1rem, 4.2vw, 3.25rem);
        font-weight: 500; letter-spacing: .02em; line-height: 1.15;
    }
    .stick-hero p.hero-in {
        font-size: clamp(.95rem, 1.4vw, 1.2rem);
        letter-spacing: .03em; line-height: 1.5;
    }

    /* Section titles: all the same size */
    .aura-home .feat-title,
    .aura-home .lunch-title,
    .aura-home .cel-heading,
    .aura-footer-cta h2 {
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 500; letter-spacing: .015em; line-height: 1.2;
    }

    /* Intro block */
    .aura-home .intro-title {
        font-size: clamp(.85rem, 1.25vw, 1.05rem);
        letter-spacing: .18em; line-height: 1.8;
    }
    .aura-home .intro-text {
        font-size: clamp(.95rem, 1.05vw, 1.05rem);
        line-height: 1.85;
    }

    /* Body text on photos */
    .aura-home .feat-text,
    .aura-home .lunch-text {
        font-size: clamp(.95rem, 1.1vw, 1.05rem);
        line-height: 1.75; letter-spacing: .01em;
    }

    /* Celebrate slider */
    .celebrate-full .cel-title { font-size: clamp(1.5rem, 2.6vw, 2.25rem); line-height: 1.2; }
    .celebrate-full .cel-text  { font-size: clamp(.9rem, 1vw, 1rem); }

    /* =====================================================
       PREMIUM BUTTONS: one consistent style everywhere
       ===================================================== */
    .aura-home a.aura-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
        min-height: 0 !important;
        min-width: 0 !important;
        padding: .7rem 1.7rem !important;
        font-size: .85rem !important;
        font-weight: 500 !important;
        letter-spacing: .06em !important;
        line-height: 1.2 !important;
        border-radius: 9999px;
        transform: none !important;
        box-shadow: none !important;
        transition: background-color .3s ease, border-color .3s ease, color .3s ease !important;
    }
    @media (max-width: 639px) {
        .stick-hero a.aura-btn { flex: 0 1 10rem !important; padding: .7rem 1rem !important; font-size: .8rem !important; }
        .aura-footer-cta a.aura-btn { padding: .7rem 1rem !important; font-size: .82rem !important; }
    }

    /* Make sure taps always reach the buttons (phone) */
    .stick-hero a.aura-btn {
        position: relative; z-index: 30;
        pointer-events: auto;
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
        cursor: pointer;
    }

    /* Glass outline: View Menus, WhatsApp, Telegram, Celebrate secondary */
    .aura-home .aura-btn--green {
        background-color: rgb(15 38 30 / .35) !important;
        border: 1px solid rgb(255 255 255 / .5) !important;
        color: #fff !important;
        -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
    }
    .aura-home .aura-btn--green:hover {
        background-color: color-mix(in srgb, var(--aura-green) 92%, transparent) !important;
        border-color: var(--aura-green) !important;
        color: #fff !important;
    }

    /* Solid light: Book a Table, Celebrate primary */
    .aura-home .aura-btn--pink {
        background-color: rgb(244 241 234 / .94) !important;
        border: 1px solid transparent !important;
        color: #14241e !important;
    }
    .aura-home .aura-btn--pink:hover {
        background-color: var(--aura-pink) !important;
        border-color: var(--aura-pink) !important;
        color: #fff !important;
    }

    /* Celebrate on phone: pill first, underlined link beside it */
    @media (max-width: 639px) {
        .aura-home .celebrate-full .cel-main { order: 1; }
        .aura-home .celebrate-full .cel-link {
            order: 2; padding: .5rem 0 !important; border-radius: 0 !important;
            background: transparent !important; color: #fff !important;
            border: 0 !important; border-bottom: 1px solid rgba(255,255,255,.5) !important;
            -webkit-backdrop-filter: none; backdrop-filter: none;
        }
        .aura-home .celebrate-full .cel-link:hover {
            background: transparent !important; color: #fff !important;
            border-bottom-color: #fff !important;
        }
    }

    /* Our Story button: pink on hover, no animation */
    .aura-home .intro-link {
        transition: none !important;
        transform: none !important;
    }
    .aura-home .intro-link:hover,
    .aura-home .intro-link:focus-visible {
        background-color: var(--aura-pink);
        border-color: var(--aura-pink);
        color: #fff;
    }

    /* =====================================================
       PHONE: intro text + gallery fit in ONE screen (no extra scrolling)
       The gallery photos take whatever height is left under the text.
       ===================================================== */
    @media (max-width: 639px) {
        .intro-screen {
            display: flex; flex-direction: column;
            min-height: 100vh;
            min-height: 100svh;
        }
        /* top padding clears the fixed header */
        .intro-screen > .intro-section {
            flex: none;
            padding: calc(var(--header-h, 64px) + .75rem) 1.25rem .5rem;
        }
        .intro-section .intro-title { font-size: .78rem; letter-spacing: .14em; line-height: 1.6; }
        .intro-section [data-rv="line"] { margin: .75rem 0; }
        .intro-section p.intro-text { font-size: .9rem; line-height: 1.6; margin-top: .6rem; }
        .intro-section a { margin-top: 1rem; padding: .55rem 1.4rem; font-size: .85rem; }

        .intro-screen > .gallery-section {
            flex: 1 1 auto; min-height: 170px;
            display: flex; flex-direction: column;
            padding-top: .5rem; padding-bottom: .75rem;
        }
        .gallery-section > [data-rv] { flex: 1 1 0; min-height: 0; display: flex; flex-direction: column; }
        .gallery-section #auraMarquee { flex: 1 1 0; min-height: 0; }
        .gallery-section .aura-marquee-track,
        .gallery-section .aura-marquee-track > div { height: 100%; }
        .gallery-section .aura-marquee-track .tile { height: 100% !important; }
    }

    /* =====================================================
       CTA "Plan Your AURA Experience": slightly bigger
       (kept last so it overrides the earlier CTA rules)
       ===================================================== */
    .aura-footer-cta {
        padding: clamp(2rem, 5vh, 3.25rem) 1.25rem;
    }
    .aura-footer-cta h2 {
        font-size: clamp(1.9rem, 3.4vw, 2.7rem);
    }
    .cta-grid {
        margin-top: 1.4rem;
        gap: 1rem;
    }
    .aura-home .aura-footer-cta a.aura-btn {
        padding: .8rem 2rem !important;
        font-size: .92rem !important;
    }
    @media (max-width: 639px) {
        .aura-footer-cta { padding: 2.25rem 1rem; }
        .aura-footer-cta h2 { font-size: 1.85rem; }
        .cta-grid { margin-top: 1.3rem; gap: .75rem; }
        .aura-home .aura-footer-cta a.aura-btn {
            padding: .75rem 1rem !important;
            font-size: .86rem !important;
        }
    }
    @media (max-height: 700px) and (min-width: 640px) {
        .aura-footer-cta { padding-top: 1.5rem; padding-bottom: 1.5rem; }
    }

    @media (prefers-reduced-motion: reduce) {
        .aura-btn { transition: none !important; }
        .hero-in { opacity: 1 !important; transform: none !important; animation: none !important; }
        .kb-breathe { animation: none !important; transform: none !important; }
        .tile img { animation: none !important; transform: none !important; transition: none !important; }
        [data-hero-bg], [data-hero-layer], .fx-par { will-change: auto; }
        html { scroll-behavior: auto; }
    }
</style>
@endpush

@section('content')
<div class="aura-home w-full" x-data="{ activeImage: null }">

    <!-- ============================================
         1. HERO
         ============================================= -->
    <section x-data="{
        activeSlide: 0,
        timer: null,
        tx: 0,
        ty: 0,
        isPaused: false,
        images: [
            'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Slide/hero-slide-4.webp',
            'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Slide/hero-slide-2.webp',
            'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Slide/hero-slide-3.webp',
            'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Slide/rooftop-bar-day.webp'
        ],
        go(i) {
            if (i === this.activeSlide) { this.restart(); return; }
            this.activeSlide = i;
            this.restart();
        },
        next() { this.activeSlide = (this.activeSlide + 1) % this.images.length; },
        prev() { this.activeSlide = (this.activeSlide - 1 + this.images.length) % this.images.length; },
        restart() {
            if (this.timer) { clearInterval(this.timer); this.timer = null; }
            if (this.isPaused) return;
            this.timer = setInterval(() => { this.next(); }, 8000);
        },
        swipe(endX, endY) {
            const dx = endX - this.tx;
            const dy = endY - this.ty;
            if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                if (dx < 0) { this.next(); } else { this.prev(); }
                this.restart();
            }
            this.tx = 0;
            this.ty = 0;
        },
        init() {
            this.$nextTick(() => { this.restart(); });
            this._onVis = () => {
                if (document.hidden) {
                    this.isPaused = true;
                    if (this.timer) { clearInterval(this.timer); this.timer = null; }
                } else {
                    this.isPaused = false;
                    this.restart();
                }
            };
            document.addEventListener('visibilitychange', this._onVis);
            this._onDestroy = () => {
                if (this.timer) { clearInterval(this.timer); this.timer = null; }
                document.removeEventListener('visibilitychange', this._onVis);
            };
            this.$el.addEventListener('alpine:destroy', this._onDestroy);
        }
    }"
    @touchstart.passive="tx = $event.touches[0].clientX; ty = $event.touches[0].clientY"
    @touchend.passive="swipe($event.changedTouches[0].clientX, $event.changedTouches[0].clientY)"
    class="stick-hero flex items-center justify-center">

        <div data-hero-bg class="absolute inset-0" style="isolation: isolate;">
            <template x-for="(image, index) in images" :key="'slide-' + index">
                <div class="absolute inset-0 w-full h-full transition-opacity duration-[1400ms] ease-out"
                     :style="activeSlide === index
                        ? 'opacity: 1; z-index: 2; pointer-events: auto;'
                        : 'opacity: 0; z-index: 1; pointer-events: none;'">
                    <img :src="image" alt="AURA Rooftop Dining Phnom Penh" draggable="false" class="fx-bg kb-breathe">
                    <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/15 to-[#0f261e]/55"></div>
                </div>
            </template>
        </div>

        <div data-hero-dim class="absolute inset-0 z-[5] bg-[#0f261e] opacity-0 pointer-events-none"></div>

        <div class="relative z-10 text-center px-5 w-full max-w-4xl mx-auto">
            <div class="flex flex-col items-center">

                <div data-hero-layer data-speed="0.35" data-fade="0.10">
                    <h1 class="hero-title hero-in font-serif-editorial text-white drop-shadow-md" style="--d:200ms">
                        Welcome to AURA
                    </h1>
                </div>

                <div data-hero-layer data-speed="0.22" data-fade="0.18">
                    <p class="hero-in mt-3 sm:mt-4 text-[#f4f1ea]/95 font-normal drop-shadow" style="--d:450ms">
                        Mekong Modern Rooftop Dining in Phnom Penh
                    </p>
                </div>

                <div data-hero-layer data-speed="0.10" data-fade="0.26" class="hidden sm:flex w-full justify-center">
                    <div class="hero-in mt-7 w-full flex flex-row items-stretch justify-center gap-3 sm:gap-4" style="--d:700ms">
                        <a href="{{ route('menu') }}" class="aura-btn aura-btn--green flex-none text-center">
                            View Menus
                        </a>
                        <a href="{{ route('reservation') }}" class="aura-btn aura-btn--pink flex-none text-center">
                            Book a Table
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="sm:hidden absolute inset-x-0 bottom-6 z-30 px-5">
            <div data-hero-layer data-speed="0.10" data-fade="0.26">
                <div class="hero-in flex flex-row items-stretch justify-center gap-3" style="--d:700ms">
                    <a href="{{ route('menu') }}" class="aura-btn aura-btn--green flex-1 text-center">
                        View Menus
                    </a>
                    <a href="{{ route('reservation') }}" class="aura-btn aura-btn--pink flex-1 text-center">
                        Book a Table
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="aura-content-layer relative">

        <!-- 2 + 3. INTRO + GALLERY (fit in one phone screen) -->
        <div class="intro-screen">

        <!-- 2. EDITORIAL INTRO -->
        <section class="intro-section py-14 sm:py-24 px-5 sm:px-8 text-center">
            <div class="max-w-4xl mx-auto flex flex-col items-center">

                <div class="fx-mask">
                    <h2 data-rv="soft" data-o="0" class="intro-title font-semibold uppercase text-[#f4f1ea]">
                        DISCOVER THE WORLD OF MEKONG MODERN DINING.
                        <span class="block mt-1">KHMER-ROOTED, WORLD-OPEN.</span>
                    </h2>
                </div>

                <div data-rv="line" data-o="1" class="w-12 h-[1.5px] bg-[#3b7a62] my-5"></div>

                <p data-rv="soft" data-o="2" class="intro-text text-[#dce4df]/90 max-w-3xl">
                    Made for discerning explorers, AURA is where Cambodia's culinary heritage meets a modern twist. Khmer classics, signature steaks from the charcoal grill and craft cocktails with a local touch, served by a charming team in a warm, contemporary rooftop lounge in the heart of Phnom Penh.
                </p>

                <p data-rv="soft" data-o="3" class="intro-text mt-4 text-[#dce4df]/90 max-w-3xl">
                    Perfect for tasteful explorers to discover quality Cambodian culinary heritage with a modern twist and a contemporary rooftop atmosphere in Phnom Penh.
                </p>

                <div data-rv="soft" data-o="4">
                    <a href="/our-story"
                       class="intro-link mt-7 inline-flex items-center gap-2 px-7 py-3 rounded-full border border-white/30 bg-white/5 text-sm text-[#f4f1ea] tracking-wide">
                        <span>Our Story</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 3. MARQUEE GALLERY -->
        @php
            $r2 = 'https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura';
            $marquee = [
                ['src' => $r2.'/Hero/1.webp', 'alt' => 'AURA Lounge'],
                ['src' => $r2.'/Hero/2.webp', 'alt' => 'AURA Evening Vibe'],
                ['src' => $r2.'/Hero/3.webp', 'alt' => 'Charcoal & Culinary Craft'],
                ['src' => $r2.'/Hero/4.webp', 'alt' => 'Phnom Penh Rooftop View'],
                ['src' => $r2.'/Hero/5.webp', 'alt' => 'AURA Dining Experience'],
                ['src' => $r2.'/Hero/1.webp', 'alt' => 'AURA Rooftop Atmosphere'],
                ['src' => $r2.'/Hero/3.webp', 'alt' => 'Signature Grilled Steak'],
            ];
        @endphp
        <section class="gallery-section pb-10 pt-4 px-1.5 sm:px-2">
            <div data-rv="soft" data-o="0">
                <div id="auraMarquee" data-marquee data-moved="0" class="aura-marquee aura-marquee-scroller relative w-full">
                    <div class="aura-marquee-track">
                        @foreach ([false, true] as $isClone)
                            <div class="flex shrink-0 gap-1.5 sm:gap-2 pr-1.5 sm:pr-2" @if($isClone) aria-hidden="true" @endif>
                                @foreach ($marquee as $img)
                                    <div @click='if ($el.closest("[data-marquee]").dataset.moved !== "1") activeImage = @json($img["src"])'
                                         class="tile relative w-[75vw] max-w-[320px] h-[260px] sm:max-w-none sm:w-[460px] sm:h-[368px] lg:w-[560px] lg:h-[448px] shrink-0 overflow-hidden cursor-pointer bg-[#0b1b15]">
                                        <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}" loading="eager" decoding="async" draggable="false" class="w-full h-full object-cover">
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        </div><!-- /.intro-screen -->

        <!-- 4. FEATURED ROTATOR -->
        @php
            $featured = [
                [
                    'img'  => $r2.'/Hero/wagyu-tomahawk.webp',
                    'alt'  => 'Khmer-bred Wagyu, Farm to Flame',
                    'l1'   => 'Khmer-bred Wagyu,',
                    'l2'   => 'Farm to Flame',
                    'text' => "Discover Cambodia's first home-bred Wagyu, raised on a specialty farm in Kampong Chhnang province. Patiently aged and seared over local charcoal for buttery, richly marbled steak cuts.",
                    'cta'  => 'Explore our Steak Menu',
                    'href' => '/menu/steak/steaks',
                ],
                [
                    'img'  => $r2.'/Hero/cocktail-pour.webp',
                    'alt'  => 'Craft Cocktails with Khmer Soul',
                    'l1'   => 'Craft Cocktails',
                    'l2'   => 'with Khmer Soul',
                    'text' => 'Taste our signatures - Khmer heritage with a cosmopolitan twist. Poured from local award-winning distilleries with native botanicals like lemongrass and Kampot pepper, echoing the spirit of modern Phnom Penh.',
                    'cta'  => 'Discover our Signature Cocktails',
                    'href' => '/menu/bar/signature-cocktails',
                ],
                [
                    'img'  => $r2.'/Hero/tiger-prawns.webp',
                    'alt'  => 'A Mekong Modern Culinary Experience',
                    'l1'   => 'A Mekong Modern',
                    'l2'   => 'Culinary Experience',
                    'text' => 'Savour Khmer Royal cuisine classics with a modern hand — from fish amok to beef lok lak — paired with a curated selection of Pan-Asian specialties. Rooted in Cambodia, open to the world.',
                    'cta'  => 'See Our Local Specialties',
                    'href' => route('menu'),
                ],
            ];
        @endphp
        <section data-scene
            x-data="{
                i: 0, n: {{ count($featured) }}, ms: 15000, t: null, paused: false, tx: 0, ty: 0,
                go(k) { if (k === this.i) return; this.i = k; this.restart(); },
                next() { this.i = (this.i + 1) % this.n; },
                prev() { this.i = (this.i - 1 + this.n) % this.n; },
                swipe(ex, ey) {
                    const dx = ex - this.tx, dy = ey - this.ty;
                    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                        if (dx < 0) { this.next(); } else { this.prev(); }
                        this.restart();
                    }
                },
                restart() {
                    clearInterval(this.t); this.t = null;
                    if (this.paused || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.t = setInterval(() => this.next(), this.ms);
                },
                init() {
                    this.restart();
                    this._v = () => { this.paused = document.hidden; this.restart(); };
                    document.addEventListener('visibilitychange', this._v);
                },
                destroy() { clearInterval(this.t); document.removeEventListener('visibilitychange', this._v); }
            }"
            @touchstart.passive="tx = $event.touches[0].clientX; ty = $event.touches[0].clientY"
            @touchend.passive="swipe($event.changedTouches[0].clientX, $event.changedTouches[0].clientY)"
            class="run-scene fx-card">
            <div class="absolute inset-0 overflow-hidden" style="border-radius: inherit;">
                <div data-par class="fx-par">
                    @foreach ($featured as $k => $s)
                        <img src="{{ $s['img'] }}" alt="{{ $s['alt'] }}" @if($k > 0) loading="lazy" @endif decoding="async" draggable="false"
                             class="fx-bg transition-opacity duration-[1400ms] ease-out"
                             :class="i === {{ $k }} ? 'opacity-100' : 'opacity-0'">
                    @endforeach
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f261e]/45 via-black/10 to-transparent"></div>
            </div>

            <div class="run-text">
                <div class="run-scrim"></div>

                <div class="relative text-center px-5 sm:px-16 pt-10 pb-12 sm:pb-16 max-w-3xl mx-auto w-full">
                    <div data-rv="soft" data-o="0" class="grid">
                        @foreach ($featured as $k => $s)
                            <div style="grid-area: 1 / 1;" class="transition-all duration-700 ease-out"
                                 :class="i === {{ $k }} ? 'opacity-100 translate-y-0 delay-300' : 'opacity-0 translate-y-3 pointer-events-none'"
                                 :aria-hidden="i === {{ $k }} ? 'false' : 'true'">
                                <h2 class="feat-title font-serif-editorial text-white drop-shadow-md">
                                    {{ $s['l1'] }}
                                    <span class="block">{{ $s['l2'] }}</span>
                                </h2>
                                <p class="feat-text mt-3 sm:mt-4 text-[#f4f1ea]/95 max-w-2xl mx-auto drop-shadow">{{ $s['text'] }}</p>
                                <a href="{{ $s['href'] }}" :tabindex="i === {{ $k }} ? 0 : -1" class="aura-link">{{ $s['cta'] }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. BUSINESS LUNCH -->
        <section data-scene class="run-scene run-scene--lunch fx-card">
            <div class="absolute inset-0 overflow-hidden" style="border-radius: inherit;">
                <div data-par class="fx-par">
                    <img src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/gallery/7%20(1).webp"
                         alt="Business Lunch at AURA" loading="lazy" decoding="async" draggable="false" class="fx-bg">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f261e]/45 via-black/10 to-transparent"></div>
            </div>

            <div class="run-text">
                <div class="run-scrim"></div>
                <div class="relative text-center px-5 pt-10 pb-12 sm:pb-16 max-w-4xl mx-auto">
                    <h2 data-rv="soft" data-o="0" class="lunch-title font-serif-editorial text-white drop-shadow-md">
                        Business Lunch
                    </h2>
                    <p data-rv="soft" data-o="1" class="lunch-text mt-4 sm:mt-5 text-[#f4f1ea]/95 drop-shadow">
                        Choose a Set Menu, local or Western, or order freely from the à la carte.
                        <span class="block mt-1">Quick enough for a meeting, complete enough to close on.</span>
                    </p>
                    <div data-rv="soft" data-o="2">
                        <a href="{{ route('menu') }}" class="aura-link">See Our Lunch Menu</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. CELEBRATE AT AURA -->
        @php
            $celebrate = [
                [
                    'img' => $r2.'/Hero/birthday-celebration.webp', 'alt' => 'Birthday Nights at AURA',
                    'title' => 'Birthday Nights',
                    'l1' => 'Give your birthday its own aura.',
                    'l2' => 'Balloon arches, a candle-lit plate and a toast.',
                    'a' => 'Peek at the Setup', 'a_href' => '/events',
                    'b' => 'Plan Your Birthday', 'b_href' => '/events#enquire',
                ],
                [
                    'img' => $r2.'/Hero/private-event-rooftop-party.webp', 'alt' => 'Private Events at AURA',
                    'title' => 'Private Events',
                    'l1' => 'Host your private event atop Bassac Lane.',
                    'l2' => 'Buffet spreads and the charcoal grill, all yours.',
                    'a' => 'Explore the Event Space', 'a_href' => '/events',
                    'b' => 'Enquire', 'b_href' => '/events#enquire',
                ],
                [
                    'img' => $r2.'/Hero/private-event-celebration.webp', 'alt' => 'VIP Groups at AURA',
                    'title' => 'VIP Groups',
                    'l1' => 'Give your group its own Mekong Modern night.',
                    'l2' => 'Reserved seating and shareable plates for your whole group.',
                    'a' => 'View Group Perks', 'a_href' => '/events',
                    'b' => 'Reserve Your Group', 'b_href' => '/events#enquire',
                ],
                [
                    'img' => $r2.'/Hero/nye-celebration.webp', 'alt' => "New Year's Eve at AURA",
                    'title' => "New Year's Eve",
                    'l1' => "Not sure where to celebrate New Year's in Phnom Penh?",
                    'l2' => 'AURA is the place. Sip your drinks and enjoy our signature Khmer wagyu as the year changes.',
                    'a' => 'See NYE Highlights', 'a_href' => '/events',
                    'b' => 'Book Now', 'b_href' => '/events#enquire',
                ],
            ];
        @endphp

        <div data-rv="soft" data-o="0" class="cel-head-wrap w-full text-center px-5">
            <h2 class="cel-heading font-serif-editorial text-white drop-shadow">
                Celebrate at AURA
            </h2>
        </div>

        <section data-scene
            x-data="{
                i: 0, n: {{ count($celebrate) }}, ms: 9000, t: null, paused: false,
                go(k) { this.i = k; this.restart(); },
                next() { this.i = (this.i + 1) % this.n; },
                restart() {
                    clearInterval(this.t); this.t = null;
                    if (this.paused || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.t = setInterval(() => this.next(), this.ms);
                },
                init() {
                    this.restart();
                    this._v = () => { this.paused = document.hidden; this.restart(); };
                    document.addEventListener('visibilitychange', this._v);
                },
                destroy() { clearInterval(this.t); document.removeEventListener('visibilitychange', this._v); }
            }"
            class="celebrate-full fx-section relative w-full min-h-[100svh] sm:min-h-[760px] lg:min-h-[92vh] flex flex-col justify-end items-start overflow-hidden bg-[#121614]">

            <div class="absolute inset-0 overflow-hidden">
                <div data-par class="fx-par">
                    @foreach ($celebrate as $k => $s)
                        <img src="{{ $s['img'] }}" alt="{{ $s['alt'] }}" @if($k > 0) loading="lazy" @endif decoding="async" draggable="false"
                             class="absolute inset-0 w-full h-full object-cover transition-opacity duration-[1000ms] ease-out"
                             :class="i === {{ $k }} ? 'opacity-100' : 'opacity-0'">
                    @endforeach
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#0f261e]/90 via-[#0f261e]/45 to-black/10"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-black/40 via-transparent to-transparent"></div>
            </div>

            <div data-drift class="cel-body relative z-10 w-full px-6 sm:px-14 lg:px-20 pt-40 sm:pt-28 pb-28 sm:pb-36">
                <div class="grid">
                    @foreach ($celebrate as $k => $s)
                        <div style="grid-area: 1 / 1;" class="max-w-3xl text-left transition-opacity duration-500 ease-out"
                             :class="i === {{ $k }} ? 'opacity-100' : 'opacity-0 pointer-events-none'"
                             :aria-hidden="i === {{ $k }} ? 'false' : 'true'">

                            <p class="text-[11px] sm:text-sm font-medium uppercase tracking-[0.3em] text-white/70">{{ $s['title'] }}</p>

                            <h3 class="cel-title mt-6 sm:mt-8 font-serif-editorial font-normal text-white drop-shadow">
                                {{ $s['l1'] }}
                            </h3>

                            <p class="cel-text mt-6 sm:mt-8 text-[#f4f1ea]/90 leading-relaxed">{{ $s['l2'] }}</p>

                            <div class="cel-actions mt-10 sm:mt-12 flex flex-col sm:flex-row items-stretch sm:items-center gap-4 sm:gap-6 w-full sm:w-auto">
                                <a href="{{ $s['a_href'] }}" :tabindex="i === {{ $k }} ? 0 : -1"
                                   class="cel-link aura-btn aura-btn--pink text-center">
                                    {{ $s['a'] }}
                                </a>
                                <a href="{{ $s['b_href'] }}" :tabindex="i === {{ $k }} ? 0 : -1"
                                   class="cel-main aura-btn aura-btn--green text-center">
                                    {{ $s['b'] }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="absolute bottom-6 sm:bottom-8 right-6 sm:right-12 z-20 flex items-center gap-2.5">
                @foreach ($celebrate as $k => $s)
                    <button type="button" @click="go({{ $k }})" aria-label="Show slide {{ $k + 1 }}"
                            class="relative w-2 h-2 rounded-full transition-all duration-300"
                            :class="i === {{ $k }} ? 'bg-white' : 'bg-white/40 hover:bg-white/70'">
                        <span class="absolute -inset-2"></span>
                    </button>
                @endforeach
            </div>
        </section>

        <!-- ============================================
             7. LOCATION + CTA
             ============================================= -->
        <section class="aura-location-section" id="auraLocation">

            <div class="aura-location-image-sticky">
                <img src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/exterior-storefront-street.webp"
                     alt="AURA Restaurant & Lounge storefront"
                     class="aura-location-bg" loading="lazy" decoding="async" draggable="false">
                <div aria-hidden="true" class="aura-location-overlay"></div>
            </div>

            <div class="aura-location-content">
                <div data-rv="soft" data-o="0" class="aura-location-info-card bg-[#EFEEE2] text-[#38413c] rounded-sm p-5 sm:p-7 lg:p-8 flex flex-col md:flex-row md:items-center gap-6 md:gap-8">

                    <div class="loc-rating flex flex-wrap items-center gap-x-5 gap-y-4 md:shrink-0 border-b md:border-b-0 border-[#d3d3c6] pb-5 md:pb-0">
                        <img src="https://pub-1389709b92454c23abb16833e6472e50.r2.dev/aura/Hero/tripadvisor-travelers-choice-2026.svg"
                             alt="Tripadvisor Travelers' Choice 2026" draggable="false"
                             class="loc-badge w-[88px] sm:w-[112px] lg:w-[125px] h-auto object-contain shrink-0">
                        <div class="loc-scores flex flex-wrap gap-x-6 sm:gap-x-8 gap-y-3">
                            <a href="https://www.tripadvisor.com/" target="_blank" rel="noopener noreferrer" class="block hover:opacity-75 transition">
                                <div class="text-[11px] sm:text-xs tracking-[0.16em] uppercase text-[#5f6761] font-semibold">Tripadvisor</div>
                                <div class="mt-1 text-xl sm:text-2xl font-semibold text-[#2b332f]">★ 4.9</div>
                                <div class="mt-0.5 text-sm text-[#7a817c]">228 reviews</div>
                            </a>
                            <a href="https://maps.app.goo.gl/NYRN24Ri7BGRSwZ6A" target="_blank" rel="noopener noreferrer" class="block hover:opacity-75 transition">
                                <div class="text-[11px] sm:text-xs tracking-[0.16em] uppercase text-[#5f6761] font-semibold">Google</div>
                                <div class="mt-1 text-xl sm:text-2xl font-semibold text-[#2b332f]">★ 4.7</div>
                                <div class="mt-0.5 text-sm text-[#7a817c]">1,000 reviews</div>
                            </a>
                        </div>
                    </div>

                    <div class="hidden md:block self-stretch w-px bg-[#d3d3c6]"></div>

                    <div class="loc-details flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[auto_auto_auto] lg:justify-between gap-x-7 gap-y-5">
                        <div data-rv="soft" data-o="1" class="border-t border-[#cfcfc2] pt-3">
                            <div class="text-[11px] sm:text-xs tracking-[0.16em] uppercase text-[#5f6761] font-semibold">Address</div>
                            <p class="mt-2 text-[14px] sm:text-[15px] text-[#38413c] leading-relaxed">14 St 308, Tonle Bassac<span class="block">Chamkar Mon, Phnom Penh</span></p>
                            <a href="https://maps.app.goo.gl/NYRN24Ri7BGRSwZ6A" target="_blank" rel="noopener noreferrer"
                               class="mt-3 hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#0b3b2d] hover:bg-[#10503c] text-white text-sm font-medium transition-colors duration-300 active:scale-95">Get directions</a>
                        </div>
                        <div data-rv="soft" data-o="2" class="border-t border-[#cfcfc2] pt-3">
                            <div class="text-[11px] sm:text-xs tracking-[0.16em] uppercase text-[#5f6761] font-semibold">Hours</div>
                            <p class="mt-2 text-[14px] sm:text-[15px] text-[#38413c] leading-relaxed">Monday – Sunday<span class="block">11:30 AM – 01:00 AM</span></p>
                        </div>
                        <div data-rv="soft" data-o="3" class="border-t border-[#cfcfc2] pt-3 sm:col-span-2 lg:col-span-1">
                            <div class="text-[11px] sm:text-xs tracking-[0.16em] uppercase text-[#5f6761] font-semibold">Getting here</div>
                            <p class="mt-2 text-[14px] sm:text-[15px] text-[#38413c] leading-relaxed">Ground floor, street entrance on St 308.</p>
                        </div>
                        <!-- Phone only: button sits at the bottom of the card -->
                        <div class="sm:hidden">
                            <a href="https://maps.app.goo.gl/NYRN24Ri7BGRSwZ6A" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-[#0b3b2d] text-white text-sm font-medium active:scale-95">Get directions</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA: inside the section so it scrolls up over the sticky image, then touches the footer -->
            <div class="aura-footer-cta fx-cta text-center">
                <div class="fx-mask">
                    <h2 data-rv="soft" data-o="0" class="font-serif-editorial font-medium text-white text-center drop-shadow-lg">
                        Plan Your<br class="sm:hidden"> AURA Experience
                    </h2>
                </div>
                <div data-rv="line" data-o="1" class="w-16 h-[2px] bg-[#a9d5bd] mt-3 mx-auto"></div>
                <div data-rv="soft" data-o="2" class="cta-grid">
                    <a href="{{ route('reservation') }}" class="cta-main aura-btn aura-btn--pink text-center">Book a table</a>
                    <a href="https://wa.me/85598663389" target="_blank" rel="noopener noreferrer" class="aura-btn aura-btn--green"><i class="fa-brands fa-whatsapp"></i><span>WhatsApp</span></a>
                    <a href="https://t.me/auraphnompenh" target="_blank" rel="noopener noreferrer" class="aura-btn aura-btn--green"><i class="fa-brands fa-telegram"></i><span>Telegram</span></a>
                </div>
            </div>
        </section>

    </div>

    <!-- Lightbox -->
    <div x-show="activeImage"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/90 backdrop-blur-sm p-4"
         style="display: none;"
         @keydown.escape.window="activeImage = null">
        <button @click="activeImage = null" aria-label="Close preview" class="absolute top-3 right-3 sm:top-5 sm:right-6 w-11 h-11 flex items-center justify-center text-white/80 hover:text-white hover:rotate-90 transition duration-300 text-3xl">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <img :src="activeImage" alt="Preview"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="max-w-full max-h-[85vh] object-contain rounded shadow-2xl" @click.outside="activeImage = null">
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
(function () {
    if (window.__auraHome) window.__auraHome.destroy();

    var root = document.querySelector('.aura-home');
    if (!root) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var clamp = function (v, a, b) { return v < a ? a : (v > b ? b : v); };

    var alive = true, raf = 0, lenis = null, ro = null, io = null, resizeTimer = 0;
    var cleanups = [];
    function on(target, type, fn, opts) {
        target.addEventListener(type, fn, opts);
        cleanups.push(function () { target.removeEventListener(type, fn, opts); });
    }

    /* ---------- Marquee ---------- */
    var marqueeTick = (function () {
        var el = document.getElementById('auraMarquee');
        if (!el) return function () {};
        var track = el.querySelector('.aura-marquee-track');
        var set = track.firstElementChild;
        var SPEED = 55;

        var pos = 0, width = 0, velocity = 0;
        var down = false, dragging = false, hovering = false, visible = true;
        var startX = 0, startY = 0, lastX = 0, lastMove = 0;

        function measure() { width = set.offsetWidth; render(); }

        function render() {
            if (!width) return;
            pos = ((pos % width) + width) % width;
            track.style.transform = 'translate3d(' + (-pos) + 'px,0,0)';
        }

        on(el, 'pointerdown', function (e) {
            if (!e.isPrimary || (e.pointerType === 'mouse' && e.button !== 0)) return;
            el.dataset.moved = Math.abs(velocity) > SPEED * 3 ? '1' : '0';
            down = true; dragging = false; velocity = 0;
            startX = lastX = e.clientX;
            startY = e.clientY;
            lastMove = performance.now();
        });

        on(el, 'pointermove', function (e) {
            if (!down || !e.isPrimary) return;
            if (!dragging) {
                var dx = Math.abs(e.clientX - startX), dy = Math.abs(e.clientY - startY);
                if (dx < 6 || (e.pointerType !== 'mouse' && dx < dy)) return;
                dragging = true;
                el.dataset.moved = '1';
                el.classList.add('is-dragging');
                lastX = e.clientX;
                try { el.setPointerCapture(e.pointerId); } catch (_) {}
            }
            var now = performance.now();
            var step = lastX - e.clientX;
            var time = Math.max(8, now - lastMove) / 1000;
            velocity = velocity * 0.3 + (step / time) * 0.7;
            pos += step;
            lastX = e.clientX;
            lastMove = now;
            render();
        });

        function release(e) {
            if (!down || !e.isPrimary) return;
            if (e.type === 'pointercancel' || performance.now() - lastMove > 80) velocity = 0;
            velocity = Math.max(-3000, Math.min(3000, velocity));
            down = dragging = false;
            el.classList.remove('is-dragging');
        }
        on(window, 'pointerup', release);
        on(window, 'pointercancel', release);

        on(el, 'wheel', function (e) {
            if (Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
            e.preventDefault();
            pos += e.deltaX;
            render();
        }, { passive: false });

        on(el, 'dragstart', function (e) { e.preventDefault(); });
        on(el, 'pointerenter', function (e) { if (e.pointerType === 'mouse') hovering = true; });
        on(el, 'pointerleave', function (e) { if (e.pointerType === 'mouse') hovering = false; });

        var vis = null, mro = null;
        if ('IntersectionObserver' in window) {
            vis = new IntersectionObserver(function (en) { visible = en[en.length - 1].isIntersecting; });
            vis.observe(el);
            cleanups.push(function () { vis.disconnect(); });
        }
        if ('ResizeObserver' in window) {
            mro = new ResizeObserver(measure);
            mro.observe(set);
            cleanups.push(function () { mro.disconnect(); });
        }
        on(window, 'resize', measure);
        on(window, 'load', measure);
        measure();

        return function (dt) {
            if (!visible || down) return;
            if (Math.abs(velocity) > SPEED) {
                pos += velocity * dt;
                velocity *= Math.pow(0.95, dt * 60);
                render();
            } else {
                velocity = 0;
                if (!reduce && !hovering) { pos += SPEED * dt; render(); }
            }
        };
    })();

    /* ---------- Layout helpers ---------- */
    var heroSection = root.querySelector('.stick-hero');
    function fitHero() {
        if (!heroSection) return;
        var top = heroSection.getBoundingClientRect().top + (window.pageYOffset || 0);
        heroSection.style.setProperty('--hero-top', Math.max(0, Math.round(top)) + 'px');
    }
    fitHero();
    on(window, 'resize', fitHero);
    on(window, 'load', fitHero);

    function fitEnd() {
        var headerH = 0;
        var candidates = document.querySelectorAll('header, .aura-header-wrap');
        [].forEach.call(candidates, function (el) {
            var style = window.getComputedStyle(el);
            if (style.position !== 'fixed' && style.position !== 'sticky') return;
            var rect = el.getBoundingClientRect();
            if (rect.top <= 2 && rect.height > 0 && rect.height < window.innerHeight * 0.45 && rect.width > window.innerWidth * 0.5) {
                headerH = Math.max(headerH, Math.ceil(rect.bottom));
            }
        });

        var footer = document.querySelector('footer');
        var cta = root.querySelector('.fx-cta');
        var ctaH = cta ? Math.ceil(cta.getBoundingClientRect().height) : 0;

        root.style.setProperty('--header-h', headerH + 'px');
        root.style.setProperty('--cta-h', ctaH + 'px');
        document.documentElement.style.setProperty('--header-h', headerH + 'px');
        document.documentElement.style.setProperty('--cta-h', ctaH + 'px');

        // 1) size the footer first, so CTA + footer fill exactly one screen under the header
        if (footer) {
            var base = '100dvh - ' + headerH + 'px - ' + ctaH + 'px';
            footer.style.setProperty('min-height', 'max(0px, calc(' + base + '))', 'important');
            footer.style.boxSizing = 'border-box';

            // 2) Measure the REAL geometry instead of trusting the formula: where would the CTA top
            //    sit when the page is scrolled to the very end? Any distance below the header
            //    bottom is the gap, so add exactly that much height to the footer.
            if (cta) {
                var docEl = document.documentElement;
                var ctaAbsTop = cta.getBoundingClientRect().top + (window.pageYOffset || 0);
                var maxScroll = Math.max(0, docEl.scrollHeight - window.innerHeight);
                var gap = Math.ceil(ctaAbsTop - maxScroll - headerH);
                if (gap > 0) {
                    var footerNow = Math.ceil(footer.getBoundingClientRect().height);
                    footer.style.setProperty('min-height', (footerNow + gap) + 'px', 'important');
                }
            }
        }
        // 3) then measure the footer for the spacer under the location section
        document.documentElement.style.setProperty('--footer-h', (footer ? Math.ceil(footer.getBoundingClientRect().height) : 0) + 'px');
    }
    fitEnd();

    on(window, 'resize', fitEnd);
    on(window, 'load', fitEnd);
    on(window, 'orientationchange', fitEnd);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { if (alive) fitEnd(); });
    requestAnimationFrame(function () { if (alive) fitEnd(); });
    setTimeout(function () { if (alive) fitEnd(); }, 250);

    if ('ResizeObserver' in window) {
        var endRO = new ResizeObserver(fitEnd);
        var endFooter = document.querySelector('footer');
        var endCta = root.querySelector('.fx-cta');
        if (endFooter) endRO.observe(endFooter);
        if (endCta) endRO.observe(endCta);
        endRO.observe(document.body);
        cleanups.push(function () { endRO.disconnect(); });
    }

    /* ---------- Scroll reveal ---------- */
    if (!reduce && 'IntersectionObserver' in window) {
        root.classList.add('rv-ready');
        io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var el = en.target;
                var order = parseFloat(el.getAttribute('data-o')) || 0;
                el.style.transitionDelay = Math.round(order * 140) + 'ms';
                el.classList.add('is-in');
                io.unobserve(el);
                setTimeout(function () {
                    el.style.transitionDelay = '';
                    el.style.willChange = 'auto';
                }, 1300 + order * 140);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
        [].forEach.call(root.querySelectorAll('[data-rv]'), function (el) { io.observe(el); });
    }

    /* ---------- Scroll-driven parallax ---------- */
    var update = function () {};
    var measureAll = function () {};
    var dirty = true;

    if (!reduce) {
        var heroEl     = root.querySelector('.stick-hero');
        var heroBg     = root.querySelector('[data-hero-bg]');
        var heroDim    = root.querySelector('[data-hero-dim]');
        var heroLayers = [].slice.call(root.querySelectorAll('[data-hero-layer]'));
        var vh = window.innerHeight, heroH = 0, hpW = -1;
        var scenes = [];

        function docTop(el) { var t = 0; while (el) { t += el.offsetTop; el = el.offsetParent; } return t; }

        [].forEach.call(root.querySelectorAll('[data-scene]'), function (sec) {
            var par = sec.querySelector('[data-par]');
            if (!par) return;
            scenes.push({
                sec: sec, par: par,
                sticky: par.getAttribute('data-par') === 'sticky',
                T: 0, H: 0, wp: -1
            });
        });

        measureAll = function () {
            hpW = -1;
            vh = window.innerHeight;
            heroH = heroEl ? heroEl.offsetHeight : vh;
            scenes.forEach(function (sc) {
                sc.T = docTop(sc.sec);
                sc.H = sc.sec.offsetHeight;
                sc.wp = -1;
            });
        };

        update = function (y) {
            if (heroEl && heroBg && heroDim) {
                var sy = clamp(y, 0, heroH);
                if (sy !== hpW) {
                    hpW = sy;
                    var hp = clamp(sy / Math.max(1, heroH * 0.75), 0, 1);

                    heroBg.style.transform = 'translate3d(0,' + (sy * 0.3).toFixed(1) + 'px,0) scale(' + (1 + 0.12 * hp).toFixed(4) + ')';
                    heroDim.style.opacity = (hp * 0.35).toFixed(3);

                    heroLayers.forEach(function (el) {
                        var speed = parseFloat(el.getAttribute('data-speed'));
                        var start = parseFloat(el.getAttribute('data-fade'));
                        var op = 1 - clamp((hp - start) / 0.4, 0, 1);

                        el.style.transform = 'translate3d(0,' + (-sy * speed).toFixed(1) + 'px,0)';
                        el.style.opacity = op.toFixed(3);
                        el.style.visibility = op <= 0.01 ? 'hidden' : 'visible';
                    });
                }
            }

            for (var j = 0; j < scenes.length; j++) {
                var sc = scenes[j];
                if (y + vh < sc.T - 40 || y > sc.T + sc.H + 40) continue;
                var pp = clamp((y + vh - sc.T) / (vh + sc.H), 0, 1);
                if (pp === sc.wp) continue;
                sc.wp = pp;
                var ty = sc.sticky ? (0.5 - pp) * 2 * 0.012 * vh : (0.5 - pp) * 2 * 0.014 * sc.H;
                sc.par.style.transform = 'translate3d(0,' + ty.toFixed(1) + 'px,0)';
            }
        };
    }

    if (!reduce && window.Lenis) {
        lenis = new Lenis({
            duration: 1.15,
            easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
            smoothWheel: true
        });
    }

    var lastT = 0, lastY = -1;

    function loop(t) {
        if (!alive) return;
        raf = requestAnimationFrame(loop);

        var dt = lastT ? Math.min(0.05, (t - lastT) / 1000) : 0.016;
        lastT = t;

        if (lenis) lenis.raf(t);
        marqueeTick(dt);

        if (!reduce) {
            var y = lenis ? lenis.scroll : (window.pageYOffset || 0);
            if (dirty || y !== lastY) {
                update(y);
                lastY = y;
                dirty = false;
            }
        }
    }

    function remeasure() {
        measureAll();
        dirty = true;
    }

    if (!reduce) {
        measureAll();
        on(window, 'load', remeasure);
        on(window, 'resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(remeasure, 120);
        });
        if ('ResizeObserver' in window) {
            ro = new ResizeObserver(function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(remeasure, 60);
            });
            ro.observe(root);
        }
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { if (alive) remeasure(); });
    }

    raf = requestAnimationFrame(loop);

    function destroy() {
        alive = false;
        cancelAnimationFrame(raf);
        clearTimeout(resizeTimer);
        if (ro) ro.disconnect();
        if (io) io.disconnect();
        if (lenis) { lenis.destroy(); lenis = null; }
        cleanups.forEach(function (fn) { fn(); });
        cleanups = [];
        window.__auraHome = null;
    }
    window.__auraHome = { destroy: destroy };
    on(window, 'pagehide', destroy);
})();
</script>
@endsection