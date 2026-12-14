<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin | Sya’s Costura')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background: #E8EDF1;
            color: #34343A;
        }

        .admin-sidebar {
            background: #FFFFFF;
            border-right: 1px solid #D5DEE5;
        }

        .admin-brand {
            font-family: 'Cormorant Garamond', serif;
        }

        .admin-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            color: #687783;
            font-size: 13px;
            font-weight: 600;
            transition: .2s ease;
        }

        .admin-menu:hover {
            background: #F1F5F8;
            color: #34343A;
        }

        .admin-menu.active {
            background: #EAF2F6;
            color: #34343A;
        }

        .admin-card {
            background: #FFFFFF;
            border: 1px solid #D5DEE5;
            border-radius: 18px;
        }

        .admin-main {
            min-width: 0;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body>
    <div class="min-h-screen md:flex" x-data="{ sidebarOpen: false }">

        <!-- MOBILE OVERLAY -->
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/30 md:hidden">
        </div>

        <!-- SIDEBAR -->
        <aside
            class="admin-sidebar fixed inset-y-0 left-0 z-50 flex w-72 flex-col transition-transform duration-300 md:sticky md:top-0 md:h-screen md:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <!-- BRAND -->
            <div class="flex h-24 items-center justify-between border-b border-[#E8EDF1] px-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EAF2F6]">
                        <span class="admin-brand text-3xl font-semibold text-[#34343A]">S.</span>
                    </div>

                    <div>
                        <div class="admin-brand text-2xl font-semibold leading-none text-[#34343A]">
                            Sya's Costura
                        </div>
                        <div class="mt-1 text-[9px] font-bold tracking-[2px] text-[#829FB4]">
                            ADMIN PANEL
                        </div>
                    </div>
                </a>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="text-xl text-[#687783] md:hidden">
                    &times;
                </button>
            </div>

            <!-- MENU -->
            <div class="flex-1 overflow-y-auto px-5 py-7">
                <p class="mb-4 px-3 text-[10px] font-bold tracking-[2px] text-[#9AA8B2]">
                    MENU UTAMA
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                       class="admin-menu {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span>▦</span>
                        <span>Dashboard</span>
                    </a>

                    <div class="admin-menu">
                        <span>▣</span>
                        <span>Pesanan</span>
                        <span class="ml-auto text-[10px] text-[#AAB6BF]">Segera</span>
                    </div>

                    <div class="admin-menu">
                        <span>▤</span>
                        <span>Pembayaran</span>
                        <span class="ml-auto text-[10px] text-[#AAB6BF]">Segera</span>
                    </div>

                    <div class="admin-menu">
                        <span>♙</span>
                        <span>Pelanggan</span>
                        <span class="ml-auto text-[10px] text-[#AAB6BF]">Segera</span>
                    </div>

                    <div class="admin-menu">
                        <span>◇</span>
                        <span>Katalog</span>
                        <span class="ml-auto text-[10px] text-[#AAB6BF]">Segera</span>
                    </div>
                </nav>

                <div class="my-7 border-t border-[#E8EDF1]"></div>

                <p class="mb-4 px-3 text-[10px] font-bold tracking-[2px] text-[#9AA8B2]">
                    AKUN
                </p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-menu w-full text-left">
                        <span>↪</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>

            <!-- SIDEBAR FOOTER -->
            <div class="border-t border-[#E8EDF1] p-5">
                <div class="rounded-xl bg-[#F1F5F8] p-4">
                    <p class="text-xs font-bold text-[#34343A]">Sya's Costura</p>
                    <p class="mt-1 text-[10px] text-[#82909B]">Fashion Management System</p>
                </div>
            </div>
        </aside>

        <!-- MAIN AREA -->
        <div class="admin-main min-h-screen flex-1">

            <!-- TOPBAR -->
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-[#D5DEE5] bg-white/95 px-5 backdrop-blur sm:px-8 lg:px-10">
                <div class="flex items-center gap-4">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-lg bg-[#EAF2F6] px-3 py-2 text-lg text-[#34343A] md:hidden">
                        ☰
                    </button>

                    <div>
                        <p class="text-xs font-semibold text-[#82909B]">Sya's Costura / Admin</p>
                        <p class="mt-1 text-sm font-bold text-[#34343A]">
                            @yield('page-heading', 'Dashboard')
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-bold text-[#34343A]">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </p>
                        <p class="mt-1 text-[10px] text-[#82909B]">Administrator</p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAF2F6] text-sm font-bold text-[#526E83]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- PAGE CONTENT -->
            <main class="p-5 sm:p-8 lg:p-10">
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>
