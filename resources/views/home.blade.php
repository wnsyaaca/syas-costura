@extends('layouts.costura')

@section('title', "Home - Sya's Costura")

@section('content')

@php
    $slides = [
        [
            'image' => 'https://images.pexels.com/photos/17029537/pexels-photo-17029537.jpeg?auto=compress&cs=tinysrgb&w=2200',
            'eyebrow' => 'Y2K MOOD • YOUR STYLE, YOUR RULES',
            'title' => 'Wear What Feels Like You.',
            'description' => "Custom fit or ready-to-wear? Pilih outfit favoritmu dan make it yours bareng Sya's Costura."
        ],
        [
            'image' => 'https://images.pexels.com/photos/6417941/pexels-photo-6417941.jpeg?auto=compress&cs=tinysrgb&w=2200',
            'eyebrow' => 'MADE TO EXPRESS YOURSELF',
            'title' => 'Make Your Own Fashion Era.',
            'description' => "Bebas berekspresi lewat busana yang sesuai karakter dan personal style kamu."
        ],
        [
            'image' => 'https://images.pexels.com/photos/16652548/pexels-photo-16652548.jpeg?auto=compress&cs=tinysrgb&w=2200',
            'eyebrow' => 'YOUR STYLE, YOUR RULES',
            'title' => 'Wear What Feels Like You.',
            'description' => "Find your favorite look, customize the details, and let us bring your vision to life."
        ],
    ];
@endphp

<style>
/* =====================================================
   SYA'S COSTURA — CLEAN Y2K / COOL SILVER
===================================================== */

.costura-home {
    --silver: #E8EDF1;
    --white: #FFFFFF;
    --mist: #F1F5F8;
    --silver-deep: #DDE5EB;
    --denim: #829FB4;
    --icy: #B7D0E0;
    --icy-pale: #EAF2F6;
    --charcoal: #34343A;
    --ink: #34343A;
    --muted: #687783;
    --line: #D5DEE5;

    width: 100%;
    overflow: hidden;
    background: var(--silver);
    color: var(--ink);
    font-family: 'Montserrat', sans-serif;
}

.costura-home *,
.costura-home *::before,
.costura-home *::after {
    box-sizing: border-box;
}

.costura-home img {
    display: block;
    max-width: 100%;
}

.costura-home a {
    text-decoration: none;
}

.sc-container {
    width: min(1160px, calc(100% - 64px));
    margin-inline: auto;
}

.sc-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--denim);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .16em;
    line-height: 1.7;
    text-transform: uppercase;
}

.sc-eyebrow::before {
    content: "";
    width: 22px;
    height: 1px;
    background: currentColor;
}

.sc-heading {
    margin: 14px 0 13px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(42px, 5vw, 64px);
    font-weight: 500;
    line-height: .98;
    letter-spacing: -.025em;
}

.sc-body {
    color: var(--muted);
    font-size: 12px;
    line-height: 2;
}

.sc-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    min-height: 43px;
    padding: 11px 20px;
    border: 1px solid var(--denim);
    border-radius: 999px;
    background: var(--denim);
    color: white !important;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
    transition: .25s ease;
}

.sc-button:hover {
    transform: translateY(-2px);
    border-color: #6F8FA6;
    background: #6F8FA6;
}

.sc-button span {
    font-size: 15px;
    font-weight: 400;
}


/* =====================================================
   1. HERO BANNER
===================================================== */

.sc-hero-wrap {
    width: min(1160px, calc(100% - 64px));
    margin: 14px auto 0;
    border-radius: 22px;
    overflow: hidden;
}

.sc-hero {
    position: relative;
    isolation: isolate;
    height: clamp(390px, 43vw, 540px);
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.55);
    border-radius: 22px;
    background: #717982;
    -webkit-mask-image: -webkit-radial-gradient(white, black);
}

