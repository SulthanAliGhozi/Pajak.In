<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F8F9FB">
    <title>@yield('title', 'Portal Pajak Kendaraan Bermotor') | Pajak.In</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#F8F9FB] text-[#191C1E] pb-[76px] md:pb-0">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-[#003A3E] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-30 border-b border-[#ECEEF0] bg-white">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-4 py-2.5 sm:px-6 md:py-3">
            <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center rounded-xl">
                <x-brand-logo variant="dark" />
            </a>

            <nav aria-label="Navigasi publik" class="hidden md:flex md:items-center md:gap-2">
                <a href="{{ route('home') }}"
                   class="inline-flex min-h-[44px] items-center rounded-full px-4 py-2 text-sm transition-colors {{ request()->routeIs('home') ? 'font-semibold text-[#003A3E]' : 'font-medium text-[#404849] hover:text-[#191C1E]' }}"
                   @if (request()->routeIs('home')) aria-current="page" @endif>
                    Beranda
                </a>
                <a href="{{ route('kalkulator.index') }}"
                   class="inline-flex min-h-[44px] items-center rounded-full px-4 py-2 text-sm transition-colors {{ request()->routeIs('kalkulator.*') ? 'font-semibold text-[#003A3E]' : 'font-medium text-[#404849] hover:text-[#191C1E]' }}"
                   @if (request()->routeIs('kalkulator.*')) aria-current="page" @endif>
                    Kalkulator PKB
                </a>

                @auth
                    @php
                        $dashboardRoute = auth()->user()->isPetugas() ? route('petugas.dashboard') : route('wp.dashboard');
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="ml-2 civic-btn-primary">
                        Buka Portal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="ml-2 civic-btn-secondary">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="civic-btn-primary">
                        Daftar Akun
                    </a>
                @endauth
            </nav>

            <div class="flex items-center md:hidden">
                @auth
                    @php
                        $dashboardRoute = auth()->user()->isPetugas() ? route('petugas.dashboard') : route('wp.dashboard');
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="civic-btn-primary px-4 py-2 text-xs">
                        Portal Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="civic-btn-primary px-4 py-2 text-xs">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-[#ECEEF0] bg-[#F2F4F6]">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-5 px-4 py-8 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="max-w-md">
                <x-brand-logo variant="dark" />
                <p class="mt-2 text-xs leading-relaxed text-[#404849]">
                    Portal simulasi tarif, verifikasi berkas kendaraan, dan pembayaran Pajak Kendaraan Bermotor (PKB) serta SWDKLLJ.
                </p>
            </div>
            <nav aria-label="Tautan kaki" class="flex flex-wrap items-center gap-x-5 gap-y-1 text-sm font-medium text-[#404849]">
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center hover:text-[#003A3E]">Beranda</a>
                <a href="{{ route('kalkulator.index') }}" class="inline-flex min-h-[44px] items-center hover:text-[#003A3E]">Kalkulator PKB</a>
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center hover:text-[#003A3E]">Masuk</a>
                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center hover:text-[#003A3E]">Daftar</a>
            </nav>
        </div>
    </footer>

    <nav aria-label="Navigasi bawah publik" class="fixed inset-x-0 bottom-0 z-40 border-t border-[#ECEEF0] bg-white/95 backdrop-blur-sm pb-[env(safe-area-inset-bottom)] md:hidden">
        @auth
            @php
                $dashboardRoute = auth()->user()->isPetugas() ? route('petugas.dashboard') : route('wp.dashboard');
            @endphp
            <div class="mx-auto grid max-w-md grid-cols-3 px-2 py-1.5">
                <a href="{{ route('home') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('home')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('home') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('kalkulator.index') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('kalkulator.*') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('kalkulator.*')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('kalkulator.*') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="2.5" />
                            <path d="M8 7h8M8 12h2M14 12h2M8 16h2M14 16h2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>Kalkulator</span>
                </a>
                <a href="{{ $dashboardRoute }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold text-[#404849] transition-colors hover:text-[#003A3E]">
                    <span class="flex h-7 w-12 items-center justify-center rounded-full">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                    </span>
                    <span>Portal</span>
                </a>
            </div>
        @else
            <div class="mx-auto grid max-w-md grid-cols-4 px-2 py-1.5">
                <a href="{{ route('home') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('home') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('home')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('home') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('kalkulator.index') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('kalkulator.*') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('kalkulator.*')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('kalkulator.*') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="4" y="3" width="16" height="18" rx="2.5" />
                            <path d="M8 7h8M8 12h2M14 12h2M8 16h2M14 16h2" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>Kalkulator</span>
                </a>
                <a href="{{ route('login') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('login') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('login')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('login') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span>Masuk</span>
                </a>
                <a href="{{ route('register') }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ request()->routeIs('register') ? 'text-[#003A3E]' : 'text-[#404849]' }}"
                   @if (request()->routeIs('register')) aria-current="page" @endif>
                    <span class="flex h-7 w-12 items-center justify-center rounded-full {{ request()->routeIs('register') ? 'bg-[#DBE4E5]' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M19 8v6M16 11h6" stroke-linecap="round" />
                        </svg>
                    </span>
                    <span>Daftar</span>
                </a>
            </div>
        @endauth
    </nav>
</body>
</html>
