<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', "Sya's Costura")</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style type="text/tailwindcss">
        @theme {
            --color-brand: #34343A;
            --color-brand-dark: #25252B;
            --color-blush: #E8EDF1;
            --color-denim: #829FB4;
            --color-mocha: #829FB4;
            --color-sand: #DDE5EB;

            --font-sans: 'Montserrat', sans-serif;
            --font-serif: 'Cormorant Garamond', Georgia, serif;
        }
    </style>

    <style>
        :root {
            --costura-espresso: #34343A;
            --costura-dark: #25252B;
            --costura-mocha: #829FB4;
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

        /* RESET DASAR */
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
            background: rgba(255, 255, 255, 0.96) !important;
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
            gap: 0.65rem;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.84rem;
            white-space: nowrap;
        }

        .costura-navbar .costura-cart {
            position: relative;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 39px;
            height: 39px;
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
            min-height: 39px;
            border-radius: 9999px;
            padding: 0.5rem 1.05rem;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.005em;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .22s ease, color .22s ease, border-color .22s ease, transform .22s ease, box-shadow .22s ease;
        }

        .costura-navbar .costura-account-button {
            background: #829FB4 !important;
            color: #FFFFFF !important;
            border: 1px solid #829FB4 !important;
            box-shadow: 0 2px 7px rgba(52, 52, 58, .08);
        }

        .costura-navbar .costura-account-button:hover {
            background: #6E8CA2 !important;
            border-color: #6E8CA2 !important;
            transform: translateY(-1px);
        }

        .costura-navbar .costura-login-button {
            border: 1px solid #C5D3DE !important;
            background: #FFFFFF !important;
            color: #34343A !important;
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
            box-shadow: 0 2px 7px rgba(52, 52, 58, .08);
        }

        .costura-navbar .costura-register-button:hover {
            border-color: #6E8CA2 !important;
            background: #6E8CA2 !important;
            transform: translateY(-1px);
        }

        .costura-navbar .costura-account form button {
            display: block;
            width: 100%;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.82rem !important;
            font-weight: 500 !important;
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

        /* TABLET */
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

            .costura-navbar .costura-menu a.costura-menu-active {
                min-height: 36px;
            }

            .costura-account {
                gap: 0.3rem;
                font-size: 0.75rem;
            }

            .costura-navbar .costura-account-button,
            .costura-navbar .costura-login-button,
            .costura-navbar .costura-register-button {
                min-height: 36px;
                padding-left: 0.7rem;
                padding-right: 0.7rem;
                font-size: 0.73rem !important;
            }

            .costura-navbar .costura-cart {
                width: 35px;
                height: 35px;
            }
        }

        /* MOBILE */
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
                font-size: 0.75rem;
            }

            .costura-navbar .costura-account-button,
            .costura-navbar .costura-login-button,
            .costura-navbar .costura-register-button {
                min-height: 34px;
                padding: 0.4rem 0.65rem;
                font-size: 0.72rem !important;
            }

            .costura-navbar .costura-cart {
                width: 35px;
                height: 35px;
            }
        }
    </style>
</head>

<body class="font-sans costura-cool-theme">

    {{-- NAVBAR --}}
    <header class="costura-navbar">
        <nav class="costura-nav mx-auto max-w-6xl px-4 py-3 md:py-3.5">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="costura-logo">
                <span>Sya's</span>
                <span>Costura.</span>
            </a>

            {{-- MENU NAVIGASI --}}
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
                        <a href="/admin">Admin</a>
                    @endif
                @endauth
            </div>

            {{-- AKUN DAN KERANJANG --}}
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

                {{-- AKUN --}}
                @auth
                    <div x-data="{ open: false }" class="relative">
                        <button
                            type="button"
                            @click="open = !open"
                            class="costura-account-button"
                        >
                            {{ auth()->user()->name }} ▾
                        </button>

                        <div
                            x-show="open"
                            @click.outside="open = false"
                            x-cloak
                            x-transition
                            class="absolute right-0 mt-3 w-44 rounded-xl border border-[#D5DEE5] bg-white p-2 shadow-xl"
                        >
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-lg px-3 py-2 text-left text-[#34343A] transition hover:bg-[#EAF2F6]"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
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

        @if (session('success'))
            <div class="mb-5 rounded-xl border border-[#B7D0E0] bg-[#EAF2F6] px-5 py-3 text-sm font-medium text-[#435D70]">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-[#D5DEE5] bg-[#EAF2F6] px-5 py-3 text-sm text-[#536D80]">
                {{ $errors->first() }}
            </div>
        @endif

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

</body>
</html>