.sc-hero-slide {
    position: absolute;
    inset: 0;
    visibility: hidden;
    opacity: 0;
    overflow: hidden;
    border-radius: inherit;
    transition: opacity .8s ease, visibility .8s ease;
}

.sc-hero-slide.active {
    visibility: visible;
    opacity: 1;
}

.sc-hero-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 38%;
    border-radius: inherit;
    transform: scale(1.015);
    transition: transform 7s ease;
}

.sc-hero-slide.active img {
    transform: scale(1.045);
}

.sc-hero-overlay {
    position: absolute;
    inset: 0;
    border-radius: inherit;
    background: linear-gradient(
        90deg,
        rgba(35, 35, 43, .69) 0%,
        rgba(35, 35, 43, .43) 40%,
        rgba(35, 35, 43, .12) 75%,
        rgba(35, 35, 43, .02) 100%
    );
}

.sc-hero-content {
    position: absolute;
    top: 50%;
    left: clamp(30px, 7%, 82px);
    z-index: 2;
    width: min(530px, 76%);
    transform: translateY(-50%);
    color: white;
}

.sc-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 19px;
    padding: 8px 13px;
    border: 1px solid rgba(255,255,255,.45);
    border-radius: 999px;
    background: rgba(255,255,255,.10);
    color: #FFFFFF;
    font-size: 8px;
    font-weight: 600;
    letter-spacing: .16em;
    backdrop-filter: blur(8px);
}

.sc-hero-label::before {
    content: "✳";
    color: var(--icy);
    font-size: 13px;
}

.sc-hero-content h1 {
    max-width: 530px;
    margin: 0 0 15px;
    color: white;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(48px, 6vw, 72px);
    font-weight: 500;
    line-height: .96;
    letter-spacing: -.035em;
}

.sc-hero-content p {
    max-width: 410px;
    margin: 0 0 22px;
    color: rgba(255,255,255,.91);
    font-size: 11px;
    line-height: 1.9;
}

.sc-hero-button {
    display: inline-flex;
    align-items: center;
    gap: 17px;
    min-height: 42px;
    padding: 11px 19px;
    border-radius: 999px;
    background: var(--white);
    color: var(--charcoal) !important;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .13em;
    transition: .25s ease;
}

.sc-hero-button:hover {
    transform: translateY(-2px);
    background: var(--icy-pale);
}

.sc-hero-button span {
    font-size: 16px;
    font-weight: 400;
}

.sc-hero-dots {
    position: absolute;
    bottom: 23px;
    left: clamp(30px, 7%, 82px);
    z-index: 5;
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 38px;
}

.sc-hero-dot {
    width: 7px;
    height: 7px;
    padding: 0;
    border: 0;
    border-radius: 20px;
    background: rgba(255,255,255,.58);
    cursor: pointer;
    transition: .25s ease;
}

.sc-hero-dot.active {
    width: 24px;
    background: var(--icy);
}

.sc-hero-controls {
    position: absolute;
    right: 22px;
    bottom: 22px;
    z-index: 5;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sc-hero-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    padding: 0;
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 50%;
    background: rgba(255,255,255,.13);
    color: white;
    font-size: 21px;
    cursor: pointer;
    backdrop-filter: blur(6px);
    transition: .25s ease;
}

.sc-hero-arrow:hover {
    background: white;
    color: var(--charcoal);
}


/* =====================================================
   2. INTRO — YOUR STYLE. YOUR ERA.
===================================================== */

.sc-intro {
    padding: 53px 0 49px;
    background: var(--silver);
    text-align: center;
}

.sc-intro-inner {
    width: min(760px, calc(100% - 64px));
    margin-inline: auto;
}

.sc-intro-kicker {
    display: inline-block;
    margin-bottom: 11px;
    color: var(--denim);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .17em;
    text-transform: uppercase;
}

.sc-intro h2 {
    margin: 0 0 13px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(46px, 5.2vw, 64px);
    font-weight: 500;
    line-height: .98;
    letter-spacing: -.035em;
}

