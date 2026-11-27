
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | LaundryKu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F5F0] text-[#302D29]">

<div class="min-h-screen flex" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false">

    <div x-show="menuOpen"
         x-transition.opacity
         @click="menuOpen = false"
         class="fixed inset-0 z-20 bg-black/50 lg:hidden"
         aria-hidden="true"></div>

    <!-- SIDEBAR -->
    <aside id="main-navigation"
           class="fixed inset-y-0 left-0 z-30 flex h-screen w-64 min-h-screen -translate-x-full transform flex-col overflow-y-auto bg-[#302820] text-white transition-transform duration-200 lg:static lg:min-h-screen lg:translate-x-0"
           :class="menuOpen ? 'translate-x-0' : '-translate-x-full'">

        <div class="px-7 py-8 border-b border-white/10">
            <h1 class="text-2xl font-bold tracking-wide">
                Laundry<span class="text-[#D8B98C]">Ku.</span>
            </h1>
            <p class="text-xs text-stone-400 mt-2">
                Management System
            </p>
        </div>

        <nav class="flex-1 px-4 py-7 space-y-2">

            <p class="text-xs uppercase tracking-widest text-stone-500 px-3 mb-4">
                Menu Utama
            </p>

            <a href="{{ route('dashboard') }}"
               @click="menuOpen = false"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                ◈ &nbsp; Dashboard
            </a>

            @if(auth()->user()->role == 'admin')
            <a href="{{ route('layanan.index') }}"
               @click="menuOpen = false"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                ◈ &nbsp; Data Layanan
            </a>
            @endif

            <a href="{{ route('transaksi.create') }}"
               @click="menuOpen = false"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                ◈ &nbsp; Transaksi Laundry
            </a>

            <a href="{{ route('transaksi.index') }}"
               @click="menuOpen = false"
               class="block px-4 py-3 rounded-xl hover:bg-white/10 transition">
                ◈ &nbsp; Rekap Transaksi
            </a>

        </nav>

        <!-- USER PROFILE -->
        <div class="p-5 border-t border-white/10">

            <p class="font-semibold">
                {{ auth()->user()->name }}
            </p>

            <p class="text-sm text-stone-400 mb-4">
                {{ ucfirst(auth()->user()->role) }}
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="w-full text-left px-4 py-2 rounded-lg bg-white/10 hover:bg-red-500/20 transition">
                    ↪ Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 min-w-0">

        <!-- HEADER -->
        <header class="bg-white border-b border-stone-200 px-4 py-4 sm:px-8 sm:py-5 flex justify-between items-center">

            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        @click="menuOpen = !menuOpen"
                        :aria-expanded="menuOpen.toString()"
                        aria-controls="main-navigation"
                        aria-label="Buka atau tutup menu"
                        class="shrink-0 rounded-lg border border-stone-200 p-2 text-stone-700 hover:bg-stone-100 lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="min-w-0">
                <h2 class="text-xl font-bold">
                    @yield('title')
                </h2>

                <p class="text-sm text-stone-500 mt-1">
                    Selamat datang di LaundryKu Management System
                </p>
                </div>
            </div>

            <div class="ml-3 shrink-0 text-right text-xs text-stone-500 sm:text-sm">
                {{ now()->format('d M Y') }}
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="p-4 sm:p-8">

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</div>

</body>
</html>
