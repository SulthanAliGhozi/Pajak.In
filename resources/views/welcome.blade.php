@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    @php
        $provinceList = collect($provinces ?? []);
    @endphp

    <div class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 lg:py-14 space-y-12">
        <section class="mx-auto max-w-3xl text-center">
            <h1 class="font-headline text-3xl font-bold tracking-tight text-[#191C1E] sm:text-5xl sm:leading-[1.12]">
                Hitung, Verifikasi, dan Lunasi Pajak Kendaraan dalam Satu Portal
            </h1>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-[#404849]">
                Mendukung perhitungan PKB, Opsen 66%, Progresif, hingga SWDKLLJ untuk sepeda motor dan mobil, baik kepemilikan pribadi maupun badan usaha.
            </p>
            <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('kalkulator.index') }}" class="civic-btn-primary w-full sm:w-auto">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="4" y="3" width="16" height="18" rx="2.5" />
                        <path d="M8 7h8M8 12h2M14 12h2M8 16h2M14 16h2" stroke-linecap="round" />
                    </svg>
                    <span>Hitung Simulasi PKB</span>
                </a>
                <a href="{{ route('login') }}" class="civic-btn-secondary w-full sm:w-auto">
                    Masuk ke Portal
                </a>
            </div>
            <div class="mt-3">
                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
                    Daftar Wajib Pajak Baru
                </a>
            </div>
        </section>

        <section aria-labelledby="acuan-tarif-heading" class="stitch-card p-6 sm:p-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="acuan-tarif-heading" class="font-headline text-xl font-bold text-[#191C1E] sm:text-2xl">
                        Panel Acuan Tarif PKB
                    </h2>
                    <p class="mt-1 text-sm text-[#404849]">
                        Ringkasan 5 komponen resmi perhitungan Pajak Kendaraan Bermotor.
                    </p>
                </div>
                <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#003A3E]">
                    ACUAN PERDA &amp; UU HKPD
                </span>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-3.5 sm:grid-cols-2 lg:grid-cols-5">
                <div class="stitch-panel p-4">
                    <p class="text-xs font-medium text-[#404849]">Tarif Dasar Provinsi</p>
                    <p class="mt-2 font-mono text-base font-bold text-[#003A3E]">0,9%&ndash;2,0%</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#404849]">Dari NJKB sesuai aturan provinsi.</p>
                </div>
                <div class="stitch-panel p-4">
                    <p class="text-xs font-medium text-[#404849]">Opsen PKB</p>
                    <p class="mt-2 font-mono text-base font-bold text-[#003A3E]">66%</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#404849]">Dari PKB pokok (0% untuk DKI Jakarta).</p>
                </div>
                <div class="stitch-panel p-4">
                    <p class="text-xs font-medium text-[#404849]">Progresif Pribadi</p>
                    <p class="mt-2 font-mono text-base font-bold text-[#003A3E]">+0,5%&ndash;1,0%</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#404849]">Kenaikan bertahap kendaraan ke-2 dst.</p>
                </div>
                <div class="stitch-panel p-4">
                    <p class="text-xs font-medium text-[#404849]">SWDKLLJ</p>
                    <p class="mt-2 font-mono text-sm font-bold text-[#003A3E]">Rp 35.000 / Rp 143.000</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#404849]">Motor Rp 35 rb, mobil Rp 143 rb.</p>
                </div>
                <div class="stitch-panel p-4">
                    <p class="text-xs font-medium text-[#404849]">Denda Terlambat</p>
                    <p class="mt-2 font-mono text-base font-bold text-[#BA0035]">2% / bln</p>
                    <p class="mt-1.5 text-xs leading-relaxed text-[#404849]">Maksimal 24 bulan keterlambatan.</p>
                </div>
            </div>
        </section>

        <section aria-labelledby="alur-layanan-heading">
            <div class="mb-5">
                <h2 id="alur-layanan-heading" class="font-headline text-2xl font-bold text-[#191C1E]">Alur Layanan</h2>
                <p class="mt-1 text-sm text-[#404849]">Empat tahap dari pendaftaran kendaraan hingga terbit e-TBPKP resmi.</p>
            </div>
            <ol class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <li class="stitch-card p-6">
                    <span class="font-mono text-xs font-bold text-[#003A3E]">01</span>
                    <h3 class="mt-3 font-headline text-base font-semibold text-[#191C1E]">Daftarkan Kendaraan</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#404849]">
                        Isi spesifikasi kendaraan, cek estimasi NJKB, dan unggah foto KTP serta STNK ke penyimpanan privat.
                    </p>
                </li>
                <li class="stitch-card p-6">
                    <span class="font-mono text-xs font-bold text-[#003A3E]">02</span>
                    <h3 class="mt-3 font-headline text-base font-semibold text-[#191C1E]">Pemeriksaan Petugas</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#404849]">
                        Petugas Samsat memverifikasi kecocokan berkas dan menetapkan NJKB final sesuai referensi.
                    </p>
                </li>
                <li class="stitch-card p-6">
                    <span class="font-mono text-xs font-bold text-[#003A3E]">03</span>
                    <h3 class="mt-3 font-headline text-base font-semibold text-[#191C1E]">Penerbitan Tagihan</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#404849]">
                        Sistem menerbitkan rincian tagihan PKB, Opsen, SWDKLLJ, dan denda dengan penyesuaian hari libur.
                    </p>
                </li>
                <li class="stitch-card p-6">
                    <span class="font-mono text-xs font-bold text-[#003A3E]">04</span>
                    <h3 class="mt-3 font-headline text-base font-semibold text-[#191C1E]">Bayar &amp; Unduh PDF</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#404849]">
                        Lunasi via QRIS, Virtual Account, atau e-Wallet Midtrans lalu unduh lembar PDF e-TBPKP siap cetak.
                    </p>
                </li>
            </ol>
        </section>

        <section aria-label="Pintu masuk portal" class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <div class="stitch-card flex flex-col justify-between p-7 lg:col-span-7">
                <div>
                    <p class="font-mono text-xs font-bold uppercase tracking-wider text-[#003A3E]">Pemilik Kendaraan</p>
                    <h2 class="mt-2 font-headline text-2xl font-bold text-[#191C1E]">Portal Wajib Pajak</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#404849]">
                        Kelola daftar motor dan mobil pribadi maupun badan usaha, pantau status verifikasi berkas, bayar tagihan aktif, dan simpan bukti e-TBPKP.
                    </p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('login', ['portal' => 'wajib_pajak']) }}" class="civic-btn-primary">
                        Masuk Wajib Pajak
                    </a>
                    <a href="{{ route('register') }}" class="civic-btn-secondary">
                        Registrasi Akun
                    </a>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-[20px] bg-[#003A3E] p-7 text-white lg:col-span-5">
                <div>
                    <p class="font-mono text-xs font-bold uppercase tracking-wider text-[#96D0D6]">Verifikator Samsat</p>
                    <h2 class="mt-2 font-headline text-2xl font-bold text-white">Portal Petugas Samsat</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#DBE4E5]">
                        Periksa antrean pengajuan kendaraan, bandingkan NJKB dengan referensi resmi, setujui atau tolak berkas, serta pantau pelunasan tagihan.
                    </p>
                </div>
                <div class="mt-6">
                    <a href="{{ route('login', ['portal' => 'petugas']) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-[#003A3E] transition-colors hover:bg-[#DBE4E5]">
                        Masuk Portal Petugas
                    </a>
                </div>
            </div>
        </section>

        <section aria-labelledby="wilayah-heading" class="stitch-card p-6 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 id="wilayah-heading" class="font-headline text-xl font-bold text-[#191C1E] sm:text-2xl">
                            Cakupan Wilayah Provinsi
                        </h2>
                        <span class="rounded-full bg-[#ECEEF0] px-3 py-1 font-mono text-xs font-semibold text-[#404849]">
                            {{ min(18, $provinceList->count()) }} dari {{ $provinceList->count() }} Provinsi
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-[#404849]">
                        Tarif Perda provinsi dan status Opsen PKB tersinkronisasi untuk simulasi dan pendaftaran.
                    </p>
                </div>
                <a href="{{ route('kalkulator.index') }}" class="civic-btn-primary shrink-0">
                    Kalkulator Pajak
                </a>
            </div>

            @if ($provinceList->isEmpty())
                <div class="mt-6">
                    <x-empty-state
                        title="Daftar provinsi belum dimuat"
                        description="Layanan referensi wilayah sedang tidak mengembalikan daftar provinsi. Anda tetap dapat membuka kalkulator pajak untuk memakai tarif lokal."
                        :action-href="route('kalkulator.index')"
                        action-label="Buka Kalkulator PKB"
                    />
                </div>
            @else
                <ul class="mt-6 grid grid-cols-2 gap-2.5 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
                    @foreach ($provinceList->take(18) as $prov)
                        @php
                            $provName = is_array($prov) ? ($prov['name'] ?? '') : (string) $prov;
                            $isDki = str_contains(strtoupper($provName), 'DKI JAKARTA');
                        @endphp
                        <li>
                            <a href="{{ route('kalkulator.index', ['provinsi' => $provName]) }}"
                            class="flex items-center justify-between truncate rounded-xl px-3 py-2 text-xs font-semibold transition-colors {{ $isDki ? 'bg-[#DBE4E5] text-[#003A3E] hover:bg-[#003A3E] hover:text-white' : 'bg-[#F2F4F6] text-[#191C1E] hover:bg-[#003A3E] hover:text-white' }}">
                                <span class="truncate">{{ $isDki ? 'DKI Jakarta (0% Opsen)' : ucwords(strtolower($provName)) }}</span>
                                <span aria-hidden="true" class="ml-1 opacity-60">&rarr;</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