.sc-intro h2 em {
    color: #829FB4;
    font-weight: 400;
}

.sc-intro p {
    max-width: 600px;
    margin: 0 auto;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.95;
}

.sc-intro-bottom {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-top: 18px;
    color: var(--denim);
    font-size: 8px;
    font-weight: 700;
    letter-spacing: .15em;
    text-transform: uppercase;
}

.sc-intro-bottom::before,
.sc-intro-bottom::after {
    content: "";
    width: 28px;
    height: 1px;
    background: var(--icy);
}


/* =====================================================
   3. ATELIER
===================================================== */

.sc-atelier {
    padding: 54px 0 60px;
    background: var(--silver);
}

.sc-atelier-layout {
    display: grid;
    grid-template-columns: 1fr .92fr;
    align-items: center;
    gap: clamp(38px, 6vw, 76px);
}

.sc-atelier-visual {
    position: relative;
    min-width: 0;
}

.sc-atelier-image {
    width: 100%;
    aspect-ratio: 1.08 / 1;
    object-fit: cover;
    object-position: center 34%;
    border: 5px solid rgba(255,255,255,.7);
    background: var(--silver-deep);
}

.sc-atelier-caption {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 11px;
    color: #687783;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
}

.sc-atelier-caption span:last-child {
    color: var(--denim);
}

.sc-atelier-copy {
    min-width: 0;
}

.sc-atelier-copy h2 {
    max-width: 460px;
    margin: 13px 0 15px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(42px, 4.6vw, 58px);
    font-weight: 500;
    line-height: .98;
    letter-spacing: -.025em;
}

.sc-atelier-copy p {
    max-width: 430px;
    margin: 0 0 21px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.95;
}

.sc-atelier-copy .sc-button {
    margin-top: 1px;
}


/* =====================================================
   4. COLLECTION
===================================================== */

.sc-collection {
    padding: 72px 0 78px;
    background: var(--silver);
}

.sc-collection-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 25px;
    margin-bottom: 29px;
}

.sc-collection-heading h2 {
    margin: 10px 0 8px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(43px, 5vw, 62px);
    font-weight: 500;
    line-height: .98;
}

.sc-collection-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

.sc-view-all {
    flex-shrink: 0;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--denim);
    color: var(--charcoal);
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .12em;
    transition: .2s ease;
}

.sc-view-all:hover {
    color: #6F8FA6;
    border-color: var(--icy);
}

.sc-collection-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: stretch;
    gap: 23px;
}

.sc-collection-item {
    min-width: 0;
    height: 100%;
}

.sc-collection-empty {
    padding: 42px 20px;
    border: 1px solid var(--line);
    background: var(--white);
    color: var(--muted);
    text-align: center;
    font-size: 12px;
}


/* =====================================================
   5. ABOUT
===================================================== */

.sc-about {
    padding: 70px 0;
    background: var(--mist);
}

.sc-about-layout {
    display: grid;
    grid-template-columns: .95fr 1fr;
    align-items: center;
    gap: clamp(40px, 7vw, 85px);
}

.sc-about-image {
    width: 100%;
    aspect-ratio: 5 / 4.8;
    object-fit: cover;
    object-position: center;
}

.sc-about-copy h2 {
    max-width: 490px;
    margin: 15px 0 17px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(44px, 5vw, 62px);
    font-weight: 500;
    line-height: .98;
}

.sc-about-copy p {
    max-width: 470px;
    margin: 0 0 13px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.95;
}

.sc-about-copy .sc-button {
    margin-top: 10px;
}


/* =====================================================
   6. TESTIMONIAL
===================================================== */

.sc-testimonial {
    padding: 70px 0 76px;
    background: var(--silver);
}

.sc-testimonial-heading {
    margin-bottom: 29px;
    text-align: center;
}

.sc-testimonial-heading .sc-eyebrow {
    justify-content: center;
}

