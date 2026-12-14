@extends('layouts.app')

@section('title', 'Ringkasan Wajib Pajak')

@section('content')
    @php
        $kendaraanItems = collect($kendaraanList ?? []);
        $tagihanItems = isset($tagihanAktif)
            ? collect($tagihanAktif)
            : $kendaraanItems->pluck('tagihan')->flatten()->where('status', 'belum_lunas');
        $summaryData = is_array($summary ?? null) ? $summary : [];

        $totalKendaraan = $summaryData['total_kendaraan'] ?? $kendaraanItems->count();
        $approvedCount = $summaryData['disetujui'] ?? $summaryData['approved'] ?? $kendaraanItems->where('status_verifikasi', 'approved')->count();
        $pendingCount = $summaryData['pending_verifikasi'] ?? $summaryData['menunggu_verifikasi'] ?? $kendaraanItems->where('status_verifikasi', 'pending')->count();
        $unpaidCount = $summaryData['tagihan_belum_lunas'] ?? $tagihanItems->count();
        $unpaidTotal = $summaryData['total_nominal_belum_lunas'] ?? $summaryData['total_tagihan_aktif'] ?? $tagihanItems->sum('total_tagihan');
        $rejectedVehicles = $kendaraanItems->where('status_verifikasi', 'rejected');
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="font-headline text-2xl font-bold tracking-tight text-[#191C1E] sm:text-3xl">{{ $user->name }}</h1>
            <p class="mt-1 text-sm text-[#404849]">
                {{ $profile ? ($profile->jenis_entitas === 'usaha' ? 'Badan Usaha' : 'Wajib Pajak Pribadi') . ' · Provinsi ' . ucwords(strtolower($profile->provinsi)) : 'Portal Wajib Pajak' }}
            </p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('wp.profil.edit') }}" class="civic-btn-secondary">
                Ubah Profil
            </a>
            <a href="{{ route('wp.kendaraan.create') }}" class="civic-btn-primary">
                Daftarkan Kendaraan
            </a>
        </div>
    </div>

    @if ($rejectedVehicles->isNotEmpty())
        <div role="alert" class="mt-6 rounded-2xl bg-[#FFDAD6] p-4 sm:p-5 text-sm text-[#93000A]">
            <div class="space-y-3">
                @foreach ($rejectedVehicles as $rv)
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-bold">
                                Pengajuan Kendaraan Ditolak: <span class="font-mono">{{ $rv->plat_nomor }}</span>
                            </p>
                            <p class="mt-0.5 text-xs text-[#93000A]/90">
                                Catatan petugas: {{ $rv->catatan_petugas ?: 'Periksa kembali kelengkapan data dan berkas.' }}
                            </p>
                        </div>
                        <a href="{{ route('wp.kendaraan.edit', $rv) }}" class="civic-btn-danger shrink-0 text-xs">
                            Perbaiki Berkas
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <section aria-label="Ringkasan akun" class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Total Kendaraan</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#191C1E] tabular-nums">{{ $totalKendaraan }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Terverifikasi</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#15803D] tabular-nums">{{ $approvedCount }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Menunggu Verifikasi</p>
            <p class="mt-2 font-mono text-2xl font-bold text-[#B45309] tabular-nums">{{ $pendingCount }}</p>
        </div>
        <div class="stitch-card p-5">
            <p class="text-xs font-medium text-[#404849]">Tagihan Aktif ({{ $unpaidCount }})</p>
            <p class="mt-2 font-mono text-sm sm:text-xl font-bold text-[#003A3E] tabular-nums whitespace-nowrap">
                Rp {{ number_format((float) $unpaidTotal, 0, ',', '.') }}
            </p>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        <section aria-labelledby="tagihan-aktif-heading" class="stitch-card p-6 lg:col-span-7">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="tagihan-aktif-heading" class="font-headline text-lg sm:text-xl font-bold text-[#191C1E]">Tagihan Belum Lunas</h2>
                <a href="{{ route('wp.tagihan.index') }}" class="inline-flex min-h-[44px] shrink-0 items-center text-xs sm:text-sm font-semibold text-[#003A3E] whitespace-nowrap hover:underline underline-offset-4">
                    Semua Tagihan
                </a>
            </div>

            @if ($tagihanItems->isEmpty())
                <div class="stitch-panel p-6 text-center">
                    <p class="font-headline text-base font-semibold text-[#191C1E]">Tidak ada tagihan aktif saat ini</p>
                    <p class="mt-1 text-xs text-[#404849]">
                        Semua tagihan kendaraan terverifikasi telah dilunasi, atau pengajuan baru masih menunggu verifikasi petugas.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('wp.tagihan.index') }}" class="civic-btn-secondary text-xs">
                            Lihat Riwayat Tagihan
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($tagihanItems as $tagihan)
                        <article class="stitch-panel p-4 sm:p-5">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="plate-code text-sm">{{ $tagihan->kendaraan?->plat_nomor ?? 'Kendaraan' }}</span>
                                        <x-status-badge :status="$tagihan->status" />
                                    </div>
                                    <p class="mt-1.5 text-sm font-medium text-[#191C1E]">
                                        {{ $tagihan->kendaraan?->merek }} {{ $tagihan->kendaraan?->model_kendaraan }} &middot; Tahun Pajak {{ $tagihan->tahun_pajak }}
                                    </p>
                                    <p class="mt-1 text-xs {{ (float) $tagihan->denda_keterlambatan > 0 ? 'font-medium text-[#BA0035]' : 'text-[#404849]' }}">
                                        Jatuh tempo STNK: {{ $tagihan->jatuh_tempo?->format('d/m/Y') }}
                                        @if ((float) $tagihan->denda_keterlambatan > 0)
                                            &middot; Denda Rp {{ number_format((float) $tagihan->denda_keterlambatan, 0, ',', '.') }}
                                        @endif
                                    </p>
                                </div>
                                <div class="flex flex-col items-start gap-2 sm:items-end">
                                    <p class="font-mono text-base font-bold text-[#003A3E] tabular-nums">
                                        Rp {{ number_format((float) $tagihan->total_tagihan, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ route('wp.tagihan.show', $tagihan) }}" class="civic-btn-primary text-xs">
                                        Bayar Tagihan
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="aset-status-heading" class="stitch-card p-6 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 id="aset-status-heading" class="font-headline text-xl font-bold text-[#191C1E]">Aset Kendaraan</h2>
                <a href="{{ route('wp.kendaraan.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-[#003A3E] hover:underline underline-offset-4">
                    Kelola Aset
                </a>
            </div>

            @if ($kendaraanItems->isEmpty())
                <div class="stitch-panel p-6 text-center">
                    <p class="font-headline text-base font-semibold text-[#191C1E]">Belum ada kendaraan</p>
                    <p class="mt-1 text-xs text-[#404849]">Daftarkan motor atau mobil beserta KTP dan STNK untuk mulai verifikasi.</p>
                    <div class="mt-4">
                        <a href="{{ route('wp.kendaraan.create') }}" class="civic-btn-primary text-xs">
                            Daftarkan Kendaraan
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach ($kendaraanItems->take(6) as $k)
                        <div class="stitch-panel flex items-center justify-between gap-3 px-4 py-3.5">
                            <div class="min-w-0">
                                <a href="{{ route('wp.kendaraan.show', $k) }}" class="plate-code text-sm hover:underline underline-offset-4">
                                    {{ $k->plat_nomor }}
                                </a>
                                <p class="mt-0.5 truncate text-xs text-[#404849]">
                                    {{ $k->merek }} {{ $k->model_kendaraan }} ({{ $k->tahun_pembuatan }})
                                </p>
                            </div>
                            <x-status-badge :status="$k->status_verifikasi" />
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
