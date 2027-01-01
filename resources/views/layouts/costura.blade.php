<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "Sya's Costura")</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --costura-espresso: #34343A;
            --costura-dark: #25252B;
            --costura-denim: #829FB4;
            --costura-denim-hover: #6E8CA2;
            --costura-denim-light: #EAF2F6;
            --costura-sand: #DDE5EB;
            --costura-ivory: #E8EDF1;
            --costura-white: #FFFFFF;
            --costura-icy: #B7D0E0;
            --costura-muted: #687783;
            --costura-border: #D5DEE5;
        }

        [x-cloak] {
            display: none !important;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            width: 100%;
            min-height: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        body {
            background-color: var(--costura-ivory);
            color: var(--costura-espresso);
            font-family: 'Montserrat', sans-serif;
        }

        body.costura-cool-theme {
            background-color: #E8EDF1 !important;
            color: #34343A;
        }

        body.costura-cool-theme .costura-footer {
            background-color: #DDE5EB;
            border-color: #D5DEE5;
        }

        a,
        button {
            -webkit-tap-highlight-color: transparent;
        }

        /* NAVBAR */
        .costura-navbar {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            z-index: 40;
            display: block;
            width: 100%;
            min-height: 0;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
            font-family: 'Montserrat', sans-serif !important;
            font-style: normal !important;
            background: rgba(255, 255, 255, 0.97) !important;
            border: 0 !important;
            border-bottom: 1px solid #D5DEE5 !important;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .costura-navbar a,
        .costura-navbar button {
            font-style: normal !important;
            text-decoration: none !important;
        }

        .costura-nav {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: center;
            column-gap: 1.5rem;
            min-height: 48px;
        }

        /* LOGO */
        .costura-navbar .costura-logo {
            display: inline-flex !important;
            align-items: center;
            justify-self: start;
            gap: 0.22em;
            font-family: 'Cormorant Garamond', Georgia, serif !important;
            font-size: 2rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.015em;
            line-height: 1;
            white-space: nowrap;
            color: #34343A !important;
            transition: color .25s ease;
        }

        .costura-navbar .costura-logo span {
            color: #34343A !important;
            font-weight: 700 !important;
        }

        .costura-navbar .costura-logo:hover,
        .costura-navbar .costura-logo:hover span {
            color: #6E8CA2 !important;
        }

        /* MENU */
        .costura-menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            white-space: nowrap;
        }

        .costura-navbar .costura-menu a {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 0.45rem 0.95rem;
            border-radius: 9999px;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.83rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.005em;
            line-height: 1;
            color: #53616C !important;
            white-space: nowrap;
            background: transparent;
            box-shadow: none;
            transition: background-color .22s ease, color .22s ease;
        }

        .costura-navbar .costura-menu a:hover {
            background-color: #EAF2F6 !important;
            color: #536D80 !important;
        }

        .costura-navbar .costura-menu a.costura-menu-active {
            min-height: 39px;
            background-color: #EAF2F6 !important;
            color: #34343A !important;
            font-weight: 700 !important;
            box-shadow: inset 0 0 0 1px rgba(130, 159, 180, 0.18);
        }

        /* AKUN DAN KERANJANG */
        .costura-account {
            display: flex;
            align-items: center;
            justify-self: end;
            gap: 0.55rem;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.82rem;
            white-space: nowrap;
        }

        .costura-navbar .costura-cart {
            position: relative;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            padding: 0;
            border-radius: 50%;
            color: #34343A !important;
            background: transparent;
            transition: background-color .22s ease, color .22s ease;
        }

        .costura-navbar .costura-cart:hover,
        .costura-navbar .costura-cart.cart-active {
            background: #EAF2F6 !important;
            color: #6E8CA2 !important;
        }

        .costura-cart-count {
            position: absolute;
            top: -3px;
            right: -3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            border-radius: 9999px;
            background: #B7D0E0 !important;
            color: #25252B !important;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 10px !important;
            font-weight: 700 !important;
        }

        /* TOMBOL AKUN */
        .costura-navbar .costura-account-button,
        .costura-navbar .costura-login-button,
        .costura-navbar .costura-register-button {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            border-radius: 999px;
            padding: 0.4rem 0.85rem;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.76rem !important;
            font-weight: 600 !important;
            letter-spacing: 0;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: all .2s ease;
        }

        .costura-navbar .costura-account-button {
            background: transparent !important;
            color: #536D80 !important;
            border: 1px solid transparent !important;
            box-shadow: none !important;
            padding-left: 0.65rem;
            padding-right: 0.65rem;
        }

        .costura-navbar .costura-account-button:hover {
            color: #536D80 !important;
            background: #EAF2F6 !important;
            border-color: #EAF2F6 !important;
        }

        .costura-navbar .costura-login-button {
            border: 1px solid #D5DEE5 !important;
            background: #FFFFFF !important;
            color: #53616C !important;
        }

        .costura-navbar .costura-login-button:hover {
            border-color: #829FB4 !important;
            background: #EAF2F6 !important;
            color: #536D80 !important;
        }

        .costura-navbar .costura-register-button {
            border: 1px solid #829FB4 !important;
            background: #829FB4 !important;
            color: #FFFFFF !important;
        }

        .costura-navbar .costura-register-button:hover {
            background: #6E8CA2 !important;
            border-color: #6E8CA2 !important;
        }

        .costura-navbar .costura-account form {
            margin: 0;
            padding: 0;
        }

        .costura-navbar .costura-account form button {
            width: auto;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.76rem !important;
            font-weight: 600 !important;
        }

        /* FOOTER */
        .costura-footer {
            background: var(--costura-sand);
            border-color: var(--costura-border);
        }

        .costura-footer-logo {
            font-family: 'Cormorant Garamond', Georgia, serif;
            color: var(--costura-espresso);
        }

        /* POPUP NOTIFIKASI */
        .costura-toast {
            position: fixed !important;
            top: 24px !important;
            right: 24px !important;
            left: auto !important;
            z-index: 2147483647 !important;

            display: flex;
            align-items: flex-start;
            gap: 14px;

            width: min(390px, calc(100vw - 32px));
            padding: 19px 20px 17px;

            background: rgba(255, 255, 255, 0.98);
            border: 1px solid #DCE6ED;
            border-radius: 17px;

            box-shadow:
                0 18px 50px rgba(37, 37, 43, 0.16),
                0 3px 10px rgba(37, 37, 43, 0.06);

            font-family: 'Montserrat', sans-serif;

            opacity: 0;
            transform: translate3d(0, -16px, 0);
            pointer-events: none;

            transition:
                opacity .35s ease,
                transform .35s ease;
        }

        .costura-toast.toast-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            pointer-events: auto;
        }

        .costura-toast.toast-hiding {
            opacity: 0;
            transform: translate3d(0, -12px, 0);
            pointer-events: none;
        }

        .costura-toast-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px;

            width: 40px;
            height: 40px;

            color: #536D80;
            background: #EAF2F6;
            border: 1px solid #D5E4ED;
            border-radius: 50%;
        }

        .costura-toast-content {
            flex: 1;
            min-width: 0;
            padding-top: 1px;
        }

        .costura-toast-heading {
            margin: 0 0 5px;
            color: #34343A;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.055em;
            text-transform: uppercase;
        }

        .costura-toast-message {
            margin: 0;
            color: #687783;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .costura-toast-close {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 25px;

            width: 25px;
            height: 25px;
            padding: 0;

            border: 0;
            border-radius: 50%;
            background: transparent;
            color: #91A1AD;

            font-size: 19px;
            line-height: 1;
            cursor: pointer;

            transition: background .2s ease, color .2s ease;
        }

        .costura-toast-close:hover {
            background: #EAF2F6;
            color: #34343A;
        }

        .costura-toast-progress {
            position: absolute;
            bottom: 0;
            left: 17px;
            right: 17px;
            height: 2px;
            overflow: hidden;
            border-radius: 5px;
            background: #EDF1F4;
        }

        .costura-toast-progress-bar {
            width: 100%;
            height: 100%;
            background: #829FB4;
            transform-origin: left;
            animation: costura-toast-countdown 5s linear forwards;
        }

        @keyframes costura-toast-countdown {
            from {
                transform: scaleX(1);
            }
            to {
                transform: scaleX(0);
            }
        }

        @media (max-width: 767px) {
            .costura-nav {
                grid-template-columns: minmax(0, 1fr) auto;
                column-gap: 0.5rem;
                min-height: 38px;
            }

            .costura-navbar .costura-logo {
                font-size: 1.5rem !important;
            }

            .costura-account {
                gap: 0.3rem;
                font-size: 0.72rem;
            }

            .costura-navbar .costura-account-button,
            .costura-navbar .costura-login-button,
            .costura-navbar .costura-register-button {
                min-height: 31px;
                padding: 0.35rem 0.6rem;
                font-size: 0.69rem !important;
            }

            .costura-navbar .costura-cart {
                width: 33px;
                height: 33px;
            }

            .costura-toast {
                top: 14px !important;
                right: 12px !important;
                width: calc(100vw - 24px);
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            .costura-nav {
                column-gap: 0.65rem;
            }

            .costura-navbar .costura-logo {
                font-size: 1.65rem !important;
            }

            .costura-menu {
                gap: 0.12rem;
            }

            .costura-navbar .costura-menu a {
                min-height: 36px;
                padding-left: 0.55rem;
                padding-right: 0.55rem;
                font-size: 0.73rem !important;
            }

            .costura-account {
                gap: 0.3rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>

<body class="font-sans costura-cool-theme">

    {{-- NAVBAR --}}
    <header class="costura-navbar">
        <nav class="costura-nav mx-auto max-w-6xl px-4 py-3 md:py-3.5">

            <a href="{{ route('home') }}" class="costura-logo">
                <span>Sya's</span>
                <span>Costura.</span>
            </a>

            <div class="costura-menu hidden text-[#34343A] md:flex">
                @php
                    $menu = [
                        [
                            'label' => 'Beranda',
                            'url' => route('home'),
                            'active' => request()->routeIs('home'),
                        ],
                        [
                            'label' => 'Katalog',
                            'url' => route('katalog'),
                            'active' => request()->routeIs('katalog', 'katalog.show'),
                        ],
                        [
                            'label' => 'Checkout',
                            'url' => route('checkout.index'),
                            'active' => request()->routeIs('checkout.*'),
                        ],
                        [
                            'label' => 'Tracking',
                            'url' => route('tracking.index'),
                            'active' => request()->routeIs('tracking.*'),
                        ],
                    ];
                @endphp

                @foreach ($menu as $item)
                    <a
                        href="{{ $item['url'] }}"
                        class="{{ $item['active'] ? 'costura-menu-active' : '' }}"
                        @if ($item['active']) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                @endauth
            </div>

            <div class="costura-account">
                @php
                    $cartCount = collect(session('cart', []))->sum('quantity');
                @endphp

                <a
                    href="{{ route('cart.index') }}"
                    aria-label="Lihat keranjang belanja"
                    title="Keranjang Belanja"
                    class="costura-cart {{ request()->routeIs('cart.*') ? 'cart-active' : '' }}"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>

                    @if ($cartCount > 0)
                        <span class="costura-cart-count">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="costura-account-button">
                            Admin
                        </a>
                    @else
                        <span class="text-xs font-semibold text-[#536D80]">
                            {{ auth()->user()->name }}
                        </span>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="costura-login-button">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="costura-login-button">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="costura-register-button">
                        Daftar
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="{{ request()->routeIs('home') ? 'w-full max-w-none px-0 py-0' : 'mx-auto min-h-[70vh] max-w-6xl px-4 py-8' }}">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="costura-footer mt-12 border-t">
        <div class="mx-auto max-w-6xl px-4 py-10">
            <div class="text-center">

                <h2 class="costura-footer-logo text-2xl font-bold tracking-wide">
                    Sya's Costura.
                </h2>

                <p class="mt-3 text-sm text-[#536D80]">
                    The Art of Tailoring, Made Just for You.
                </p>

                <div class="mx-auto my-5 h-px w-16 bg-[#829FB4]"></div>

                <p class="text-xs tracking-wide text-[#536D80]">
                    Digital Atelier &amp; Fashion Custom Studio
                </p>

                <p class="mt-2 text-xs text-[#536D80]">
                    Pekanbaru · Indonesia
                </p>

                <p class="mt-6 text-xs text-[#687783]">
                    © {{ date('Y') }} Sya's Costura. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>

    <x-whatsapp-popup />

    {{-- POPUP SUKSES: DILETAKKAN PALING AKHIR AGAR BERADA DI DEPAN KONTEN --}}
    @if (session('success'))
        <div
            id="costuraSuccessToast"
            class="costura-toast"
            role="status"
            aria-live="polite"
        >
            <div class="costura-toast-icon">
                <svg width="20" height="20" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M5 12.5l4.5 4.5L19 7"/>
                </svg>
            </div>

            <div class="costura-toast-content">
                <p class="costura-toast-heading">
                    You're all set!
                </p>

                <p class="costura-toast-message">
                    {{ session('success') }}
                </p>
            </div>

            <button
                type="button"
                class="costura-toast-close"
                onclick="closeCosturaToast()"
                aria-label="Tutup notifikasi"
            >
                &times;
            </button>

            <div class="costura-toast-progress">
                <div class="costura-toast-progress-bar"></div>
            </div>
        </div>

        <script>
            (function () {
                const toast = document.getElementById('costuraSuccessToast');

                if (!toast) return;

                requestAnimationFrame(() => {
                    toast.classList.add('toast-visible');
                });

                window.costuraToastTimer = setTimeout(() => {
                    closeCosturaToast();
                }, 5000);
            })();

            function closeCosturaToast() {
                const toast = document.getElementById('costuraSuccessToast');

                if (!toast) return;

                clearTimeout(window.costuraToastTimer);

                toast.classList.remove('toast-visible');
                toast.classList.add('toast-hiding');

                setTimeout(() => {
                    toast.remove();
                }, 400);
            }
        </script>
    @endif

</body>
</html>