.sc-testimonial-heading h2 {
    margin: 11px 0 8px;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(44px, 5vw, 60px);
    font-weight: 500;
    line-height: 1;
}

.sc-testimonial-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

.sc-testimonial-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.sc-testimonial-card {
    height: 100%;
    padding: 25px 23px;
    border: 1px solid var(--line);
    background: var(--white);
    transition: .25s ease;
}

.sc-testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(52,52,58,.06);
}

.sc-testimonial-stars {
    margin-bottom: 13px;
    color: #829FB4;
    font-size: 12px;
    letter-spacing: 3px;
}

.sc-testimonial-card p {
    margin: 0;
    color: var(--muted);
    font-size: 11px;
    font-style: italic;
    line-height: 1.95;
}

.sc-testimonial-card h4 {
    margin: 17px 0 0;
    color: var(--charcoal);
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 19px;
    font-weight: 600;
}


/* =====================================================
   7. CLOSING BANNER
===================================================== */

.sc-closing-wrap {
    position: relative;
    isolation: isolate;
    clear: both;
    display: flow-root;
    width: 100%;
    margin: 0;
    padding: 0 0 55px;
    overflow: hidden;
    background: var(--silver);
}

.sc-closing {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 330px;
    padding: 48px 24px;
    overflow: hidden;
    border: none;
    border-radius: 24px;
    background: #626C76;
    text-align: center;
    -webkit-mask-image: -webkit-radial-gradient(white, black);
}

.sc-closing::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -2;
    border-radius: inherit;
    background-image: url('https://images.pexels.com/photos/17029537/pexels-photo-17029537.jpeg?auto=compress&cs=tinysrgb&w=2000');
    background-position: center 38%;
    background-size: cover;
    background-repeat: no-repeat;
}

.sc-closing::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    border-radius: inherit;
    background: rgba(39,39,48,.56);
}

.sc-closing-inner {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 680px;
}

.sc-closing .sc-eyebrow {
    color: #DCEAF2;
}

.sc-closing h2 {
    margin: 15px auto 13px;
    color: white;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(42px, 5vw, 62px);
    font-weight: 500;
    line-height: .98;
}

.sc-closing p {
    max-width: 480px;
    margin: 0 auto 22px;
    color: rgba(255,255,255,.9);
    font-size: 11px;
    line-height: 1.9;
}

.sc-closing .sc-button {
    border-color: var(--white);
    background: var(--white);
    color: var(--charcoal) !important;
}

.sc-closing .sc-button:hover {
    border-color: var(--icy-pale);
    background: var(--icy-pale);
}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 900px) {
    .sc-container,
    .sc-hero-wrap {
        width: calc(100% - 48px);
    }

    .sc-atelier-layout,
    .sc-about-layout {
        gap: 30px;
    }

    .sc-collection-grid {
        gap: 15px;
    }

    .sc-testimonial-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 700px) {
    .sc-container,
    .sc-hero-wrap {
        width: calc(100% - 32px);
    }

    .sc-hero-wrap {
        margin-top: 10px;
    }

    .sc-hero {
        height: min(540px, 76svh);
        min-height: 420px;
        border-radius: 18px;
    }

    .sc-hero-slide img {
        object-position: 58% center;
    }

    .sc-hero-overlay {
        background: linear-gradient(
            90deg,
            rgba(35,35,43,.74),
            rgba(35,35,43,.45) 68%,
            rgba(35,35,43,.15)
        );
    }

    .sc-hero-content {
        left: 7%;
        width: 84%;
    }

    .sc-hero-content h1 {
        font-size: clamp(43px, 9vw, 57px);
    }

    .sc-hero-content p {
        max-width: 340px;
        font-size: 10px;
    }

    .sc-hero-label {
        margin-bottom: 15px;
        font-size: 7px;
        letter-spacing: .12em;
    }

    .sc-hero-dots {
        bottom: 18px;
        left: 7%;
    }

    .sc-hero-controls {
        right: 12px;
        bottom: 18px;
        gap: 6px;
    }

    .sc-hero-arrow {
        width: 34px;
        height: 34px;
    }

    .sc-intro {
        padding: 43px 0 40px;
    }

    .sc-intro-inner {
        width: calc(100% - 36px);
    }

    .sc-intro h2 {
        font-size: 49px;
    }

    .sc-intro p {
        font-size: 10px;
    }

    .sc-atelier,
    .sc-collection,
    .sc-about,
    .sc-testimonial {
        padding-block: 48px;
    }

    .sc-atelier-layout,
    .sc-about-layout {
        grid-template-columns: 1fr;
        gap: 25px;
    }

    .sc-atelier-visual {
        max-width: 540px;
        margin-inline: auto;
    }

    .sc-atelier-image {
        aspect-ratio: 1.08 / 1;
        object-position: center 32%;
    }

    .sc-atelier-copy h2,
    .sc-about-copy h2 {
        font-size: 46px;
    }

    .sc-collection-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
        margin-bottom: 24px;
    }

    .sc-collection-heading h2 {
        font-size: 45px;
    }

    .sc-collection-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .sc-about-image {
        max-height: 480px;
    }

    .sc-testimonial-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .sc-testimonial-card {
        padding: 22px;
    }

    .sc-closing-wrap {
        padding-bottom: 36px;
    }

    .sc-closing {
        min-height: 310px;
        padding: 40px 18px;
        border-radius: 20px;
    }

    .sc-closing h2 {
        font-size: 45px;
    }
}


