<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - Sya's Costura</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#E8EDF1] font-sans text-[#34343A]">

    <div class="flex min-h-screen">

        {{-- SIDEBAR --}}
        <aside class="hidden w-64 shrink-0 flex-col bg-white shadow-sm lg:flex">

            {{-- LOGO --}}
            <div class="border-b border-[#E8EDF1] px-6 py-7">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <span class="block font-serif text-2xl font-semibold">
                        Sya's Costura
                    </span>

                    <span class="mt-1 block text-xs tracking-[0.2em] text-[#829FB4]">
                        ADMIN PANEL
                    </span>
                </a>
            </div>

            {{-- MENU --}}
            <nav class="flex-1 space-y-2 px-4 py-6">

                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.dashboard') ? 'bg-[#E8EDF1] text-[#526575]' : 'text-gray-600 hover:bg-[#F5F8FA]' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.orders.*') ? 'bg-[#E8EDF1] text-[#526575]' : 'text-gray-600 hover:bg-[#F5F8FA]' }}">
                    Pesanan
                </a>

                <a href="{{ route('admin.payments.index') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.payments.*') ? 'bg-[#E8EDF1] text-[#526575]' : 'text-gray-600 hover:bg-[#F5F8FA]' }}">
                    Pembayaran
                </a>

                <a href="{{ route('admin.customers.index') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.customers.*') ? 'bg-[#E8EDF1] text-[#526575]' : 'text-gray-600 hover:bg-[#F5F8FA]' }}">
                    Pelanggan
                </a>

                <a href="{{ route('admin.catalog.index') }}"
                   class="block rounded-xl px-4 py-3 text-sm font-medium transition
                   {{ request()->routeIs('admin.catalog.*') ? 'bg-[#E8EDF1] text-[#526575]' : 'text-gray-600 hover:bg-[#F5F8FA]' }}">
                    Katalog
                </a>

            </nav>

            {{-- ADMIN PROFILE & LOGOUT --}}
            <div class="border-t border-[#E8EDF1] p-4">

                <p class="mb-3 truncate px-3 text-sm text-gray-500">
                    {{ auth()->user()->name ?? 'Admin' }}
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="w-full rounded-xl bg-[#E8EDF1] px-4 py-3 text-left text-sm font-medium text-[#526575] transition hover:bg-[#DDE5EB]">
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        {{-- MAIN CONTENT --}}
        <main class="min-w-0 flex-1">

            {{-- TOPBAR --}}
            <header class="flex items-center justify-between border-b border-[#D5DEE5] bg-white px-5 py-5 sm:px-8">

                <div>
                    <p class="text-xs font-medium tracking-[0.15em] text-[#829FB4]">
                        SYA'S COSTURA
                    </p>

                    <h1 class="mt-1 text-xl font-semibold text-[#34343A]">
                        @yield('page-heading', 'Admin Dashboard')
                    </h1>
                </div>

                <span class="rounded-full bg-[#E8EDF1] px-4 py-2 text-xs font-semibold text-[#526575]">
                    ADMIN
                </span>

            </header>

            {{-- PAGE CONTENT --}}
            <div class="p-5 sm:p-8">

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="mb-6 rounded-xl bg-green-50 px-5 py-4 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERROR MESSAGE --}}
                @if(session('error'))
                    <div class="mb-6 rounded-xl bg-red-50 px-5 py-4 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 px-5 py-4 text-sm text-red-700">
                        <p class="mb-2 font-semibold">
                            Terdapat kesalahan:
                        </p>

                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- CONTENT DARI SETIAP HALAMAN ADMIN --}}
                @yield('content')

            </div>

        </main>

    </div>

</body>
</html>
