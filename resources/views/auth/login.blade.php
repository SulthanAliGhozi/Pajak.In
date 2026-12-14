@extends('layouts.public')

@section('title', 'Masuk Portal')

@section('content')
    @php
        $initialPortal = old('portal', request('portal', 'wajib_pajak'));
        if (!in_array($initialPortal, ['wajib_pajak', 'petugas'], true)) {
            $initialPortal = 'wajib_pajak';
        }
    @endphp

    <div class="mx-auto max-w-md px-4 py-10 sm:px-6 lg:py-16">
        <x-alert-banner />

        <div class="stitch-card p-6 sm:p-8">
            <div class="text-center">
                <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">Masuk ke Portal</h1>
                <p id="portal-helper-text" class="mt-2 text-sm leading-relaxed text-[#404849]">
                    Masuk sebagai Wajib Pajak Pribadi atau Badan Usaha untuk mengelola kendaraan, unggah berkas, dan bayar tagihan PKB.
                </p>
            </div>

            <div role="tablist" aria-label="Pilih portal masuk" data-portal-tablist class="mt-6 grid grid-cols-2 gap-1 rounded-full bg-[#F2F4F6] p-1">
                <button
                    type="button"
                    role="tab"
                    id="tab-wajib-pajak"
                    data-portal-tab="wajib_pajak"
                    aria-selected="{{ $initialPortal === 'wajib_pajak' ? 'true' : 'false' }}"
                    class="min-h-[44px] rounded-full px-4 py-2 text-sm font-semibold transition-colors"
                >
                    Wajib Pajak
                </button>
                <button
                    type="button"
                    role="tab"
                    id="tab-petugas"
                    data-portal-tab="petugas"
                    aria-selected="{{ $initialPortal === 'petugas' ? 'true' : 'false' }}"
                    class="min-h-[44px] rounded-full px-4 py-2 text-sm font-semibold transition-colors"
                >
                    Petugas
                </button>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4" data-loading-submit>
                @csrf
                <input type="hidden" name="portal" id="portal-input" value="{{ $initialPortal }}">

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#191C1E]">Alamat Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="email"
                        required
                        value="{{ old('email') }}"
                        placeholder="nama@pajakin.local"
                        class="civic-input mt-1.5"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#191C1E]">Kata Sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        placeholder="Masukkan kata sandi"
                        class="civic-input mt-1.5"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-[#BA1A1A]">{{ $message }}</p>
                    @enderror
                </div>

                <label for="remember" class="inline-flex min-h-[44px] items-center gap-2.5 text-sm text-[#404849]">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-[#BFC8C9] accent-[#003A3E]"
                    >
                    <span>Ingat sesi masuk saya</span>
                </label>

                <button type="submit" data-loading-text="Memverifikasi akun..." class="civic-btn-primary w-full">
                    Masuk ke Portal
                </button>
            </form>

            <div class="mt-6 stitch-panel p-4">
                <p class="text-xs font-semibold text-[#191C1E]">Akun Uji Coba (Seeder)</p>
                <p class="mt-1 text-xs text-[#404849]">
                    Klik untuk mengisi cepat (<code class="font-mono text-[#003A3E]">password123</code>):
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <button
                        type="button"
                        data-demo-fill
                        data-demo-portal="wajib_pajak"
                        data-demo-email="budi@pajakin.local"
                        data-demo-password="password123"
                        class="inline-flex min-h-[44px] items-center rounded-full border border-[#D8DADC] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#191C1E] hover:bg-[#DBE4E5]/60"
                    >
                        WP Pribadi
                    </button>
                    <button
                        type="button"
                        data-demo-fill
                        data-demo-portal="wajib_pajak"
                        data-demo-email="ptmaju@pajakin.local"
                        data-demo-password="password123"
                        class="inline-flex min-h-[44px] items-center rounded-full border border-[#D8DADC] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#191C1E] hover:bg-[#DBE4E5]/60"
                    >
                        WP Usaha
                    </button>
                    <button
                        type="button"
                        data-demo-fill
                        data-demo-portal="petugas"
                        data-demo-email="petugas@pajakin.local"
                        data-demo-password="password123"
                        class="inline-flex min-h-[44px] items-center rounded-full border border-[#D8DADC] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#191C1E] hover:bg-[#DBE4E5]/60"
                    >
                        Petugas
                    </button>
                </div>
            </div>

            <div class="mt-6 border-t border-[#ECEEF0] pt-4 text-center text-sm text-[#404849]">
                Belum memiliki akun wajib pajak?
                <a href="{{ route('register') }}" class="font-semibold text-[#003A3E] hover:underline underline-offset-4">
                    Daftar di sini
                </a>
            </div>
        </div>
    </div>
@endsection