/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 480px) {
    .sc-hero {
        min-height: 420px;
        height: 520px;
        border-radius: 16px;
    }

    .sc-hero-wrap {
        border-radius: 16px;
    }

    .sc-hero-content h1 {
        font-size: 42px;
    }

    .sc-hero-content p {
        font-size: 10px;
    }

    .sc-hero-button {
        min-height: 39px;
        padding: 10px 15px;
        font-size: 8px;
    }

    .sc-collection-grid {
        grid-template-columns: 1fr;
    }

    .sc-collection-heading h2,
    .sc-testimonial-heading h2 {
        font-size: 41px;
    }

    .sc-atelier-copy h2,
    .sc-about-copy h2 {
        font-size: 41px;
    }

    .sc-closing {
        border-radius: 18px;
    }

    .sc-closing h2 {
        font-size: 39px;
    }

    .sc-atelier-caption {
        font-size: 7px;
        letter-spacing: .08em;
    }
}


/* =====================================================
   ACCESSIBILITY
===================================================== */

@media (prefers-reduced-motion: reduce) {
    .costura-home *,
    .costura-home *::before,
    .costura-home *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
    }
}
</style>


<div class="costura-home">

    {{-- 1. HERO BANNER --}}

    <section class="sc-hero-wrap">
        <div class="sc-hero" id="costuraHero">

            @foreach($slides as $index => $slide)
                <div class="sc-hero-slide {{ $index === 0 ? 'active' : '' }}">

                    <img
                        src="{{ $slide['image'] }}"
                        alt="Sya's Costura fashion collection"
                        fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}">

                    <div class="sc-hero-overlay"></div>

                    <div class="sc-hero-content">

                        <span class="sc-hero-label">
                            {{ $slide['eyebrow'] }}
                        </span>

                        <h1>{{ $slide['title'] }}</h1>

                        <p>{{ $slide['description'] }}</p>

                        <a href="{{ route('katalog') }}" class="sc-hero-button">
                            EXPLORE COLLECTION <span>→</span>
                        </a>

                    </div>
                </div>
            @endforeach

            <div class="sc-hero-controls">
                <button type="button" class="sc-hero-arrow sc-hero-prev" aria-label="Previous slide">
                    &#8249;
                </button>

                <button type="button" class="sc-hero-arrow sc-hero-next" aria-label="Next slide">
                    &#8250;
                </button>
            </div>

            <div class="sc-hero-dots">
                @foreach($slides as $index => $slide)
                    <button
                        type="button"
                        class="sc-hero-dot {{ $index === 0 ? 'active' : '' }}"
                        aria-label="Go to slide {{ $index + 1 }}">
                    </button>
                @endforeach
            </div>

        </div>
    </section>


    {{-- 2. INTRODUCTION --}}

    <section class="sc-intro">
        <div class="sc-intro-inner">

            <span class="sc-intro-kicker">
                Welcome to Sya's Costura
            </span>

            <h2>
                Your Style.<br>
                <em>Your Era.</em>
            </h2>

            <p>
                Bukan sekadar mengikuti tren, but finding a style that feels like you.
                Dari custom outfit sampai pilihan ready-to-wear, setiap look punya
                karakter dan cerita tersendiri. Express yourself, your way.
            </p>

            <div class="sc-intro-bottom">
                Made to express yourself
            </div>

        </div>
    </section>


    {{-- 3. ATELIER --}}

    <section class="sc-atelier">
        <div class="sc-container">

            <div class="sc-atelier-layout">

                <div class="sc-atelier-visual">
                    <img
                        src="https://images.pexels.com/photos/7147600/pexels-photo-7147600.jpeg?auto=compress&cs=tinysrgb&w=1400"
                        alt="Crafting and tailoring at Sya's Costura atelier"
                        class="sc-atelier-image"
                        loading="lazy">

                    <div class="sc-atelier-caption">
                        <span>Inside the atelier</span>
                        <span>Made with details</span>
                    </div>
                </div>

                <div class="sc-atelier-copy">

                    <span class="sc-eyebrow">
                        Y2K Archive • 2000s Inspired
                    </span>

                    <h2>
                        From Our Atelier to Your Wardrobe.
                    </h2>

                    <p>
                        Dari proses memilih model sampai finishing setiap detail,
                        we make every piece with care. Temukan sentuhan Y2K yang
                        lebih personal, pilih style favoritmu, dan create a look
                        that feels uniquely yours.
                    </p>

                    <a href="{{ route('katalog') }}" class="sc-button">
                        FIND YOUR STYLE <span>→</span>
                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- 4. COLLECTION --}}

    <section class="sc-collection">
        <div class="sc-container">

            <div class="sc-collection-heading">

                <div>
                    <span class="sc-eyebrow">
                        Pick Your Favorite
                    </span>

                    <h2>
                        Discover The Collection.
                    </h2>

                    <p>
                        Explore the pieces and find your next favorite look.
                    </p>
                </div>

                <a href="{{ route('katalog') }}" class="sc-view-all">
                    VIEW ALL COLLECTION →
                </a>

            </div>

            @if(isset($services) && $services->count())

                <div class="sc-collection-grid">

                    @foreach($services as $service)
                        <div class="sc-collection-item">
                            @include('catalog._card', ['service' => $service])
                        </div>
                    @endforeach

                </div>

            @else

                <div class="sc-collection-empty">
                    Koleksi terbaru sedang kami siapkan. Stay tuned!
                </div>

            @endif

        </div>
    </section>


    {{-- 5. ABOUT --}}

    <section class="sc-about">
        <div class="sc-container">

            <div class="sc-about-layout">

                <div class="sc-about-image-wrap">
                    <img
                        src="https://images.pexels.com/photos/7147963/pexels-photo-7147963.jpeg?auto=compress&cs=tinysrgb&w=1400"
                        alt="Craftsmanship at Sya's Costura"
                        class="sc-about-image"
                        loading="lazy">
                </div>

                <div class="sc-about-copy">

                    <span class="sc-eyebrow">
                        Behind The Seams
                    </span>

                    <h2>
                        More Than Fashion, It's Personal.
                    </h2>

                    <p>
                        Sya's Costura hadir untuk menghadirkan busana yang
                        mengutamakan kualitas, kenyamanan, dan detail.
                        Every piece is made with care.
                    </p>

                    <p>
                        Kami percaya setiap orang punya karakter dan cerita
                        tersendiri. That's why we love creating outfits yang
                        terasa personal, nyaman, dan sesuai dengan gaya kamu.
                    </p>

                    <a href="{{ route('katalog') }}" class="sc-button">
                        GET TO KNOW US <span>→</span>
                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- 6. TESTIMONIAL --}}

    @if(isset($testimonials) && $testimonials->count())

        <section class="sc-testimonial">
            <div class="sc-container">

                <div class="sc-testimonial-heading">

                    <span class="sc-eyebrow">
                        Real Stories, Real Love
                    </span>

                    <h2>
                        Love Notes.
                    </h2>

                    <p>
                        Real experiences from our lovely customers.
                    </p>

                </div>

                <div class="sc-testimonial-grid">

                    @foreach($testimonials as $t)

                        <article class="sc-testimonial-card">

                            <div class="sc-testimonial-stars">
                                ★★★★★
                            </div>

                            <p>
                                “{{ $t->message }}”
                            </p>

                            <h4>
                                {{ $t->customer->user->name ?? "Customer Sya's Costura" }}
                            </h4>

                        </article>

                    @endforeach

                </div>

            </div>
        </section>

    @endif


    {{-- 7. CLOSING CTA --}}

    <section class="sc-closing-wrap">
        <div class="sc-container">

            <div class="sc-closing">

                <div class="sc-closing-inner">

                    <span class="sc-eyebrow">
                        Your Next Favorite Outfit
                    </span>

                    <h2>
                        Ready to Create Your Own Fashion Era?
                    </h2>

                    <p>
                        Sudah punya outfit impian? Let's make it happen.
                        Explore our collection dan mulai wujudkan look
                        yang paling menggambarkan dirimu.
                    </p>

                    <a href="{{ route('katalog') }}" class="sc-button">
                        START YOUR ORDER <span>→</span>
                    </a>

                </div>

            </div>

        </div>
    </section>

