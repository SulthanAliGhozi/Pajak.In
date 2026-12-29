<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F8F9FB">
    <title>@yield('title', 'Portal Pajak.In') | Pajak.In</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $currentUser = auth()->user();
    $isPetugas = $currentUser && $currentUser->isPetugas();

    $navItems = $isPetugas
        ? [
            ['label' => 'Antrean', 'route' => 'petugas.dashboard', 'active' => 'petugas.dashboard', 'icon' => 'home'],
            ['label' => 'Verifikasi', 'route' => 'petugas.verifikasi.index', 'active' => 'petugas.verifikasi.*', 'icon' => 'verify'],
            ['label' => 'Tagihan', 'route' => 'petugas.tagihan.index', 'active' => 'petugas.tagihan.*', 'icon' => 'bill'],
            ['label' => 'Kalkulator', 'route' => 'kalkulator.index', 'active' => 'kalkulator.*', 'icon' => 'calc'],
            ['label' => 'Kelola Pengguna', 'route' => 'petugas.kelola-pengguna.index', 'active' => 'petugas.kelola-pengguna.*', 'icon' => 'kelola-pengguna'],
        ]
        : [
            ['label' => 'Ringkasan', 'route' => 'wp.dashboard', 'active' => 'wp.dashboard', 'icon' => 'home'],
            ['label' => 'Kendaraan', 'route' => 'wp.kendaraan.index', 'active' => 'wp.kendaraan.*', 'icon' => 'vehicle'],
            ['label' => 'Tagihan', 'route' => 'wp.tagihan.index', 'active' => 'wp.tagihan.*', 'icon' => 'bill'],
            ['label' => 'Kalkulator', 'route' => 'kalkulator.index', 'active' => 'kalkulator.*', 'icon' => 'calc'],
            ['label' => 'Profil', 'route' => 'wp.profil.edit', 'active' => 'wp.profil.*', 'icon' => 'profile'],
        ];

    $homeDashboard = $isPetugas ? route('petugas.dashboard') : route('wp.dashboard');
    $roleLabel = $isPetugas ? 'Petugas Verifikator' : 'Wajib Pajak';
@endphp
<body class="flex min-h-screen flex-col bg-[#F8F9FB] text-[#191C1E] pb-[76px] lg:pb-0">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-[#003A3E] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    <header class="sticky top-0 z-30 border-b border-[#ECEEF0] bg-white">
        <div class="mx-auto flex w-full max-w-[1680px] items-center justify-between gap-4 px-4 py-2.5 sm:px-6 lg:px-8 xl:px-10 lg:py-3">
            <div class="flex items-center gap-7">
                <a href="{{ $homeDashboard }}" class="inline-flex min-h-[44px] items-center rounded-xl">
                    <x-brand-logo variant="dark" />
                </a>

                <nav aria-label="Navigasi portal" class="hidden lg:flex lg:items-center lg:gap-1.5">
                    @foreach ($navItems as $item)
                        @php
                            $isActive = request()->routeIs($item['active']);
                        @endphp
                        <a href="{{ route($item['route']) }}"
                           class="inline-flex items-center text-sm {{ $isActive ? 'bg-emerald-700 text-white font-semibold px-3.5 py-2 rounded-lg shadow-sm' : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50 px-3.5 py-2 rounded-lg transition font-medium' }}"
                           @if ($isActive) aria-current="page" @endif>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                @auth
                    <div class="text-right leading-tight min-w-0">
                        <p class="truncate max-w-[120px] sm:max-w-[200px] text-xs sm:text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] font-medium text-slate-500">{{ $roleLabel }}</p>
                    </div>
                @endauth
                <button type="button"
                        data-logout-trigger
                        aria-haspopup="dialog"
                        aria-controls="logout-confirm-modal"
                        class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 text-xs sm:text-sm transition shrink-0">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M16 17l5-5-5-5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M21 12H9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        <div class="mx-auto w-full max-w-[1680px] px-4 py-6 sm:px-6 lg:px-8 xl:px-10 lg:py-9">
            <x-alert-banner />
            @yield('content')
        </div>
    </main>

    <footer class="border-t border-[#ECEEF0] bg-[#F2F4F6]">
        <div class="mx-auto flex w-full max-w-[1680px] flex-col gap-2 px-4 py-5 text-xs text-[#404849] sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8 xl:px-10">
            <p>Pajak.In &middot; Portal Pajak Kendaraan Bermotor</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center font-medium text-[#191C1E] hover:text-[#003A3E]">Beranda Publik</a>
                <a href="{{ route('kalkulator.index') }}" class="inline-flex min-h-[44px] items-center font-medium text-[#191C1E] hover:text-[#003A3E]">Kalkulator PKB</a>
            </div>
        </div>
    </footer>

    <nav aria-label="Navigasi bawah portal" class="fixed inset-x-0 bottom-0 z-40 border-t border-[#ECEEF0] bg-white/95 backdrop-blur-sm pb-[env(safe-area-inset-bottom)] lg:hidden">
        <div class="mx-auto grid max-w-lg grid-cols-5 px-1.5 py-1.5">
            @foreach ($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['active']);
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex min-h-[54px] flex-col items-center justify-center gap-1 rounded-xl px-1 text-[11px] font-semibold transition-colors {{ $isActive ? 'text-emerald-700' : 'text-slate-600 hover:text-emerald-700' }}"
                   @if ($isActive) aria-current="page" @endif>
                    <span class="flex h-7 w-11 items-center justify-center rounded-lg {{ $isActive ? 'bg-emerald-700 text-white shadow-sm' : '' }}">
                        @switch($item['icon'])
                            @case('home')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6.5h-5V21H4a1 1 0 0 1-1-1v-9.5Z" stroke-linejoin="round" />
                                </svg>
                                @break
                            @case('vehicle')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 17h14M6 17l1.5-7h9L18 17M4 17a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2M7 17v2M17 17v2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                @break
                            @case('bill')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z" stroke-linejoin="round" />
                                    <path d="M9 8h6M9 12h6M9 16h4" stroke-linecap="round" />
                                </svg>
                                @break
                            @case('verify')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M12 3l8 3.5v5.5c0 4.5-3.4 8.2-8 9.5-4.6-1.3-8-5-8-9.5V6.5L12 3Z" stroke-linejoin="round" />
                                    <path d="M9 12.2l2 2 4-4.2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                @break
                            @case('calc')
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="4" y="3" width="16" height="18" rx="2.5" />
                                    <path d="M8 7h8M8 12h2M14 12h2M8 16h2M14 16h2" stroke-linecap="round" />
                                </svg>
                                @break
                            @default
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 20a8 8 0 0 1 16 0" stroke-linecap="round" />
                                </svg>
                        @endswitch
                    </span>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    <dialog id="logout-confirm-modal"
            aria-labelledby="logout-modal-title"
            aria-describedby="logout-modal-desc"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-transparent p-0 text-left shadow-xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-xs">
        <div class="rounded-2xl border border-slate-200 bg-white p-6">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M16 17l5-5-5-5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M21 12H9" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 id="logout-modal-title" class="font-headline text-lg font-bold text-slate-900">
                        Konfirmasi Keluar
                    </h2>
                    <p id="logout-modal-desc" class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        Apakah Anda yakin ingin keluar dari akun Pajak.In?
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                <button type="button"
                        data-logout-cancel
                        class="inline-flex min-h-[42px] items-center justify-center rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                    Batal
                </button>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" data-loading-submit class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                            data-loading-text="Keluar..."
                            class="inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-700 sm:w-auto">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </dialog>
</body>
</html>
