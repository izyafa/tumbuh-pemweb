<!DOCTYPE html>
<html lang="id" class="min-h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tumbuh') — Platform Pertumbuhan Balita & Gizi</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Google Font: Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body x-data="{ mobileMenu: false }" @keydown.escape.window="mobileMenu = false" class="min-h-screen text-slate-800 antialiased font-sans bg-slate-50 flex flex-col justify-between">

    <!-- Top Minimal Navigation -->
    <header class="{{ request()->routeIs('login') ? 'bg-lime-700 border-none text-white' : 'border-b border-slate-200 bg-white text-slate-800' }} sticky top-0 z-30 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-3">
            <a href="/" class="flex items-center space-x-2.5 shrink-0">
                <img src="{{ asset('images/logo-tumbuh-clean.png') }}" alt="Logo Tumbuh" class="w-9 h-9 object-contain shrink-0 {{ request()->routeIs('login') ? 'rounded-full ring-1 ring-white/80 shadow-2xs' : '' }}">
                <div class="leading-none">
                    <span class="font-extrabold tracking-tight text-base {{ request()->routeIs('login') ? 'text-white' : 'text-slate-900' }}">TUMBUH</span>
                    <span class="text-[9px] font-semibold uppercase tracking-wider block mt-0.5 {{ request()->routeIs('login') ? 'text-lime-200' : 'text-slate-400' }}">Posyandu Digital</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden sm:flex items-center space-x-3 text-xs">
                @if(isset($child) && isset($child->public_token))
                    {{-- Mode Khusus Orang Tua: Pantau KMS, Racik Menu AI, dan Edukasi --}}
                    <a href="{{ route('parent.portal', $child->public_token) }}"
                       class="flex items-center space-x-1.5 font-medium transition px-2.5 py-1.5 rounded-md {{ request()->routeIs('parent.portal') ? 'text-lime-800 font-bold bg-lime-50/80 border border-lime-200' : 'text-slate-600 hover:text-lime-700' }}">
                        <i data-lucide="line-chart" class="w-3.5 h-3.5"></i>
                        <span>Pantau KMS</span>
                    </a>

                    <a href="{{ route('parent.menu-gizi', $child->public_token) }}"
                       class="flex items-center space-x-1.5 font-medium transition px-2.5 py-1.5 rounded-md {{ request()->routeIs('parent.menu-gizi') ? 'text-lime-800 font-bold bg-lime-50/80 border border-lime-200' : 'text-slate-600 hover:text-lime-700' }}">
                        <i data-lucide="utensils" class="w-3.5 h-3.5"></i>
                        <span>Racik Menu</span>
                    </a>

                    <a href="{{ route('kalkulator.index') }}" class="flex items-center space-x-1.5 font-medium transition px-2.5 py-1.5 rounded-md {{ request()->routeIs('kalkulator.*') ? 'text-lime-800 font-bold bg-lime-50/80 border border-lime-200' : 'text-slate-600 hover:text-lime-700' }}">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        <span>Kalkulator</span>
                    </a>

                    <a href="{{ route('edukasi.index') }}" class="flex items-center space-x-1.5 font-medium transition px-2.5 py-1.5 rounded-md {{ request()->routeIs('edukasi.*') ? 'text-lime-800 font-bold bg-lime-50/80 border border-lime-200' : 'text-slate-600 hover:text-lime-700' }}">
                        <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                        <span>Edukasi</span>
                    </a>
                @elseif(request()->routeIs('login'))
                    {{-- Mode Halaman Login: Bersih dan distraction-free --}}
                @else
                    {{-- Mode Publik Tamu Umum: Kalkulator, Edukasi, dan Masuk Petugas --}}
                    <a href="{{ route('kalkulator.index') }}" class="text-slate-600 hover:text-lime-700 font-medium flex items-center space-x-1 {{ request()->routeIs('kalkulator.*') ? 'text-lime-700 font-bold' : '' }}">
                        <i data-lucide="calculator" class="w-3.5 h-3.5"></i>
                        <span>Kalkulator</span>
                    </a>
                    <a href="{{ route('edukasi.index') }}" class="text-slate-600 hover:text-lime-700 font-medium flex items-center space-x-1 {{ request()->routeIs('edukasi.*') ? 'text-lime-700 font-bold' : '' }}">
                        <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                        <span>Edukasi</span>
                    </a>
                    @auth
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('kader.dashboard') }}" class="px-3 py-1.5 rounded-md bg-lime-600 text-white font-medium hover:bg-lime-700 transition">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-md border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 font-medium transition">
                            Masuk Petugas
                        </a>
                    @endauth
                @endif
            </div>

            <!-- Mobile Action & Menu Button -->
            @if(!request()->routeIs('login'))
                <div class="flex sm:hidden items-center space-x-2 text-xs">
                    @if(isset($child) && isset($child->public_token))
                        <a href="{{ route('parent.menu-gizi', $child->public_token) }}"
                            class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-md text-xs font-bold transition shadow-2xs {{ request()->routeIs('parent.menu-gizi') ? 'bg-lime-700 text-white' : 'bg-lime-600 hover:bg-lime-700 text-white' }}">
                            <i data-lucide="utensils" class="w-3.5 h-3.5"></i>
                            <span>Racik Menu</span>
                        </a>
                    @elseif(Auth::check())
                        <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('kader.dashboard') }}"
                           class="px-2.5 py-1.5 rounded-md bg-lime-600 text-white font-medium hover:bg-lime-700 transition">
                            Dashboard
                        </a>
                    @endif
                    <button type="button"
                            @click="mobileMenu = !mobileMenu"
                            aria-label="Menu navigasi"
                            class="min-w-[38px] min-h-[38px] inline-flex items-center justify-center p-1.5 rounded-md border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition cursor-pointer">
                        <i data-lucide="menu" class="w-4 h-4" x-show="!mobileMenu"></i>
                        <i data-lucide="x" class="w-4 h-4" x-show="mobileMenu" x-cloak></i>
                    </button>
                </div>
            @endif
        </div>

        <!-- Mobile Collapsible Navigation Drawer -->
        @if(!request()->routeIs('login'))
            <div x-show="mobileMenu"
                 x-cloak
                 @click.away="mobileMenu = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 class="sm:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5 shadow-md">
                @if(isset($child) && isset($child->public_token))
                    <a href="{{ route('parent.portal', $child->public_token) }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('parent.portal') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="line-chart" class="w-4 h-4 text-lime-700"></i>
                        <span>Pantau KMS Anak</span>
                    </a>
                    <a href="{{ route('parent.menu-gizi', $child->public_token) }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('parent.menu-gizi') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="utensils" class="w-4 h-4 text-lime-700"></i>
                        <span>Racik Menu Gizi AI</span>
                    </a>
                    <a href="{{ route('kalkulator.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('kalkulator.*') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="calculator" class="w-4 h-4 text-slate-500"></i>
                        <span>Kalkulator Z-Score</span>
                    </a>
                    <a href="{{ route('edukasi.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('edukasi.*') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="book-open" class="w-4 h-4 text-slate-500"></i>
                        <span>Tumbuh Academy (Edukasi)</span>
                    </a>
                @else
                    <a href="{{ route('kalkulator.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('kalkulator.*') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="calculator" class="w-4 h-4 text-slate-500"></i>
                        <span>Kalkulator Z-Score</span>
                    </a>
                    <a href="{{ route('edukasi.index') }}"
                       class="flex items-center space-x-2.5 px-3 py-2.5 rounded-lg text-xs font-semibold transition {{ request()->routeIs('edukasi.*') ? 'bg-lime-50 text-lime-800 border border-lime-200' : 'text-slate-700 hover:bg-slate-50' }}">
                        <i data-lucide="book-open" class="w-4 h-4 text-slate-500"></i>
                        <span>Tumbuh Academy (Edukasi)</span>
                    </a>
                    @guest
                        <div class="pt-1 border-t border-slate-100">
                            <a href="{{ route('login') }}"
                               class="flex items-center justify-center space-x-2 px-3 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-800 text-xs font-semibold hover:bg-slate-100 transition">
                                <i data-lucide="log-in" class="w-4 h-4 text-lime-700"></i>
                                <span>Masuk Petugas</span>
                            </a>
                        </div>
                    @endguest
                @endif
            </div>
        @endif
    </header>

    <!-- Content Container -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Simple Minimal Footer -->
    <footer class="border-t border-slate-200 bg-white py-4 text-center text-xs text-slate-400">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>Tumbuh &copy; {{ date('Y') }} — Memantau Pertumbuhan Balita Sesuai Standar Kemenkes RI & WHO Anthro.</span>
        </div>
    </footer>

    @include('components.delete-confirm-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.lucide && window.lucide.createIcons) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