</div>


{{-- HERO SLIDESHOW --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const hero = document.getElementById('costuraHero');

    if (!hero) return;

    const slides = hero.querySelectorAll('.sc-hero-slide');
    const dots = hero.querySelectorAll('.sc-hero-dot');
    const prev = hero.querySelector('.sc-hero-prev');
    const next = hero.querySelector('.sc-hero-next');

    if (!slides.length || !dots.length || !prev || !next) return;

    let current = 0;
    let autoSlide = null;
    let touchStartX = 0;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function showSlide(index) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');

        current = (index + slides.length) % slides.length;

        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }

    function stopAutoSlide() {
        if (autoSlide) {
            clearInterval(autoSlide);
            autoSlide = null;
        }
    }

    function restartAutoSlide() {
        stopAutoSlide();

        if (reducedMotion || document.hidden) return;

        autoSlide = setInterval(function () {
            showSlide(current + 1);
        }, 5000);
    }

    prev.addEventListener('click', function () {
        showSlide(current - 1);
        restartAutoSlide();
    });

    next.addEventListener('click', function () {
        showSlide(current + 1);
        restartAutoSlide();
    });

    dots.forEach(function (dot, index) {
        dot.addEventListener('click', function () {
            showSlide(index);
            restartAutoSlide();
        });
    });

    hero.addEventListener('mouseenter', stopAutoSlide);
    hero.addEventListener('mouseleave', restartAutoSlide);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            stopAutoSlide();
        } else {
            restartAutoSlide();
        }
    });

    hero.addEventListener('touchstart', function (event) {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });

    hero.addEventListener('touchend', function (event) {
        const touchEndX = event.changedTouches[0].screenX;
        const difference = touchStartX - touchEndX;

        if (Math.abs(difference) > 50) {
            showSlide(current + (difference > 0 ? 1 : -1));
            restartAutoSlide();
        }
    }, { passive: true });

    restartAutoSlide();

});
</script>

@endsection
